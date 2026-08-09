<?php
//
class form__tmp_causa_doc_mob_apl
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
   var $id;
   var $ccostos;
   var $pedido;
   var $fecha;
   var $fecha_limite;
   var $proveedorid;
   var $usuario;
   var $total;
   var $letras;
   var $estado;
   var $dinero;
   var $trm;
   var $destino;
   var $base;
   var $subtotal;
   var $descuento;
   var $iva;
   var $factura_proveedor;
   var $flete;
   var $ivaflete;
   var $seguro;
   var $ivaseguro;
   var $reteiva;
   var $reteica;
   var $retefuente;
   var $identificaoc;
   var $fechacausacion;
   var $fechacausacion_hora;
   var $usuariocausacion;
   var $ofsolicita;
   var $fecha_facturap;
   var $cuenta;
   var $inconsistencia;
   var $state;
   var $numinconsistencia;
   var $numtraslados;
   var $dpp;
   var $tipo_pronto_pago;
   var $dscto_condicionado;
   var $cond_pago;
   var $base_sin_iva;
   var $con_ivamas_flete;
   var $valorbruto;
   var $base_calculo;
   var $acarreos;
   var $iva_acarreo;
   var $anticipo;
   var $excento_masflete;
   var $base_con_iva;
   var $bruto_sin_iva;
   var $otros_dscto_excento;
   var $otros_dscto_gravado;
   var $saldo_credito;
   var $prefijo;
   var $cant_items;
   var $flete_contra;
   var $dpp_porcentaje;
   var $idtrecepcion;
   var $serial;
   var $subcentro;
   var $mov_dinamico;
   var $anticipos_pendientes;
   var $total_debito;
   var $total_credito;
   var $tipo_causacion;
   var $flete_en_costo;
   var $descripcion_mov;
   var $comparado_maestro;
   var $doc;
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
          if (isset($this->NM_ajax_info['param']['acarreos']))
          {
              $this->acarreos = $this->NM_ajax_info['param']['acarreos'];
          }
          if (isset($this->NM_ajax_info['param']['anticipo']))
          {
              $this->anticipo = $this->NM_ajax_info['param']['anticipo'];
          }
          if (isset($this->NM_ajax_info['param']['anticipos_pendientes']))
          {
              $this->anticipos_pendientes = $this->NM_ajax_info['param']['anticipos_pendientes'];
          }
          if (isset($this->NM_ajax_info['param']['base']))
          {
              $this->base = $this->NM_ajax_info['param']['base'];
          }
          if (isset($this->NM_ajax_info['param']['base_calculo']))
          {
              $this->base_calculo = $this->NM_ajax_info['param']['base_calculo'];
          }
          if (isset($this->NM_ajax_info['param']['base_con_iva']))
          {
              $this->base_con_iva = $this->NM_ajax_info['param']['base_con_iva'];
          }
          if (isset($this->NM_ajax_info['param']['base_sin_iva']))
          {
              $this->base_sin_iva = $this->NM_ajax_info['param']['base_sin_iva'];
          }
          if (isset($this->NM_ajax_info['param']['bruto_sin_iva']))
          {
              $this->bruto_sin_iva = $this->NM_ajax_info['param']['bruto_sin_iva'];
          }
          if (isset($this->NM_ajax_info['param']['cant_items']))
          {
              $this->cant_items = $this->NM_ajax_info['param']['cant_items'];
          }
          if (isset($this->NM_ajax_info['param']['con_ivamas_flete']))
          {
              $this->con_ivamas_flete = $this->NM_ajax_info['param']['con_ivamas_flete'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['descuento']))
          {
              $this->descuento = $this->NM_ajax_info['param']['descuento'];
          }
          if (isset($this->NM_ajax_info['param']['doc']))
          {
              $this->doc = $this->NM_ajax_info['param']['doc'];
          }
          if (isset($this->NM_ajax_info['param']['dpp']))
          {
              $this->dpp = $this->NM_ajax_info['param']['dpp'];
          }
          if (isset($this->NM_ajax_info['param']['dpp_porcentaje']))
          {
              $this->dpp_porcentaje = $this->NM_ajax_info['param']['dpp_porcentaje'];
          }
          if (isset($this->NM_ajax_info['param']['dscto_condicionado']))
          {
              $this->dscto_condicionado = $this->NM_ajax_info['param']['dscto_condicionado'];
          }
          if (isset($this->NM_ajax_info['param']['excento_masflete']))
          {
              $this->excento_masflete = $this->NM_ajax_info['param']['excento_masflete'];
          }
          if (isset($this->NM_ajax_info['param']['factura_proveedor']))
          {
              $this->factura_proveedor = $this->NM_ajax_info['param']['factura_proveedor'];
          }
          if (isset($this->NM_ajax_info['param']['flete']))
          {
              $this->flete = $this->NM_ajax_info['param']['flete'];
          }
          if (isset($this->NM_ajax_info['param']['flete_contra']))
          {
              $this->flete_contra = $this->NM_ajax_info['param']['flete_contra'];
          }
          if (isset($this->NM_ajax_info['param']['id']))
          {
              $this->id = $this->NM_ajax_info['param']['id'];
          }
          if (isset($this->NM_ajax_info['param']['iva']))
          {
              $this->iva = $this->NM_ajax_info['param']['iva'];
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
          if (isset($this->NM_ajax_info['param']['otros_dscto_excento']))
          {
              $this->otros_dscto_excento = $this->NM_ajax_info['param']['otros_dscto_excento'];
          }
          if (isset($this->NM_ajax_info['param']['otros_dscto_gravado']))
          {
              $this->otros_dscto_gravado = $this->NM_ajax_info['param']['otros_dscto_gravado'];
          }
          if (isset($this->NM_ajax_info['param']['retefuente']))
          {
              $this->retefuente = $this->NM_ajax_info['param']['retefuente'];
          }
          if (isset($this->NM_ajax_info['param']['reteica']))
          {
              $this->reteica = $this->NM_ajax_info['param']['reteica'];
          }
          if (isset($this->NM_ajax_info['param']['reteiva']))
          {
              $this->reteiva = $this->NM_ajax_info['param']['reteiva'];
          }
          if (isset($this->NM_ajax_info['param']['saldo_credito']))
          {
              $this->saldo_credito = $this->NM_ajax_info['param']['saldo_credito'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['seguro']))
          {
              $this->seguro = $this->NM_ajax_info['param']['seguro'];
          }
          if (isset($this->NM_ajax_info['param']['serial']))
          {
              $this->serial = $this->NM_ajax_info['param']['serial'];
          }
          if (isset($this->NM_ajax_info['param']['subtotal']))
          {
              $this->subtotal = $this->NM_ajax_info['param']['subtotal'];
          }
          if (isset($this->NM_ajax_info['param']['total']))
          {
              $this->total = $this->NM_ajax_info['param']['total'];
          }
          if (isset($this->NM_ajax_info['param']['total_credito']))
          {
              $this->total_credito = $this->NM_ajax_info['param']['total_credito'];
          }
          if (isset($this->NM_ajax_info['param']['total_debito']))
          {
              $this->total_debito = $this->NM_ajax_info['param']['total_debito'];
          }
          if (isset($this->NM_ajax_info['param']['ul_info_doc']))
          {
              $this->ul_info_doc = $this->NM_ajax_info['param']['ul_info_doc'];
          }
          if (isset($this->NM_ajax_info['param']['valorbruto']))
          {
              $this->valorbruto = $this->NM_ajax_info['param']['valorbruto'];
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
      if (isset($this->fotocausa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['fotocausa'] = $this->fotocausa;
      }
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($this->fa_compras) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['fa_compras'] = $this->fa_compras;
      }
      if (isset($_POST["fotocausa"]) && isset($this->fotocausa)) 
      {
          $_SESSION['fotocausa'] = $this->fotocausa;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["fa_compras"]) && isset($this->fa_compras)) 
      {
          $_SESSION['fa_compras'] = $this->fa_compras;
      }
      if (isset($_GET["fotocausa"]) && isset($this->fotocausa)) 
      {
          $_SESSION['fotocausa'] = $this->fotocausa;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["fa_compras"]) && isset($this->fa_compras)) 
      {
          $_SESSION['fa_compras'] = $this->fa_compras;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['embutida_parms']);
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
                 nm_limpa_str_form__tmp_causa_doc_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->fotocausa)) 
          {
              $_SESSION['fotocausa'] = $this->fotocausa;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->fa_compras)) 
          {
              $_SESSION['fa_compras'] = $this->fa_compras;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->fotocausa)) 
          {
              $_SESSION['fotocausa'] = $this->fotocausa;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->fa_compras)) 
          {
              $_SESSION['fa_compras'] = $this->fa_compras;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form__tmp_causa_doc_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form__tmp_causa_doc_mob']['upload_field_info']['doc'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form__tmp_causa_doc_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'multi',
          'upload_allowed_type'  => '/\.(pdf|jpg|png)$/i',
          'upload_max_size'  => '2097152',
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form__tmp_causa_doc_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form__tmp_causa_doc_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form__tmp_causa_doc_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form__tmp_causa_doc_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form__tmp_causa_doc_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form__tmp_causa_doc_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - _tmp_orden_compra";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form__tmp_causa_doc_mob")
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
      $this->Ini->Img_mupload_pending  = "" == trim($str_img_mupload_pending)  ? "" : $str_img_mupload_pending;
      $this->Ini->Img_mupload_finished = "" == trim($str_img_mupload_finished) ? "" : $str_img_mupload_finished;
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);
      $this->Ini->form_table_width     = isset($str_form_table_width) && '' != trim($str_form_table_width) ? $str_form_table_width : '';



      $_SESSION['scriptcase']['error_icon']['form__tmp_causa_doc_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form__tmp_causa_doc_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "off";
      $this->nmgp_botoes['first'] = "off";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "off";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_orig'] = " where id=" . $_SESSION['fotocausa'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_pesq'] = " where id=" . $_SESSION['fotocausa'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form__tmp_causa_doc_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form__tmp_causa_doc_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form__tmp_causa_doc_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form'];
          if (!isset($this->ccostos)){$this->ccostos = $this->nmgp_dados_form['ccostos'];} 
          if (!isset($this->pedido)){$this->pedido = $this->nmgp_dados_form['pedido'];} 
          if (!isset($this->fecha)){$this->fecha = $this->nmgp_dados_form['fecha'];} 
          if (!isset($this->fecha_limite)){$this->fecha_limite = $this->nmgp_dados_form['fecha_limite'];} 
          if (!isset($this->proveedorid)){$this->proveedorid = $this->nmgp_dados_form['proveedorid'];} 
          if (!isset($this->usuario)){$this->usuario = $this->nmgp_dados_form['usuario'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['total'] != "null"){$this->total = $this->nmgp_dados_form['total'];} 
          if (!isset($this->letras)){$this->letras = $this->nmgp_dados_form['letras'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->dinero)){$this->dinero = $this->nmgp_dados_form['dinero'];} 
          if (!isset($this->trm)){$this->trm = $this->nmgp_dados_form['trm'];} 
          if (!isset($this->destino)){$this->destino = $this->nmgp_dados_form['destino'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['base'] != "null"){$this->base = $this->nmgp_dados_form['base'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['subtotal'] != "null"){$this->subtotal = $this->nmgp_dados_form['subtotal'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['descuento'] != "null"){$this->descuento = $this->nmgp_dados_form['descuento'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['iva'] != "null"){$this->iva = $this->nmgp_dados_form['iva'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['flete'] != "null"){$this->flete = $this->nmgp_dados_form['flete'];} 
          if (!isset($this->ivaflete)){$this->ivaflete = $this->nmgp_dados_form['ivaflete'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['seguro'] != "null"){$this->seguro = $this->nmgp_dados_form['seguro'];} 
          if (!isset($this->ivaseguro)){$this->ivaseguro = $this->nmgp_dados_form['ivaseguro'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['reteiva'] != "null"){$this->reteiva = $this->nmgp_dados_form['reteiva'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['reteica'] != "null"){$this->reteica = $this->nmgp_dados_form['reteica'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['retefuente'] != "null"){$this->retefuente = $this->nmgp_dados_form['retefuente'];} 
          if (!isset($this->identificaoc)){$this->identificaoc = $this->nmgp_dados_form['identificaoc'];} 
          if (!isset($this->fechacausacion)){$this->fechacausacion = $this->nmgp_dados_form['fechacausacion'];} 
          if (!isset($this->usuariocausacion)){$this->usuariocausacion = $this->nmgp_dados_form['usuariocausacion'];} 
          if (!isset($this->ofsolicita)){$this->ofsolicita = $this->nmgp_dados_form['ofsolicita'];} 
          if (!isset($this->fecha_facturap)){$this->fecha_facturap = $this->nmgp_dados_form['fecha_facturap'];} 
          if (!isset($this->cuenta)){$this->cuenta = $this->nmgp_dados_form['cuenta'];} 
          if (!isset($this->inconsistencia)){$this->inconsistencia = $this->nmgp_dados_form['inconsistencia'];} 
          if (!isset($this->state)){$this->state = $this->nmgp_dados_form['state'];} 
          if (!isset($this->numinconsistencia)){$this->numinconsistencia = $this->nmgp_dados_form['numinconsistencia'];} 
          if (!isset($this->numtraslados)){$this->numtraslados = $this->nmgp_dados_form['numtraslados'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['dpp'] != "null"){$this->dpp = $this->nmgp_dados_form['dpp'];} 
          if (!isset($this->tipo_pronto_pago)){$this->tipo_pronto_pago = $this->nmgp_dados_form['tipo_pronto_pago'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['dscto_condicionado'] != "null"){$this->dscto_condicionado = $this->nmgp_dados_form['dscto_condicionado'];} 
          if (!isset($this->cond_pago)){$this->cond_pago = $this->nmgp_dados_form['cond_pago'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['base_sin_iva'] != "null"){$this->base_sin_iva = $this->nmgp_dados_form['base_sin_iva'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['con_ivamas_flete'] != "null"){$this->con_ivamas_flete = $this->nmgp_dados_form['con_ivamas_flete'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['valorbruto'] != "null"){$this->valorbruto = $this->nmgp_dados_form['valorbruto'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['base_calculo'] != "null"){$this->base_calculo = $this->nmgp_dados_form['base_calculo'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['acarreos'] != "null"){$this->acarreos = $this->nmgp_dados_form['acarreos'];} 
          if (!isset($this->iva_acarreo)){$this->iva_acarreo = $this->nmgp_dados_form['iva_acarreo'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['anticipo'] != "null"){$this->anticipo = $this->nmgp_dados_form['anticipo'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['excento_masflete'] != "null"){$this->excento_masflete = $this->nmgp_dados_form['excento_masflete'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['base_con_iva'] != "null"){$this->base_con_iva = $this->nmgp_dados_form['base_con_iva'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['bruto_sin_iva'] != "null"){$this->bruto_sin_iva = $this->nmgp_dados_form['bruto_sin_iva'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['otros_dscto_excento'] != "null"){$this->otros_dscto_excento = $this->nmgp_dados_form['otros_dscto_excento'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['otros_dscto_gravado'] != "null"){$this->otros_dscto_gravado = $this->nmgp_dados_form['otros_dscto_gravado'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['saldo_credito'] != "null"){$this->saldo_credito = $this->nmgp_dados_form['saldo_credito'];} 
          if (!isset($this->prefijo)){$this->prefijo = $this->nmgp_dados_form['prefijo'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['cant_items'] != "null"){$this->cant_items = $this->nmgp_dados_form['cant_items'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['flete_contra'] != "null"){$this->flete_contra = $this->nmgp_dados_form['flete_contra'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['dpp_porcentaje'] != "null"){$this->dpp_porcentaje = $this->nmgp_dados_form['dpp_porcentaje'];} 
          if (!isset($this->idtrecepcion)){$this->idtrecepcion = $this->nmgp_dados_form['idtrecepcion'];} 
          if (!isset($this->subcentro)){$this->subcentro = $this->nmgp_dados_form['subcentro'];} 
          if (!isset($this->mov_dinamico)){$this->mov_dinamico = $this->nmgp_dados_form['mov_dinamico'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['anticipos_pendientes'] != "null"){$this->anticipos_pendientes = $this->nmgp_dados_form['anticipos_pendientes'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['total_debito'] != "null"){$this->total_debito = $this->nmgp_dados_form['total_debito'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['total_credito'] != "null"){$this->total_credito = $this->nmgp_dados_form['total_credito'];} 
          if (!isset($this->tipo_causacion)){$this->tipo_causacion = $this->nmgp_dados_form['tipo_causacion'];} 
          if (!isset($this->flete_en_costo)){$this->flete_en_costo = $this->nmgp_dados_form['flete_en_costo'];} 
          if (!isset($this->descripcion_mov)){$this->descripcion_mov = $this->nmgp_dados_form['descripcion_mov'];} 
          if (!isset($this->comparado_maestro)){$this->comparado_maestro = $this->nmgp_dados_form['comparado_maestro'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form__tmp_causa_doc_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form__tmp_causa_doc_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form__tmp_causa_doc_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form__tmp_causa_doc/form__tmp_causa_doc_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form__tmp_causa_doc_mob_erro.class.php"); 
      }
      $this->Erro      = new form__tmp_causa_doc_mob_erro();
      $this->Erro->Ini = $this->Ini;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao']))
         { 
             if ($this->id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form__tmp_causa_doc_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
      if (isset($this->total)) { $this->nm_limpa_alfa($this->total); }
      if (isset($this->base)) { $this->nm_limpa_alfa($this->base); }
      if (isset($this->subtotal)) { $this->nm_limpa_alfa($this->subtotal); }
      if (isset($this->descuento)) { $this->nm_limpa_alfa($this->descuento); }
      if (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
      if (isset($this->factura_proveedor)) { $this->nm_limpa_alfa($this->factura_proveedor); }
      if (isset($this->flete)) { $this->nm_limpa_alfa($this->flete); }
      if (isset($this->seguro)) { $this->nm_limpa_alfa($this->seguro); }
      if (isset($this->reteiva)) { $this->nm_limpa_alfa($this->reteiva); }
      if (isset($this->reteica)) { $this->nm_limpa_alfa($this->reteica); }
      if (isset($this->retefuente)) { $this->nm_limpa_alfa($this->retefuente); }
      if (isset($this->dpp)) { $this->nm_limpa_alfa($this->dpp); }
      if (isset($this->dscto_condicionado)) { $this->nm_limpa_alfa($this->dscto_condicionado); }
      if (isset($this->base_sin_iva)) { $this->nm_limpa_alfa($this->base_sin_iva); }
      if (isset($this->con_ivamas_flete)) { $this->nm_limpa_alfa($this->con_ivamas_flete); }
      if (isset($this->valorbruto)) { $this->nm_limpa_alfa($this->valorbruto); }
      if (isset($this->base_calculo)) { $this->nm_limpa_alfa($this->base_calculo); }
      if (isset($this->acarreos)) { $this->nm_limpa_alfa($this->acarreos); }
      if (isset($this->anticipo)) { $this->nm_limpa_alfa($this->anticipo); }
      if (isset($this->excento_masflete)) { $this->nm_limpa_alfa($this->excento_masflete); }
      if (isset($this->base_con_iva)) { $this->nm_limpa_alfa($this->base_con_iva); }
      if (isset($this->bruto_sin_iva)) { $this->nm_limpa_alfa($this->bruto_sin_iva); }
      if (isset($this->otros_dscto_excento)) { $this->nm_limpa_alfa($this->otros_dscto_excento); }
      if (isset($this->otros_dscto_gravado)) { $this->nm_limpa_alfa($this->otros_dscto_gravado); }
      if (isset($this->saldo_credito)) { $this->nm_limpa_alfa($this->saldo_credito); }
      if (isset($this->cant_items)) { $this->nm_limpa_alfa($this->cant_items); }
      if (isset($this->flete_contra)) { $this->nm_limpa_alfa($this->flete_contra); }
      if (isset($this->dpp_porcentaje)) { $this->nm_limpa_alfa($this->dpp_porcentaje); }
      if (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
      if (isset($this->anticipos_pendientes)) { $this->nm_limpa_alfa($this->anticipos_pendientes); }
      if (isset($this->total_debito)) { $this->nm_limpa_alfa($this->total_debito); }
      if (isset($this->total_credito)) { $this->nm_limpa_alfa($this->total_credito); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id
      $this->field_config['id']               = array();
      $this->field_config['id']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id']['symbol_dec'] = '';
      $this->field_config['id']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- base
      $this->field_config['base']               = array();
      $this->field_config['base']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base']['symbol_mon'] = '';
      $this->field_config['base']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- subtotal
      $this->field_config['subtotal']               = array();
      $this->field_config['subtotal']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['subtotal']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['subtotal']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['subtotal']['symbol_mon'] = '';
      $this->field_config['subtotal']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['subtotal']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valorbruto
      $this->field_config['valorbruto']               = array();
      $this->field_config['valorbruto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valorbruto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valorbruto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valorbruto']['symbol_mon'] = '';
      $this->field_config['valorbruto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valorbruto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_calculo
      $this->field_config['base_calculo']               = array();
      $this->field_config['base_calculo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_calculo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_calculo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_calculo']['symbol_mon'] = '';
      $this->field_config['base_calculo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_calculo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- con_ivamas_flete
      $this->field_config['con_ivamas_flete']               = array();
      $this->field_config['con_ivamas_flete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['con_ivamas_flete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['con_ivamas_flete']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['con_ivamas_flete']['symbol_mon'] = '';
      $this->field_config['con_ivamas_flete']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['con_ivamas_flete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- cant_items
      $this->field_config['cant_items']               = array();
      $this->field_config['cant_items']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['cant_items']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['cant_items']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['cant_items']['symbol_mon'] = '';
      $this->field_config['cant_items']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['cant_items']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- saldo_credito
      $this->field_config['saldo_credito']               = array();
      $this->field_config['saldo_credito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldo_credito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldo_credito']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldo_credito']['symbol_mon'] = '';
      $this->field_config['saldo_credito']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldo_credito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_con_iva
      $this->field_config['base_con_iva']               = array();
      $this->field_config['base_con_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_con_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_con_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_con_iva']['symbol_mon'] = '';
      $this->field_config['base_con_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_con_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- descuento
      $this->field_config['descuento']               = array();
      $this->field_config['descuento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['descuento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['descuento']['symbol_dec'] = '';
      $this->field_config['descuento']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['descuento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- iva
      $this->field_config['iva']               = array();
      $this->field_config['iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['iva']['symbol_dec'] = '';
      $this->field_config['iva']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- retefuente
      $this->field_config['retefuente']               = array();
      $this->field_config['retefuente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['retefuente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['retefuente']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['retefuente']['symbol_mon'] = '';
      $this->field_config['retefuente']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['retefuente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- reteiva
      $this->field_config['reteiva']               = array();
      $this->field_config['reteiva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteiva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteiva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteiva']['symbol_mon'] = '';
      $this->field_config['reteiva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteiva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- reteica
      $this->field_config['reteica']               = array();
      $this->field_config['reteica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteica']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteica']['symbol_mon'] = '';
      $this->field_config['reteica']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_debito
      $this->field_config['total_debito']               = array();
      $this->field_config['total_debito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_debito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_debito']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_debito']['symbol_mon'] = '';
      $this->field_config['total_debito']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_debito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_credito
      $this->field_config['total_credito']               = array();
      $this->field_config['total_credito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_credito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_credito']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_credito']['symbol_mon'] = '';
      $this->field_config['total_credito']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_credito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- flete
      $this->field_config['flete']               = array();
      $this->field_config['flete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['flete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['flete']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['flete']['symbol_mon'] = '';
      $this->field_config['flete']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['flete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- seguro
      $this->field_config['seguro']               = array();
      $this->field_config['seguro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['seguro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['seguro']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['seguro']['symbol_mon'] = '';
      $this->field_config['seguro']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['seguro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- flete_contra
      $this->field_config['flete_contra']               = array();
      $this->field_config['flete_contra']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['flete_contra']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['flete_contra']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['flete_contra']['symbol_mon'] = '';
      $this->field_config['flete_contra']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['flete_contra']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- acarreos
      $this->field_config['acarreos']               = array();
      $this->field_config['acarreos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['acarreos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['acarreos']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['acarreos']['symbol_mon'] = '';
      $this->field_config['acarreos']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['acarreos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total
      $this->field_config['total']               = array();
      $this->field_config['total']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['total']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['total']['symbol_dec'] = '';
      $this->field_config['total']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['total']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- base_sin_iva
      $this->field_config['base_sin_iva']               = array();
      $this->field_config['base_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_sin_iva']['symbol_mon'] = '';
      $this->field_config['base_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- bruto_sin_iva
      $this->field_config['bruto_sin_iva']               = array();
      $this->field_config['bruto_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['bruto_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['bruto_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['bruto_sin_iva']['symbol_mon'] = '';
      $this->field_config['bruto_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['bruto_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- excento_masflete
      $this->field_config['excento_masflete']               = array();
      $this->field_config['excento_masflete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['excento_masflete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['excento_masflete']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['excento_masflete']['symbol_mon'] = '';
      $this->field_config['excento_masflete']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['excento_masflete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dpp
      $this->field_config['dpp']               = array();
      $this->field_config['dpp']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dpp']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dpp']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dpp']['symbol_mon'] = '';
      $this->field_config['dpp']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dpp']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- anticipo
      $this->field_config['anticipo']               = array();
      $this->field_config['anticipo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['anticipo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['anticipo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['anticipo']['symbol_mon'] = '';
      $this->field_config['anticipo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['anticipo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_gravado
      $this->field_config['otros_dscto_gravado']               = array();
      $this->field_config['otros_dscto_gravado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_gravado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_gravado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_gravado']['symbol_mon'] = '';
      $this->field_config['otros_dscto_gravado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_gravado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- anticipos_pendientes
      $this->field_config['anticipos_pendientes']               = array();
      $this->field_config['anticipos_pendientes']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['anticipos_pendientes']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['anticipos_pendientes']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['anticipos_pendientes']['symbol_mon'] = '';
      $this->field_config['anticipos_pendientes']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['anticipos_pendientes']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_excento
      $this->field_config['otros_dscto_excento']               = array();
      $this->field_config['otros_dscto_excento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_excento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_excento']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_excento']['symbol_mon'] = '';
      $this->field_config['otros_dscto_excento']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_excento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dscto_condicionado
      $this->field_config['dscto_condicionado']               = array();
      $this->field_config['dscto_condicionado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto_condicionado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto_condicionado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto_condicionado']['symbol_mon'] = '';
      $this->field_config['dscto_condicionado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto_condicionado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dpp_porcentaje
      $this->field_config['dpp_porcentaje']               = array();
      $this->field_config['dpp_porcentaje']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dpp_porcentaje']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dpp_porcentaje']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dpp_porcentaje']['symbol_mon'] = '';
      $this->field_config['dpp_porcentaje']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dpp_porcentaje']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- ccostos
      $this->field_config['ccostos']               = array();
      $this->field_config['ccostos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ccostos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ccostos']['symbol_dec'] = '';
      $this->field_config['ccostos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ccostos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pedido
      $this->field_config['pedido']               = array();
      $this->field_config['pedido']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pedido']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pedido']['symbol_dec'] = '';
      $this->field_config['pedido']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pedido']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha
      $this->field_config['fecha']                 = array();
      $this->field_config['fecha']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha');
      //-- fecha_limite
      $this->field_config['fecha_limite']                 = array();
      $this->field_config['fecha_limite']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_limite']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_limite']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_limite');
      //-- proveedorid
      $this->field_config['proveedorid']               = array();
      $this->field_config['proveedorid']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['proveedorid']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['proveedorid']['symbol_dec'] = '';
      $this->field_config['proveedorid']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['proveedorid']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dinero
      $this->field_config['dinero']               = array();
      $this->field_config['dinero']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dinero']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dinero']['symbol_dec'] = '';
      $this->field_config['dinero']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dinero']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- trm
      $this->field_config['trm']               = array();
      $this->field_config['trm']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['trm']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['trm']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['trm']['symbol_mon'] = '';
      $this->field_config['trm']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['trm']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- destino
      $this->field_config['destino']               = array();
      $this->field_config['destino']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['destino']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['destino']['symbol_dec'] = '';
      $this->field_config['destino']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['destino']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ivaflete
      $this->field_config['ivaflete']               = array();
      $this->field_config['ivaflete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ivaflete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ivaflete']['symbol_dec'] = '';
      $this->field_config['ivaflete']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ivaflete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ivaseguro
      $this->field_config['ivaseguro']               = array();
      $this->field_config['ivaseguro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ivaseguro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ivaseguro']['symbol_dec'] = '';
      $this->field_config['ivaseguro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ivaseguro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- identificaoc
      $this->field_config['identificaoc']               = array();
      $this->field_config['identificaoc']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['identificaoc']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['identificaoc']['symbol_dec'] = '';
      $this->field_config['identificaoc']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['identificaoc']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechacausacion
      $this->field_config['fechacausacion']                 = array();
      $this->field_config['fechacausacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fechacausacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechacausacion']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fechacausacion']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fechacausacion');
      //-- ofsolicita
      $this->field_config['ofsolicita']               = array();
      $this->field_config['ofsolicita']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ofsolicita']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ofsolicita']['symbol_dec'] = '';
      $this->field_config['ofsolicita']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ofsolicita']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_facturap
      $this->field_config['fecha_facturap']                 = array();
      $this->field_config['fecha_facturap']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_facturap']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_facturap']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_facturap');
      //-- cuenta
      $this->field_config['cuenta']               = array();
      $this->field_config['cuenta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cuenta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta']['symbol_dec'] = '';
      $this->field_config['cuenta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- state
      $this->field_config['state']               = array();
      $this->field_config['state']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['state']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['state']['symbol_dec'] = '';
      $this->field_config['state']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['state']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- numinconsistencia
      $this->field_config['numinconsistencia']               = array();
      $this->field_config['numinconsistencia']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['numinconsistencia']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['numinconsistencia']['symbol_dec'] = '';
      $this->field_config['numinconsistencia']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['numinconsistencia']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- numtraslados
      $this->field_config['numtraslados']               = array();
      $this->field_config['numtraslados']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['numtraslados']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['numtraslados']['symbol_dec'] = '';
      $this->field_config['numtraslados']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['numtraslados']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_pronto_pago
      $this->field_config['tipo_pronto_pago']               = array();
      $this->field_config['tipo_pronto_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_pronto_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_pronto_pago']['symbol_dec'] = '';
      $this->field_config['tipo_pronto_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_pronto_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cond_pago
      $this->field_config['cond_pago']               = array();
      $this->field_config['cond_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cond_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cond_pago']['symbol_dec'] = '';
      $this->field_config['cond_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cond_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- iva_acarreo
      $this->field_config['iva_acarreo']               = array();
      $this->field_config['iva_acarreo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['iva_acarreo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['iva_acarreo']['symbol_dec'] = '';
      $this->field_config['iva_acarreo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['iva_acarreo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idtrecepcion
      $this->field_config['idtrecepcion']               = array();
      $this->field_config['idtrecepcion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idtrecepcion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idtrecepcion']['symbol_dec'] = '';
      $this->field_config['idtrecepcion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idtrecepcion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- subcentro
      $this->field_config['subcentro']               = array();
      $this->field_config['subcentro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['subcentro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['subcentro']['symbol_dec'] = '';
      $this->field_config['subcentro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['subcentro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_causacion
      $this->field_config['tipo_causacion']               = array();
      $this->field_config['tipo_causacion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_causacion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_causacion']['symbol_dec'] = '';
      $this->field_config['tipo_causacion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_causacion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- flete_en_costo
      $this->field_config['flete_en_costo']               = array();
      $this->field_config['flete_en_costo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['flete_en_costo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['flete_en_costo']['symbol_dec'] = '';
      $this->field_config['flete_en_costo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['flete_en_costo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- comparado_maestro
      $this->field_config['comparado_maestro']               = array();
      $this->field_config['comparado_maestro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['comparado_maestro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['comparado_maestro']['symbol_dec'] = '';
      $this->field_config['comparado_maestro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['comparado_maestro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['Gera_log_access'] = false;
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
          if ('validate_id' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id');
          }
          if ('validate_serial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'serial');
          }
          if ('validate_factura_proveedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factura_proveedor');
          }
          if ('validate_base' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'base');
          }
          if ('validate_subtotal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subtotal');
          }
          if ('validate_valorbruto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valorbruto');
          }
          if ('validate_base_calculo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'base_calculo');
          }
          if ('validate_con_ivamas_flete' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'con_ivamas_flete');
          }
          if ('validate_cant_items' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cant_items');
          }
          if ('validate_saldo_credito' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'saldo_credito');
          }
          if ('validate_base_con_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'base_con_iva');
          }
          if ('validate_descuento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descuento');
          }
          if ('validate_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva');
          }
          if ('validate_retefuente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'retefuente');
          }
          if ('validate_reteiva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reteiva');
          }
          if ('validate_reteica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reteica');
          }
          if ('validate_total_debito' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total_debito');
          }
          if ('validate_total_credito' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total_credito');
          }
          if ('validate_flete' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'flete');
          }
          if ('validate_seguro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'seguro');
          }
          if ('validate_flete_contra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'flete_contra');
          }
          if ('validate_acarreos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'acarreos');
          }
          if ('validate_total' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total');
          }
          if ('validate_base_sin_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'base_sin_iva');
          }
          if ('validate_bruto_sin_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'bruto_sin_iva');
          }
          if ('validate_excento_masflete' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'excento_masflete');
          }
          if ('validate_dpp' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dpp');
          }
          if ('validate_anticipo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'anticipo');
          }
          if ('validate_otros_dscto_gravado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otros_dscto_gravado');
          }
          if ('validate_anticipos_pendientes' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'anticipos_pendientes');
          }
          if ('validate_otros_dscto_excento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otros_dscto_excento');
          }
          if ('validate_dscto_condicionado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto_condicionado');
          }
          if ('validate_dpp_porcentaje' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dpp_porcentaje');
          }
          if ('validate_doc' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc');
          }
          form__tmp_causa_doc_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->base = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['subtotal']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->subtotal = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['subtotal'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['valorbruto']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->valorbruto = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['valorbruto'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_calculo']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->base_calculo = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_calculo'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['con_ivamas_flete']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->con_ivamas_flete = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['con_ivamas_flete'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['cant_items']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->cant_items = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['cant_items'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['saldo_credito']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->saldo_credito = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['saldo_credito'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_con_iva']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->base_con_iva = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_con_iva'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['descuento']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->descuento = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['descuento'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['iva']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->iva = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['iva'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['retefuente']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->retefuente = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['retefuente'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['reteiva']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->reteiva = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['reteiva'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['reteica']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->reteica = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['reteica'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total_debito']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->total_debito = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total_debito'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total_credito']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->total_credito = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total_credito'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['flete']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->flete = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['flete'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['seguro']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->seguro = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['seguro'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['flete_contra']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->flete_contra = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['flete_contra'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['acarreos']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->acarreos = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['acarreos'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->total = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['total'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_sin_iva']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->base_sin_iva = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['base_sin_iva'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['bruto_sin_iva']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->bruto_sin_iva = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['bruto_sin_iva'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['excento_masflete']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->excento_masflete = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['excento_masflete'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dpp']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->dpp = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dpp'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['anticipo']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->anticipo = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['anticipo'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['otros_dscto_gravado']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->otros_dscto_gravado = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['otros_dscto_gravado'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['anticipos_pendientes']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->anticipos_pendientes = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['anticipos_pendientes'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['otros_dscto_excento']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->otros_dscto_excento = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['otros_dscto_excento'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dscto_condicionado']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->dscto_condicionado = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dscto_condicionado'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dpp_porcentaje']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->dpp_porcentaje = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']['dpp_porcentaje'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form__tmp_causa_doc_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form__tmp_causa_doc_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form__tmp_causa_doc_mob_pack_ajax_response();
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
          form__tmp_causa_doc_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form__tmp_causa_doc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form__tmp_causa_doc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form__tmp_causa_doc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form__tmp_causa_doc_mob_pack_ajax_response();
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
           case 'id':
               return "Id";
               break;
           case 'serial':
               return "Causación :";
               break;
           case 'factura_proveedor':
               return "Factura Proveedor";
               break;
           case 'base':
               return "Base";
               break;
           case 'subtotal':
               return "Subtotal";
               break;
           case 'valorbruto':
               return "Valorbruto";
               break;
           case 'base_calculo':
               return "Base Calculo";
               break;
           case 'con_ivamas_flete':
               return "Con Ivamas Flete";
               break;
           case 'cant_items':
               return "Cant Items";
               break;
           case 'saldo_credito':
               return "Saldo Credito";
               break;
           case 'base_con_iva':
               return "Base Con Iva";
               break;
           case 'descuento':
               return "Descuento";
               break;
           case 'iva':
               return "Iva";
               break;
           case 'retefuente':
               return "Retefuente";
               break;
           case 'reteiva':
               return "Reteiva";
               break;
           case 'reteica':
               return "Reteica";
               break;
           case 'total_debito':
               return "Total Debito";
               break;
           case 'total_credito':
               return "Total Credito";
               break;
           case 'flete':
               return "Flete";
               break;
           case 'seguro':
               return "Seguro";
               break;
           case 'flete_contra':
               return "Flete Contra";
               break;
           case 'acarreos':
               return "Acarreos";
               break;
           case 'total':
               return "Total";
               break;
           case 'base_sin_iva':
               return "Base Sin Iva";
               break;
           case 'bruto_sin_iva':
               return "Bruto Sin Iva";
               break;
           case 'excento_masflete':
               return "Excento Masflete";
               break;
           case 'dpp':
               return "Dpp";
               break;
           case 'anticipo':
               return "Anticipo";
               break;
           case 'otros_dscto_gravado':
               return "Otros Dscto Gravado";
               break;
           case 'anticipos_pendientes':
               return "Anticipos Pendientes";
               break;
           case 'otros_dscto_excento':
               return "Otros Dscto Excento";
               break;
           case 'dscto_condicionado':
               return "Dscto Condicionado";
               break;
           case 'dpp_porcentaje':
               return "Dpp Porcentaje";
               break;
           case 'doc':
               return "Archivo (Tamaño máx. 2M)";
               break;
           case 'ccostos':
               return "Ccostos";
               break;
           case 'pedido':
               return "Pedido";
               break;
           case 'fecha':
               return "Fecha";
               break;
           case 'fecha_limite':
               return "Fecha Limite";
               break;
           case 'proveedorid':
               return "Proveedorid";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'letras':
               return "Letras";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'dinero':
               return "Dinero";
               break;
           case 'trm':
               return "Trm";
               break;
           case 'destino':
               return "Destino";
               break;
           case 'ivaflete':
               return "Ivaflete";
               break;
           case 'ivaseguro':
               return "Ivaseguro";
               break;
           case 'identificaoc':
               return "Identificaoc";
               break;
           case 'fechacausacion':
               return "Fechacausacion";
               break;
           case 'usuariocausacion':
               return "Usuariocausacion";
               break;
           case 'ofsolicita':
               return "Ofsolicita";
               break;
           case 'fecha_facturap':
               return "Fecha Facturap";
               break;
           case 'cuenta':
               return "Cuenta";
               break;
           case 'inconsistencia':
               return "Inconsistencia";
               break;
           case 'state':
               return "State";
               break;
           case 'numinconsistencia':
               return "Numinconsistencia";
               break;
           case 'numtraslados':
               return "Numtraslados";
               break;
           case 'tipo_pronto_pago':
               return "Tipo Pronto Pago";
               break;
           case 'cond_pago':
               return "Cond Pago";
               break;
           case 'iva_acarreo':
               return "Iva Acarreo";
               break;
           case 'prefijo':
               return "Prefijo";
               break;
           case 'idtrecepcion':
               return "Idtrecepcion";
               break;
           case 'subcentro':
               return "Subcentro";
               break;
           case 'mov_dinamico':
               return "Mov Dinamico";
               break;
           case 'tipo_causacion':
               return "Tipo Causacion";
               break;
           case 'flete_en_costo':
               return "Flete En Costo";
               break;
           case 'descripcion_mov':
               return "Descripcion Mov";
               break;
           case 'comparado_maestro':
               return "Comparado Maestro";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form__tmp_causa_doc_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form__tmp_causa_doc_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form__tmp_causa_doc_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form__tmp_causa_doc_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id' == $filtro)
        $this->ValidateField_id($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'serial' == $filtro)
        $this->ValidateField_serial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factura_proveedor' == $filtro)
        $this->ValidateField_factura_proveedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'base' == $filtro)
        $this->ValidateField_base($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subtotal' == $filtro)
        $this->ValidateField_subtotal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valorbruto' == $filtro)
        $this->ValidateField_valorbruto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'base_calculo' == $filtro)
        $this->ValidateField_base_calculo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'con_ivamas_flete' == $filtro)
        $this->ValidateField_con_ivamas_flete($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cant_items' == $filtro)
        $this->ValidateField_cant_items($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'saldo_credito' == $filtro)
        $this->ValidateField_saldo_credito($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'base_con_iva' == $filtro)
        $this->ValidateField_base_con_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descuento' == $filtro)
        $this->ValidateField_descuento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva' == $filtro)
        $this->ValidateField_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'retefuente' == $filtro)
        $this->ValidateField_retefuente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reteiva' == $filtro)
        $this->ValidateField_reteiva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reteica' == $filtro)
        $this->ValidateField_reteica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total_debito' == $filtro)
        $this->ValidateField_total_debito($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total_credito' == $filtro)
        $this->ValidateField_total_credito($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'flete' == $filtro)
        $this->ValidateField_flete($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'seguro' == $filtro)
        $this->ValidateField_seguro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'flete_contra' == $filtro)
        $this->ValidateField_flete_contra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'acarreos' == $filtro)
        $this->ValidateField_acarreos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total' == $filtro)
        $this->ValidateField_total($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'base_sin_iva' == $filtro)
        $this->ValidateField_base_sin_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'bruto_sin_iva' == $filtro)
        $this->ValidateField_bruto_sin_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'excento_masflete' == $filtro)
        $this->ValidateField_excento_masflete($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dpp' == $filtro)
        $this->ValidateField_dpp($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'anticipo' == $filtro)
        $this->ValidateField_anticipo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otros_dscto_gravado' == $filtro)
        $this->ValidateField_otros_dscto_gravado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'anticipos_pendientes' == $filtro)
        $this->ValidateField_anticipos_pendientes($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otros_dscto_excento' == $filtro)
        $this->ValidateField_otros_dscto_excento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_condicionado' == $filtro)
        $this->ValidateField_dscto_condicionado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dpp_porcentaje' == $filtro)
        $this->ValidateField_dpp_porcentaje($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'doc' == $filtro)
        $this->ValidateField_doc($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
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
                  $hasError = true;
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
                  $hasError = true;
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
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id

    function ValidateField_serial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->serial) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Causación : " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['serial']))
              {
                  $Campos_Erros['serial'] = array();
              }
              $Campos_Erros['serial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['serial']) || !is_array($this->NM_ajax_info['errList']['serial']))
              {
                  $this->NM_ajax_info['errList']['serial'] = array();
              }
              $this->NM_ajax_info['errList']['serial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'serial';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_serial

    function ValidateField_factura_proveedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->factura_proveedor) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Factura Proveedor " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['factura_proveedor']))
              {
                  $Campos_Erros['factura_proveedor'] = array();
              }
              $Campos_Erros['factura_proveedor'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['factura_proveedor']) || !is_array($this->NM_ajax_info['errList']['factura_proveedor']))
              {
                  $this->NM_ajax_info['errList']['factura_proveedor'] = array();
              }
              $this->NM_ajax_info['errList']['factura_proveedor'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'factura_proveedor';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_factura_proveedor

    function ValidateField_base(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->base == "")  
      { 
          $this->base = 0;
          $this->sc_force_zero[] = 'base';
      } 
      if (!empty($this->field_config['base']['symbol_dec']))
      {
          $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']); 
          nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']) ; 
          if ('.' == substr($this->base, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->base, 1)))
              {
                  $this->base = '';
              }
              else
              {
                  $this->base = '0' . $this->base;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->base != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->base) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['base']))
                  {
                      $Campos_Erros['base'] = array();
                  }
                  $Campos_Erros['base'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['base']) || !is_array($this->NM_ajax_info['errList']['base']))
                  {
                      $this->NM_ajax_info['errList']['base'] = array();
                  }
                  $this->NM_ajax_info['errList']['base'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->base, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base; " ; 
                  if (!isset($Campos_Erros['base']))
                  {
                      $Campos_Erros['base'] = array();
                  }
                  $Campos_Erros['base'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['base']) || !is_array($this->NM_ajax_info['errList']['base']))
                  {
                      $this->NM_ajax_info['errList']['base'] = array();
                  }
                  $this->NM_ajax_info['errList']['base'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'base';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_base

    function ValidateField_subtotal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->subtotal == "")  
      { 
          $this->subtotal = 0;
          $this->sc_force_zero[] = 'subtotal';
      } 
      if (!empty($this->field_config['subtotal']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']); 
          nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']) ; 
          if ('.' == substr($this->subtotal, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->subtotal, 1)))
              {
                  $this->subtotal = '';
              }
              else
              {
                  $this->subtotal = '0' . $this->subtotal;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->subtotal != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->subtotal) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['subtotal']))
                  {
                      $Campos_Erros['subtotal'] = array();
                  }
                  $Campos_Erros['subtotal'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['subtotal']) || !is_array($this->NM_ajax_info['errList']['subtotal']))
                  {
                      $this->NM_ajax_info['errList']['subtotal'] = array();
                  }
                  $this->NM_ajax_info['errList']['subtotal'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->subtotal, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal; " ; 
                  if (!isset($Campos_Erros['subtotal']))
                  {
                      $Campos_Erros['subtotal'] = array();
                  }
                  $Campos_Erros['subtotal'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['subtotal']) || !is_array($this->NM_ajax_info['errList']['subtotal']))
                  {
                      $this->NM_ajax_info['errList']['subtotal'] = array();
                  }
                  $this->NM_ajax_info['errList']['subtotal'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'subtotal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_subtotal

    function ValidateField_valorbruto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->valorbruto == "")  
      { 
          $this->valorbruto = 0;
          $this->sc_force_zero[] = 'valorbruto';
      } 
      if (!empty($this->field_config['valorbruto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp'], $this->field_config['valorbruto']['symbol_mon']); 
          nm_limpa_valor($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp']) ; 
          if ('.' == substr($this->valorbruto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valorbruto, 1)))
              {
                  $this->valorbruto = '';
              }
              else
              {
                  $this->valorbruto = '0' . $this->valorbruto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valorbruto != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->valorbruto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valorbruto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valorbruto']))
                  {
                      $Campos_Erros['valorbruto'] = array();
                  }
                  $Campos_Erros['valorbruto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valorbruto']) || !is_array($this->NM_ajax_info['errList']['valorbruto']))
                  {
                      $this->NM_ajax_info['errList']['valorbruto'] = array();
                  }
                  $this->NM_ajax_info['errList']['valorbruto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valorbruto, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valorbruto; " ; 
                  if (!isset($Campos_Erros['valorbruto']))
                  {
                      $Campos_Erros['valorbruto'] = array();
                  }
                  $Campos_Erros['valorbruto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valorbruto']) || !is_array($this->NM_ajax_info['errList']['valorbruto']))
                  {
                      $this->NM_ajax_info['errList']['valorbruto'] = array();
                  }
                  $this->NM_ajax_info['errList']['valorbruto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valorbruto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valorbruto

    function ValidateField_base_calculo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->base_calculo == "")  
      { 
          $this->base_calculo = 0;
          $this->sc_force_zero[] = 'base_calculo';
      } 
      if (!empty($this->field_config['base_calculo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']); 
          nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']) ; 
          if ('.' == substr($this->base_calculo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->base_calculo, 1)))
              {
                  $this->base_calculo = '';
              }
              else
              {
                  $this->base_calculo = '0' . $this->base_calculo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->base_calculo != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->base_calculo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Calculo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['base_calculo']))
                  {
                      $Campos_Erros['base_calculo'] = array();
                  }
                  $Campos_Erros['base_calculo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['base_calculo']) || !is_array($this->NM_ajax_info['errList']['base_calculo']))
                  {
                      $this->NM_ajax_info['errList']['base_calculo'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_calculo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->base_calculo, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Calculo; " ; 
                  if (!isset($Campos_Erros['base_calculo']))
                  {
                      $Campos_Erros['base_calculo'] = array();
                  }
                  $Campos_Erros['base_calculo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['base_calculo']) || !is_array($this->NM_ajax_info['errList']['base_calculo']))
                  {
                      $this->NM_ajax_info['errList']['base_calculo'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_calculo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'base_calculo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_base_calculo

    function ValidateField_con_ivamas_flete(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->con_ivamas_flete == "")  
      { 
          $this->con_ivamas_flete = 0;
          $this->sc_force_zero[] = 'con_ivamas_flete';
      } 
      if (!empty($this->field_config['con_ivamas_flete']['symbol_dec']))
      {
          $this->sc_remove_currency($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp'], $this->field_config['con_ivamas_flete']['symbol_mon']); 
          nm_limpa_valor($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp']) ; 
          if ('.' == substr($this->con_ivamas_flete, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->con_ivamas_flete, 1)))
              {
                  $this->con_ivamas_flete = '';
              }
              else
              {
                  $this->con_ivamas_flete = '0' . $this->con_ivamas_flete;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->con_ivamas_flete != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->con_ivamas_flete) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Con Ivamas Flete: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['con_ivamas_flete']))
                  {
                      $Campos_Erros['con_ivamas_flete'] = array();
                  }
                  $Campos_Erros['con_ivamas_flete'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['con_ivamas_flete']) || !is_array($this->NM_ajax_info['errList']['con_ivamas_flete']))
                  {
                      $this->NM_ajax_info['errList']['con_ivamas_flete'] = array();
                  }
                  $this->NM_ajax_info['errList']['con_ivamas_flete'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->con_ivamas_flete, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Con Ivamas Flete; " ; 
                  if (!isset($Campos_Erros['con_ivamas_flete']))
                  {
                      $Campos_Erros['con_ivamas_flete'] = array();
                  }
                  $Campos_Erros['con_ivamas_flete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['con_ivamas_flete']) || !is_array($this->NM_ajax_info['errList']['con_ivamas_flete']))
                  {
                      $this->NM_ajax_info['errList']['con_ivamas_flete'] = array();
                  }
                  $this->NM_ajax_info['errList']['con_ivamas_flete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'con_ivamas_flete';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_con_ivamas_flete

    function ValidateField_cant_items(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cant_items == "")  
      { 
          $this->cant_items = 0;
          $this->sc_force_zero[] = 'cant_items';
      } 
      if (!empty($this->field_config['cant_items']['symbol_dec']))
      {
          $this->sc_remove_currency($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp'], $this->field_config['cant_items']['symbol_mon']); 
          nm_limpa_valor($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp']) ; 
          if ('.' == substr($this->cant_items, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cant_items, 1)))
              {
                  $this->cant_items = '';
              }
              else
              {
                  $this->cant_items = '0' . $this->cant_items;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cant_items != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cant_items) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant Items: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cant_items']))
                  {
                      $Campos_Erros['cant_items'] = array();
                  }
                  $Campos_Erros['cant_items'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cant_items']) || !is_array($this->NM_ajax_info['errList']['cant_items']))
                  {
                      $this->NM_ajax_info['errList']['cant_items'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_items'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cant_items, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant Items; " ; 
                  if (!isset($Campos_Erros['cant_items']))
                  {
                      $Campos_Erros['cant_items'] = array();
                  }
                  $Campos_Erros['cant_items'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cant_items']) || !is_array($this->NM_ajax_info['errList']['cant_items']))
                  {
                      $this->NM_ajax_info['errList']['cant_items'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_items'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cant_items';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cant_items

    function ValidateField_saldo_credito(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->saldo_credito == "")  
      { 
          $this->saldo_credito = 0;
          $this->sc_force_zero[] = 'saldo_credito';
      } 
      if (!empty($this->field_config['saldo_credito']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_mon']); 
          nm_limpa_valor($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp']) ; 
          if ('.' == substr($this->saldo_credito, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->saldo_credito, 1)))
              {
                  $this->saldo_credito = '';
              }
              else
              {
                  $this->saldo_credito = '0' . $this->saldo_credito;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->saldo_credito != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->saldo_credito) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo Credito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['saldo_credito']))
                  {
                      $Campos_Erros['saldo_credito'] = array();
                  }
                  $Campos_Erros['saldo_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['saldo_credito']) || !is_array($this->NM_ajax_info['errList']['saldo_credito']))
                  {
                      $this->NM_ajax_info['errList']['saldo_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->saldo_credito, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo Credito; " ; 
                  if (!isset($Campos_Erros['saldo_credito']))
                  {
                      $Campos_Erros['saldo_credito'] = array();
                  }
                  $Campos_Erros['saldo_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['saldo_credito']) || !is_array($this->NM_ajax_info['errList']['saldo_credito']))
                  {
                      $this->NM_ajax_info['errList']['saldo_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'saldo_credito';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_saldo_credito

    function ValidateField_base_con_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->base_con_iva == "")  
      { 
          $this->base_con_iva = 0;
          $this->sc_force_zero[] = 'base_con_iva';
      } 
      if (!empty($this->field_config['base_con_iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']); 
          nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']) ; 
          if ('.' == substr($this->base_con_iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->base_con_iva, 1)))
              {
                  $this->base_con_iva = '';
              }
              else
              {
                  $this->base_con_iva = '0' . $this->base_con_iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->base_con_iva != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->base_con_iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Con Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['base_con_iva']))
                  {
                      $Campos_Erros['base_con_iva'] = array();
                  }
                  $Campos_Erros['base_con_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['base_con_iva']) || !is_array($this->NM_ajax_info['errList']['base_con_iva']))
                  {
                      $this->NM_ajax_info['errList']['base_con_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_con_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->base_con_iva, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Con Iva; " ; 
                  if (!isset($Campos_Erros['base_con_iva']))
                  {
                      $Campos_Erros['base_con_iva'] = array();
                  }
                  $Campos_Erros['base_con_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['base_con_iva']) || !is_array($this->NM_ajax_info['errList']['base_con_iva']))
                  {
                      $this->NM_ajax_info['errList']['base_con_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_con_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'base_con_iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_base_con_iva

    function ValidateField_descuento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->descuento == "")  
      { 
          $this->descuento = 0;
          $this->sc_force_zero[] = 'descuento';
      } 
      nm_limpa_numero($this->descuento, $this->field_config['descuento']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->descuento != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->descuento) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Descuento: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['descuento']))
                  {
                      $Campos_Erros['descuento'] = array();
                  }
                  $Campos_Erros['descuento'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['descuento']) || !is_array($this->NM_ajax_info['errList']['descuento']))
                  {
                      $this->NM_ajax_info['errList']['descuento'] = array();
                  }
                  $this->NM_ajax_info['errList']['descuento'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->descuento, 12, 0, -0, 999999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Descuento; " ; 
                  if (!isset($Campos_Erros['descuento']))
                  {
                      $Campos_Erros['descuento'] = array();
                  }
                  $Campos_Erros['descuento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['descuento']) || !is_array($this->NM_ajax_info['errList']['descuento']))
                  {
                      $this->NM_ajax_info['errList']['descuento'] = array();
                  }
                  $this->NM_ajax_info['errList']['descuento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'descuento';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_descuento

    function ValidateField_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->iva == "")  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      nm_limpa_numero($this->iva, $this->field_config['iva']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->iva, 12, 0, -0, 999999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva; " ; 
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

    function ValidateField_retefuente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->retefuente == "")  
      { 
          $this->retefuente = 0;
          $this->sc_force_zero[] = 'retefuente';
      } 
      if (!empty($this->field_config['retefuente']['symbol_dec']))
      {
          $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']); 
          nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']) ; 
          if ('.' == substr($this->retefuente, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->retefuente, 1)))
              {
                  $this->retefuente = '';
              }
              else
              {
                  $this->retefuente = '0' . $this->retefuente;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->retefuente != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->retefuente) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retefuente: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['retefuente']))
                  {
                      $Campos_Erros['retefuente'] = array();
                  }
                  $Campos_Erros['retefuente'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['retefuente']) || !is_array($this->NM_ajax_info['errList']['retefuente']))
                  {
                      $this->NM_ajax_info['errList']['retefuente'] = array();
                  }
                  $this->NM_ajax_info['errList']['retefuente'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->retefuente, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retefuente; " ; 
                  if (!isset($Campos_Erros['retefuente']))
                  {
                      $Campos_Erros['retefuente'] = array();
                  }
                  $Campos_Erros['retefuente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['retefuente']) || !is_array($this->NM_ajax_info['errList']['retefuente']))
                  {
                      $this->NM_ajax_info['errList']['retefuente'] = array();
                  }
                  $this->NM_ajax_info['errList']['retefuente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'retefuente';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_retefuente

    function ValidateField_reteiva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->reteiva == "")  
      { 
          $this->reteiva = 0;
          $this->sc_force_zero[] = 'reteiva';
      } 
      if (!empty($this->field_config['reteiva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']); 
          nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']) ; 
          if ('.' == substr($this->reteiva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->reteiva, 1)))
              {
                  $this->reteiva = '';
              }
              else
              {
                  $this->reteiva = '0' . $this->reteiva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->reteiva != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->reteiva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteiva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['reteiva']))
                  {
                      $Campos_Erros['reteiva'] = array();
                  }
                  $Campos_Erros['reteiva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['reteiva']) || !is_array($this->NM_ajax_info['errList']['reteiva']))
                  {
                      $this->NM_ajax_info['errList']['reteiva'] = array();
                  }
                  $this->NM_ajax_info['errList']['reteiva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->reteiva, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteiva; " ; 
                  if (!isset($Campos_Erros['reteiva']))
                  {
                      $Campos_Erros['reteiva'] = array();
                  }
                  $Campos_Erros['reteiva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['reteiva']) || !is_array($this->NM_ajax_info['errList']['reteiva']))
                  {
                      $this->NM_ajax_info['errList']['reteiva'] = array();
                  }
                  $this->NM_ajax_info['errList']['reteiva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'reteiva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_reteiva

    function ValidateField_reteica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->reteica == "")  
      { 
          $this->reteica = 0;
          $this->sc_force_zero[] = 'reteica';
      } 
      if (!empty($this->field_config['reteica']['symbol_dec']))
      {
          $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']); 
          nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']) ; 
          if ('.' == substr($this->reteica, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->reteica, 1)))
              {
                  $this->reteica = '';
              }
              else
              {
                  $this->reteica = '0' . $this->reteica;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->reteica != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->reteica) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteica: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['reteica']))
                  {
                      $Campos_Erros['reteica'] = array();
                  }
                  $Campos_Erros['reteica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['reteica']) || !is_array($this->NM_ajax_info['errList']['reteica']))
                  {
                      $this->NM_ajax_info['errList']['reteica'] = array();
                  }
                  $this->NM_ajax_info['errList']['reteica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->reteica, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteica; " ; 
                  if (!isset($Campos_Erros['reteica']))
                  {
                      $Campos_Erros['reteica'] = array();
                  }
                  $Campos_Erros['reteica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['reteica']) || !is_array($this->NM_ajax_info['errList']['reteica']))
                  {
                      $this->NM_ajax_info['errList']['reteica'] = array();
                  }
                  $this->NM_ajax_info['errList']['reteica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'reteica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_reteica

    function ValidateField_total_debito(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->total_debito == "")  
      { 
          $this->total_debito = 0;
          $this->sc_force_zero[] = 'total_debito';
      } 
      if (!empty($this->field_config['total_debito']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp'], $this->field_config['total_debito']['symbol_mon']); 
          nm_limpa_valor($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp']) ; 
          if ('.' == substr($this->total_debito, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->total_debito, 1)))
              {
                  $this->total_debito = '';
              }
              else
              {
                  $this->total_debito = '0' . $this->total_debito;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total_debito != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->total_debito) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Debito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['total_debito']))
                  {
                      $Campos_Erros['total_debito'] = array();
                  }
                  $Campos_Erros['total_debito'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['total_debito']) || !is_array($this->NM_ajax_info['errList']['total_debito']))
                  {
                      $this->NM_ajax_info['errList']['total_debito'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_debito'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->total_debito, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Debito; " ; 
                  if (!isset($Campos_Erros['total_debito']))
                  {
                      $Campos_Erros['total_debito'] = array();
                  }
                  $Campos_Erros['total_debito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['total_debito']) || !is_array($this->NM_ajax_info['errList']['total_debito']))
                  {
                      $this->NM_ajax_info['errList']['total_debito'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_debito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'total_debito';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_total_debito

    function ValidateField_total_credito(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->total_credito == "")  
      { 
          $this->total_credito = 0;
          $this->sc_force_zero[] = 'total_credito';
      } 
      if (!empty($this->field_config['total_credito']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp'], $this->field_config['total_credito']['symbol_mon']); 
          nm_limpa_valor($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp']) ; 
          if ('.' == substr($this->total_credito, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->total_credito, 1)))
              {
                  $this->total_credito = '';
              }
              else
              {
                  $this->total_credito = '0' . $this->total_credito;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total_credito != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->total_credito) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Credito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['total_credito']))
                  {
                      $Campos_Erros['total_credito'] = array();
                  }
                  $Campos_Erros['total_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['total_credito']) || !is_array($this->NM_ajax_info['errList']['total_credito']))
                  {
                      $this->NM_ajax_info['errList']['total_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->total_credito, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Credito; " ; 
                  if (!isset($Campos_Erros['total_credito']))
                  {
                      $Campos_Erros['total_credito'] = array();
                  }
                  $Campos_Erros['total_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['total_credito']) || !is_array($this->NM_ajax_info['errList']['total_credito']))
                  {
                      $this->NM_ajax_info['errList']['total_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'total_credito';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_total_credito

    function ValidateField_flete(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->flete == "")  
      { 
          $this->flete = 0;
          $this->sc_force_zero[] = 'flete';
      } 
      if (!empty($this->field_config['flete']['symbol_dec']))
      {
          $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']); 
          nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']) ; 
          if ('.' == substr($this->flete, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->flete, 1)))
              {
                  $this->flete = '';
              }
              else
              {
                  $this->flete = '0' . $this->flete;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->flete != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->flete) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Flete: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['flete']))
                  {
                      $Campos_Erros['flete'] = array();
                  }
                  $Campos_Erros['flete'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['flete']) || !is_array($this->NM_ajax_info['errList']['flete']))
                  {
                      $this->NM_ajax_info['errList']['flete'] = array();
                  }
                  $this->NM_ajax_info['errList']['flete'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->flete, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Flete; " ; 
                  if (!isset($Campos_Erros['flete']))
                  {
                      $Campos_Erros['flete'] = array();
                  }
                  $Campos_Erros['flete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['flete']) || !is_array($this->NM_ajax_info['errList']['flete']))
                  {
                      $this->NM_ajax_info['errList']['flete'] = array();
                  }
                  $this->NM_ajax_info['errList']['flete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'flete';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_flete

    function ValidateField_seguro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->seguro == "")  
      { 
          $this->seguro = 0;
          $this->sc_force_zero[] = 'seguro';
      } 
      if (!empty($this->field_config['seguro']['symbol_dec']))
      {
          $this->sc_remove_currency($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp'], $this->field_config['seguro']['symbol_mon']); 
          nm_limpa_valor($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp']) ; 
          if ('.' == substr($this->seguro, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->seguro, 1)))
              {
                  $this->seguro = '';
              }
              else
              {
                  $this->seguro = '0' . $this->seguro;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->seguro != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->seguro) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Seguro: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['seguro']))
                  {
                      $Campos_Erros['seguro'] = array();
                  }
                  $Campos_Erros['seguro'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['seguro']) || !is_array($this->NM_ajax_info['errList']['seguro']))
                  {
                      $this->NM_ajax_info['errList']['seguro'] = array();
                  }
                  $this->NM_ajax_info['errList']['seguro'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->seguro, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Seguro; " ; 
                  if (!isset($Campos_Erros['seguro']))
                  {
                      $Campos_Erros['seguro'] = array();
                  }
                  $Campos_Erros['seguro'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['seguro']) || !is_array($this->NM_ajax_info['errList']['seguro']))
                  {
                      $this->NM_ajax_info['errList']['seguro'] = array();
                  }
                  $this->NM_ajax_info['errList']['seguro'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'seguro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_seguro

    function ValidateField_flete_contra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->flete_contra == "")  
      { 
          $this->flete_contra = 0;
          $this->sc_force_zero[] = 'flete_contra';
      } 
      if (!empty($this->field_config['flete_contra']['symbol_dec']))
      {
          $this->sc_remove_currency($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp'], $this->field_config['flete_contra']['symbol_mon']); 
          nm_limpa_valor($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp']) ; 
          if ('.' == substr($this->flete_contra, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->flete_contra, 1)))
              {
                  $this->flete_contra = '';
              }
              else
              {
                  $this->flete_contra = '0' . $this->flete_contra;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->flete_contra != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->flete_contra) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Flete Contra: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['flete_contra']))
                  {
                      $Campos_Erros['flete_contra'] = array();
                  }
                  $Campos_Erros['flete_contra'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['flete_contra']) || !is_array($this->NM_ajax_info['errList']['flete_contra']))
                  {
                      $this->NM_ajax_info['errList']['flete_contra'] = array();
                  }
                  $this->NM_ajax_info['errList']['flete_contra'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->flete_contra, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Flete Contra; " ; 
                  if (!isset($Campos_Erros['flete_contra']))
                  {
                      $Campos_Erros['flete_contra'] = array();
                  }
                  $Campos_Erros['flete_contra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['flete_contra']) || !is_array($this->NM_ajax_info['errList']['flete_contra']))
                  {
                      $this->NM_ajax_info['errList']['flete_contra'] = array();
                  }
                  $this->NM_ajax_info['errList']['flete_contra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'flete_contra';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_flete_contra

    function ValidateField_acarreos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->acarreos == "")  
      { 
          $this->acarreos = 0;
          $this->sc_force_zero[] = 'acarreos';
      } 
      if (!empty($this->field_config['acarreos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp'], $this->field_config['acarreos']['symbol_mon']); 
          nm_limpa_valor($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp']) ; 
          if ('.' == substr($this->acarreos, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->acarreos, 1)))
              {
                  $this->acarreos = '';
              }
              else
              {
                  $this->acarreos = '0' . $this->acarreos;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->acarreos != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->acarreos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Acarreos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['acarreos']))
                  {
                      $Campos_Erros['acarreos'] = array();
                  }
                  $Campos_Erros['acarreos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['acarreos']) || !is_array($this->NM_ajax_info['errList']['acarreos']))
                  {
                      $this->NM_ajax_info['errList']['acarreos'] = array();
                  }
                  $this->NM_ajax_info['errList']['acarreos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->acarreos, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Acarreos; " ; 
                  if (!isset($Campos_Erros['acarreos']))
                  {
                      $Campos_Erros['acarreos'] = array();
                  }
                  $Campos_Erros['acarreos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['acarreos']) || !is_array($this->NM_ajax_info['errList']['acarreos']))
                  {
                      $this->NM_ajax_info['errList']['acarreos'] = array();
                  }
                  $this->NM_ajax_info['errList']['acarreos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'acarreos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_acarreos

    function ValidateField_total(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->total == "")  
      { 
          $this->total = 0;
          $this->sc_force_zero[] = 'total';
      } 
      nm_limpa_numero($this->total, $this->field_config['total']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->total) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->total, 12, 0, -0, 999999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total; " ; 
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

    function ValidateField_base_sin_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->base_sin_iva == "")  
      { 
          $this->base_sin_iva = 0;
          $this->sc_force_zero[] = 'base_sin_iva';
      } 
      if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']); 
          nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']) ; 
          if ('.' == substr($this->base_sin_iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->base_sin_iva, 1)))
              {
                  $this->base_sin_iva = '';
              }
              else
              {
                  $this->base_sin_iva = '0' . $this->base_sin_iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->base_sin_iva != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->base_sin_iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Sin Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['base_sin_iva']))
                  {
                      $Campos_Erros['base_sin_iva'] = array();
                  }
                  $Campos_Erros['base_sin_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['base_sin_iva']) || !is_array($this->NM_ajax_info['errList']['base_sin_iva']))
                  {
                      $this->NM_ajax_info['errList']['base_sin_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_sin_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->base_sin_iva, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Base Sin Iva; " ; 
                  if (!isset($Campos_Erros['base_sin_iva']))
                  {
                      $Campos_Erros['base_sin_iva'] = array();
                  }
                  $Campos_Erros['base_sin_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['base_sin_iva']) || !is_array($this->NM_ajax_info['errList']['base_sin_iva']))
                  {
                      $this->NM_ajax_info['errList']['base_sin_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['base_sin_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'base_sin_iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_base_sin_iva

    function ValidateField_bruto_sin_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->bruto_sin_iva == "")  
      { 
          $this->bruto_sin_iva = 0;
          $this->sc_force_zero[] = 'bruto_sin_iva';
      } 
      if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']); 
          nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']) ; 
          if ('.' == substr($this->bruto_sin_iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->bruto_sin_iva, 1)))
              {
                  $this->bruto_sin_iva = '';
              }
              else
              {
                  $this->bruto_sin_iva = '0' . $this->bruto_sin_iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->bruto_sin_iva != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->bruto_sin_iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bruto Sin Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['bruto_sin_iva']))
                  {
                      $Campos_Erros['bruto_sin_iva'] = array();
                  }
                  $Campos_Erros['bruto_sin_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['bruto_sin_iva']) || !is_array($this->NM_ajax_info['errList']['bruto_sin_iva']))
                  {
                      $this->NM_ajax_info['errList']['bruto_sin_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['bruto_sin_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->bruto_sin_iva, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bruto Sin Iva; " ; 
                  if (!isset($Campos_Erros['bruto_sin_iva']))
                  {
                      $Campos_Erros['bruto_sin_iva'] = array();
                  }
                  $Campos_Erros['bruto_sin_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['bruto_sin_iva']) || !is_array($this->NM_ajax_info['errList']['bruto_sin_iva']))
                  {
                      $this->NM_ajax_info['errList']['bruto_sin_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['bruto_sin_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'bruto_sin_iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_bruto_sin_iva

    function ValidateField_excento_masflete(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->excento_masflete == "")  
      { 
          $this->excento_masflete = 0;
          $this->sc_force_zero[] = 'excento_masflete';
      } 
      if (!empty($this->field_config['excento_masflete']['symbol_dec']))
      {
          $this->sc_remove_currency($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp'], $this->field_config['excento_masflete']['symbol_mon']); 
          nm_limpa_valor($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp']) ; 
          if ('.' == substr($this->excento_masflete, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->excento_masflete, 1)))
              {
                  $this->excento_masflete = '';
              }
              else
              {
                  $this->excento_masflete = '0' . $this->excento_masflete;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->excento_masflete != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->excento_masflete) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Excento Masflete: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['excento_masflete']))
                  {
                      $Campos_Erros['excento_masflete'] = array();
                  }
                  $Campos_Erros['excento_masflete'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['excento_masflete']) || !is_array($this->NM_ajax_info['errList']['excento_masflete']))
                  {
                      $this->NM_ajax_info['errList']['excento_masflete'] = array();
                  }
                  $this->NM_ajax_info['errList']['excento_masflete'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->excento_masflete, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Excento Masflete; " ; 
                  if (!isset($Campos_Erros['excento_masflete']))
                  {
                      $Campos_Erros['excento_masflete'] = array();
                  }
                  $Campos_Erros['excento_masflete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['excento_masflete']) || !is_array($this->NM_ajax_info['errList']['excento_masflete']))
                  {
                      $this->NM_ajax_info['errList']['excento_masflete'] = array();
                  }
                  $this->NM_ajax_info['errList']['excento_masflete'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'excento_masflete';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_excento_masflete

    function ValidateField_dpp(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dpp == "")  
      { 
          $this->dpp = 0;
          $this->sc_force_zero[] = 'dpp';
      } 
      if (!empty($this->field_config['dpp']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp'], $this->field_config['dpp']['symbol_mon']); 
          nm_limpa_valor($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp']) ; 
          if ('.' == substr($this->dpp, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dpp, 1)))
              {
                  $this->dpp = '';
              }
              else
              {
                  $this->dpp = '0' . $this->dpp;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dpp != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dpp) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dpp: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dpp']))
                  {
                      $Campos_Erros['dpp'] = array();
                  }
                  $Campos_Erros['dpp'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dpp']) || !is_array($this->NM_ajax_info['errList']['dpp']))
                  {
                      $this->NM_ajax_info['errList']['dpp'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dpp, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dpp; " ; 
                  if (!isset($Campos_Erros['dpp']))
                  {
                      $Campos_Erros['dpp'] = array();
                  }
                  $Campos_Erros['dpp'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dpp']) || !is_array($this->NM_ajax_info['errList']['dpp']))
                  {
                      $this->NM_ajax_info['errList']['dpp'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dpp';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dpp

    function ValidateField_anticipo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->anticipo == "")  
      { 
          $this->anticipo = 0;
          $this->sc_force_zero[] = 'anticipo';
      } 
      if (!empty($this->field_config['anticipo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_mon']); 
          nm_limpa_valor($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp']) ; 
          if ('.' == substr($this->anticipo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->anticipo, 1)))
              {
                  $this->anticipo = '';
              }
              else
              {
                  $this->anticipo = '0' . $this->anticipo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->anticipo != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->anticipo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Anticipo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['anticipo']))
                  {
                      $Campos_Erros['anticipo'] = array();
                  }
                  $Campos_Erros['anticipo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['anticipo']) || !is_array($this->NM_ajax_info['errList']['anticipo']))
                  {
                      $this->NM_ajax_info['errList']['anticipo'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->anticipo, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Anticipo; " ; 
                  if (!isset($Campos_Erros['anticipo']))
                  {
                      $Campos_Erros['anticipo'] = array();
                  }
                  $Campos_Erros['anticipo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['anticipo']) || !is_array($this->NM_ajax_info['errList']['anticipo']))
                  {
                      $this->NM_ajax_info['errList']['anticipo'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'anticipo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_anticipo

    function ValidateField_otros_dscto_gravado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otros_dscto_gravado == "")  
      { 
          $this->otros_dscto_gravado = 0;
          $this->sc_force_zero[] = 'otros_dscto_gravado';
      } 
      if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']); 
          nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']) ; 
          if ('.' == substr($this->otros_dscto_gravado, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->otros_dscto_gravado, 1)))
              {
                  $this->otros_dscto_gravado = '';
              }
              else
              {
                  $this->otros_dscto_gravado = '0' . $this->otros_dscto_gravado;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->otros_dscto_gravado != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->otros_dscto_gravado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Dscto Gravado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['otros_dscto_gravado']))
                  {
                      $Campos_Erros['otros_dscto_gravado'] = array();
                  }
                  $Campos_Erros['otros_dscto_gravado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['otros_dscto_gravado']) || !is_array($this->NM_ajax_info['errList']['otros_dscto_gravado']))
                  {
                      $this->NM_ajax_info['errList']['otros_dscto_gravado'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_dscto_gravado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->otros_dscto_gravado, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Dscto Gravado; " ; 
                  if (!isset($Campos_Erros['otros_dscto_gravado']))
                  {
                      $Campos_Erros['otros_dscto_gravado'] = array();
                  }
                  $Campos_Erros['otros_dscto_gravado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['otros_dscto_gravado']) || !is_array($this->NM_ajax_info['errList']['otros_dscto_gravado']))
                  {
                      $this->NM_ajax_info['errList']['otros_dscto_gravado'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_dscto_gravado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otros_dscto_gravado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otros_dscto_gravado

    function ValidateField_anticipos_pendientes(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->anticipos_pendientes == "")  
      { 
          $this->anticipos_pendientes = 0;
          $this->sc_force_zero[] = 'anticipos_pendientes';
      } 
      if (!empty($this->field_config['anticipos_pendientes']['symbol_dec']))
      {
          $this->sc_remove_currency($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp'], $this->field_config['anticipos_pendientes']['symbol_mon']); 
          nm_limpa_valor($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp']) ; 
          if ('.' == substr($this->anticipos_pendientes, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->anticipos_pendientes, 1)))
              {
                  $this->anticipos_pendientes = '';
              }
              else
              {
                  $this->anticipos_pendientes = '0' . $this->anticipos_pendientes;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->anticipos_pendientes != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->anticipos_pendientes) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Anticipos Pendientes: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['anticipos_pendientes']))
                  {
                      $Campos_Erros['anticipos_pendientes'] = array();
                  }
                  $Campos_Erros['anticipos_pendientes'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['anticipos_pendientes']) || !is_array($this->NM_ajax_info['errList']['anticipos_pendientes']))
                  {
                      $this->NM_ajax_info['errList']['anticipos_pendientes'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipos_pendientes'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->anticipos_pendientes, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Anticipos Pendientes; " ; 
                  if (!isset($Campos_Erros['anticipos_pendientes']))
                  {
                      $Campos_Erros['anticipos_pendientes'] = array();
                  }
                  $Campos_Erros['anticipos_pendientes'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['anticipos_pendientes']) || !is_array($this->NM_ajax_info['errList']['anticipos_pendientes']))
                  {
                      $this->NM_ajax_info['errList']['anticipos_pendientes'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipos_pendientes'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'anticipos_pendientes';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_anticipos_pendientes

    function ValidateField_otros_dscto_excento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otros_dscto_excento == "")  
      { 
          $this->otros_dscto_excento = 0;
          $this->sc_force_zero[] = 'otros_dscto_excento';
      } 
      if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
      {
          $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']); 
          nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']) ; 
          if ('.' == substr($this->otros_dscto_excento, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->otros_dscto_excento, 1)))
              {
                  $this->otros_dscto_excento = '';
              }
              else
              {
                  $this->otros_dscto_excento = '0' . $this->otros_dscto_excento;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->otros_dscto_excento != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->otros_dscto_excento) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Dscto Excento: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['otros_dscto_excento']))
                  {
                      $Campos_Erros['otros_dscto_excento'] = array();
                  }
                  $Campos_Erros['otros_dscto_excento'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['otros_dscto_excento']) || !is_array($this->NM_ajax_info['errList']['otros_dscto_excento']))
                  {
                      $this->NM_ajax_info['errList']['otros_dscto_excento'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_dscto_excento'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->otros_dscto_excento, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Dscto Excento; " ; 
                  if (!isset($Campos_Erros['otros_dscto_excento']))
                  {
                      $Campos_Erros['otros_dscto_excento'] = array();
                  }
                  $Campos_Erros['otros_dscto_excento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['otros_dscto_excento']) || !is_array($this->NM_ajax_info['errList']['otros_dscto_excento']))
                  {
                      $this->NM_ajax_info['errList']['otros_dscto_excento'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_dscto_excento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otros_dscto_excento';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otros_dscto_excento

    function ValidateField_dscto_condicionado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto_condicionado == "")  
      { 
          $this->dscto_condicionado = 0;
          $this->sc_force_zero[] = 'dscto_condicionado';
      } 
      if (!empty($this->field_config['dscto_condicionado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp'], $this->field_config['dscto_condicionado']['symbol_mon']); 
          nm_limpa_valor($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp']) ; 
          if ('.' == substr($this->dscto_condicionado, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dscto_condicionado, 1)))
              {
                  $this->dscto_condicionado = '';
              }
              else
              {
                  $this->dscto_condicionado = '0' . $this->dscto_condicionado;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto_condicionado != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dscto_condicionado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto Condicionado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto_condicionado']))
                  {
                      $Campos_Erros['dscto_condicionado'] = array();
                  }
                  $Campos_Erros['dscto_condicionado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto_condicionado']) || !is_array($this->NM_ajax_info['errList']['dscto_condicionado']))
                  {
                      $this->NM_ajax_info['errList']['dscto_condicionado'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_condicionado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto_condicionado, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto Condicionado; " ; 
                  if (!isset($Campos_Erros['dscto_condicionado']))
                  {
                      $Campos_Erros['dscto_condicionado'] = array();
                  }
                  $Campos_Erros['dscto_condicionado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto_condicionado']) || !is_array($this->NM_ajax_info['errList']['dscto_condicionado']))
                  {
                      $this->NM_ajax_info['errList']['dscto_condicionado'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_condicionado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto_condicionado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto_condicionado

    function ValidateField_dpp_porcentaje(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dpp_porcentaje == "")  
      { 
          $this->dpp_porcentaje = 0;
          $this->sc_force_zero[] = 'dpp_porcentaje';
      } 
      if (!empty($this->field_config['dpp_porcentaje']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp'], $this->field_config['dpp_porcentaje']['symbol_mon']); 
          nm_limpa_valor($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp']) ; 
          if ('.' == substr($this->dpp_porcentaje, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dpp_porcentaje, 1)))
              {
                  $this->dpp_porcentaje = '';
              }
              else
              {
                  $this->dpp_porcentaje = '0' . $this->dpp_porcentaje;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dpp_porcentaje != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dpp_porcentaje) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dpp Porcentaje: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dpp_porcentaje']))
                  {
                      $Campos_Erros['dpp_porcentaje'] = array();
                  }
                  $Campos_Erros['dpp_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dpp_porcentaje']) || !is_array($this->NM_ajax_info['errList']['dpp_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['dpp_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dpp_porcentaje, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dpp Porcentaje; " ; 
                  if (!isset($Campos_Erros['dpp_porcentaje']))
                  {
                      $Campos_Erros['dpp_porcentaje'] = array();
                  }
                  $Campos_Erros['dpp_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dpp_porcentaje']) || !is_array($this->NM_ajax_info['errList']['dpp_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['dpp_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dpp_porcentaje';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dpp_porcentaje

    function ValidateField_doc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        $bMU_addingFiles = false;
        $bMU_hasFiles    = false;
        if ($this->nmgp_opcao != "excluir")
        {
          if ('' != trim($this->ul_info_doc))
          {
              $aUlList = explode('@scl@', $this->ul_info_doc);
              foreach ($aUlList as $sUlItem)
              {
                  $aUlInfo = explode('@sci@', $sUlItem);
                  if ('add' == $aUlInfo[0] && !$teste_validade->ArqExtensao($aUlInfo[1], array('pdf', 'jpg', 'png')))
                  {
                      $hasError = true;
                      $Campos_Crit .= "Archivo (Tamaño máx. 2M): " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                      if (!isset($Campos_Erros['doc']))
                      {
                          $Campos_Erros['doc'] = array();
                      }
                      $Campos_Erros['doc'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                      if (!isset($this->NM_ajax_info['errList']['doc']) || !is_array($this->NM_ajax_info['errList']['doc']))
                      {
                          $this->NM_ajax_info['errList']['doc'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                  }
                  if ('add' == $aUlInfo[0])
                  {
                      $bMU_addingFiles = true;
                  }
              }
          }
          $bMU_hasFiles = false;
          if ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "excluir")
          {
              $old_value_id = $this->id;
              $old_value_base = $this->base;
              $old_value_subtotal = $this->subtotal;
              $old_value_valorbruto = $this->valorbruto;
              $old_value_base_calculo = $this->base_calculo;
              $old_value_con_ivamas_flete = $this->con_ivamas_flete;
              $old_value_cant_items = $this->cant_items;
              $old_value_saldo_credito = $this->saldo_credito;
              $old_value_base_con_iva = $this->base_con_iva;
              $old_value_descuento = $this->descuento;
              $old_value_iva = $this->iva;
              $old_value_retefuente = $this->retefuente;
              $old_value_reteiva = $this->reteiva;
              $old_value_reteica = $this->reteica;
              $old_value_total_debito = $this->total_debito;
              $old_value_total_credito = $this->total_credito;
              $old_value_flete = $this->flete;
              $old_value_seguro = $this->seguro;
              $old_value_flete_contra = $this->flete_contra;
              $old_value_acarreos = $this->acarreos;
              $old_value_total = $this->total;
              $old_value_base_sin_iva = $this->base_sin_iva;
              $old_value_bruto_sin_iva = $this->bruto_sin_iva;
              $old_value_excento_masflete = $this->excento_masflete;
              $old_value_dpp = $this->dpp;
              $old_value_anticipo = $this->anticipo;
              $old_value_otros_dscto_gravado = $this->otros_dscto_gravado;
              $old_value_anticipos_pendientes = $this->anticipos_pendientes;
              $old_value_otros_dscto_excento = $this->otros_dscto_excento;
              $old_value_dscto_condicionado = $this->dscto_condicionado;
              $old_value_dpp_porcentaje = $this->dpp_porcentaje;
              $this->nm_tira_formatacao();
              $comando_multiul = "SELECT COUNT(*) AS countTest FROM fotos_causacion WHERE id_causacion = " . $this->id . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->id = $old_value_id;
              $this->base = $old_value_base;
              $this->subtotal = $old_value_subtotal;
              $this->valorbruto = $old_value_valorbruto;
              $this->base_calculo = $old_value_base_calculo;
              $this->con_ivamas_flete = $old_value_con_ivamas_flete;
              $this->cant_items = $old_value_cant_items;
              $this->saldo_credito = $old_value_saldo_credito;
              $this->base_con_iva = $old_value_base_con_iva;
              $this->descuento = $old_value_descuento;
              $this->iva = $old_value_iva;
              $this->retefuente = $old_value_retefuente;
              $this->reteiva = $old_value_reteiva;
              $this->reteica = $old_value_reteica;
              $this->total_debito = $old_value_total_debito;
              $this->total_credito = $old_value_total_credito;
              $this->flete = $old_value_flete;
              $this->seguro = $old_value_seguro;
              $this->flete_contra = $old_value_flete_contra;
              $this->acarreos = $old_value_acarreos;
              $this->total = $old_value_total;
              $this->base_sin_iva = $old_value_base_sin_iva;
              $this->bruto_sin_iva = $old_value_bruto_sin_iva;
              $this->excento_masflete = $old_value_excento_masflete;
              $this->dpp = $old_value_dpp;
              $this->anticipo = $old_value_anticipo;
              $this->otros_dscto_gravado = $old_value_otros_dscto_gravado;
              $this->anticipos_pendientes = $old_value_anticipos_pendientes;
              $this->otros_dscto_excento = $old_value_otros_dscto_excento;
              $this->dscto_condicionado = $old_value_dscto_condicionado;
              $this->dpp_porcentaje = $old_value_dpp_porcentaje;
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form__tmp_causa_doc_mob_pack_ajax_response();
                  }
                  exit;
              }
              $bMU_hasFiles = $rs_mu->fields[0] > 0;
              $rs_mu->Close();
          }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc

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
    $this->nmgp_dados_form['id'] = $this->id;
    $this->nmgp_dados_form['serial'] = $this->serial;
    $this->nmgp_dados_form['factura_proveedor'] = $this->factura_proveedor;
    $this->nmgp_dados_form['base'] = $this->base;
    $this->nmgp_dados_form['subtotal'] = $this->subtotal;
    $this->nmgp_dados_form['valorbruto'] = $this->valorbruto;
    $this->nmgp_dados_form['base_calculo'] = $this->base_calculo;
    $this->nmgp_dados_form['con_ivamas_flete'] = $this->con_ivamas_flete;
    $this->nmgp_dados_form['cant_items'] = $this->cant_items;
    $this->nmgp_dados_form['saldo_credito'] = $this->saldo_credito;
    $this->nmgp_dados_form['base_con_iva'] = $this->base_con_iva;
    $this->nmgp_dados_form['descuento'] = $this->descuento;
    $this->nmgp_dados_form['iva'] = $this->iva;
    $this->nmgp_dados_form['retefuente'] = $this->retefuente;
    $this->nmgp_dados_form['reteiva'] = $this->reteiva;
    $this->nmgp_dados_form['reteica'] = $this->reteica;
    $this->nmgp_dados_form['total_debito'] = $this->total_debito;
    $this->nmgp_dados_form['total_credito'] = $this->total_credito;
    $this->nmgp_dados_form['flete'] = $this->flete;
    $this->nmgp_dados_form['seguro'] = $this->seguro;
    $this->nmgp_dados_form['flete_contra'] = $this->flete_contra;
    $this->nmgp_dados_form['acarreos'] = $this->acarreos;
    $this->nmgp_dados_form['total'] = $this->total;
    $this->nmgp_dados_form['base_sin_iva'] = $this->base_sin_iva;
    $this->nmgp_dados_form['bruto_sin_iva'] = $this->bruto_sin_iva;
    $this->nmgp_dados_form['excento_masflete'] = $this->excento_masflete;
    $this->nmgp_dados_form['dpp'] = $this->dpp;
    $this->nmgp_dados_form['anticipo'] = $this->anticipo;
    $this->nmgp_dados_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
    $this->nmgp_dados_form['anticipos_pendientes'] = $this->anticipos_pendientes;
    $this->nmgp_dados_form['otros_dscto_excento'] = $this->otros_dscto_excento;
    $this->nmgp_dados_form['dscto_condicionado'] = $this->dscto_condicionado;
    $this->nmgp_dados_form['dpp_porcentaje'] = $this->dpp_porcentaje;
    $this->nmgp_dados_form['doc'] = $this->doc;
    $this->nmgp_dados_form['ccostos'] = $this->ccostos;
    $this->nmgp_dados_form['pedido'] = $this->pedido;
    $this->nmgp_dados_form['fecha'] = $this->fecha;
    $this->nmgp_dados_form['fecha_limite'] = $this->fecha_limite;
    $this->nmgp_dados_form['proveedorid'] = $this->proveedorid;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['letras'] = $this->letras;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['dinero'] = $this->dinero;
    $this->nmgp_dados_form['trm'] = $this->trm;
    $this->nmgp_dados_form['destino'] = $this->destino;
    $this->nmgp_dados_form['ivaflete'] = $this->ivaflete;
    $this->nmgp_dados_form['ivaseguro'] = $this->ivaseguro;
    $this->nmgp_dados_form['identificaoc'] = $this->identificaoc;
    $this->nmgp_dados_form['fechacausacion'] = $this->fechacausacion;
    $this->nmgp_dados_form['usuariocausacion'] = $this->usuariocausacion;
    $this->nmgp_dados_form['ofsolicita'] = $this->ofsolicita;
    $this->nmgp_dados_form['fecha_facturap'] = $this->fecha_facturap;
    $this->nmgp_dados_form['cuenta'] = $this->cuenta;
    $this->nmgp_dados_form['inconsistencia'] = $this->inconsistencia;
    $this->nmgp_dados_form['state'] = $this->state;
    $this->nmgp_dados_form['numinconsistencia'] = $this->numinconsistencia;
    $this->nmgp_dados_form['numtraslados'] = $this->numtraslados;
    $this->nmgp_dados_form['tipo_pronto_pago'] = $this->tipo_pronto_pago;
    $this->nmgp_dados_form['cond_pago'] = $this->cond_pago;
    $this->nmgp_dados_form['iva_acarreo'] = $this->iva_acarreo;
    $this->nmgp_dados_form['prefijo'] = $this->prefijo;
    $this->nmgp_dados_form['idtrecepcion'] = $this->idtrecepcion;
    $this->nmgp_dados_form['subcentro'] = $this->subcentro;
    $this->nmgp_dados_form['mov_dinamico'] = $this->mov_dinamico;
    $this->nmgp_dados_form['tipo_causacion'] = $this->tipo_causacion;
    $this->nmgp_dados_form['flete_en_costo'] = $this->flete_en_costo;
    $this->nmgp_dados_form['descripcion_mov'] = $this->descripcion_mov;
    $this->nmgp_dados_form['comparado_maestro'] = $this->comparado_maestro;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id'] = $this->id;
      nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
      $this->Before_unformat['base'] = $this->base;
      if (!empty($this->field_config['base']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
         nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
      }
      $this->Before_unformat['subtotal'] = $this->subtotal;
      if (!empty($this->field_config['subtotal']['symbol_dec']))
      {
         $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']);
         nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']);
      }
      $this->Before_unformat['valorbruto'] = $this->valorbruto;
      if (!empty($this->field_config['valorbruto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp'], $this->field_config['valorbruto']['symbol_mon']);
         nm_limpa_valor($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp']);
      }
      $this->Before_unformat['base_calculo'] = $this->base_calculo;
      if (!empty($this->field_config['base_calculo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']);
         nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']);
      }
      $this->Before_unformat['con_ivamas_flete'] = $this->con_ivamas_flete;
      if (!empty($this->field_config['con_ivamas_flete']['symbol_dec']))
      {
         $this->sc_remove_currency($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp'], $this->field_config['con_ivamas_flete']['symbol_mon']);
         nm_limpa_valor($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp']);
      }
      $this->Before_unformat['cant_items'] = $this->cant_items;
      if (!empty($this->field_config['cant_items']['symbol_dec']))
      {
         $this->sc_remove_currency($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp'], $this->field_config['cant_items']['symbol_mon']);
         nm_limpa_valor($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp']);
      }
      $this->Before_unformat['saldo_credito'] = $this->saldo_credito;
      if (!empty($this->field_config['saldo_credito']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_mon']);
         nm_limpa_valor($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp']);
      }
      $this->Before_unformat['base_con_iva'] = $this->base_con_iva;
      if (!empty($this->field_config['base_con_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
         nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
      }
      $this->Before_unformat['descuento'] = $this->descuento;
      nm_limpa_numero($this->descuento, $this->field_config['descuento']['symbol_grp']) ; 
      $this->Before_unformat['iva'] = $this->iva;
      nm_limpa_numero($this->iva, $this->field_config['iva']['symbol_grp']) ; 
      $this->Before_unformat['retefuente'] = $this->retefuente;
      if (!empty($this->field_config['retefuente']['symbol_dec']))
      {
         $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
         nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
      }
      $this->Before_unformat['reteiva'] = $this->reteiva;
      if (!empty($this->field_config['reteiva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
         nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
      }
      $this->Before_unformat['reteica'] = $this->reteica;
      if (!empty($this->field_config['reteica']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']);
         nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']);
      }
      $this->Before_unformat['total_debito'] = $this->total_debito;
      if (!empty($this->field_config['total_debito']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp'], $this->field_config['total_debito']['symbol_mon']);
         nm_limpa_valor($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp']);
      }
      $this->Before_unformat['total_credito'] = $this->total_credito;
      if (!empty($this->field_config['total_credito']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp'], $this->field_config['total_credito']['symbol_mon']);
         nm_limpa_valor($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp']);
      }
      $this->Before_unformat['flete'] = $this->flete;
      if (!empty($this->field_config['flete']['symbol_dec']))
      {
         $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']);
         nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']);
      }
      $this->Before_unformat['seguro'] = $this->seguro;
      if (!empty($this->field_config['seguro']['symbol_dec']))
      {
         $this->sc_remove_currency($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp'], $this->field_config['seguro']['symbol_mon']);
         nm_limpa_valor($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp']);
      }
      $this->Before_unformat['flete_contra'] = $this->flete_contra;
      if (!empty($this->field_config['flete_contra']['symbol_dec']))
      {
         $this->sc_remove_currency($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp'], $this->field_config['flete_contra']['symbol_mon']);
         nm_limpa_valor($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp']);
      }
      $this->Before_unformat['acarreos'] = $this->acarreos;
      if (!empty($this->field_config['acarreos']['symbol_dec']))
      {
         $this->sc_remove_currency($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp'], $this->field_config['acarreos']['symbol_mon']);
         nm_limpa_valor($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp']);
      }
      $this->Before_unformat['total'] = $this->total;
      nm_limpa_numero($this->total, $this->field_config['total']['symbol_grp']) ; 
      $this->Before_unformat['base_sin_iva'] = $this->base_sin_iva;
      if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
      }
      $this->Before_unformat['bruto_sin_iva'] = $this->bruto_sin_iva;
      if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']);
      }
      $this->Before_unformat['excento_masflete'] = $this->excento_masflete;
      if (!empty($this->field_config['excento_masflete']['symbol_dec']))
      {
         $this->sc_remove_currency($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp'], $this->field_config['excento_masflete']['symbol_mon']);
         nm_limpa_valor($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp']);
      }
      $this->Before_unformat['dpp'] = $this->dpp;
      if (!empty($this->field_config['dpp']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp'], $this->field_config['dpp']['symbol_mon']);
         nm_limpa_valor($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp']);
      }
      $this->Before_unformat['anticipo'] = $this->anticipo;
      if (!empty($this->field_config['anticipo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_mon']);
         nm_limpa_valor($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp']);
      }
      $this->Before_unformat['otros_dscto_gravado'] = $this->otros_dscto_gravado;
      if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']);
      }
      $this->Before_unformat['anticipos_pendientes'] = $this->anticipos_pendientes;
      if (!empty($this->field_config['anticipos_pendientes']['symbol_dec']))
      {
         $this->sc_remove_currency($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp'], $this->field_config['anticipos_pendientes']['symbol_mon']);
         nm_limpa_valor($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp']);
      }
      $this->Before_unformat['otros_dscto_excento'] = $this->otros_dscto_excento;
      if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
      }
      $this->Before_unformat['dscto_condicionado'] = $this->dscto_condicionado;
      if (!empty($this->field_config['dscto_condicionado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp'], $this->field_config['dscto_condicionado']['symbol_mon']);
         nm_limpa_valor($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp']);
      }
      $this->Before_unformat['dpp_porcentaje'] = $this->dpp_porcentaje;
      if (!empty($this->field_config['dpp_porcentaje']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp'], $this->field_config['dpp_porcentaje']['symbol_mon']);
         nm_limpa_valor($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp']);
      }
      $this->Before_unformat['ccostos'] = $this->ccostos;
      nm_limpa_numero($this->ccostos, $this->field_config['ccostos']['symbol_grp']) ; 
      $this->Before_unformat['pedido'] = $this->pedido;
      nm_limpa_numero($this->pedido, $this->field_config['pedido']['symbol_grp']) ; 
      $this->Before_unformat['fecha'] = $this->fecha;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      $this->Before_unformat['fecha_limite'] = $this->fecha_limite;
      nm_limpa_data($this->fecha_limite, $this->field_config['fecha_limite']['date_sep']) ; 
      $this->Before_unformat['proveedorid'] = $this->proveedorid;
      nm_limpa_numero($this->proveedorid, $this->field_config['proveedorid']['symbol_grp']) ; 
      $this->Before_unformat['estado'] = $this->estado;
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->Before_unformat['dinero'] = $this->dinero;
      nm_limpa_numero($this->dinero, $this->field_config['dinero']['symbol_grp']) ; 
      $this->Before_unformat['trm'] = $this->trm;
      if (!empty($this->field_config['trm']['symbol_dec']))
      {
         $this->sc_remove_currency($this->trm, $this->field_config['trm']['symbol_dec'], $this->field_config['trm']['symbol_grp'], $this->field_config['trm']['symbol_mon']);
         nm_limpa_valor($this->trm, $this->field_config['trm']['symbol_dec'], $this->field_config['trm']['symbol_grp']);
      }
      $this->Before_unformat['destino'] = $this->destino;
      nm_limpa_numero($this->destino, $this->field_config['destino']['symbol_grp']) ; 
      $this->Before_unformat['ivaflete'] = $this->ivaflete;
      nm_limpa_numero($this->ivaflete, $this->field_config['ivaflete']['symbol_grp']) ; 
      $this->Before_unformat['ivaseguro'] = $this->ivaseguro;
      nm_limpa_numero($this->ivaseguro, $this->field_config['ivaseguro']['symbol_grp']) ; 
      $this->Before_unformat['identificaoc'] = $this->identificaoc;
      nm_limpa_numero($this->identificaoc, $this->field_config['identificaoc']['symbol_grp']) ; 
      $this->Before_unformat['fechacausacion'] = $this->fechacausacion;
      nm_limpa_data($this->fechacausacion, $this->field_config['fechacausacion']['date_sep']) ; 
      nm_limpa_hora($this->fechacausacion_hora, $this->field_config['fechacausacion']['time_sep']) ; 
      $this->Before_unformat['ofsolicita'] = $this->ofsolicita;
      nm_limpa_numero($this->ofsolicita, $this->field_config['ofsolicita']['symbol_grp']) ; 
      $this->Before_unformat['fecha_facturap'] = $this->fecha_facturap;
      nm_limpa_data($this->fecha_facturap, $this->field_config['fecha_facturap']['date_sep']) ; 
      $this->Before_unformat['cuenta'] = $this->cuenta;
      nm_limpa_numero($this->cuenta, $this->field_config['cuenta']['symbol_grp']) ; 
      $this->Before_unformat['state'] = $this->state;
      nm_limpa_numero($this->state, $this->field_config['state']['symbol_grp']) ; 
      $this->Before_unformat['numinconsistencia'] = $this->numinconsistencia;
      nm_limpa_numero($this->numinconsistencia, $this->field_config['numinconsistencia']['symbol_grp']) ; 
      $this->Before_unformat['numtraslados'] = $this->numtraslados;
      nm_limpa_numero($this->numtraslados, $this->field_config['numtraslados']['symbol_grp']) ; 
      $this->Before_unformat['tipo_pronto_pago'] = $this->tipo_pronto_pago;
      nm_limpa_numero($this->tipo_pronto_pago, $this->field_config['tipo_pronto_pago']['symbol_grp']) ; 
      $this->Before_unformat['cond_pago'] = $this->cond_pago;
      nm_limpa_numero($this->cond_pago, $this->field_config['cond_pago']['symbol_grp']) ; 
      $this->Before_unformat['iva_acarreo'] = $this->iva_acarreo;
      nm_limpa_numero($this->iva_acarreo, $this->field_config['iva_acarreo']['symbol_grp']) ; 
      $this->Before_unformat['idtrecepcion'] = $this->idtrecepcion;
      nm_limpa_numero($this->idtrecepcion, $this->field_config['idtrecepcion']['symbol_grp']) ; 
      $this->Before_unformat['subcentro'] = $this->subcentro;
      nm_limpa_numero($this->subcentro, $this->field_config['subcentro']['symbol_grp']) ; 
      $this->Before_unformat['tipo_causacion'] = $this->tipo_causacion;
      nm_limpa_numero($this->tipo_causacion, $this->field_config['tipo_causacion']['symbol_grp']) ; 
      $this->Before_unformat['flete_en_costo'] = $this->flete_en_costo;
      nm_limpa_numero($this->flete_en_costo, $this->field_config['flete_en_costo']['symbol_grp']) ; 
      $this->Before_unformat['comparado_maestro'] = $this->comparado_maestro;
      nm_limpa_numero($this->comparado_maestro, $this->field_config['comparado_maestro']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id")
      {
          nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "base")
      {
          if (!empty($this->field_config['base']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
             nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "subtotal")
      {
          if (!empty($this->field_config['subtotal']['symbol_dec']))
          {
             $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']);
             nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valorbruto")
      {
          if (!empty($this->field_config['valorbruto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp'], $this->field_config['valorbruto']['symbol_mon']);
             nm_limpa_valor($this->valorbruto, $this->field_config['valorbruto']['symbol_dec'], $this->field_config['valorbruto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_calculo")
      {
          if (!empty($this->field_config['base_calculo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']);
             nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "con_ivamas_flete")
      {
          if (!empty($this->field_config['con_ivamas_flete']['symbol_dec']))
          {
             $this->sc_remove_currency($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp'], $this->field_config['con_ivamas_flete']['symbol_mon']);
             nm_limpa_valor($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_dec'], $this->field_config['con_ivamas_flete']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cant_items")
      {
          if (!empty($this->field_config['cant_items']['symbol_dec']))
          {
             $this->sc_remove_currency($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp'], $this->field_config['cant_items']['symbol_mon']);
             nm_limpa_valor($this->cant_items, $this->field_config['cant_items']['symbol_dec'], $this->field_config['cant_items']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "saldo_credito")
      {
          if (!empty($this->field_config['saldo_credito']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_mon']);
             nm_limpa_valor($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_con_iva")
      {
          if (!empty($this->field_config['base_con_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
             nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "descuento")
      {
          nm_limpa_numero($this->descuento, $this->field_config['descuento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "iva")
      {
          nm_limpa_numero($this->iva, $this->field_config['iva']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "retefuente")
      {
          if (!empty($this->field_config['retefuente']['symbol_dec']))
          {
             $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
             nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "reteiva")
      {
          if (!empty($this->field_config['reteiva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
             nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "reteica")
      {
          if (!empty($this->field_config['reteica']['symbol_dec']))
          {
             $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']);
             nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_debito")
      {
          if (!empty($this->field_config['total_debito']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp'], $this->field_config['total_debito']['symbol_mon']);
             nm_limpa_valor($this->total_debito, $this->field_config['total_debito']['symbol_dec'], $this->field_config['total_debito']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_credito")
      {
          if (!empty($this->field_config['total_credito']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp'], $this->field_config['total_credito']['symbol_mon']);
             nm_limpa_valor($this->total_credito, $this->field_config['total_credito']['symbol_dec'], $this->field_config['total_credito']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "flete")
      {
          if (!empty($this->field_config['flete']['symbol_dec']))
          {
             $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']);
             nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "seguro")
      {
          if (!empty($this->field_config['seguro']['symbol_dec']))
          {
             $this->sc_remove_currency($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp'], $this->field_config['seguro']['symbol_mon']);
             nm_limpa_valor($this->seguro, $this->field_config['seguro']['symbol_dec'], $this->field_config['seguro']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "flete_contra")
      {
          if (!empty($this->field_config['flete_contra']['symbol_dec']))
          {
             $this->sc_remove_currency($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp'], $this->field_config['flete_contra']['symbol_mon']);
             nm_limpa_valor($this->flete_contra, $this->field_config['flete_contra']['symbol_dec'], $this->field_config['flete_contra']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "acarreos")
      {
          if (!empty($this->field_config['acarreos']['symbol_dec']))
          {
             $this->sc_remove_currency($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp'], $this->field_config['acarreos']['symbol_mon']);
             nm_limpa_valor($this->acarreos, $this->field_config['acarreos']['symbol_dec'], $this->field_config['acarreos']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total")
      {
          nm_limpa_numero($this->total, $this->field_config['total']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "base_sin_iva")
      {
          if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
             nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "bruto_sin_iva")
      {
          if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']);
             nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "excento_masflete")
      {
          if (!empty($this->field_config['excento_masflete']['symbol_dec']))
          {
             $this->sc_remove_currency($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp'], $this->field_config['excento_masflete']['symbol_mon']);
             nm_limpa_valor($this->excento_masflete, $this->field_config['excento_masflete']['symbol_dec'], $this->field_config['excento_masflete']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dpp")
      {
          if (!empty($this->field_config['dpp']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp'], $this->field_config['dpp']['symbol_mon']);
             nm_limpa_valor($this->dpp, $this->field_config['dpp']['symbol_dec'], $this->field_config['dpp']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "anticipo")
      {
          if (!empty($this->field_config['anticipo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_mon']);
             nm_limpa_valor($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "otros_dscto_gravado")
      {
          if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']);
             nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "anticipos_pendientes")
      {
          if (!empty($this->field_config['anticipos_pendientes']['symbol_dec']))
          {
             $this->sc_remove_currency($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp'], $this->field_config['anticipos_pendientes']['symbol_mon']);
             nm_limpa_valor($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_dec'], $this->field_config['anticipos_pendientes']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "otros_dscto_excento")
      {
          if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
          {
             $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
             nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto_condicionado")
      {
          if (!empty($this->field_config['dscto_condicionado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp'], $this->field_config['dscto_condicionado']['symbol_mon']);
             nm_limpa_valor($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_dec'], $this->field_config['dscto_condicionado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dpp_porcentaje")
      {
          if (!empty($this->field_config['dpp_porcentaje']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp'], $this->field_config['dpp_porcentaje']['symbol_mon']);
             nm_limpa_valor($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_dec'], $this->field_config['dpp_porcentaje']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "ccostos")
      {
          nm_limpa_numero($this->ccostos, $this->field_config['ccostos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "pedido")
      {
          nm_limpa_numero($this->pedido, $this->field_config['pedido']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "proveedorid")
      {
          nm_limpa_numero($this->proveedorid, $this->field_config['proveedorid']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dinero")
      {
          nm_limpa_numero($this->dinero, $this->field_config['dinero']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "trm")
      {
          if (!empty($this->field_config['trm']['symbol_dec']))
          {
             $this->sc_remove_currency($this->trm, $this->field_config['trm']['symbol_dec'], $this->field_config['trm']['symbol_grp'], $this->field_config['trm']['symbol_mon']);
             nm_limpa_valor($this->trm, $this->field_config['trm']['symbol_dec'], $this->field_config['trm']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "destino")
      {
          nm_limpa_numero($this->destino, $this->field_config['destino']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ivaflete")
      {
          nm_limpa_numero($this->ivaflete, $this->field_config['ivaflete']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ivaseguro")
      {
          nm_limpa_numero($this->ivaseguro, $this->field_config['ivaseguro']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "identificaoc")
      {
          nm_limpa_numero($this->identificaoc, $this->field_config['identificaoc']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ofsolicita")
      {
          nm_limpa_numero($this->ofsolicita, $this->field_config['ofsolicita']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta")
      {
          nm_limpa_numero($this->cuenta, $this->field_config['cuenta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "state")
      {
          nm_limpa_numero($this->state, $this->field_config['state']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "numinconsistencia")
      {
          nm_limpa_numero($this->numinconsistencia, $this->field_config['numinconsistencia']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "numtraslados")
      {
          nm_limpa_numero($this->numtraslados, $this->field_config['numtraslados']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_pronto_pago")
      {
          nm_limpa_numero($this->tipo_pronto_pago, $this->field_config['tipo_pronto_pago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cond_pago")
      {
          nm_limpa_numero($this->cond_pago, $this->field_config['cond_pago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "iva_acarreo")
      {
          nm_limpa_numero($this->iva_acarreo, $this->field_config['iva_acarreo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idtrecepcion")
      {
          nm_limpa_numero($this->idtrecepcion, $this->field_config['idtrecepcion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "subcentro")
      {
          nm_limpa_numero($this->subcentro, $this->field_config['subcentro']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_causacion")
      {
          nm_limpa_numero($this->tipo_causacion, $this->field_config['tipo_causacion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "flete_en_costo")
      {
          nm_limpa_numero($this->flete_en_costo, $this->field_config['flete_en_costo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "comparado_maestro")
      {
          nm_limpa_numero($this->comparado_maestro, $this->field_config['comparado_maestro']['symbol_grp']) ; 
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
      if ('' !== $this->id || (!empty($format_fields) && isset($format_fields['id'])))
      {
          nmgp_Form_Num_Val($this->id, $this->field_config['id']['symbol_grp'], $this->field_config['id']['symbol_dec'], "0", "S", $this->field_config['id']['format_neg'], "", "", "-", $this->field_config['id']['symbol_fmt']) ; 
      }
      if ('' !== $this->base || (!empty($format_fields) && isset($format_fields['base'])))
      {
          nmgp_Form_Num_Val($this->base, $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_dec'], "2", "S", $this->field_config['base']['format_neg'], "", "", "-", $this->field_config['base']['symbol_fmt']) ; 
      }
      if ('' !== $this->subtotal || (!empty($format_fields) && isset($format_fields['subtotal'])))
      {
          nmgp_Form_Num_Val($this->subtotal, $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_dec'], "2", "S", $this->field_config['subtotal']['format_neg'], "", "", "-", $this->field_config['subtotal']['symbol_fmt']) ; 
      }
      if ('' !== $this->valorbruto || (!empty($format_fields) && isset($format_fields['valorbruto'])))
      {
          nmgp_Form_Num_Val($this->valorbruto, $this->field_config['valorbruto']['symbol_grp'], $this->field_config['valorbruto']['symbol_dec'], "2", "S", $this->field_config['valorbruto']['format_neg'], "", "", "-", $this->field_config['valorbruto']['symbol_fmt']) ; 
      }
      if ('' !== $this->base_calculo || (!empty($format_fields) && isset($format_fields['base_calculo'])))
      {
          nmgp_Form_Num_Val($this->base_calculo, $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_dec'], "2", "S", $this->field_config['base_calculo']['format_neg'], "", "", "-", $this->field_config['base_calculo']['symbol_fmt']) ; 
      }
      if ('' !== $this->con_ivamas_flete || (!empty($format_fields) && isset($format_fields['con_ivamas_flete'])))
      {
          nmgp_Form_Num_Val($this->con_ivamas_flete, $this->field_config['con_ivamas_flete']['symbol_grp'], $this->field_config['con_ivamas_flete']['symbol_dec'], "2", "S", $this->field_config['con_ivamas_flete']['format_neg'], "", "", "-", $this->field_config['con_ivamas_flete']['symbol_fmt']) ; 
      }
      if ('' !== $this->cant_items || (!empty($format_fields) && isset($format_fields['cant_items'])))
      {
          nmgp_Form_Num_Val($this->cant_items, $this->field_config['cant_items']['symbol_grp'], $this->field_config['cant_items']['symbol_dec'], "2", "S", $this->field_config['cant_items']['format_neg'], "", "", "-", $this->field_config['cant_items']['symbol_fmt']) ; 
      }
      if ('' !== $this->saldo_credito || (!empty($format_fields) && isset($format_fields['saldo_credito'])))
      {
          nmgp_Form_Num_Val($this->saldo_credito, $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_dec'], "2", "S", $this->field_config['saldo_credito']['format_neg'], "", "", "-", $this->field_config['saldo_credito']['symbol_fmt']) ; 
      }
      if ('' !== $this->base_con_iva || (!empty($format_fields) && isset($format_fields['base_con_iva'])))
      {
          nmgp_Form_Num_Val($this->base_con_iva, $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_dec'], "2", "S", $this->field_config['base_con_iva']['format_neg'], "", "", "-", $this->field_config['base_con_iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->descuento || (!empty($format_fields) && isset($format_fields['descuento'])))
      {
          nmgp_Form_Num_Val($this->descuento, $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_dec'], "0", "S", $this->field_config['descuento']['format_neg'], "", "", "-", $this->field_config['descuento']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva || (!empty($format_fields) && isset($format_fields['iva'])))
      {
          nmgp_Form_Num_Val($this->iva, $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_dec'], "0", "S", $this->field_config['iva']['format_neg'], "", "", "-", $this->field_config['iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->retefuente || (!empty($format_fields) && isset($format_fields['retefuente'])))
      {
          nmgp_Form_Num_Val($this->retefuente, $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_dec'], "2", "S", $this->field_config['retefuente']['format_neg'], "", "", "-", $this->field_config['retefuente']['symbol_fmt']) ; 
      }
      if ('' !== $this->reteiva || (!empty($format_fields) && isset($format_fields['reteiva'])))
      {
          nmgp_Form_Num_Val($this->reteiva, $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_dec'], "2", "S", $this->field_config['reteiva']['format_neg'], "", "", "-", $this->field_config['reteiva']['symbol_fmt']) ; 
      }
      if ('' !== $this->reteica || (!empty($format_fields) && isset($format_fields['reteica'])))
      {
          nmgp_Form_Num_Val($this->reteica, $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_dec'], "2", "S", $this->field_config['reteica']['format_neg'], "", "", "-", $this->field_config['reteica']['symbol_fmt']) ; 
      }
      if ('' !== $this->total_debito || (!empty($format_fields) && isset($format_fields['total_debito'])))
      {
          nmgp_Form_Num_Val($this->total_debito, $this->field_config['total_debito']['symbol_grp'], $this->field_config['total_debito']['symbol_dec'], "2", "S", $this->field_config['total_debito']['format_neg'], "", "", "-", $this->field_config['total_debito']['symbol_fmt']) ; 
      }
      if ('' !== $this->total_credito || (!empty($format_fields) && isset($format_fields['total_credito'])))
      {
          nmgp_Form_Num_Val($this->total_credito, $this->field_config['total_credito']['symbol_grp'], $this->field_config['total_credito']['symbol_dec'], "2", "S", $this->field_config['total_credito']['format_neg'], "", "", "-", $this->field_config['total_credito']['symbol_fmt']) ; 
      }
      if ('' !== $this->flete || (!empty($format_fields) && isset($format_fields['flete'])))
      {
          nmgp_Form_Num_Val($this->flete, $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_dec'], "2", "S", $this->field_config['flete']['format_neg'], "", "", "-", $this->field_config['flete']['symbol_fmt']) ; 
      }
      if ('' !== $this->seguro || (!empty($format_fields) && isset($format_fields['seguro'])))
      {
          nmgp_Form_Num_Val($this->seguro, $this->field_config['seguro']['symbol_grp'], $this->field_config['seguro']['symbol_dec'], "2", "S", $this->field_config['seguro']['format_neg'], "", "", "-", $this->field_config['seguro']['symbol_fmt']) ; 
      }
      if ('' !== $this->flete_contra || (!empty($format_fields) && isset($format_fields['flete_contra'])))
      {
          nmgp_Form_Num_Val($this->flete_contra, $this->field_config['flete_contra']['symbol_grp'], $this->field_config['flete_contra']['symbol_dec'], "2", "S", $this->field_config['flete_contra']['format_neg'], "", "", "-", $this->field_config['flete_contra']['symbol_fmt']) ; 
      }
      if ('' !== $this->acarreos || (!empty($format_fields) && isset($format_fields['acarreos'])))
      {
          nmgp_Form_Num_Val($this->acarreos, $this->field_config['acarreos']['symbol_grp'], $this->field_config['acarreos']['symbol_dec'], "2", "S", $this->field_config['acarreos']['format_neg'], "", "", "-", $this->field_config['acarreos']['symbol_fmt']) ; 
      }
      if ('' !== $this->total || (!empty($format_fields) && isset($format_fields['total'])))
      {
          nmgp_Form_Num_Val($this->total, $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_dec'], "0", "S", $this->field_config['total']['format_neg'], "", "", "-", $this->field_config['total']['symbol_fmt']) ; 
      }
      if ('' !== $this->base_sin_iva || (!empty($format_fields) && isset($format_fields['base_sin_iva'])))
      {
          nmgp_Form_Num_Val($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_dec'], "2", "S", $this->field_config['base_sin_iva']['format_neg'], "", "", "-", $this->field_config['base_sin_iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->bruto_sin_iva || (!empty($format_fields) && isset($format_fields['bruto_sin_iva'])))
      {
          nmgp_Form_Num_Val($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_dec'], "2", "S", $this->field_config['bruto_sin_iva']['format_neg'], "", "", "-", $this->field_config['bruto_sin_iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->excento_masflete || (!empty($format_fields) && isset($format_fields['excento_masflete'])))
      {
          nmgp_Form_Num_Val($this->excento_masflete, $this->field_config['excento_masflete']['symbol_grp'], $this->field_config['excento_masflete']['symbol_dec'], "2", "S", $this->field_config['excento_masflete']['format_neg'], "", "", "-", $this->field_config['excento_masflete']['symbol_fmt']) ; 
      }
      if ('' !== $this->dpp || (!empty($format_fields) && isset($format_fields['dpp'])))
      {
          nmgp_Form_Num_Val($this->dpp, $this->field_config['dpp']['symbol_grp'], $this->field_config['dpp']['symbol_dec'], "2", "S", $this->field_config['dpp']['format_neg'], "", "", "-", $this->field_config['dpp']['symbol_fmt']) ; 
      }
      if ('' !== $this->anticipo || (!empty($format_fields) && isset($format_fields['anticipo'])))
      {
          nmgp_Form_Num_Val($this->anticipo, $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_dec'], "2", "S", $this->field_config['anticipo']['format_neg'], "", "", "-", $this->field_config['anticipo']['symbol_fmt']) ; 
      }
      if ('' !== $this->otros_dscto_gravado || (!empty($format_fields) && isset($format_fields['otros_dscto_gravado'])))
      {
          nmgp_Form_Num_Val($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_dec'], "2", "S", $this->field_config['otros_dscto_gravado']['format_neg'], "", "", "-", $this->field_config['otros_dscto_gravado']['symbol_fmt']) ; 
      }
      if ('' !== $this->anticipos_pendientes || (!empty($format_fields) && isset($format_fields['anticipos_pendientes'])))
      {
          nmgp_Form_Num_Val($this->anticipos_pendientes, $this->field_config['anticipos_pendientes']['symbol_grp'], $this->field_config['anticipos_pendientes']['symbol_dec'], "2", "S", $this->field_config['anticipos_pendientes']['format_neg'], "", "", "-", $this->field_config['anticipos_pendientes']['symbol_fmt']) ; 
      }
      if ('' !== $this->otros_dscto_excento || (!empty($format_fields) && isset($format_fields['otros_dscto_excento'])))
      {
          nmgp_Form_Num_Val($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_dec'], "2", "S", $this->field_config['otros_dscto_excento']['format_neg'], "", "", "-", $this->field_config['otros_dscto_excento']['symbol_fmt']) ; 
      }
      if ('' !== $this->dscto_condicionado || (!empty($format_fields) && isset($format_fields['dscto_condicionado'])))
      {
          nmgp_Form_Num_Val($this->dscto_condicionado, $this->field_config['dscto_condicionado']['symbol_grp'], $this->field_config['dscto_condicionado']['symbol_dec'], "2", "S", $this->field_config['dscto_condicionado']['format_neg'], "", "", "-", $this->field_config['dscto_condicionado']['symbol_fmt']) ; 
      }
      if ('' !== $this->dpp_porcentaje || (!empty($format_fields) && isset($format_fields['dpp_porcentaje'])))
      {
          nmgp_Form_Num_Val($this->dpp_porcentaje, $this->field_config['dpp_porcentaje']['symbol_grp'], $this->field_config['dpp_porcentaje']['symbol_dec'], "2", "S", $this->field_config['dpp_porcentaje']['format_neg'], "", "", "-", $this->field_config['dpp_porcentaje']['symbol_fmt']) ; 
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
          $this->ajax_return_values_id();
          $this->ajax_return_values_serial();
          $this->ajax_return_values_factura_proveedor();
          $this->ajax_return_values_base();
          $this->ajax_return_values_subtotal();
          $this->ajax_return_values_valorbruto();
          $this->ajax_return_values_base_calculo();
          $this->ajax_return_values_con_ivamas_flete();
          $this->ajax_return_values_cant_items();
          $this->ajax_return_values_saldo_credito();
          $this->ajax_return_values_base_con_iva();
          $this->ajax_return_values_descuento();
          $this->ajax_return_values_iva();
          $this->ajax_return_values_retefuente();
          $this->ajax_return_values_reteiva();
          $this->ajax_return_values_reteica();
          $this->ajax_return_values_total_debito();
          $this->ajax_return_values_total_credito();
          $this->ajax_return_values_flete();
          $this->ajax_return_values_seguro();
          $this->ajax_return_values_flete_contra();
          $this->ajax_return_values_acarreos();
          $this->ajax_return_values_total();
          $this->ajax_return_values_base_sin_iva();
          $this->ajax_return_values_bruto_sin_iva();
          $this->ajax_return_values_excento_masflete();
          $this->ajax_return_values_dpp();
          $this->ajax_return_values_anticipo();
          $this->ajax_return_values_otros_dscto_gravado();
          $this->ajax_return_values_anticipos_pendientes();
          $this->ajax_return_values_otros_dscto_excento();
          $this->ajax_return_values_dscto_condicionado();
          $this->ajax_return_values_dpp_porcentaje();
          $this->ajax_return_values_doc();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id']['keyVal'] = form__tmp_causa_doc_mob_pack_protect_string($this->nmgp_dados_form['id']);
          }
   } // ajax_return_values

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

          //----- serial
   function ajax_return_values_serial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("serial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->serial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['serial'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- factura_proveedor
   function ajax_return_values_factura_proveedor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factura_proveedor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factura_proveedor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['factura_proveedor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- base
   function ajax_return_values_base($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("base", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->base);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['base'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- subtotal
   function ajax_return_values_subtotal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("subtotal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->subtotal);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['subtotal'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valorbruto
   function ajax_return_values_valorbruto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valorbruto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valorbruto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valorbruto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- base_calculo
   function ajax_return_values_base_calculo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("base_calculo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->base_calculo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['base_calculo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- con_ivamas_flete
   function ajax_return_values_con_ivamas_flete($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("con_ivamas_flete", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->con_ivamas_flete);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['con_ivamas_flete'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cant_items
   function ajax_return_values_cant_items($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cant_items", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cant_items);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cant_items'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- saldo_credito
   function ajax_return_values_saldo_credito($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("saldo_credito", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->saldo_credito);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['saldo_credito'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- base_con_iva
   function ajax_return_values_base_con_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("base_con_iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->base_con_iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['base_con_iva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- descuento
   function ajax_return_values_descuento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descuento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descuento);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descuento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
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

          //----- retefuente
   function ajax_return_values_retefuente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("retefuente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->retefuente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['retefuente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- reteiva
   function ajax_return_values_reteiva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("reteiva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->reteiva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['reteiva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- reteica
   function ajax_return_values_reteica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("reteica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->reteica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['reteica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- total_debito
   function ajax_return_values_total_debito($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("total_debito", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->total_debito);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['total_debito'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- total_credito
   function ajax_return_values_total_credito($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("total_credito", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->total_credito);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['total_credito'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- flete
   function ajax_return_values_flete($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("flete", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->flete);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['flete'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- seguro
   function ajax_return_values_seguro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("seguro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->seguro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['seguro'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- flete_contra
   function ajax_return_values_flete_contra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("flete_contra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->flete_contra);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['flete_contra'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- acarreos
   function ajax_return_values_acarreos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("acarreos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->acarreos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['acarreos'] = array(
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

          //----- base_sin_iva
   function ajax_return_values_base_sin_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("base_sin_iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->base_sin_iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['base_sin_iva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- bruto_sin_iva
   function ajax_return_values_bruto_sin_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("bruto_sin_iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->bruto_sin_iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['bruto_sin_iva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- excento_masflete
   function ajax_return_values_excento_masflete($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("excento_masflete", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->excento_masflete);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['excento_masflete'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dpp
   function ajax_return_values_dpp($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dpp", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dpp);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dpp'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- anticipo
   function ajax_return_values_anticipo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("anticipo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->anticipo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['anticipo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otros_dscto_gravado
   function ajax_return_values_otros_dscto_gravado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otros_dscto_gravado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otros_dscto_gravado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otros_dscto_gravado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- anticipos_pendientes
   function ajax_return_values_anticipos_pendientes($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("anticipos_pendientes", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->anticipos_pendientes);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['anticipos_pendientes'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otros_dscto_excento
   function ajax_return_values_otros_dscto_excento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otros_dscto_excento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otros_dscto_excento);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otros_dscto_excento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dscto_condicionado
   function ajax_return_values_dscto_condicionado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_condicionado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dscto_condicionado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dscto_condicionado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dpp_porcentaje
   function ajax_return_values_dpp_porcentaje($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dpp_porcentaje", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dpp_porcentaje);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dpp_porcentaje'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- doc
   function ajax_return_values_doc($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc);
              $aLookup = array();
              $this->nm_tira_formatacao();
              $comando_multiul = "SELECT id, nombre_archivo FROM fotos_causacion WHERE id_causacion = " . $this->id . " ORDER BY id ASC";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->nm_formatar_campos();
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form__tmp_causa_doc_mob_pack_ajax_response();
                  }
                  exit;
              }
              $muHtml      = '';
              $muHtmlArray = array();
              $muItemCount = 1;
              while (!$rs_mu->EOF)
              {
                  $muKey      = $rs_mu->fields[0];
                  $muData     = $rs_mu->fields[1];
                  $muLink     = '';
                  $muLabel    = '';
                  $muExtension = pathinfo($muData, PATHINFO_EXTENSION);
                  $muExtension = null == $muExtension ? '' : '.' . $muExtension;
                  $muFile      = 'sc_doc_' . md5(mt_rand(1, 1000) . microtime() . session_id());
                  $muFileTN    = $muFile . '_tn' . $muExtension;
                  $muFile      = $muFile . $muExtension;
                  if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['download_filenames']))
                  {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['download_filenames'] = array();
                  }
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['download_filenames'][$muFile] = $muData;
                  $muSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                  $muDirOrig = $this->Ini->path_doc . $muSubDir . '/';
                  if (!@is_dir($muDirOrig))
                  {
                      @mkdir($muDirOrig);
                  }
                  @copy($muDirOrig . $muData, $this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile);
                  $muLink = "javascript:nm_mostra_doc('documento_db', '" . str_replace("'", "\'", substr($muFile, 3)) . "', 'form__tmp_causa_doc')";
                  $muLabel .= '<img src="' . $this->gera_icone($muFile) . '" style="border-width: 0">';
                  $muLabel .= $muData;
                  $muHtmlItem  = '<span class="id_mu_item_doc">';
                  $muHtmlItem .= '<span class="id_mu_data_doc">';
                  if ('' != $muLink)
                  {
                      $muHtmlItem .= '<a href="' . $muLink . '" class="scFormLinkOdd">';
                  }
                  $muHtmlItem .= $muLabel;
                  if ('' != $muLink)
                  {
                      $muHtmlItem .= '</a>';
                  }
                  $muHtmlItem .= '</span>';
                  $muHtmlItem .= '<br />';
                  $muHtmlItem   .= '<span class="id_mu_all_chkbx_doc"><input type="checkbox" id="id_mu_chkbx_opt_doc_' . $muItemCount . '" class="id_mu_chkbx_doc" value="' . $muKey . '" /><label for="id_mu_chkbx_opt_doc_' . $muItemCount . '">' . $this->Ini->Nm_lang['lang_errm_mu_delfile'] . '</label></span>';
                  $muHtmlItem   .= '</span>';
                  $muHtmlArray[] = $muHtmlItem;
                  $rs_mu->MoveNext();
                  $muItemCount++;
              }
              if (0 < sizeof($muHtmlArray))
              {
                  $muColCount = 2;
                  $muColNow   = 0;
                  $muHtml     = '<table style="border-width: 0; border-collapse: collapse">';
                  $muOpenTR   = false;
                  foreach ($muHtmlArray as $muHtmlItem)
                  {
                      if (0 == $muColNow)
                      {
                          $muHtml  .= '<tr>';
                          $muOpenTR = true;
                      }
                      $muHtml .= '<td style="padding: 2px; vertical-align: top">' . $muHtmlItem . '</td>';
                      $muColNow++;
                      if ($muColCount == $muColNow)
                      {
                          $muColNow = 0;
                          $muHtml  .= '</tr>';
                          $muOpenTR = false;
                      }
                  }
                  if ($muOpenTR)
                  {
                      $muHtml .= '</tr>';
                  }
                  $muHtml .= '</table>';
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc'] = array(
                       'row'    => '',
               'type'    => 'multi_upload',
               'valList' => array($sTmpValue),
               'mulHtml' => $muHtml,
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_fa_compras)) {$this->sc_temp_fa_compras = (isset($_SESSION['fa_compras'])) ? $_SESSION['fa_compras'] : "";}
 $this->sc_temp_fa_compras = "Compras/" . date("Y-m-d");
if (isset($this->sc_temp_fa_compras)) { $_SESSION['fa_compras'] = $this->sc_temp_fa_compras;}
$_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'off'; 
      }
      if (empty($this->fechacausacion))
      {
          $this->fechacausacion_hora = $this->fechacausacion;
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
      $this->base = str_replace($sc_parm1, $sc_parm2, $this->base); 
      $this->subtotal = str_replace($sc_parm1, $sc_parm2, $this->subtotal); 
      $this->valorbruto = str_replace($sc_parm1, $sc_parm2, $this->valorbruto); 
      $this->base_calculo = str_replace($sc_parm1, $sc_parm2, $this->base_calculo); 
      $this->con_ivamas_flete = str_replace($sc_parm1, $sc_parm2, $this->con_ivamas_flete); 
      $this->cant_items = str_replace($sc_parm1, $sc_parm2, $this->cant_items); 
      $this->saldo_credito = str_replace($sc_parm1, $sc_parm2, $this->saldo_credito); 
      $this->base_con_iva = str_replace($sc_parm1, $sc_parm2, $this->base_con_iva); 
      $this->retefuente = str_replace($sc_parm1, $sc_parm2, $this->retefuente); 
      $this->reteiva = str_replace($sc_parm1, $sc_parm2, $this->reteiva); 
      $this->reteica = str_replace($sc_parm1, $sc_parm2, $this->reteica); 
      $this->total_debito = str_replace($sc_parm1, $sc_parm2, $this->total_debito); 
      $this->total_credito = str_replace($sc_parm1, $sc_parm2, $this->total_credito); 
      $this->flete = str_replace($sc_parm1, $sc_parm2, $this->flete); 
      $this->seguro = str_replace($sc_parm1, $sc_parm2, $this->seguro); 
      $this->flete_contra = str_replace($sc_parm1, $sc_parm2, $this->flete_contra); 
      $this->acarreos = str_replace($sc_parm1, $sc_parm2, $this->acarreos); 
      $this->base_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->base_sin_iva); 
      $this->bruto_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->bruto_sin_iva); 
      $this->excento_masflete = str_replace($sc_parm1, $sc_parm2, $this->excento_masflete); 
      $this->dpp = str_replace($sc_parm1, $sc_parm2, $this->dpp); 
      $this->anticipo = str_replace($sc_parm1, $sc_parm2, $this->anticipo); 
      $this->otros_dscto_gravado = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_gravado); 
      $this->anticipos_pendientes = str_replace($sc_parm1, $sc_parm2, $this->anticipos_pendientes); 
      $this->otros_dscto_excento = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_excento); 
      $this->dscto_condicionado = str_replace($sc_parm1, $sc_parm2, $this->dscto_condicionado); 
      $this->dpp_porcentaje = str_replace($sc_parm1, $sc_parm2, $this->dpp_porcentaje); 
      $this->trm = str_replace($sc_parm1, $sc_parm2, $this->trm); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->base = "'" . $this->base . "'";
      $this->subtotal = "'" . $this->subtotal . "'";
      $this->valorbruto = "'" . $this->valorbruto . "'";
      $this->base_calculo = "'" . $this->base_calculo . "'";
      $this->con_ivamas_flete = "'" . $this->con_ivamas_flete . "'";
      $this->cant_items = "'" . $this->cant_items . "'";
      $this->saldo_credito = "'" . $this->saldo_credito . "'";
      $this->base_con_iva = "'" . $this->base_con_iva . "'";
      $this->retefuente = "'" . $this->retefuente . "'";
      $this->reteiva = "'" . $this->reteiva . "'";
      $this->reteica = "'" . $this->reteica . "'";
      $this->total_debito = "'" . $this->total_debito . "'";
      $this->total_credito = "'" . $this->total_credito . "'";
      $this->flete = "'" . $this->flete . "'";
      $this->seguro = "'" . $this->seguro . "'";
      $this->flete_contra = "'" . $this->flete_contra . "'";
      $this->acarreos = "'" . $this->acarreos . "'";
      $this->base_sin_iva = "'" . $this->base_sin_iva . "'";
      $this->bruto_sin_iva = "'" . $this->bruto_sin_iva . "'";
      $this->excento_masflete = "'" . $this->excento_masflete . "'";
      $this->dpp = "'" . $this->dpp . "'";
      $this->anticipo = "'" . $this->anticipo . "'";
      $this->otros_dscto_gravado = "'" . $this->otros_dscto_gravado . "'";
      $this->anticipos_pendientes = "'" . $this->anticipos_pendientes . "'";
      $this->otros_dscto_excento = "'" . $this->otros_dscto_excento . "'";
      $this->dscto_condicionado = "'" . $this->dscto_condicionado . "'";
      $this->dpp_porcentaje = "'" . $this->dpp_porcentaje . "'";
      $this->trm = "'" . $this->trm . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->base = str_replace("'", "", $this->base); 
      $this->subtotal = str_replace("'", "", $this->subtotal); 
      $this->valorbruto = str_replace("'", "", $this->valorbruto); 
      $this->base_calculo = str_replace("'", "", $this->base_calculo); 
      $this->con_ivamas_flete = str_replace("'", "", $this->con_ivamas_flete); 
      $this->cant_items = str_replace("'", "", $this->cant_items); 
      $this->saldo_credito = str_replace("'", "", $this->saldo_credito); 
      $this->base_con_iva = str_replace("'", "", $this->base_con_iva); 
      $this->retefuente = str_replace("'", "", $this->retefuente); 
      $this->reteiva = str_replace("'", "", $this->reteiva); 
      $this->reteica = str_replace("'", "", $this->reteica); 
      $this->total_debito = str_replace("'", "", $this->total_debito); 
      $this->total_credito = str_replace("'", "", $this->total_credito); 
      $this->flete = str_replace("'", "", $this->flete); 
      $this->seguro = str_replace("'", "", $this->seguro); 
      $this->flete_contra = str_replace("'", "", $this->flete_contra); 
      $this->acarreos = str_replace("'", "", $this->acarreos); 
      $this->base_sin_iva = str_replace("'", "", $this->base_sin_iva); 
      $this->bruto_sin_iva = str_replace("'", "", $this->bruto_sin_iva); 
      $this->excento_masflete = str_replace("'", "", $this->excento_masflete); 
      $this->dpp = str_replace("'", "", $this->dpp); 
      $this->anticipo = str_replace("'", "", $this->anticipo); 
      $this->otros_dscto_gravado = str_replace("'", "", $this->otros_dscto_gravado); 
      $this->anticipos_pendientes = str_replace("'", "", $this->anticipos_pendientes); 
      $this->otros_dscto_excento = str_replace("'", "", $this->otros_dscto_excento); 
      $this->dscto_condicionado = str_replace("'", "", $this->dscto_condicionado); 
      $this->dpp_porcentaje = str_replace("'", "", $this->dpp_porcentaje); 
      $this->trm = str_replace("'", "", $this->trm); 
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
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_factura_proveedor = $this->factura_proveedor;
    $original_id = $this->id;
}
  
      $nm_select = "select id from _tmp_orden_compra where proveedorid=$this->proveedorid  and factura_proveedor='$this->factura_proveedor' and state=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cauf = array();
     if ($this->proveedorid != "")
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
                      $this->ds_cauf[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cauf = false;
          $this->ds_cauf_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty($this->ds_cauf ))
{
	$iden=$this->ds_cauf[0][0];
	if($iden != $this->id ){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= 'Factura del Proveedor ya fue ingresada';
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form__tmp_causa_doc_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = 'Factura del Proveedor ya fue ingresada';
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'off';
        form__tmp_causa_doc_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'off';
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
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_factura_proveedor != $this->factura_proveedor || (isset($bFlagRead_factura_proveedor) && $bFlagRead_factura_proveedor)))
    {
        $this->ajax_return_values_factura_proveedor(true);
    }
    if (($original_id != $this->id || (isset($bFlagRead_id) && $bFlagRead_id)))
    {
        $this->ajax_return_values_id(true);
    }
}
$_SESSION['scriptcase']['form__tmp_causa_doc_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['id'] = $this->id;
      $NM_val_form['serial'] = $this->serial;
      $NM_val_form['factura_proveedor'] = $this->factura_proveedor;
      $NM_val_form['base'] = $this->base;
      $NM_val_form['subtotal'] = $this->subtotal;
      $NM_val_form['valorbruto'] = $this->valorbruto;
      $NM_val_form['base_calculo'] = $this->base_calculo;
      $NM_val_form['con_ivamas_flete'] = $this->con_ivamas_flete;
      $NM_val_form['cant_items'] = $this->cant_items;
      $NM_val_form['saldo_credito'] = $this->saldo_credito;
      $NM_val_form['base_con_iva'] = $this->base_con_iva;
      $NM_val_form['descuento'] = $this->descuento;
      $NM_val_form['iva'] = $this->iva;
      $NM_val_form['retefuente'] = $this->retefuente;
      $NM_val_form['reteiva'] = $this->reteiva;
      $NM_val_form['reteica'] = $this->reteica;
      $NM_val_form['total_debito'] = $this->total_debito;
      $NM_val_form['total_credito'] = $this->total_credito;
      $NM_val_form['flete'] = $this->flete;
      $NM_val_form['seguro'] = $this->seguro;
      $NM_val_form['flete_contra'] = $this->flete_contra;
      $NM_val_form['acarreos'] = $this->acarreos;
      $NM_val_form['total'] = $this->total;
      $NM_val_form['base_sin_iva'] = $this->base_sin_iva;
      $NM_val_form['bruto_sin_iva'] = $this->bruto_sin_iva;
      $NM_val_form['excento_masflete'] = $this->excento_masflete;
      $NM_val_form['dpp'] = $this->dpp;
      $NM_val_form['anticipo'] = $this->anticipo;
      $NM_val_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
      $NM_val_form['anticipos_pendientes'] = $this->anticipos_pendientes;
      $NM_val_form['otros_dscto_excento'] = $this->otros_dscto_excento;
      $NM_val_form['dscto_condicionado'] = $this->dscto_condicionado;
      $NM_val_form['dpp_porcentaje'] = $this->dpp_porcentaje;
      $NM_val_form['doc'] = $this->doc;
      $NM_val_form['ccostos'] = $this->ccostos;
      $NM_val_form['pedido'] = $this->pedido;
      $NM_val_form['fecha'] = $this->fecha;
      $NM_val_form['fecha_limite'] = $this->fecha_limite;
      $NM_val_form['proveedorid'] = $this->proveedorid;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['letras'] = $this->letras;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['dinero'] = $this->dinero;
      $NM_val_form['trm'] = $this->trm;
      $NM_val_form['destino'] = $this->destino;
      $NM_val_form['ivaflete'] = $this->ivaflete;
      $NM_val_form['ivaseguro'] = $this->ivaseguro;
      $NM_val_form['identificaoc'] = $this->identificaoc;
      $NM_val_form['fechacausacion'] = $this->fechacausacion;
      $NM_val_form['usuariocausacion'] = $this->usuariocausacion;
      $NM_val_form['ofsolicita'] = $this->ofsolicita;
      $NM_val_form['fecha_facturap'] = $this->fecha_facturap;
      $NM_val_form['cuenta'] = $this->cuenta;
      $NM_val_form['inconsistencia'] = $this->inconsistencia;
      $NM_val_form['state'] = $this->state;
      $NM_val_form['numinconsistencia'] = $this->numinconsistencia;
      $NM_val_form['numtraslados'] = $this->numtraslados;
      $NM_val_form['tipo_pronto_pago'] = $this->tipo_pronto_pago;
      $NM_val_form['cond_pago'] = $this->cond_pago;
      $NM_val_form['iva_acarreo'] = $this->iva_acarreo;
      $NM_val_form['prefijo'] = $this->prefijo;
      $NM_val_form['idtrecepcion'] = $this->idtrecepcion;
      $NM_val_form['subcentro'] = $this->subcentro;
      $NM_val_form['mov_dinamico'] = $this->mov_dinamico;
      $NM_val_form['tipo_causacion'] = $this->tipo_causacion;
      $NM_val_form['flete_en_costo'] = $this->flete_en_costo;
      $NM_val_form['descripcion_mov'] = $this->descripcion_mov;
      $NM_val_form['comparado_maestro'] = $this->comparado_maestro;
      if ($this->id == "")  
      { 
          $this->id = 0;
      } 
      if ($this->ccostos == "")  
      { 
          $this->ccostos = 0;
          $this->sc_force_zero[] = 'ccostos';
      } 
      if ($this->pedido == "")  
      { 
          $this->pedido = 0;
          $this->sc_force_zero[] = 'pedido';
      } 
      if ($this->proveedorid == "")  
      { 
          $this->proveedorid = 0;
          $this->sc_force_zero[] = 'proveedorid';
      } 
      if ($this->total == "")  
      { 
          $this->total = 0;
          $this->sc_force_zero[] = 'total';
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->dinero == "")  
      { 
          $this->dinero = 0;
          $this->sc_force_zero[] = 'dinero';
      } 
      if ($this->trm == "")  
      { 
          $this->trm = 0;
          $this->sc_force_zero[] = 'trm';
      } 
      if ($this->destino == "")  
      { 
          $this->destino = 0;
          $this->sc_force_zero[] = 'destino';
      } 
      if ($this->base == "")  
      { 
          $this->base = 0;
          $this->sc_force_zero[] = 'base';
      } 
      if ($this->subtotal == "")  
      { 
          $this->subtotal = 0;
          $this->sc_force_zero[] = 'subtotal';
      } 
      if ($this->descuento == "")  
      { 
          $this->descuento = 0;
          $this->sc_force_zero[] = 'descuento';
      } 
      if ($this->iva == "")  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if ($this->flete == "")  
      { 
          $this->flete = 0;
          $this->sc_force_zero[] = 'flete';
      } 
      if ($this->ivaflete == "")  
      { 
          $this->ivaflete = 0;
          $this->sc_force_zero[] = 'ivaflete';
      } 
      if ($this->seguro == "")  
      { 
          $this->seguro = 0;
          $this->sc_force_zero[] = 'seguro';
      } 
      if ($this->ivaseguro == "")  
      { 
          $this->ivaseguro = 0;
          $this->sc_force_zero[] = 'ivaseguro';
      } 
      if ($this->reteiva == "")  
      { 
          $this->reteiva = 0;
          $this->sc_force_zero[] = 'reteiva';
      } 
      if ($this->reteica == "")  
      { 
          $this->reteica = 0;
          $this->sc_force_zero[] = 'reteica';
      } 
      if ($this->retefuente == "")  
      { 
          $this->retefuente = 0;
          $this->sc_force_zero[] = 'retefuente';
      } 
      if ($this->identificaoc == "")  
      { 
          $this->identificaoc = 0;
          $this->sc_force_zero[] = 'identificaoc';
      } 
      if ($this->ofsolicita == "")  
      { 
          $this->ofsolicita = 0;
          $this->sc_force_zero[] = 'ofsolicita';
      } 
      if ($this->cuenta == "")  
      { 
          $this->cuenta = 0;
          $this->sc_force_zero[] = 'cuenta';
      } 
      if ($this->state == "")  
      { 
          $this->state = 0;
          $this->sc_force_zero[] = 'state';
      } 
      if ($this->numinconsistencia == "")  
      { 
          $this->numinconsistencia = 0;
          $this->sc_force_zero[] = 'numinconsistencia';
      } 
      if ($this->numtraslados == "")  
      { 
          $this->numtraslados = 0;
          $this->sc_force_zero[] = 'numtraslados';
      } 
      if ($this->dpp == "")  
      { 
          $this->dpp = 0;
          $this->sc_force_zero[] = 'dpp';
      } 
      if ($this->tipo_pronto_pago == "")  
      { 
          $this->tipo_pronto_pago = 0;
          $this->sc_force_zero[] = 'tipo_pronto_pago';
      } 
      if ($this->dscto_condicionado == "")  
      { 
          $this->dscto_condicionado = 0;
          $this->sc_force_zero[] = 'dscto_condicionado';
      } 
      if ($this->cond_pago == "")  
      { 
          $this->cond_pago = 0;
          $this->sc_force_zero[] = 'cond_pago';
      } 
      if ($this->base_sin_iva == "")  
      { 
          $this->base_sin_iva = 0;
          $this->sc_force_zero[] = 'base_sin_iva';
      } 
      if ($this->con_ivamas_flete == "")  
      { 
          $this->con_ivamas_flete = 0;
          $this->sc_force_zero[] = 'con_ivamas_flete';
      } 
      if ($this->valorbruto == "")  
      { 
          $this->valorbruto = 0;
          $this->sc_force_zero[] = 'valorbruto';
      } 
      if ($this->base_calculo == "")  
      { 
          $this->base_calculo = 0;
          $this->sc_force_zero[] = 'base_calculo';
      } 
      if ($this->acarreos == "")  
      { 
          $this->acarreos = 0;
          $this->sc_force_zero[] = 'acarreos';
      } 
      if ($this->iva_acarreo == "")  
      { 
          $this->iva_acarreo = 0;
          $this->sc_force_zero[] = 'iva_acarreo';
      } 
      if ($this->anticipo == "")  
      { 
          $this->anticipo = 0;
          $this->sc_force_zero[] = 'anticipo';
      } 
      if ($this->excento_masflete == "")  
      { 
          $this->excento_masflete = 0;
          $this->sc_force_zero[] = 'excento_masflete';
      } 
      if ($this->base_con_iva == "")  
      { 
          $this->base_con_iva = 0;
          $this->sc_force_zero[] = 'base_con_iva';
      } 
      if ($this->bruto_sin_iva == "")  
      { 
          $this->bruto_sin_iva = 0;
          $this->sc_force_zero[] = 'bruto_sin_iva';
      } 
      if ($this->otros_dscto_excento == "")  
      { 
          $this->otros_dscto_excento = 0;
          $this->sc_force_zero[] = 'otros_dscto_excento';
      } 
      if ($this->otros_dscto_gravado == "")  
      { 
          $this->otros_dscto_gravado = 0;
          $this->sc_force_zero[] = 'otros_dscto_gravado';
      } 
      if ($this->saldo_credito == "")  
      { 
          $this->saldo_credito = 0;
          $this->sc_force_zero[] = 'saldo_credito';
      } 
      if ($this->cant_items == "")  
      { 
          $this->cant_items = 0;
          $this->sc_force_zero[] = 'cant_items';
      } 
      if ($this->flete_contra == "")  
      { 
          $this->flete_contra = 0;
          $this->sc_force_zero[] = 'flete_contra';
      } 
      if ($this->dpp_porcentaje == "")  
      { 
          $this->dpp_porcentaje = 0;
          $this->sc_force_zero[] = 'dpp_porcentaje';
      } 
      if ($this->idtrecepcion == "")  
      { 
          $this->idtrecepcion = 0;
          $this->sc_force_zero[] = 'idtrecepcion';
      } 
      if ($this->subcentro == "")  
      { 
          $this->subcentro = 0;
          $this->sc_force_zero[] = 'subcentro';
      } 
      if ($this->anticipos_pendientes == "")  
      { 
          $this->anticipos_pendientes = 0;
          $this->sc_force_zero[] = 'anticipos_pendientes';
      } 
      if ($this->total_debito == "")  
      { 
          $this->total_debito = 0;
          $this->sc_force_zero[] = 'total_debito';
      } 
      if ($this->total_credito == "")  
      { 
          $this->total_credito = 0;
          $this->sc_force_zero[] = 'total_credito';
      } 
      if ($this->tipo_causacion == "")  
      { 
          $this->tipo_causacion = 0;
          $this->sc_force_zero[] = 'tipo_causacion';
      } 
      if ($this->flete_en_costo == "")  
      { 
          $this->flete_en_costo = 0;
          $this->sc_force_zero[] = 'flete_en_costo';
      } 
      if ($this->comparado_maestro == "")  
      { 
          $this->comparado_maestro = 0;
          $this->sc_force_zero[] = 'comparado_maestro';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha == "")  
          { 
              $this->fecha = "null"; 
              $NM_val_null[] = "fecha";
          } 
          if ($this->fecha_limite == "")  
          { 
              $this->fecha_limite = "null"; 
              $NM_val_null[] = "fecha_limite";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->letras_before_qstr = $this->letras;
          $this->letras = substr($this->Db->qstr($this->letras), 1, -1); 
          if ($this->letras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->letras = "null"; 
              $NM_val_null[] = "letras";
          } 
          $this->factura_proveedor_before_qstr = $this->factura_proveedor;
          $this->factura_proveedor = substr($this->Db->qstr($this->factura_proveedor), 1, -1); 
          if ($this->factura_proveedor == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->factura_proveedor = "null"; 
              $NM_val_null[] = "factura_proveedor";
          } 
          if ($this->fechacausacion == "")  
          { 
              $this->fechacausacion = "null"; 
              $NM_val_null[] = "fechacausacion";
          } 
          $this->usuariocausacion_before_qstr = $this->usuariocausacion;
          $this->usuariocausacion = substr($this->Db->qstr($this->usuariocausacion), 1, -1); 
          if ($this->usuariocausacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuariocausacion = "null"; 
              $NM_val_null[] = "usuariocausacion";
          } 
          if ($this->fecha_facturap == "")  
          { 
              $this->fecha_facturap = "null"; 
              $NM_val_null[] = "fecha_facturap";
          } 
          $this->inconsistencia_before_qstr = $this->inconsistencia;
          $this->inconsistencia = substr($this->Db->qstr($this->inconsistencia), 1, -1); 
          if ($this->inconsistencia == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->inconsistencia = "null"; 
              $NM_val_null[] = "inconsistencia";
          } 
          $this->prefijo_before_qstr = $this->prefijo;
          $this->prefijo = substr($this->Db->qstr($this->prefijo), 1, -1); 
          if ($this->prefijo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->prefijo = "null"; 
              $NM_val_null[] = "prefijo";
          } 
          $this->serial_before_qstr = $this->serial;
          $this->serial = substr($this->Db->qstr($this->serial), 1, -1); 
          if ($this->serial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->serial = "null"; 
              $NM_val_null[] = "serial";
          } 
          $this->mov_dinamico_before_qstr = $this->mov_dinamico;
          $this->mov_dinamico = substr($this->Db->qstr($this->mov_dinamico), 1, -1); 
          if ($this->mov_dinamico == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->mov_dinamico = "null"; 
              $NM_val_null[] = "mov_dinamico";
          } 
          $this->descripcion_mov_before_qstr = $this->descripcion_mov;
          $this->descripcion_mov = substr($this->Db->qstr($this->descripcion_mov), 1, -1); 
          if ($this->descripcion_mov == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion_mov = "null"; 
              $NM_val_null[] = "descripcion_mov";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['decimal_db'] == ",") 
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
                 form__tmp_causa_doc_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "total = $this->total, base = $this->base, subtotal = $this->subtotal, descuento = $this->descuento, iva = $this->iva, factura_proveedor = '$this->factura_proveedor', flete = $this->flete, seguro = $this->seguro, reteiva = $this->reteiva, reteica = $this->reteica, retefuente = $this->retefuente, dpp = $this->dpp, dscto_condicionado = $this->dscto_condicionado, base_sin_iva = $this->base_sin_iva, con_ivamas_flete = $this->con_ivamas_flete, valorbruto = $this->valorbruto, base_calculo = $this->base_calculo, acarreos = $this->acarreos, anticipo = $this->anticipo, excento_masflete = $this->excento_masflete, base_con_iva = $this->base_con_iva, bruto_sin_iva = $this->bruto_sin_iva, otros_dscto_excento = $this->otros_dscto_excento, otros_dscto_gravado = $this->otros_dscto_gravado, saldo_credito = $this->saldo_credito, cant_items = $this->cant_items, flete_contra = $this->flete_contra, dpp_porcentaje = $this->dpp_porcentaje, serial = '$this->serial', anticipos_pendientes = $this->anticipos_pendientes, total_debito = $this->total_debito, total_credito = $this->total_credito"; 
              } 
              if (isset($NM_val_form['ccostos']) && $NM_val_form['ccostos'] != $this->nmgp_dados_select['ccostos']) 
              { 
                  $SC_fields_update[] = "ccostos = $this->ccostos"; 
              } 
              if (isset($NM_val_form['pedido']) && $NM_val_form['pedido'] != $this->nmgp_dados_select['pedido']) 
              { 
                  $SC_fields_update[] = "pedido = $this->pedido"; 
              } 
              if (isset($NM_val_form['fecha']) && $NM_val_form['fecha'] != $this->nmgp_dados_select['fecha']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha = #$this->fecha#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha = EXTEND('" . $this->fecha . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['fecha_limite']) && $NM_val_form['fecha_limite'] != $this->nmgp_dados_select['fecha_limite']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_limite = #$this->fecha_limite#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_limite = EXTEND('" . $this->fecha_limite . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_limite = " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['proveedorid']) && $NM_val_form['proveedorid'] != $this->nmgp_dados_select['proveedorid']) 
              { 
                  $SC_fields_update[] = "proveedorid = $this->proveedorid"; 
              } 
              if (isset($NM_val_form['usuario']) && $NM_val_form['usuario'] != $this->nmgp_dados_select['usuario']) 
              { 
                  $SC_fields_update[] = "usuario = '$this->usuario'"; 
              } 
              if (isset($NM_val_form['letras']) && $NM_val_form['letras'] != $this->nmgp_dados_select['letras']) 
              { 
                  $SC_fields_update[] = "letras = '$this->letras'"; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado"; 
              } 
              if (isset($NM_val_form['dinero']) && $NM_val_form['dinero'] != $this->nmgp_dados_select['dinero']) 
              { 
                  $SC_fields_update[] = "dinero = $this->dinero"; 
              } 
              if (isset($NM_val_form['trm']) && $NM_val_form['trm'] != $this->nmgp_dados_select['trm']) 
              { 
                  $SC_fields_update[] = "trm = $this->trm"; 
              } 
              if (isset($NM_val_form['destino']) && $NM_val_form['destino'] != $this->nmgp_dados_select['destino']) 
              { 
                  $SC_fields_update[] = "destino = $this->destino"; 
              } 
              if (isset($NM_val_form['ivaflete']) && $NM_val_form['ivaflete'] != $this->nmgp_dados_select['ivaflete']) 
              { 
                  $SC_fields_update[] = "ivaflete = $this->ivaflete"; 
              } 
              if (isset($NM_val_form['ivaseguro']) && $NM_val_form['ivaseguro'] != $this->nmgp_dados_select['ivaseguro']) 
              { 
                  $SC_fields_update[] = "ivaseguro = $this->ivaseguro"; 
              } 
              if (isset($NM_val_form['identificaoc']) && $NM_val_form['identificaoc'] != $this->nmgp_dados_select['identificaoc']) 
              { 
                  $SC_fields_update[] = "identificaoc = $this->identificaoc"; 
              } 
              if (isset($NM_val_form['fechacausacion']) && $NM_val_form['fechacausacion'] != $this->nmgp_dados_select['fechacausacion']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechacausacion = #$this->fechacausacion#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechacausacion = EXTEND('" . $this->fechacausacion . "', YEAR TO FRACTION)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechacausacion = " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['usuariocausacion']) && $NM_val_form['usuariocausacion'] != $this->nmgp_dados_select['usuariocausacion']) 
              { 
                  $SC_fields_update[] = "usuariocausacion = '$this->usuariocausacion'"; 
              } 
              if (isset($NM_val_form['ofsolicita']) && $NM_val_form['ofsolicita'] != $this->nmgp_dados_select['ofsolicita']) 
              { 
                  $SC_fields_update[] = "ofsolicita = $this->ofsolicita"; 
              } 
              if (isset($NM_val_form['fecha_facturap']) && $NM_val_form['fecha_facturap'] != $this->nmgp_dados_select['fecha_facturap']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_facturap = #$this->fecha_facturap#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_facturap = EXTEND('" . $this->fecha_facturap . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_facturap = " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['cuenta']) && $NM_val_form['cuenta'] != $this->nmgp_dados_select['cuenta']) 
              { 
                  $SC_fields_update[] = "cuenta = $this->cuenta"; 
              } 
              if (isset($NM_val_form['inconsistencia']) && $NM_val_form['inconsistencia'] != $this->nmgp_dados_select['inconsistencia']) 
              { 
                  $SC_fields_update[] = "inconsistencia = '$this->inconsistencia'"; 
              } 
              if (isset($NM_val_form['state']) && $NM_val_form['state'] != $this->nmgp_dados_select['state']) 
              { 
                  $SC_fields_update[] = "state = $this->state"; 
              } 
              if (isset($NM_val_form['numinconsistencia']) && $NM_val_form['numinconsistencia'] != $this->nmgp_dados_select['numinconsistencia']) 
              { 
                  $SC_fields_update[] = "numinconsistencia = $this->numinconsistencia"; 
              } 
              if (isset($NM_val_form['numtraslados']) && $NM_val_form['numtraslados'] != $this->nmgp_dados_select['numtraslados']) 
              { 
                  $SC_fields_update[] = "numtraslados = $this->numtraslados"; 
              } 
              if (isset($NM_val_form['tipo_pronto_pago']) && $NM_val_form['tipo_pronto_pago'] != $this->nmgp_dados_select['tipo_pronto_pago']) 
              { 
                  $SC_fields_update[] = "tipo_pronto_pago = $this->tipo_pronto_pago"; 
              } 
              if (isset($NM_val_form['cond_pago']) && $NM_val_form['cond_pago'] != $this->nmgp_dados_select['cond_pago']) 
              { 
                  $SC_fields_update[] = "cond_pago = $this->cond_pago"; 
              } 
              if (isset($NM_val_form['iva_acarreo']) && $NM_val_form['iva_acarreo'] != $this->nmgp_dados_select['iva_acarreo']) 
              { 
                  $SC_fields_update[] = "iva_acarreo = $this->iva_acarreo"; 
              } 
              if (isset($NM_val_form['prefijo']) && $NM_val_form['prefijo'] != $this->nmgp_dados_select['prefijo']) 
              { 
                  $SC_fields_update[] = "prefijo = '$this->prefijo'"; 
              } 
              if (isset($NM_val_form['idtrecepcion']) && $NM_val_form['idtrecepcion'] != $this->nmgp_dados_select['idtrecepcion']) 
              { 
                  $SC_fields_update[] = "idtrecepcion = $this->idtrecepcion"; 
              } 
              if (isset($NM_val_form['subcentro']) && $NM_val_form['subcentro'] != $this->nmgp_dados_select['subcentro']) 
              { 
                  $SC_fields_update[] = "subcentro = $this->subcentro"; 
              } 
              if (isset($NM_val_form['mov_dinamico']) && $NM_val_form['mov_dinamico'] != $this->nmgp_dados_select['mov_dinamico']) 
              { 
                  $SC_fields_update[] = "mov_dinamico = '$this->mov_dinamico'"; 
              } 
              if (isset($NM_val_form['tipo_causacion']) && $NM_val_form['tipo_causacion'] != $this->nmgp_dados_select['tipo_causacion']) 
              { 
                  $SC_fields_update[] = "tipo_causacion = $this->tipo_causacion"; 
              } 
              if (isset($NM_val_form['flete_en_costo']) && $NM_val_form['flete_en_costo'] != $this->nmgp_dados_select['flete_en_costo']) 
              { 
                  $SC_fields_update[] = "flete_en_costo = $this->flete_en_costo"; 
              } 
              if (isset($NM_val_form['descripcion_mov']) && $NM_val_form['descripcion_mov'] != $this->nmgp_dados_select['descripcion_mov']) 
              { 
                  $SC_fields_update[] = "descripcion_mov = '$this->descripcion_mov'"; 
              } 
              if (isset($NM_val_form['comparado_maestro']) && $NM_val_form['comparado_maestro'] != $this->nmgp_dados_select['comparado_maestro']) 
              { 
                  $SC_fields_update[] = "comparado_maestro = $this->comparado_maestro"; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $comando .= implode(",", $SC_fields_update);  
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
              $useUpdateProcedure = false;
              if (!empty($SC_fields_update) || $useUpdateProcedure)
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
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "id";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form__tmp_causa_doc_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_doc));
                  foreach ($aUlInfo as $sUlInfo)
                  {
                      $aMUDelKey   = array();
                      $aUlFileData = explode('@sci@', $sUlInfo);
                      if ('del' == $aUlFileData[0])
                      {
                          $aMUDelKey[] = $aUlFileData[1];
                      }
                      if (!empty($aMUDelKey))
                      {
                          $sMUDelete = "SELECT nombre_archivo FROM fotos_causacion WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotos_causacion WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $rs_mu->Close();
                      }
                  }
                  foreach ($aUlInfo as $sUlInfo)
                  {
                      $aUlFileData = explode('@sci@', $sUlInfo);
                      if ('add' == $aUlFileData[0])
                      {
                          $aUlFileData[1] = sc_filename_unprotect_chars($aUlFileData[1]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "doc");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          $comando = str_replace('__!SC_REMOVE!__,', '', $comando);
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando;
                          $rs_mu = $this->Db->Execute($comando);
                          if ($rs_mu === false && !$rs_mu->EOF)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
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
          $this->usuario = $this->usuario_before_qstr;
          $this->letras = $this->letras_before_qstr;
          $this->factura_proveedor = $this->factura_proveedor_before_qstr;
          $this->usuariocausacion = $this->usuariocausacion_before_qstr;
          $this->inconsistencia = $this->inconsistencia_before_qstr;
          $this->prefijo = $this->prefijo_before_qstr;
          $this->serial = $this->serial_before_qstr;
          $this->mov_dinamico = $this->mov_dinamico_before_qstr;
          $this->descripcion_mov = $this->descripcion_mov_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id'])) { $this->id = $NM_val_form['id']; }
              elseif (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
              if     (isset($NM_val_form) && isset($NM_val_form['total'])) { $this->total = $NM_val_form['total']; }
              elseif (isset($this->total)) { $this->nm_limpa_alfa($this->total); }
              if     (isset($NM_val_form) && isset($NM_val_form['base'])) { $this->base = $NM_val_form['base']; }
              elseif (isset($this->base)) { $this->nm_limpa_alfa($this->base); }
              if     (isset($NM_val_form) && isset($NM_val_form['subtotal'])) { $this->subtotal = $NM_val_form['subtotal']; }
              elseif (isset($this->subtotal)) { $this->nm_limpa_alfa($this->subtotal); }
              if     (isset($NM_val_form) && isset($NM_val_form['descuento'])) { $this->descuento = $NM_val_form['descuento']; }
              elseif (isset($this->descuento)) { $this->nm_limpa_alfa($this->descuento); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva'])) { $this->iva = $NM_val_form['iva']; }
              elseif (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['factura_proveedor'])) { $this->factura_proveedor = $NM_val_form['factura_proveedor']; }
              elseif (isset($this->factura_proveedor)) { $this->nm_limpa_alfa($this->factura_proveedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['flete'])) { $this->flete = $NM_val_form['flete']; }
              elseif (isset($this->flete)) { $this->nm_limpa_alfa($this->flete); }
              if     (isset($NM_val_form) && isset($NM_val_form['seguro'])) { $this->seguro = $NM_val_form['seguro']; }
              elseif (isset($this->seguro)) { $this->nm_limpa_alfa($this->seguro); }
              if     (isset($NM_val_form) && isset($NM_val_form['reteiva'])) { $this->reteiva = $NM_val_form['reteiva']; }
              elseif (isset($this->reteiva)) { $this->nm_limpa_alfa($this->reteiva); }
              if     (isset($NM_val_form) && isset($NM_val_form['reteica'])) { $this->reteica = $NM_val_form['reteica']; }
              elseif (isset($this->reteica)) { $this->nm_limpa_alfa($this->reteica); }
              if     (isset($NM_val_form) && isset($NM_val_form['retefuente'])) { $this->retefuente = $NM_val_form['retefuente']; }
              elseif (isset($this->retefuente)) { $this->nm_limpa_alfa($this->retefuente); }
              if     (isset($NM_val_form) && isset($NM_val_form['dpp'])) { $this->dpp = $NM_val_form['dpp']; }
              elseif (isset($this->dpp)) { $this->nm_limpa_alfa($this->dpp); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_condicionado'])) { $this->dscto_condicionado = $NM_val_form['dscto_condicionado']; }
              elseif (isset($this->dscto_condicionado)) { $this->nm_limpa_alfa($this->dscto_condicionado); }
              if     (isset($NM_val_form) && isset($NM_val_form['base_sin_iva'])) { $this->base_sin_iva = $NM_val_form['base_sin_iva']; }
              elseif (isset($this->base_sin_iva)) { $this->nm_limpa_alfa($this->base_sin_iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['con_ivamas_flete'])) { $this->con_ivamas_flete = $NM_val_form['con_ivamas_flete']; }
              elseif (isset($this->con_ivamas_flete)) { $this->nm_limpa_alfa($this->con_ivamas_flete); }
              if     (isset($NM_val_form) && isset($NM_val_form['valorbruto'])) { $this->valorbruto = $NM_val_form['valorbruto']; }
              elseif (isset($this->valorbruto)) { $this->nm_limpa_alfa($this->valorbruto); }
              if     (isset($NM_val_form) && isset($NM_val_form['base_calculo'])) { $this->base_calculo = $NM_val_form['base_calculo']; }
              elseif (isset($this->base_calculo)) { $this->nm_limpa_alfa($this->base_calculo); }
              if     (isset($NM_val_form) && isset($NM_val_form['acarreos'])) { $this->acarreos = $NM_val_form['acarreos']; }
              elseif (isset($this->acarreos)) { $this->nm_limpa_alfa($this->acarreos); }
              if     (isset($NM_val_form) && isset($NM_val_form['anticipo'])) { $this->anticipo = $NM_val_form['anticipo']; }
              elseif (isset($this->anticipo)) { $this->nm_limpa_alfa($this->anticipo); }
              if     (isset($NM_val_form) && isset($NM_val_form['excento_masflete'])) { $this->excento_masflete = $NM_val_form['excento_masflete']; }
              elseif (isset($this->excento_masflete)) { $this->nm_limpa_alfa($this->excento_masflete); }
              if     (isset($NM_val_form) && isset($NM_val_form['base_con_iva'])) { $this->base_con_iva = $NM_val_form['base_con_iva']; }
              elseif (isset($this->base_con_iva)) { $this->nm_limpa_alfa($this->base_con_iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['bruto_sin_iva'])) { $this->bruto_sin_iva = $NM_val_form['bruto_sin_iva']; }
              elseif (isset($this->bruto_sin_iva)) { $this->nm_limpa_alfa($this->bruto_sin_iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['otros_dscto_excento'])) { $this->otros_dscto_excento = $NM_val_form['otros_dscto_excento']; }
              elseif (isset($this->otros_dscto_excento)) { $this->nm_limpa_alfa($this->otros_dscto_excento); }
              if     (isset($NM_val_form) && isset($NM_val_form['otros_dscto_gravado'])) { $this->otros_dscto_gravado = $NM_val_form['otros_dscto_gravado']; }
              elseif (isset($this->otros_dscto_gravado)) { $this->nm_limpa_alfa($this->otros_dscto_gravado); }
              if     (isset($NM_val_form) && isset($NM_val_form['saldo_credito'])) { $this->saldo_credito = $NM_val_form['saldo_credito']; }
              elseif (isset($this->saldo_credito)) { $this->nm_limpa_alfa($this->saldo_credito); }
              if     (isset($NM_val_form) && isset($NM_val_form['cant_items'])) { $this->cant_items = $NM_val_form['cant_items']; }
              elseif (isset($this->cant_items)) { $this->nm_limpa_alfa($this->cant_items); }
              if     (isset($NM_val_form) && isset($NM_val_form['flete_contra'])) { $this->flete_contra = $NM_val_form['flete_contra']; }
              elseif (isset($this->flete_contra)) { $this->nm_limpa_alfa($this->flete_contra); }
              if     (isset($NM_val_form) && isset($NM_val_form['dpp_porcentaje'])) { $this->dpp_porcentaje = $NM_val_form['dpp_porcentaje']; }
              elseif (isset($this->dpp_porcentaje)) { $this->nm_limpa_alfa($this->dpp_porcentaje); }
              if     (isset($NM_val_form) && isset($NM_val_form['serial'])) { $this->serial = $NM_val_form['serial']; }
              elseif (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
              if     (isset($NM_val_form) && isset($NM_val_form['anticipos_pendientes'])) { $this->anticipos_pendientes = $NM_val_form['anticipos_pendientes']; }
              elseif (isset($this->anticipos_pendientes)) { $this->nm_limpa_alfa($this->anticipos_pendientes); }
              if     (isset($NM_val_form) && isset($NM_val_form['total_debito'])) { $this->total_debito = $NM_val_form['total_debito']; }
              elseif (isset($this->total_debito)) { $this->nm_limpa_alfa($this->total_debito); }
              if     (isset($NM_val_form) && isset($NM_val_form['total_credito'])) { $this->total_credito = $NM_val_form['total_credito']; }
              elseif (isset($this->total_credito)) { $this->nm_limpa_alfa($this->total_credito); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id', 'serial', 'factura_proveedor', 'base', 'subtotal', 'valorbruto', 'base_calculo', 'con_ivamas_flete', 'cant_items', 'saldo_credito', 'base_con_iva', 'descuento', 'iva', 'retefuente', 'reteiva', 'reteica', 'total_debito', 'total_credito', 'flete', 'seguro', 'flete_contra', 'acarreos', 'total', 'base_sin_iva', 'bruto_sin_iva', 'excento_masflete', 'dpp', 'anticipo', 'otros_dscto_gravado', 'anticipos_pendientes', 'otros_dscto_excento', 'dscto_condicionado', 'dpp_porcentaje', 'doc'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['decimal_db'] == ",") 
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
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form__tmp_causa_doc_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->doc_scfile_name, $dir_file, "doc");
              if (trim($this->doc_scfile_name) != $_test_file)
              {
                  $this->doc_scfile_name = $_test_file;
                  $this->doc = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES ($this->ccostos, $this->pedido, #$this->fecha#, #$this->fecha_limite#, $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, #$this->fechacausacion#, '$this->usuariocausacion', $this->ofsolicita, #$this->fecha_facturap#, $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ", '$this->usuariocausacion', $this->ofsolicita, " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ", $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ", '$this->usuariocausacion', $this->ofsolicita, " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ", $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ", '$this->usuariocausacion', $this->ofsolicita, " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ", $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, EXTEND('$this->fecha', YEAR TO DAY), EXTEND('$this->fecha_limite', YEAR TO DAY), $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, EXTEND('$this->fechacausacion', YEAR TO FRACTION), '$this->usuariocausacion', $this->ofsolicita, EXTEND('$this->fecha_facturap', YEAR TO DAY), $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ", '$this->usuariocausacion', $this->ofsolicita, " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ", $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro) VALUES (" . $NM_seq_auto . "$this->ccostos, $this->pedido, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->proveedorid, '$this->usuario', $this->total, '$this->letras', $this->estado, $this->dinero, $this->trm, $this->destino, $this->base, $this->subtotal, $this->descuento, $this->iva, '$this->factura_proveedor', $this->flete, $this->ivaflete, $this->seguro, $this->ivaseguro, $this->reteiva, $this->reteica, $this->retefuente, $this->identificaoc, " . $this->Ini->date_delim . $this->fechacausacion . $this->Ini->date_delim1 . ", '$this->usuariocausacion', $this->ofsolicita, " . $this->Ini->date_delim . $this->fecha_facturap . $this->Ini->date_delim1 . ", $this->cuenta, '$this->inconsistencia', $this->state, $this->numinconsistencia, $this->numtraslados, $this->dpp, $this->tipo_pronto_pago, $this->dscto_condicionado, $this->cond_pago, $this->base_sin_iva, $this->con_ivamas_flete, $this->valorbruto, $this->base_calculo, $this->acarreos, $this->iva_acarreo, $this->anticipo, $this->excento_masflete, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->saldo_credito, '$this->prefijo', $this->cant_items, $this->flete_contra, $this->dpp_porcentaje, $this->idtrecepcion, '$this->serial', $this->subcentro, '$this->mov_dinamico', $this->anticipos_pendientes, $this->total_debito, $this->total_credito, $this->tipo_causacion, $this->flete_en_costo, '$this->descripcion_mov', $this->comparado_maestro)"; 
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
                              form__tmp_causa_doc_mob_pack_ajax_response();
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
                          form__tmp_causa_doc_mob_pack_ajax_response();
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
              $aEraseFiles = array();

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "id";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form__tmp_causa_doc_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_doc));
                  foreach ($aUlInfo as $sUlInfo)
                  {
                      $aMUDelKey   = array();
                      $aUlFileData = explode('@sci@', $sUlInfo);
                      if ('del' == $aUlFileData[0])
                      {
                          $aMUDelKey[] = $aUlFileData[1];
                      }
                      if (!empty($aMUDelKey))
                      {
                          $sMUDelete = "SELECT nombre_archivo FROM fotos_causacion WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotos_causacion WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $rs_mu->Close();
                      }
                  }
                  foreach ($aUlInfo as $sUlInfo)
                  {
                      $aUlFileData = explode('@sci@', $sUlInfo);
                      if ('add' == $aUlFileData[0])
                      {
                          $aUlFileData[1] = sc_filename_unprotect_chars($aUlFileData[1]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "doc");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotos_causacion (" . $NM_cmp_auto . ", nombre_archivo, id_causacion) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotos_causacion (nombre_archivo, id_causacion) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id . ")"; 
                          }
                          $comando = str_replace('__!SC_REMOVE!__,', '', $comando);
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando;
                          $rs_mu = $this->Db->Execute($comando);
                          if ($rs_mu === false && !$rs_mu->EOF)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form__tmp_causa_doc_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
                  }
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['decimal_db'] == ",") 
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
              $sMUDelete = "SELECT nombre_archivo FROM fotos_causacion WHERE id_causacion = " . $this->id . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form__tmp_causa_doc_mob_pack_ajax_response();
                  }
                   exit;
              }
              $sMUSubDir = "" . $_SESSION['nit_emp'] . "/compras";
              $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
              while (!$rs_mu->EOF)
              {
                  $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                  $rs_mu->MoveNext();
              }
              $rs_mu->Close();
              $sMUDelete = "DELETE FROM fotos_causacion WHERE id_causacion = " . $this->id . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form__tmp_causa_doc_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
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
                          form__tmp_causa_doc_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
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
              $this->sc_evento = "delete"; 
              if (empty($this->sc_erro_delete)) {
                  $this->record_delete_ok = true;
              }
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['parms'] = "id?#?$this->id?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id = substr($this->Db->qstr($this->id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'] . ")";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id, ccostos, pedido, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20), proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, str_replace (convert(char(10),fechacausacion,102), '.', '-') + ' ' + convert(char(8),fechacausacion,20), usuariocausacion, ofsolicita, str_replace (convert(char(10),fecha_facturap,102), '.', '-') + ' ' + convert(char(8),fecha_facturap,20), cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id, ccostos, pedido, convert(char(23),fecha,121), convert(char(23),fecha_limite,121), proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, convert(char(23),fechacausacion,121), usuariocausacion, ofsolicita, convert(char(23),fecha_facturap,121), cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id, ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id, ccostos, pedido, EXTEND(fecha, YEAR TO DAY), EXTEND(fecha_limite, YEAR TO DAY), proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, EXTEND(fechacausacion, YEAR TO FRACTION), usuariocausacion, ofsolicita, EXTEND(fecha_facturap, YEAR TO DAY), cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id, ccostos, pedido, fecha, fecha_limite, proveedorid, usuario, total, letras, estado, dinero, trm, destino, base, subtotal, descuento, iva, factura_proveedor, flete, ivaflete, seguro, ivaseguro, reteiva, reteica, retefuente, identificaoc, fechacausacion, usuariocausacion, ofsolicita, fecha_facturap, cuenta, inconsistencia, state, numinconsistencia, numtraslados, dpp, tipo_pronto_pago, dscto_condicionado, cond_pago, base_sin_iva, con_ivamas_flete, valorbruto, base_calculo, acarreos, iva_acarreo, anticipo, excento_masflete, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, saldo_credito, prefijo, cant_items, flete_contra, dpp_porcentaje, idtrecepcion, serial, subcentro, mov_dinamico, anticipos_pendientes, total_debito, total_credito, tipo_causacion, flete_en_costo, descripcion_mov, comparado_maestro from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id=" . $_SESSION['fotocausa'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes['update'] = "off";
              $this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes['delete'] = "off";
              return; 
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_nfnd_extr'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->id = $rs->fields[0] ; 
              $this->nmgp_dados_select['id'] = $this->id;
              $this->ccostos = $rs->fields[1] ; 
              $this->nmgp_dados_select['ccostos'] = $this->ccostos;
              $this->pedido = $rs->fields[2] ; 
              $this->nmgp_dados_select['pedido'] = $this->pedido;
              $this->fecha = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha'] = $this->fecha;
              $this->fecha_limite = $rs->fields[4] ; 
              $this->nmgp_dados_select['fecha_limite'] = $this->fecha_limite;
              $this->proveedorid = $rs->fields[5] ; 
              $this->nmgp_dados_select['proveedorid'] = $this->proveedorid;
              $this->usuario = $rs->fields[6] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->total = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['total'] = $this->total;
              $this->letras = $rs->fields[8] ; 
              $this->nmgp_dados_select['letras'] = $this->letras;
              $this->estado = $rs->fields[9] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->dinero = $rs->fields[10] ; 
              $this->nmgp_dados_select['dinero'] = $this->dinero;
              $this->trm = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['trm'] = $this->trm;
              $this->destino = $rs->fields[12] ; 
              $this->nmgp_dados_select['destino'] = $this->destino;
              $this->base = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['base'] = $this->base;
              $this->subtotal = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['subtotal'] = $this->subtotal;
              $this->descuento = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['descuento'] = $this->descuento;
              $this->iva = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['iva'] = $this->iva;
              $this->factura_proveedor = $rs->fields[17] ; 
              $this->nmgp_dados_select['factura_proveedor'] = $this->factura_proveedor;
              $this->flete = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['flete'] = $this->flete;
              $this->ivaflete = $rs->fields[19] ; 
              $this->nmgp_dados_select['ivaflete'] = $this->ivaflete;
              $this->seguro = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['seguro'] = $this->seguro;
              $this->ivaseguro = $rs->fields[21] ; 
              $this->nmgp_dados_select['ivaseguro'] = $this->ivaseguro;
              $this->reteiva = trim($rs->fields[22]) ; 
              $this->nmgp_dados_select['reteiva'] = $this->reteiva;
              $this->reteica = trim($rs->fields[23]) ; 
              $this->nmgp_dados_select['reteica'] = $this->reteica;
              $this->retefuente = trim($rs->fields[24]) ; 
              $this->nmgp_dados_select['retefuente'] = $this->retefuente;
              $this->identificaoc = $rs->fields[25] ; 
              $this->nmgp_dados_select['identificaoc'] = $this->identificaoc;
              $this->fechacausacion = $rs->fields[26] ; 
              if (substr($this->fechacausacion, 10, 1) == "-") 
              { 
                 $this->fechacausacion = substr($this->fechacausacion, 0, 10) . " " . substr($this->fechacausacion, 11);
              } 
              if (substr($this->fechacausacion, 13, 1) == ".") 
              { 
                 $this->fechacausacion = substr($this->fechacausacion, 0, 13) . ":" . substr($this->fechacausacion, 14, 2) . ":" . substr($this->fechacausacion, 17);
              } 
              $this->nmgp_dados_select['fechacausacion'] = $this->fechacausacion;
              $this->usuariocausacion = $rs->fields[27] ; 
              $this->nmgp_dados_select['usuariocausacion'] = $this->usuariocausacion;
              $this->ofsolicita = $rs->fields[28] ; 
              $this->nmgp_dados_select['ofsolicita'] = $this->ofsolicita;
              $this->fecha_facturap = $rs->fields[29] ; 
              $this->nmgp_dados_select['fecha_facturap'] = $this->fecha_facturap;
              $this->cuenta = $rs->fields[30] ; 
              $this->nmgp_dados_select['cuenta'] = $this->cuenta;
              $this->inconsistencia = $rs->fields[31] ; 
              $this->nmgp_dados_select['inconsistencia'] = $this->inconsistencia;
              $this->state = $rs->fields[32] ; 
              $this->nmgp_dados_select['state'] = $this->state;
              $this->numinconsistencia = $rs->fields[33] ; 
              $this->nmgp_dados_select['numinconsistencia'] = $this->numinconsistencia;
              $this->numtraslados = $rs->fields[34] ; 
              $this->nmgp_dados_select['numtraslados'] = $this->numtraslados;
              $this->dpp = trim($rs->fields[35]) ; 
              $this->nmgp_dados_select['dpp'] = $this->dpp;
              $this->tipo_pronto_pago = $rs->fields[36] ; 
              $this->nmgp_dados_select['tipo_pronto_pago'] = $this->tipo_pronto_pago;
              $this->dscto_condicionado = trim($rs->fields[37]) ; 
              $this->nmgp_dados_select['dscto_condicionado'] = $this->dscto_condicionado;
              $this->cond_pago = $rs->fields[38] ; 
              $this->nmgp_dados_select['cond_pago'] = $this->cond_pago;
              $this->base_sin_iva = trim($rs->fields[39]) ; 
              $this->nmgp_dados_select['base_sin_iva'] = $this->base_sin_iva;
              $this->con_ivamas_flete = trim($rs->fields[40]) ; 
              $this->nmgp_dados_select['con_ivamas_flete'] = $this->con_ivamas_flete;
              $this->valorbruto = trim($rs->fields[41]) ; 
              $this->nmgp_dados_select['valorbruto'] = $this->valorbruto;
              $this->base_calculo = trim($rs->fields[42]) ; 
              $this->nmgp_dados_select['base_calculo'] = $this->base_calculo;
              $this->acarreos = trim($rs->fields[43]) ; 
              $this->nmgp_dados_select['acarreos'] = $this->acarreos;
              $this->iva_acarreo = $rs->fields[44] ; 
              $this->nmgp_dados_select['iva_acarreo'] = $this->iva_acarreo;
              $this->anticipo = trim($rs->fields[45]) ; 
              $this->nmgp_dados_select['anticipo'] = $this->anticipo;
              $this->excento_masflete = trim($rs->fields[46]) ; 
              $this->nmgp_dados_select['excento_masflete'] = $this->excento_masflete;
              $this->base_con_iva = trim($rs->fields[47]) ; 
              $this->nmgp_dados_select['base_con_iva'] = $this->base_con_iva;
              $this->bruto_sin_iva = trim($rs->fields[48]) ; 
              $this->nmgp_dados_select['bruto_sin_iva'] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = trim($rs->fields[49]) ; 
              $this->nmgp_dados_select['otros_dscto_excento'] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = trim($rs->fields[50]) ; 
              $this->nmgp_dados_select['otros_dscto_gravado'] = $this->otros_dscto_gravado;
              $this->saldo_credito = trim($rs->fields[51]) ; 
              $this->nmgp_dados_select['saldo_credito'] = $this->saldo_credito;
              $this->prefijo = $rs->fields[52] ; 
              $this->nmgp_dados_select['prefijo'] = $this->prefijo;
              $this->cant_items = trim($rs->fields[53]) ; 
              $this->nmgp_dados_select['cant_items'] = $this->cant_items;
              $this->flete_contra = trim($rs->fields[54]) ; 
              $this->nmgp_dados_select['flete_contra'] = $this->flete_contra;
              $this->dpp_porcentaje = trim($rs->fields[55]) ; 
              $this->nmgp_dados_select['dpp_porcentaje'] = $this->dpp_porcentaje;
              $this->idtrecepcion = $rs->fields[56] ; 
              $this->nmgp_dados_select['idtrecepcion'] = $this->idtrecepcion;
              $this->serial = $rs->fields[57] ; 
              $this->nmgp_dados_select['serial'] = $this->serial;
              $this->subcentro = $rs->fields[58] ; 
              $this->nmgp_dados_select['subcentro'] = $this->subcentro;
              $this->mov_dinamico = $rs->fields[59] ; 
              $this->nmgp_dados_select['mov_dinamico'] = $this->mov_dinamico;
              $this->anticipos_pendientes = trim($rs->fields[60]) ; 
              $this->nmgp_dados_select['anticipos_pendientes'] = $this->anticipos_pendientes;
              $this->total_debito = trim($rs->fields[61]) ; 
              $this->nmgp_dados_select['total_debito'] = $this->total_debito;
              $this->total_credito = trim($rs->fields[62]) ; 
              $this->nmgp_dados_select['total_credito'] = $this->total_credito;
              $this->tipo_causacion = $rs->fields[63] ; 
              $this->nmgp_dados_select['tipo_causacion'] = $this->tipo_causacion;
              $this->flete_en_costo = $rs->fields[64] ; 
              $this->nmgp_dados_select['flete_en_costo'] = $this->flete_en_costo;
              $this->descripcion_mov = $rs->fields[65] ; 
              $this->nmgp_dados_select['descripcion_mov'] = $this->descripcion_mov;
              $this->comparado_maestro = $rs->fields[66] ; 
              $this->nmgp_dados_select['comparado_maestro'] = $this->comparado_maestro;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id = (string)$this->id; 
              $this->ccostos = (string)$this->ccostos; 
              $this->pedido = (string)$this->pedido; 
              $this->proveedorid = (string)$this->proveedorid; 
              $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
              $this->total = (string)$this->total; 
              $this->estado = (string)$this->estado; 
              $this->dinero = (string)$this->dinero; 
              $this->trm = (strpos(strtolower($this->trm), "e")) ? (float)$this->trm : $this->trm; 
              $this->trm = (string)$this->trm; 
              $this->destino = (string)$this->destino; 
              $this->base = (strpos(strtolower($this->base), "e")) ? (float)$this->base : $this->base; 
              $this->base = (string)$this->base; 
              $this->subtotal = (strpos(strtolower($this->subtotal), "e")) ? (float)$this->subtotal : $this->subtotal; 
              $this->subtotal = (string)$this->subtotal; 
              $this->descuento = (strpos(strtolower($this->descuento), "e")) ? (float)$this->descuento : $this->descuento; 
              $this->descuento = (string)$this->descuento; 
              $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
              $this->iva = (string)$this->iva; 
              $this->flete = (strpos(strtolower($this->flete), "e")) ? (float)$this->flete : $this->flete; 
              $this->flete = (string)$this->flete; 
              $this->ivaflete = (string)$this->ivaflete; 
              $this->seguro = (strpos(strtolower($this->seguro), "e")) ? (float)$this->seguro : $this->seguro; 
              $this->seguro = (string)$this->seguro; 
              $this->ivaseguro = (string)$this->ivaseguro; 
              $this->reteiva = (strpos(strtolower($this->reteiva), "e")) ? (float)$this->reteiva : $this->reteiva; 
              $this->reteiva = (string)$this->reteiva; 
              $this->reteica = (strpos(strtolower($this->reteica), "e")) ? (float)$this->reteica : $this->reteica; 
              $this->reteica = (string)$this->reteica; 
              $this->retefuente = (strpos(strtolower($this->retefuente), "e")) ? (float)$this->retefuente : $this->retefuente; 
              $this->retefuente = (string)$this->retefuente; 
              $this->identificaoc = (string)$this->identificaoc; 
              $this->ofsolicita = (string)$this->ofsolicita; 
              $this->cuenta = (string)$this->cuenta; 
              $this->state = (string)$this->state; 
              $this->numinconsistencia = (string)$this->numinconsistencia; 
              $this->numtraslados = (string)$this->numtraslados; 
              $this->dpp = (strpos(strtolower($this->dpp), "e")) ? (float)$this->dpp : $this->dpp; 
              $this->dpp = (string)$this->dpp; 
              $this->tipo_pronto_pago = (string)$this->tipo_pronto_pago; 
              $this->dscto_condicionado = (strpos(strtolower($this->dscto_condicionado), "e")) ? (float)$this->dscto_condicionado : $this->dscto_condicionado; 
              $this->dscto_condicionado = (string)$this->dscto_condicionado; 
              $this->cond_pago = (string)$this->cond_pago; 
              $this->base_sin_iva = (strpos(strtolower($this->base_sin_iva), "e")) ? (float)$this->base_sin_iva : $this->base_sin_iva; 
              $this->base_sin_iva = (string)$this->base_sin_iva; 
              $this->con_ivamas_flete = (strpos(strtolower($this->con_ivamas_flete), "e")) ? (float)$this->con_ivamas_flete : $this->con_ivamas_flete; 
              $this->con_ivamas_flete = (string)$this->con_ivamas_flete; 
              $this->valorbruto = (strpos(strtolower($this->valorbruto), "e")) ? (float)$this->valorbruto : $this->valorbruto; 
              $this->valorbruto = (string)$this->valorbruto; 
              $this->base_calculo = (strpos(strtolower($this->base_calculo), "e")) ? (float)$this->base_calculo : $this->base_calculo; 
              $this->base_calculo = (string)$this->base_calculo; 
              $this->acarreos = (strpos(strtolower($this->acarreos), "e")) ? (float)$this->acarreos : $this->acarreos; 
              $this->acarreos = (string)$this->acarreos; 
              $this->iva_acarreo = (string)$this->iva_acarreo; 
              $this->anticipo = (strpos(strtolower($this->anticipo), "e")) ? (float)$this->anticipo : $this->anticipo; 
              $this->anticipo = (string)$this->anticipo; 
              $this->excento_masflete = (strpos(strtolower($this->excento_masflete), "e")) ? (float)$this->excento_masflete : $this->excento_masflete; 
              $this->excento_masflete = (string)$this->excento_masflete; 
              $this->base_con_iva = (strpos(strtolower($this->base_con_iva), "e")) ? (float)$this->base_con_iva : $this->base_con_iva; 
              $this->base_con_iva = (string)$this->base_con_iva; 
              $this->bruto_sin_iva = (strpos(strtolower($this->bruto_sin_iva), "e")) ? (float)$this->bruto_sin_iva : $this->bruto_sin_iva; 
              $this->bruto_sin_iva = (string)$this->bruto_sin_iva; 
              $this->otros_dscto_excento = (strpos(strtolower($this->otros_dscto_excento), "e")) ? (float)$this->otros_dscto_excento : $this->otros_dscto_excento; 
              $this->otros_dscto_excento = (string)$this->otros_dscto_excento; 
              $this->otros_dscto_gravado = (strpos(strtolower($this->otros_dscto_gravado), "e")) ? (float)$this->otros_dscto_gravado : $this->otros_dscto_gravado; 
              $this->otros_dscto_gravado = (string)$this->otros_dscto_gravado; 
              $this->saldo_credito = (strpos(strtolower($this->saldo_credito), "e")) ? (float)$this->saldo_credito : $this->saldo_credito; 
              $this->saldo_credito = (string)$this->saldo_credito; 
              $this->cant_items = (strpos(strtolower($this->cant_items), "e")) ? (float)$this->cant_items : $this->cant_items; 
              $this->cant_items = (string)$this->cant_items; 
              $this->flete_contra = (strpos(strtolower($this->flete_contra), "e")) ? (float)$this->flete_contra : $this->flete_contra; 
              $this->flete_contra = (string)$this->flete_contra; 
              $this->dpp_porcentaje = (strpos(strtolower($this->dpp_porcentaje), "e")) ? (float)$this->dpp_porcentaje : $this->dpp_porcentaje; 
              $this->dpp_porcentaje = (string)$this->dpp_porcentaje; 
              $this->idtrecepcion = (string)$this->idtrecepcion; 
              $this->subcentro = (string)$this->subcentro; 
              $this->anticipos_pendientes = (strpos(strtolower($this->anticipos_pendientes), "e")) ? (float)$this->anticipos_pendientes : $this->anticipos_pendientes; 
              $this->anticipos_pendientes = (string)$this->anticipos_pendientes; 
              $this->total_debito = (strpos(strtolower($this->total_debito), "e")) ? (float)$this->total_debito : $this->total_debito; 
              $this->total_debito = (string)$this->total_debito; 
              $this->total_credito = (strpos(strtolower($this->total_credito), "e")) ? (float)$this->total_credito : $this->total_credito; 
              $this->total_credito = (string)$this->total_credito; 
              $this->tipo_causacion = (string)$this->tipo_causacion; 
              $this->flete_en_costo = (string)$this->flete_en_costo; 
              $this->comparado_maestro = (string)$this->comparado_maestro; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['parms'] = "id?#?$this->id?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'] . "/compras";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] < $qt_geral_reg_form__tmp_causa_doc_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opcao']   = '';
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
              $this->ccostos = "";  
              $this->nmgp_dados_form["ccostos"] = $this->ccostos;
              $this->pedido = "";  
              $this->nmgp_dados_form["pedido"] = $this->pedido;
              $this->fecha = "";  
              $this->fecha_hora = "" ;  
              $this->nmgp_dados_form["fecha"] = $this->fecha;
              $this->fecha_limite = "";  
              $this->fecha_limite_hora = "" ;  
              $this->nmgp_dados_form["fecha_limite"] = $this->fecha_limite;
              $this->proveedorid = "";  
              $this->nmgp_dados_form["proveedorid"] = $this->proveedorid;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->total = "";  
              $this->nmgp_dados_form["total"] = $this->total;
              $this->letras = "";  
              $this->nmgp_dados_form["letras"] = $this->letras;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->dinero = "";  
              $this->nmgp_dados_form["dinero"] = $this->dinero;
              $this->trm = "";  
              $this->nmgp_dados_form["trm"] = $this->trm;
              $this->destino = "";  
              $this->nmgp_dados_form["destino"] = $this->destino;
              $this->base = "";  
              $this->nmgp_dados_form["base"] = $this->base;
              $this->subtotal = "";  
              $this->nmgp_dados_form["subtotal"] = $this->subtotal;
              $this->descuento = "";  
              $this->nmgp_dados_form["descuento"] = $this->descuento;
              $this->iva = "";  
              $this->nmgp_dados_form["iva"] = $this->iva;
              $this->factura_proveedor = "";  
              $this->nmgp_dados_form["factura_proveedor"] = $this->factura_proveedor;
              $this->flete = "";  
              $this->nmgp_dados_form["flete"] = $this->flete;
              $this->ivaflete = "";  
              $this->nmgp_dados_form["ivaflete"] = $this->ivaflete;
              $this->seguro = "";  
              $this->nmgp_dados_form["seguro"] = $this->seguro;
              $this->ivaseguro = "";  
              $this->nmgp_dados_form["ivaseguro"] = $this->ivaseguro;
              $this->reteiva = "";  
              $this->nmgp_dados_form["reteiva"] = $this->reteiva;
              $this->reteica = "";  
              $this->nmgp_dados_form["reteica"] = $this->reteica;
              $this->retefuente = "";  
              $this->nmgp_dados_form["retefuente"] = $this->retefuente;
              $this->identificaoc = "";  
              $this->nmgp_dados_form["identificaoc"] = $this->identificaoc;
              $this->fechacausacion = "";  
              $this->fechacausacion_hora = "" ;  
              $this->nmgp_dados_form["fechacausacion"] = $this->fechacausacion;
              $this->usuariocausacion = "";  
              $this->nmgp_dados_form["usuariocausacion"] = $this->usuariocausacion;
              $this->ofsolicita = "";  
              $this->nmgp_dados_form["ofsolicita"] = $this->ofsolicita;
              $this->fecha_facturap = "";  
              $this->fecha_facturap_hora = "" ;  
              $this->nmgp_dados_form["fecha_facturap"] = $this->fecha_facturap;
              $this->cuenta = "";  
              $this->nmgp_dados_form["cuenta"] = $this->cuenta;
              $this->inconsistencia = "";  
              $this->nmgp_dados_form["inconsistencia"] = $this->inconsistencia;
              $this->state = "";  
              $this->nmgp_dados_form["state"] = $this->state;
              $this->numinconsistencia = "";  
              $this->nmgp_dados_form["numinconsistencia"] = $this->numinconsistencia;
              $this->numtraslados = "";  
              $this->nmgp_dados_form["numtraslados"] = $this->numtraslados;
              $this->dpp = "";  
              $this->nmgp_dados_form["dpp"] = $this->dpp;
              $this->tipo_pronto_pago = "";  
              $this->nmgp_dados_form["tipo_pronto_pago"] = $this->tipo_pronto_pago;
              $this->dscto_condicionado = "";  
              $this->nmgp_dados_form["dscto_condicionado"] = $this->dscto_condicionado;
              $this->cond_pago = "";  
              $this->nmgp_dados_form["cond_pago"] = $this->cond_pago;
              $this->base_sin_iva = "";  
              $this->nmgp_dados_form["base_sin_iva"] = $this->base_sin_iva;
              $this->con_ivamas_flete = "";  
              $this->nmgp_dados_form["con_ivamas_flete"] = $this->con_ivamas_flete;
              $this->valorbruto = "";  
              $this->nmgp_dados_form["valorbruto"] = $this->valorbruto;
              $this->base_calculo = "";  
              $this->nmgp_dados_form["base_calculo"] = $this->base_calculo;
              $this->acarreos = "";  
              $this->nmgp_dados_form["acarreos"] = $this->acarreos;
              $this->iva_acarreo = "";  
              $this->nmgp_dados_form["iva_acarreo"] = $this->iva_acarreo;
              $this->anticipo = "";  
              $this->nmgp_dados_form["anticipo"] = $this->anticipo;
              $this->excento_masflete = "";  
              $this->nmgp_dados_form["excento_masflete"] = $this->excento_masflete;
              $this->base_con_iva = "";  
              $this->nmgp_dados_form["base_con_iva"] = $this->base_con_iva;
              $this->bruto_sin_iva = "";  
              $this->nmgp_dados_form["bruto_sin_iva"] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = "";  
              $this->nmgp_dados_form["otros_dscto_excento"] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = "";  
              $this->nmgp_dados_form["otros_dscto_gravado"] = $this->otros_dscto_gravado;
              $this->saldo_credito = "";  
              $this->nmgp_dados_form["saldo_credito"] = $this->saldo_credito;
              $this->prefijo = "";  
              $this->nmgp_dados_form["prefijo"] = $this->prefijo;
              $this->cant_items = "";  
              $this->nmgp_dados_form["cant_items"] = $this->cant_items;
              $this->flete_contra = "";  
              $this->nmgp_dados_form["flete_contra"] = $this->flete_contra;
              $this->dpp_porcentaje = "";  
              $this->nmgp_dados_form["dpp_porcentaje"] = $this->dpp_porcentaje;
              $this->idtrecepcion = "";  
              $this->nmgp_dados_form["idtrecepcion"] = $this->idtrecepcion;
              $this->serial = "";  
              $this->nmgp_dados_form["serial"] = $this->serial;
              $this->subcentro = "";  
              $this->nmgp_dados_form["subcentro"] = $this->subcentro;
              $this->mov_dinamico = "";  
              $this->nmgp_dados_form["mov_dinamico"] = $this->mov_dinamico;
              $this->anticipos_pendientes = "";  
              $this->nmgp_dados_form["anticipos_pendientes"] = $this->anticipos_pendientes;
              $this->total_debito = "";  
              $this->nmgp_dados_form["total_debito"] = $this->total_debito;
              $this->total_credito = "";  
              $this->nmgp_dados_form["total_credito"] = $this->total_credito;
              $this->tipo_causacion = "";  
              $this->nmgp_dados_form["tipo_causacion"] = $this->tipo_causacion;
              $this->flete_en_costo = "";  
              $this->nmgp_dados_form["flete_en_costo"] = $this->flete_en_costo;
              $this->descripcion_mov = "";  
              $this->nmgp_dados_form["descripcion_mov"] = $this->descripcion_mov;
              $this->comparado_maestro = "";  
              $this->nmgp_dados_form["comparado_maestro"] = $this->comparado_maestro;
              $this->doc = "";  
              $this->nmgp_dados_form["doc"] = $this->doc;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['foreign_key'] as $sFKName => $sFKValue)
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
       $this->SC_log_arr['keys']['id'] =  $this->id;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dados_select'];
           $this->SC_log_arr['fields']['ccostos']['0'] =  $nmgp_dados_select['ccostos'];
           $this->SC_log_arr['fields']['pedido']['0'] =  $nmgp_dados_select['pedido'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha'];
           $this->SC_log_arr['fields']['fecha_limite']['0'] =  $nmgp_dados_select['fecha_limite'];
           $this->SC_log_arr['fields']['proveedorid']['0'] =  $nmgp_dados_select['proveedorid'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['total']['0'] =  $nmgp_dados_select['total'];
           $this->SC_log_arr['fields']['letras']['0'] =  $nmgp_dados_select['letras'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['dinero']['0'] =  $nmgp_dados_select['dinero'];
           $this->SC_log_arr['fields']['trm']['0'] =  $nmgp_dados_select['trm'];
           $this->SC_log_arr['fields']['destino']['0'] =  $nmgp_dados_select['destino'];
           $this->SC_log_arr['fields']['base']['0'] =  $nmgp_dados_select['base'];
           $this->SC_log_arr['fields']['subtotal']['0'] =  $nmgp_dados_select['subtotal'];
           $this->SC_log_arr['fields']['descuento']['0'] =  $nmgp_dados_select['descuento'];
           $this->SC_log_arr['fields']['iva']['0'] =  $nmgp_dados_select['iva'];
           $this->SC_log_arr['fields']['factura_proveedor']['0'] =  $nmgp_dados_select['factura_proveedor'];
           $this->SC_log_arr['fields']['flete']['0'] =  $nmgp_dados_select['flete'];
           $this->SC_log_arr['fields']['ivaflete']['0'] =  $nmgp_dados_select['ivaflete'];
           $this->SC_log_arr['fields']['seguro']['0'] =  $nmgp_dados_select['seguro'];
           $this->SC_log_arr['fields']['ivaseguro']['0'] =  $nmgp_dados_select['ivaseguro'];
           $this->SC_log_arr['fields']['reteiva']['0'] =  $nmgp_dados_select['reteiva'];
           $this->SC_log_arr['fields']['reteica']['0'] =  $nmgp_dados_select['reteica'];
           $this->SC_log_arr['fields']['retefuente']['0'] =  $nmgp_dados_select['retefuente'];
           $this->SC_log_arr['fields']['identificaoc']['0'] =  $nmgp_dados_select['identificaoc'];
           $this->SC_log_arr['fields']['fechacausacion']['0'] =  $nmgp_dados_select['fechacausacion'];
           $this->SC_log_arr['fields']['usuariocausacion']['0'] =  $nmgp_dados_select['usuariocausacion'];
           $this->SC_log_arr['fields']['ofsolicita']['0'] =  $nmgp_dados_select['ofsolicita'];
           $this->SC_log_arr['fields']['fecha_facturap']['0'] =  $nmgp_dados_select['fecha_facturap'];
           $this->SC_log_arr['fields']['cuenta']['0'] =  $nmgp_dados_select['cuenta'];
           $this->SC_log_arr['fields']['inconsistencia']['0'] =  $nmgp_dados_select['inconsistencia'];
           $this->SC_log_arr['fields']['state']['0'] =  $nmgp_dados_select['state'];
           $this->SC_log_arr['fields']['numinconsistencia']['0'] =  $nmgp_dados_select['numinconsistencia'];
           $this->SC_log_arr['fields']['numtraslados']['0'] =  $nmgp_dados_select['numtraslados'];
           $this->SC_log_arr['fields']['dpp']['0'] =  $nmgp_dados_select['dpp'];
           $this->SC_log_arr['fields']['tipo_pronto_pago']['0'] =  $nmgp_dados_select['tipo_pronto_pago'];
           $this->SC_log_arr['fields']['dscto_condicionado']['0'] =  $nmgp_dados_select['dscto_condicionado'];
           $this->SC_log_arr['fields']['cond_pago']['0'] =  $nmgp_dados_select['cond_pago'];
           $this->SC_log_arr['fields']['base_sin_iva']['0'] =  $nmgp_dados_select['base_sin_iva'];
           $this->SC_log_arr['fields']['con_ivamas_flete']['0'] =  $nmgp_dados_select['con_ivamas_flete'];
           $this->SC_log_arr['fields']['valorbruto']['0'] =  $nmgp_dados_select['valorbruto'];
           $this->SC_log_arr['fields']['base_calculo']['0'] =  $nmgp_dados_select['base_calculo'];
           $this->SC_log_arr['fields']['acarreos']['0'] =  $nmgp_dados_select['acarreos'];
           $this->SC_log_arr['fields']['iva_acarreo']['0'] =  $nmgp_dados_select['iva_acarreo'];
           $this->SC_log_arr['fields']['anticipo']['0'] =  $nmgp_dados_select['anticipo'];
           $this->SC_log_arr['fields']['excento_masflete']['0'] =  $nmgp_dados_select['excento_masflete'];
           $this->SC_log_arr['fields']['base_con_iva']['0'] =  $nmgp_dados_select['base_con_iva'];
           $this->SC_log_arr['fields']['bruto_sin_iva']['0'] =  $nmgp_dados_select['bruto_sin_iva'];
           $this->SC_log_arr['fields']['otros_dscto_excento']['0'] =  $nmgp_dados_select['otros_dscto_excento'];
           $this->SC_log_arr['fields']['otros_dscto_gravado']['0'] =  $nmgp_dados_select['otros_dscto_gravado'];
           $this->SC_log_arr['fields']['saldo_credito']['0'] =  $nmgp_dados_select['saldo_credito'];
           $this->SC_log_arr['fields']['prefijo']['0'] =  $nmgp_dados_select['prefijo'];
           $this->SC_log_arr['fields']['cant_items']['0'] =  $nmgp_dados_select['cant_items'];
           $this->SC_log_arr['fields']['flete_contra']['0'] =  $nmgp_dados_select['flete_contra'];
           $this->SC_log_arr['fields']['dpp_porcentaje']['0'] =  $nmgp_dados_select['dpp_porcentaje'];
           $this->SC_log_arr['fields']['idtrecepcion']['0'] =  $nmgp_dados_select['idtrecepcion'];
           $this->SC_log_arr['fields']['serial']['0'] =  $nmgp_dados_select['serial'];
           $this->SC_log_arr['fields']['subcentro']['0'] =  $nmgp_dados_select['subcentro'];
           $this->SC_log_arr['fields']['mov_dinamico']['0'] =  $nmgp_dados_select['mov_dinamico'];
           $this->SC_log_arr['fields']['anticipos_pendientes']['0'] =  $nmgp_dados_select['anticipos_pendientes'];
           $this->SC_log_arr['fields']['total_debito']['0'] =  $nmgp_dados_select['total_debito'];
           $this->SC_log_arr['fields']['total_credito']['0'] =  $nmgp_dados_select['total_credito'];
           $this->SC_log_arr['fields']['tipo_causacion']['0'] =  $nmgp_dados_select['tipo_causacion'];
           $this->SC_log_arr['fields']['flete_en_costo']['0'] =  $nmgp_dados_select['flete_en_costo'];
           $this->SC_log_arr['fields']['descripcion_mov']['0'] =  $nmgp_dados_select['descripcion_mov'];
           $this->SC_log_arr['fields']['comparado_maestro']['0'] =  $nmgp_dados_select['comparado_maestro'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['ccostos']['1'] =  $this->ccostos;
       $this->SC_log_arr['fields']['pedido']['1'] =  $this->pedido;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha;
       $this->SC_log_arr['fields']['fecha_limite']['1'] =  $this->fecha_limite;
       $this->SC_log_arr['fields']['proveedorid']['1'] =  $this->proveedorid;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['total']['1'] =  $this->total;
       $this->SC_log_arr['fields']['letras']['1'] =  $this->letras;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['dinero']['1'] =  $this->dinero;
       $this->SC_log_arr['fields']['trm']['1'] =  $this->trm;
       $this->SC_log_arr['fields']['destino']['1'] =  $this->destino;
       $this->SC_log_arr['fields']['base']['1'] =  $this->base;
       $this->SC_log_arr['fields']['subtotal']['1'] =  $this->subtotal;
       $this->SC_log_arr['fields']['descuento']['1'] =  $this->descuento;
       $this->SC_log_arr['fields']['iva']['1'] =  $this->iva;
       $this->SC_log_arr['fields']['factura_proveedor']['1'] =  $this->factura_proveedor;
       $this->SC_log_arr['fields']['flete']['1'] =  $this->flete;
       $this->SC_log_arr['fields']['ivaflete']['1'] =  $this->ivaflete;
       $this->SC_log_arr['fields']['seguro']['1'] =  $this->seguro;
       $this->SC_log_arr['fields']['ivaseguro']['1'] =  $this->ivaseguro;
       $this->SC_log_arr['fields']['reteiva']['1'] =  $this->reteiva;
       $this->SC_log_arr['fields']['reteica']['1'] =  $this->reteica;
       $this->SC_log_arr['fields']['retefuente']['1'] =  $this->retefuente;
       $this->SC_log_arr['fields']['identificaoc']['1'] =  $this->identificaoc;
       $this->SC_log_arr['fields']['fechacausacion']['1'] =  $this->fechacausacion;
       $this->SC_log_arr['fields']['usuariocausacion']['1'] =  $this->usuariocausacion;
       $this->SC_log_arr['fields']['ofsolicita']['1'] =  $this->ofsolicita;
       $this->SC_log_arr['fields']['fecha_facturap']['1'] =  $this->fecha_facturap;
       $this->SC_log_arr['fields']['cuenta']['1'] =  $this->cuenta;
       $this->SC_log_arr['fields']['inconsistencia']['1'] =  $this->inconsistencia;
       $this->SC_log_arr['fields']['state']['1'] =  $this->state;
       $this->SC_log_arr['fields']['numinconsistencia']['1'] =  $this->numinconsistencia;
       $this->SC_log_arr['fields']['numtraslados']['1'] =  $this->numtraslados;
       $this->SC_log_arr['fields']['dpp']['1'] =  $this->dpp;
       $this->SC_log_arr['fields']['tipo_pronto_pago']['1'] =  $this->tipo_pronto_pago;
       $this->SC_log_arr['fields']['dscto_condicionado']['1'] =  $this->dscto_condicionado;
       $this->SC_log_arr['fields']['cond_pago']['1'] =  $this->cond_pago;
       $this->SC_log_arr['fields']['base_sin_iva']['1'] =  $this->base_sin_iva;
       $this->SC_log_arr['fields']['con_ivamas_flete']['1'] =  $this->con_ivamas_flete;
       $this->SC_log_arr['fields']['valorbruto']['1'] =  $this->valorbruto;
       $this->SC_log_arr['fields']['base_calculo']['1'] =  $this->base_calculo;
       $this->SC_log_arr['fields']['acarreos']['1'] =  $this->acarreos;
       $this->SC_log_arr['fields']['iva_acarreo']['1'] =  $this->iva_acarreo;
       $this->SC_log_arr['fields']['anticipo']['1'] =  $this->anticipo;
       $this->SC_log_arr['fields']['excento_masflete']['1'] =  $this->excento_masflete;
       $this->SC_log_arr['fields']['base_con_iva']['1'] =  $this->base_con_iva;
       $this->SC_log_arr['fields']['bruto_sin_iva']['1'] =  $this->bruto_sin_iva;
       $this->SC_log_arr['fields']['otros_dscto_excento']['1'] =  $this->otros_dscto_excento;
       $this->SC_log_arr['fields']['otros_dscto_gravado']['1'] =  $this->otros_dscto_gravado;
       $this->SC_log_arr['fields']['saldo_credito']['1'] =  $this->saldo_credito;
       $this->SC_log_arr['fields']['prefijo']['1'] =  $this->prefijo;
       $this->SC_log_arr['fields']['cant_items']['1'] =  $this->cant_items;
       $this->SC_log_arr['fields']['flete_contra']['1'] =  $this->flete_contra;
       $this->SC_log_arr['fields']['dpp_porcentaje']['1'] =  $this->dpp_porcentaje;
       $this->SC_log_arr['fields']['idtrecepcion']['1'] =  $this->idtrecepcion;
       $this->SC_log_arr['fields']['serial']['1'] =  $this->serial;
       $this->SC_log_arr['fields']['subcentro']['1'] =  $this->subcentro;
       $this->SC_log_arr['fields']['mov_dinamico']['1'] =  $this->mov_dinamico;
       $this->SC_log_arr['fields']['anticipos_pendientes']['1'] =  $this->anticipos_pendientes;
       $this->SC_log_arr['fields']['total_debito']['1'] =  $this->total_debito;
       $this->SC_log_arr['fields']['total_credito']['1'] =  $this->total_credito;
       $this->SC_log_arr['fields']['tipo_causacion']['1'] =  $this->tipo_causacion;
       $this->SC_log_arr['fields']['flete_en_costo']['1'] =  $this->flete_en_costo;
       $this->SC_log_arr['fields']['descripcion_mov']['1'] =  $this->descripcion_mov;
       $this->SC_log_arr['fields']['comparado_maestro']['1'] =  $this->comparado_maestro;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form__tmp_causa_doc_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
     if (!$this->NM_ajax_flag && 'novo' != $this->nmgp_opcao)
     {
         if ('incluir' == $this->nmgp_opc_ant && 'nada' == $this->nmgp_opcao)
         {
         }
         else
         {
             $this->ajax_return_values_doc(true);
         }
     }
    include_once("form__tmp_causa_doc_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['table_refresh'])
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
       $sImage = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && 'image' == $this->arr_buttons['bcalendario']['type'] && 'only_fontawesomeicon' != $this->arr_buttons['bcalendario']['display'])
           {
               $sImage = $this->arr_buttons['bcalendario']['image'];
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && 'image' == $this->arr_buttons['bcalculadora']['type'] && 'only_fontawesomeicon' != $this->arr_buttons['bcalculadora']['display'])
           {
               $sImage = $this->arr_buttons['bcalculadora']['image'];
           }
       }

       return '' == $sImage ? '' : $this->Ini->path_icones . '/' . $sImage;
   } // jqueryIconFile

   function jqueryFAFile($sModule)
   {
       $sFA = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && ('image' == $this->arr_buttons['bcalendario']['type'] || 'button' == $this->arr_buttons['bcalendario']['type']) && 'only_fontawesomeicon' == $this->arr_buttons['bcalendario']['display'])
           {
               $sFA = $this->arr_buttons['bcalendario']['fontawesomeicon'];
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && ('image' == $this->arr_buttons['bcalculadora']['type'] || 'button' == $this->arr_buttons['bcalculadora']['type']) && 'only_fontawesomeicon' == $this->arr_buttons['bcalculadora']['display'])
           {
               $sFA = $this->arr_buttons['bcalculadora']['fontawesomeicon'];
           }
       }

       return '' == $sFA ? '' : "<span class='scButton_fontawesome " . $sFA . "'></span>";
   } // jqueryFAFile


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['csrf_token'];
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

   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form__tmp_causa_doc_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "ccostos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "pedido", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "proveedorid", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "usuario", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "total", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "letras", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "estado", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dinero", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "trm", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "destino", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "base", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "subtotal", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descuento", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "iva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "factura_proveedor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "flete", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ivaflete", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "seguro", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ivaseguro", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "reteiva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "reteica", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "retefuente", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "identificaoc", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "usuariocausacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ofsolicita", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cuenta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "inconsistencia", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "state", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "numinconsistencia", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "numtraslados", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dpp", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipo_pronto_pago", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dscto_condicionado", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cond_pago", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "base_sin_iva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "con_ivamas_flete", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valorbruto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "base_calculo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "acarreos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "iva_acarreo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "anticipo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "excento_masflete", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "base_con_iva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "bruto_sin_iva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "otros_dscto_excento", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "otros_dscto_gravado", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "saldo_credito", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "prefijo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cant_items", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "flete_contra", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dpp_porcentaje", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "idtrecepcion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "serial", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "subcentro", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "mov_dinamico", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "anticipos_pendientes", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "total_debito", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "total_credito", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipo_causacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "flete_en_costo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descripcion_mov", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "comparado_maestro", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter_form'] . " and (id=" . $_SESSION['fotocausa'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id=" . $_SESSION['fotocausa'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form__tmp_causa_doc_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total'] = $qt_geral_reg_form__tmp_causa_doc_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form__tmp_causa_doc_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form__tmp_causa_doc_mob_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "ccostos";$nm_numeric[] = "pedido";$nm_numeric[] = "proveedorid";$nm_numeric[] = "total";$nm_numeric[] = "estado";$nm_numeric[] = "dinero";$nm_numeric[] = "trm";$nm_numeric[] = "destino";$nm_numeric[] = "base";$nm_numeric[] = "subtotal";$nm_numeric[] = "descuento";$nm_numeric[] = "iva";$nm_numeric[] = "flete";$nm_numeric[] = "ivaflete";$nm_numeric[] = "seguro";$nm_numeric[] = "ivaseguro";$nm_numeric[] = "reteiva";$nm_numeric[] = "reteica";$nm_numeric[] = "retefuente";$nm_numeric[] = "identificaoc";$nm_numeric[] = "ofsolicita";$nm_numeric[] = "cuenta";$nm_numeric[] = "state";$nm_numeric[] = "numinconsistencia";$nm_numeric[] = "numtraslados";$nm_numeric[] = "dpp";$nm_numeric[] = "tipo_pronto_pago";$nm_numeric[] = "dscto_condicionado";$nm_numeric[] = "cond_pago";$nm_numeric[] = "base_sin_iva";$nm_numeric[] = "con_ivamas_flete";$nm_numeric[] = "valorbruto";$nm_numeric[] = "base_calculo";$nm_numeric[] = "acarreos";$nm_numeric[] = "iva_acarreo";$nm_numeric[] = "anticipo";$nm_numeric[] = "excento_masflete";$nm_numeric[] = "base_con_iva";$nm_numeric[] = "bruto_sin_iva";$nm_numeric[] = "otros_dscto_excento";$nm_numeric[] = "otros_dscto_gravado";$nm_numeric[] = "saldo_credito";$nm_numeric[] = "cant_items";$nm_numeric[] = "flete_contra";$nm_numeric[] = "dpp_porcentaje";$nm_numeric[] = "idtrecepcion";$nm_numeric[] = "subcentro";$nm_numeric[] = "anticipos_pendientes";$nm_numeric[] = "total_debito";$nm_numeric[] = "total_credito";$nm_numeric[] = "tipo_causacion";$nm_numeric[] = "flete_en_costo";$nm_numeric[] = "comparado_maestro";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha'] = "date";$Nm_datas['fecha_limite'] = "date";$Nm_datas['fechacausacion'] = "datetime";$Nm_datas['fecha_facturap'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['SC_sep_date1'];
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
       $nmgp_saida_form = "form__tmp_causa_doc_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form__tmp_causa_doc_mob_fim.php";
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
       form__tmp_causa_doc_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']);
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

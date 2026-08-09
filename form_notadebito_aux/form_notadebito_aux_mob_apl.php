<?php
//
class form_notadebito_aux_mob_apl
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
                                'navPage'           => array(),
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
                               );
   var $NM_ajax_force_values = false;
   var $Nav_permite_ava     = true;
   var $Nav_permite_ret     = true;
   var $Apl_com_erro        = false;
   var $app_is_initializing = false;
   var $Ini;
   var $Erro;
   var $Db;
   var $idt;
   var $fecha;
   var $nota;
   var $factura;
   var $concepto;
   var $concepto_1;
   var $observacion;
   var $proveedor;
   var $valor_nota;
   var $idtfaltante;
   var $fechanotaprovee;
   var $documento;
   var $documento_scfile_name;
   var $documento_ul_name;
   var $documento_ul_type;
   var $documento_limpa;
   var $documento_salva;
   var $reteica;
   var $reteiva;
   var $retefuente;
   var $flete;
   var $iva;
   var $descuento;
   var $base;
   var $base_sin_iva;
   var $tipo_cuenta;
   var $subtotal;
   var $centrocosto;
   var $centrocosto_1;
   var $cantitems;
   var $v_letras;
   var $valor_bruto;
   var $base_calculo;
   var $base_con_iva;
   var $bruto_sin_iva;
   var $otros_dscto_excento;
   var $otros_dscto_gravado;
   var $estado;
   var $subcentro;
   var $subcentro_1;
   var $prefijo;
   var $descripcion;
   var $mov_dinamico;
   var $mov_dinamico_1;
   var $serial;
   var $usuario;
   var $iddevolucion;
   var $detalle;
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
          if (isset($this->NM_ajax_info['param']['cantitems']))
          {
              $this->cantitems = $this->NM_ajax_info['param']['cantitems'];
          }
          if (isset($this->NM_ajax_info['param']['centrocosto']))
          {
              $this->centrocosto = $this->NM_ajax_info['param']['centrocosto'];
          }
          if (isset($this->NM_ajax_info['param']['concepto']))
          {
              $this->concepto = $this->NM_ajax_info['param']['concepto'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['descripcion']))
          {
              $this->descripcion = $this->NM_ajax_info['param']['descripcion'];
          }
          if (isset($this->NM_ajax_info['param']['descuento']))
          {
              $this->descuento = $this->NM_ajax_info['param']['descuento'];
          }
          if (isset($this->NM_ajax_info['param']['detalle']))
          {
              $this->detalle = $this->NM_ajax_info['param']['detalle'];
          }
          if (isset($this->NM_ajax_info['param']['documento']))
          {
              $this->documento = $this->NM_ajax_info['param']['documento'];
          }
          if (isset($this->NM_ajax_info['param']['documento_limpa']))
          {
              $this->documento_limpa = $this->NM_ajax_info['param']['documento_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['documento_salva']))
          {
              $this->documento_salva = $this->NM_ajax_info['param']['documento_salva'];
          }
          if (isset($this->NM_ajax_info['param']['documento_ul_name']))
          {
              $this->documento_ul_name = $this->NM_ajax_info['param']['documento_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['documento_ul_type']))
          {
              $this->documento_ul_type = $this->NM_ajax_info['param']['documento_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['factura']))
          {
              $this->factura = $this->NM_ajax_info['param']['factura'];
          }
          if (isset($this->NM_ajax_info['param']['fecha']))
          {
              $this->fecha = $this->NM_ajax_info['param']['fecha'];
          }
          if (isset($this->NM_ajax_info['param']['fechanotaprovee']))
          {
              $this->fechanotaprovee = $this->NM_ajax_info['param']['fechanotaprovee'];
          }
          if (isset($this->NM_ajax_info['param']['flete']))
          {
              $this->flete = $this->NM_ajax_info['param']['flete'];
          }
          if (isset($this->NM_ajax_info['param']['iddevolucion']))
          {
              $this->iddevolucion = $this->NM_ajax_info['param']['iddevolucion'];
          }
          if (isset($this->NM_ajax_info['param']['idt']))
          {
              $this->idt = $this->NM_ajax_info['param']['idt'];
          }
          if (isset($this->NM_ajax_info['param']['idtfaltante']))
          {
              $this->idtfaltante = $this->NM_ajax_info['param']['idtfaltante'];
          }
          if (isset($this->NM_ajax_info['param']['iva']))
          {
              $this->iva = $this->NM_ajax_info['param']['iva'];
          }
          if (isset($this->NM_ajax_info['param']['mov_dinamico']))
          {
              $this->mov_dinamico = $this->NM_ajax_info['param']['mov_dinamico'];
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
          if (isset($this->NM_ajax_info['param']['nota']))
          {
              $this->nota = $this->NM_ajax_info['param']['nota'];
          }
          if (isset($this->NM_ajax_info['param']['observacion']))
          {
              $this->observacion = $this->NM_ajax_info['param']['observacion'];
          }
          if (isset($this->NM_ajax_info['param']['prefijo']))
          {
              $this->prefijo = $this->NM_ajax_info['param']['prefijo'];
          }
          if (isset($this->NM_ajax_info['param']['proveedor']))
          {
              $this->proveedor = $this->NM_ajax_info['param']['proveedor'];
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
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['serial']))
          {
              $this->serial = $this->NM_ajax_info['param']['serial'];
          }
          if (isset($this->NM_ajax_info['param']['subcentro']))
          {
              $this->subcentro = $this->NM_ajax_info['param']['subcentro'];
          }
          if (isset($this->NM_ajax_info['param']['subtotal']))
          {
              $this->subtotal = $this->NM_ajax_info['param']['subtotal'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta']))
          {
              $this->tipo_cuenta = $this->NM_ajax_info['param']['tipo_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['usuario']))
          {
              $this->usuario = $this->NM_ajax_info['param']['usuario'];
          }
          if (isset($this->NM_ajax_info['param']['v_letras']))
          {
              $this->v_letras = $this->NM_ajax_info['param']['v_letras'];
          }
          if (isset($this->NM_ajax_info['param']['valor_nota']))
          {
              $this->valor_nota = $this->NM_ajax_info['param']['valor_nota'];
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
      if (isset($this->idnot) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['idnot'] = $this->idnot;
      }
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->sqlcc) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->usr_matriz) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($this->sqlpref) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($_POST["idnot"]) && isset($this->idnot)) 
      {
          $_SESSION['idnot'] = $this->idnot;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["sqlcc"]) && isset($this->sqlcc)) 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_matriz"]) && isset($this->usr_matriz)) 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($_POST["sqlpref"]) && isset($this->sqlpref)) 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($_GET["idnot"]) && isset($this->idnot)) 
      {
          $_SESSION['idnot'] = $this->idnot;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["sqlcc"]) && isset($this->sqlcc)) 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_matriz"]) && isset($this->usr_matriz)) 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($_GET["sqlpref"]) && isset($this->sqlpref)) 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['embutida_parms']);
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
                 nm_limpa_str_form_notadebito_aux_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->idnot)) 
          {
              $_SESSION['idnot'] = $this->idnot;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->sqlcc)) 
          {
              $_SESSION['sqlcc'] = $this->sqlcc;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_matriz)) 
          {
              $_SESSION['usr_matriz'] = $this->usr_matriz;
          }
          if (isset($this->sqlpref)) 
          {
              $_SESSION['sqlpref'] = $this->sqlpref;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->idnot)) 
          {
              $_SESSION['idnot'] = $this->idnot;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->sqlcc)) 
          {
              $_SESSION['sqlcc'] = $this->sqlcc;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_matriz)) 
          {
              $_SESSION['usr_matriz'] = $this->usr_matriz;
          }
          if (isset($this->sqlpref)) 
          {
              $_SESSION['sqlpref'] = $this->sqlpref;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_notadebito_aux_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'estilos', 'js/loading.js'); ?>"></script>
<?php
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_notadebito_aux_mob']['upload_field_info']['documento'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_notadebito_aux_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_notadebito_aux_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_notadebito_aux_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_notadebito_aux_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_notadebito_aux_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_notadebito_aux_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_notadebito_aux_mob']['label'] = "NOTA DEBITO";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_notadebito_aux_mob")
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


      $this->arr_buttons['fin']['hint']             = "Finaliza la nota credito";
      $this->arr_buttons['fin']['type']             = "button";
      $this->arr_buttons['fin']['value']            = "Finalizar...";
      $this->arr_buttons['fin']['display']          = "only_text";
      $this->arr_buttons['fin']['display_position'] = "text_right";
      $this->arr_buttons['fin']['style']            = "default";
      $this->arr_buttons['fin']['image']            = "";


      $_SESSION['scriptcase']['error_icon']['form_notadebito_aux_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_notadebito_aux_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['documento_ul_name']) && '' != $this->NM_ajax_info['param']['documento_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_field_ul_name'][$this->documento_ul_name]))
          {
              $this->NM_ajax_info['param']['documento_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_field_ul_name'][$this->documento_ul_name];
          }
          $this->documento = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['documento_ul_name'];
          $this->documento_scfile_name = substr($this->NM_ajax_info['param']['documento_ul_name'], 12);
          $this->documento_scfile_type = $this->NM_ajax_info['param']['documento_ul_type'];
          $this->documento_ul_name = $this->NM_ajax_info['param']['documento_ul_name'];
          $this->documento_ul_type = $this->NM_ajax_info['param']['documento_ul_type'];
      }
      elseif (isset($this->documento_ul_name) && '' != $this->documento_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_field_ul_name'][$this->documento_ul_name]))
          {
              $this->documento_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_field_ul_name'][$this->documento_ul_name];
          }
          $this->documento = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->documento_ul_name;
          $this->documento_scfile_name = substr($this->documento_ul_name, 12);
          $this->documento_scfile_type = $this->documento_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['fin'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_orig'] = " where idt=" . $_SESSION['idnot'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_pesq'] = " where idt=" . $_SESSION['idnot'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_notadebito_aux_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_notadebito_aux_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_notadebito_aux_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form'];
          if (!isset($this->idt)){$this->idt = $this->nmgp_dados_form['idt'];} 
          if (!isset($this->base)){$this->base = $this->nmgp_dados_form['base'];} 
          if (!isset($this->base_sin_iva)){$this->base_sin_iva = $this->nmgp_dados_form['base_sin_iva'];} 
          if (!isset($this->valor_bruto)){$this->valor_bruto = $this->nmgp_dados_form['valor_bruto'];} 
          if (!isset($this->base_calculo)){$this->base_calculo = $this->nmgp_dados_form['base_calculo'];} 
          if (!isset($this->base_con_iva)){$this->base_con_iva = $this->nmgp_dados_form['base_con_iva'];} 
          if (!isset($this->bruto_sin_iva)){$this->bruto_sin_iva = $this->nmgp_dados_form['bruto_sin_iva'];} 
          if (!isset($this->otros_dscto_excento)){$this->otros_dscto_excento = $this->nmgp_dados_form['otros_dscto_excento'];} 
          if (!isset($this->otros_dscto_gravado)){$this->otros_dscto_gravado = $this->nmgp_dados_form['otros_dscto_gravado'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_notadebito_aux_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_notadebito_aux/form_notadebito_aux_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_notadebito_aux_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_notadebito_aux_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_notadebito_aux_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_notadebito_aux/form_notadebito_aux_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_notadebito_aux_mob_erro.class.php"); 
      }
      $this->Erro      = new form_notadebito_aux_mob_erro();
      $this->Erro->Ini = $this->Ini;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao']))
         { 
             if ($this->idt != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_notadebito_aux_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['fin'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['fin'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['botoes']['fin'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_notadebito_detalle_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_notadebito_detalle_mob') . "/form_notadebito_detalle_mob_apl.php");
          $this->form_notadebito_detalle_mob = new form_notadebito_detalle_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  if(empty ($this->idt ))
	{
		$this->verificar_formulario(4);
	}

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->nota)) { $this->nm_limpa_alfa($this->nota); }
      if (isset($this->factura)) { $this->nm_limpa_alfa($this->factura); }
      if (isset($this->concepto)) { $this->nm_limpa_alfa($this->concepto); }
      if (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
      if (isset($this->proveedor)) { $this->nm_limpa_alfa($this->proveedor); }
      if (isset($this->valor_nota)) { $this->nm_limpa_alfa($this->valor_nota); }
      if (isset($this->idtfaltante)) { $this->nm_limpa_alfa($this->idtfaltante); }
      if (isset($this->reteica)) { $this->nm_limpa_alfa($this->reteica); }
      if (isset($this->reteiva)) { $this->nm_limpa_alfa($this->reteiva); }
      if (isset($this->retefuente)) { $this->nm_limpa_alfa($this->retefuente); }
      if (isset($this->flete)) { $this->nm_limpa_alfa($this->flete); }
      if (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
      if (isset($this->descuento)) { $this->nm_limpa_alfa($this->descuento); }
      if (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
      if (isset($this->subtotal)) { $this->nm_limpa_alfa($this->subtotal); }
      if (isset($this->centrocosto)) { $this->nm_limpa_alfa($this->centrocosto); }
      if (isset($this->cantitems)) { $this->nm_limpa_alfa($this->cantitems); }
      if (isset($this->v_letras)) { $this->nm_limpa_alfa($this->v_letras); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }
      if (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
      if (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
      if (isset($this->mov_dinamico)) { $this->nm_limpa_alfa($this->mov_dinamico); }
      if (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
      if (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
      if (isset($this->iddevolucion)) { $this->nm_limpa_alfa($this->iddevolucion); }
      if (isset($this->detalle)) { $this->nm_limpa_alfa($this->detalle); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "fin")
          { 
              $this->sc_btn_fin();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha
      $this->field_config['fecha']                 = array();
      $this->field_config['fecha']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha');
      //-- idtfaltante
      $this->field_config['idtfaltante']               = array();
      $this->field_config['idtfaltante']['symbol_grp'] = '';
      $this->field_config['idtfaltante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idtfaltante']['symbol_dec'] = '';
      $this->field_config['idtfaltante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idtfaltante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- iddevolucion
      $this->field_config['iddevolucion']               = array();
      $this->field_config['iddevolucion']['symbol_grp'] = '';
      $this->field_config['iddevolucion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['iddevolucion']['symbol_dec'] = '';
      $this->field_config['iddevolucion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['iddevolucion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- proveedor
      $this->field_config['proveedor']               = array();
      $this->field_config['proveedor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['proveedor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['proveedor']['symbol_dec'] = '';
      $this->field_config['proveedor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['proveedor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_cuenta
      $this->field_config['tipo_cuenta']               = array();
      $this->field_config['tipo_cuenta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_cuenta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_cuenta']['symbol_dec'] = '';
      $this->field_config['tipo_cuenta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_cuenta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechanotaprovee
      $this->field_config['fechanotaprovee']                 = array();
      $this->field_config['fechanotaprovee']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechanotaprovee']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechanotaprovee']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechanotaprovee');
      //-- cantitems
      $this->field_config['cantitems']               = array();
      $this->field_config['cantitems']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['cantitems']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['cantitems']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['cantitems']['symbol_mon'] = '';
      $this->field_config['cantitems']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['cantitems']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- retefuente
      $this->field_config['retefuente']               = array();
      $this->field_config['retefuente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['retefuente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['retefuente']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['retefuente']['symbol_mon'] = '';
      $this->field_config['retefuente']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['retefuente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- subtotal
      $this->field_config['subtotal']               = array();
      $this->field_config['subtotal']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['subtotal']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['subtotal']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['subtotal']['symbol_mon'] = '';
      $this->field_config['subtotal']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['subtotal']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- reteiva
      $this->field_config['reteiva']               = array();
      $this->field_config['reteiva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteiva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteiva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteiva']['symbol_mon'] = '';
      $this->field_config['reteiva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteiva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- descuento
      $this->field_config['descuento']               = array();
      $this->field_config['descuento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['descuento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['descuento']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['descuento']['symbol_mon'] = '';
      $this->field_config['descuento']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['descuento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- reteica
      $this->field_config['reteica']               = array();
      $this->field_config['reteica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteica']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteica']['symbol_mon'] = '';
      $this->field_config['reteica']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva
      $this->field_config['iva']               = array();
      $this->field_config['iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['iva']['symbol_mon'] = '';
      $this->field_config['iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- flete
      $this->field_config['flete']               = array();
      $this->field_config['flete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['flete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['flete']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['flete']['symbol_mon'] = '';
      $this->field_config['flete']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['flete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_nota
      $this->field_config['valor_nota']               = array();
      $this->field_config['valor_nota']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_nota']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_nota']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_nota']['symbol_mon'] = '';
      $this->field_config['valor_nota']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_nota']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- idt
      $this->field_config['idt']               = array();
      $this->field_config['idt']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idt']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idt']['symbol_dec'] = '';
      $this->field_config['idt']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idt']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- base
      $this->field_config['base']               = array();
      $this->field_config['base']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base']['symbol_mon'] = '';
      $this->field_config['base']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_sin_iva
      $this->field_config['base_sin_iva']               = array();
      $this->field_config['base_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_sin_iva']['symbol_mon'] = '';
      $this->field_config['base_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_bruto
      $this->field_config['valor_bruto']               = array();
      $this->field_config['valor_bruto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_bruto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_bruto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_bruto']['symbol_mon'] = '';
      $this->field_config['valor_bruto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_bruto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_calculo
      $this->field_config['base_calculo']               = array();
      $this->field_config['base_calculo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_calculo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_calculo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_calculo']['symbol_mon'] = '';
      $this->field_config['base_calculo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_calculo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_con_iva
      $this->field_config['base_con_iva']               = array();
      $this->field_config['base_con_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_con_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_con_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_con_iva']['symbol_mon'] = '';
      $this->field_config['base_con_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_con_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- bruto_sin_iva
      $this->field_config['bruto_sin_iva']               = array();
      $this->field_config['bruto_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['bruto_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['bruto_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['bruto_sin_iva']['symbol_mon'] = '';
      $this->field_config['bruto_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['bruto_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_excento
      $this->field_config['otros_dscto_excento']               = array();
      $this->field_config['otros_dscto_excento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_excento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_excento']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_excento']['symbol_mon'] = '';
      $this->field_config['otros_dscto_excento']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_excento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_gravado
      $this->field_config['otros_dscto_gravado']               = array();
      $this->field_config['otros_dscto_gravado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_gravado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_gravado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_gravado']['symbol_mon'] = '';
      $this->field_config['otros_dscto_gravado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_gravado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha');
          }
          if ('validate_concepto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'concepto');
          }
          if ('validate_idtfaltante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idtfaltante');
          }
          if ('validate_iddevolucion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iddevolucion');
          }
          if ('validate_proveedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'proveedor');
          }
          if ('validate_tipo_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta');
          }
          if ('validate_subcentro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subcentro');
          }
          if ('validate_mov_dinamico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mov_dinamico');
          }
          if ('validate_factura' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factura');
          }
          if ('validate_fechanotaprovee' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechanotaprovee');
          }
          if ('validate_nota' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nota');
          }
          if ('validate_observacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion');
          }
          if ('validate_cantitems' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cantitems');
          }
          if ('validate_descripcion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descripcion');
          }
          if ('validate_centrocosto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centrocosto');
          }
          if ('validate_serial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'serial');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          if ('validate_prefijo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prefijo');
          }
          if ('validate_retefuente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'retefuente');
          }
          if ('validate_subtotal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subtotal');
          }
          if ('validate_reteiva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reteiva');
          }
          if ('validate_descuento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descuento');
          }
          if ('validate_reteica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reteica');
          }
          if ('validate_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva');
          }
          if ('validate_flete' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'flete');
          }
          if ('validate_valor_nota' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_nota');
          }
          if ('validate_v_letras' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'v_letras');
          }
          if ('validate_detalle' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle');
          }
          if ('validate_usuario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'usuario');
          }
          if ('validate_documento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'documento');
          }
          form_notadebito_aux_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_concepto_onchange' == $this->NM_ajax_opcao)
          {
              $this->concepto_onChange();
          }
          if ('event_fechanotaprovee_onchange' == $this->NM_ajax_opcao)
          {
              $this->fechanotaprovee_onChange();
          }
          if ('event_iddevolucion_onchange' == $this->NM_ajax_opcao)
          {
              $this->iddevolucion_onChange();
          }
          if ('event_idtfaltante_onchange' == $this->NM_ajax_opcao)
          {
              $this->idtfaltante_onChange();
          }
          if ('event_mov_dinamico_onchange' == $this->NM_ajax_opcao)
          {
              $this->mov_dinamico_onChange();
          }
          if ('event_nota_onchange' == $this->NM_ajax_opcao)
          {
              $this->nota_onChange();
          }
          if ('event_retefuente_onchange' == $this->NM_ajax_opcao)
          {
              $this->retefuente_onChange();
          }
          if ('event_reteica_onchange' == $this->NM_ajax_opcao)
          {
              $this->reteica_onChange();
          }
          if ('event_reteiva_onchange' == $this->NM_ajax_opcao)
          {
              $this->reteiva_onChange();
          }
          if ('event_subcentro_onchange' == $this->NM_ajax_opcao)
          {
              $this->subcentro_onChange();
          }
          form_notadebito_aux_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_proveedor' == $this->NM_ajax_opcao)
          {
              $this->proveedor = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE identificacion + ' ' + razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion,' ', razon_social) FROM proveedores WHERE concat(identificacion,' ', razon_social) LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE identificacion&' '&razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE identificacion||' '||razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE identificacion + ' ' + razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE identificacion||' '||razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE identificacion||' '||razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
          if ('autocomp_tipo_cuenta' == $this->NM_ajax_opcao)
          {
              $this->tipo_cuenta = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
if ($this->tipo_cuenta != "")
{ 
   $this->nm_clear_val("tipo_cuenta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tipo_cuenta");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id_t, tipo FROM tipo_cuenta WHERE (id_t=$this->tipo_cuenta) AND tipo LIKE '%" . substr($this->Db->qstr($this->tipo_cuenta), 1, -1) . "%' ORDER BY tipo";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
          form_notadebito_aux_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['fecha']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->fecha = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['fecha'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['concepto']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->concepto = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['concepto'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['idtfaltante']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->idtfaltante = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['idtfaltante'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['iddevolucion']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->iddevolucion = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']['iddevolucion'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_notadebito_aux_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_notadebito_aux_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_notadebito_aux_mob_pack_ajax_response();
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
          form_notadebito_aux_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_notadebito_aux_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_notadebito_aux_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_notadebito_aux_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_notadebito_aux_mob_pack_ajax_response();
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_notadebito_aux_mob.php";
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      nm_limpa_numero($this->idtfaltante, $this->field_config['idtfaltante']['symbol_grp']) ; 
      nm_limpa_numero($this->iddevolucion, $this->field_config['iddevolucion']['symbol_grp']) ; 
      nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      nm_limpa_data($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_sep']) ; 
      if (!empty($this->field_config['cantitems']['symbol_dec']))
      {
          $this->sc_remove_currency($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp'], $this->field_config['cantitems']['symbol_mon']); 
          nm_limpa_valor($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp']) ; 
      }
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if (!empty($this->field_config['retefuente']['symbol_dec']))
      {
          $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']); 
          nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtotal']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']); 
          nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['reteiva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']); 
          nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descuento']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_mon']); 
          nm_limpa_valor($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['reteica']['symbol_dec']))
      {
          $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']); 
          nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['flete']['symbol_dec']))
      {
          $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']); 
          nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valor_nota']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp'], $this->field_config['valor_nota']['symbol_mon']); 
          nm_limpa_valor($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp']) ; 
      }
      $this->nm_converte_datas();
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select idtfaltante,estado,valor_nota,str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20),iddevolucion from notacredito where idt=$this->idt "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select idtfaltante,estado,valor_nota,convert(char(23),fecha,121),iddevolucion from notacredito where idt=$this->idt "; 
      }
      else
      { 
          $nm_select = "select idtfaltante,estado,valor_nota,fecha,iddevolucion from notacredito where idt=$this->idt "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->idt != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsf[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$idr=$this->dsf[0][0];
$est=$this->dsf[0][1];
$vnd=$this->dsf[0][2];
$fnd=$this->dsf[0][3];
$devo=$this->dsf[0][4];

if($vnd==0){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El valor de la nota esta en cero ($ 0.00), por favor cada uno de los items del detalle";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El valor de la nota esta en cero ($ 0.00), por favor cada uno de los items del detalle";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_fin();
    return;
}
}

if($est==2){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Nota ya se encuentra Finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Nota ya se encuentra Finalizada";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_fin();
    return;
}
}else{

	$this->actualizar_nota($this->idt );


	$array_conse = $this->get_consecutivo(4,15,$this->subcentro );
	$new_conse = $array_conse["conse_actual"]+1;
	$this->serial = $array_conse["prefijo"].$new_conse;
	$fuente_cont = $array_conse["fuente_contable"];			
	$mov_desc = $array_conse["descripcion"];

	$this->update_consecutivo($array_conse);

	$this->mov_proveedor($this->idt );
	$this->asiento_contable($fuente_cont,$this->serial);

	
     $nm_select ="UPDATE notacredito SET  estado=2,descripcion='$mov_desc',serial='$this->serial'  WHERE idt = $this->idt "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_notadebito') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_fin(); 
   }
   function SC_exit_fin() 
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
      <input type=hidden name="idt" value="<?php echo $this->form_encode_input($this->idt) ?>"/>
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
           case 'fecha':
               return "Fecha";
               break;
           case 'concepto':
               return "Concepto";
               break;
           case 'idtfaltante':
               return "Inconsistencia Faltante";
               break;
           case 'iddevolucion':
               return "Devolucion";
               break;
           case 'proveedor':
               return "Proveedor";
               break;
           case 'tipo_cuenta':
               return "Tipo Cuenta";
               break;
           case 'subcentro':
               return "Subcentro";
               break;
           case 'mov_dinamico':
               return "Tipo de Movimiento";
               break;
           case 'factura':
               return "Factura Proveedor";
               break;
           case 'fechanotaprovee':
               return "Fecha nota credito";
               break;
           case 'nota':
               return "Nota Proveedor No.";
               break;
           case 'observacion':
               return "Observacion";
               break;
           case 'cantitems':
               return "Cant. Items";
               break;
           case 'descripcion':
               return "Descripcion";
               break;
           case 'centrocosto':
               return "Centro de Costo";
               break;
           case 'serial':
               return "Serial";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'prefijo':
               return "Prefijo";
               break;
           case 'retefuente':
               return "RETEFUENTE";
               break;
           case 'subtotal':
               return "SUBTOTAL";
               break;
           case 'reteiva':
               return "RETEIVA";
               break;
           case 'descuento':
               return "DESCUENTO";
               break;
           case 'reteica':
               return "RETEICA";
               break;
           case 'iva':
               return "IVA";
               break;
           case 'flete':
               return "FLETE";
               break;
           case 'valor_nota':
               return "TOTAL";
               break;
           case 'v_letras':
               return "SON:";
               break;
           case 'detalle':
               return "";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'documento':
               return "";
               break;
           case 'idt':
               return "Idt";
               break;
           case 'base':
               return "BASE";
               break;
           case 'base_sin_iva':
               return "BASE SIN IVA";
               break;
           case 'valor_bruto':
               return "Valor Bruto";
               break;
           case 'base_calculo':
               return "Base Calculo";
               break;
           case 'base_con_iva':
               return "Base Con Iva";
               break;
           case 'bruto_sin_iva':
               return "Bruto Sin Iva";
               break;
           case 'otros_dscto_excento':
               return "Otros Dscto Excento";
               break;
           case 'otros_dscto_gravado':
               return "Otros Dscto Gravado";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_notadebito_aux_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_notadebito_aux_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_notadebito_aux_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_notadebito_aux_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha' == $filtro)
        $this->ValidateField_fecha($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'concepto' == $filtro)
        $this->ValidateField_concepto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idtfaltante' == $filtro)
        $this->ValidateField_idtfaltante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iddevolucion' == $filtro)
        $this->ValidateField_iddevolucion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'proveedor' == $filtro)
        $this->ValidateField_proveedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta' == $filtro)
        $this->ValidateField_tipo_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subcentro' == $filtro)
        $this->ValidateField_subcentro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mov_dinamico' == $filtro)
        $this->ValidateField_mov_dinamico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factura' == $filtro)
        $this->ValidateField_factura($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechanotaprovee' == $filtro)
        $this->ValidateField_fechanotaprovee($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nota' == $filtro)
        $this->ValidateField_nota($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion' == $filtro)
        $this->ValidateField_observacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cantitems' == $filtro)
        $this->ValidateField_cantitems($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descripcion' == $filtro)
        $this->ValidateField_descripcion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centrocosto' == $filtro)
        $this->ValidateField_centrocosto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'serial' == $filtro)
        $this->ValidateField_serial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prefijo' == $filtro)
        $this->ValidateField_prefijo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'retefuente' == $filtro)
        $this->ValidateField_retefuente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subtotal' == $filtro)
        $this->ValidateField_subtotal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reteiva' == $filtro)
        $this->ValidateField_reteiva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descuento' == $filtro)
        $this->ValidateField_descuento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reteica' == $filtro)
        $this->ValidateField_reteica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva' == $filtro)
        $this->ValidateField_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'flete' == $filtro)
        $this->ValidateField_flete($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_nota' == $filtro)
        $this->ValidateField_valor_nota($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'v_letras' == $filtro)
        $this->ValidateField_v_letras($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle' == $filtro)
        $this->ValidateField_detalle($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'usuario' == $filtro)
        $this->ValidateField_usuario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'documento' == $filtro)
        $this->ValidateField_documento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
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

    function ValidateField_fecha(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha']['date_sep']) ; 
          if (trim($this->fecha) != "")  
          { 
              if ($teste_validade->Data($this->fecha, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha']))
                  {
                      $Campos_Erros['fecha'] = array();
                  }
                  $Campos_Erros['fecha'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['fecha']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['fecha'] == "on") 
           { 
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha']))
              {
                  $Campos_Erros['fecha'] = array();
              }
              $Campos_Erros['fecha'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha

    function ValidateField_concepto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->concepto == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['concepto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['concepto'] == "on"))
      {
          $Campos_Falta[] = "Concepto" ; 
          if (!isset($Campos_Erros['concepto']))
          {
              $Campos_Erros['concepto'] = array();
          }
          $Campos_Erros['concepto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['concepto']) || !is_array($this->NM_ajax_info['errList']['concepto']))
          {
              $this->NM_ajax_info['errList']['concepto'] = array();
          }
          $this->NM_ajax_info['errList']['concepto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->concepto) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']) && !in_array($this->concepto, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['concepto']))
              {
                  $Campos_Erros['concepto'] = array();
              }
              $Campos_Erros['concepto'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['concepto']) || !is_array($this->NM_ajax_info['errList']['concepto']))
              {
                  $this->NM_ajax_info['errList']['concepto'] = array();
              }
              $this->NM_ajax_info['errList']['concepto'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_concepto

    function ValidateField_idtfaltante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->idtfaltante == "")  
      { 
          $this->idtfaltante = 0;
          $this->sc_force_zero[] = 'idtfaltante';
      } 
      nm_limpa_numero($this->idtfaltante, $this->field_config['idtfaltante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->idtfaltante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->idtfaltante) > $iTestSize)  
              { 
                  $Campos_Crit .= "Inconsistencia Faltante: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['idtfaltante']))
                  {
                      $Campos_Erros['idtfaltante'] = array();
                  }
                  $Campos_Erros['idtfaltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['idtfaltante']) || !is_array($this->NM_ajax_info['errList']['idtfaltante']))
                  {
                      $this->NM_ajax_info['errList']['idtfaltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['idtfaltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->idtfaltante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Inconsistencia Faltante; " ; 
                  if (!isset($Campos_Erros['idtfaltante']))
                  {
                      $Campos_Erros['idtfaltante'] = array();
                  }
                  $Campos_Erros['idtfaltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['idtfaltante']) || !is_array($this->NM_ajax_info['errList']['idtfaltante']))
                  {
                      $this->NM_ajax_info['errList']['idtfaltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['idtfaltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_idtfaltante

    function ValidateField_iddevolucion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->iddevolucion == "")  
      { 
          $this->iddevolucion = 0;
          $this->sc_force_zero[] = 'iddevolucion';
      } 
      nm_limpa_numero($this->iddevolucion, $this->field_config['iddevolucion']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iddevolucion != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->iddevolucion) > $iTestSize)  
              { 
                  $Campos_Crit .= "Devolucion: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iddevolucion']))
                  {
                      $Campos_Erros['iddevolucion'] = array();
                  }
                  $Campos_Erros['iddevolucion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iddevolucion']) || !is_array($this->NM_ajax_info['errList']['iddevolucion']))
                  {
                      $this->NM_ajax_info['errList']['iddevolucion'] = array();
                  }
                  $this->NM_ajax_info['errList']['iddevolucion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iddevolucion, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Devolucion; " ; 
                  if (!isset($Campos_Erros['iddevolucion']))
                  {
                      $Campos_Erros['iddevolucion'] = array();
                  }
                  $Campos_Erros['iddevolucion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iddevolucion']) || !is_array($this->NM_ajax_info['errList']['iddevolucion']))
                  {
                      $this->NM_ajax_info['errList']['iddevolucion'] = array();
                  }
                  $this->NM_ajax_info['errList']['iddevolucion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_iddevolucion

    function ValidateField_proveedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['proveedor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['proveedor'] == "on") 
           { 
              $Campos_Falta[] = "Proveedor" ; 
              if (!isset($Campos_Erros['proveedor']))
              {
                  $Campos_Erros['proveedor'] = array();
              }
              $Campos_Erros['proveedor'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['proveedor']) || !is_array($this->NM_ajax_info['errList']['proveedor']))
                  {
                      $this->NM_ajax_info['errList']['proveedor'] = array();
                  }
                  $this->NM_ajax_info['errList']['proveedor'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_proveedor

    function ValidateField_tipo_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tipo_cuenta != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tipo_cuenta) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tipo Cuenta: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tipo_cuenta']))
                  {
                      $Campos_Erros['tipo_cuenta'] = array();
                  }
                  $Campos_Erros['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
                  {
                      $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tipo_cuenta, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Tipo Cuenta; " ; 
                  if (!isset($Campos_Erros['tipo_cuenta']))
                  {
                      $Campos_Erros['tipo_cuenta'] = array();
                  }
                  $Campos_Erros['tipo_cuenta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
                  {
                      $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_cuenta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['tipo_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['tipo_cuenta'] == "on") 
           { 
              $Campos_Falta[] = "Tipo Cuenta" ; 
              if (!isset($Campos_Erros['tipo_cuenta']))
              {
                  $Campos_Erros['tipo_cuenta'] = array();
              }
              $Campos_Erros['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
                  {
                      $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_tipo_cuenta

    function ValidateField_subcentro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->subcentro == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['subcentro'] == "on"))
      {
          $Campos_Falta[] = "Subcentro" ; 
          if (!isset($Campos_Erros['subcentro']))
          {
              $Campos_Erros['subcentro'] = array();
          }
          $Campos_Erros['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['subcentro']) || !is_array($this->NM_ajax_info['errList']['subcentro']))
          {
              $this->NM_ajax_info['errList']['subcentro'] = array();
          }
          $this->NM_ajax_info['errList']['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->subcentro) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']) && !in_array($this->subcentro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['subcentro']))
              {
                  $Campos_Erros['subcentro'] = array();
              }
              $Campos_Erros['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['subcentro']) || !is_array($this->NM_ajax_info['errList']['subcentro']))
              {
                  $this->NM_ajax_info['errList']['subcentro'] = array();
              }
              $this->NM_ajax_info['errList']['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_subcentro

    function ValidateField_mov_dinamico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->mov_dinamico == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['mov_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['mov_dinamico'] == "on"))
      {
          $Campos_Falta[] = "Tipo de Movimiento" ; 
          if (!isset($Campos_Erros['mov_dinamico']))
          {
              $Campos_Erros['mov_dinamico'] = array();
          }
          $Campos_Erros['mov_dinamico'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['mov_dinamico']) || !is_array($this->NM_ajax_info['errList']['mov_dinamico']))
          {
              $this->NM_ajax_info['errList']['mov_dinamico'] = array();
          }
          $this->NM_ajax_info['errList']['mov_dinamico'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->mov_dinamico) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']) && !in_array($this->mov_dinamico, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['mov_dinamico']))
              {
                  $Campos_Erros['mov_dinamico'] = array();
              }
              $Campos_Erros['mov_dinamico'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['mov_dinamico']) || !is_array($this->NM_ajax_info['errList']['mov_dinamico']))
              {
                  $this->NM_ajax_info['errList']['mov_dinamico'] = array();
              }
              $this->NM_ajax_info['errList']['mov_dinamico'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_mov_dinamico

    function ValidateField_factura(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->factura) > 15) 
          { 
              $Campos_Crit .= "Factura Proveedor " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['factura']))
              {
                  $Campos_Erros['factura'] = array();
              }
              $Campos_Erros['factura'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['factura']) || !is_array($this->NM_ajax_info['errList']['factura']))
              {
                  $this->NM_ajax_info['errList']['factura'] = array();
              }
              $this->NM_ajax_info['errList']['factura'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_factura

    function ValidateField_fechanotaprovee(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechanotaprovee']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechanotaprovee']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechanotaprovee']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechanotaprovee']['date_sep']) ; 
          if (trim($this->fechanotaprovee) != "")  
          { 
              if ($teste_validade->Data($this->fechanotaprovee, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha nota credito; " ; 
                  if (!isset($Campos_Erros['fechanotaprovee']))
                  {
                      $Campos_Erros['fechanotaprovee'] = array();
                  }
                  $Campos_Erros['fechanotaprovee'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechanotaprovee']) || !is_array($this->NM_ajax_info['errList']['fechanotaprovee']))
                  {
                      $this->NM_ajax_info['errList']['fechanotaprovee'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechanotaprovee'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['fechanotaprovee']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['fechanotaprovee'] == "on") 
           { 
              $Campos_Falta[] = "Fecha nota credito" ; 
              if (!isset($Campos_Erros['fechanotaprovee']))
              {
                  $Campos_Erros['fechanotaprovee'] = array();
              }
              $Campos_Erros['fechanotaprovee'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fechanotaprovee']) || !is_array($this->NM_ajax_info['errList']['fechanotaprovee']))
                  {
                      $this->NM_ajax_info['errList']['fechanotaprovee'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechanotaprovee'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fechanotaprovee']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechanotaprovee

    function ValidateField_nota(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['nota']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['php_cmp_required']['nota'] == "on")) 
      { 
          if ($this->nota == "")  
          { 
              $Campos_Falta[] =  "Nota Proveedor No." ; 
              if (!isset($Campos_Erros['nota']))
              {
                  $Campos_Erros['nota'] = array();
              }
              $Campos_Erros['nota'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nota']) || !is_array($this->NM_ajax_info['errList']['nota']))
                  {
                      $this->NM_ajax_info['errList']['nota'] = array();
                  }
                  $this->NM_ajax_info['errList']['nota'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nota) > 10) 
          { 
              $Campos_Crit .= "Nota Proveedor No. " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nota']))
              {
                  $Campos_Erros['nota'] = array();
              }
              $Campos_Erros['nota'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nota']) || !is_array($this->NM_ajax_info['errList']['nota']))
              {
                  $this->NM_ajax_info['errList']['nota'] = array();
              }
              $this->NM_ajax_info['errList']['nota'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_nota

    function ValidateField_observacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion) > 32767) 
          { 
              $Campos_Crit .= "Observacion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion']))
              {
                  $Campos_Erros['observacion'] = array();
              }
              $Campos_Erros['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion']) || !is_array($this->NM_ajax_info['errList']['observacion']))
              {
                  $this->NM_ajax_info['errList']['observacion'] = array();
              }
              $this->NM_ajax_info['errList']['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observacion

    function ValidateField_cantitems(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->cantitems == "")  
      { 
          $this->cantitems = 0;
          $this->sc_force_zero[] = 'cantitems';
      } 
      if (!empty($this->field_config['cantitems']['symbol_dec']))
      {
          $this->sc_remove_currency($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp'], $this->field_config['cantitems']['symbol_mon']); 
          nm_limpa_valor($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp']) ; 
          if ('.' == substr($this->cantitems, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cantitems, 1)))
              {
                  $this->cantitems = '';
              }
              else
              {
                  $this->cantitems = '0' . $this->cantitems;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cantitems != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cantitems) > $iTestSize)  
              { 
                  $Campos_Crit .= "Cant. Items: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cantitems']))
                  {
                      $Campos_Erros['cantitems'] = array();
                  }
                  $Campos_Erros['cantitems'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cantitems']) || !is_array($this->NM_ajax_info['errList']['cantitems']))
                  {
                      $this->NM_ajax_info['errList']['cantitems'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantitems'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cantitems, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Cant. Items; " ; 
                  if (!isset($Campos_Erros['cantitems']))
                  {
                      $Campos_Erros['cantitems'] = array();
                  }
                  $Campos_Erros['cantitems'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cantitems']) || !is_array($this->NM_ajax_info['errList']['cantitems']))
                  {
                      $this->NM_ajax_info['errList']['cantitems'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantitems'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_cantitems

    function ValidateField_descripcion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->descripcion) > 300) 
          { 
              $Campos_Crit .= "Descripcion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 300 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['descripcion']))
              {
                  $Campos_Erros['descripcion'] = array();
              }
              $Campos_Erros['descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 300 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['descripcion']) || !is_array($this->NM_ajax_info['errList']['descripcion']))
              {
                  $this->NM_ajax_info['errList']['descripcion'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 300 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_descripcion

    function ValidateField_centrocosto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->centrocosto) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']) && !in_array($this->centrocosto, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']))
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

    function ValidateField_serial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->serial) > 255) 
          { 
              $Campos_Crit .= "Serial " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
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
    } // ValidateField_serial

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
              $iTestSize = 11;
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
              if ($teste_validade->Valor($this->estado, 11, 0, -0, 99999999999, "N") == false)  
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

    function ValidateField_prefijo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->prefijo) > 5) 
          { 
              $Campos_Crit .= "Prefijo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
              {
                  $this->NM_ajax_info['errList']['prefijo'] = array();
              }
              $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_prefijo

    function ValidateField_retefuente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
              $iTestSize = 21;
              if (strlen($this->retefuente) > $iTestSize)  
              { 
                  $Campos_Crit .= "RETEFUENTE: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->retefuente, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "RETEFUENTE; " ; 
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
    } // ValidateField_retefuente

    function ValidateField_subtotal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
              $iTestSize = 21;
              if (strlen($this->subtotal) > $iTestSize)  
              { 
                  $Campos_Crit .= "SUBTOTAL: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->subtotal, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "SUBTOTAL; " ; 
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
    } // ValidateField_subtotal

    function ValidateField_reteiva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
              $iTestSize = 21;
              if (strlen($this->reteiva) > $iTestSize)  
              { 
                  $Campos_Crit .= "RETEIVA: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->reteiva, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "RETEIVA; " ; 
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
    } // ValidateField_reteiva

    function ValidateField_descuento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->descuento == "")  
      { 
          $this->descuento = 0;
          $this->sc_force_zero[] = 'descuento';
      } 
      if (!empty($this->field_config['descuento']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_mon']); 
          nm_limpa_valor($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp']) ; 
          if ('.' == substr($this->descuento, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->descuento, 1)))
              {
                  $this->descuento = '';
              }
              else
              {
                  $this->descuento = '0' . $this->descuento;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->descuento != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->descuento) > $iTestSize)  
              { 
                  $Campos_Crit .= "DESCUENTO: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->descuento, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "DESCUENTO; " ; 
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
    } // ValidateField_descuento

    function ValidateField_reteica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
              $iTestSize = 21;
              if (strlen($this->reteica) > $iTestSize)  
              { 
                  $Campos_Crit .= "RETEICA: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->reteica, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "RETEICA; " ; 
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
    } // ValidateField_reteica

    function ValidateField_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->iva == "")  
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
              if (strlen($this->iva) > $iTestSize)  
              { 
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
              if ($teste_validade->Valor($this->iva, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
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
    } // ValidateField_iva

    function ValidateField_flete(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
              $iTestSize = 21;
              if (strlen($this->flete) > $iTestSize)  
              { 
                  $Campos_Crit .= "FLETE: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->flete, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "FLETE; " ; 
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
    } // ValidateField_flete

    function ValidateField_valor_nota(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valor_nota == "")  
      { 
          $this->valor_nota = 0;
          $this->sc_force_zero[] = 'valor_nota';
      } 
      if (!empty($this->field_config['valor_nota']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp'], $this->field_config['valor_nota']['symbol_mon']); 
          nm_limpa_valor($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp']) ; 
          if ('.' == substr($this->valor_nota, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_nota, 1)))
              {
                  $this->valor_nota = '';
              }
              else
              {
                  $this->valor_nota = '0' . $this->valor_nota;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_nota != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->valor_nota) > $iTestSize)  
              { 
                  $Campos_Crit .= "TOTAL: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_nota']))
                  {
                      $Campos_Erros['valor_nota'] = array();
                  }
                  $Campos_Erros['valor_nota'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_nota']) || !is_array($this->NM_ajax_info['errList']['valor_nota']))
                  {
                      $this->NM_ajax_info['errList']['valor_nota'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_nota'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_nota, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "TOTAL; " ; 
                  if (!isset($Campos_Erros['valor_nota']))
                  {
                      $Campos_Erros['valor_nota'] = array();
                  }
                  $Campos_Erros['valor_nota'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_nota']) || !is_array($this->NM_ajax_info['errList']['valor_nota']))
                  {
                      $this->NM_ajax_info['errList']['valor_nota'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_nota'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valor_nota

    function ValidateField_v_letras(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->v_letras) > 32767) 
          { 
              $Campos_Crit .= "SON: " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['v_letras']))
              {
                  $Campos_Erros['v_letras'] = array();
              }
              $Campos_Erros['v_letras'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['v_letras']) || !is_array($this->NM_ajax_info['errList']['v_letras']))
              {
                  $this->NM_ajax_info['errList']['v_letras'] = array();
              }
              $this->NM_ajax_info['errList']['v_letras'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_v_letras

    function ValidateField_detalle(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalle) != "")  
          { 
          } 
      } 
    } // ValidateField_detalle

    function ValidateField_usuario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->usuario) > 40) 
          { 
              $Campos_Crit .= "Usuario " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['usuario']))
              {
                  $Campos_Erros['usuario'] = array();
              }
              $Campos_Erros['usuario'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['usuario']) || !is_array($this->NM_ajax_info['errList']['usuario']))
              {
                  $this->NM_ajax_info['errList']['usuario'] = array();
              }
              $this->NM_ajax_info['errList']['usuario'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_usuario

    function ValidateField_documento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->documento;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'form_notadebito_aux_mob_doc_name.php';
            }
            $this->documento = sc_upload_unprotect_chars($this->documento);
            $this->documento_scfile_name = sc_upload_unprotect_chars($this->documento_scfile_name);
            if ("" != $this->documento && "S" != $this->documento_limpa && !$teste_validade->ArqExtensao($this->documento, array()))
            {
                $Campos_Crit .= ": " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['documento']))
                {
                    $Campos_Erros['documento'] = array();
                }
                $Campos_Erros['documento'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['documento']) || !is_array($this->NM_ajax_info['errList']['documento']))
                {
                    $this->NM_ajax_info['errList']['documento'] = array();
                }
                $this->NM_ajax_info['errList']['documento'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_documento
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
          if ($this->documento == "none") 
          { 
              $this->documento = ""; 
          } 
          if ($this->documento != "") 
          { 
              if (is_file($this->documento))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_documento = $this->documento;
                  } 
                  else 
                  { 
                      $arq_documento = fopen($this->documento, "r") ; 
                      $reg_documento = fread($arq_documento, filesize($this->documento)) ; 
                      fclose($arq_documento) ;  
                  } 
                  $this->documento =  trim($this->documento_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (nm_mkdir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->documento_scfile_name, $dir_doc, "documento");
                      if (trim($this->documento_scfile_name) != $_test_file)
                      {
                          $this->documento_scfile_name = $_test_file;
                          $this->documento = $_test_file;
                      }
                      $arq_documento = fopen($dir_doc . trim($this->documento_scfile_name), "w") ; 
                      fwrite($arq_documento, $reg_documento) ;  
                      fclose($arq_documento) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= ": " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                      if (!isset($Campos_Erros['documento']))
                      {
                          $Campos_Erros['documento'] = array();
                      }
                      $Campos_Erros['documento'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      if (!isset($this->NM_ajax_info['errList']['documento']) || !is_array($this->NM_ajax_info['errList']['documento']))
                      {
                          $this->NM_ajax_info['errList']['documento'] = array();
                      }
                      $this->NM_ajax_info['errList']['documento'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->documento = "";
                  if (!isset($Campos_Erros['documento']))
                  {
                      $Campos_Erros['documento'] = array();
                  }
                  $Campos_Erros['documento'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['documento']) || !is_array($this->NM_ajax_info['errList']['documento']))
                  {
                      $this->NM_ajax_info['errList']['documento'] = array();
                  }
                  $this->NM_ajax_info['errList']['documento'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->documento_salva) && $this->documento_limpa != "S")
          {
              $this->documento = $this->documento_salva;
          }
      } 
      elseif (!empty($this->documento_salva) && $this->documento_limpa != "S")
      {
          $this->documento = $this->documento_salva;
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
    $this->nmgp_dados_form['fecha'] = (strlen(trim($this->fecha)) > 19) ? str_replace(".", ":", $this->fecha) : trim($this->fecha);
    $this->nmgp_dados_form['concepto'] = $this->concepto;
    $this->nmgp_dados_form['idtfaltante'] = $this->idtfaltante;
    $this->nmgp_dados_form['iddevolucion'] = $this->iddevolucion;
    $this->nmgp_dados_form['proveedor'] = $this->proveedor;
    $this->nmgp_dados_form['tipo_cuenta'] = $this->tipo_cuenta;
    $this->nmgp_dados_form['subcentro'] = $this->subcentro;
    $this->nmgp_dados_form['mov_dinamico'] = $this->mov_dinamico;
    $this->nmgp_dados_form['factura'] = $this->factura;
    $this->nmgp_dados_form['fechanotaprovee'] = (strlen(trim($this->fechanotaprovee)) > 19) ? str_replace(".", ":", $this->fechanotaprovee) : trim($this->fechanotaprovee);
    $this->nmgp_dados_form['nota'] = $this->nota;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['cantitems'] = $this->cantitems;
    $this->nmgp_dados_form['descripcion'] = $this->descripcion;
    $this->nmgp_dados_form['centrocosto'] = $this->centrocosto;
    $this->nmgp_dados_form['serial'] = $this->serial;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['prefijo'] = $this->prefijo;
    $this->nmgp_dados_form['retefuente'] = $this->retefuente;
    $this->nmgp_dados_form['subtotal'] = $this->subtotal;
    $this->nmgp_dados_form['reteiva'] = $this->reteiva;
    $this->nmgp_dados_form['descuento'] = $this->descuento;
    $this->nmgp_dados_form['reteica'] = $this->reteica;
    $this->nmgp_dados_form['iva'] = $this->iva;
    $this->nmgp_dados_form['flete'] = $this->flete;
    $this->nmgp_dados_form['valor_nota'] = $this->valor_nota;
    $this->nmgp_dados_form['v_letras'] = $this->v_letras;
    $this->nmgp_dados_form['detalle'] = $this->detalle;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    if (empty($this->documento))
    {
        $this->documento = $this->nmgp_dados_form['documento'];
    }
    $this->nmgp_dados_form['documento'] = $this->documento;
    $this->nmgp_dados_form['documento_limpa'] = $this->documento_limpa;
    $this->nmgp_dados_form['idt'] = $this->idt;
    $this->nmgp_dados_form['base'] = $this->base;
    $this->nmgp_dados_form['base_sin_iva'] = $this->base_sin_iva;
    $this->nmgp_dados_form['valor_bruto'] = $this->valor_bruto;
    $this->nmgp_dados_form['base_calculo'] = $this->base_calculo;
    $this->nmgp_dados_form['base_con_iva'] = $this->base_con_iva;
    $this->nmgp_dados_form['bruto_sin_iva'] = $this->bruto_sin_iva;
    $this->nmgp_dados_form['otros_dscto_excento'] = $this->otros_dscto_excento;
    $this->nmgp_dados_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      nm_limpa_numero($this->idtfaltante, $this->field_config['idtfaltante']['symbol_grp']) ; 
      nm_limpa_numero($this->iddevolucion, $this->field_config['iddevolucion']['symbol_grp']) ; 
      nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      nm_limpa_data($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_sep']) ; 
      if (!empty($this->field_config['cantitems']['symbol_dec']))
      {
         $this->sc_remove_currency($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp'], $this->field_config['cantitems']['symbol_mon']);
         nm_limpa_valor($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp']);
      }
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if (!empty($this->field_config['retefuente']['symbol_dec']))
      {
         $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
         nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
      }
      if (!empty($this->field_config['subtotal']['symbol_dec']))
      {
         $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']);
         nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']);
      }
      if (!empty($this->field_config['reteiva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
         nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
      }
      if (!empty($this->field_config['descuento']['symbol_dec']))
      {
         $this->sc_remove_currency($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_mon']);
         nm_limpa_valor($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp']);
      }
      if (!empty($this->field_config['reteica']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']);
         nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']);
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
         nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
      }
      if (!empty($this->field_config['flete']['symbol_dec']))
      {
         $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']);
         nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']);
      }
      if (!empty($this->field_config['valor_nota']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp'], $this->field_config['valor_nota']['symbol_mon']);
         nm_limpa_valor($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp']);
      }
      nm_limpa_numero($this->idt, $this->field_config['idt']['symbol_grp']) ; 
      if (!empty($this->field_config['base']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
         nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
      }
      if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
      }
      if (!empty($this->field_config['valor_bruto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp'], $this->field_config['valor_bruto']['symbol_mon']);
         nm_limpa_valor($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp']);
      }
      if (!empty($this->field_config['base_calculo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']);
         nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']);
      }
      if (!empty($this->field_config['base_con_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
         nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
      }
      if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']);
      }
      if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
      }
      if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']);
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
      if ($Nome_Campo == "idtfaltante")
      {
          nm_limpa_numero($this->idtfaltante, $this->field_config['idtfaltante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "iddevolucion")
      {
          nm_limpa_numero($this->iddevolucion, $this->field_config['iddevolucion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "proveedor")
      {
          nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_cuenta")
      {
          nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cantitems")
      {
          if (!empty($this->field_config['cantitems']['symbol_dec']))
          {
             $this->sc_remove_currency($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp'], $this->field_config['cantitems']['symbol_mon']);
             nm_limpa_valor($this->cantitems, $this->field_config['cantitems']['symbol_dec'], $this->field_config['cantitems']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "retefuente")
      {
          if (!empty($this->field_config['retefuente']['symbol_dec']))
          {
             $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
             nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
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
      if ($Nome_Campo == "reteiva")
      {
          if (!empty($this->field_config['reteiva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
             nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "descuento")
      {
          if (!empty($this->field_config['descuento']['symbol_dec']))
          {
             $this->sc_remove_currency($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_mon']);
             nm_limpa_valor($this->descuento, $this->field_config['descuento']['symbol_dec'], $this->field_config['descuento']['symbol_grp']);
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
      if ($Nome_Campo == "iva")
      {
          if (!empty($this->field_config['iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
             nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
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
      if ($Nome_Campo == "valor_nota")
      {
          if (!empty($this->field_config['valor_nota']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp'], $this->field_config['valor_nota']['symbol_mon']);
             nm_limpa_valor($this->valor_nota, $this->field_config['valor_nota']['symbol_dec'], $this->field_config['valor_nota']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "idt")
      {
          nm_limpa_numero($this->idt, $this->field_config['idt']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "base")
      {
          if (!empty($this->field_config['base']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
             nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_sin_iva")
      {
          if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
             nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_bruto")
      {
          if (!empty($this->field_config['valor_bruto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp'], $this->field_config['valor_bruto']['symbol_mon']);
             nm_limpa_valor($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp']);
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
      if ($Nome_Campo == "base_con_iva")
      {
          if (!empty($this->field_config['base_con_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
             nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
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
      if ($Nome_Campo == "otros_dscto_excento")
      {
          if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
          {
             $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
             nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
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
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
      if ((!empty($this->fecha) && 'null' != $this->fecha) || (!empty($format_fields) && isset($format_fields['fecha'])))
      {
          nm_volta_data($this->fecha, $this->field_config['fecha']['date_format']) ; 
          nmgp_Form_Datas($this->fecha, $this->field_config['fecha']['date_format'], $this->field_config['fecha']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha || '' == $this->fecha)
      {
          $this->fecha = '';
      }
      if ('' !== $this->idtfaltante || (!empty($format_fields) && isset($format_fields['idtfaltante'])))
      {
          nmgp_Form_Num_Val($this->idtfaltante, $this->field_config['idtfaltante']['symbol_grp'], $this->field_config['idtfaltante']['symbol_dec'], "0", "S", $this->field_config['idtfaltante']['format_neg'], "", "", "-", $this->field_config['idtfaltante']['symbol_fmt']) ; 
      }
      if ('' !== $this->iddevolucion || (!empty($format_fields) && isset($format_fields['iddevolucion'])))
      {
          nmgp_Form_Num_Val($this->iddevolucion, $this->field_config['iddevolucion']['symbol_grp'], $this->field_config['iddevolucion']['symbol_dec'], "0", "S", $this->field_config['iddevolucion']['format_neg'], "", "", "-", $this->field_config['iddevolucion']['symbol_fmt']) ; 
      }
      if ('' !== $this->proveedor || (!empty($format_fields) && isset($format_fields['proveedor'])))
      {
          nmgp_Form_Num_Val($this->proveedor, $this->field_config['proveedor']['symbol_grp'], $this->field_config['proveedor']['symbol_dec'], "0", "S", $this->field_config['proveedor']['format_neg'], "", "", "-", $this->field_config['proveedor']['symbol_fmt']) ; 
      }
      if ('' !== $this->tipo_cuenta || (!empty($format_fields) && isset($format_fields['tipo_cuenta'])))
      {
          nmgp_Form_Num_Val($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp'], $this->field_config['tipo_cuenta']['symbol_dec'], "0", "S", $this->field_config['tipo_cuenta']['format_neg'], "", "", "-", $this->field_config['tipo_cuenta']['symbol_fmt']) ; 
      }
      if ((!empty($this->fechanotaprovee) && 'null' != $this->fechanotaprovee) || (!empty($format_fields) && isset($format_fields['fechanotaprovee'])))
      {
          nm_volta_data($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_format']) ; 
          nmgp_Form_Datas($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_format'], $this->field_config['fechanotaprovee']['date_sep']) ;  
      }
      elseif ('null' == $this->fechanotaprovee || '' == $this->fechanotaprovee)
      {
          $this->fechanotaprovee = '';
      }
      if ('' !== $this->cantitems || (!empty($format_fields) && isset($format_fields['cantitems'])))
      {
          nmgp_Form_Num_Val($this->cantitems, $this->field_config['cantitems']['symbol_grp'], $this->field_config['cantitems']['symbol_dec'], "2", "S", $this->field_config['cantitems']['format_neg'], "", "", "-", $this->field_config['cantitems']['symbol_fmt']) ; 
      }
      if ('' !== $this->estado || (!empty($format_fields) && isset($format_fields['estado'])))
      {
          nmgp_Form_Num_Val($this->estado, $this->field_config['estado']['symbol_grp'], $this->field_config['estado']['symbol_dec'], "0", "S", $this->field_config['estado']['format_neg'], "", "", "-", $this->field_config['estado']['symbol_fmt']) ; 
      }
      if ('' !== $this->retefuente || (!empty($format_fields) && isset($format_fields['retefuente'])))
      {
          nmgp_Form_Num_Val($this->retefuente, $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_dec'], "2", "S", $this->field_config['retefuente']['format_neg'], "", "", "-", $this->field_config['retefuente']['symbol_fmt']) ; 
      }
      if ('' !== $this->subtotal || (!empty($format_fields) && isset($format_fields['subtotal'])))
      {
          nmgp_Form_Num_Val($this->subtotal, $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_dec'], "2", "S", $this->field_config['subtotal']['format_neg'], "", "", "-", $this->field_config['subtotal']['symbol_fmt']) ; 
      }
      if ('' !== $this->reteiva || (!empty($format_fields) && isset($format_fields['reteiva'])))
      {
          nmgp_Form_Num_Val($this->reteiva, $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_dec'], "2", "S", $this->field_config['reteiva']['format_neg'], "", "", "-", $this->field_config['reteiva']['symbol_fmt']) ; 
      }
      if ('' !== $this->descuento || (!empty($format_fields) && isset($format_fields['descuento'])))
      {
          nmgp_Form_Num_Val($this->descuento, $this->field_config['descuento']['symbol_grp'], $this->field_config['descuento']['symbol_dec'], "2", "S", $this->field_config['descuento']['format_neg'], "", "", "-", $this->field_config['descuento']['symbol_fmt']) ; 
      }
      if ('' !== $this->reteica || (!empty($format_fields) && isset($format_fields['reteica'])))
      {
          nmgp_Form_Num_Val($this->reteica, $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_dec'], "2", "S", $this->field_config['reteica']['format_neg'], "", "", "-", $this->field_config['reteica']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva || (!empty($format_fields) && isset($format_fields['iva'])))
      {
          nmgp_Form_Num_Val($this->iva, $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_dec'], "2", "S", $this->field_config['iva']['format_neg'], "", "", "-", $this->field_config['iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->flete || (!empty($format_fields) && isset($format_fields['flete'])))
      {
          nmgp_Form_Num_Val($this->flete, $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_dec'], "2", "S", $this->field_config['flete']['format_neg'], "", "", "-", $this->field_config['flete']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_nota || (!empty($format_fields) && isset($format_fields['valor_nota'])))
      {
          nmgp_Form_Num_Val($this->valor_nota, $this->field_config['valor_nota']['symbol_grp'], $this->field_config['valor_nota']['symbol_dec'], "2", "S", $this->field_config['valor_nota']['format_neg'], "", "", "-", $this->field_config['valor_nota']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha']['date_format'];
      if ($this->fecha != "")  
      { 
          nm_conv_data($this->fecha, $this->field_config['fecha']['date_format']) ; 
          $this->fecha_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
      } 
      if ($this->fecha == "" && $use_null)  
      { 
          $this->fecha = "null" ; 
      } 
      $this->field_config['fecha']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechanotaprovee']['date_format'];
      if ($this->fechanotaprovee != "")  
      { 
          nm_conv_data($this->fechanotaprovee, $this->field_config['fechanotaprovee']['date_format']) ; 
          $this->fechanotaprovee_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechanotaprovee_hora = substr($this->fechanotaprovee_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechanotaprovee_hora = substr($this->fechanotaprovee_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechanotaprovee_hora = substr($this->fechanotaprovee_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechanotaprovee_hora = substr($this->fechanotaprovee_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechanotaprovee_hora = substr($this->fechanotaprovee_hora, 0, -4);
          }
      } 
      if ($this->fechanotaprovee == "" && $use_null)  
      { 
          $this->fechanotaprovee = "null" ; 
      } 
      $this->field_config['fechanotaprovee']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha();
          $this->ajax_return_values_concepto();
          $this->ajax_return_values_idtfaltante();
          $this->ajax_return_values_iddevolucion();
          $this->ajax_return_values_proveedor();
          $this->ajax_return_values_tipo_cuenta();
          $this->ajax_return_values_subcentro();
          $this->ajax_return_values_mov_dinamico();
          $this->ajax_return_values_factura();
          $this->ajax_return_values_fechanotaprovee();
          $this->ajax_return_values_nota();
          $this->ajax_return_values_observacion();
          $this->ajax_return_values_cantitems();
          $this->ajax_return_values_descripcion();
          $this->ajax_return_values_centrocosto();
          $this->ajax_return_values_serial();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_prefijo();
          $this->ajax_return_values_retefuente();
          $this->ajax_return_values_subtotal();
          $this->ajax_return_values_reteiva();
          $this->ajax_return_values_descuento();
          $this->ajax_return_values_reteica();
          $this->ajax_return_values_iva();
          $this->ajax_return_values_flete();
          $this->ajax_return_values_valor_nota();
          $this->ajax_return_values_v_letras();
          $this->ajax_return_values_detalle();
          $this->ajax_return_values_usuario();
          $this->ajax_return_values_documento();
          $this->ajax_return_values_idt();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['idt']['keyVal'] = form_notadebito_aux_mob_pack_protect_string($this->nmgp_dados_form['idt']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['foreign_key']['notacreditoid'] = $this->nmgp_dados_form['idt'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['where_filter'] = "notacreditoid = " . $this->nmgp_dados_form['idt'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['where_detal']  = "notacreditoid = " . $this->nmgp_dados_form['idt'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- fecha
   function ajax_return_values_fecha($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- concepto
   function ajax_return_values_concepto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("concepto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->concepto);
              $aLookup = array();
              $this->_tmp_lookup_concepto = $this->concepto;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array(); 
}
$aLookup[] = array(form_notadebito_aux_mob_pack_protect_string('') => form_notadebito_aux_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id, descripcion  FROM nota_credito_concepto  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'][] = $rs->fields[0];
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
          $sSelComp = "name=\"concepto\"";
          if (isset($this->NM_ajax_info['select_html']['concepto']) && !empty($this->NM_ajax_info['select_html']['concepto']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['concepto'];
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

                  if ($this->concepto == $sValue)
                  {
                      $this->_tmp_lookup_concepto = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['concepto'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['concepto']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['concepto']['valList'][$i] = form_notadebito_aux_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['concepto']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['concepto']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['concepto']['labList'] = $aLabel;
          }
   }

          //----- idtfaltante
   function ajax_return_values_idtfaltante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idtfaltante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idtfaltante);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['idtfaltante'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- iddevolucion
   function ajax_return_values_iddevolucion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iddevolucion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->iddevolucion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['iddevolucion'] = array(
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion,' ', razon_social) FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   if ('' != $this->proveedor && '' != $this->proveedor && '' != $this->proveedor && '' != $this->proveedor && '' != $this->proveedor && '' != $this->proveedor && '' != $this->proveedor)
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
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
          $val_output = isset($aLookup[0][form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_proveedor))]) ? $aLookup[0][form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_proveedor))] : "";
          $this->NM_ajax_info['fldList']['proveedor_autocomp'] = array(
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

if ($this->tipo_cuenta != "")
{ 
   $this->nm_clear_val("tipo_cuenta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tipo_cuenta");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id_t, tipo FROM tipo_cuenta WHERE (id_t=$this->tipo_cuenta) AND id_t = " . substr($this->Db->qstr($this->tipo_cuenta), 1, -1) . " ORDER BY tipo";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   if ('' != $this->tipo_cuenta)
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
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
} 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tipo_cuenta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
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
          $val_output = isset($aLookup[0][form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_tipo_cuenta))]) ? $aLookup[0][form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_tipo_cuenta))] : "";
          $this->NM_ajax_info['fldList']['tipo_cuenta_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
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
              $this->_tmp_lookup_subcentro = $this->subcentro;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array(); 
}
$aLookup[] = array(form_notadebito_aux_mob_pack_protect_string('') => form_notadebito_aux_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "select SCC.id, concat(SCC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SCC.id_sede),'CC')) FROM empresa_subcentrocosto as SCC";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
          $sSelComp = "name=\"subcentro\"";
          if (isset($this->NM_ajax_info['select_html']['subcentro']) && !empty($this->NM_ajax_info['select_html']['subcentro']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['subcentro'];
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

                  if ($this->subcentro == $sValue)
                  {
                      $this->_tmp_lookup_subcentro = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['subcentro'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['subcentro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['subcentro']['valList'][$i] = form_notadebito_aux_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['subcentro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['subcentro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['subcentro']['labList'] = $aLabel;
          }
   }

          //----- mov_dinamico
   function ajax_return_values_mov_dinamico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mov_dinamico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->mov_dinamico);
              $aLookup = array();
              $this->_tmp_lookup_mov_dinamico = $this->mov_dinamico;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array(); 
}
$aLookup[] = array(form_notadebito_aux_mob_pack_protect_string('') => form_notadebito_aux_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion)  FROM movimientos_form where (formulario=4) ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
          $sSelComp = "name=\"mov_dinamico\"";
          if (isset($this->NM_ajax_info['select_html']['mov_dinamico']) && !empty($this->NM_ajax_info['select_html']['mov_dinamico']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['mov_dinamico'];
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

                  if ($this->mov_dinamico == $sValue)
                  {
                      $this->_tmp_lookup_mov_dinamico = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['mov_dinamico'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['mov_dinamico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['mov_dinamico']['valList'][$i] = form_notadebito_aux_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['mov_dinamico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['mov_dinamico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['mov_dinamico']['labList'] = $aLabel;
          }
   }

          //----- factura
   function ajax_return_values_factura($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factura", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factura);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['factura'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fechanotaprovee
   function ajax_return_values_fechanotaprovee($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechanotaprovee", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechanotaprovee);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechanotaprovee'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- nota
   function ajax_return_values_nota($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nota", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nota);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nota'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- observacion
   function ajax_return_values_observacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cantitems
   function ajax_return_values_cantitems($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cantitems", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cantitems);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cantitems'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- descripcion
   function ajax_return_values_descripcion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descripcion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descripcion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descripcion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array(); 
}
$aLookup[] = array(form_notadebito_aux_mob_pack_protect_string('') => form_notadebito_aux_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  where idmatriz=" . $_SESSION['usr_empresa'] . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_notadebito_aux_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'][] = $rs->fields[0];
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
              $this->NM_ajax_info['fldList']['centrocosto']['valList'][$i] = form_notadebito_aux_mob_pack_protect_string($v);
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
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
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
               'type'    => 'label',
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
               'type'    => 'label',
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
               'type'    => 'label',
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
               'type'    => 'label',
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
               'type'    => 'label',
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
               'type'    => 'label',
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
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_nota
   function ajax_return_values_valor_nota($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_nota", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_nota);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_nota'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- v_letras
   function ajax_return_values_v_letras($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("v_letras", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->v_letras);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['v_letras'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalle
   function ajax_return_values_detalle($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle'] = array(
                       'row'    => '',
               'type'    => 'text',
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
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- documento
   function ajax_return_values_documento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("documento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->documento);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->documento, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_documento_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames'][$sTmpFile] = $this->documento;
              $tmp_file_documento = trim(NM_charset_to_utf8($this->documento));
              $tmp_icon_documento = '';
              if ('' != $tmp_file_documento)
              {
                  $tmp_icon_documento = $this->gera_icone($tmp_file_documento);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['documento'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('0', '" . $sTmpFile . "', 'form_notadebito_aux')\">" . $tmp_file_documento . "</a>",
               'docIcon' => $tmp_icon_documento,
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['documento_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- idt
   function ajax_return_values_idt($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idt", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idt);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['idt'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_concepto = $this->concepto;
    $original_descripcion = $this->descripcion;
    $original_estado = $this->estado;
    $original_iddevolucion = $this->iddevolucion;
    $original_idtfaltante = $this->idtfaltante;
    $original_mov_dinamico = $this->mov_dinamico;
    $original_prefijo = $this->prefijo;
    $original_proveedor = $this->proveedor;
    $original_serial = $this->serial;
    $original_subcentro = $this->subcentro;
    $original_tipo_cuenta = $this->tipo_cuenta;
}
if (!isset($this->sc_temp_sqlcc)) {$this->sc_temp_sqlcc = (isset($_SESSION['sqlcc'])) ? $_SESSION['sqlcc'] : "";}
if (!isset($this->sc_temp_sqlpref)) {$this->sc_temp_sqlpref = (isset($_SESSION['sqlpref'])) ? $_SESSION['sqlpref'] : "";}
  $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

$this->sc_field_readonly("subcentro", 'on');
$this->sc_field_readonly("proveedor", 'on');
$this->sc_field_readonly("tipo_cuenta", 'on');
$this->sc_field_readonly("mov_dinamico", 'on');



$this->nmgp_cmp_hidden["idtfaltante"] = "off"; $this->NM_ajax_info['fieldDisplay']['idtfaltante'] = 'off';
$this->nmgp_cmp_hidden["iddevolucion"] = "off"; $this->NM_ajax_info['fieldDisplay']['iddevolucion'] = 'off';


if ($this->concepto  == 1)     
{
    $this->nmgp_cmp_hidden["idtfaltante"] = "on"; $this->NM_ajax_info['fieldDisplay']['idtfaltante'] = 'on';
	$this->nmgp_cmp_hidden["iddevolucion"] = "off"; $this->NM_ajax_info['fieldDisplay']['iddevolucion'] = 'off';
}
if ($this->concepto  == 2) 
{
    $this->nmgp_cmp_hidden["idtfaltante"] = "off"; $this->NM_ajax_info['fieldDisplay']['idtfaltante'] = 'off';
	$this->nmgp_cmp_hidden["iddevolucion"] = "on"; $this->NM_ajax_info['fieldDisplay']['iddevolucion'] = 'on';
}

if ($this->estado  == 2) 
	{
		$this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes["fin"] = "off";;
	}
else
	{
		$this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes["fin"] = "on";;
	}

if(!empty($this->sc_temp_sqlpref)){
	$this->sc_field_readonly("prefijo", 'on');
}

$this->NM_ajax_info['buttonDisplay']['btn_fin'] = $this->nmgp_botoes["btn_fin"] = "off";;
$this->nmgp_cmp_hidden["descripcion"] = "off"; $this->NM_ajax_info['fieldDisplay']['descripcion'] = 'off';
$this->nmgp_cmp_hidden["serial"] = "off"; $this->NM_ajax_info['fieldDisplay']['serial'] = 'off';
$this->sc_field_readonly("estado", 'on');




if(empty($idnota )){
	if($this->sc_temp_sqlcc != ""){
		$this->sc_field_readonly("subcentro", 'on');
		$this->sc_field_readonly("sede", 'on');
	}
}


?>
<style>
#sc_fin_top {
    vertical-align: middle;
    display: inline-block;
    background: #7AEE63;
	text-shadow: none;
}

</style>
<?php
if (isset($this->sc_temp_sqlpref)) { $_SESSION['sqlpref'] = $this->sc_temp_sqlpref;}
if (isset($this->sc_temp_sqlcc)) { $_SESSION['sqlcc'] = $this->sc_temp_sqlcc;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_concepto != $this->concepto || (isset($bFlagRead_concepto) && $bFlagRead_concepto)))
    {
        $this->ajax_return_values_concepto(true);
    }
    if (($original_descripcion != $this->descripcion || (isset($bFlagRead_descripcion) && $bFlagRead_descripcion)))
    {
        $this->ajax_return_values_descripcion(true);
    }
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_iddevolucion != $this->iddevolucion || (isset($bFlagRead_iddevolucion) && $bFlagRead_iddevolucion)))
    {
        $this->ajax_return_values_iddevolucion(true);
    }
    if (($original_idtfaltante != $this->idtfaltante || (isset($bFlagRead_idtfaltante) && $bFlagRead_idtfaltante)))
    {
        $this->ajax_return_values_idtfaltante(true);
    }
    if (($original_mov_dinamico != $this->mov_dinamico || (isset($bFlagRead_mov_dinamico) && $bFlagRead_mov_dinamico)))
    {
        $this->ajax_return_values_mov_dinamico(true);
    }
    if (($original_prefijo != $this->prefijo || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo)))
    {
        $this->ajax_return_values_prefijo(true);
    }
    if (($original_proveedor != $this->proveedor || (isset($bFlagRead_proveedor) && $bFlagRead_proveedor)))
    {
        $this->ajax_return_values_proveedor(true);
    }
    if (($original_serial != $this->serial || (isset($bFlagRead_serial) && $bFlagRead_serial)))
    {
        $this->ajax_return_values_serial(true);
    }
    if (($original_subcentro != $this->subcentro || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro)))
    {
        $this->ajax_return_values_subcentro(true);
    }
    if (($original_tipo_cuenta != $this->tipo_cuenta || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta)))
    {
        $this->ajax_return_values_tipo_cuenta(true);
    }
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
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
      $this->cantitems = str_replace($sc_parm1, $sc_parm2, $this->cantitems); 
      $this->retefuente = str_replace($sc_parm1, $sc_parm2, $this->retefuente); 
      $this->subtotal = str_replace($sc_parm1, $sc_parm2, $this->subtotal); 
      $this->reteiva = str_replace($sc_parm1, $sc_parm2, $this->reteiva); 
      $this->descuento = str_replace($sc_parm1, $sc_parm2, $this->descuento); 
      $this->reteica = str_replace($sc_parm1, $sc_parm2, $this->reteica); 
      $this->iva = str_replace($sc_parm1, $sc_parm2, $this->iva); 
      $this->flete = str_replace($sc_parm1, $sc_parm2, $this->flete); 
      $this->valor_nota = str_replace($sc_parm1, $sc_parm2, $this->valor_nota); 
      $this->base = str_replace($sc_parm1, $sc_parm2, $this->base); 
      $this->base_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->base_sin_iva); 
      $this->valor_bruto = str_replace($sc_parm1, $sc_parm2, $this->valor_bruto); 
      $this->base_calculo = str_replace($sc_parm1, $sc_parm2, $this->base_calculo); 
      $this->base_con_iva = str_replace($sc_parm1, $sc_parm2, $this->base_con_iva); 
      $this->bruto_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->bruto_sin_iva); 
      $this->otros_dscto_excento = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_excento); 
      $this->otros_dscto_gravado = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_gravado); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->cantitems = "'" . $this->cantitems . "'";
      $this->retefuente = "'" . $this->retefuente . "'";
      $this->subtotal = "'" . $this->subtotal . "'";
      $this->reteiva = "'" . $this->reteiva . "'";
      $this->descuento = "'" . $this->descuento . "'";
      $this->reteica = "'" . $this->reteica . "'";
      $this->iva = "'" . $this->iva . "'";
      $this->flete = "'" . $this->flete . "'";
      $this->valor_nota = "'" . $this->valor_nota . "'";
      $this->base = "'" . $this->base . "'";
      $this->base_sin_iva = "'" . $this->base_sin_iva . "'";
      $this->valor_bruto = "'" . $this->valor_bruto . "'";
      $this->base_calculo = "'" . $this->base_calculo . "'";
      $this->base_con_iva = "'" . $this->base_con_iva . "'";
      $this->bruto_sin_iva = "'" . $this->bruto_sin_iva . "'";
      $this->otros_dscto_excento = "'" . $this->otros_dscto_excento . "'";
      $this->otros_dscto_gravado = "'" . $this->otros_dscto_gravado . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->cantitems = str_replace("'", "", $this->cantitems); 
      $this->retefuente = str_replace("'", "", $this->retefuente); 
      $this->subtotal = str_replace("'", "", $this->subtotal); 
      $this->reteiva = str_replace("'", "", $this->reteiva); 
      $this->descuento = str_replace("'", "", $this->descuento); 
      $this->reteica = str_replace("'", "", $this->reteica); 
      $this->iva = str_replace("'", "", $this->iva); 
      $this->flete = str_replace("'", "", $this->flete); 
      $this->valor_nota = str_replace("'", "", $this->valor_nota); 
      $this->base = str_replace("'", "", $this->base); 
      $this->base_sin_iva = str_replace("'", "", $this->base_sin_iva); 
      $this->valor_bruto = str_replace("'", "", $this->valor_bruto); 
      $this->base_calculo = str_replace("'", "", $this->base_calculo); 
      $this->base_con_iva = str_replace("'", "", $this->base_con_iva); 
      $this->bruto_sin_iva = str_replace("'", "", $this->bruto_sin_iva); 
      $this->otros_dscto_excento = str_replace("'", "", $this->otros_dscto_excento); 
      $this->otros_dscto_gravado = str_replace("'", "", $this->otros_dscto_gravado); 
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
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_concepto = $this->concepto;
    $original_estado = $this->estado;
    $original_flete = $this->flete;
    $original_iddevolucion = $this->iddevolucion;
    $original_idtfaltante = $this->idtfaltante;
    $original_retefuente = $this->retefuente;
    $original_reteica = $this->reteica;
    $original_reteiva = $this->reteiva;
    $original_subcentro = $this->subcentro;
    $original_v_letras = $this->v_letras;
    $original_valor_nota = $this->valor_nota;
}
  $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

if(($this->concepto ==1) and ($this->idtfaltante  == NULL))
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El concepto seleccionado es Faltante, y el campo Inconsistencia Faltante  está vacio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El concepto seleccionado es Faltante, y el campo Inconsistencia Faltante  está vacio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

if(($this->concepto ==2) and ($this->iddevolucion  == NULL))
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El concepto seleccionado es Devolución, y el campo Devolución está vacio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El concepto seleccionado es Devolución, y el campo Devolución está vacio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	

if($this->iddevolucion  <> NULL){
	
	 
      $nm_select = "select a.articulos,a.cantidad,a.vr_unit,0,(select g.grupo from articulo as g where 									g.idarticulo=a.articulos),a.id from devolucion_proveedor_detalle as a where a.detalle_envio=$this->iddevolucion  and  a.bandera=2 and 		sub_centro =$this->subcentro "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->detdev = array();
     if ($this->iddevolucion != "" && $this->subcentro != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->detdev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detdev = false;
          $this->detdev_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
	if(empty ($this->detdev ))
		{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "La devolución con el subcentro escogido no tiene elementos por favor verificar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "La devolución con el subcentro escogido no tiene elementos por favor verificar";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}	

$this->valor_nota =$this->valor_nota +$this->flete -$this->retefuente -$this->reteiva -$this->reteica ;

$this->v_letras =$this->numtoletras($this->valor_nota );	

$this->estado =1;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_concepto != $this->concepto || (isset($bFlagRead_concepto) && $bFlagRead_concepto)))
    {
        $this->ajax_return_values_concepto(true);
    }
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_flete != $this->flete || (isset($bFlagRead_flete) && $bFlagRead_flete)))
    {
        $this->ajax_return_values_flete(true);
    }
    if (($original_iddevolucion != $this->iddevolucion || (isset($bFlagRead_iddevolucion) && $bFlagRead_iddevolucion)))
    {
        $this->ajax_return_values_iddevolucion(true);
    }
    if (($original_idtfaltante != $this->idtfaltante || (isset($bFlagRead_idtfaltante) && $bFlagRead_idtfaltante)))
    {
        $this->ajax_return_values_idtfaltante(true);
    }
    if (($original_retefuente != $this->retefuente || (isset($bFlagRead_retefuente) && $bFlagRead_retefuente)))
    {
        $this->ajax_return_values_retefuente(true);
    }
    if (($original_reteica != $this->reteica || (isset($bFlagRead_reteica) && $bFlagRead_reteica)))
    {
        $this->ajax_return_values_reteica(true);
    }
    if (($original_reteiva != $this->reteiva || (isset($bFlagRead_reteiva) && $bFlagRead_reteiva)))
    {
        $this->ajax_return_values_reteiva(true);
    }
    if (($original_subcentro != $this->subcentro || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro)))
    {
        $this->ajax_return_values_subcentro(true);
    }
    if (($original_v_letras != $this->v_letras || (isset($bFlagRead_v_letras) && $bFlagRead_v_letras)))
    {
        $this->ajax_return_values_v_letras(true);
    }
    if (($original_valor_nota != $this->valor_nota || (isset($bFlagRead_valor_nota) && $bFlagRead_valor_nota)))
    {
        $this->ajax_return_values_valor_nota(true);
    }
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
    $original_flete = $this->flete;
    $original_v_letras = $this->v_letras;
    $original_valor_nota = $this->valor_nota;
}
  $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

if($this->estado ==2)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Nota ya se encuentra Finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Nota ya se encuentra Finalizada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}


 
      $nm_select = "select flete from notacredito where idt=$this->idt "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idt != "")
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

$flete_tmp=$this->ds[0][0];

$operacion=$this->valor_nota -$flete_tmp;

$this->valor_nota =$operacion+$this->flete ;

$this->v_letras =$this->numtoletras($this->valor_nota );
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_flete != $this->flete || (isset($bFlagRead_flete) && $bFlagRead_flete)))
    {
        $this->ajax_return_values_flete(true);
    }
    if (($original_v_letras != $this->v_letras || (isset($bFlagRead_v_letras) && $bFlagRead_v_letras)))
    {
        $this->ajax_return_values_v_letras(true);
    }
    if (($original_valor_nota != $this->valor_nota || (isset($bFlagRead_valor_nota) && $bFlagRead_valor_nota)))
    {
        $this->ajax_return_values_valor_nota(true);
    }
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
}
  if($this->estado ==2)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede eliminar, nota se encuentra finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede eliminar, nota se encuentra finalizada";
 }
;
	    if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
      $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
              /* notacredito_detalle */
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      {
          $sc_cmd_dependency = "DELETE FROM notacredito_detalle WHERE notacreditoid = " . $this->idt ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      {
          $sc_cmd_dependency = "DELETE FROM notacredito_detalle WHERE notacreditoid = " . $this->idt ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      {
          $sc_cmd_dependency = "DELETE FROM notacredito_detalle WHERE notacreditoid = " . $this->idt ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      {
          $sc_cmd_dependency = "DELETE FROM notacredito_detalle WHERE notacreditoid = " . $this->idt ;
      }
      else
      {
          $sc_cmd_dependency = "DELETE FROM notacredito_detalle WHERE notacreditoid = " . $this->idt ;
      }
      
     $nm_select = $sc_cmd_dependency; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['fecha'] = $this->fecha;
      $NM_val_form['concepto'] = $this->concepto;
      $NM_val_form['idtfaltante'] = $this->idtfaltante;
      $NM_val_form['iddevolucion'] = $this->iddevolucion;
      $NM_val_form['proveedor'] = $this->proveedor;
      $NM_val_form['tipo_cuenta'] = $this->tipo_cuenta;
      $NM_val_form['subcentro'] = $this->subcentro;
      $NM_val_form['mov_dinamico'] = $this->mov_dinamico;
      $NM_val_form['factura'] = $this->factura;
      $NM_val_form['fechanotaprovee'] = $this->fechanotaprovee;
      $NM_val_form['nota'] = $this->nota;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['cantitems'] = $this->cantitems;
      $NM_val_form['descripcion'] = $this->descripcion;
      $NM_val_form['centrocosto'] = $this->centrocosto;
      $NM_val_form['serial'] = $this->serial;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['prefijo'] = $this->prefijo;
      $NM_val_form['retefuente'] = $this->retefuente;
      $NM_val_form['subtotal'] = $this->subtotal;
      $NM_val_form['reteiva'] = $this->reteiva;
      $NM_val_form['descuento'] = $this->descuento;
      $NM_val_form['reteica'] = $this->reteica;
      $NM_val_form['iva'] = $this->iva;
      $NM_val_form['flete'] = $this->flete;
      $NM_val_form['valor_nota'] = $this->valor_nota;
      $NM_val_form['v_letras'] = $this->v_letras;
      $NM_val_form['detalle'] = $this->detalle;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['documento'] = $this->documento;
      $NM_val_form['idt'] = $this->idt;
      $NM_val_form['base'] = $this->base;
      $NM_val_form['base_sin_iva'] = $this->base_sin_iva;
      $NM_val_form['valor_bruto'] = $this->valor_bruto;
      $NM_val_form['base_calculo'] = $this->base_calculo;
      $NM_val_form['base_con_iva'] = $this->base_con_iva;
      $NM_val_form['bruto_sin_iva'] = $this->bruto_sin_iva;
      $NM_val_form['otros_dscto_excento'] = $this->otros_dscto_excento;
      $NM_val_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
      if ($this->idt == "")  
      { 
          $this->idt = 0;
      } 
      if ($this->concepto == "")  
      { 
          $this->concepto = 0;
          $this->sc_force_zero[] = 'concepto';
      } 
      if ($this->proveedor == "")  
      { 
          $this->proveedor = 0;
          $this->sc_force_zero[] = 'proveedor';
      } 
      if ($this->valor_nota == "")  
      { 
          $this->valor_nota = 0;
          $this->sc_force_zero[] = 'valor_nota';
      } 
      if ($this->idtfaltante == "")  
      { 
          $this->idtfaltante = 0;
          $this->sc_force_zero[] = 'idtfaltante';
      } 
      if ($this->reteica == "")  
      { 
          $this->reteica = 0;
          $this->sc_force_zero[] = 'reteica';
      } 
      if ($this->reteiva == "")  
      { 
          $this->reteiva = 0;
          $this->sc_force_zero[] = 'reteiva';
      } 
      if ($this->retefuente == "")  
      { 
          $this->retefuente = 0;
          $this->sc_force_zero[] = 'retefuente';
      } 
      if ($this->flete == "")  
      { 
          $this->flete = 0;
          $this->sc_force_zero[] = 'flete';
      } 
      if ($this->iva == "")  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if ($this->descuento == "")  
      { 
          $this->descuento = 0;
          $this->sc_force_zero[] = 'descuento';
      } 
      if ($this->base == "")  
      { 
          $this->base = 0;
          $this->sc_force_zero[] = 'base';
      } 
      if ($this->base_sin_iva == "")  
      { 
          $this->base_sin_iva = 0;
          $this->sc_force_zero[] = 'base_sin_iva';
      } 
      if ($this->tipo_cuenta == "")  
      { 
          $this->tipo_cuenta = 0;
          $this->sc_force_zero[] = 'tipo_cuenta';
      } 
      if ($this->subtotal == "")  
      { 
          $this->subtotal = 0;
          $this->sc_force_zero[] = 'subtotal';
      } 
      if ($this->centrocosto == "")  
      { 
          $this->centrocosto = 0;
          $this->sc_force_zero[] = 'centrocosto';
      } 
      if ($this->cantitems == "")  
      { 
          $this->cantitems = 0;
          $this->sc_force_zero[] = 'cantitems';
      } 
      if ($this->valor_bruto == "")  
      { 
          $this->valor_bruto = 0;
          $this->sc_force_zero[] = 'valor_bruto';
      } 
      if ($this->base_calculo == "")  
      { 
          $this->base_calculo = 0;
          $this->sc_force_zero[] = 'base_calculo';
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
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->subcentro == "")  
      { 
          $this->subcentro = 0;
          $this->sc_force_zero[] = 'subcentro';
      } 
      if ($this->iddevolucion == "")  
      { 
          $this->iddevolucion = 0;
          $this->sc_force_zero[] = 'iddevolucion';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",") 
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
          $this->nota_before_qstr = $this->nota;
          $this->nota = substr($this->Db->qstr($this->nota), 1, -1); 
          if ($this->nota == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nota = "null"; 
              $NM_val_null[] = "nota";
          } 
          $this->factura_before_qstr = $this->factura;
          $this->factura = substr($this->Db->qstr($this->factura), 1, -1); 
          if ($this->factura == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->factura = "null"; 
              $NM_val_null[] = "factura";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          if ($this->fechanotaprovee == "")  
          { 
              $this->fechanotaprovee = "null"; 
              $NM_val_null[] = "fechanotaprovee";
          } 
          $this->documento_original_filename = $this->documento; 
          $this->documento_before_qstr = $this->documento;
          $this->documento = substr($this->Db->qstr($this->documento), 1, -1); 
          if ($this->documento == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->documento = "null"; 
              $NM_val_null[] = "documento";
          } 
          $this->v_letras_before_qstr = $this->v_letras;
          $this->v_letras = substr($this->Db->qstr($this->v_letras), 1, -1); 
          if ($this->v_letras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->v_letras = "null"; 
              $NM_val_null[] = "v_letras";
          } 
          $this->prefijo_before_qstr = $this->prefijo;
          $this->prefijo = substr($this->Db->qstr($this->prefijo), 1, -1); 
          if ($this->prefijo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->prefijo = "null"; 
              $NM_val_null[] = "prefijo";
          } 
          $this->descripcion_before_qstr = $this->descripcion;
          $this->descripcion = substr($this->Db->qstr($this->descripcion), 1, -1); 
          if ($this->descripcion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion = "null"; 
              $NM_val_null[] = "descripcion";
          } 
          $this->mov_dinamico_before_qstr = $this->mov_dinamico;
          $this->mov_dinamico = substr($this->Db->qstr($this->mov_dinamico), 1, -1); 
          if ($this->mov_dinamico == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->mov_dinamico = "null"; 
              $NM_val_null[] = "mov_dinamico";
          } 
          $this->serial_before_qstr = $this->serial;
          $this->serial = substr($this->Db->qstr($this->serial), 1, -1); 
          if ($this->serial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->serial = "null"; 
              $NM_val_null[] = "serial";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->detalle_before_qstr = $this->detalle;
          $this->detalle = substr($this->Db->qstr($this->detalle), 1, -1); 
          if ($this->detalle == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle = "null"; 
              $NM_val_null[] = "detalle";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_notadebito_aux_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = #$this->fecha#, nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = #$this->fechanotaprovee#, reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = EXTEND('$this->fecha', YEAR TO DAY), nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = EXTEND('$this->fechanotaprovee', YEAR TO DAY), reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", nota = '$this->nota', factura = '$this->factura', concepto = $this->concepto, observacion = '$this->observacion', proveedor = $this->proveedor, valor_nota = $this->valor_nota, idtfaltante = $this->idtfaltante, fechanotaprovee = " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", reteica = $this->reteica, reteiva = $this->reteiva, retefuente = $this->retefuente, flete = $this->flete, iva = $this->iva, descuento = $this->descuento, tipo_cuenta = $this->tipo_cuenta, subtotal = $this->subtotal, centrocosto = $this->centrocosto, cantitems = $this->cantitems, v_letras = '$this->v_letras', estado = $this->estado, subcentro = $this->subcentro, prefijo = '$this->prefijo', descripcion = '$this->descripcion', mov_dinamico = '$this->mov_dinamico', serial = '$this->serial', usuario = '$this->usuario', iddevolucion = $this->iddevolucion";  
              } 
              if (isset($NM_val_form['base']) && $NM_val_form['base'] != $this->nmgp_dados_select['base']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " base = $this->base"; 
                  $comando_oracle        .= " base = $this->base"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['base_sin_iva']) && $NM_val_form['base_sin_iva'] != $this->nmgp_dados_select['base_sin_iva']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " base_sin_iva = $this->base_sin_iva"; 
                  $comando_oracle        .= " base_sin_iva = $this->base_sin_iva"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['valor_bruto']) && $NM_val_form['valor_bruto'] != $this->nmgp_dados_select['valor_bruto']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " valor_bruto = $this->valor_bruto"; 
                  $comando_oracle        .= " valor_bruto = $this->valor_bruto"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['base_calculo']) && $NM_val_form['base_calculo'] != $this->nmgp_dados_select['base_calculo']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " base_calculo = $this->base_calculo"; 
                  $comando_oracle        .= " base_calculo = $this->base_calculo"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['base_con_iva']) && $NM_val_form['base_con_iva'] != $this->nmgp_dados_select['base_con_iva']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " base_con_iva = $this->base_con_iva"; 
                  $comando_oracle        .= " base_con_iva = $this->base_con_iva"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['bruto_sin_iva']) && $NM_val_form['bruto_sin_iva'] != $this->nmgp_dados_select['bruto_sin_iva']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " bruto_sin_iva = $this->bruto_sin_iva"; 
                  $comando_oracle        .= " bruto_sin_iva = $this->bruto_sin_iva"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['otros_dscto_excento']) && $NM_val_form['otros_dscto_excento'] != $this->nmgp_dados_select['otros_dscto_excento']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " otros_dscto_excento = $this->otros_dscto_excento"; 
                  $comando_oracle        .= " otros_dscto_excento = $this->otros_dscto_excento"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['otros_dscto_gravado']) && $NM_val_form['otros_dscto_gravado'] != $this->nmgp_dados_select['otros_dscto_gravado']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " otros_dscto_gravado = $this->otros_dscto_gravado"; 
                  $comando_oracle        .= " otros_dscto_gravado = $this->otros_dscto_gravado"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $temp_cmd_sql = "";
              if ($this->documento_limpa == "S") 
              { 
                  $sDirErase     = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['documento']);
                  if ($this->documento != "null") 
                  { 
                      $this->documento = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", documento = '" . $this->documento . "'"; 
                      $comando_oracle .= ", documento = '" . $this->documento . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " documento = '" . $this->documento . "'"; 
                     $comando_oracle .= " documento = '" . $this->documento . "'"; 
                     $SC_ex_upd_or = true; 
                     $SC_ex_update = true; 
                  } 
                  $this->documento = "";
              } 
              else 
              { 
                  if ($this->documento != "none" && $this->documento != "") 
                  { 
                      $NM_conteudo =  $this->documento;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", documento = '$NM_conteudo'" ; 
                          $comando_oracle .= ", documento = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " documento = '$NM_conteudo'" ; 
                          $comando_oracle .= " documento = '$NM_conteudo'" ; 
                          $SC_ex_upd_or = true; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "documento";
                  }
              } 
              if (!empty($temp_cmd_sql)) 
              { 
                  $comando .= $temp_cmd_sql;
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE idt = $this->idt ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE idt = $this->idt ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE idt = $this->idt ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE idt = $this->idt ";  
              }  
              else  
              {
                  $comando .= " WHERE idt = $this->idt ";  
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
                                  form_notadebito_aux_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->documento_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['documento_salva'] = array(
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
          $this->nota = $this->nota_before_qstr;
          $this->factura = $this->factura_before_qstr;
          $this->observacion = $this->observacion_before_qstr;
          $this->documento = $this->documento_before_qstr;
          $this->v_letras = $this->v_letras_before_qstr;
          $this->prefijo = $this->prefijo_before_qstr;
          $this->descripcion = $this->descripcion_before_qstr;
          $this->mov_dinamico = $this->mov_dinamico_before_qstr;
          $this->serial = $this->serial_before_qstr;
          $this->usuario = $this->usuario_before_qstr;
          $this->detalle = $this->detalle_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['idt'])) { $this->idt = $NM_val_form['idt']; }
              elseif (isset($this->idt)) { $this->nm_limpa_alfa($this->idt); }
              if     (isset($NM_val_form) && isset($NM_val_form['nota'])) { $this->nota = $NM_val_form['nota']; }
              elseif (isset($this->nota)) { $this->nm_limpa_alfa($this->nota); }
              if     (isset($NM_val_form) && isset($NM_val_form['factura'])) { $this->factura = $NM_val_form['factura']; }
              elseif (isset($this->factura)) { $this->nm_limpa_alfa($this->factura); }
              if     (isset($NM_val_form) && isset($NM_val_form['concepto'])) { $this->concepto = $NM_val_form['concepto']; }
              elseif (isset($this->concepto)) { $this->nm_limpa_alfa($this->concepto); }
              if     (isset($NM_val_form) && isset($NM_val_form['observacion'])) { $this->observacion = $NM_val_form['observacion']; }
              elseif (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['proveedor'])) { $this->proveedor = $NM_val_form['proveedor']; }
              elseif (isset($this->proveedor)) { $this->nm_limpa_alfa($this->proveedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_nota'])) { $this->valor_nota = $NM_val_form['valor_nota']; }
              elseif (isset($this->valor_nota)) { $this->nm_limpa_alfa($this->valor_nota); }
              if     (isset($NM_val_form) && isset($NM_val_form['idtfaltante'])) { $this->idtfaltante = $NM_val_form['idtfaltante']; }
              elseif (isset($this->idtfaltante)) { $this->nm_limpa_alfa($this->idtfaltante); }
              if     (isset($NM_val_form) && isset($NM_val_form['reteica'])) { $this->reteica = $NM_val_form['reteica']; }
              elseif (isset($this->reteica)) { $this->nm_limpa_alfa($this->reteica); }
              if     (isset($NM_val_form) && isset($NM_val_form['reteiva'])) { $this->reteiva = $NM_val_form['reteiva']; }
              elseif (isset($this->reteiva)) { $this->nm_limpa_alfa($this->reteiva); }
              if     (isset($NM_val_form) && isset($NM_val_form['retefuente'])) { $this->retefuente = $NM_val_form['retefuente']; }
              elseif (isset($this->retefuente)) { $this->nm_limpa_alfa($this->retefuente); }
              if     (isset($NM_val_form) && isset($NM_val_form['flete'])) { $this->flete = $NM_val_form['flete']; }
              elseif (isset($this->flete)) { $this->nm_limpa_alfa($this->flete); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva'])) { $this->iva = $NM_val_form['iva']; }
              elseif (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['descuento'])) { $this->descuento = $NM_val_form['descuento']; }
              elseif (isset($this->descuento)) { $this->nm_limpa_alfa($this->descuento); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta'])) { $this->tipo_cuenta = $NM_val_form['tipo_cuenta']; }
              elseif (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['subtotal'])) { $this->subtotal = $NM_val_form['subtotal']; }
              elseif (isset($this->subtotal)) { $this->nm_limpa_alfa($this->subtotal); }
              if     (isset($NM_val_form) && isset($NM_val_form['centrocosto'])) { $this->centrocosto = $NM_val_form['centrocosto']; }
              elseif (isset($this->centrocosto)) { $this->nm_limpa_alfa($this->centrocosto); }
              if     (isset($NM_val_form) && isset($NM_val_form['cantitems'])) { $this->cantitems = $NM_val_form['cantitems']; }
              elseif (isset($this->cantitems)) { $this->nm_limpa_alfa($this->cantitems); }
              if     (isset($NM_val_form) && isset($NM_val_form['v_letras'])) { $this->v_letras = $NM_val_form['v_letras']; }
              elseif (isset($this->v_letras)) { $this->nm_limpa_alfa($this->v_letras); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['subcentro'])) { $this->subcentro = $NM_val_form['subcentro']; }
              elseif (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }
              if     (isset($NM_val_form) && isset($NM_val_form['prefijo'])) { $this->prefijo = $NM_val_form['prefijo']; }
              elseif (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion'])) { $this->descripcion = $NM_val_form['descripcion']; }
              elseif (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
              if     (isset($NM_val_form) && isset($NM_val_form['mov_dinamico'])) { $this->mov_dinamico = $NM_val_form['mov_dinamico']; }
              elseif (isset($this->mov_dinamico)) { $this->nm_limpa_alfa($this->mov_dinamico); }
              if     (isset($NM_val_form) && isset($NM_val_form['serial'])) { $this->serial = $NM_val_form['serial']; }
              elseif (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
              if     (isset($NM_val_form) && isset($NM_val_form['usuario'])) { $this->usuario = $NM_val_form['usuario']; }
              elseif (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
              if     (isset($NM_val_form) && isset($NM_val_form['iddevolucion'])) { $this->iddevolucion = $NM_val_form['iddevolucion']; }
              elseif (isset($this->iddevolucion)) { $this->nm_limpa_alfa($this->iddevolucion); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle'])) { $this->detalle = $NM_val_form['detalle']; }
              elseif (isset($this->detalle)) { $this->nm_limpa_alfa($this->detalle); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $bChange_documento = false;
              if (isset($this->documento_original_filename) && '' != $this->documento_original_filename && $this->documento_original_filename != $this->documento)
              {
                  $sTmpOrig_documento = $this->documento;
                  $this->documento    = $this->documento_original_filename;
                  $bChange_documento  = true;
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha', 'concepto', 'idtfaltante', 'iddevolucion', 'proveedor', 'tipo_cuenta', 'subcentro', 'mov_dinamico', 'factura', 'fechanotaprovee', 'nota', 'observacion', 'cantitems', 'descripcion', 'centrocosto', 'serial', 'estado', 'prefijo', 'retefuente', 'subtotal', 'reteiva', 'descuento', 'reteica', 'iva', 'flete', 'valor_nota', 'v_letras', 'detalle', 'usuario', 'documento'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if ($bChange_documento)
              {
                  $this->documento                   = $sTmpOrig_documento;
                  $this->documento_original_filename = '';
              }

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "idt, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_notadebito_aux_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->documento_scfile_name, $dir_file, "documento");
              if (trim($this->documento_scfile_name) != $_test_file)
              {
                  $this->documento_scfile_name = $_test_file;
                  $this->documento = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (#$this->fecha#, '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, #$this->fechanotaprovee#, '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "EXTEND('$this->fecha', YEAR TO DAY), '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, EXTEND('$this->fechanotaprovee', YEAR TO DAY), '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", '$this->nota', '$this->factura', $this->concepto, '$this->observacion', $this->proveedor, $this->valor_nota, $this->idtfaltante, " . $this->Ini->date_delim . $this->fechanotaprovee . $this->Ini->date_delim1 . ", '$this->documento', $this->reteica, $this->reteiva, $this->retefuente, $this->flete, $this->iva, $this->descuento, $this->base, $this->base_sin_iva, $this->tipo_cuenta, $this->subtotal, $this->centrocosto, $this->cantitems, '$this->v_letras', $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->estado, $this->subcentro, '$this->prefijo', '$this->descripcion', '$this->mov_dinamico', '$this->serial', '$this->usuario', $this->iddevolucion)"; 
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
                              form_notadebito_aux_mob_pack_ajax_response();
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
                          form_notadebito_aux_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->idt =  $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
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
                  $this->idt = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']);
              }

              $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_doc))  
              { 
                  $arq_documento = fopen($this->SC_DOC_documento, "r") ; 
                  $reg_documento = fread($arq_documento, filesize($this->SC_DOC_documento)) ; 
                  fclose($arq_documento) ;  
                  $arq_documento = fopen($dir_doc . trim($this->documento_scfile_name), "w") ; 
                  fwrite($arq_documento, $reg_documento) ;  
                  fclose($arq_documento) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['fin'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->idt = substr($this->Db->qstr($this->idt), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "notacreditoid = " . $this->idt . "";
              $this->form_notadebito_detalle_mob->ini_controle();
              if ($this->form_notadebito_detalle_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idt = $this->idt "); 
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
                          form_notadebito_aux_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
                  $sDirErase     = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['documento']);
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
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_iddevolucion = $this->iddevolucion;
    $original_idtfaltante = $this->idtfaltante;
    $original_subcentro = $this->subcentro;
}
  $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

$this->NM_ajax_info['buttonDisplay']['new'] = $this->nmgp_botoes["new"] = "off";;

if($this->idtfaltante  <> NULL){

	 
      $nm_select = "select a.articulo,a.cantidad,(select c.valor from _tmp_detalle_orden_compra as c where c.articulo=a.articulo and 		c.id=idcau),(select (round((f.dscto/f.recibida),2)*a.cantidad) from _tmp_detalle_orden_compra as f where f.articulo=a.articulo and 		f.id=idcau),(select g.grupo from articulo as g where g.idarticulo=a.articulo),a.id_incons_det from inconsistencias_detalles as a 		where a.inconsistencia_maestro=$this->idtfaltante  and a.tipo_incon=1 and a.bandera=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->det = array();
     if ($this->idtfaltante != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->det[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->det = false;
          $this->det_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
	$this->insertar_detalle($this->det );
	
	$this->actualiza_nota_maestro();
	
	}


if($this->iddevolucion  <> NULL){
	
	 
      $nm_select = "select b.articulos,b.cantidad,b.vr_unit,(b.cantidad-b.cantidad),
	(select g.grupo from articulo g where g.idarticulo=b.articulos), id from devolucion_proveedor_detalle  as b 
	where b.detalle_envio=$this->iddevolucion  and b.bandera=2 and b.sub_centro =$this->subcentro  and contabilidad<>8"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dev_pro = array();
     if ($this->iddevolucion != "" && $this->subcentro != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dev_pro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dev_pro = false;
          $this->dev_pro_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
		
		
	$this->insertar_detalle($this->dev_pro );
	
	$this->actualiza_nota_maestro();
	
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_iddevolucion != $this->iddevolucion || (isset($bFlagRead_iddevolucion) && $bFlagRead_iddevolucion)))
    {
        $this->ajax_return_values_iddevolucion(true);
    }
    if (($original_idtfaltante != $this->idtfaltante || (isset($bFlagRead_idtfaltante) && $bFlagRead_idtfaltante)))
    {
        $this->ajax_return_values_idtfaltante(true);
    }
    if (($original_subcentro != $this->subcentro || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro)))
    {
        $this->ajax_return_values_subcentro(true);
    }
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['parms'] = "idt?#?$this->idt?@?"; 
      }
      $this->nmgp_dados_form['documento'] = ""; 
      $this->documento_limpa = ""; 
      $this->documento_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->idt = substr($this->Db->qstr($this->idt), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'] . ")";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT idt, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, str_replace (convert(char(10),fechanotaprovee,102), '.', '-') + ' ' + convert(char(8),fechanotaprovee,20), documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT idt, convert(char(23),fecha,121), nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, convert(char(23),fechanotaprovee,121), documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT idt, fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT idt, EXTEND(fecha, YEAR TO DAY), nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, EXTEND(fechanotaprovee, YEAR TO DAY), documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT idt, fecha, nota, factura, concepto, observacion, proveedor, valor_nota, idtfaltante, fechanotaprovee, documento, reteica, reteiva, retefuente, flete, iva, descuento, base, base_sin_iva, tipo_cuenta, subtotal, centrocosto, cantitems, v_letras, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, estado, subcentro, prefijo, descripcion, mov_dinamico, serial, usuario, iddevolucion from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "idt=" . $_SESSION['idnot'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "idt = $this->idt"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "idt = $this->idt"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "idt = $this->idt"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "idt = $this->idt"; 
                  }  
                  else  
                  {
                     $aWhere[] = "idt = $this->idt"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "idt";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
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
              $this->idt = $rs->fields[0] ; 
              $this->nmgp_dados_select['idt'] = $this->idt;
              $this->fecha = $rs->fields[1] ; 
              $this->nmgp_dados_select['fecha'] = $this->fecha;
              $this->nota = $rs->fields[2] ; 
              $this->nmgp_dados_select['nota'] = $this->nota;
              $this->factura = $rs->fields[3] ; 
              $this->nmgp_dados_select['factura'] = $this->factura;
              $this->concepto = $rs->fields[4] ; 
              $this->nmgp_dados_select['concepto'] = $this->concepto;
              $this->observacion = $rs->fields[5] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->proveedor = $rs->fields[6] ; 
              $this->nmgp_dados_select['proveedor'] = $this->proveedor;
              $this->valor_nota = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['valor_nota'] = $this->valor_nota;
              $this->idtfaltante = $rs->fields[8] ; 
              $this->nmgp_dados_select['idtfaltante'] = $this->idtfaltante;
              $this->fechanotaprovee = $rs->fields[9] ; 
              $this->nmgp_dados_select['fechanotaprovee'] = $this->fechanotaprovee;
              $this->documento = $rs->fields[10] ; 
              $this->nmgp_dados_select['documento'] = $this->documento;
              $this->reteica = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['reteica'] = $this->reteica;
              $this->reteiva = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['reteiva'] = $this->reteiva;
              $this->retefuente = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['retefuente'] = $this->retefuente;
              $this->flete = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['flete'] = $this->flete;
              $this->iva = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['iva'] = $this->iva;
              $this->descuento = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['descuento'] = $this->descuento;
              $this->base = trim($rs->fields[17]) ; 
              $this->nmgp_dados_select['base'] = $this->base;
              $this->base_sin_iva = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['base_sin_iva'] = $this->base_sin_iva;
              $this->tipo_cuenta = $rs->fields[19] ; 
              $this->nmgp_dados_select['tipo_cuenta'] = $this->tipo_cuenta;
              $this->subtotal = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['subtotal'] = $this->subtotal;
              $this->centrocosto = $rs->fields[21] ; 
              $this->nmgp_dados_select['centrocosto'] = $this->centrocosto;
              $this->cantitems = trim($rs->fields[22]) ; 
              $this->nmgp_dados_select['cantitems'] = $this->cantitems;
              $this->v_letras = $rs->fields[23] ; 
              $this->nmgp_dados_select['v_letras'] = $this->v_letras;
              $this->valor_bruto = trim($rs->fields[24]) ; 
              $this->nmgp_dados_select['valor_bruto'] = $this->valor_bruto;
              $this->base_calculo = trim($rs->fields[25]) ; 
              $this->nmgp_dados_select['base_calculo'] = $this->base_calculo;
              $this->base_con_iva = trim($rs->fields[26]) ; 
              $this->nmgp_dados_select['base_con_iva'] = $this->base_con_iva;
              $this->bruto_sin_iva = trim($rs->fields[27]) ; 
              $this->nmgp_dados_select['bruto_sin_iva'] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = trim($rs->fields[28]) ; 
              $this->nmgp_dados_select['otros_dscto_excento'] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = trim($rs->fields[29]) ; 
              $this->nmgp_dados_select['otros_dscto_gravado'] = $this->otros_dscto_gravado;
              $this->estado = $rs->fields[30] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->subcentro = $rs->fields[31] ; 
              $this->nmgp_dados_select['subcentro'] = $this->subcentro;
              $this->prefijo = $rs->fields[32] ; 
              $this->nmgp_dados_select['prefijo'] = $this->prefijo;
              $this->descripcion = $rs->fields[33] ; 
              $this->nmgp_dados_select['descripcion'] = $this->descripcion;
              $this->mov_dinamico = $rs->fields[34] ; 
              $this->nmgp_dados_select['mov_dinamico'] = $this->mov_dinamico;
              $this->serial = $rs->fields[35] ; 
              $this->nmgp_dados_select['serial'] = $this->serial;
              $this->usuario = $rs->fields[36] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->iddevolucion = $rs->fields[37] ; 
              $this->nmgp_dados_select['iddevolucion'] = $this->iddevolucion;
              $this->detalle = $rs->fields[38] ; 
              $this->nmgp_dados_select['detalle'] = $this->detalle;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->idt = (string)$this->idt; 
              $this->concepto = (string)$this->concepto; 
              $this->proveedor = (string)$this->proveedor; 
              $this->valor_nota = (strpos(strtolower($this->valor_nota), "e")) ? (float)$this->valor_nota : $this->valor_nota; 
              $this->valor_nota = (string)$this->valor_nota; 
              $this->idtfaltante = (string)$this->idtfaltante; 
              $this->reteica = (strpos(strtolower($this->reteica), "e")) ? (float)$this->reteica : $this->reteica; 
              $this->reteica = (string)$this->reteica; 
              $this->reteiva = (strpos(strtolower($this->reteiva), "e")) ? (float)$this->reteiva : $this->reteiva; 
              $this->reteiva = (string)$this->reteiva; 
              $this->retefuente = (strpos(strtolower($this->retefuente), "e")) ? (float)$this->retefuente : $this->retefuente; 
              $this->retefuente = (string)$this->retefuente; 
              $this->flete = (strpos(strtolower($this->flete), "e")) ? (float)$this->flete : $this->flete; 
              $this->flete = (string)$this->flete; 
              $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
              $this->iva = (string)$this->iva; 
              $this->descuento = (strpos(strtolower($this->descuento), "e")) ? (float)$this->descuento : $this->descuento; 
              $this->descuento = (string)$this->descuento; 
              $this->base = (strpos(strtolower($this->base), "e")) ? (float)$this->base : $this->base; 
              $this->base = (string)$this->base; 
              $this->base_sin_iva = (strpos(strtolower($this->base_sin_iva), "e")) ? (float)$this->base_sin_iva : $this->base_sin_iva; 
              $this->base_sin_iva = (string)$this->base_sin_iva; 
              $this->tipo_cuenta = (string)$this->tipo_cuenta; 
              $this->subtotal = (strpos(strtolower($this->subtotal), "e")) ? (float)$this->subtotal : $this->subtotal; 
              $this->subtotal = (string)$this->subtotal; 
              $this->centrocosto = (string)$this->centrocosto; 
              $this->cantitems = (strpos(strtolower($this->cantitems), "e")) ? (float)$this->cantitems : $this->cantitems; 
              $this->cantitems = (string)$this->cantitems; 
              $this->valor_bruto = (strpos(strtolower($this->valor_bruto), "e")) ? (float)$this->valor_bruto : $this->valor_bruto; 
              $this->valor_bruto = (string)$this->valor_bruto; 
              $this->base_calculo = (strpos(strtolower($this->base_calculo), "e")) ? (float)$this->base_calculo : $this->base_calculo; 
              $this->base_calculo = (string)$this->base_calculo; 
              $this->base_con_iva = (strpos(strtolower($this->base_con_iva), "e")) ? (float)$this->base_con_iva : $this->base_con_iva; 
              $this->base_con_iva = (string)$this->base_con_iva; 
              $this->bruto_sin_iva = (strpos(strtolower($this->bruto_sin_iva), "e")) ? (float)$this->bruto_sin_iva : $this->bruto_sin_iva; 
              $this->bruto_sin_iva = (string)$this->bruto_sin_iva; 
              $this->otros_dscto_excento = (strpos(strtolower($this->otros_dscto_excento), "e")) ? (float)$this->otros_dscto_excento : $this->otros_dscto_excento; 
              $this->otros_dscto_excento = (string)$this->otros_dscto_excento; 
              $this->otros_dscto_gravado = (strpos(strtolower($this->otros_dscto_gravado), "e")) ? (float)$this->otros_dscto_gravado : $this->otros_dscto_gravado; 
              $this->otros_dscto_gravado = (string)$this->otros_dscto_gravado; 
              $this->estado = (string)$this->estado; 
              $this->subcentro = (string)$this->subcentro; 
              $this->iddevolucion = (string)$this->iddevolucion; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['parms'] = "idt?#?$this->idt?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] < $qt_geral_reg_form_notadebito_aux_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao']   = '';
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
              $this->idt = "";  
              $this->nmgp_dados_form["idt"] = $this->idt;
              $this->fecha =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha"] = $this->fecha;
              $this->nota = "";  
              $this->nmgp_dados_form["nota"] = $this->nota;
              $this->factura = "";  
              $this->nmgp_dados_form["factura"] = $this->factura;
              $this->concepto = "";  
              $this->nmgp_dados_form["concepto"] = $this->concepto;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->proveedor = "";  
              $this->nmgp_dados_form["proveedor"] = $this->proveedor;
              $this->valor_nota = "0";  
              $this->nmgp_dados_form["valor_nota"] = $this->valor_nota;
              $this->idtfaltante = "";  
              $this->nmgp_dados_form["idtfaltante"] = $this->idtfaltante;
              $this->fechanotaprovee = "";  
              $this->fechanotaprovee_hora = "" ;  
              $this->nmgp_dados_form["fechanotaprovee"] = $this->fechanotaprovee;
              $this->documento = "";  
              $this->documento_ul_name = "" ;  
              $this->documento_ul_type = "" ;  
              $this->nmgp_dados_form["documento"] = $this->documento;
              $this->reteica = "";  
              $this->nmgp_dados_form["reteica"] = $this->reteica;
              $this->reteiva = "";  
              $this->nmgp_dados_form["reteiva"] = $this->reteiva;
              $this->retefuente = "";  
              $this->nmgp_dados_form["retefuente"] = $this->retefuente;
              $this->flete = "";  
              $this->nmgp_dados_form["flete"] = $this->flete;
              $this->iva = "";  
              $this->nmgp_dados_form["iva"] = $this->iva;
              $this->descuento = "";  
              $this->nmgp_dados_form["descuento"] = $this->descuento;
              $this->base = "";  
              $this->nmgp_dados_form["base"] = $this->base;
              $this->base_sin_iva = "";  
              $this->nmgp_dados_form["base_sin_iva"] = $this->base_sin_iva;
              $this->tipo_cuenta = "";  
              $this->nmgp_dados_form["tipo_cuenta"] = $this->tipo_cuenta;
              $this->subtotal = "";  
              $this->nmgp_dados_form["subtotal"] = $this->subtotal;
              $this->centrocosto = "";  
              $this->nmgp_dados_form["centrocosto"] = $this->centrocosto;
              $this->cantitems = "";  
              $this->nmgp_dados_form["cantitems"] = $this->cantitems;
              $this->v_letras = "";  
              $this->nmgp_dados_form["v_letras"] = $this->v_letras;
              $this->valor_bruto = "";  
              $this->nmgp_dados_form["valor_bruto"] = $this->valor_bruto;
              $this->base_calculo = "";  
              $this->nmgp_dados_form["base_calculo"] = $this->base_calculo;
              $this->base_con_iva = "";  
              $this->nmgp_dados_form["base_con_iva"] = $this->base_con_iva;
              $this->bruto_sin_iva = "";  
              $this->nmgp_dados_form["bruto_sin_iva"] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = "";  
              $this->nmgp_dados_form["otros_dscto_excento"] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = "";  
              $this->nmgp_dados_form["otros_dscto_gravado"] = $this->otros_dscto_gravado;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->subcentro = "" . $_SESSION['sqlcc'] . "";  
              $this->nmgp_dados_form["subcentro"] = $this->subcentro;
              $this->prefijo = "";  
              $this->nmgp_dados_form["prefijo"] = $this->prefijo;
              $this->descripcion = "";  
              $this->nmgp_dados_form["descripcion"] = $this->descripcion;
              $this->mov_dinamico = "";  
              $this->nmgp_dados_form["mov_dinamico"] = $this->mov_dinamico;
              $this->serial = "";  
              $this->nmgp_dados_form["serial"] = $this->serial;
              $this->usuario = "" . $_SESSION['usr_login'] . "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->iddevolucion = "";  
              $this->nmgp_dados_form["iddevolucion"] = $this->iddevolucion;
              $this->detalle = "";  
              $this->nmgp_dados_form["detalle"] = $this->detalle;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['form_notadebito_detalle_mob_script_case_init'] ]['form_notadebito_detalle_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['idt'] =  $this->idt;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dados_select'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha'];
           $this->SC_log_arr['fields']['nota']['0'] =  $nmgp_dados_select['nota'];
           $this->SC_log_arr['fields']['factura']['0'] =  $nmgp_dados_select['factura'];
           $this->SC_log_arr['fields']['concepto']['0'] =  $nmgp_dados_select['concepto'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['proveedor']['0'] =  $nmgp_dados_select['proveedor'];
           $this->SC_log_arr['fields']['valor_nota']['0'] =  $nmgp_dados_select['valor_nota'];
           $this->SC_log_arr['fields']['idtfaltante']['0'] =  $nmgp_dados_select['idtfaltante'];
           $this->SC_log_arr['fields']['fechanotaprovee']['0'] =  $nmgp_dados_select['fechanotaprovee'];
           $this->SC_log_arr['fields']['documento']['0'] =  $nmgp_dados_select['documento'];
           $this->SC_log_arr['fields']['reteica']['0'] =  $nmgp_dados_select['reteica'];
           $this->SC_log_arr['fields']['reteiva']['0'] =  $nmgp_dados_select['reteiva'];
           $this->SC_log_arr['fields']['retefuente']['0'] =  $nmgp_dados_select['retefuente'];
           $this->SC_log_arr['fields']['flete']['0'] =  $nmgp_dados_select['flete'];
           $this->SC_log_arr['fields']['iva']['0'] =  $nmgp_dados_select['iva'];
           $this->SC_log_arr['fields']['descuento']['0'] =  $nmgp_dados_select['descuento'];
           $this->SC_log_arr['fields']['base']['0'] =  $nmgp_dados_select['base'];
           $this->SC_log_arr['fields']['base_sin_iva']['0'] =  $nmgp_dados_select['base_sin_iva'];
           $this->SC_log_arr['fields']['tipo_cuenta']['0'] =  $nmgp_dados_select['tipo_cuenta'];
           $this->SC_log_arr['fields']['subtotal']['0'] =  $nmgp_dados_select['subtotal'];
           $this->SC_log_arr['fields']['centrocosto']['0'] =  $nmgp_dados_select['centrocosto'];
           $this->SC_log_arr['fields']['cantitems']['0'] =  $nmgp_dados_select['cantitems'];
           $this->SC_log_arr['fields']['v_letras']['0'] =  $nmgp_dados_select['v_letras'];
           $this->SC_log_arr['fields']['valor_bruto']['0'] =  $nmgp_dados_select['valor_bruto'];
           $this->SC_log_arr['fields']['base_calculo']['0'] =  $nmgp_dados_select['base_calculo'];
           $this->SC_log_arr['fields']['base_con_iva']['0'] =  $nmgp_dados_select['base_con_iva'];
           $this->SC_log_arr['fields']['bruto_sin_iva']['0'] =  $nmgp_dados_select['bruto_sin_iva'];
           $this->SC_log_arr['fields']['otros_dscto_excento']['0'] =  $nmgp_dados_select['otros_dscto_excento'];
           $this->SC_log_arr['fields']['otros_dscto_gravado']['0'] =  $nmgp_dados_select['otros_dscto_gravado'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['subcentro']['0'] =  $nmgp_dados_select['subcentro'];
           $this->SC_log_arr['fields']['prefijo']['0'] =  $nmgp_dados_select['prefijo'];
           $this->SC_log_arr['fields']['descripcion']['0'] =  $nmgp_dados_select['descripcion'];
           $this->SC_log_arr['fields']['mov_dinamico']['0'] =  $nmgp_dados_select['mov_dinamico'];
           $this->SC_log_arr['fields']['serial']['0'] =  $nmgp_dados_select['serial'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['iddevolucion']['0'] =  $nmgp_dados_select['iddevolucion'];
           $this->SC_log_arr['fields']['detalle']['0'] =  $nmgp_dados_select['detalle'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha;
       $this->SC_log_arr['fields']['nota']['1'] =  $this->nota;
       $this->SC_log_arr['fields']['factura']['1'] =  $this->factura;
       $this->SC_log_arr['fields']['concepto']['1'] =  $this->concepto;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['proveedor']['1'] =  $this->proveedor;
       $this->SC_log_arr['fields']['valor_nota']['1'] =  $this->valor_nota;
       $this->SC_log_arr['fields']['idtfaltante']['1'] =  $this->idtfaltante;
       $this->SC_log_arr['fields']['fechanotaprovee']['1'] =  $this->fechanotaprovee;
       $this->SC_log_arr['fields']['documento']['1'] =  $this->documento;
       $this->SC_log_arr['fields']['reteica']['1'] =  $this->reteica;
       $this->SC_log_arr['fields']['reteiva']['1'] =  $this->reteiva;
       $this->SC_log_arr['fields']['retefuente']['1'] =  $this->retefuente;
       $this->SC_log_arr['fields']['flete']['1'] =  $this->flete;
       $this->SC_log_arr['fields']['iva']['1'] =  $this->iva;
       $this->SC_log_arr['fields']['descuento']['1'] =  $this->descuento;
       $this->SC_log_arr['fields']['base']['1'] =  $this->base;
       $this->SC_log_arr['fields']['base_sin_iva']['1'] =  $this->base_sin_iva;
       $this->SC_log_arr['fields']['tipo_cuenta']['1'] =  $this->tipo_cuenta;
       $this->SC_log_arr['fields']['subtotal']['1'] =  $this->subtotal;
       $this->SC_log_arr['fields']['centrocosto']['1'] =  $this->centrocosto;
       $this->SC_log_arr['fields']['cantitems']['1'] =  $this->cantitems;
       $this->SC_log_arr['fields']['v_letras']['1'] =  $this->v_letras;
       $this->SC_log_arr['fields']['valor_bruto']['1'] =  $this->valor_bruto;
       $this->SC_log_arr['fields']['base_calculo']['1'] =  $this->base_calculo;
       $this->SC_log_arr['fields']['base_con_iva']['1'] =  $this->base_con_iva;
       $this->SC_log_arr['fields']['bruto_sin_iva']['1'] =  $this->bruto_sin_iva;
       $this->SC_log_arr['fields']['otros_dscto_excento']['1'] =  $this->otros_dscto_excento;
       $this->SC_log_arr['fields']['otros_dscto_gravado']['1'] =  $this->otros_dscto_gravado;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['subcentro']['1'] =  $this->subcentro;
       $this->SC_log_arr['fields']['prefijo']['1'] =  $this->prefijo;
       $this->SC_log_arr['fields']['descripcion']['1'] =  $this->descripcion;
       $this->SC_log_arr['fields']['mov_dinamico']['1'] =  $this->mov_dinamico;
       $this->SC_log_arr['fields']['serial']['1'] =  $this->serial;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['iddevolucion']['1'] =  $this->iddevolucion;
       $this->SC_log_arr['fields']['detalle']['1'] =  $this->detalle;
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
   function NM_gera_nav_page() 
   {
       $this->SC_nav_page = "";
       $Arr_result        = array();
       $Ind_result        = 0;
       $Reg_Page   = 1;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['record_state'][$sc_seq_vert]['buttons']['update'];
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
function actualiza_nota_maestro()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select COALESCE(sum(cant),0),COALESCE(sum(vruni),0),COALESCE(sum(descuento),0),COALESCE(sum(iva),0),(COALESCE(SUM(cant*vruni),0)- COALESCE(sum(descuento),0)),COALESCE(SUM(cant*vruni),0),count(cant) from notacredito_detalle where notacreditoid=$this->idt "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
     if ($this->idt != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dataset[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty ($this->dataset[0][6]))
{
 $cant_items = ($this->dataset[0][0]);
 $total_pvp = ($this->dataset[0][1]);
 $total_dscto = ($this->dataset[0][2]);
 $total_iva = ($this->dataset[0][3]);
 $total_vrfinal = ($this->dataset[0][4]);
 $cant_pre=($this->dataset[0][5]); 	
	

$valor_base_rete= $cant_pre - $total_dscto;	


$total_vrfinal =round($total_vrfinal+$total_iva);	

	
$letras=$this->numtoletras($total_vrfinal);	
		
	
 
     $nm_select ="UPDATE notacredito SET cantitems=$cant_items, descuento = $total_dscto,iva= $total_iva,  subtotal=$cant_pre, valor_nota=$total_vrfinal, v_letras=\"$letras\"  WHERE idt= $this->idt "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 
	
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_nota($idfact)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

 
      $nm_select = "select COALESCE(SUM((cant*vruni)-descuento),0),COALESCE(SUM(cant*vruni),0),COALESCE(sum(descuento),0) from notacredito_detalle where notacreditoid=$idfact and iva=0"; 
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
$sin_iva=$this->dssiniva[0][0];
$valor_brutosiniva=$this->dssiniva[0][1];
$otrodescuentosiniva=$this->dssiniva[0][2];


 
      $nm_select = "select COALESCE(SUM((cant*vruni)-descuento),0),COALESCE(SUM(cant*vruni),0),COALESCE(sum(descuento),0) from notacredito_detalle where notacreditoid=$idfact and iva>0"; 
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
$con_iva=$this->dsconiva[0][0];
$valor_brutoconiva=$this->dsconiva[0][1];
$otrodescuentoconiva=$this->dsconiva[0][2];



 
      $nm_select = "select COALESCE(SUM((cant*vruni)-descuento),0),COALESCE(SUM(cant*vruni),0) from notacredito_detalle where notacreditoid=$idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsdata = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsdata[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsdata = false;
          $this->dsdata_erro = $this->Db->ErrorMsg();
      } 
;

 
$sub_total_base=$this->dsdata[0][1];
$valor_base_rete=$this->dsdata[0][0];	
$valorbruto=$this->dsdata[0][1]; 

	


     $nm_select ="UPDATE notacredito SET  base= $valor_brutoconiva,base_sin_iva=$sin_iva, valor_bruto=$valorbruto, base_calculo= $valor_base_rete, base_con_iva=$con_iva, bruto_sin_iva=$valor_brutosiniva,otros_dscto_excento=$otrodescuentosiniva, otros_dscto_gravado= $otrodescuentoconiva WHERE idt = $idfact"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function asiento_contable($fuente, $iden_mov)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20),retefuente,reteiva,reteica,base,descuento,base_con_iva,iva,valor_nota,flete,bruto_sin_iva,proveedor,centrocosto,  nota,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,subtotal from notacredito where idt=$this->idt "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select convert(char(23),fecha,121),retefuente,reteiva,reteica,base,descuento,base_con_iva,iva,valor_nota,flete,bruto_sin_iva,proveedor,centrocosto,  nota,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,subtotal from notacredito where idt=$this->idt "; 
      }
      else
      { 
          $nm_select = "select fecha,retefuente,reteiva,reteica,base,descuento,base_con_iva,iva,valor_nota,flete,bruto_sin_iva,proveedor,centrocosto,
nota,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,subtotal from notacredito where idt=$this->idt "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscau = array();
     if ($this->idt != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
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
                 $rx->fields[14] = str_replace(',', '.', $rx->fields[14]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[19] = str_replace(',', '.', $rx->fields[19]);
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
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
                 $rx->fields[14] = (strpos(strtolower($rx->fields[14]), "e")) ? (float)$rx->fields[14] : $rx->fields[14];
                 $rx->fields[14] = (string)$rx->fields[14];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[19] = (strpos(strtolower($rx->fields[19]), "e")) ? (float)$rx->fields[19] : $rx->fields[19];
                 $rx->fields[19] = (string)$rx->fields[19];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscau[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscau = false;
          $this->dscau_erro = $this->Db->ErrorMsg();
      } 
     } 
;



 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipo_cuenta from notacredito where idt=$this->idt ) and movimiento=4)  and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 or cuenta_trib_deb <>0 or cuenta_trib_cre <>0) order by interfaz ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idt != "")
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



$movimiento_inv=4;


$prove_causa=$this->dscau[0][11];
 
      $nm_select = "select id from terceros where idtipo=$prove_causa and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstercero = array();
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
                      $this->dstercero[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstercero = false;
          $this->dstercero_erro = $this->Db->ErrorMsg();
      } 
;
$prov=$this->dstercero[0][0];

 
      $nm_select = "select total_concepto,rete_fuente,iva_rete,indu_come,iva,porce_iva_modelo from tipo_cuenta where id_t=$this->tipo_cuenta "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ret = array();
     if ($this->tipo_cuenta != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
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
     } 
;
$tot_con=$this->ds_ret[0][0];
$retefuente_cuenta=$this->ds_ret[0][1];
$reteiva_cuenta=$this->ds_ret[0][2];
$reteica_cuenta=$this->ds_ret[0][3];
$asiento_iva_cuenta=$this->ds_ret[0][4];
$cta_iva_modelo=$this->ds_ret[0][5];

 
      $nm_select = "select COALESCE(cta_contable,0) from tipo_retenciones where id=$reteiva_cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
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
$cta_iva=$this->traer_cuenta_puc($this->ds_retiva[0][0]);

 
      $nm_select = "select COALESCE(cta_contable,0) from tipo_retenciones where id=$reteica_cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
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
$cta_ica=$this->traer_cuenta_puc($this->ds_retica[0][0]);

 
      $nm_select = "select cta_contable from tabla_iva where id=$cta_iva_modelo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivamodelo = array();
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
                      $this->ds_ivamodelo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivamodelo = false;
          $this->ds_ivamodelo_erro = $this->Db->ErrorMsg();
      } 
;
$cta_modeloiva=$this->traer_cuenta_puc($this->ds_ivamodelo[0][0]);


$sede=$this->dscau[0][12];
$observ='Nota Credito - '.$this->dscau[0][13];



if(!empty($this->ds ))
	{
	  
		$contar = count($this->ds );
		for($i=0;$i<$contar;$i++){
			$dato=$this->ds[$i][2];
			$cta= $this->traer_cuenta_puc($this->ds[$i][3]);
			$tipo=$this->ds[$i][4];
			$cta_nif_deb= $this->ds[$i][6];
			$cta_nif_cre=$this->ds[$i][7];
			
			$cta_tribu_deb=$this->traer_cuenta_puc($this->ds[$i][8]);
			$cta_tribu_cre=$this->traer_cuenta_puc($this->ds[$i][9]);
			
			$tribu_por=$this->ds[$i][10]/100;
		
			$fec=$this->dscau[0][0];
			
			switch($dato){
				case 55:
				
				
				if(($cta<>0))
					{
					if($tot_con==1){
						$result_natu=$this->debito_credito($tipo,$this->dscau[0][1]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
							$prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,NULL,NULL,
							$retefuente_cuenta,NULL,NULL,NULL,NULL,($this->dscau[0][19]-$this->dscau[0][5]));
						
						
						}
					else
						{
							$retcero=$this->dscau[0][1];
						
							if($retcero > 0)
								{
									$this->retefuente_asientos($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv);
								}
						}
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
				case 56:
				
				if(($cta<>0))
					{				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][2]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				break;
				
				case 57:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][3]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
				case 58:
				if(($cta<>0))
					{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][4]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
				case 59:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][5]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
						$prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}

				
				break;
				
				case 60:
				if(($cta<>0))
					{
				
						$this->cta_grupocon_iva($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$this->ds[$i][3],$dato,$fec);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][6]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][6]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}

				
				break;
				
				case 61:
				if(($cta<>0))
					{
				
							$this->iva_asientos($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,$fec);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][7]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][7]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][7]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][7]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				
				break;
				
				
						
				case 63:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][8]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				break;
				case 64:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][9]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
				case 65:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][10]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
				case 66:
				
				if(($cta<>0))
					{
				
						$this->cta_grupocon_iva($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$this->ds[$i][3],$dato,$fec);
					
					
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][14]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				break;
				
					
				
				case 67:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][15]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				break;
				
				case 68:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][16]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}break;
				
				case 69:
				
				if(($cta<>0))
					{
				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][17]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,1,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$this->dscau[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				
				if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$this->dscau[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,8,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($this->dscau[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					
						  	
					}
				
				if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($this->dscau[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							 $this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											 $prov,$iden_mov,$fuente,$movimiento_inv,9,$this->subcentro ,NULL,$this->idt ,NULL,NULL,$dato);
					}
				break;
				
				
				
			}	
	}	
}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calculo_dscto($provee, $falt, $valor)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select dsctopie from proveedores 
where idproveedores=$provee"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctop = array();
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
                      $this->dsctop[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctop = false;
          $this->dsctop_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty ($this->dsctop ))
	{
		$valordscto=$this->dsctop[0][0];
		$dscto =(($falt*$valor)*$valordscto)/100;
	}
else
	{
		$dscto=0;
	}

return $dscto;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calculo_iva($articulof, $valorf, $cantf, $desc)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$ivaart= $this->iva_articulo($articulof,'iva_dev_compra');
$ivaresult=((($valorf*$cantf) - $desc) *($ivaart/100)); 
return $ivaresult;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calculos()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

$this->valor_nota =$this->subtotal +$this->iva -$this->descuento -$this->reteiva -$this->reteica -$this->retefuente ;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function concepto_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_concepto = $this->concepto;
$original_idtfaltante = $this->idtfaltante;
$original_iddevolucion = $this->iddevolucion;

if ($this->concepto  == 1)     
{
    $this->nmgp_cmp_hidden["idtfaltante"] = "on"; $this->NM_ajax_info['fieldDisplay']['idtfaltante'] = 'on';
	$this->nmgp_cmp_hidden["iddevolucion"] = "off"; $this->NM_ajax_info['fieldDisplay']['iddevolucion'] = 'off';
}
else      
{
    $this->nmgp_cmp_hidden["idtfaltante"] = "off"; $this->NM_ajax_info['fieldDisplay']['idtfaltante'] = 'off';
	$this->nmgp_cmp_hidden["iddevolucion"] = "on"; $this->NM_ajax_info['fieldDisplay']['iddevolucion'] = 'on';
}


$modificado_concepto = $this->concepto;
$modificado_idtfaltante = $this->idtfaltante;
$modificado_iddevolucion = $this->iddevolucion;
$this->nm_formatar_campos('concepto', 'idtfaltante', 'iddevolucion');
if ($original_concepto !== $modificado_concepto || isset($this->nmgp_cmp_readonly['concepto']) || (isset($bFlagRead_concepto) && $bFlagRead_concepto))
{
    $this->ajax_return_values_concepto(true);
}
if ($original_idtfaltante !== $modificado_idtfaltante || isset($this->nmgp_cmp_readonly['idtfaltante']) || (isset($bFlagRead_idtfaltante) && $bFlagRead_idtfaltante))
{
    $this->ajax_return_values_idtfaltante(true);
}
if ($original_iddevolucion !== $modificado_iddevolucion || isset($this->nmgp_cmp_readonly['iddevolucion']) || (isset($bFlagRead_iddevolucion) && $bFlagRead_iddevolucion))
{
    $this->ajax_return_values_iddevolucion(true);
}
$this->NM_ajax_info['event_field'] = 'concepto';
form_notadebito_aux_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $fecha_nc)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';



 
      $nm_select = "select grupo_art from notacredito_detalle where notacreditoid=$this->idt  group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
     if ($this->idt != "")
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
     } 
;
$contar=count($this->ds_grup );


for($g=0;$g<$contar;$g++)
	{
		$grup=$this->ds_grup[$g][0];
		 
      $nm_select = "select base_grav_sinflecompdev,(select porcentaje from tabla_iva where 											id=iva_dev_compra),aux_iva_comprasdev,iva_dev_compra from grupo where idgrupo=$grup"; 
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
	    $por_divisor=(($this->ds_cuentas[0][1]/100)+1);
		
	
		if($variable_case==60 and $por_base > 0)
			{
						 
      $nm_select = "select  (COALESCE(SUM((cant*vruni)-descuento),0)) 
						from notacredito_detalle where 	notacreditoid=$this->idt  and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
     if ($this->idt != "")
     { 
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
     } 
;
						$valor_iva=round($this->dsconiva[0][0]);
				
					
			}
	
		if($variable_case==66 and $por_base == 0)
			{
			
						 
      $nm_select = "select  COALESCE(SUM((cant*vruni)-descuento),0) from notacredito_detalle where 										notacreditoid=$this->idt  and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
     if ($this->idt != "")
     { 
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
     } 
;
						$valor_iva=round($this->dssiniva[0][0]);
					
			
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
				if(($result_natu[0]<>0) or ($result_natu[1]<>0)){			
				$this->insertar_asiento_contable($fecha_nc,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
				$sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$this->subcentro ,NULL,
				NULL,$this->ds_cuentas[0][3],NULL,NULL,NULL,NULL,NULL,$valor_base);
			
				}
			
			}
			else
			{
								
				$cta_con=$this->traer_cuenta_puc($cta_dafault);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0)){			
				$this->insertar_asiento_contable($fecha_nc,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
				$sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$this->subcentro ,NULL,
				NULL,$this->ds_cuentas[0][3],NULL,NULL,NULL,NULL,NULL,$valor_base);
			
			}
			
				
				
	}

	$valor_iva=0;	
	$basegra=0;
	$por_base=0;
	$por_divisor=0;
	$valor_base=0;

}

$variable_case=0;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function descargar_bodega_virtual()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

 
      $nm_select = "select articulo from notacredito_detalle where notacreditoid=$this->idt "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnota = array();
     if ($this->idt != "")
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
                      $this->dsnota[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnota = false;
          $this->dsnota_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
$contador= count($this->dsnota );

for($i=0;$i<$contador;$i++)
	{
	
	$art=$this->dsnota[$i][0];
	
     $nm_select ="DELETE FROM bodega_virtual WHERE tipo_mov=14 and centro_costo=$this->centrocosto  and articulos=$art  	and factura='$this->factura' and proveedor=$this->proveedor "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
		
	  
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function fechanotaprovee_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_idnot)) {$this->sc_temp_idnot = (isset($_SESSION['idnot'])) ? $_SESSION['idnot'] : "";}
  
$original_fechanotaprovee = $this->fechanotaprovee;


     $nm_select ="UPDATE notacredito SET fechanotaprovee='$this->fechanotaprovee' where idt=".$this->sc_temp_idnot; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


if (isset($this->sc_temp_idnot)) { $_SESSION['idnot'] = $this->sc_temp_idnot;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
$modificado_fechanotaprovee = $this->fechanotaprovee;
$this->nm_formatar_campos('fechanotaprovee');
if ($original_fechanotaprovee !== $modificado_fechanotaprovee || isset($this->nmgp_cmp_readonly['fechanotaprovee']) || (isset($bFlagRead_fechanotaprovee) && $bFlagRead_fechanotaprovee))
{
    $this->ajax_return_values_fechanotaprovee(true);
}
$this->NM_ajax_info['event_field'] = 'fechanotaprovee';
form_notadebito_aux_mob_pack_ajax_response();
exit;
}
function iddevolucion_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_iddevolucion = $this->iddevolucion;
$original_proveedor = $this->proveedor;
$original_tipo_cuenta = $this->tipo_cuenta;
$original_subcentro = $this->subcentro;



 
      $nm_select = "SELECT  `proveedor`,(select a.tipo_cuenta_compra from proveedores a where a.idproveedores=proveedor) FROM `devolucion_proveedor` WHERE id=$this->iddevolucion "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_f = array();
     if ($this->iddevolucion != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_f[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_f = false;
          $this->ds_f_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->proveedor =$this->ds_f[0][0];
$this->tipo_cuenta =$this->ds_f[0][1];

$this->sc_field_readonly("subcentro", 'off');

if($this->tipo_cuenta  == 0)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Proveedor no tiene tipo de cuenta";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Proveedor no tiene tipo de cuenta";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}




$modificado_iddevolucion = $this->iddevolucion;
$modificado_proveedor = $this->proveedor;
$modificado_tipo_cuenta = $this->tipo_cuenta;
$modificado_subcentro = $this->subcentro;
$this->nm_formatar_campos('iddevolucion', 'proveedor', 'tipo_cuenta', 'subcentro');
if ($original_iddevolucion !== $modificado_iddevolucion || isset($this->nmgp_cmp_readonly['iddevolucion']) || (isset($bFlagRead_iddevolucion) && $bFlagRead_iddevolucion))
{
    $this->ajax_return_values_iddevolucion(true);
}
if ($original_proveedor !== $modificado_proveedor || isset($this->nmgp_cmp_readonly['proveedor']) || (isset($bFlagRead_proveedor) && $bFlagRead_proveedor))
{
    $this->ajax_return_values_proveedor(true);
}
if ($original_tipo_cuenta !== $modificado_tipo_cuenta || isset($this->nmgp_cmp_readonly['tipo_cuenta']) || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta))
{
    $this->ajax_return_values_tipo_cuenta(true);
}
if ($original_subcentro !== $modificado_subcentro || isset($this->nmgp_cmp_readonly['subcentro']) || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro))
{
    $this->ajax_return_values_subcentro(true);
}
$this->NM_ajax_info['event_field'] = 'iddevolucion';
form_notadebito_aux_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function idtfaltante_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_idtfaltante = $this->idtfaltante;
$original_proveedor = $this->proveedor;
$original_factura = $this->factura;
$original_subcentro = $this->subcentro;
$original_tipo_cuenta = $this->tipo_cuenta;
$original_centrocosto = $this->centrocosto;
$original_mov_dinamico = $this->mov_dinamico;
$original_prefijo = $this->prefijo;
$original_descripcion = $this->descripcion;

 
      $nm_select = "select i.proveedor,i.factura,i.sede,(select c.cuenta from _tmp_orden_compra as c where c.id=i.causacion),(select s.id_sede from empresa_subcentrocosto as s where s.id=i.sede) from inconsistencias as i where i.id_incons=$this->idtfaltante "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_f = array();
     if ($this->idtfaltante != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_f[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_f = false;
          $this->ds_f_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->proveedor =$this->ds_f[0][0];
$this->factura =$this->ds_f[0][1];
$this->subcentro =$this->ds_f[0][2];
$this->tipo_cuenta =$this->ds_f[0][3];
$this->centrocosto =$this->ds_f[0][4];






$modificado_idtfaltante = $this->idtfaltante;
$modificado_proveedor = $this->proveedor;
$modificado_factura = $this->factura;
$modificado_subcentro = $this->subcentro;
$modificado_tipo_cuenta = $this->tipo_cuenta;
$modificado_centrocosto = $this->centrocosto;
$modificado_mov_dinamico = $this->mov_dinamico;
$modificado_prefijo = $this->prefijo;
$modificado_descripcion = $this->descripcion;
$this->nm_formatar_campos('idtfaltante', 'proveedor', 'factura', 'subcentro', 'tipo_cuenta', 'centrocosto', 'mov_dinamico', 'prefijo', 'descripcion');
if ($original_idtfaltante !== $modificado_idtfaltante || isset($this->nmgp_cmp_readonly['idtfaltante']) || (isset($bFlagRead_idtfaltante) && $bFlagRead_idtfaltante))
{
    $this->ajax_return_values_idtfaltante(true);
}
if ($original_proveedor !== $modificado_proveedor || isset($this->nmgp_cmp_readonly['proveedor']) || (isset($bFlagRead_proveedor) && $bFlagRead_proveedor))
{
    $this->ajax_return_values_proveedor(true);
}
if ($original_factura !== $modificado_factura || isset($this->nmgp_cmp_readonly['factura']) || (isset($bFlagRead_factura) && $bFlagRead_factura))
{
    $this->ajax_return_values_factura(true);
}
if ($original_subcentro !== $modificado_subcentro || isset($this->nmgp_cmp_readonly['subcentro']) || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro))
{
    $this->ajax_return_values_subcentro(true);
}
if ($original_tipo_cuenta !== $modificado_tipo_cuenta || isset($this->nmgp_cmp_readonly['tipo_cuenta']) || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta))
{
    $this->ajax_return_values_tipo_cuenta(true);
}
if ($original_centrocosto !== $modificado_centrocosto || isset($this->nmgp_cmp_readonly['centrocosto']) || (isset($bFlagRead_centrocosto) && $bFlagRead_centrocosto))
{
    $this->ajax_return_values_centrocosto(true);
}
if ($original_mov_dinamico !== $modificado_mov_dinamico || isset($this->nmgp_cmp_readonly['mov_dinamico']) || (isset($bFlagRead_mov_dinamico) && $bFlagRead_mov_dinamico))
{
    $this->ajax_return_values_mov_dinamico(true);
}
if ($original_prefijo !== $modificado_prefijo || isset($this->nmgp_cmp_readonly['prefijo']) || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo))
{
    $this->ajax_return_values_prefijo(true);
}
if ($original_descripcion !== $modificado_descripcion || isset($this->nmgp_cmp_readonly['descripcion']) || (isset($bFlagRead_descripcion) && $bFlagRead_descripcion))
{
    $this->ajax_return_values_descripcion(true);
}
$this->NM_ajax_info['event_field'] = 'idtfaltante';
form_notadebito_aux_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function impuestos()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select impuestos from proveedores where idproveedores=$this->proveedor "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscuenta = array();
     if ($this->proveedor != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscuenta = false;
          $this->dscuenta_erro = $this->Db->ErrorMsg();
      } 
     } 
; 
	$imp_c=$this->dscuenta[0][0];
	
	 
      $nm_select = "select tipo_cuenta from notacredito where idt=$this->idt "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstcuenta = array();
     if ($this->idt != "")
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
                      $this->dstcuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstcuenta = false;
          $this->dstcuenta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$tipo_c=$this->dstcuenta[0][0];
	
	$valor_base_rete=$this->base +$this->base_sin_iva -$this->descuento ;	
	$ivaimpuestos=$this->iva ;
	
 if(!empty ($imp_c))
	 {
	 	$vector_imp = explode(";", $imp_c);
	    $contar_v= count($vector_imp);
	 		 	
	    for($num_imp=0;$num_imp<$contar_v;$num_imp++)
			{
				$recibe_imp=$vector_imp[$num_imp];
				
				$impuestos_vector=$this->calc_impuestos($recibe_imp,$valor_base_rete,$tipo_c,$ivaimpuestos);
				$reteiva_f=$reteiva_f+$impuestos_vector[0];
			    $reteica_f=$reteica_f+$impuestos_vector[1];
			    $retefuente_f=$retefuente_f+$impuestos_vector[2];
			
				
			
			}
		 		
	 
	 }
  else
	  {
	  	$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;
	  
	  }
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_detalle($det)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	
$contar= count ($det);


for($k=0;$k<$contar;$k++)
		{

			$fart=$det[$k][0];
			$fcant=$det[$k][1];
			$cau_valor=$det[$k][2];
			$descuentof=$det[$k][3];
			$art_grupo=$det[$k][4];
		    $id_det=$det[$k][5];
		
			$ivaf=$this->calculo_iva($fart,$cau_valor,$fcant,$descuentof);

			$totalf = (($cau_valor*$fcant) -   $descuentof +  $ivaf);

			$insert_table1  = 'notacredito_detalle';      
			$insert_fields1 = array(   
			'notacreditoid' => "'$this->idt'",
			'articulo' => "'$fart'",	
			'cant' => "'$fcant'",
			'vruni' => "'$cau_valor'",
			'descuento' => "'$descuentof'",	
			'iva' => "'$ivaf'",	
			'total' => "'$totalf'",
		    'grupo_art' => "'$art_grupo'",
			'id_detalle_incons' => "'$id_det'",	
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function iva_asientos($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $d_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $fecha_nc)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';


 
      $nm_select = "select grupo_art from notacredito_detalle where notacreditoid=$this->idt  group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
     if ($this->idt != "")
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
     } 
;
$contar=count($this->ds_grup );


for($g=0;$g<$contar;$g++)
	{
		$grup=$this->ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_comprasdev,(select porcentaje from tabla_iva where 												id=iva_dev_compra),iva_dev_compra from grupo where 	idgrupo=$grup"; 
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
		$iva_por= ($this->ds_cuentas[0][1]/100);
		$iva_real= $iva_por + 1;

		
	
		 
      $nm_select = "select  ROUND(COALESCE(SUM(iva),0)),COALESCE(SUM((cant*vruni)-descuento),0) from notacredito_detalle where 		notacreditoid=$this->idt  and  grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru = array();
     if ($this->idt != "")
     { 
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
     } 
;
		$tot_iva=round($this->ds_ivagru[0][0]);
	    $base_iva=round($this->ds_ivagru[0][1]);
	
		
			
	    if($iva_comp > 0)
			{
				
				
				$cta_ivag=$this->traer_cuenta_puc($iva_comp);
				$observ_finalivag=$observ_ivag.' '."IVA del ".$this->ds_cuentas[0][1].'%';
				$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_nc,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
				$sede_ivag,$prov_ivag,$d_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$this->subcentro ,NULL,NULL,
				$this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);
			
				
			
			}
			else
			{
								
				
				$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_nc,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
				$sede_ivag,$prov_ivag,$d_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$this->subcentro ,NULL,NULL,
				$this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);
			
			}
			
				
				
	}



 
      $nm_select = "select (select porcentaje from tabla_iva where id=`iva_flete`),(select porcentaje from tabla_iva where id=`iva_seguro`),(select porcentaje from tabla_iva where id=`iva_acarreo`) from fletes_acarreo_seg where emp_matriz=$this->sc_temp_usr_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsparam = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsparam[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsparam = false;
          $this->dsparam_erro = $this->Db->ErrorMsg();
      } 
;

$valor_flete=$this->dsparam[0][0];
$valor_seg=$this->dsparam[0][1];
$valor_acarreo=$this->dsparam[0][2];

 
if ($ivaflete ==1)
	 $impuestoflete= round(($this->flete *$valor_flete)/100);
 else
	 $impuestoflete= 0;

 if ($ivaseguro ==1)
	 $impuestoseguro=round(($seguro *$valor_seg)/100);
 else
	 $impuestoseguro=0;
	
 if ($iva_acarreo ==1)
	 $impuestoacarreo= round(($acarreos *$valor_acarreo)/100);
 else
	  $impuestoacarreo= 0;	
	 
$impuestoiva=$impuestoflete+$impuestoseguro+$impuestoacarreo;

if($impuestoiva > 0)
	{

		$result_natu=$this->debito_credito($tipo_ivag,$impuestoiva);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
		$this->insertar_asiento_contable($fecha_nc,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
		$sede_ivag,$prov_ivag,$d_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$this->subcentro );
	}
if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function mov_dinamico_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_mov_dinamico = $this->mov_dinamico;
$original_prefijo = $this->prefijo;
$original_descripcion = $this->descripcion;

 
      $nm_select = "SELECT pref,mov_inventario,descripcion FROM movimientos_form WHERE id='$this->mov_dinamico' and formulario=4"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_prefi = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_prefi[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_prefi = false;
          $this->ds_prefi_erro = $this->Db->ErrorMsg();
      } 
;
$this->prefijo  = $this->ds_prefi[0][0];
$this->descripcion  = $this->ds_prefi[0][2];

$modificado_mov_dinamico = $this->mov_dinamico;
$modificado_prefijo = $this->prefijo;
$modificado_descripcion = $this->descripcion;
$this->nm_formatar_campos('mov_dinamico', 'prefijo', 'descripcion');
if ($original_mov_dinamico !== $modificado_mov_dinamico || isset($this->nmgp_cmp_readonly['mov_dinamico']) || (isset($bFlagRead_mov_dinamico) && $bFlagRead_mov_dinamico))
{
    $this->ajax_return_values_mov_dinamico(true);
}
if ($original_prefijo !== $modificado_prefijo || isset($this->nmgp_cmp_readonly['prefijo']) || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo))
{
    $this->ajax_return_values_prefijo(true);
}
if ($original_descripcion !== $modificado_descripcion || isset($this->nmgp_cmp_readonly['descripcion']) || (isset($bFlagRead_descripcion) && $bFlagRead_descripcion))
{
    $this->ajax_return_values_descripcion(true);
}
$this->NM_ajax_info['event_field'] = 'mov';
form_notadebito_aux_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function mov_proveedor($idn)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

$momento_actual=date("Y-m-d");

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from notacredito where idt=$idn"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from notacredito where idt=$idn"; 
      }
      else
      { 
          $nm_select = "select * from notacredito where idt=$idn"; 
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
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[14] = str_replace(',', '.', $rx->fields[14]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[19] = str_replace(',', '.', $rx->fields[19]);
                 $rx->fields[20] = str_replace(',', '.', $rx->fields[20]);
                 $rx->fields[21] = str_replace(',', '.', $rx->fields[21]);
                 $rx->fields[22] = str_replace(',', '.', $rx->fields[22]);
                 $rx->fields[24] = str_replace(',', '.', $rx->fields[24]);
                 $rx->fields[25] = str_replace(',', '.', $rx->fields[25]);
                 $rx->fields[26] = str_replace(',', '.', $rx->fields[26]);
                 $rx->fields[27] = str_replace(',', '.', $rx->fields[27]);
                 $rx->fields[28] = str_replace(',', '.', $rx->fields[28]);
                 $rx->fields[29] = str_replace(',', '.', $rx->fields[29]);
                 $rx->fields[30] = str_replace(',', '.', $rx->fields[30]);
                 $rx->fields[31] = str_replace(',', '.', $rx->fields[31]);
                 $rx->fields[37] = str_replace(',', '.', $rx->fields[37]);
                 $rx->fields[38] = str_replace(',', '.', $rx->fields[38]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 $rx->fields[14] = (strpos(strtolower($rx->fields[14]), "e")) ? (float)$rx->fields[14] : $rx->fields[14];
                 $rx->fields[14] = (string)$rx->fields[14];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[19] = (strpos(strtolower($rx->fields[19]), "e")) ? (float)$rx->fields[19] : $rx->fields[19];
                 $rx->fields[19] = (string)$rx->fields[19];
                 $rx->fields[20] = (strpos(strtolower($rx->fields[20]), "e")) ? (float)$rx->fields[20] : $rx->fields[20];
                 $rx->fields[20] = (string)$rx->fields[20];
                 $rx->fields[21] = (strpos(strtolower($rx->fields[21]), "e")) ? (float)$rx->fields[21] : $rx->fields[21];
                 $rx->fields[21] = (string)$rx->fields[21];
                 $rx->fields[22] = (strpos(strtolower($rx->fields[22]), "e")) ? (float)$rx->fields[22] : $rx->fields[22];
                 $rx->fields[22] = (string)$rx->fields[22];
                 $rx->fields[24] = (strpos(strtolower($rx->fields[24]), "e")) ? (float)$rx->fields[24] : $rx->fields[24];
                 $rx->fields[24] = (string)$rx->fields[24];
                 $rx->fields[25] = (strpos(strtolower($rx->fields[25]), "e")) ? (float)$rx->fields[25] : $rx->fields[25];
                 $rx->fields[25] = (string)$rx->fields[25];
                 $rx->fields[26] = (strpos(strtolower($rx->fields[26]), "e")) ? (float)$rx->fields[26] : $rx->fields[26];
                 $rx->fields[26] = (string)$rx->fields[26];
                 $rx->fields[27] = (strpos(strtolower($rx->fields[27]), "e")) ? (float)$rx->fields[27] : $rx->fields[27];
                 $rx->fields[27] = (string)$rx->fields[27];
                 $rx->fields[28] = (strpos(strtolower($rx->fields[28]), "e")) ? (float)$rx->fields[28] : $rx->fields[28];
                 $rx->fields[28] = (string)$rx->fields[28];
                 $rx->fields[29] = (strpos(strtolower($rx->fields[29]), "e")) ? (float)$rx->fields[29] : $rx->fields[29];
                 $rx->fields[29] = (string)$rx->fields[29];
                 $rx->fields[30] = (strpos(strtolower($rx->fields[30]), "e")) ? (float)$rx->fields[30] : $rx->fields[30];
                 $rx->fields[30] = (string)$rx->fields[30];
                 $rx->fields[31] = (strpos(strtolower($rx->fields[31]), "e")) ? (float)$rx->fields[31] : $rx->fields[31];
                 $rx->fields[31] = (string)$rx->fields[31];
                 $rx->fields[37] = (strpos(strtolower($rx->fields[37]), "e")) ? (float)$rx->fields[37] : $rx->fields[37];
                 $rx->fields[37] = (string)$rx->fields[37];
                 $rx->fields[38] = (strpos(strtolower($rx->fields[38]), "e")) ? (float)$rx->fields[38] : $rx->fields[38];
                 $rx->fields[38] = (string)$rx->fields[38];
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

$identifica=$this->ds[0][0];
$proveedorid=$this->ds[0][6];
$subtotalv=$this->ds[0][7]*-1;
$fechac=$this->ds[0][9];

 
      $nm_select = "select termino_pago from proveedores where idproveedores=$proveedorid"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dster = array();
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
                      $this->dster[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dster = false;
          $this->dster_erro = $this->Db->ErrorMsg();
      } 
;
$tpago=$this->dster[0][0];

$fecha_v = 
         $this->nm_data->CalculaData($fechac, 'yyyy-mm-dd', '+', $tpago, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

$insert_table  = 'mov_proveedor';      
$insert_fields = array(   
'id_notacre' => "'$identifica'",
'descripcion' => "'NOTA DEBITO'",	
'tipo' => "'13'",
'valor' => "'$subtotalv'",	
'fecha_documento' => "'$fechac'",
'provee' => "'$proveedorid'",
'fecha_vence' => "'$fecha_v'",	
'observacion' => "'ND'",
'fecha_mov' => "'$momento_actual'",	
'empresa_matriz' => "'$this->sc_temp_usr_matriz'",
'saldo_anticipo' => "'".$this->ds[0][7]."'",	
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function nota_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_idnot)) {$this->sc_temp_idnot = (isset($_SESSION['idnot'])) ? $_SESSION['idnot'] : "";}
  
$original_nota = $this->nota;


     $nm_select ="UPDATE notacredito SET nota='$this->nota' where idt=".$this->sc_temp_idnot; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


if (isset($this->sc_temp_idnot)) { $_SESSION['idnot'] = $this->sc_temp_idnot;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
$modificado_nota = $this->nota;
$this->nm_formatar_campos('nota');
if ($original_nota !== $modificado_nota || isset($this->nmgp_cmp_readonly['nota']) || (isset($bFlagRead_nota) && $bFlagRead_nota))
{
    $this->ajax_return_values_nota(true);
}
$this->NM_ajax_info['event_field'] = 'nota';
form_notadebito_aux_mob_pack_ajax_response();
exit;
}
function retefuente_asientos($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';


 
      $nm_select = "select grupo_art from notacredito_detalle where notacreditoid=$this->idt  group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
     if ($this->idt != "")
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
     } 
;
$contar=count($this->ds_grup );



for($g=0;$g<$contar;$g++)
	{
		$grup_cau=$this->ds_grup[$g][0];
		 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo),base_retegrupo,
		retefuente_compdev,retegrupo from grupo  where idgrupo=$grup_cau"; 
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

						 
      $nm_select = "select  COALESCE(SUM((cant*vruni)-descuento),0) from notacredito_detalle 
										where notacreditoid=$this->idt  and grupo_art=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrete = array();
     if ($this->idt != "")
     { 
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
     } 
;
						$base_gru=$this->dsrete[0][0];



						if($base_gru >= $baseret )
							{
								$total_rete=($base_gru*$ret);
								$cta_ret=$this->traer_cuenta_puc($this->ds_cuentas[0][2]);
								$observ_final=$observ_rete.' '."Retefuente del ".$this->ds_cuentas[0][0].'%';
								$result_natu=$this->debito_credito($tipo_ret,$total_rete);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($fecha_facturap ,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
								$sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$this->subcentro ,NULL,NULL,NULL,
								$this->ds_cuentas[0][3],NULL,NULL,NULL,NULL,$base_gru);
							}

				}
	
		
		
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function retefuente_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_subtotal = $this->subtotal;
$original_flete = $this->flete;
$original_valor_nota = $this->valor_nota;
$original_iva = $this->iva;
$original_descuento = $this->descuento;
$original_reteiva = $this->reteiva;
$original_reteica = $this->reteica;
$original_retefuente = $this->retefuente;

$this->calculos();

$modificado_subtotal = $this->subtotal;
$modificado_flete = $this->flete;
$modificado_valor_nota = $this->valor_nota;
$modificado_iva = $this->iva;
$modificado_descuento = $this->descuento;
$modificado_reteiva = $this->reteiva;
$modificado_reteica = $this->reteica;
$modificado_retefuente = $this->retefuente;
$this->nm_formatar_campos('subtotal', 'flete', 'valor_nota', 'iva', 'descuento', 'reteiva', 'reteica', 'retefuente');
if ($original_subtotal !== $modificado_subtotal || isset($this->nmgp_cmp_readonly['subtotal']) || (isset($bFlagRead_subtotal) && $bFlagRead_subtotal))
{
    $this->ajax_return_values_subtotal(true);
}
if ($original_flete !== $modificado_flete || isset($this->nmgp_cmp_readonly['flete']) || (isset($bFlagRead_flete) && $bFlagRead_flete))
{
    $this->ajax_return_values_flete(true);
}
if ($original_valor_nota !== $modificado_valor_nota || isset($this->nmgp_cmp_readonly['valor_nota']) || (isset($bFlagRead_valor_nota) && $bFlagRead_valor_nota))
{
    $this->ajax_return_values_valor_nota(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_descuento !== $modificado_descuento || isset($this->nmgp_cmp_readonly['descuento']) || (isset($bFlagRead_descuento) && $bFlagRead_descuento))
{
    $this->ajax_return_values_descuento(true);
}
if ($original_reteiva !== $modificado_reteiva || isset($this->nmgp_cmp_readonly['reteiva']) || (isset($bFlagRead_reteiva) && $bFlagRead_reteiva))
{
    $this->ajax_return_values_reteiva(true);
}
if ($original_reteica !== $modificado_reteica || isset($this->nmgp_cmp_readonly['reteica']) || (isset($bFlagRead_reteica) && $bFlagRead_reteica))
{
    $this->ajax_return_values_reteica(true);
}
if ($original_retefuente !== $modificado_retefuente || isset($this->nmgp_cmp_readonly['retefuente']) || (isset($bFlagRead_retefuente) && $bFlagRead_retefuente))
{
    $this->ajax_return_values_retefuente(true);
}
$this->NM_ajax_info['event_field'] = 'retefuente';
form_notadebito_aux_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function reteica_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_subtotal = $this->subtotal;
$original_flete = $this->flete;
$original_valor_nota = $this->valor_nota;
$original_iva = $this->iva;
$original_descuento = $this->descuento;
$original_reteiva = $this->reteiva;
$original_reteica = $this->reteica;
$original_retefuente = $this->retefuente;

$this->calculos();

$modificado_subtotal = $this->subtotal;
$modificado_flete = $this->flete;
$modificado_valor_nota = $this->valor_nota;
$modificado_iva = $this->iva;
$modificado_descuento = $this->descuento;
$modificado_reteiva = $this->reteiva;
$modificado_reteica = $this->reteica;
$modificado_retefuente = $this->retefuente;
$this->nm_formatar_campos('subtotal', 'flete', 'valor_nota', 'iva', 'descuento', 'reteiva', 'reteica', 'retefuente');
if ($original_subtotal !== $modificado_subtotal || isset($this->nmgp_cmp_readonly['subtotal']) || (isset($bFlagRead_subtotal) && $bFlagRead_subtotal))
{
    $this->ajax_return_values_subtotal(true);
}
if ($original_flete !== $modificado_flete || isset($this->nmgp_cmp_readonly['flete']) || (isset($bFlagRead_flete) && $bFlagRead_flete))
{
    $this->ajax_return_values_flete(true);
}
if ($original_valor_nota !== $modificado_valor_nota || isset($this->nmgp_cmp_readonly['valor_nota']) || (isset($bFlagRead_valor_nota) && $bFlagRead_valor_nota))
{
    $this->ajax_return_values_valor_nota(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_descuento !== $modificado_descuento || isset($this->nmgp_cmp_readonly['descuento']) || (isset($bFlagRead_descuento) && $bFlagRead_descuento))
{
    $this->ajax_return_values_descuento(true);
}
if ($original_reteiva !== $modificado_reteiva || isset($this->nmgp_cmp_readonly['reteiva']) || (isset($bFlagRead_reteiva) && $bFlagRead_reteiva))
{
    $this->ajax_return_values_reteiva(true);
}
if ($original_reteica !== $modificado_reteica || isset($this->nmgp_cmp_readonly['reteica']) || (isset($bFlagRead_reteica) && $bFlagRead_reteica))
{
    $this->ajax_return_values_reteica(true);
}
if ($original_retefuente !== $modificado_retefuente || isset($this->nmgp_cmp_readonly['retefuente']) || (isset($bFlagRead_retefuente) && $bFlagRead_retefuente))
{
    $this->ajax_return_values_retefuente(true);
}
$this->NM_ajax_info['event_field'] = 'reteica';
form_notadebito_aux_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function reteiva_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_subtotal = $this->subtotal;
$original_flete = $this->flete;
$original_valor_nota = $this->valor_nota;
$original_iva = $this->iva;
$original_descuento = $this->descuento;
$original_reteiva = $this->reteiva;
$original_reteica = $this->reteica;
$original_retefuente = $this->retefuente;

$this->calculos();

$modificado_subtotal = $this->subtotal;
$modificado_flete = $this->flete;
$modificado_valor_nota = $this->valor_nota;
$modificado_iva = $this->iva;
$modificado_descuento = $this->descuento;
$modificado_reteiva = $this->reteiva;
$modificado_reteica = $this->reteica;
$modificado_retefuente = $this->retefuente;
$this->nm_formatar_campos('subtotal', 'flete', 'valor_nota', 'iva', 'descuento', 'reteiva', 'reteica', 'retefuente');
if ($original_subtotal !== $modificado_subtotal || isset($this->nmgp_cmp_readonly['subtotal']) || (isset($bFlagRead_subtotal) && $bFlagRead_subtotal))
{
    $this->ajax_return_values_subtotal(true);
}
if ($original_flete !== $modificado_flete || isset($this->nmgp_cmp_readonly['flete']) || (isset($bFlagRead_flete) && $bFlagRead_flete))
{
    $this->ajax_return_values_flete(true);
}
if ($original_valor_nota !== $modificado_valor_nota || isset($this->nmgp_cmp_readonly['valor_nota']) || (isset($bFlagRead_valor_nota) && $bFlagRead_valor_nota))
{
    $this->ajax_return_values_valor_nota(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_descuento !== $modificado_descuento || isset($this->nmgp_cmp_readonly['descuento']) || (isset($bFlagRead_descuento) && $bFlagRead_descuento))
{
    $this->ajax_return_values_descuento(true);
}
if ($original_reteiva !== $modificado_reteiva || isset($this->nmgp_cmp_readonly['reteiva']) || (isset($bFlagRead_reteiva) && $bFlagRead_reteiva))
{
    $this->ajax_return_values_reteiva(true);
}
if ($original_reteica !== $modificado_reteica || isset($this->nmgp_cmp_readonly['reteica']) || (isset($bFlagRead_reteica) && $bFlagRead_reteica))
{
    $this->ajax_return_values_reteica(true);
}
if ($original_retefuente !== $modificado_retefuente || isset($this->nmgp_cmp_readonly['retefuente']) || (isset($bFlagRead_retefuente) && $bFlagRead_retefuente))
{
    $this->ajax_return_values_retefuente(true);
}
$this->NM_ajax_info['event_field'] = 'reteiva';
form_notadebito_aux_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function subcentro_onChange()
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
$original_subcentro = $this->subcentro;
$original_mov_dinamico = $this->mov_dinamico;
$original_prefijo = $this->prefijo;
$original_descripcion = $this->descripcion;





$modificado_subcentro = $this->subcentro;
$modificado_mov_dinamico = $this->mov_dinamico;
$modificado_prefijo = $this->prefijo;
$modificado_descripcion = $this->descripcion;
$this->nm_formatar_campos('subcentro', 'mov_dinamico', 'prefijo', 'descripcion');
if ($original_subcentro !== $modificado_subcentro || isset($this->nmgp_cmp_readonly['subcentro']) || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro))
{
    $this->ajax_return_values_subcentro(true);
}
if ($original_mov_dinamico !== $modificado_mov_dinamico || isset($this->nmgp_cmp_readonly['mov_dinamico']) || (isset($bFlagRead_mov_dinamico) && $bFlagRead_mov_dinamico))
{
    $this->ajax_return_values_mov_dinamico(true);
}
if ($original_prefijo !== $modificado_prefijo || isset($this->nmgp_cmp_readonly['prefijo']) || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo))
{
    $this->ajax_return_values_prefijo(true);
}
if ($original_descripcion !== $modificado_descripcion || isset($this->nmgp_cmp_readonly['descripcion']) || (isset($bFlagRead_descripcion) && $bFlagRead_descripcion))
{
    $this->ajax_return_values_descripcion(true);
}
$this->NM_ajax_info['event_field'] = 'subcentro';
form_notadebito_aux_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden,$desc_mov,$obser_mov,$f_doc,$f_movi,$f_vence=NULL,$movi_inv,$mov_ban=0){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

if($f_vence == NULL){
	$momento_actual_movp=date("Y-m-d");
}else{
	$momento_actual_movp=$f_vence;	
	}


$insert_table  = 'mov_proveedor';      
$insert_fields = array(   
'id_causacion' => "'$iden'", 
'descripcion' => "'$desc_mov'",	
'tipo' => "'$movi_inv'",
'valor' => "'$total_cau'", 
'fecha_documento' => "'$f_doc'", 
'provee' => "'$proved'",
'observacion' => "'$obser_mov'",
'empresa_matriz' => "'$this->sc_temp_usr_empresa'",
'fecha_vence' => "'$momento_actual_movp'",	
'fecha_mov' => "'$f_movi'",
'id_banco_mov' => "'$mov_ban'",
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$momento_actual_kardexaf=date('Y-m-d h:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardexaf"; 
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
	$graf=$this->dscaract[0][0];
	$sgraf=$this->dscaract[0][1];
	$maraf=$this->dscaract[0][2];

	$total_kardexaf=abs($cant_kardexaf*$valor_kardexaf);

	$insert_table_kardexaf  = 'existencia_x_cc_af';      
	$insert_fields__kardexaf = array(   
		'fecha' => "'$momento_actual_kardexaf'",
		'tipo_mov' => "'$tipo_mov_kardexaf'",
		'centro_costo' => "'$centro_kardexaf'",
		'articulos' => "'$art_kardexaf'",	
		'documento' => "'$docid_kardexaf'",
		'cantidad' => "'$cant_kardexaf'",	
		'valor_un' => "'$valor_kardexaf'",
		'total' => "'$total_kardexaf'",	
		'factura' => "'$factura_kardexaf'",
		'fechaopera' => "'$momento_actual_kardexaf'",	
		'usuario' => "'$usr_kardexaf'",	
		'matriz' => "'$emp_kardexaf'",
		'tipo_contabilidad' => "'$tipo_cont_kardexaf'",	
		'subcentro' => "'$subcentro_kardexaf'",	
		'observacion' => "'$observacion_kardexaf'",
		'grupo' => "'$graf'",
		'subgrupo' => "'$sgraf'",
		'marca' => "'$maraf'",
	);


	$insert_sql__kardexaf = 'INSERT INTO ' . $insert_table_kardexaf
		. ' ('   . implode(', ', array_keys($insert_fields__kardexaf))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields__kardexaf)) . ')';

	
     $nm_select = $insert_sql__kardexaf; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select naturaleza from puc where cuenta = $cta_in"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nat = array();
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
                      $this->ds_nat[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nat = false;
          $this->ds_nat_erro = $this->Db->ErrorMsg();
      } 
;

	$nat=$this->ds_nat[0][0];

	return $nat;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_autorizacion,resp_autorizacion1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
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
                      $this->ds_an[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_an = false;
          $this->ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_an )){
		foreach($this->ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_dev,resp_dev1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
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
                      $this->ds_an[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_an = false;
          $this->ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_an )){
		foreach($this->ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';


	 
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
												  ,$indiceret,NULL,$this->ds_cuentas[0][3],$caso,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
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
                      $this->ds_pro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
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
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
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


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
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

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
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

				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];

						$vlrfinalpr=($vlr_pro*$valor_iva)/100;

						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$this->ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($serv_cuenta);
						$result_natu=$this->debito_credito($tipo_serv,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
							$sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												$tipo_asi_serv, $indice_serv,0, NULL,$variable_ser,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
						$sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc, 														$tipo_asi_serv,$indice_serv,0,NULL,$variable_ser,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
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
                      $this->ds_pro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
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





		if(($variable_case==6 or $variable_case==177) and $por_base > 0)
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

		if(($variable_case==25 or $variable_case==178)  and $por_base == 0)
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
			if(!empty ($this->ds_pro )){
				for($p=0;$p<$contarpr;$p++){
					$sub_cent=$this->ds_pro[$p][0];
					$vlr_pro=$this->ds_pro[$p][1];

					$vlrfinalpr=($vlr_pro*$valor_iva)/100;

					 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
					$sedepr=$this->ds_sd[0][0];


					$cta_con=$this->traer_cuenta_puc($basegra);
					$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
						$sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

				}

			}else{	

				$cta_con=$this->traer_cuenta_puc($basegra);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
					$sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
					0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
			}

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
				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];

						$vlrfinalpr=($vlr_pro*$valor_iva)/100;

						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$this->ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($basegra);
						$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
							$sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($cta_dafault);
					$result_natu=$this->debito_credito($tipo_con,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
					  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
					  0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
				}
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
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


		 
      $nm_select = "select  (COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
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
		$tot_iva=round($this->ds_ivagru[0][0]);
		$base_iva=$this->ds_ivagru[0][1];




		if($iva_comp > 0)
		{


			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			$observ_finalivag=$observ_ivag.' '."IVA del ".$this->ds_cuentas[0][1].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
				$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
				$this->ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);



		}
		else
		{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
				$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
				$this->ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);

		}



	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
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

				$resultado=round(($val*$this->descuento)/100);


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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM 
		promociones WHERE id = id_pro) = 1)"; 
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
      $this->ds_porce = array();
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
                      $this->ds_porce[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_porce = false;
          $this->ds_porce_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($this->ds_porce )) ? $this->ds_porce[0][0] : 0;

					$obj_prom = [
						"id" => $promo_obj[0],
						"nombre" => $promo_obj[1],
						"tipo" => $promo_obj[4],
						"valor_tope" => $promo_obj[7],
						"val_porcentaje" => $val_porcen,
						"dias" => $promo_obj[11],
						"fecha_final" => $promo_obj[3],
						"hora_final" => $promo_obj[10],
						"tipo_promo" => $promo_obj[6]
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  


	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC LIMIT 1"; 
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



	if(!empty($this->dsinv ))
	{
		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinternadev and 		`articulo`=$cauarticulo_libinternadev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$this->ds_bc[0][0]-$cantidad_1_libinternadev;
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=$cant_antigua_libinterna, 									c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 														cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 												costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;



	}
	else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$detalles_form = $this->detalles_formulario($id_formulario);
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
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



	if(!empty($this->dsinv ))
	{
		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinterna and 			`articulo`=$cauarticulo_libinterna"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$this->ds_bc[0][0]-$cantidad_1_libinterna;
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=$cant_antigua_libinterna, 									c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 														cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 													total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 												costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;



	}
	else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 

	}



	if($tipocontabilidad_libinterna==1)	
	{
		$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	 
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
	 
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	
	$validar = 0;
	$obj_consecutivo = [];
	$log_errores = "";
	$paramm = null;
	if($pref == null){
		$obj_consecutivo["con_prefijo"] = true;
		
		 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id, (select nombre from movimientos_inventario where 
		id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
		id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve limit 1"; 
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
		$paramm = $this->ds_conse ;
		if(empty($this->ds_conse )){
			 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id,(select nombre from movimientos_inventario 
			where id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
			id_formulario=$formulario and subcentro=$subcen and mov_inventario=0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse1 = false;
          $this->ds_conse1_erro = $this->Db->ErrorMsg();
      } 
;
			$paramm = $this->ds_conse1 ;
			if(empty($this->ds_conse1 )){
				$obj_consecutivo["con_prefijo"] = false;
				$validar = 1;
				 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form 
				where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse2 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse2[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse2 = false;
          $this->ds_conse2_erro = $this->Db->ErrorMsg();
      } 
;
				$paramm = $this->ds_conse2 ;
			}
		}

	}

	if(!empty($paramm)){

		$obj_consecutivo["mov_dinamico"] = $paramm[0][0];
		$obj_consecutivo["descripcion"] = $paramm[0][1];
		$obj_consecutivo["fuente_contable"] = $paramm[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;
		

		if($pref == null){
			if(!empty($paramm[0][2])){
				if($validar==1){
					 
      $nm_select = "SELECT prefijo,consecutivo FROM fuentes_contables WHERE id=".$paramm[0][2]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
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
					$obj_consecutivo["conse_actual"] = (int)$this->ds_consecutivo[0][1];
					$obj_consecutivo["estado"] = "ok";
					$obj_consecutivo["prefijo"] = (!empty($this->ds_consecutivo[0][0])) ? $this->ds_consecutivo[0][0] : '';
				}else{
					$obj_consecutivo["prefijo"] = $paramm[0][5];
					$obj_consecutivo["id_pref"] = $paramm[0][3];
					$obj_consecutivo["conse_actual"] = $paramm[0][4];
					$obj_consecutivo["estado"] = "ok";
				}
			}else{
				$log_errores .= "El movimiento no tiene fuente contable.";
				$obj_consecutivo["estado"] = "error";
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	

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
                form_notadebito_aux_mob_pack_ajax_response();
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$this->prefijo')"; 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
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

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  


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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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

		$result_res["fecha_ven"] = $fecha_vence;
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	 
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
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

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
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select redondear from empresa  where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_redon = array();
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
                      $this->ds_redon[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_redon = false;
          $this->ds_redon_erro = $this->Db->ErrorMsg();
      } 
;
	$vr_red=$this->ds_redon[0][0];


	 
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

			if($vr_red > 0){
				$y= round($valor_venta / $vr_red);

				$valor_venta= $y * $vr_red ;

			}

			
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
                form_notadebito_aux_mob_pack_ajax_response();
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

			if($vr_red > 0){
				$y= round($valor_venta / $vr_red);

				$valor_venta= $y * $vr_red ;

			}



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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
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
		 
      $nm_select = "select porcentaje,base from tabla_iva where id =$id_reteiva"; 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  	


	$insert_table1  = 'calendar';      
	$insert_fields1 = array(   
		'title' => "'$titulo'",
		'description' => "'$this->descripcion'",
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';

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
			'iddocumento' => "'$identificacion_as'", 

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
                form_notadebito_aux_mob_pack_ajax_response();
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
                form_notadebito_aux_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_notadebito_aux_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
        form_notadebito_aux_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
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
							$xsub = $this->subfijo($xaux); 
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
							$xsub = $this->subfijo($xaux);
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
						$xsub = $this->subfijo($xaux);
						$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
					} 
					break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_notadebito_aux_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_notadebito_aux_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
   if ($this->documento != "" && $this->documento != "none")   
   { 
       $sTmpExtension = pathinfo($this->documento, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_documento = 'sc_documento_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux']['download_filenames'][$sTmpFile_documento] = $this->documento;
   } 
        $this->initFormPages();
        include_once("form_notadebito_aux_mob_form0.php");
        include_once("form_notadebito_aux_mob_form1.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'Pag2' => '1',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                        ),
                        'Pag2' => array(
                                3 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag2',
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

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['csrf_token'];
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

   function Form_lookup_concepto()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id, descripcion  FROM nota_credito_concepto  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_concepto'][] = $rs->fields[0];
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
   function Form_lookup_subcentro()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "select SCC.id, concat(SCC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SCC.id_sede),'CC')) FROM empresa_subcentrocosto as SCC";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
   function Form_lookup_mov_dinamico()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion)  FROM movimientos_form where (formulario=4) ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   function Form_lookup_centrocosto()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_idtfaltante = $this->idtfaltante;
   $old_value_iddevolucion = $this->iddevolucion;
   $old_value_proveedor = $this->proveedor;
   $old_value_tipo_cuenta = $this->tipo_cuenta;
   $old_value_fechanotaprovee = $this->fechanotaprovee;
   $old_value_cantitems = $this->cantitems;
   $old_value_estado = $this->estado;
   $old_value_retefuente = $this->retefuente;
   $old_value_subtotal = $this->subtotal;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_iva = $this->iva;
   $old_value_flete = $this->flete;
   $old_value_valor_nota = $this->valor_nota;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_idtfaltante = $this->idtfaltante;
   $unformatted_value_iddevolucion = $this->iddevolucion;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tipo_cuenta = $this->tipo_cuenta;
   $unformatted_value_fechanotaprovee = $this->fechanotaprovee;
   $unformatted_value_cantitems = $this->cantitems;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_subtotal = $this->subtotal;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_valor_nota = $this->valor_nota;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  where idmatriz=" . $_SESSION['usr_empresa'] . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->idtfaltante = $old_value_idtfaltante;
   $this->iddevolucion = $old_value_iddevolucion;
   $this->proveedor = $old_value_proveedor;
   $this->tipo_cuenta = $old_value_tipo_cuenta;
   $this->fechanotaprovee = $old_value_fechanotaprovee;
   $this->cantitems = $old_value_cantitems;
   $this->estado = $old_value_estado;
   $this->retefuente = $old_value_retefuente;
   $this->subtotal = $old_value_subtotal;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->iva = $old_value_iva;
   $this->flete = $old_value_flete;
   $this->valor_nota = $old_value_valor_nota;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['Lookup_centrocosto'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_notadebito_aux_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "idt", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "nota", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "factura", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_concepto($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "concepto", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "proveedor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valor_nota", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "idtfaltante", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fechanotaprovee", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "documento", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter_form'] . " and (idt=" . $_SESSION['idnot'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where idt=" . $_SESSION['idnot'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_notadebito_aux_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['total'] = $qt_geral_reg_form_notadebito_aux_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_notadebito_aux_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_notadebito_aux_mob_pack_ajax_response();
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
      $nm_numeric[] = "idt";$nm_numeric[] = "concepto";$nm_numeric[] = "proveedor";$nm_numeric[] = "valor_nota";$nm_numeric[] = "idtfaltante";$nm_numeric[] = "reteica";$nm_numeric[] = "reteiva";$nm_numeric[] = "retefuente";$nm_numeric[] = "flete";$nm_numeric[] = "iva";$nm_numeric[] = "descuento";$nm_numeric[] = "base";$nm_numeric[] = "base_sin_iva";$nm_numeric[] = "tipo_cuenta";$nm_numeric[] = "subtotal";$nm_numeric[] = "centrocosto";$nm_numeric[] = "cantitems";$nm_numeric[] = "valor_bruto";$nm_numeric[] = "base_calculo";$nm_numeric[] = "base_con_iva";$nm_numeric[] = "bruto_sin_iva";$nm_numeric[] = "otros_dscto_excento";$nm_numeric[] = "otros_dscto_gravado";$nm_numeric[] = "estado";$nm_numeric[] = "subcentro";$nm_numeric[] = "iddevolucion";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha'] = "date";$Nm_datas['fechanotaprovee'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['SC_sep_date1'];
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
   function SC_lookup_concepto($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT descripcion, id FROM nota_credito_concepto WHERE (descripcion LIKE '%$campo%')" ; 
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
   function SC_lookup_proveedor($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social, idproveedores FROM proveedores WHERE (identificacion + ' ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion,' ',razon_social), idproveedores FROM proveedores WHERE (concat(identificacion,' ',razon_social) LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' '&razon_social, idproveedores FROM proveedores WHERE (identificacion&' '&razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social, idproveedores FROM proveedores WHERE (identificacion||' '||razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razon_social, idproveedores FROM proveedores WHERE (identificacion + ' ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social, idproveedores FROM proveedores WHERE (identificacion||' '||razon_social LIKE '%$campo%')" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' '||razon_social, idproveedores FROM proveedores WHERE (identificacion||' '||razon_social LIKE '%$campo%')" ; 
      } 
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
       $nmgp_saida_form = "form_notadebito_aux_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_notadebito_aux_mob_fim.php";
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
       form_notadebito_aux_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_aux_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_notadebito_aux_mob_pack_ajax_response();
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
       form_notadebito_aux_mob_pack_ajax_response();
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

<?php
//
class proveedor_centrocosto_mob_apl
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
   var $idproveedores;
   var $codigoproveedor;
   var $tipoidentificacion;
   var $tipoidentificacion_1;
   var $identificacion;
   var $digito_verifica;
   var $primer_nombre;
   var $segundo_nombre;
   var $primer_apellido;
   var $segundo_apellido;
   var $razon_social;
   var $nom_comercial;
   var $direccion;
   var $pais;
   var $pais_1;
   var $departamento;
   var $departamento_1;
   var $municipio;
   var $municipio_1;
   var $telefono_empresa;
   var $contacto;
   var $cargo_contacto;
   var $telefono_contacto;
   var $correo_contacto;
   var $pagina_web;
   var $representante_legal;
   var $actividad_ciiu;
   var $actividad_ciiu_1;
   var $banco;
   var $banco_1;
   var $sucursal;
   var $sucursal_1;
   var $tipo_cuenta;
   var $tipo_cuenta_1;
   var $numero_cuenta;
   var $estado;
   var $estado_1;
   var $cupo_credito;
   var $termino_pago;
   var $impuestos;
   var $impuestos_1;
   var $dsctopie;
   var $dsctopronto;
   var $regimen;
   var $regimen_1;
   var $centrocostop;
   var $tiempoentrega;
   var $calificacion;
   var $descrip;
   var $docu;
   var $otras;
   var $otr;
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
          if (isset($this->NM_ajax_info['param']['actividad_ciiu']))
          {
              $this->actividad_ciiu = $this->NM_ajax_info['param']['actividad_ciiu'];
          }
          if (isset($this->NM_ajax_info['param']['banco']))
          {
              $this->banco = $this->NM_ajax_info['param']['banco'];
          }
          if (isset($this->NM_ajax_info['param']['calificacion']))
          {
              $this->calificacion = $this->NM_ajax_info['param']['calificacion'];
          }
          if (isset($this->NM_ajax_info['param']['cargo_contacto']))
          {
              $this->cargo_contacto = $this->NM_ajax_info['param']['cargo_contacto'];
          }
          if (isset($this->NM_ajax_info['param']['codigoproveedor']))
          {
              $this->codigoproveedor = $this->NM_ajax_info['param']['codigoproveedor'];
          }
          if (isset($this->NM_ajax_info['param']['contacto']))
          {
              $this->contacto = $this->NM_ajax_info['param']['contacto'];
          }
          if (isset($this->NM_ajax_info['param']['correo_contacto']))
          {
              $this->correo_contacto = $this->NM_ajax_info['param']['correo_contacto'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['cupo_credito']))
          {
              $this->cupo_credito = $this->NM_ajax_info['param']['cupo_credito'];
          }
          if (isset($this->NM_ajax_info['param']['departamento']))
          {
              $this->departamento = $this->NM_ajax_info['param']['departamento'];
          }
          if (isset($this->NM_ajax_info['param']['descrip']))
          {
              $this->descrip = $this->NM_ajax_info['param']['descrip'];
          }
          if (isset($this->NM_ajax_info['param']['digito_verifica']))
          {
              $this->digito_verifica = $this->NM_ajax_info['param']['digito_verifica'];
          }
          if (isset($this->NM_ajax_info['param']['direccion']))
          {
              $this->direccion = $this->NM_ajax_info['param']['direccion'];
          }
          if (isset($this->NM_ajax_info['param']['docu']))
          {
              $this->docu = $this->NM_ajax_info['param']['docu'];
          }
          if (isset($this->NM_ajax_info['param']['dsctopie']))
          {
              $this->dsctopie = $this->NM_ajax_info['param']['dsctopie'];
          }
          if (isset($this->NM_ajax_info['param']['dsctopronto']))
          {
              $this->dsctopronto = $this->NM_ajax_info['param']['dsctopronto'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['identificacion']))
          {
              $this->identificacion = $this->NM_ajax_info['param']['identificacion'];
          }
          if (isset($this->NM_ajax_info['param']['idproveedores']))
          {
              $this->idproveedores = $this->NM_ajax_info['param']['idproveedores'];
          }
          if (isset($this->NM_ajax_info['param']['impuestos']))
          {
              $this->impuestos = $this->NM_ajax_info['param']['impuestos'];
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
          if (isset($this->NM_ajax_info['param']['nom_comercial']))
          {
              $this->nom_comercial = $this->NM_ajax_info['param']['nom_comercial'];
          }
          if (isset($this->NM_ajax_info['param']['numero_cuenta']))
          {
              $this->numero_cuenta = $this->NM_ajax_info['param']['numero_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['otr']))
          {
              $this->otr = $this->NM_ajax_info['param']['otr'];
          }
          if (isset($this->NM_ajax_info['param']['otras']))
          {
              $this->otras = $this->NM_ajax_info['param']['otras'];
          }
          if (isset($this->NM_ajax_info['param']['pagina_web']))
          {
              $this->pagina_web = $this->NM_ajax_info['param']['pagina_web'];
          }
          if (isset($this->NM_ajax_info['param']['pais']))
          {
              $this->pais = $this->NM_ajax_info['param']['pais'];
          }
          if (isset($this->NM_ajax_info['param']['primer_apellido']))
          {
              $this->primer_apellido = $this->NM_ajax_info['param']['primer_apellido'];
          }
          if (isset($this->NM_ajax_info['param']['primer_nombre']))
          {
              $this->primer_nombre = $this->NM_ajax_info['param']['primer_nombre'];
          }
          if (isset($this->NM_ajax_info['param']['razon_social']))
          {
              $this->razon_social = $this->NM_ajax_info['param']['razon_social'];
          }
          if (isset($this->NM_ajax_info['param']['regimen']))
          {
              $this->regimen = $this->NM_ajax_info['param']['regimen'];
          }
          if (isset($this->NM_ajax_info['param']['representante_legal']))
          {
              $this->representante_legal = $this->NM_ajax_info['param']['representante_legal'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['segundo_apellido']))
          {
              $this->segundo_apellido = $this->NM_ajax_info['param']['segundo_apellido'];
          }
          if (isset($this->NM_ajax_info['param']['segundo_nombre']))
          {
              $this->segundo_nombre = $this->NM_ajax_info['param']['segundo_nombre'];
          }
          if (isset($this->NM_ajax_info['param']['sucursal']))
          {
              $this->sucursal = $this->NM_ajax_info['param']['sucursal'];
          }
          if (isset($this->NM_ajax_info['param']['telefono_contacto']))
          {
              $this->telefono_contacto = $this->NM_ajax_info['param']['telefono_contacto'];
          }
          if (isset($this->NM_ajax_info['param']['telefono_empresa']))
          {
              $this->telefono_empresa = $this->NM_ajax_info['param']['telefono_empresa'];
          }
          if (isset($this->NM_ajax_info['param']['termino_pago']))
          {
              $this->termino_pago = $this->NM_ajax_info['param']['termino_pago'];
          }
          if (isset($this->NM_ajax_info['param']['tiempoentrega']))
          {
              $this->tiempoentrega = $this->NM_ajax_info['param']['tiempoentrega'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta']))
          {
              $this->tipo_cuenta = $this->NM_ajax_info['param']['tipo_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['tipoidentificacion']))
          {
              $this->tipoidentificacion = $this->NM_ajax_info['param']['tipoidentificacion'];
          }
          if (isset($this->NM_ajax_info['param']['ul_info_docu']))
          {
              $this->ul_info_docu = $this->NM_ajax_info['param']['ul_info_docu'];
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
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['embutida_parms']);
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
                 nm_limpa_str_proveedor_centrocosto_mob($cadapar[1]);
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
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new proveedor_centrocosto_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['proveedor_centrocosto_mob']['upload_field_info']['docu'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'proveedor_centrocosto_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'multi',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['proveedor_centrocosto_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['proveedor_centrocosto_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['proveedor_centrocosto_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['proveedor_centrocosto_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('proveedor_centrocosto_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['proveedor_centrocosto_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Proveedores";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "proveedor_centrocosto_mob")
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
      $this->Ini->Img_mupload_pending  = "" == trim($str_img_mupload_pending)  ? "" : $str_img_mupload_pending;
      $this->Ini->Img_mupload_finished = "" == trim($str_img_mupload_finished) ? "" : $str_img_mupload_finished;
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


      $_SESSION['scriptcase']['error_icon']['proveedor_centrocosto_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['proveedor_centrocosto_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_orig'] = " where centrocostop=" . $_SESSION['usr_empresa'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_pesq'] = " where centrocostop=" . $_SESSION['usr_empresa'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['proveedor_centrocosto_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['proveedor_centrocosto_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['proveedor_centrocosto_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form'];
          if (!isset($this->idproveedores)){$this->idproveedores = $this->nmgp_dados_form['idproveedores'];} 
          if (!isset($this->centrocostop)){$this->centrocostop = $this->nmgp_dados_form['centrocostop'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("proveedor_centrocosto_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'proveedor_centrocosto_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'proveedor_centrocosto_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'proveedor_centrocosto/proveedor_centrocosto_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "proveedor_centrocosto_mob_erro.class.php"); 
      }
      $this->Erro      = new proveedor_centrocosto_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao']))
         { 
             if ($this->idproveedores != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['proveedor_centrocosto_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_otros_cotactos_proveedor_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_otros_cotactos_proveedor_mob') . "/form_otros_cotactos_proveedor_mob_apl.php");
          $this->form_otros_cotactos_proveedor_mob = new form_otros_cotactos_proveedor_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_sucursal_proveedor_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_sucursal_proveedor_mob') . "/form_sucursal_proveedor_mob_apl.php");
          $this->form_sucursal_proveedor_mob = new form_sucursal_proveedor_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->codigoproveedor)) { $this->nm_limpa_alfa($this->codigoproveedor); }
      if (isset($this->tipoidentificacion)) { $this->nm_limpa_alfa($this->tipoidentificacion); }
      if (isset($this->identificacion)) { $this->nm_limpa_alfa($this->identificacion); }
      if (isset($this->digito_verifica)) { $this->nm_limpa_alfa($this->digito_verifica); }
      if (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
      if (isset($this->segundo_nombre)) { $this->nm_limpa_alfa($this->segundo_nombre); }
      if (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
      if (isset($this->segundo_apellido)) { $this->nm_limpa_alfa($this->segundo_apellido); }
      if (isset($this->razon_social)) { $this->nm_limpa_alfa($this->razon_social); }
      if (isset($this->nom_comercial)) { $this->nm_limpa_alfa($this->nom_comercial); }
      if (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
      if (isset($this->pais)) { $this->nm_limpa_alfa($this->pais); }
      if (isset($this->departamento)) { $this->nm_limpa_alfa($this->departamento); }
      if (isset($this->municipio)) { $this->nm_limpa_alfa($this->municipio); }
      if (isset($this->telefono_empresa)) { $this->nm_limpa_alfa($this->telefono_empresa); }
      if (isset($this->contacto)) { $this->nm_limpa_alfa($this->contacto); }
      if (isset($this->cargo_contacto)) { $this->nm_limpa_alfa($this->cargo_contacto); }
      if (isset($this->telefono_contacto)) { $this->nm_limpa_alfa($this->telefono_contacto); }
      if (isset($this->correo_contacto)) { $this->nm_limpa_alfa($this->correo_contacto); }
      if (isset($this->pagina_web)) { $this->nm_limpa_alfa($this->pagina_web); }
      if (isset($this->representante_legal)) { $this->nm_limpa_alfa($this->representante_legal); }
      if (isset($this->actividad_ciiu)) { $this->nm_limpa_alfa($this->actividad_ciiu); }
      if (isset($this->banco)) { $this->nm_limpa_alfa($this->banco); }
      if (isset($this->sucursal)) { $this->nm_limpa_alfa($this->sucursal); }
      if (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
      if (isset($this->numero_cuenta)) { $this->nm_limpa_alfa($this->numero_cuenta); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->cupo_credito)) { $this->nm_limpa_alfa($this->cupo_credito); }
      if (isset($this->termino_pago)) { $this->nm_limpa_alfa($this->termino_pago); }
      if (isset($this->impuestos)) { $this->nm_limpa_alfa($this->impuestos); }
      if (isset($this->dsctopie)) { $this->nm_limpa_alfa($this->dsctopie); }
      if (isset($this->dsctopronto)) { $this->nm_limpa_alfa($this->dsctopronto); }
      if (isset($this->regimen)) { $this->nm_limpa_alfa($this->regimen); }
      if (isset($this->tiempoentrega)) { $this->nm_limpa_alfa($this->tiempoentrega); }
      if (isset($this->calificacion)) { $this->nm_limpa_alfa($this->calificacion); }
      if (isset($this->otras)) { $this->nm_limpa_alfa($this->otras); }
      if (isset($this->otr)) { $this->nm_limpa_alfa($this->otr); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- tiempoentrega
      $this->field_config['tiempoentrega']               = array();
      $this->field_config['tiempoentrega']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tiempoentrega']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tiempoentrega']['symbol_dec'] = '';
      $this->field_config['tiempoentrega']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tiempoentrega']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- calificacion
      $this->field_config['calificacion']               = array();
      $this->field_config['calificacion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['calificacion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['calificacion']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['calificacion']['symbol_mon'] = '';
      $this->field_config['calificacion']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['calificacion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- cupo_credito
      $this->field_config['cupo_credito']               = array();
      $this->field_config['cupo_credito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cupo_credito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cupo_credito']['symbol_dec'] = '';
      $this->field_config['cupo_credito']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cupo_credito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- termino_pago
      $this->field_config['termino_pago']               = array();
      $this->field_config['termino_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['termino_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['termino_pago']['symbol_dec'] = '';
      $this->field_config['termino_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['termino_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dsctopie
      $this->field_config['dsctopie']               = array();
      $this->field_config['dsctopie']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dsctopie']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dsctopie']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['dsctopie']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dsctopie']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dsctopronto
      $this->field_config['dsctopronto']               = array();
      $this->field_config['dsctopronto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dsctopronto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dsctopronto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['dsctopronto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dsctopronto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idproveedores
      $this->field_config['idproveedores']               = array();
      $this->field_config['idproveedores']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idproveedores']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idproveedores']['symbol_dec'] = '';
      $this->field_config['idproveedores']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idproveedores']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- centrocostop
      $this->field_config['centrocostop']               = array();
      $this->field_config['centrocostop']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['centrocostop']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['centrocostop']['symbol_dec'] = '';
      $this->field_config['centrocostop']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['centrocostop']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Gera_log_access'] = false;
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
          if ('validate_codigoproveedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codigoproveedor');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          if ('validate_tipoidentificacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipoidentificacion');
          }
          if ('validate_identificacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'identificacion');
          }
          if ('validate_digito_verifica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'digito_verifica');
          }
          if ('validate_primer_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_nombre');
          }
          if ('validate_segundo_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'segundo_nombre');
          }
          if ('validate_primer_apellido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_apellido');
          }
          if ('validate_segundo_apellido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'segundo_apellido');
          }
          if ('validate_razon_social' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'razon_social');
          }
          if ('validate_nom_comercial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nom_comercial');
          }
          if ('validate_direccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'direccion');
          }
          if ('validate_pais' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pais');
          }
          if ('validate_departamento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'departamento');
          }
          if ('validate_municipio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'municipio');
          }
          if ('validate_representante_legal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'representante_legal');
          }
          if ('validate_regimen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'regimen');
          }
          if ('validate_actividad_ciiu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'actividad_ciiu');
          }
          if ('validate_descrip' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descrip');
          }
          if ('validate_banco' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'banco');
          }
          if ('validate_sucursal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sucursal');
          }
          if ('validate_tipo_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta');
          }
          if ('validate_numero_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_cuenta');
          }
          if ('validate_tiempoentrega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempoentrega');
          }
          if ('validate_calificacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'calificacion');
          }
          if ('validate_cupo_credito' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cupo_credito');
          }
          if ('validate_termino_pago' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'termino_pago');
          }
          if ('validate_dsctopie' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dsctopie');
          }
          if ('validate_dsctopronto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dsctopronto');
          }
          if ('validate_impuestos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'impuestos');
          }
          if ('validate_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'contacto');
          }
          if ('validate_cargo_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cargo_contacto');
          }
          if ('validate_telefono_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'telefono_contacto');
          }
          if ('validate_correo_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'correo_contacto');
          }
          if ('validate_telefono_empresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'telefono_empresa');
          }
          if ('validate_pagina_web' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pagina_web');
          }
          if ('validate_otr' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otr');
          }
          if ('validate_otras' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otras');
          }
          if ('validate_docu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'docu');
          }
          proveedor_centrocosto_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_actividad_ciiu_onchange' == $this->NM_ajax_opcao)
          {
              $this->actividad_ciiu_onChange();
          }
          if ('event_tipoidentificacion_onchange' == $this->NM_ajax_opcao)
          {
              $this->tipoidentificacion_onChange();
          }
          proveedor_centrocosto_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->estado))
          {
              $x = 0; 
              $this->estado_1 = $this->estado;
              $this->estado = ""; 
              if ($this->estado_1 != "") 
              { 
                  foreach ($this->estado_1 as $dados_estado_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->estado .= ";";
                      } 
                      $this->estado .= $dados_estado_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->impuestos))
          {
              $x = 0; 
              $this->impuestos_1 = $this->impuestos;
              $this->impuestos = ""; 
              if ($this->impuestos_1 != "") 
              { 
                  foreach ($this->impuestos_1 as $dados_impuestos_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->impuestos .= ";";
                      } 
                      $this->impuestos .= $dados_impuestos_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['primer_nombre']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->primer_nombre = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['primer_nombre'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['segundo_nombre']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->segundo_nombre = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['segundo_nombre'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['primer_apellido']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->primer_apellido = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['primer_apellido'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['segundo_apellido']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->segundo_apellido = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']['segundo_apellido'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              proveedor_centrocosto_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  proveedor_centrocosto_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          proveedor_centrocosto_mob_pack_ajax_response();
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
          proveedor_centrocosto_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'proveedor_centrocosto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'proveedor_centrocosto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'proveedor_centrocosto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               proveedor_centrocosto_mob_pack_ajax_response();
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
           case 'codigoproveedor':
               return "Código";
               break;
           case 'estado':
               return "";
               break;
           case 'tipoidentificacion':
               return "Tipo Documento";
               break;
           case 'identificacion':
               return "Identificación";
               break;
           case 'digito_verifica':
               return "Dígito Verificación";
               break;
           case 'primer_nombre':
               return "Primer Nombre";
               break;
           case 'segundo_nombre':
               return "Segundo Nombre";
               break;
           case 'primer_apellido':
               return "Primer Apellido";
               break;
           case 'segundo_apellido':
               return "Segundo Apellido";
               break;
           case 'razon_social':
               return "Razón Social";
               break;
           case 'nom_comercial':
               return "Nombre Comercial";
               break;
           case 'direccion':
               return "Dirección";
               break;
           case 'pais':
               return "País";
               break;
           case 'departamento':
               return "Departamento";
               break;
           case 'municipio':
               return "Municipio";
               break;
           case 'representante_legal':
               return "Representante Legal";
               break;
           case 'regimen':
               return "Regimen Tributario";
               break;
           case 'actividad_ciiu':
               return "Actividad Económica CIIU";
               break;
           case 'descrip':
               return "";
               break;
           case 'banco':
               return "Banco";
               break;
           case 'sucursal':
               return "Sucursal";
               break;
           case 'tipo_cuenta':
               return "Tipo Cuenta";
               break;
           case 'numero_cuenta':
               return "Número Cuenta";
               break;
           case 'tiempoentrega':
               return "Tiempo de entrega (días)";
               break;
           case 'calificacion':
               return "Calificación";
               break;
           case 'cupo_credito':
               return "Cupo Crédito";
               break;
           case 'termino_pago':
               return "Término Pago (días)";
               break;
           case 'dsctopie':
               return "Desto. Pie/Fact. (%)";
               break;
           case 'dsctopronto':
               return "Desto. Pronto/Pago (%)";
               break;
           case 'impuestos':
               return "";
               break;
           case 'contacto':
               return "Contacto";
               break;
           case 'cargo_contacto':
               return "Cargo Contacto";
               break;
           case 'telefono_contacto':
               return "Teléfono Contacto";
               break;
           case 'correo_contacto':
               return "Correo Contacto";
               break;
           case 'telefono_empresa':
               return "Teléfono Empresa";
               break;
           case 'pagina_web':
               return "Página Web";
               break;
           case 'otr':
               return "";
               break;
           case 'otras':
               return "";
               break;
           case 'docu':
               return "";
               break;
           case 'idproveedores':
               return "Idproveedores";
               break;
           case 'centrocostop':
               return "Centro de Costo";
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
              if (!isset($this->NM_ajax_info['errList']['geral_proveedor_centrocosto_mob']) || !is_array($this->NM_ajax_info['errList']['geral_proveedor_centrocosto_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_proveedor_centrocosto_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_proveedor_centrocosto_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'codigoproveedor' == $filtro)
        $this->ValidateField_codigoproveedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipoidentificacion' == $filtro)
        $this->ValidateField_tipoidentificacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'identificacion' == $filtro)
        $this->ValidateField_identificacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'digito_verifica' == $filtro)
        $this->ValidateField_digito_verifica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_nombre' == $filtro)
        $this->ValidateField_primer_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'segundo_nombre' == $filtro)
        $this->ValidateField_segundo_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_apellido' == $filtro)
        $this->ValidateField_primer_apellido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'segundo_apellido' == $filtro)
        $this->ValidateField_segundo_apellido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'razon_social' == $filtro)
        $this->ValidateField_razon_social($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nom_comercial' == $filtro)
        $this->ValidateField_nom_comercial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'direccion' == $filtro)
        $this->ValidateField_direccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pais' == $filtro)
        $this->ValidateField_pais($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'departamento' == $filtro)
        $this->ValidateField_departamento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'municipio' == $filtro)
        $this->ValidateField_municipio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'representante_legal' == $filtro)
        $this->ValidateField_representante_legal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'regimen' == $filtro)
        $this->ValidateField_regimen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'actividad_ciiu' == $filtro)
        $this->ValidateField_actividad_ciiu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descrip' == $filtro)
        $this->ValidateField_descrip($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'banco' == $filtro)
        $this->ValidateField_banco($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sucursal' == $filtro)
        $this->ValidateField_sucursal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta' == $filtro)
        $this->ValidateField_tipo_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_cuenta' == $filtro)
        $this->ValidateField_numero_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempoentrega' == $filtro)
        $this->ValidateField_tiempoentrega($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'calificacion' == $filtro)
        $this->ValidateField_calificacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cupo_credito' == $filtro)
        $this->ValidateField_cupo_credito($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'termino_pago' == $filtro)
        $this->ValidateField_termino_pago($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dsctopie' == $filtro)
        $this->ValidateField_dsctopie($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dsctopronto' == $filtro)
        $this->ValidateField_dsctopronto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'impuestos' == $filtro)
        $this->ValidateField_impuestos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'contacto' == $filtro)
        $this->ValidateField_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cargo_contacto' == $filtro)
        $this->ValidateField_cargo_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'telefono_contacto' == $filtro)
        $this->ValidateField_telefono_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'correo_contacto' == $filtro)
        $this->ValidateField_correo_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'telefono_empresa' == $filtro)
        $this->ValidateField_telefono_empresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pagina_web' == $filtro)
        $this->ValidateField_pagina_web($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otr' == $filtro)
        $this->ValidateField_otr($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otras' == $filtro)
        $this->ValidateField_otras($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'docu' == $filtro)
        $this->ValidateField_docu($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_codigoproveedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->codigoproveedor) > 45) 
          { 
              $Campos_Crit .= "Código " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['codigoproveedor']))
              {
                  $Campos_Erros['codigoproveedor'] = array();
              }
              $Campos_Erros['codigoproveedor'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['codigoproveedor']) || !is_array($this->NM_ajax_info['errList']['codigoproveedor']))
              {
                  $this->NM_ajax_info['errList']['codigoproveedor'] = array();
              }
              $this->NM_ajax_info['errList']['codigoproveedor'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_codigoproveedor

    function ValidateField_estado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estado == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->estado))
          {
              $x = 0; 
              $this->estado_1 = array(); 
              foreach ($this->estado as $ind => $dados_estado_1 ) 
              {
                  if ($dados_estado_1 != "") 
                  {
                      $this->estado_1[] = $dados_estado_1;
                  } 
              } 
              $this->estado = ""; 
              foreach ($this->estado_1 as $dados_estado_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->estado .= ";";
                   } 
                   $this->estado .= $dados_estado_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
    } // ValidateField_estado

    function ValidateField_tipoidentificacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipoidentificacion == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['tipoidentificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['tipoidentificacion'] == "on"))
      {
          $Campos_Falta[] = "Tipo Documento" ; 
          if (!isset($Campos_Erros['tipoidentificacion']))
          {
              $Campos_Erros['tipoidentificacion'] = array();
          }
          $Campos_Erros['tipoidentificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['tipoidentificacion']) || !is_array($this->NM_ajax_info['errList']['tipoidentificacion']))
          {
              $this->NM_ajax_info['errList']['tipoidentificacion'] = array();
          }
          $this->NM_ajax_info['errList']['tipoidentificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->tipoidentificacion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']) && !in_array($this->tipoidentificacion, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipoidentificacion']))
              {
                  $Campos_Erros['tipoidentificacion'] = array();
              }
              $Campos_Erros['tipoidentificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipoidentificacion']) || !is_array($this->NM_ajax_info['errList']['tipoidentificacion']))
              {
                  $this->NM_ajax_info['errList']['tipoidentificacion'] = array();
              }
              $this->NM_ajax_info['errList']['tipoidentificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_tipoidentificacion

    function ValidateField_identificacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['identificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['identificacion'] == "on")) 
      { 
          if ($this->identificacion == "")  
          { 
              $Campos_Falta[] =  "Identificación" ; 
              if (!isset($Campos_Erros['identificacion']))
              {
                  $Campos_Erros['identificacion'] = array();
              }
              $Campos_Erros['identificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['identificacion']) || !is_array($this->NM_ajax_info['errList']['identificacion']))
                  {
                      $this->NM_ajax_info['errList']['identificacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['identificacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->identificacion) > 45) 
          { 
              $Campos_Crit .= "Identificación " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['identificacion']))
              {
                  $Campos_Erros['identificacion'] = array();
              }
              $Campos_Erros['identificacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['identificacion']) || !is_array($this->NM_ajax_info['errList']['identificacion']))
              {
                  $this->NM_ajax_info['errList']['identificacion'] = array();
              }
              $this->NM_ajax_info['errList']['identificacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_identificacion

    function ValidateField_digito_verifica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['digito_verifica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['digito_verifica'] == "on")) 
      { 
          if ($this->digito_verifica == "")  
          { 
              $Campos_Falta[] =  "Dígito Verificación" ; 
              if (!isset($Campos_Erros['digito_verifica']))
              {
                  $Campos_Erros['digito_verifica'] = array();
              }
              $Campos_Erros['digito_verifica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['digito_verifica']) || !is_array($this->NM_ajax_info['errList']['digito_verifica']))
                  {
                      $this->NM_ajax_info['errList']['digito_verifica'] = array();
                  }
                  $this->NM_ajax_info['errList']['digito_verifica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->digito_verifica) > 5) 
          { 
              $Campos_Crit .= "Dígito Verificación " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['digito_verifica']))
              {
                  $Campos_Erros['digito_verifica'] = array();
              }
              $Campos_Erros['digito_verifica'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['digito_verifica']) || !is_array($this->NM_ajax_info['errList']['digito_verifica']))
              {
                  $this->NM_ajax_info['errList']['digito_verifica'] = array();
              }
              $this->NM_ajax_info['errList']['digito_verifica'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_digito_verifica

    function ValidateField_primer_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_nombre) > 45) 
          { 
              $Campos_Crit .= "Primer Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['primer_nombre']))
              {
                  $Campos_Erros['primer_nombre'] = array();
              }
              $Campos_Erros['primer_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['primer_nombre']) || !is_array($this->NM_ajax_info['errList']['primer_nombre']))
              {
                  $this->NM_ajax_info['errList']['primer_nombre'] = array();
              }
              $this->NM_ajax_info['errList']['primer_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_primer_nombre

    function ValidateField_segundo_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->segundo_nombre) > 45) 
          { 
              $Campos_Crit .= "Segundo Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['segundo_nombre']))
              {
                  $Campos_Erros['segundo_nombre'] = array();
              }
              $Campos_Erros['segundo_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['segundo_nombre']) || !is_array($this->NM_ajax_info['errList']['segundo_nombre']))
              {
                  $this->NM_ajax_info['errList']['segundo_nombre'] = array();
              }
              $this->NM_ajax_info['errList']['segundo_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_segundo_nombre

    function ValidateField_primer_apellido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_apellido) > 45) 
          { 
              $Campos_Crit .= "Primer Apellido " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['primer_apellido']))
              {
                  $Campos_Erros['primer_apellido'] = array();
              }
              $Campos_Erros['primer_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['primer_apellido']) || !is_array($this->NM_ajax_info['errList']['primer_apellido']))
              {
                  $this->NM_ajax_info['errList']['primer_apellido'] = array();
              }
              $this->NM_ajax_info['errList']['primer_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_primer_apellido

    function ValidateField_segundo_apellido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->segundo_apellido) > 45) 
          { 
              $Campos_Crit .= "Segundo Apellido " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['segundo_apellido']))
              {
                  $Campos_Erros['segundo_apellido'] = array();
              }
              $Campos_Erros['segundo_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['segundo_apellido']) || !is_array($this->NM_ajax_info['errList']['segundo_apellido']))
              {
                  $this->NM_ajax_info['errList']['segundo_apellido'] = array();
              }
              $this->NM_ajax_info['errList']['segundo_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_segundo_apellido

    function ValidateField_razon_social(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['razon_social']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['razon_social'] == "on")) 
      { 
          if ($this->razon_social == "")  
          { 
              $Campos_Falta[] =  "Razón Social" ; 
              if (!isset($Campos_Erros['razon_social']))
              {
                  $Campos_Erros['razon_social'] = array();
              }
              $Campos_Erros['razon_social'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['razon_social']) || !is_array($this->NM_ajax_info['errList']['razon_social']))
                  {
                      $this->NM_ajax_info['errList']['razon_social'] = array();
                  }
                  $this->NM_ajax_info['errList']['razon_social'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->razon_social) > 100) 
          { 
              $Campos_Crit .= "Razón Social " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['razon_social']))
              {
                  $Campos_Erros['razon_social'] = array();
              }
              $Campos_Erros['razon_social'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['razon_social']) || !is_array($this->NM_ajax_info['errList']['razon_social']))
              {
                  $this->NM_ajax_info['errList']['razon_social'] = array();
              }
              $this->NM_ajax_info['errList']['razon_social'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_razon_social

    function ValidateField_nom_comercial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nom_comercial) > 100) 
          { 
              $Campos_Crit .= "Nombre Comercial " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nom_comercial']))
              {
                  $Campos_Erros['nom_comercial'] = array();
              }
              $Campos_Erros['nom_comercial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nom_comercial']) || !is_array($this->NM_ajax_info['errList']['nom_comercial']))
              {
                  $this->NM_ajax_info['errList']['nom_comercial'] = array();
              }
              $this->NM_ajax_info['errList']['nom_comercial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_nom_comercial

    function ValidateField_direccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->direccion) > 150) 
          { 
              $Campos_Crit .= "Dirección " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
              {
                  $this->NM_ajax_info['errList']['direccion'] = array();
              }
              $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_direccion

    function ValidateField_pais(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->pais) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']) && !in_array($this->pais, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['pais']))
                   {
                       $Campos_Erros['pais'] = array();
                   }
                   $Campos_Erros['pais'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['pais']) || !is_array($this->NM_ajax_info['errList']['pais']))
                   {
                       $this->NM_ajax_info['errList']['pais'] = array();
                   }
                   $this->NM_ajax_info['errList']['pais'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_pais

    function ValidateField_departamento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->departamento) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']) && !in_array($this->departamento, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['departamento']))
                   {
                       $Campos_Erros['departamento'] = array();
                   }
                   $Campos_Erros['departamento'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['departamento']) || !is_array($this->NM_ajax_info['errList']['departamento']))
                   {
                       $this->NM_ajax_info['errList']['departamento'] = array();
                   }
                   $this->NM_ajax_info['errList']['departamento'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_departamento

    function ValidateField_municipio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->municipio) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']) && !in_array($this->municipio, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['municipio']))
                   {
                       $Campos_Erros['municipio'] = array();
                   }
                   $Campos_Erros['municipio'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['municipio']) || !is_array($this->NM_ajax_info['errList']['municipio']))
                   {
                       $this->NM_ajax_info['errList']['municipio'] = array();
                   }
                   $this->NM_ajax_info['errList']['municipio'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_municipio

    function ValidateField_representante_legal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->representante_legal) > 150) 
          { 
              $Campos_Crit .= "Representante Legal " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['representante_legal']))
              {
                  $Campos_Erros['representante_legal'] = array();
              }
              $Campos_Erros['representante_legal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['representante_legal']) || !is_array($this->NM_ajax_info['errList']['representante_legal']))
              {
                  $this->NM_ajax_info['errList']['representante_legal'] = array();
              }
              $this->NM_ajax_info['errList']['representante_legal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_representante_legal

    function ValidateField_regimen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->regimen) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']) && !in_array($this->regimen, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['regimen']))
                   {
                       $Campos_Erros['regimen'] = array();
                   }
                   $Campos_Erros['regimen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['regimen']) || !is_array($this->NM_ajax_info['errList']['regimen']))
                   {
                       $this->NM_ajax_info['errList']['regimen'] = array();
                   }
                   $this->NM_ajax_info['errList']['regimen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_regimen

    function ValidateField_actividad_ciiu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->actividad_ciiu == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['actividad_ciiu']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['actividad_ciiu'] == "on"))
      {
          $Campos_Falta[] = "Actividad Económica CIIU" ; 
          if (!isset($Campos_Erros['actividad_ciiu']))
          {
              $Campos_Erros['actividad_ciiu'] = array();
          }
          $Campos_Erros['actividad_ciiu'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['actividad_ciiu']) || !is_array($this->NM_ajax_info['errList']['actividad_ciiu']))
          {
              $this->NM_ajax_info['errList']['actividad_ciiu'] = array();
          }
          $this->NM_ajax_info['errList']['actividad_ciiu'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->actividad_ciiu) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']) && !in_array($this->actividad_ciiu, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['actividad_ciiu']))
              {
                  $Campos_Erros['actividad_ciiu'] = array();
              }
              $Campos_Erros['actividad_ciiu'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['actividad_ciiu']) || !is_array($this->NM_ajax_info['errList']['actividad_ciiu']))
              {
                  $this->NM_ajax_info['errList']['actividad_ciiu'] = array();
              }
              $this->NM_ajax_info['errList']['actividad_ciiu'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_actividad_ciiu

    function ValidateField_descrip(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->descrip) != "")  
          { 
          } 
      } 
    } // ValidateField_descrip

    function ValidateField_banco(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->banco) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']) && !in_array($this->banco, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['banco']))
                   {
                       $Campos_Erros['banco'] = array();
                   }
                   $Campos_Erros['banco'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['banco']) || !is_array($this->NM_ajax_info['errList']['banco']))
                   {
                       $this->NM_ajax_info['errList']['banco'] = array();
                   }
                   $this->NM_ajax_info['errList']['banco'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_banco

    function ValidateField_sucursal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->sucursal) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']) && !in_array($this->sucursal, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['sucursal']))
                   {
                       $Campos_Erros['sucursal'] = array();
                   }
                   $Campos_Erros['sucursal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['sucursal']) || !is_array($this->NM_ajax_info['errList']['sucursal']))
                   {
                       $this->NM_ajax_info['errList']['sucursal'] = array();
                   }
                   $this->NM_ajax_info['errList']['sucursal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_sucursal

    function ValidateField_tipo_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_cuenta == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_tipo_cuenta

    function ValidateField_numero_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_cuenta) > 100) 
          { 
              $Campos_Crit .= "Número Cuenta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_cuenta']))
              {
                  $Campos_Erros['numero_cuenta'] = array();
              }
              $Campos_Erros['numero_cuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_cuenta']) || !is_array($this->NM_ajax_info['errList']['numero_cuenta']))
              {
                  $this->NM_ajax_info['errList']['numero_cuenta'] = array();
              }
              $this->NM_ajax_info['errList']['numero_cuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_numero_cuenta

    function ValidateField_tiempoentrega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tiempoentrega == "")  
      { 
          $this->tiempoentrega = 0;
          $this->sc_force_zero[] = 'tiempoentrega';
      } 
      nm_limpa_numero($this->tiempoentrega, $this->field_config['tiempoentrega']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tiempoentrega != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tiempoentrega) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tiempo de entrega (días): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tiempoentrega']))
                  {
                      $Campos_Erros['tiempoentrega'] = array();
                  }
                  $Campos_Erros['tiempoentrega'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tiempoentrega']) || !is_array($this->NM_ajax_info['errList']['tiempoentrega']))
                  {
                      $this->NM_ajax_info['errList']['tiempoentrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempoentrega'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tiempoentrega, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Tiempo de entrega (días); " ; 
                  if (!isset($Campos_Erros['tiempoentrega']))
                  {
                      $Campos_Erros['tiempoentrega'] = array();
                  }
                  $Campos_Erros['tiempoentrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tiempoentrega']) || !is_array($this->NM_ajax_info['errList']['tiempoentrega']))
                  {
                      $this->NM_ajax_info['errList']['tiempoentrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempoentrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tiempoentrega

    function ValidateField_calificacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->calificacion == "")  
      { 
          $this->calificacion = 0;
          $this->sc_force_zero[] = 'calificacion';
      } 
      if (!empty($this->field_config['calificacion']['symbol_dec']))
      {
          $this->sc_remove_currency($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp'], $this->field_config['calificacion']['symbol_mon']); 
          nm_limpa_valor($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp']) ; 
          if ('.' == substr($this->calificacion, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->calificacion, 1)))
              {
                  $this->calificacion = '';
              }
              else
              {
                  $this->calificacion = '0' . $this->calificacion;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->calificacion != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->calificacion) > $iTestSize)  
              { 
                  $Campos_Crit .= "Calificación: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['calificacion']))
                  {
                      $Campos_Erros['calificacion'] = array();
                  }
                  $Campos_Erros['calificacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['calificacion']) || !is_array($this->NM_ajax_info['errList']['calificacion']))
                  {
                      $this->NM_ajax_info['errList']['calificacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['calificacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->calificacion, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Calificación; " ; 
                  if (!isset($Campos_Erros['calificacion']))
                  {
                      $Campos_Erros['calificacion'] = array();
                  }
                  $Campos_Erros['calificacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['calificacion']) || !is_array($this->NM_ajax_info['errList']['calificacion']))
                  {
                      $this->NM_ajax_info['errList']['calificacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['calificacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_calificacion

    function ValidateField_cupo_credito(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->cupo_credito == "")  
      { 
          $this->cupo_credito = 0;
          $this->sc_force_zero[] = 'cupo_credito';
      } 
      nm_limpa_numero($this->cupo_credito, $this->field_config['cupo_credito']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cupo_credito != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cupo_credito) > $iTestSize)  
              { 
                  $Campos_Crit .= "Cupo Crédito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cupo_credito']))
                  {
                      $Campos_Erros['cupo_credito'] = array();
                  }
                  $Campos_Erros['cupo_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cupo_credito']) || !is_array($this->NM_ajax_info['errList']['cupo_credito']))
                  {
                      $this->NM_ajax_info['errList']['cupo_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['cupo_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cupo_credito, 12, 0, -0, 999999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Cupo Crédito; " ; 
                  if (!isset($Campos_Erros['cupo_credito']))
                  {
                      $Campos_Erros['cupo_credito'] = array();
                  }
                  $Campos_Erros['cupo_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cupo_credito']) || !is_array($this->NM_ajax_info['errList']['cupo_credito']))
                  {
                      $this->NM_ajax_info['errList']['cupo_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['cupo_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_cupo_credito

    function ValidateField_termino_pago(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->termino_pago == "")  
      { 
          $this->termino_pago = 0;
          $this->sc_force_zero[] = 'termino_pago';
      } 
      nm_limpa_numero($this->termino_pago, $this->field_config['termino_pago']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->termino_pago != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->termino_pago) > $iTestSize)  
              { 
                  $Campos_Crit .= "Término Pago (días): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['termino_pago']))
                  {
                      $Campos_Erros['termino_pago'] = array();
                  }
                  $Campos_Erros['termino_pago'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['termino_pago']) || !is_array($this->NM_ajax_info['errList']['termino_pago']))
                  {
                      $this->NM_ajax_info['errList']['termino_pago'] = array();
                  }
                  $this->NM_ajax_info['errList']['termino_pago'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->termino_pago, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Término Pago (días); " ; 
                  if (!isset($Campos_Erros['termino_pago']))
                  {
                      $Campos_Erros['termino_pago'] = array();
                  }
                  $Campos_Erros['termino_pago'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['termino_pago']) || !is_array($this->NM_ajax_info['errList']['termino_pago']))
                  {
                      $this->NM_ajax_info['errList']['termino_pago'] = array();
                  }
                  $this->NM_ajax_info['errList']['termino_pago'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_termino_pago

    function ValidateField_dsctopie(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dsctopie == "")  
      { 
          $this->dsctopie = 0;
          $this->sc_force_zero[] = 'dsctopie';
      } 
      if (!empty($this->field_config['dsctopie']['symbol_dec']))
      {
          nm_limpa_valor($this->dsctopie, $this->field_config['dsctopie']['symbol_dec'], $this->field_config['dsctopie']['symbol_grp']) ; 
          if ('.' == substr($this->dsctopie, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dsctopie, 1)))
              {
                  $this->dsctopie = '';
              }
              else
              {
                  $this->dsctopie = '0' . $this->dsctopie;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dsctopie != '')  
          { 
              $iTestSize = 13;
              if (strlen($this->dsctopie) > $iTestSize)  
              { 
                  $Campos_Crit .= "Desto. Pie/Fact. (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dsctopie']))
                  {
                      $Campos_Erros['dsctopie'] = array();
                  }
                  $Campos_Erros['dsctopie'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dsctopie']) || !is_array($this->NM_ajax_info['errList']['dsctopie']))
                  {
                      $this->NM_ajax_info['errList']['dsctopie'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctopie'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dsctopie, 10, 2, -0, 999999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Desto. Pie/Fact. (%); " ; 
                  if (!isset($Campos_Erros['dsctopie']))
                  {
                      $Campos_Erros['dsctopie'] = array();
                  }
                  $Campos_Erros['dsctopie'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dsctopie']) || !is_array($this->NM_ajax_info['errList']['dsctopie']))
                  {
                      $this->NM_ajax_info['errList']['dsctopie'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctopie'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_dsctopie

    function ValidateField_dsctopronto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dsctopronto == "")  
      { 
          $this->dsctopronto = 0;
          $this->sc_force_zero[] = 'dsctopronto';
      } 
      if (!empty($this->field_config['dsctopronto']['symbol_dec']))
      {
          nm_limpa_valor($this->dsctopronto, $this->field_config['dsctopronto']['symbol_dec'], $this->field_config['dsctopronto']['symbol_grp']) ; 
          if ('.' == substr($this->dsctopronto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dsctopronto, 1)))
              {
                  $this->dsctopronto = '';
              }
              else
              {
                  $this->dsctopronto = '0' . $this->dsctopronto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dsctopronto != '')  
          { 
              $iTestSize = 13;
              if (strlen($this->dsctopronto) > $iTestSize)  
              { 
                  $Campos_Crit .= "Desto. Pronto/Pago (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dsctopronto']))
                  {
                      $Campos_Erros['dsctopronto'] = array();
                  }
                  $Campos_Erros['dsctopronto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dsctopronto']) || !is_array($this->NM_ajax_info['errList']['dsctopronto']))
                  {
                      $this->NM_ajax_info['errList']['dsctopronto'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctopronto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dsctopronto, 10, 2, -0, 999999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Desto. Pronto/Pago (%); " ; 
                  if (!isset($Campos_Erros['dsctopronto']))
                  {
                      $Campos_Erros['dsctopronto'] = array();
                  }
                  $Campos_Erros['dsctopronto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dsctopronto']) || !is_array($this->NM_ajax_info['errList']['dsctopronto']))
                  {
                      $this->NM_ajax_info['errList']['dsctopronto'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctopronto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_dsctopronto

    function ValidateField_impuestos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->impuestos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->impuestos))
          {
              $x = 0; 
              $this->impuestos_1 = array(); 
              foreach ($this->impuestos as $ind => $dados_impuestos_1 ) 
              {
                  if ($dados_impuestos_1 != "") 
                  {
                      $this->impuestos_1[] = $dados_impuestos_1;
                  } 
              } 
              $this->impuestos = ""; 
              foreach ($this->impuestos_1 as $dados_impuestos_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->impuestos .= ";";
                   } 
                   $this->impuestos .= $dados_impuestos_1;
                   $x++ ; 
              } 
          } 
      } 
    } // ValidateField_impuestos

    function ValidateField_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->contacto = sc_strtoupper($this->contacto); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['contacto'] == "on")) 
      { 
          if ($this->contacto == "")  
          { 
              $Campos_Falta[] =  "Contacto" ; 
              if (!isset($Campos_Erros['contacto']))
              {
                  $Campos_Erros['contacto'] = array();
              }
              $Campos_Erros['contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['contacto']) || !is_array($this->NM_ajax_info['errList']['contacto']))
                  {
                      $this->NM_ajax_info['errList']['contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->contacto) > 150) 
          { 
              $Campos_Crit .= "Contacto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['contacto']))
              {
                  $Campos_Erros['contacto'] = array();
              }
              $Campos_Erros['contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['contacto']) || !is_array($this->NM_ajax_info['errList']['contacto']))
              {
                  $this->NM_ajax_info['errList']['contacto'] = array();
              }
              $this->NM_ajax_info['errList']['contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_contacto

    function ValidateField_cargo_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->cargo_contacto = sc_strtoupper($this->cargo_contacto); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cargo_contacto) > 45) 
          { 
              $Campos_Crit .= "Cargo Contacto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cargo_contacto']))
              {
                  $Campos_Erros['cargo_contacto'] = array();
              }
              $Campos_Erros['cargo_contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cargo_contacto']) || !is_array($this->NM_ajax_info['errList']['cargo_contacto']))
              {
                  $this->NM_ajax_info['errList']['cargo_contacto'] = array();
              }
              $this->NM_ajax_info['errList']['cargo_contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_cargo_contacto

    function ValidateField_telefono_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['telefono_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['telefono_contacto'] == "on")) 
      { 
          if ($this->telefono_contacto == "")  
          { 
              $Campos_Falta[] =  "Teléfono Contacto" ; 
              if (!isset($Campos_Erros['telefono_contacto']))
              {
                  $Campos_Erros['telefono_contacto'] = array();
              }
              $Campos_Erros['telefono_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['telefono_contacto']) || !is_array($this->NM_ajax_info['errList']['telefono_contacto']))
                  {
                      $this->NM_ajax_info['errList']['telefono_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['telefono_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->telefono_contacto) > 45) 
          { 
              $Campos_Crit .= "Teléfono Contacto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['telefono_contacto']))
              {
                  $Campos_Erros['telefono_contacto'] = array();
              }
              $Campos_Erros['telefono_contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['telefono_contacto']) || !is_array($this->NM_ajax_info['errList']['telefono_contacto']))
              {
                  $this->NM_ajax_info['errList']['telefono_contacto'] = array();
              }
              $this->NM_ajax_info['errList']['telefono_contacto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_telefono_contacto

    function ValidateField_correo_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->correo_contacto) != "")  
          { 
              if ($teste_validade->Email($this->correo_contacto) == false)  
              { 
                      $Campos_Crit .= "Correo Contacto; " ; 
                  if (!isset($Campos_Erros['correo_contacto']))
                  {
                      $Campos_Erros['correo_contacto'] = array();
                  }
                  $Campos_Erros['correo_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                      if (!isset($this->NM_ajax_info['errList']['correo_contacto']) || !is_array($this->NM_ajax_info['errList']['correo_contacto']))
                      {
                          $this->NM_ajax_info['errList']['correo_contacto'] = array();
                      }
                      $this->NM_ajax_info['errList']['correo_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['correo_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['correo_contacto'] == "on") 
          { 
              $Campos_Falta[] = "Correo Contacto" ; 
              if (!isset($Campos_Erros['correo_contacto']))
              {
                  $Campos_Erros['correo_contacto'] = array();
              }
              $Campos_Erros['correo_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['correo_contacto']) || !is_array($this->NM_ajax_info['errList']['correo_contacto']))
                  {
                      $this->NM_ajax_info['errList']['correo_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['correo_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
    } // ValidateField_correo_contacto

    function ValidateField_telefono_empresa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->telefono_empresa) > 45) 
          { 
              $Campos_Crit .= "Teléfono Empresa " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['telefono_empresa']))
              {
                  $Campos_Erros['telefono_empresa'] = array();
              }
              $Campos_Erros['telefono_empresa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['telefono_empresa']) || !is_array($this->NM_ajax_info['errList']['telefono_empresa']))
              {
                  $this->NM_ajax_info['errList']['telefono_empresa'] = array();
              }
              $this->NM_ajax_info['errList']['telefono_empresa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_telefono_empresa

    function ValidateField_pagina_web(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->pagina_web) > 45) 
          { 
              $Campos_Crit .= "Página Web " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['pagina_web']))
              {
                  $Campos_Erros['pagina_web'] = array();
              }
              $Campos_Erros['pagina_web'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['pagina_web']) || !is_array($this->NM_ajax_info['errList']['pagina_web']))
              {
                  $this->NM_ajax_info['errList']['pagina_web'] = array();
              }
              $this->NM_ajax_info['errList']['pagina_web'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_pagina_web

    function ValidateField_otr(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->otr) != "")  
          { 
          } 
      } 
    } // ValidateField_otr

    function ValidateField_otras(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->otras) != "")  
          { 
          } 
      } 
    } // ValidateField_otras

    function ValidateField_docu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $bMU_addingFiles = false;
        $bMU_hasFiles    = false;
        if ($this->nmgp_opcao != "excluir")
        {
          if ('' != trim($this->ul_info_docu))
          {
              $aUlList = explode('@scl@', $this->ul_info_docu);
              foreach ($aUlList as $sUlItem)
              {
                  $aUlInfo = explode('@sci@', $sUlItem);
                  if ('add' == $aUlInfo[0] && !$teste_validade->ArqExtensao($aUlInfo[1], array()))
                  {
                      $Campos_Crit .= ": " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                      if (!isset($Campos_Erros['docu']))
                      {
                          $Campos_Erros['docu'] = array();
                      }
                      $Campos_Erros['docu'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                      if (!isset($this->NM_ajax_info['errList']['docu']) || !is_array($this->NM_ajax_info['errList']['docu']))
                      {
                          $this->NM_ajax_info['errList']['docu'] = array();
                      }
                      $this->NM_ajax_info['errList']['docu'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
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
              $old_value_tiempoentrega = $this->tiempoentrega;
              $old_value_calificacion = $this->calificacion;
              $old_value_cupo_credito = $this->cupo_credito;
              $old_value_termino_pago = $this->termino_pago;
              $old_value_dsctopie = $this->dsctopie;
              $old_value_dsctopronto = $this->dsctopronto;
              $this->nm_tira_formatacao();
              $comando_multiul = "SELECT COUNT(*) AS countTest FROM documentos_proveedor WHERE id_proveedor = " . $this->idproveedores . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->tiempoentrega = $old_value_tiempoentrega;
              $this->calificacion = $old_value_calificacion;
              $this->cupo_credito = $old_value_cupo_credito;
              $this->termino_pago = $old_value_termino_pago;
              $this->dsctopie = $old_value_dsctopie;
              $this->dsctopronto = $old_value_dsctopronto;
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      proveedor_centrocosto_mob_pack_ajax_response();
                  }
                  exit;
              }
              $bMU_hasFiles = $rs_mu->fields[0] > 0;
              $rs_mu->Close();
          }
        }
    } // ValidateField_docu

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
    $this->nmgp_dados_form['codigoproveedor'] = $this->codigoproveedor;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['tipoidentificacion'] = $this->tipoidentificacion;
    $this->nmgp_dados_form['identificacion'] = $this->identificacion;
    $this->nmgp_dados_form['digito_verifica'] = $this->digito_verifica;
    $this->nmgp_dados_form['primer_nombre'] = $this->primer_nombre;
    $this->nmgp_dados_form['segundo_nombre'] = $this->segundo_nombre;
    $this->nmgp_dados_form['primer_apellido'] = $this->primer_apellido;
    $this->nmgp_dados_form['segundo_apellido'] = $this->segundo_apellido;
    $this->nmgp_dados_form['razon_social'] = $this->razon_social;
    $this->nmgp_dados_form['nom_comercial'] = $this->nom_comercial;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['pais'] = $this->pais;
    $this->nmgp_dados_form['departamento'] = $this->departamento;
    $this->nmgp_dados_form['municipio'] = $this->municipio;
    $this->nmgp_dados_form['representante_legal'] = $this->representante_legal;
    $this->nmgp_dados_form['regimen'] = $this->regimen;
    $this->nmgp_dados_form['actividad_ciiu'] = $this->actividad_ciiu;
    $this->nmgp_dados_form['descrip'] = $this->descrip;
    $this->nmgp_dados_form['banco'] = $this->banco;
    $this->nmgp_dados_form['sucursal'] = $this->sucursal;
    $this->nmgp_dados_form['tipo_cuenta'] = $this->tipo_cuenta;
    $this->nmgp_dados_form['numero_cuenta'] = $this->numero_cuenta;
    $this->nmgp_dados_form['tiempoentrega'] = $this->tiempoentrega;
    $this->nmgp_dados_form['calificacion'] = $this->calificacion;
    $this->nmgp_dados_form['cupo_credito'] = $this->cupo_credito;
    $this->nmgp_dados_form['termino_pago'] = $this->termino_pago;
    $this->nmgp_dados_form['dsctopie'] = $this->dsctopie;
    $this->nmgp_dados_form['dsctopronto'] = $this->dsctopronto;
    $this->nmgp_dados_form['impuestos'] = $this->impuestos;
    $this->nmgp_dados_form['contacto'] = $this->contacto;
    $this->nmgp_dados_form['cargo_contacto'] = $this->cargo_contacto;
    $this->nmgp_dados_form['telefono_contacto'] = $this->telefono_contacto;
    $this->nmgp_dados_form['correo_contacto'] = $this->correo_contacto;
    $this->nmgp_dados_form['telefono_empresa'] = $this->telefono_empresa;
    $this->nmgp_dados_form['pagina_web'] = $this->pagina_web;
    $this->nmgp_dados_form['otr'] = $this->otr;
    $this->nmgp_dados_form['otras'] = $this->otras;
    $this->nmgp_dados_form['docu'] = $this->docu;
    $this->nmgp_dados_form['idproveedores'] = $this->idproveedores;
    $this->nmgp_dados_form['centrocostop'] = $this->centrocostop;
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->tiempoentrega, $this->field_config['tiempoentrega']['symbol_grp']) ; 
      if (!empty($this->field_config['calificacion']['symbol_dec']))
      {
         $this->sc_remove_currency($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp'], $this->field_config['calificacion']['symbol_mon']);
         nm_limpa_valor($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp']);
      }
      nm_limpa_numero($this->cupo_credito, $this->field_config['cupo_credito']['symbol_grp']) ; 
      nm_limpa_numero($this->termino_pago, $this->field_config['termino_pago']['symbol_grp']) ; 
      if (!empty($this->field_config['dsctopie']['symbol_dec']))
      {
         nm_limpa_valor($this->dsctopie, $this->field_config['dsctopie']['symbol_dec'], $this->field_config['dsctopie']['symbol_grp']);
      }
      if (!empty($this->field_config['dsctopronto']['symbol_dec']))
      {
         nm_limpa_valor($this->dsctopronto, $this->field_config['dsctopronto']['symbol_dec'], $this->field_config['dsctopronto']['symbol_grp']);
      }
      nm_limpa_numero($this->idproveedores, $this->field_config['idproveedores']['symbol_grp']) ; 
      nm_limpa_numero($this->centrocostop, $this->field_config['centrocostop']['symbol_grp']) ; 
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
      if ($Nome_Campo == "tiempoentrega")
      {
          nm_limpa_numero($this->tiempoentrega, $this->field_config['tiempoentrega']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "calificacion")
      {
          if (!empty($this->field_config['calificacion']['symbol_dec']))
          {
             $this->sc_remove_currency($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp'], $this->field_config['calificacion']['symbol_mon']);
             nm_limpa_valor($this->calificacion, $this->field_config['calificacion']['symbol_dec'], $this->field_config['calificacion']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cupo_credito")
      {
          nm_limpa_numero($this->cupo_credito, $this->field_config['cupo_credito']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "termino_pago")
      {
          nm_limpa_numero($this->termino_pago, $this->field_config['termino_pago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dsctopie")
      {
          if (!empty($this->field_config['dsctopie']['symbol_dec']))
          {
             nm_limpa_valor($this->dsctopie, $this->field_config['dsctopie']['symbol_dec'], $this->field_config['dsctopie']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dsctopronto")
      {
          if (!empty($this->field_config['dsctopronto']['symbol_dec']))
          {
             nm_limpa_valor($this->dsctopronto, $this->field_config['dsctopronto']['symbol_dec'], $this->field_config['dsctopronto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "idproveedores")
      {
          nm_limpa_numero($this->idproveedores, $this->field_config['idproveedores']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "centrocostop")
      {
          nm_limpa_numero($this->centrocostop, $this->field_config['centrocostop']['symbol_grp']) ; 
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
      if ('' !== $this->tiempoentrega || (!empty($format_fields) && isset($format_fields['tiempoentrega'])))
      {
          nmgp_Form_Num_Val($this->tiempoentrega, $this->field_config['tiempoentrega']['symbol_grp'], $this->field_config['tiempoentrega']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['tiempoentrega']['symbol_fmt']) ; 
      }
      if ('' !== $this->calificacion || (!empty($format_fields) && isset($format_fields['calificacion'])))
      {
          nmgp_Form_Num_Val($this->calificacion, $this->field_config['calificacion']['symbol_grp'], $this->field_config['calificacion']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['calificacion']['symbol_fmt']) ; 
      }
      if ('' !== $this->cupo_credito || (!empty($format_fields) && isset($format_fields['cupo_credito'])))
      {
          nmgp_Form_Num_Val($this->cupo_credito, $this->field_config['cupo_credito']['symbol_grp'], $this->field_config['cupo_credito']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['cupo_credito']['symbol_fmt']) ; 
      }
      if ('' !== $this->termino_pago || (!empty($format_fields) && isset($format_fields['termino_pago'])))
      {
          nmgp_Form_Num_Val($this->termino_pago, $this->field_config['termino_pago']['symbol_grp'], $this->field_config['termino_pago']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['termino_pago']['symbol_fmt']) ; 
      }
      if ('' !== $this->dsctopie || (!empty($format_fields) && isset($format_fields['dsctopie'])))
      {
          nmgp_Form_Num_Val($this->dsctopie, $this->field_config['dsctopie']['symbol_grp'], $this->field_config['dsctopie']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['dsctopie']['symbol_fmt']) ; 
      }
      if ('' !== $this->dsctopronto || (!empty($format_fields) && isset($format_fields['dsctopronto'])))
      {
          nmgp_Form_Num_Val($this->dsctopronto, $this->field_config['dsctopronto']['symbol_grp'], $this->field_config['dsctopronto']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['dsctopronto']['symbol_fmt']) ; 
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
          $this->ajax_return_values_codigoproveedor();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_tipoidentificacion();
          $this->ajax_return_values_identificacion();
          $this->ajax_return_values_digito_verifica();
          $this->ajax_return_values_primer_nombre();
          $this->ajax_return_values_segundo_nombre();
          $this->ajax_return_values_primer_apellido();
          $this->ajax_return_values_segundo_apellido();
          $this->ajax_return_values_razon_social();
          $this->ajax_return_values_nom_comercial();
          $this->ajax_return_values_direccion();
          $this->ajax_return_values_pais();
          $this->ajax_return_values_departamento();
          $this->ajax_return_values_municipio();
          $this->ajax_return_values_representante_legal();
          $this->ajax_return_values_regimen();
          $this->ajax_return_values_actividad_ciiu();
          $this->ajax_return_values_descrip();
          $this->ajax_return_values_banco();
          $this->ajax_return_values_sucursal();
          $this->ajax_return_values_tipo_cuenta();
          $this->ajax_return_values_numero_cuenta();
          $this->ajax_return_values_tiempoentrega();
          $this->ajax_return_values_calificacion();
          $this->ajax_return_values_cupo_credito();
          $this->ajax_return_values_termino_pago();
          $this->ajax_return_values_dsctopie();
          $this->ajax_return_values_dsctopronto();
          $this->ajax_return_values_impuestos();
          $this->ajax_return_values_contacto();
          $this->ajax_return_values_cargo_contacto();
          $this->ajax_return_values_telefono_contacto();
          $this->ajax_return_values_correo_contacto();
          $this->ajax_return_values_telefono_empresa();
          $this->ajax_return_values_pagina_web();
          $this->ajax_return_values_otr();
          $this->ajax_return_values_otras();
          $this->ajax_return_values_docu();
          $this->ajax_return_values_idproveedores();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['idproveedores']['keyVal'] = proveedor_centrocosto_mob_pack_protect_string($this->nmgp_dados_form['idproveedores']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['foreign_key']['idproveedor'] = $this->nmgp_dados_form['idproveedores'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['where_filter'] = "idproveedor = " . $this->nmgp_dados_form['idproveedores'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['where_detal']  = "idproveedor = " . $this->nmgp_dados_form['idproveedores'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['foreign_key']['id_provee'] = $this->nmgp_dados_form['idproveedores'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_filter'] = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_detal']  = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- codigoproveedor
   function ajax_return_values_codigoproveedor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codigoproveedor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->codigoproveedor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['codigoproveedor'] = array(
                       'row'    => '',
               'type'    => 'label',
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
              $this->_tmp_lookup_estado = $this->estado;

$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('1') => proveedor_centrocosto_mob_pack_protect_string("Proveedor Activo"));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_estado'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['estado']) && !empty($this->NM_ajax_info['select_html']['estado']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['estado'];
          }
          $this->NM_ajax_info['fldList']['estado'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-estado',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estado']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estado']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estado']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estado']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estado']['labList'] = $aLabel;
          }
   }

          //----- tipoidentificacion
   function ajax_return_values_tipoidentificacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipoidentificacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipoidentificacion);
              $aLookup = array();
              $this->_tmp_lookup_tipoidentificacion = $this->tipoidentificacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipoidentificacion\"";
          if (isset($this->NM_ajax_info['select_html']['tipoidentificacion']) && !empty($this->NM_ajax_info['select_html']['tipoidentificacion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipoidentificacion'];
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

                  if ($this->tipoidentificacion == $sValue)
                  {
                      $this->_tmp_lookup_tipoidentificacion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipoidentificacion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipoidentificacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipoidentificacion']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipoidentificacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipoidentificacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipoidentificacion']['labList'] = $aLabel;
          }
   }

          //----- identificacion
   function ajax_return_values_identificacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("identificacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->identificacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['identificacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- digito_verifica
   function ajax_return_values_digito_verifica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("digito_verifica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->digito_verifica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['digito_verifica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- primer_nombre
   function ajax_return_values_primer_nombre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("primer_nombre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->primer_nombre);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['primer_nombre'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- segundo_nombre
   function ajax_return_values_segundo_nombre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("segundo_nombre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->segundo_nombre);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['segundo_nombre'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- primer_apellido
   function ajax_return_values_primer_apellido($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("primer_apellido", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->primer_apellido);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['primer_apellido'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- segundo_apellido
   function ajax_return_values_segundo_apellido($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("segundo_apellido", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->segundo_apellido);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['segundo_apellido'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- razon_social
   function ajax_return_values_razon_social($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("razon_social", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->razon_social);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['razon_social'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nom_comercial
   function ajax_return_values_nom_comercial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nom_comercial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nom_comercial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nom_comercial'] = array(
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

          //----- pais
   function ajax_return_values_pais($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pais", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pais);
              $aLookup = array();
              $this->_tmp_lookup_pais = $this->pais;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name  FROM country  ORDER BY name";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'][] = $rs->fields[0];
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
          $sSelComp = "name=\"pais\"";
          if (isset($this->NM_ajax_info['select_html']['pais']) && !empty($this->NM_ajax_info['select_html']['pais']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['pais'];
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

                  if ($this->pais == $sValue)
                  {
                      $this->_tmp_lookup_pais = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['pais'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['pais']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['pais']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['pais']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['pais']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['pais']['labList'] = $aLabel;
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

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'][] = '';
if ($this->pais != "")
{ 
   $this->nm_clear_val("pais");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento where idpais='$this->pais'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'][] = $rs->fields[0];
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
          $sSelComp = "name=\"departamento\"";
          if (isset($this->NM_ajax_info['select_html']['departamento']) && !empty($this->NM_ajax_info['select_html']['departamento']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['departamento'];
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

                  if ($this->departamento == $sValue)
                  {
                      $this->_tmp_lookup_departamento = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['departamento'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['departamento']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['departamento']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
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

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'][] = '';
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento='$this->departamento'  ORDER BY nombremunicipio";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'][] = $rs->fields[0];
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
          $sSelComp = "name=\"municipio\"";
          if (isset($this->NM_ajax_info['select_html']['municipio']) && !empty($this->NM_ajax_info['select_html']['municipio']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['municipio'];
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

                  if ($this->municipio == $sValue)
                  {
                      $this->_tmp_lookup_municipio = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['municipio'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['municipio']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['municipio']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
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
          }
   }

          //----- representante_legal
   function ajax_return_values_representante_legal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("representante_legal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->representante_legal);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['representante_legal'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- regimen
   function ajax_return_values_regimen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("regimen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->regimen);
              $aLookup = array();
              $this->_tmp_lookup_regimen = $this->regimen;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'][] = $rs->fields[0];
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
          $sSelComp = "name=\"regimen\"";
          if (isset($this->NM_ajax_info['select_html']['regimen']) && !empty($this->NM_ajax_info['select_html']['regimen']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['regimen'];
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

                  if ($this->regimen == $sValue)
                  {
                      $this->_tmp_lookup_regimen = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['regimen'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['regimen']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['regimen']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['regimen']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['regimen']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['regimen']['labList'] = $aLabel;
          }
   }

          //----- actividad_ciiu
   function ajax_return_values_actividad_ciiu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("actividad_ciiu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->actividad_ciiu);
              $aLookup = array();
              $this->_tmp_lookup_actividad_ciiu = $this->actividad_ciiu;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idactividad, codigo_ciiu FROM actividad_economica  ORDER BY codigo_ciiu";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'][] = $rs->fields[0];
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
          $sSelComp = "name=\"actividad_ciiu\"";
          if (isset($this->NM_ajax_info['select_html']['actividad_ciiu']) && !empty($this->NM_ajax_info['select_html']['actividad_ciiu']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['actividad_ciiu'];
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

                  if ($this->actividad_ciiu == $sValue)
                  {
                      $this->_tmp_lookup_actividad_ciiu = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['actividad_ciiu'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['actividad_ciiu']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['actividad_ciiu']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['actividad_ciiu']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['actividad_ciiu']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['actividad_ciiu']['labList'] = $aLabel;
          }
   }

          //----- descrip
   function ajax_return_values_descrip($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descrip", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descrip);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descrip'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- banco
   function ajax_return_values_banco($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("banco", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->banco);
              $aLookup = array();
              $this->_tmp_lookup_banco = $this->banco;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idbanco, nombre  FROM banco  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'][] = $rs->fields[0];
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
          $sSelComp = "name=\"banco\"";
          if (isset($this->NM_ajax_info['select_html']['banco']) && !empty($this->NM_ajax_info['select_html']['banco']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['banco'];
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

                  if ($this->banco == $sValue)
                  {
                      $this->_tmp_lookup_banco = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['banco'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['banco']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['banco']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['banco']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['banco']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['banco']['labList'] = $aLabel;
          }
   }

          //----- sucursal
   function ajax_return_values_sucursal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sucursal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sucursal);
              $aLookup = array();
              $this->_tmp_lookup_sucursal = $this->sucursal;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array(); 
}
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('') => proveedor_centrocosto_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'][] = '';
if ($this->banco != "")
{ 
   $this->nm_clear_val("banco");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idsucursal, nombre  FROM sucursal_banco where id_banco='$this->banco'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => proveedor_centrocosto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'][] = $rs->fields[0];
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
          $sSelComp = "name=\"sucursal\"";
          if (isset($this->NM_ajax_info['select_html']['sucursal']) && !empty($this->NM_ajax_info['select_html']['sucursal']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['sucursal'];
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

                  if ($this->sucursal == $sValue)
                  {
                      $this->_tmp_lookup_sucursal = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['sucursal'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sucursal']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sucursal']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sucursal']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sucursal']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sucursal']['labList'] = $aLabel;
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

$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('1') => proveedor_centrocosto_mob_pack_protect_string("AHORROS"));
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('2') => proveedor_centrocosto_mob_pack_protect_string("CORRIENTE"));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipo_cuenta'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipo_cuenta'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_cuenta\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_cuenta']) && !empty($this->NM_ajax_info['select_html']['tipo_cuenta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_cuenta'];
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

                  if ($this->tipo_cuenta == $sValue)
                  {
                      $this->_tmp_lookup_tipo_cuenta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_cuenta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_cuenta']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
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
          }
   }

          //----- numero_cuenta
   function ajax_return_values_numero_cuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_cuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->numero_cuenta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['numero_cuenta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- tiempoentrega
   function ajax_return_values_tiempoentrega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempoentrega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempoentrega);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempoentrega'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- calificacion
   function ajax_return_values_calificacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("calificacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->calificacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['calificacion'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cupo_credito
   function ajax_return_values_cupo_credito($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cupo_credito", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cupo_credito);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cupo_credito'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- termino_pago
   function ajax_return_values_termino_pago($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("termino_pago", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->termino_pago);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['termino_pago'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dsctopie
   function ajax_return_values_dsctopie($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dsctopie", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dsctopie);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dsctopie'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dsctopronto
   function ajax_return_values_dsctopronto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dsctopronto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dsctopronto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dsctopronto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- impuestos
   function ajax_return_values_impuestos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("impuestos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->impuestos);
              $aLookup = array();
              $this->_tmp_lookup_impuestos = $this->impuestos;

$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('1') => proveedor_centrocosto_mob_pack_protect_string("NO APLICA RET. FUENTE"));
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('2') => proveedor_centrocosto_mob_pack_protect_string("RET. ICA"));
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('3') => proveedor_centrocosto_mob_pack_protect_string("RET. IVA"));
$aLookup[] = array(proveedor_centrocosto_mob_pack_protect_string('4') => proveedor_centrocosto_mob_pack_protect_string("RET.CREE"));
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_impuestos'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_impuestos'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_impuestos'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_impuestos'][] = '4';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['impuestos']) && !empty($this->NM_ajax_info['select_html']['impuestos']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['impuestos'];
          }
          $this->NM_ajax_info['fldList']['impuestos'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 4,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-impuestos',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['impuestos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['impuestos']['valList'][$i] = proveedor_centrocosto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['impuestos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['impuestos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['impuestos']['labList'] = $aLabel;
          }
   }

          //----- contacto
   function ajax_return_values_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cargo_contacto
   function ajax_return_values_cargo_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cargo_contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cargo_contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cargo_contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- telefono_contacto
   function ajax_return_values_telefono_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("telefono_contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->telefono_contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['telefono_contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- correo_contacto
   function ajax_return_values_correo_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("correo_contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->correo_contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['correo_contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- telefono_empresa
   function ajax_return_values_telefono_empresa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("telefono_empresa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->telefono_empresa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['telefono_empresa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- pagina_web
   function ajax_return_values_pagina_web($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pagina_web", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pagina_web);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pagina_web'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- otr
   function ajax_return_values_otr($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otr", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otr);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otr'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otras
   function ajax_return_values_otras($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otras", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otras);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otras'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- docu
   function ajax_return_values_docu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("docu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->docu);
              $aLookup = array();
              $this->nm_tira_formatacao();
              $comando_multiul = "SELECT id_doc, doc, nombre FROM documentos_proveedor WHERE id_proveedor = " . $this->idproveedores . " ORDER BY id_doc ASC";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->nm_formatar_campos();
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      proveedor_centrocosto_mob_pack_ajax_response();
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
                  $muDataName = $rs_mu->fields[2];
                  $muLink     = '';
                  $muLabel    = '';
                  $muExtension = pathinfo($muDataName, PATHINFO_EXTENSION);
                  $muExtension = null == $muExtension ? '' : '.' . $muExtension;
                  $muFile      = 'sc_docu_' . md5(mt_rand(1, 1000) . microtime() . session_id());
                  $muFileTN    = $muFile . '_tn' . $muExtension;
                  $muFile      = $muFile . $muExtension;
                  if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['download_filenames']))
                  {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['download_filenames'] = array();
                  }
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['download_filenames'][$muFile] = $muDataName;
                  if (substr($muData, 0, 4) == "*nm*" && ((strstr(strtoupper($this->Ini->nm_tpbanco), "MSSQL") && strtoupper($this->Ini->nm_tpbanco) != "MSSQLNATIVE") || strstr(strtoupper($this->Ini->nm_tpbanco), "PDOSQLITE"))) 
                  {
                      $muData = base64_decode($muData);
                  }
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
                  {
                      $muData = str_replace("''", "'", $muData);
                  }
                  $muFileWrite = fopen($this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile, "w");
                  fwrite($muFileWrite, $muData);
                  fclose($muFileWrite);
                  $muLink = "javascript:nm_mostra_doc('documento_db', '" . str_replace("'", "\'", substr($muFile, 3)) . "', 'proveedor_centrocosto')";
                  $muLabel .= $muDataName;
                  $muHtmlItem  = '<span class="id_mu_item_docu">';
                  $muHtmlItem .= '<span class="id_mu_data_docu">';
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
                  $muHtmlItem   .= '<span class="id_mu_all_chkbx_docu"><input type="checkbox" id="id_mu_chkbx_opt_docu_' . $muItemCount . '" class="id_mu_chkbx_docu" value="' . $muKey . '" /><label for="id_mu_chkbx_opt_docu_' . $muItemCount . '">' . $this->Ini->Nm_lang['lang_errm_mu_delfile'] . '</label></span>';
                  $muHtmlItem   .= '</span>';
                  $muHtmlArray[] = $muHtmlItem;
                  $rs_mu->MoveNext();
                  $muItemCount++;
              }
              if (0 < sizeof($muHtmlArray))
              {
                  $muColCount = 3;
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
          $this->NM_ajax_info['fldList']['docu'] = array(
                       'row'    => '',
               'type'    => 'multi_upload',
               'valList' => array($sTmpValue),
               'mulHtml' => $muHtml,
              );
          }
   }

          //----- idproveedores
   function ajax_return_values_idproveedores($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idproveedores", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idproveedores);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['idproveedores'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_actividad_ciiu = $this->actividad_ciiu;
    $original_codigoproveedor = $this->codigoproveedor;
    $original_descrip = $this->descrip;
}
     if ($this->sc_evento == "novo")
{ 
$this->nmgp_cmp_hidden["codigoproveedor"] = "off"; $this->NM_ajax_info['fieldDisplay']['codigoproveedor'] = 'off';
}


 
      $nm_select = "select descripcion_ciiu from actividad_economica where idactividad=$this->actividad_ciiu "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->actividad_ciiu != "")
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


$this->descrip =$this->ds[0][0];
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_actividad_ciiu != $this->actividad_ciiu || (isset($bFlagRead_actividad_ciiu) && $bFlagRead_actividad_ciiu)))
    {
        $this->ajax_return_values_actividad_ciiu(true);
    }
    if (($original_codigoproveedor != $this->codigoproveedor || (isset($bFlagRead_codigoproveedor) && $bFlagRead_codigoproveedor)))
    {
        $this->ajax_return_values_codigoproveedor(true);
    }
    if (($original_descrip != $this->descrip || (isset($bFlagRead_descrip) && $bFlagRead_descrip)))
    {
        $this->ajax_return_values_descrip(true);
    }
}
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off'; 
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
      $this->calificacion = str_replace($sc_parm1, $sc_parm2, $this->calificacion); 
      $this->dsctopie = str_replace($sc_parm1, $sc_parm2, $this->dsctopie); 
      $this->dsctopronto = str_replace($sc_parm1, $sc_parm2, $this->dsctopronto); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->calificacion = "'" . $this->calificacion . "'";
      $this->dsctopie = "'" . $this->dsctopie . "'";
      $this->dsctopronto = "'" . $this->dsctopronto . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->calificacion = str_replace("'", "", $this->calificacion); 
      $this->dsctopie = str_replace("'", "", $this->dsctopie); 
      $this->dsctopronto = str_replace("'", "", $this->dsctopronto); 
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
      $_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoproveedor = $this->codigoproveedor;
}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
     $_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro']='off';



 
      $nm_select = "Select idproveedores from proveedores where centrocostop=$this->centrocostop  order by idproveedores DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
     if ($this->centrocostop != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds3[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds3 = false;
          $this->ds3_erro = $this->Db->ErrorMsg();
      } 
     } 
;


$consecutivo=($this->ds3[0][0]);
$conse=$consecutivo+1;

 
      $nm_select = "Select prefijo from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
$pre=($this->ds4[0][0]);			
	
$ref="$pre PV$conse";

$refsinespacio=str_replace(" ", "", "$ref");	
	
$this->codigoproveedor =$refsinespacio;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigoproveedor != $this->codigoproveedor || (isset($bFlagRead_codigoproveedor) && $bFlagRead_codigoproveedor)))
    {
        $this->ajax_return_values_codigoproveedor(true);
    }
}
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoproveedor = $this->codigoproveedor;
}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
      
      $nm_select = "Select prefijo from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
		  
$pre=($this->ds4[0][0]);		

$ref="$pre PV$this->idproveedores ";
$refsinespacio=str_replace(" ", "", "$ref");
$this->codigoproveedor =$refsinespacio;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigoproveedor != $this->codigoproveedor || (isset($bFlagRead_codigoproveedor) && $bFlagRead_codigoproveedor)))
    {
        $this->ajax_return_values_codigoproveedor(true);
    }
}
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['codigoproveedor'] = $this->codigoproveedor;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['tipoidentificacion'] = $this->tipoidentificacion;
      $NM_val_form['identificacion'] = $this->identificacion;
      $NM_val_form['digito_verifica'] = $this->digito_verifica;
      $NM_val_form['primer_nombre'] = $this->primer_nombre;
      $NM_val_form['segundo_nombre'] = $this->segundo_nombre;
      $NM_val_form['primer_apellido'] = $this->primer_apellido;
      $NM_val_form['segundo_apellido'] = $this->segundo_apellido;
      $NM_val_form['razon_social'] = $this->razon_social;
      $NM_val_form['nom_comercial'] = $this->nom_comercial;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['pais'] = $this->pais;
      $NM_val_form['departamento'] = $this->departamento;
      $NM_val_form['municipio'] = $this->municipio;
      $NM_val_form['representante_legal'] = $this->representante_legal;
      $NM_val_form['regimen'] = $this->regimen;
      $NM_val_form['actividad_ciiu'] = $this->actividad_ciiu;
      $NM_val_form['descrip'] = $this->descrip;
      $NM_val_form['banco'] = $this->banco;
      $NM_val_form['sucursal'] = $this->sucursal;
      $NM_val_form['tipo_cuenta'] = $this->tipo_cuenta;
      $NM_val_form['numero_cuenta'] = $this->numero_cuenta;
      $NM_val_form['tiempoentrega'] = $this->tiempoentrega;
      $NM_val_form['calificacion'] = $this->calificacion;
      $NM_val_form['cupo_credito'] = $this->cupo_credito;
      $NM_val_form['termino_pago'] = $this->termino_pago;
      $NM_val_form['dsctopie'] = $this->dsctopie;
      $NM_val_form['dsctopronto'] = $this->dsctopronto;
      $NM_val_form['impuestos'] = $this->impuestos;
      $NM_val_form['contacto'] = $this->contacto;
      $NM_val_form['cargo_contacto'] = $this->cargo_contacto;
      $NM_val_form['telefono_contacto'] = $this->telefono_contacto;
      $NM_val_form['correo_contacto'] = $this->correo_contacto;
      $NM_val_form['telefono_empresa'] = $this->telefono_empresa;
      $NM_val_form['pagina_web'] = $this->pagina_web;
      $NM_val_form['otr'] = $this->otr;
      $NM_val_form['otras'] = $this->otras;
      $NM_val_form['docu'] = $this->docu;
      $NM_val_form['idproveedores'] = $this->idproveedores;
      $NM_val_form['centrocostop'] = $this->centrocostop;
      if ($this->idproveedores == "")  
      { 
          $this->idproveedores = 0;
      } 
      if ($this->tipoidentificacion == "")  
      { 
          $this->tipoidentificacion = 0;
          $this->sc_force_zero[] = 'tipoidentificacion';
      } 
      if ($this->pais == "")  
      { 
          $this->pais = 0;
          $this->sc_force_zero[] = 'pais';
      } 
      if ($this->departamento == "")  
      { 
          $this->departamento = 0;
          $this->sc_force_zero[] = 'departamento';
      } 
      if ($this->municipio == "")  
      { 
          $this->municipio = 0;
          $this->sc_force_zero[] = 'municipio';
      } 
      if ($this->telefono_empresa == "")  
      { 
          $this->telefono_empresa = 0;
          $this->sc_force_zero[] = 'telefono_empresa';
      } 
      if ($this->telefono_contacto == "")  
      { 
          $this->telefono_contacto = 0;
          $this->sc_force_zero[] = 'telefono_contacto';
      } 
      if ($this->actividad_ciiu == "")  
      { 
          $this->actividad_ciiu = 0;
          $this->sc_force_zero[] = 'actividad_ciiu';
      } 
      if ($this->banco == "")  
      { 
          $this->banco = 0;
          $this->sc_force_zero[] = 'banco';
      } 
      if ($this->sucursal == "")  
      { 
          $this->sucursal = 0;
          $this->sc_force_zero[] = 'sucursal';
      } 
      if ($this->tipo_cuenta == "")  
      { 
          $this->tipo_cuenta = 0;
          $this->sc_force_zero[] = 'tipo_cuenta';
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->cupo_credito == "")  
      { 
          $this->cupo_credito = 0;
          $this->sc_force_zero[] = 'cupo_credito';
      } 
      if ($this->termino_pago == "")  
      { 
          $this->termino_pago = 0;
          $this->sc_force_zero[] = 'termino_pago';
      } 
      if ($this->dsctopie == "")  
      { 
          $this->dsctopie = 0;
          $this->sc_force_zero[] = 'dsctopie';
      } 
      if ($this->dsctopronto == "")  
      { 
          $this->dsctopronto = 0;
          $this->sc_force_zero[] = 'dsctopronto';
      } 
      if ($this->regimen == "")  
      { 
          $this->regimen = 0;
          $this->sc_force_zero[] = 'regimen';
      } 
      if ($this->centrocostop == "")  
      { 
          $this->centrocostop = 0;
          $this->sc_force_zero[] = 'centrocostop';
      } 
      if ($this->tiempoentrega == "")  
      { 
          $this->tiempoentrega = 0;
          $this->sc_force_zero[] = 'tiempoentrega';
      } 
      if ($this->calificacion == "")  
      { 
          $this->calificacion = 0;
          $this->sc_force_zero[] = 'calificacion';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->codigoproveedor_before_qstr = $this->codigoproveedor;
          $this->codigoproveedor = substr($this->Db->qstr($this->codigoproveedor), 1, -1); 
          if ($this->codigoproveedor == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codigoproveedor = "null"; 
              $NM_val_null[] = "codigoproveedor";
          } 
          $this->identificacion_before_qstr = $this->identificacion;
          $this->identificacion = substr($this->Db->qstr($this->identificacion), 1, -1); 
          if ($this->identificacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->identificacion = "null"; 
              $NM_val_null[] = "identificacion";
          } 
          $this->digito_verifica_before_qstr = $this->digito_verifica;
          $this->digito_verifica = substr($this->Db->qstr($this->digito_verifica), 1, -1); 
          if ($this->digito_verifica == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->digito_verifica = "null"; 
              $NM_val_null[] = "digito_verifica";
          } 
          $this->primer_nombre_before_qstr = $this->primer_nombre;
          $this->primer_nombre = substr($this->Db->qstr($this->primer_nombre), 1, -1); 
          if ($this->primer_nombre == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->primer_nombre = "null"; 
              $NM_val_null[] = "primer_nombre";
          } 
          $this->segundo_nombre_before_qstr = $this->segundo_nombre;
          $this->segundo_nombre = substr($this->Db->qstr($this->segundo_nombre), 1, -1); 
          if ($this->segundo_nombre == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->segundo_nombre = "null"; 
              $NM_val_null[] = "segundo_nombre";
          } 
          $this->primer_apellido_before_qstr = $this->primer_apellido;
          $this->primer_apellido = substr($this->Db->qstr($this->primer_apellido), 1, -1); 
          if ($this->primer_apellido == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->primer_apellido = "null"; 
              $NM_val_null[] = "primer_apellido";
          } 
          $this->segundo_apellido_before_qstr = $this->segundo_apellido;
          $this->segundo_apellido = substr($this->Db->qstr($this->segundo_apellido), 1, -1); 
          if ($this->segundo_apellido == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->segundo_apellido = "null"; 
              $NM_val_null[] = "segundo_apellido";
          } 
          $this->razon_social_before_qstr = $this->razon_social;
          $this->razon_social = substr($this->Db->qstr($this->razon_social), 1, -1); 
          if ($this->razon_social == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->razon_social = "null"; 
              $NM_val_null[] = "razon_social";
          } 
          $this->nom_comercial_before_qstr = $this->nom_comercial;
          $this->nom_comercial = substr($this->Db->qstr($this->nom_comercial), 1, -1); 
          if ($this->nom_comercial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nom_comercial = "null"; 
              $NM_val_null[] = "nom_comercial";
          } 
          $this->direccion_before_qstr = $this->direccion;
          $this->direccion = substr($this->Db->qstr($this->direccion), 1, -1); 
          if ($this->direccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->direccion = "null"; 
              $NM_val_null[] = "direccion";
          } 
          $this->contacto_before_qstr = $this->contacto;
          $this->contacto = substr($this->Db->qstr($this->contacto), 1, -1); 
          if ($this->contacto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->contacto = "null"; 
              $NM_val_null[] = "contacto";
          } 
          $this->cargo_contacto_before_qstr = $this->cargo_contacto;
          $this->cargo_contacto = substr($this->Db->qstr($this->cargo_contacto), 1, -1); 
          if ($this->cargo_contacto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cargo_contacto = "null"; 
              $NM_val_null[] = "cargo_contacto";
          } 
          $this->correo_contacto_before_qstr = $this->correo_contacto;
          $this->correo_contacto = substr($this->Db->qstr($this->correo_contacto), 1, -1); 
          if ($this->correo_contacto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->correo_contacto = "null"; 
              $NM_val_null[] = "correo_contacto";
          } 
          $this->pagina_web_before_qstr = $this->pagina_web;
          $this->pagina_web = substr($this->Db->qstr($this->pagina_web), 1, -1); 
          if ($this->pagina_web == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pagina_web = "null"; 
              $NM_val_null[] = "pagina_web";
          } 
          $this->representante_legal_before_qstr = $this->representante_legal;
          $this->representante_legal = substr($this->Db->qstr($this->representante_legal), 1, -1); 
          if ($this->representante_legal == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->representante_legal = "null"; 
              $NM_val_null[] = "representante_legal";
          } 
          $this->numero_cuenta_before_qstr = $this->numero_cuenta;
          $this->numero_cuenta = substr($this->Db->qstr($this->numero_cuenta), 1, -1); 
          if ($this->numero_cuenta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->numero_cuenta = "null"; 
              $NM_val_null[] = "numero_cuenta";
          } 
          $this->impuestos_before_qstr = $this->impuestos;
          $this->impuestos = substr($this->Db->qstr($this->impuestos), 1, -1); 
          if ($this->impuestos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->impuestos = "null"; 
              $NM_val_null[] = "impuestos";
          } 
          $this->otras_before_qstr = $this->otras;
          $this->otras = substr($this->Db->qstr($this->otras), 1, -1); 
          if ($this->otras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->otras = "null"; 
              $NM_val_null[] = "otras";
          } 
          $this->otr_before_qstr = $this->otr;
          $this->otr = substr($this->Db->qstr($this->otr), 1, -1); 
          if ($this->otr == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->otr = "null"; 
              $NM_val_null[] = "otr";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 proveedor_centrocosto_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET codigoproveedor = '$this->codigoproveedor', tipoidentificacion = $this->tipoidentificacion, identificacion = '$this->identificacion', digito_verifica = '$this->digito_verifica', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', razon_social = '$this->razon_social', nom_comercial = '$this->nom_comercial', direccion = '$this->direccion', pais = $this->pais, departamento = $this->departamento, municipio = $this->municipio, telefono_empresa = $this->telefono_empresa, contacto = '$this->contacto', cargo_contacto = '$this->cargo_contacto', telefono_contacto = $this->telefono_contacto, correo_contacto = '$this->correo_contacto', pagina_web = '$this->pagina_web', representante_legal = '$this->representante_legal', actividad_ciiu = $this->actividad_ciiu, banco = $this->banco, sucursal = $this->sucursal, tipo_cuenta = $this->tipo_cuenta, numero_cuenta = '$this->numero_cuenta', estado = $this->estado, cupo_credito = $this->cupo_credito, termino_pago = $this->termino_pago, impuestos = '$this->impuestos', dsctopie = $this->dsctopie, dsctopronto = $this->dsctopronto, regimen = $this->regimen, tiempoentrega = $this->tiempoentrega, calificacion = $this->calificacion";  
              } 
              if (isset($NM_val_form['centrocostop']) && $NM_val_form['centrocostop'] != $this->nmgp_dados_select['centrocostop']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " centrocostop = $this->centrocostop"; 
                  $comando_oracle        .= " centrocostop = $this->centrocostop"; 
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
                  $comando .= " WHERE idproveedores = $this->idproveedores ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE idproveedores = $this->idproveedores ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE idproveedores = $this->idproveedores ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE idproveedores = $this->idproveedores ";  
              }  
              else  
              {
                  $comando .= " WHERE idproveedores = $this->idproveedores ";  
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
                                  proveedor_centrocosto_mob_pack_ajax_response();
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
                      $NM_cmp_auto = "id_doc";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'proveedor_centrocosto_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_docu));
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
                          $sMUDelete = "DELETE FROM documentos_proveedor WHERE id_doc IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  proveedor_centrocosto_mob_pack_ajax_response();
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
                          $sMUFileData = @file_get_contents($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
                          {
                              $sMUFileData = str_replace("'", "''", $sMUFileData);
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData);
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          else
                          {
                              $sMUFileData = addslashes($sMUFileData);
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", EMPTY_BLOB(), " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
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
                                  proveedor_centrocosto_mob_pack_ajax_response();
                              }
                              exit;
                          }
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
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc =  $rsy->fields[0];
                 $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_id()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SELECT dbinfo('sqlca.sqlerrd1') FROM documentos_proveedor"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_rowid()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                          {
                              if (trim($sMUFileData) != "")
                              {
                                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob(documentos_proveedor, doc, " . $sMUFileData . ", \"id_doc = " . $sc_mu_field_id_doc . "\")";
                                  $rs_mu_file = $this->Db->UpdateBlob("documentos_proveedor", "doc", $sMUFileData, "id_doc = " . $sc_mu_field_id_doc);
                                  if ($rs_mu_file === false)
                                  {
                                      $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                                      $this->NM_rollback_db();
                                      if ($this->NM_ajax_flag)
                                      {
                                          proveedor_centrocosto_mob_pack_ajax_response();
                                      }
                                      exit;
                                  }
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              if (trim($sMUFileData) != "")
                              {
                                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob(documentos_proveedor, doc, " . $sMUFileData . ", \"id_doc = " . $sc_mu_field_id_doc . "\")";
                                  $rs_mu_file = $this->Db->UpdateBlob("documentos_proveedor", "doc", $sMUFileData, "id_doc = " . $sc_mu_field_id_doc);
                                  if ($rs_mu_file === false)
                                  {
                                      $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                                      $this->NM_rollback_db();
                                      if ($this->NM_ajax_flag)
                                      {
                                          proveedor_centrocosto_mob_pack_ajax_response();
                                      }
                                      exit;
                                  }
                              }
                          }
                      }
                  }
          $this->codigoproveedor = $this->codigoproveedor_before_qstr;
          $this->identificacion = $this->identificacion_before_qstr;
          $this->digito_verifica = $this->digito_verifica_before_qstr;
          $this->primer_nombre = $this->primer_nombre_before_qstr;
          $this->segundo_nombre = $this->segundo_nombre_before_qstr;
          $this->primer_apellido = $this->primer_apellido_before_qstr;
          $this->segundo_apellido = $this->segundo_apellido_before_qstr;
          $this->razon_social = $this->razon_social_before_qstr;
          $this->nom_comercial = $this->nom_comercial_before_qstr;
          $this->direccion = $this->direccion_before_qstr;
          $this->contacto = $this->contacto_before_qstr;
          $this->cargo_contacto = $this->cargo_contacto_before_qstr;
          $this->correo_contacto = $this->correo_contacto_before_qstr;
          $this->pagina_web = $this->pagina_web_before_qstr;
          $this->representante_legal = $this->representante_legal_before_qstr;
          $this->numero_cuenta = $this->numero_cuenta_before_qstr;
          $this->impuestos = $this->impuestos_before_qstr;
          $this->otras = $this->otras_before_qstr;
          $this->otr = $this->otr_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['idproveedores'])) { $this->idproveedores = $NM_val_form['idproveedores']; }
              elseif (isset($this->idproveedores)) { $this->nm_limpa_alfa($this->idproveedores); }
              if     (isset($NM_val_form) && isset($NM_val_form['codigoproveedor'])) { $this->codigoproveedor = $NM_val_form['codigoproveedor']; }
              elseif (isset($this->codigoproveedor)) { $this->nm_limpa_alfa($this->codigoproveedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipoidentificacion'])) { $this->tipoidentificacion = $NM_val_form['tipoidentificacion']; }
              elseif (isset($this->tipoidentificacion)) { $this->nm_limpa_alfa($this->tipoidentificacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['identificacion'])) { $this->identificacion = $NM_val_form['identificacion']; }
              elseif (isset($this->identificacion)) { $this->nm_limpa_alfa($this->identificacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['digito_verifica'])) { $this->digito_verifica = $NM_val_form['digito_verifica']; }
              elseif (isset($this->digito_verifica)) { $this->nm_limpa_alfa($this->digito_verifica); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_nombre'])) { $this->primer_nombre = $NM_val_form['primer_nombre']; }
              elseif (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['segundo_nombre'])) { $this->segundo_nombre = $NM_val_form['segundo_nombre']; }
              elseif (isset($this->segundo_nombre)) { $this->nm_limpa_alfa($this->segundo_nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_apellido'])) { $this->primer_apellido = $NM_val_form['primer_apellido']; }
              elseif (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
              if     (isset($NM_val_form) && isset($NM_val_form['segundo_apellido'])) { $this->segundo_apellido = $NM_val_form['segundo_apellido']; }
              elseif (isset($this->segundo_apellido)) { $this->nm_limpa_alfa($this->segundo_apellido); }
              if     (isset($NM_val_form) && isset($NM_val_form['razon_social'])) { $this->razon_social = $NM_val_form['razon_social']; }
              elseif (isset($this->razon_social)) { $this->nm_limpa_alfa($this->razon_social); }
              if     (isset($NM_val_form) && isset($NM_val_form['nom_comercial'])) { $this->nom_comercial = $NM_val_form['nom_comercial']; }
              elseif (isset($this->nom_comercial)) { $this->nm_limpa_alfa($this->nom_comercial); }
              if     (isset($NM_val_form) && isset($NM_val_form['direccion'])) { $this->direccion = $NM_val_form['direccion']; }
              elseif (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['pais'])) { $this->pais = $NM_val_form['pais']; }
              elseif (isset($this->pais)) { $this->nm_limpa_alfa($this->pais); }
              if     (isset($NM_val_form) && isset($NM_val_form['departamento'])) { $this->departamento = $NM_val_form['departamento']; }
              elseif (isset($this->departamento)) { $this->nm_limpa_alfa($this->departamento); }
              if     (isset($NM_val_form) && isset($NM_val_form['municipio'])) { $this->municipio = $NM_val_form['municipio']; }
              elseif (isset($this->municipio)) { $this->nm_limpa_alfa($this->municipio); }
              if     (isset($NM_val_form) && isset($NM_val_form['telefono_empresa'])) { $this->telefono_empresa = $NM_val_form['telefono_empresa']; }
              elseif (isset($this->telefono_empresa)) { $this->nm_limpa_alfa($this->telefono_empresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['contacto'])) { $this->contacto = $NM_val_form['contacto']; }
              elseif (isset($this->contacto)) { $this->nm_limpa_alfa($this->contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['cargo_contacto'])) { $this->cargo_contacto = $NM_val_form['cargo_contacto']; }
              elseif (isset($this->cargo_contacto)) { $this->nm_limpa_alfa($this->cargo_contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['telefono_contacto'])) { $this->telefono_contacto = $NM_val_form['telefono_contacto']; }
              elseif (isset($this->telefono_contacto)) { $this->nm_limpa_alfa($this->telefono_contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['correo_contacto'])) { $this->correo_contacto = $NM_val_form['correo_contacto']; }
              elseif (isset($this->correo_contacto)) { $this->nm_limpa_alfa($this->correo_contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['pagina_web'])) { $this->pagina_web = $NM_val_form['pagina_web']; }
              elseif (isset($this->pagina_web)) { $this->nm_limpa_alfa($this->pagina_web); }
              if     (isset($NM_val_form) && isset($NM_val_form['representante_legal'])) { $this->representante_legal = $NM_val_form['representante_legal']; }
              elseif (isset($this->representante_legal)) { $this->nm_limpa_alfa($this->representante_legal); }
              if     (isset($NM_val_form) && isset($NM_val_form['actividad_ciiu'])) { $this->actividad_ciiu = $NM_val_form['actividad_ciiu']; }
              elseif (isset($this->actividad_ciiu)) { $this->nm_limpa_alfa($this->actividad_ciiu); }
              if     (isset($NM_val_form) && isset($NM_val_form['banco'])) { $this->banco = $NM_val_form['banco']; }
              elseif (isset($this->banco)) { $this->nm_limpa_alfa($this->banco); }
              if     (isset($NM_val_form) && isset($NM_val_form['sucursal'])) { $this->sucursal = $NM_val_form['sucursal']; }
              elseif (isset($this->sucursal)) { $this->nm_limpa_alfa($this->sucursal); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta'])) { $this->tipo_cuenta = $NM_val_form['tipo_cuenta']; }
              elseif (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_cuenta'])) { $this->numero_cuenta = $NM_val_form['numero_cuenta']; }
              elseif (isset($this->numero_cuenta)) { $this->nm_limpa_alfa($this->numero_cuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['cupo_credito'])) { $this->cupo_credito = $NM_val_form['cupo_credito']; }
              elseif (isset($this->cupo_credito)) { $this->nm_limpa_alfa($this->cupo_credito); }
              if     (isset($NM_val_form) && isset($NM_val_form['termino_pago'])) { $this->termino_pago = $NM_val_form['termino_pago']; }
              elseif (isset($this->termino_pago)) { $this->nm_limpa_alfa($this->termino_pago); }
              if     (isset($NM_val_form) && isset($NM_val_form['impuestos'])) { $this->impuestos = $NM_val_form['impuestos']; }
              elseif (isset($this->impuestos)) { $this->nm_limpa_alfa($this->impuestos); }
              if     (isset($NM_val_form) && isset($NM_val_form['dsctopie'])) { $this->dsctopie = $NM_val_form['dsctopie']; }
              elseif (isset($this->dsctopie)) { $this->nm_limpa_alfa($this->dsctopie); }
              if     (isset($NM_val_form) && isset($NM_val_form['dsctopronto'])) { $this->dsctopronto = $NM_val_form['dsctopronto']; }
              elseif (isset($this->dsctopronto)) { $this->nm_limpa_alfa($this->dsctopronto); }
              if     (isset($NM_val_form) && isset($NM_val_form['regimen'])) { $this->regimen = $NM_val_form['regimen']; }
              elseif (isset($this->regimen)) { $this->nm_limpa_alfa($this->regimen); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiempoentrega'])) { $this->tiempoentrega = $NM_val_form['tiempoentrega']; }
              elseif (isset($this->tiempoentrega)) { $this->nm_limpa_alfa($this->tiempoentrega); }
              if     (isset($NM_val_form) && isset($NM_val_form['calificacion'])) { $this->calificacion = $NM_val_form['calificacion']; }
              elseif (isset($this->calificacion)) { $this->nm_limpa_alfa($this->calificacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['otras'])) { $this->otras = $NM_val_form['otras']; }
              elseif (isset($this->otras)) { $this->nm_limpa_alfa($this->otras); }
              if     (isset($NM_val_form) && isset($NM_val_form['otr'])) { $this->otr = $NM_val_form['otr']; }
              elseif (isset($this->otr)) { $this->nm_limpa_alfa($this->otr); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('codigoproveedor', 'estado', 'tipoidentificacion', 'identificacion', 'digito_verifica', 'primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'razon_social', 'nom_comercial', 'direccion', 'pais', 'departamento', 'municipio', 'representante_legal', 'regimen', 'actividad_ciiu', 'descrip', 'banco', 'sucursal', 'tipo_cuenta', 'numero_cuenta', 'tiempoentrega', 'calificacion', 'cupo_credito', 'termino_pago', 'dsctopie', 'dsctopronto', 'impuestos', 'contacto', 'cargo_contacto', 'telefono_contacto', 'correo_contacto', 'telefono_empresa', 'pagina_web', 'otr', 'otras', 'docu'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          $bInsertOk = true;
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 0) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_pkey']); 
              $this->nmgp_opcao = "nada"; 
              $GLOBALS["erro_incl"] = 1; 
              $bInsertOk = false;
              $this->sc_evento = 'insert';
          } 
          $rs1->Close(); 
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      proveedor_centrocosto_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->docu_scfile_name, $dir_file, "docu");
              if (trim($this->docu_scfile_name) != $_test_file)
              {
                  $this->docu_scfile_name = $_test_file;
                  $this->docu = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES ($this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion) VALUES (" . $NM_seq_auto . "$this->idproveedores, '$this->codigoproveedor', $this->tipoidentificacion, '$this->identificacion', '$this->digito_verifica', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->razon_social', '$this->nom_comercial', '$this->direccion', $this->pais, $this->departamento, $this->municipio, $this->telefono_empresa, '$this->contacto', '$this->cargo_contacto', $this->telefono_contacto, '$this->correo_contacto', '$this->pagina_web', '$this->representante_legal', $this->actividad_ciiu, $this->banco, $this->sucursal, $this->tipo_cuenta, '$this->numero_cuenta', $this->estado, $this->cupo_credito, $this->termino_pago, '$this->impuestos', $this->dsctopie, $this->dsctopronto, $this->regimen, $this->centrocostop, $this->tiempoentrega, $this->calificacion)"; 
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
                              proveedor_centrocosto_mob_pack_ajax_response();
                              exit; 
                          }
                      }  
                  }  
              }  
              if ('refresh_insert' != $this->nmgp_opcao)
              {

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "id_doc";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'proveedor_centrocosto_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_docu));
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
                          $sMUDelete = "DELETE FROM documentos_proveedor WHERE id_doc IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  proveedor_centrocosto_mob_pack_ajax_response();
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
                          $sMUFileData = @file_get_contents($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
                          {
                              $sMUFileData = str_replace("'", "''", $sMUFileData);
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData);
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              if (substr($sMUFileData, 0, 4) != '*nm*' && $sMUFileData != 'null' && $sMUFileData != '')
                              {
                                  $sMUFileData = '*nm*' . base64_encode($sMUFileData) ;
                              }
                          }
                          else
                          {
                              $sMUFileData = addslashes($sMUFileData);
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", EMPTY_BLOB(), " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO documentos_proveedor (" . $NM_cmp_auto . ", doc, nombre, id_proveedor) VALUES (" . $NM_seq_auto . ", '" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO documentos_proveedor (doc, nombre, id_proveedor) VALUES ('" . $sMUFileData . "', " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idproveedores . ")"; 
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
                                  proveedor_centrocosto_mob_pack_ajax_response();
                              }
                              exit;
                          }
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
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc =  $rsy->fields[0];
                 $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_id()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SELECT dbinfo('sqlca.sqlerrd1') FROM documentos_proveedor"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_rowid()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      if ($this->NM_ajax_flag)
                      {
                          proveedor_centrocosto_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $sc_mu_field_id_doc = $rsy->fields[0];
                  $rsy->Close(); 
              } 
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                          {
                              if (trim($sMUFileData) != "")
                              {
                                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob(documentos_proveedor, doc, " . $sMUFileData . ", \"id_doc = " . $sc_mu_field_id_doc . "\")";
                                  $rs_mu_file = $this->Db->UpdateBlob("documentos_proveedor", "doc", $sMUFileData, "id_doc = " . $sc_mu_field_id_doc);
                                  if ($rs_mu_file === false)
                                  {
                                      $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                                      $this->NM_rollback_db();
                                      if ($this->NM_ajax_flag)
                                      {
                                          proveedor_centrocosto_mob_pack_ajax_response();
                                      }
                                      exit;
                                  }
                              }
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              if (trim($sMUFileData) != "")
                              {
                                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob(documentos_proveedor, doc, " . $sMUFileData . ", \"id_doc = " . $sc_mu_field_id_doc . "\")";
                                  $rs_mu_file = $this->Db->UpdateBlob("documentos_proveedor", "doc", $sMUFileData, "id_doc = " . $sc_mu_field_id_doc);
                                  if ($rs_mu_file === false)
                                  {
                                      $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                                      $this->NM_rollback_db();
                                      if ($this->NM_ajax_flag)
                                      {
                                          proveedor_centrocosto_mob_pack_ajax_response();
                                      }
                                      exit;
                                  }
                              }
                          }
                      }
                  }
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_redir_insert'] != "S"))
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->idproveedores = substr($this->Db->qstr($this->idproveedores), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "idproveedor = " . $this->idproveedores . "";
              $this->form_sucursal_proveedor_mob->ini_controle();
              if ($this->form_sucursal_proveedor_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_provee = " . $this->idproveedores . "";
              $this->form_otros_cotactos_proveedor_mob->ini_controle();
              if ($this->form_otros_cotactos_proveedor_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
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
              $sMUDelete = "DELETE FROM documentos_proveedor WHERE id_proveedor = " . $this->idproveedores . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      proveedor_centrocosto_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idproveedores = $this->idproveedores "); 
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
                          proveedor_centrocosto_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['parms'] = "idproveedores?#?$this->idproveedores?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->idproveedores = substr($this->Db->qstr($this->idproveedores), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->idproveedores)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->idproveedores) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("centrocostop=" . $_SESSION['usr_empresa'] . "");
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_proveedor_centrocosto_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] = $qt_geral_reg_proveedor_centrocosto_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->idproveedores))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "idproveedores < $this->idproveedores "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "idproveedores < $this->idproveedores "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "idproveedores < $this->idproveedores "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "idproveedores < $this->idproveedores "; 
              }
              else  
              {
                  $Key_Where = "idproveedores < $this->idproveedores "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_proveedor_centrocosto_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] > $qt_geral_reg_proveedor_centrocosto_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = $qt_geral_reg_proveedor_centrocosto_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = $qt_geral_reg_proveedor_centrocosto_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT idproveedores, codigoproveedor, tipoidentificacion, identificacion, digito_verifica, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, razon_social, nom_comercial, direccion, pais, departamento, municipio, telefono_empresa, contacto, cargo_contacto, telefono_contacto, correo_contacto, pagina_web, representante_legal, actividad_ciiu, banco, sucursal, tipo_cuenta, numero_cuenta, estado, cupo_credito, termino_pago, impuestos, dsctopie, dsctopronto, regimen, centrocostop, tiempoentrega, calificacion from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "centrocostop=" . $_SESSION['usr_empresa'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  else  
                  {
                     $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }
              } 
              else
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                      $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                      $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                      $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                      $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }  
                  else  
                  {
                      $aWhere[] = "idproveedores = $this->idproveedores"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "idproveedores";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter'] = true;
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
              $this->idproveedores = $rs->fields[0] ; 
              $this->nmgp_dados_select['idproveedores'] = $this->idproveedores;
              $this->codigoproveedor = $rs->fields[1] ; 
              $this->nmgp_dados_select['codigoproveedor'] = $this->codigoproveedor;
              $this->tipoidentificacion = $rs->fields[2] ; 
              $this->nmgp_dados_select['tipoidentificacion'] = $this->tipoidentificacion;
              $this->identificacion = $rs->fields[3] ; 
              $this->nmgp_dados_select['identificacion'] = $this->identificacion;
              $this->digito_verifica = $rs->fields[4] ; 
              $this->nmgp_dados_select['digito_verifica'] = $this->digito_verifica;
              $this->primer_nombre = $rs->fields[5] ; 
              $this->nmgp_dados_select['primer_nombre'] = $this->primer_nombre;
              $this->segundo_nombre = $rs->fields[6] ; 
              $this->nmgp_dados_select['segundo_nombre'] = $this->segundo_nombre;
              $this->primer_apellido = $rs->fields[7] ; 
              $this->nmgp_dados_select['primer_apellido'] = $this->primer_apellido;
              $this->segundo_apellido = $rs->fields[8] ; 
              $this->nmgp_dados_select['segundo_apellido'] = $this->segundo_apellido;
              $this->razon_social = $rs->fields[9] ; 
              $this->nmgp_dados_select['razon_social'] = $this->razon_social;
              $this->nom_comercial = $rs->fields[10] ; 
              $this->nmgp_dados_select['nom_comercial'] = $this->nom_comercial;
              $this->direccion = $rs->fields[11] ; 
              $this->nmgp_dados_select['direccion'] = $this->direccion;
              $this->pais = $rs->fields[12] ; 
              $this->nmgp_dados_select['pais'] = $this->pais;
              $this->departamento = $rs->fields[13] ; 
              $this->nmgp_dados_select['departamento'] = $this->departamento;
              $this->municipio = $rs->fields[14] ; 
              $this->nmgp_dados_select['municipio'] = $this->municipio;
              $this->telefono_empresa = $rs->fields[15] ; 
              $this->nmgp_dados_select['telefono_empresa'] = $this->telefono_empresa;
              $this->contacto = $rs->fields[16] ; 
              $this->nmgp_dados_select['contacto'] = $this->contacto;
              $this->cargo_contacto = $rs->fields[17] ; 
              $this->nmgp_dados_select['cargo_contacto'] = $this->cargo_contacto;
              $this->telefono_contacto = $rs->fields[18] ; 
              $this->nmgp_dados_select['telefono_contacto'] = $this->telefono_contacto;
              $this->correo_contacto = $rs->fields[19] ; 
              $this->nmgp_dados_select['correo_contacto'] = $this->correo_contacto;
              $this->pagina_web = $rs->fields[20] ; 
              $this->nmgp_dados_select['pagina_web'] = $this->pagina_web;
              $this->representante_legal = $rs->fields[21] ; 
              $this->nmgp_dados_select['representante_legal'] = $this->representante_legal;
              $this->actividad_ciiu = $rs->fields[22] ; 
              $this->nmgp_dados_select['actividad_ciiu'] = $this->actividad_ciiu;
              $this->banco = $rs->fields[23] ; 
              $this->nmgp_dados_select['banco'] = $this->banco;
              $this->sucursal = $rs->fields[24] ; 
              $this->nmgp_dados_select['sucursal'] = $this->sucursal;
              $this->tipo_cuenta = $rs->fields[25] ; 
              $this->nmgp_dados_select['tipo_cuenta'] = $this->tipo_cuenta;
              $this->numero_cuenta = $rs->fields[26] ; 
              $this->nmgp_dados_select['numero_cuenta'] = $this->numero_cuenta;
              $this->estado = $rs->fields[27] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->cupo_credito = trim($rs->fields[28]) ; 
              $this->nmgp_dados_select['cupo_credito'] = $this->cupo_credito;
              $this->termino_pago = $rs->fields[29] ; 
              $this->nmgp_dados_select['termino_pago'] = $this->termino_pago;
              $this->impuestos = $rs->fields[30] ; 
              $this->nmgp_dados_select['impuestos'] = $this->impuestos;
              $this->dsctopie = trim($rs->fields[31]) ; 
              $this->nmgp_dados_select['dsctopie'] = $this->dsctopie;
              $this->dsctopronto = trim($rs->fields[32]) ; 
              $this->nmgp_dados_select['dsctopronto'] = $this->dsctopronto;
              $this->regimen = $rs->fields[33] ; 
              $this->nmgp_dados_select['regimen'] = $this->regimen;
              $this->centrocostop = $rs->fields[34] ; 
              $this->nmgp_dados_select['centrocostop'] = $this->centrocostop;
              $this->tiempoentrega = $rs->fields[35] ; 
              $this->nmgp_dados_select['tiempoentrega'] = $this->tiempoentrega;
              $this->calificacion = trim($rs->fields[36]) ; 
              $this->nmgp_dados_select['calificacion'] = $this->calificacion;
              $this->otras = $rs->fields[37] ; 
              $this->nmgp_dados_select['otras'] = $this->otras;
              $this->otr = $rs->fields[38] ; 
              $this->nmgp_dados_select['otr'] = $this->otr;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->idproveedores = (string)$this->idproveedores; 
              $this->tipoidentificacion = (string)$this->tipoidentificacion; 
              $this->pais = (string)$this->pais; 
              $this->departamento = (string)$this->departamento; 
              $this->municipio = (string)$this->municipio; 
              $this->telefono_empresa = (string)$this->telefono_empresa; 
              $this->telefono_contacto = (string)$this->telefono_contacto; 
              $this->actividad_ciiu = (string)$this->actividad_ciiu; 
              $this->banco = (string)$this->banco; 
              $this->sucursal = (string)$this->sucursal; 
              $this->tipo_cuenta = (string)$this->tipo_cuenta; 
              $this->estado = (string)$this->estado; 
              $this->cupo_credito = (strpos(strtolower($this->cupo_credito), "e")) ? (float)$this->cupo_credito : $this->cupo_credito; 
              $this->cupo_credito = (string)$this->cupo_credito; 
              $this->termino_pago = (string)$this->termino_pago; 
              $this->dsctopie = (strpos(strtolower($this->dsctopie), "e")) ? (float)$this->dsctopie : $this->dsctopie; 
              $this->dsctopie = (string)$this->dsctopie; 
              $this->dsctopronto = (strpos(strtolower($this->dsctopronto), "e")) ? (float)$this->dsctopronto : $this->dsctopronto; 
              $this->dsctopronto = (string)$this->dsctopronto; 
              $this->regimen = (string)$this->regimen; 
              $this->centrocostop = (string)$this->centrocostop; 
              $this->tiempoentrega = (string)$this->tiempoentrega; 
              $this->calificacion = (strpos(strtolower($this->calificacion), "e")) ? (float)$this->calificacion : $this->calificacion; 
              $this->calificacion = (string)$this->calificacion; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['parms'] = "idproveedores?#?$this->idproveedores?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sub_dir'][0]  = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['reg_start'] < $qt_geral_reg_proveedor_centrocosto_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opcao']   = '';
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
              $this->idproveedores = "";  
              $this->nmgp_dados_form["idproveedores"] = $this->idproveedores;
              $this->codigoproveedor = "";  
              $this->nmgp_dados_form["codigoproveedor"] = $this->codigoproveedor;
              $this->tipoidentificacion = "";  
              $this->nmgp_dados_form["tipoidentificacion"] = $this->tipoidentificacion;
              $this->identificacion = "";  
              $this->nmgp_dados_form["identificacion"] = $this->identificacion;
              $this->digito_verifica = "";  
              $this->nmgp_dados_form["digito_verifica"] = $this->digito_verifica;
              $this->primer_nombre = "";  
              $this->nmgp_dados_form["primer_nombre"] = $this->primer_nombre;
              $this->segundo_nombre = "";  
              $this->nmgp_dados_form["segundo_nombre"] = $this->segundo_nombre;
              $this->primer_apellido = "";  
              $this->nmgp_dados_form["primer_apellido"] = $this->primer_apellido;
              $this->segundo_apellido = "";  
              $this->nmgp_dados_form["segundo_apellido"] = $this->segundo_apellido;
              $this->razon_social = "";  
              $this->nmgp_dados_form["razon_social"] = $this->razon_social;
              $this->nom_comercial = "";  
              $this->nmgp_dados_form["nom_comercial"] = $this->nom_comercial;
              $this->direccion = "";  
              $this->nmgp_dados_form["direccion"] = $this->direccion;
              $this->pais = "";  
              $this->nmgp_dados_form["pais"] = $this->pais;
              $this->departamento = "";  
              $this->nmgp_dados_form["departamento"] = $this->departamento;
              $this->municipio = "";  
              $this->nmgp_dados_form["municipio"] = $this->municipio;
              $this->telefono_empresa = "";  
              $this->nmgp_dados_form["telefono_empresa"] = $this->telefono_empresa;
              $this->contacto = "";  
              $this->nmgp_dados_form["contacto"] = $this->contacto;
              $this->cargo_contacto = "";  
              $this->nmgp_dados_form["cargo_contacto"] = $this->cargo_contacto;
              $this->telefono_contacto = "";  
              $this->nmgp_dados_form["telefono_contacto"] = $this->telefono_contacto;
              $this->correo_contacto = "";  
              $this->nmgp_dados_form["correo_contacto"] = $this->correo_contacto;
              $this->pagina_web = "";  
              $this->nmgp_dados_form["pagina_web"] = $this->pagina_web;
              $this->representante_legal = "";  
              $this->nmgp_dados_form["representante_legal"] = $this->representante_legal;
              $this->actividad_ciiu = "";  
              $this->nmgp_dados_form["actividad_ciiu"] = $this->actividad_ciiu;
              $this->banco = "";  
              $this->nmgp_dados_form["banco"] = $this->banco;
              $this->sucursal = "";  
              $this->nmgp_dados_form["sucursal"] = $this->sucursal;
              $this->tipo_cuenta = "";  
              $this->nmgp_dados_form["tipo_cuenta"] = $this->tipo_cuenta;
              $this->numero_cuenta = "";  
              $this->nmgp_dados_form["numero_cuenta"] = $this->numero_cuenta;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->cupo_credito = "";  
              $this->nmgp_dados_form["cupo_credito"] = $this->cupo_credito;
              $this->termino_pago = "";  
              $this->nmgp_dados_form["termino_pago"] = $this->termino_pago;
              $this->impuestos = "";  
              $this->nmgp_dados_form["impuestos"] = $this->impuestos;
              $this->dsctopie = "";  
              $this->nmgp_dados_form["dsctopie"] = $this->dsctopie;
              $this->dsctopronto = "";  
              $this->nmgp_dados_form["dsctopronto"] = $this->dsctopronto;
              $this->regimen = "";  
              $this->nmgp_dados_form["regimen"] = $this->regimen;
              $this->centrocostop = "" . $_SESSION['usr_empresa'] . "";  
              $this->nmgp_dados_form["centrocostop"] = $this->centrocostop;
              $this->tiempoentrega = "";  
              $this->nmgp_dados_form["tiempoentrega"] = $this->tiempoentrega;
              $this->calificacion = "";  
              $this->nmgp_dados_form["calificacion"] = $this->calificacion;
              $this->descrip = "";  
              $this->nmgp_dados_form["descrip"] = $this->descrip;
              $this->docu = "";  
              $this->nmgp_dados_form["docu"] = $this->docu;
              $this->otras = "";  
              $this->nmgp_dados_form["otras"] = $this->otras;
              $this->otr = "";  
              $this->nmgp_dados_form["otr"] = $this->otr;
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select'];
                  $this->codigoproveedor = $this->nmgp_dados_select['codigoproveedor'];  
                  $this->tipoidentificacion = $this->nmgp_dados_select['tipoidentificacion'];  
                  $this->identificacion = $this->nmgp_dados_select['identificacion'];  
                  $this->digito_verifica = $this->nmgp_dados_select['digito_verifica'];  
                  $this->primer_nombre = $this->nmgp_dados_select['primer_nombre'];  
                  $this->segundo_nombre = $this->nmgp_dados_select['segundo_nombre'];  
                  $this->primer_apellido = $this->nmgp_dados_select['primer_apellido'];  
                  $this->segundo_apellido = $this->nmgp_dados_select['segundo_apellido'];  
                  $this->razon_social = $this->nmgp_dados_select['razon_social'];  
                  $this->nom_comercial = $this->nmgp_dados_select['nom_comercial'];  
                  $this->direccion = $this->nmgp_dados_select['direccion'];  
                  $this->pais = $this->nmgp_dados_select['pais'];  
                  $this->departamento = $this->nmgp_dados_select['departamento'];  
                  $this->municipio = $this->nmgp_dados_select['municipio'];  
                  $this->telefono_empresa = $this->nmgp_dados_select['telefono_empresa'];  
                  $this->contacto = $this->nmgp_dados_select['contacto'];  
                  $this->cargo_contacto = $this->nmgp_dados_select['cargo_contacto'];  
                  $this->telefono_contacto = $this->nmgp_dados_select['telefono_contacto'];  
                  $this->correo_contacto = $this->nmgp_dados_select['correo_contacto'];  
                  $this->pagina_web = $this->nmgp_dados_select['pagina_web'];  
                  $this->representante_legal = $this->nmgp_dados_select['representante_legal'];  
                  $this->actividad_ciiu = $this->nmgp_dados_select['actividad_ciiu'];  
                  $this->banco = $this->nmgp_dados_select['banco'];  
                  $this->sucursal = $this->nmgp_dados_select['sucursal'];  
                  $this->tipo_cuenta = $this->nmgp_dados_select['tipo_cuenta'];  
                  $this->numero_cuenta = $this->nmgp_dados_select['numero_cuenta'];  
                  $this->estado = $this->nmgp_dados_select['estado'];  
                  $this->cupo_credito = $this->nmgp_dados_select['cupo_credito'];  
                  $this->termino_pago = $this->nmgp_dados_select['termino_pago'];  
                  $this->impuestos = $this->nmgp_dados_select['impuestos'];  
                  $this->dsctopie = $this->nmgp_dados_select['dsctopie'];  
                  $this->dsctopronto = $this->nmgp_dados_select['dsctopronto'];  
                  $this->regimen = $this->nmgp_dados_select['regimen'];  
                  $this->centrocostop = $this->nmgp_dados_select['centrocostop'];  
                  $this->tiempoentrega = $this->nmgp_dados_select['tiempoentrega'];  
                  $this->calificacion = $this->nmgp_dados_select['calificacion'];  
                  $this->otras = $this->nmgp_dados_select['otras'];  
                  $this->otr = $this->nmgp_dados_select['otr'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['form_sucursal_proveedor_mob_script_case_init'] ]['form_sucursal_proveedor_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['idproveedores'] =  $this->idproveedores;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dados_select'];
           $this->SC_log_arr['fields']['codigoproveedor']['0'] =  $nmgp_dados_select['codigoproveedor'];
           $this->SC_log_arr['fields']['tipoidentificacion']['0'] =  $nmgp_dados_select['tipoidentificacion'];
           $this->SC_log_arr['fields']['identificacion']['0'] =  $nmgp_dados_select['identificacion'];
           $this->SC_log_arr['fields']['digito_verifica']['0'] =  $nmgp_dados_select['digito_verifica'];
           $this->SC_log_arr['fields']['primer_nombre']['0'] =  $nmgp_dados_select['primer_nombre'];
           $this->SC_log_arr['fields']['segundo_nombre']['0'] =  $nmgp_dados_select['segundo_nombre'];
           $this->SC_log_arr['fields']['primer_apellido']['0'] =  $nmgp_dados_select['primer_apellido'];
           $this->SC_log_arr['fields']['segundo_apellido']['0'] =  $nmgp_dados_select['segundo_apellido'];
           $this->SC_log_arr['fields']['razon_social']['0'] =  $nmgp_dados_select['razon_social'];
           $this->SC_log_arr['fields']['nom_comercial']['0'] =  $nmgp_dados_select['nom_comercial'];
           $this->SC_log_arr['fields']['direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['pais']['0'] =  $nmgp_dados_select['pais'];
           $this->SC_log_arr['fields']['departamento']['0'] =  $nmgp_dados_select['departamento'];
           $this->SC_log_arr['fields']['municipio']['0'] =  $nmgp_dados_select['municipio'];
           $this->SC_log_arr['fields']['telefono_empresa']['0'] =  $nmgp_dados_select['telefono_empresa'];
           $this->SC_log_arr['fields']['contacto']['0'] =  $nmgp_dados_select['contacto'];
           $this->SC_log_arr['fields']['cargo_contacto']['0'] =  $nmgp_dados_select['cargo_contacto'];
           $this->SC_log_arr['fields']['telefono_contacto']['0'] =  $nmgp_dados_select['telefono_contacto'];
           $this->SC_log_arr['fields']['correo_contacto']['0'] =  $nmgp_dados_select['correo_contacto'];
           $this->SC_log_arr['fields']['pagina_web']['0'] =  $nmgp_dados_select['pagina_web'];
           $this->SC_log_arr['fields']['representante_legal']['0'] =  $nmgp_dados_select['representante_legal'];
           $this->SC_log_arr['fields']['actividad_ciiu']['0'] =  $nmgp_dados_select['actividad_ciiu'];
           $this->SC_log_arr['fields']['banco']['0'] =  $nmgp_dados_select['banco'];
           $this->SC_log_arr['fields']['sucursal']['0'] =  $nmgp_dados_select['sucursal'];
           $this->SC_log_arr['fields']['tipo_cuenta']['0'] =  $nmgp_dados_select['tipo_cuenta'];
           $this->SC_log_arr['fields']['numero_cuenta']['0'] =  $nmgp_dados_select['numero_cuenta'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['cupo_credito']['0'] =  $nmgp_dados_select['cupo_credito'];
           $this->SC_log_arr['fields']['termino_pago']['0'] =  $nmgp_dados_select['termino_pago'];
           $this->SC_log_arr['fields']['impuestos']['0'] =  $nmgp_dados_select['impuestos'];
           $this->SC_log_arr['fields']['dsctopie']['0'] =  $nmgp_dados_select['dsctopie'];
           $this->SC_log_arr['fields']['dsctopronto']['0'] =  $nmgp_dados_select['dsctopronto'];
           $this->SC_log_arr['fields']['regimen']['0'] =  $nmgp_dados_select['regimen'];
           $this->SC_log_arr['fields']['centrocostop']['0'] =  $nmgp_dados_select['centrocostop'];
           $this->SC_log_arr['fields']['tiempoentrega']['0'] =  $nmgp_dados_select['tiempoentrega'];
           $this->SC_log_arr['fields']['calificacion']['0'] =  $nmgp_dados_select['calificacion'];
           $this->SC_log_arr['fields']['otras']['0'] =  $nmgp_dados_select['otras'];
           $this->SC_log_arr['fields']['otr']['0'] =  $nmgp_dados_select['otr'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['codigoproveedor']['1'] =  $this->codigoproveedor;
       $this->SC_log_arr['fields']['tipoidentificacion']['1'] =  $this->tipoidentificacion;
       $this->SC_log_arr['fields']['identificacion']['1'] =  $this->identificacion;
       $this->SC_log_arr['fields']['digito_verifica']['1'] =  $this->digito_verifica;
       $this->SC_log_arr['fields']['primer_nombre']['1'] =  $this->primer_nombre;
       $this->SC_log_arr['fields']['segundo_nombre']['1'] =  $this->segundo_nombre;
       $this->SC_log_arr['fields']['primer_apellido']['1'] =  $this->primer_apellido;
       $this->SC_log_arr['fields']['segundo_apellido']['1'] =  $this->segundo_apellido;
       $this->SC_log_arr['fields']['razon_social']['1'] =  $this->razon_social;
       $this->SC_log_arr['fields']['nom_comercial']['1'] =  $this->nom_comercial;
       $this->SC_log_arr['fields']['direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['pais']['1'] =  $this->pais;
       $this->SC_log_arr['fields']['departamento']['1'] =  $this->departamento;
       $this->SC_log_arr['fields']['municipio']['1'] =  $this->municipio;
       $this->SC_log_arr['fields']['telefono_empresa']['1'] =  $this->telefono_empresa;
       $this->SC_log_arr['fields']['contacto']['1'] =  $this->contacto;
       $this->SC_log_arr['fields']['cargo_contacto']['1'] =  $this->cargo_contacto;
       $this->SC_log_arr['fields']['telefono_contacto']['1'] =  $this->telefono_contacto;
       $this->SC_log_arr['fields']['correo_contacto']['1'] =  $this->correo_contacto;
       $this->SC_log_arr['fields']['pagina_web']['1'] =  $this->pagina_web;
       $this->SC_log_arr['fields']['representante_legal']['1'] =  $this->representante_legal;
       $this->SC_log_arr['fields']['actividad_ciiu']['1'] =  $this->actividad_ciiu;
       $this->SC_log_arr['fields']['banco']['1'] =  $this->banco;
       $this->SC_log_arr['fields']['sucursal']['1'] =  $this->sucursal;
       $this->SC_log_arr['fields']['tipo_cuenta']['1'] =  $this->tipo_cuenta;
       $this->SC_log_arr['fields']['numero_cuenta']['1'] =  $this->numero_cuenta;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['cupo_credito']['1'] =  $this->cupo_credito;
       $this->SC_log_arr['fields']['termino_pago']['1'] =  $this->termino_pago;
       $this->SC_log_arr['fields']['impuestos']['1'] =  $this->impuestos;
       $this->SC_log_arr['fields']['dsctopie']['1'] =  $this->dsctopie;
       $this->SC_log_arr['fields']['dsctopronto']['1'] =  $this->dsctopronto;
       $this->SC_log_arr['fields']['regimen']['1'] =  $this->regimen;
       $this->SC_log_arr['fields']['centrocostop']['1'] =  $this->centrocostop;
       $this->SC_log_arr['fields']['tiempoentrega']['1'] =  $this->tiempoentrega;
       $this->SC_log_arr['fields']['calificacion']['1'] =  $this->calificacion;
       $this->SC_log_arr['fields']['otras']['1'] =  $this->otras;
       $this->SC_log_arr['fields']['otr']['1'] =  $this->otr;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['record_state'][$sc_seq_vert]['buttons']['update'];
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
function actividad_ciiu_onChange()
{
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'on';
     
$original_actividad_ciiu = $this->actividad_ciiu;
$original_descrip = $this->descrip;

 
      $nm_select = "select descripcion_ciiu from actividad_economica where idactividad=$this->actividad_ciiu "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->actividad_ciiu != "")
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


$this->descrip =$this->ds[0][0];

$modificado_actividad_ciiu = $this->actividad_ciiu;
$modificado_descrip = $this->descrip;
$this->nm_formatar_campos('actividad_ciiu', 'descrip');
if ($original_actividad_ciiu !== $modificado_actividad_ciiu || isset($this->nmgp_cmp_readonly['actividad_ciiu']) || (isset($bFlagRead_actividad_ciiu) && $bFlagRead_actividad_ciiu))
{
    $this->ajax_return_values_actividad_ciiu(true);
}
if ($original_descrip !== $modificado_descrip || isset($this->nmgp_cmp_readonly['descrip']) || (isset($bFlagRead_descrip) && $bFlagRead_descrip))
{
    $this->ajax_return_values_descrip(true);
}
proveedor_centrocosto_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off';
}
function tipoidentificacion_onChange()
{
$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'on';
     
$original_tipoidentificacion = $this->tipoidentificacion;

if($this->tipoidentificacion ==7)
	{
		$this->sc_ajax_javascript('nm_field_disabled', array("primer_nombre=disabled;segundo_nombre=disabled;primer_apellido=disabled;segundo_apellido=disabled", ""));
;
		
	}

else
	{
	$this->sc_ajax_javascript('nm_field_disabled', array("primer_nombre=;segundo_nombre=;primer_apellido=;segundo_apellido=", ""));
;
	}

$modificado_tipoidentificacion = $this->tipoidentificacion;
$this->nm_formatar_campos('tipoidentificacion');
if ($original_tipoidentificacion !== $modificado_tipoidentificacion || isset($this->nmgp_cmp_readonly['tipoidentificacion']) || (isset($bFlagRead_tipoidentificacion) && $bFlagRead_tipoidentificacion))
{
    $this->ajax_return_values_tipoidentificacion(true);
}
proveedor_centrocosto_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['proveedor_centrocosto_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              proveedor_centrocosto_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['retorno_edit'] . "';";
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
             $this->ajax_return_values_docu(true);
         }
     }
        include_once("proveedor_centrocosto_mob_form0.php");
        include_once("proveedor_centrocosto_mob_form1.php");
        include_once("proveedor_centrocosto_mob_form2.php");
        include_once("proveedor_centrocosto_mob_form3.php");
        include_once("proveedor_centrocosto_mob_form4.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'Pag2' => '1',
                        'Pag3' => '2',
                        'Pag4' => '3',
                        'Pag5' => '4',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                                3 => 'on',
                                4 => 'on',
                        ),
                        'Pag2' => array(
                                5 => 'on',
                                6 => 'on',
                                7 => 'on',
                        ),
                        'Pag3' => array(
                                8 => 'on',
                                9 => 'on',
                        ),
                        'Pag4' => array(
                                10 => 'on',
                        ),
                        'Pag5' => array(
                                11 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag1',
                        4 => 'Pag1',
                        5 => 'Pag2',
                        6 => 'Pag2',
                        7 => 'Pag2',
                        8 => 'Pag3',
                        9 => 'Pag3',
                        10 => 'Pag4',
                        11 => 'Pag5',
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['csrf_token'];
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

   function Form_lookup_estado()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Proveedor Activo?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipoidentificacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'][] = $rs->fields[0];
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
   function Form_lookup_pais()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name  FROM country  ORDER BY name";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'][] = $rs->fields[0];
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
   function Form_lookup_departamento()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array(); 
}
if ($this->pais != "")
{ 
   $this->nm_clear_val("pais");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento where idpais='$this->pais'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'][] = $rs->fields[0];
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
   function Form_lookup_municipio()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array(); 
}
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento='$this->departamento'  ORDER BY nombremunicipio";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'][] = $rs->fields[0];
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
   function Form_lookup_regimen()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'][] = $rs->fields[0];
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
   function Form_lookup_actividad_ciiu()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idactividad, codigo_ciiu FROM actividad_economica  ORDER BY codigo_ciiu";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'][] = $rs->fields[0];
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
   function Form_lookup_banco()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idbanco, nombre  FROM banco  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_banco'][] = $rs->fields[0];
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
   function Form_lookup_sucursal()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array(); 
}
if ($this->banco != "")
{ 
   $this->nm_clear_val("banco");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idsucursal, nombre  FROM sucursal_banco where id_banco='$this->banco'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_sucursal'][] = $rs->fields[0];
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
   function Form_lookup_tipo_cuenta()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "AHORROS?#?1?#?N?@?";
       $nmgp_def_dados .= "CORRIENTE?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_impuestos()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO APLICA RET. FUENTE?#?1?#??@?";
       $nmgp_def_dados .= "RET. ICA?#?2?#??@?";
       $nmgp_def_dados .= "RET. IVA?#?3?#??@?";
       $nmgp_def_dados .= "RET.CREE?#?4?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              proveedor_centrocosto_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "idproveedores", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "codigoproveedor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_tipoidentificacion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipoidentificacion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "identificacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "digito_verifica", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "primer_nombre", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "segundo_nombre", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "primer_apellido", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "segundo_apellido", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "razon_social", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "nom_comercial", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "direccion", $arg_search, $data_search);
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
          $data_lookup = $this->SC_lookup_municipio($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "municipio", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "telefono_empresa", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cargo_contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "telefono_contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "correo_contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "pagina_web", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "representante_legal", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_actividad_ciiu($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "actividad_ciiu", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_banco($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "banco", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_sucursal($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "sucursal", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_tipo_cuenta($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipo_cuenta", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "numero_cuenta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_estado($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "estado", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cupo_credito", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "termino_pago", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_impuestos($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "impuestos", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dsctopie", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dsctopronto", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter_form'] . " and (centrocostop=" . $_SESSION['usr_empresa'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where centrocostop=" . $_SESSION['usr_empresa'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_proveedor_centrocosto_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['total'] = $qt_geral_reg_proveedor_centrocosto_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          proveedor_centrocosto_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          proveedor_centrocosto_mob_pack_ajax_response();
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
      $nm_numeric[] = "idproveedores";$nm_numeric[] = "tipoidentificacion";$nm_numeric[] = "pais";$nm_numeric[] = "departamento";$nm_numeric[] = "municipio";$nm_numeric[] = "telefono_empresa";$nm_numeric[] = "telefono_contacto";$nm_numeric[] = "actividad_ciiu";$nm_numeric[] = "banco";$nm_numeric[] = "sucursal";$nm_numeric[] = "tipo_cuenta";$nm_numeric[] = "estado";$nm_numeric[] = "cupo_credito";$nm_numeric[] = "termino_pago";$nm_numeric[] = "dsctopie";$nm_numeric[] = "dsctopronto";$nm_numeric[] = "regimen";$nm_numeric[] = "centrocostop";$nm_numeric[] = "tiempoentrega";$nm_numeric[] = "calificacion";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['decimal_db'] == ".")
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
   function SC_lookup_tipoidentificacion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, idtipo_identifica FROM tipo_identifica WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_departamento($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_municipio($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_actividad_ciiu($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT codigo_ciiu, idactividad FROM actividad_economica WHERE (codigo_ciiu LIKE '%$campo%')" ; 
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
   function SC_lookup_banco($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, idbanco FROM banco WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_sucursal($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_tipo_cuenta($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "AHORROS";
       $data_look['2'] = "CORRIENTE";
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
   function SC_lookup_estado($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Proveedor Activo";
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
   function SC_lookup_impuestos($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "NO APLICA RET. FUENTE";
       $data_look['2'] = "RET. ICA";
       $data_look['3'] = "RET. IVA";
       $data_look['4'] = "RET.CREE";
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
       $nmgp_saida_form = "proveedor_centrocosto_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "proveedor_centrocosto_mob_fim.php";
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
       proveedor_centrocosto_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['masterValue']);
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

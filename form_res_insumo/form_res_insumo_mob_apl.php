<?php
//
class form_res_insumo_mob_apl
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
   var $idarticulo;
   var $referencia_anter;
   var $codigo_bar;
   var $kit_inventario;
   var $kit_inventario_1;
   var $estado;
   var $estado_1;
   var $grupo;
   var $grupo_1;
   var $subgrupo;
   var $subgrupo_1;
   var $nombre;
   var $nomautoman;
   var $unidad;
   var $unidad_1;
   var $marca;
   var $marca_1;
   var $modelo;
   var $modelo_1;
   var $garantia;
   var $peso;
   var $cantidad;
   var $cacteristicas;
   var $centrocost;
   var $ultimo_costo;
   var $pagina;
   var $parte_numero;
   var $mejorprecio;
   var $prov_mejor;
   var $fecha;
   var $prioritario;
   var $prioritario_1;
   var $video;
   var $video_1;
   var $catalogo;
   var $tipo_articulo;
   var $tipo_articulo_1;
   var $tipo_art_restaurante;
   var $tipo_art_restaurante_1;
   var $tipo_grup;
   var $tipo_grup_1;
   var $es_equivalente;
   var $impuesto_consumo;
   var $talla;
   var $color;
   var $aplica_conv;
   var $conversion_id;
   var $ano_modelo;
   var $tipo_atributo;
   var $diametro_interno;
   var $diametro_externo;
   var $espesor;
   var $largo;
   var $opc_res;
   var $opc_res_1;
   var $menu_res;
   var $menu_res_1;
   var $fecha_compra;
   var $art_module;
   var $art_descontinuado;
   var $categoria;
   var $categoria_1;
   var $inc_valor;
   var $inc_porcentaje;
   var $sobretasa;
   var $color_aux;
   var $caracteristica_cotizacion;
   var $comsumible;
   var $detalles;
   var $detalles_comboo;
   var $ficha;
   var $foto1;
   var $list;
   var $lista_venta;
   var $lista_venta_2;
   var $lista_venta_3;
   var $lista_venta_4;
   var $lista_venta_5;
   var $provee;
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
   var $NM_case_insensitive;
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['ano_modelo']))
          {
              $this->ano_modelo = $this->NM_ajax_info['param']['ano_modelo'];
          }
          if (isset($this->NM_ajax_info['param']['cacteristicas']))
          {
              $this->cacteristicas = $this->NM_ajax_info['param']['cacteristicas'];
          }
          if (isset($this->NM_ajax_info['param']['cantidad']))
          {
              $this->cantidad = $this->NM_ajax_info['param']['cantidad'];
          }
          if (isset($this->NM_ajax_info['param']['caracteristica_cotizacion']))
          {
              $this->caracteristica_cotizacion = $this->NM_ajax_info['param']['caracteristica_cotizacion'];
          }
          if (isset($this->NM_ajax_info['param']['categoria']))
          {
              $this->categoria = $this->NM_ajax_info['param']['categoria'];
          }
          if (isset($this->NM_ajax_info['param']['centrocost']))
          {
              $this->centrocost = $this->NM_ajax_info['param']['centrocost'];
          }
          if (isset($this->NM_ajax_info['param']['color_aux']))
          {
              $this->color_aux = $this->NM_ajax_info['param']['color_aux'];
          }
          if (isset($this->NM_ajax_info['param']['comsumible']))
          {
              $this->comsumible = $this->NM_ajax_info['param']['comsumible'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['detalles']))
          {
              $this->detalles = $this->NM_ajax_info['param']['detalles'];
          }
          if (isset($this->NM_ajax_info['param']['detalles_comboo']))
          {
              $this->detalles_comboo = $this->NM_ajax_info['param']['detalles_comboo'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['fecha']))
          {
              $this->fecha = $this->NM_ajax_info['param']['fecha'];
          }
          if (isset($this->NM_ajax_info['param']['foto1']))
          {
              $this->foto1 = $this->NM_ajax_info['param']['foto1'];
          }
          if (isset($this->NM_ajax_info['param']['grupo']))
          {
              $this->grupo = $this->NM_ajax_info['param']['grupo'];
          }
          if (isset($this->NM_ajax_info['param']['idarticulo']))
          {
              $this->idarticulo = $this->NM_ajax_info['param']['idarticulo'];
          }
          if (isset($this->NM_ajax_info['param']['inc_porcentaje']))
          {
              $this->inc_porcentaje = $this->NM_ajax_info['param']['inc_porcentaje'];
          }
          if (isset($this->NM_ajax_info['param']['inc_valor']))
          {
              $this->inc_valor = $this->NM_ajax_info['param']['inc_valor'];
          }
          if (isset($this->NM_ajax_info['param']['list']))
          {
              $this->list = $this->NM_ajax_info['param']['list'];
          }
          if (isset($this->NM_ajax_info['param']['lista_venta']))
          {
              $this->lista_venta = $this->NM_ajax_info['param']['lista_venta'];
          }
          if (isset($this->NM_ajax_info['param']['lista_venta_2']))
          {
              $this->lista_venta_2 = $this->NM_ajax_info['param']['lista_venta_2'];
          }
          if (isset($this->NM_ajax_info['param']['lista_venta_3']))
          {
              $this->lista_venta_3 = $this->NM_ajax_info['param']['lista_venta_3'];
          }
          if (isset($this->NM_ajax_info['param']['lista_venta_4']))
          {
              $this->lista_venta_4 = $this->NM_ajax_info['param']['lista_venta_4'];
          }
          if (isset($this->NM_ajax_info['param']['lista_venta_5']))
          {
              $this->lista_venta_5 = $this->NM_ajax_info['param']['lista_venta_5'];
          }
          if (isset($this->NM_ajax_info['param']['marca']))
          {
              $this->marca = $this->NM_ajax_info['param']['marca'];
          }
          if (isset($this->NM_ajax_info['param']['menu_res']))
          {
              $this->menu_res = $this->NM_ajax_info['param']['menu_res'];
          }
          if (isset($this->NM_ajax_info['param']['modelo']))
          {
              $this->modelo = $this->NM_ajax_info['param']['modelo'];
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
          if (isset($this->NM_ajax_info['param']['nombre']))
          {
              $this->nombre = $this->NM_ajax_info['param']['nombre'];
          }
          if (isset($this->NM_ajax_info['param']['opc_res']))
          {
              $this->opc_res = $this->NM_ajax_info['param']['opc_res'];
          }
          if (isset($this->NM_ajax_info['param']['peso']))
          {
              $this->peso = $this->NM_ajax_info['param']['peso'];
          }
          if (isset($this->NM_ajax_info['param']['prioritario']))
          {
              $this->prioritario = $this->NM_ajax_info['param']['prioritario'];
          }
          if (isset($this->NM_ajax_info['param']['provee']))
          {
              $this->provee = $this->NM_ajax_info['param']['provee'];
          }
          if (isset($this->NM_ajax_info['param']['referencia_anter']))
          {
              $this->referencia_anter = $this->NM_ajax_info['param']['referencia_anter'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sobretasa']))
          {
              $this->sobretasa = $this->NM_ajax_info['param']['sobretasa'];
          }
          if (isset($this->NM_ajax_info['param']['subgrupo']))
          {
              $this->subgrupo = $this->NM_ajax_info['param']['subgrupo'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_art_restaurante']))
          {
              $this->tipo_art_restaurante = $this->NM_ajax_info['param']['tipo_art_restaurante'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_articulo']))
          {
              $this->tipo_articulo = $this->NM_ajax_info['param']['tipo_articulo'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_atributo']))
          {
              $this->tipo_atributo = $this->NM_ajax_info['param']['tipo_atributo'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_grup']))
          {
              $this->tipo_grup = $this->NM_ajax_info['param']['tipo_grup'];
          }
          if (isset($this->NM_ajax_info['param']['ul_info_foto1']))
          {
              $this->ul_info_foto1 = $this->NM_ajax_info['param']['ul_info_foto1'];
          }
          if (isset($this->NM_ajax_info['param']['ultimo_costo']))
          {
              $this->ultimo_costo = $this->NM_ajax_info['param']['ultimo_costo'];
          }
          if (isset($this->NM_ajax_info['param']['unidad']))
          {
              $this->unidad = $this->NM_ajax_info['param']['unidad'];
          }
          if (isset($this->NM_ajax_info['param']['video']))
          {
              $this->video = $this->NM_ajax_info['param']['video'];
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
      if (isset($this->encabezadoart) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['encabezadoart'] = $this->encabezadoart;
      }
      if (isset($this->consulgr) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['consulgr'] = $this->consulgr;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["encabezadoart"]) && isset($this->encabezadoart)) 
      {
          $_SESSION['encabezadoart'] = $this->encabezadoart;
      }
      if (isset($_POST["consulgr"]) && isset($this->consulgr)) 
      {
          $_SESSION['consulgr'] = $this->consulgr;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["encabezadoart"]) && isset($this->encabezadoart)) 
      {
          $_SESSION['encabezadoart'] = $this->encabezadoart;
      }
      if (isset($_GET["consulgr"]) && isset($this->consulgr)) 
      {
          $_SESSION['consulgr'] = $this->consulgr;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['embutida_parms']);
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
                 nm_limpa_str_form_res_insumo_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->encabezadoart)) 
          {
              $_SESSION['encabezadoart'] = $this->encabezadoart;
          }
          if (isset($this->consulgr)) 
          {
              $_SESSION['consulgr'] = $this->consulgr;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->encabezadoart)) 
          {
              $_SESSION['encabezadoart'] = $this->encabezadoart;
          }
          if (isset($this->consulgr)) 
          {
              $_SESSION['consulgr'] = $this->consulgr;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_res_insumo_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['upload_field_info']['foto1'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_res_insumo_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'multi',
          'upload_allowed_type'  => '/\.(jpg|png|jpeg)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N1',
      );

      $_SESSION['sc_session'][$script_case_init]['form_res_insumo_mob']['upload_field_info']['ficha'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_res_insumo_mob',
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

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_res_insumo_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_res_insumo_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_res_insumo_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_res_insumo_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_res_insumo_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_res_insumo_mob']['label'] = "PRODUCTO";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_res_insumo_mob")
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
      $this->Ini->Img_mupload_pending  = "" == trim($str_img_mupload_pending)  ? "" : $str_img_mupload_pending;
      $this->Ini->Img_mupload_finished = "" == trim($str_img_mupload_finished) ? "" : $str_img_mupload_finished;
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


      $this->arr_buttons['enviar_a_ecommerce']['hint']             = "";
      $this->arr_buttons['enviar_a_ecommerce']['type']             = "button";
      $this->arr_buttons['enviar_a_ecommerce']['value']            = "Enviar a E-commerce";
      $this->arr_buttons['enviar_a_ecommerce']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['enviar_a_ecommerce']['display_position'] = "text_right";
      $this->arr_buttons['enviar_a_ecommerce']['style']            = "facebook";
      $this->arr_buttons['enviar_a_ecommerce']['image']            = "";
      $this->arr_buttons['enviar_a_ecommerce']['has_fa']            = "true";
      $this->arr_buttons['enviar_a_ecommerce']['fontawesomeicon']            = "fas fa-cloud-upload-alt";


      $_SESSION['scriptcase']['error_icon']['form_res_insumo_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_res_insumo_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['enviar_a_ecommerce'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_res_insumo_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_res_insumo_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_res_insumo_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form'];
          if (!isset($this->idarticulo)){$this->idarticulo = $this->nmgp_dados_form['idarticulo'];} 
          if (!isset($this->codigo_bar)){$this->codigo_bar = $this->nmgp_dados_form['codigo_bar'];} 
          if (!isset($this->kit_inventario)){$this->kit_inventario = $this->nmgp_dados_form['kit_inventario'];} 
          if (!isset($this->nomautoman)){$this->nomautoman = $this->nmgp_dados_form['nomautoman'];} 
          if (!isset($this->marca)){$this->marca = $this->nmgp_dados_form['marca'];} 
          if (!isset($this->modelo)){$this->modelo = $this->nmgp_dados_form['modelo'];} 
          if (!isset($this->garantia)){$this->garantia = $this->nmgp_dados_form['garantia'];} 
          if (!isset($this->pagina)){$this->pagina = $this->nmgp_dados_form['pagina'];} 
          if (!isset($this->parte_numero)){$this->parte_numero = $this->nmgp_dados_form['parte_numero'];} 
          if (!isset($this->mejorprecio)){$this->mejorprecio = $this->nmgp_dados_form['mejorprecio'];} 
          if (!isset($this->prov_mejor)){$this->prov_mejor = $this->nmgp_dados_form['prov_mejor'];} 
          if (!isset($this->catalogo)){$this->catalogo = $this->nmgp_dados_form['catalogo'];} 
          if (!isset($this->es_equivalente)){$this->es_equivalente = $this->nmgp_dados_form['es_equivalente'];} 
          if (!isset($this->impuesto_consumo)){$this->impuesto_consumo = $this->nmgp_dados_form['impuesto_consumo'];} 
          if (!isset($this->talla)){$this->talla = $this->nmgp_dados_form['talla'];} 
          if (!isset($this->color)){$this->color = $this->nmgp_dados_form['color'];} 
          if (!isset($this->aplica_conv)){$this->aplica_conv = $this->nmgp_dados_form['aplica_conv'];} 
          if (!isset($this->conversion_id)){$this->conversion_id = $this->nmgp_dados_form['conversion_id'];} 
          if (!isset($this->diametro_interno)){$this->diametro_interno = $this->nmgp_dados_form['diametro_interno'];} 
          if (!isset($this->diametro_externo)){$this->diametro_externo = $this->nmgp_dados_form['diametro_externo'];} 
          if (!isset($this->espesor)){$this->espesor = $this->nmgp_dados_form['espesor'];} 
          if (!isset($this->largo)){$this->largo = $this->nmgp_dados_form['largo'];} 
          if (!isset($this->fecha_compra)){$this->fecha_compra = $this->nmgp_dados_form['fecha_compra'];} 
          if (!isset($this->art_module)){$this->art_module = $this->nmgp_dados_form['art_module'];} 
          if (!isset($this->art_descontinuado)){$this->art_descontinuado = $this->nmgp_dados_form['art_descontinuado'];} 
          if (!isset($this->ficha)){$this->ficha = $this->nmgp_dados_form['ficha'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_res_insumo_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_res_insumo_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_res_insumo_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_res_insumo/form_res_insumo_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_res_insumo_mob_erro.class.php"); 
      }
      $this->Erro      = new form_res_insumo_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao']))
         { 
             if ($this->idarticulo != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_res_insumo_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['enviar_a_ecommerce'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['enviar_a_ecommerce'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['botoes']['enviar_a_ecommerce'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_consumible_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_consumible_mob') . "/form_res_detalle_consumible_mob_apl.php");
          $this->form_res_detalle_consumible_mob = new form_res_detalle_consumible_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_combo_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_combo_mob') . "/form_res_detalle_combo_mob_apl.php");
          $this->form_res_detalle_combo_mob = new form_res_detalle_combo_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_comerciales_1_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_res_detalle_comerciales_1_mob') . "/form_res_detalle_comerciales_1_mob_apl.php");
          $this->form_res_detalle_comerciales_1_mob = new form_res_detalle_comerciales_1_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_mob') . "/form_lista_precios_venta_mob_apl.php");
          $this->form_lista_precios_venta_mob = new form_lista_precios_venta_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_2_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_2_mob') . "/form_lista_precios_venta_2_mob_apl.php");
          $this->form_lista_precios_venta_2_mob = new form_lista_precios_venta_2_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_3_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_3_mob') . "/form_lista_precios_venta_3_mob_apl.php");
          $this->form_lista_precios_venta_3_mob = new form_lista_precios_venta_3_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_4_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_4_mob') . "/form_lista_precios_venta_4_mob_apl.php");
          $this->form_lista_precios_venta_4_mob = new form_lista_precios_venta_4_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_5_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_venta_5_mob') . "/form_lista_precios_venta_5_mob_apl.php");
          $this->form_lista_precios_venta_5_mob = new form_lista_precios_venta_5_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_x_art_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_lista_precios_x_art_mob') . "/form_lista_precios_x_art_mob_apl.php");
          $this->form_lista_precios_x_art_mob = new form_lista_precios_x_art_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_articuloprov_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_articuloprov_mob') . "/form_articuloprov_mob_apl.php");
          $this->form_articuloprov_mob = new form_articuloprov_mob_apl;
      }
      $this->NM_case_insensitive = true;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($this->sc_temp_consulgr)) {$this->sc_temp_consulgr = (isset($_SESSION['consulgr'])) ? $_SESSION['consulgr'] : "";}
if (!isset($this->sc_temp_encabezadoart)) {$this->sc_temp_encabezadoart = (isset($_SESSION['encabezadoart'])) ? $_SESSION['encabezadoart'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  $this->sc_temp_encabezadoart="";

 
      $nm_select = "select group_id from sec_users_groups where login='$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsu = array();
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
                      $this->dsu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsu = false;
          $this->dsu_erro = $this->Db->ErrorMsg();
      } 
;

$this->sc_temp_consulgr = " and linea_negocio='$this->sc_temp_usr_empresa'";

if(!empty($this->dsu ) && $this->dsu[0][0] == 1) {
	$this->sc_temp_consulgr = '';
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_encabezadoart)) { $_SESSION['encabezadoart'] = $this->sc_temp_encabezadoart;}
if (isset($this->sc_temp_consulgr)) { $_SESSION['consulgr'] = $this->sc_temp_consulgr;}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->referencia_anter)) { $this->nm_limpa_alfa($this->referencia_anter); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->grupo)) { $this->nm_limpa_alfa($this->grupo); }
      if (isset($this->subgrupo)) { $this->nm_limpa_alfa($this->subgrupo); }
      if (isset($this->nombre)) { $this->nm_limpa_alfa($this->nombre); }
      if (isset($this->unidad)) { $this->nm_limpa_alfa($this->unidad); }
      if (isset($this->peso)) { $this->nm_limpa_alfa($this->peso); }
      if (isset($this->cantidad)) { $this->nm_limpa_alfa($this->cantidad); }
      if (isset($this->cacteristicas)) { $this->nm_limpa_alfa($this->cacteristicas); }
      if (isset($this->centrocost)) { $this->nm_limpa_alfa($this->centrocost); }
      if (isset($this->ultimo_costo)) { $this->nm_limpa_alfa($this->ultimo_costo); }
      if (isset($this->prioritario)) { $this->nm_limpa_alfa($this->prioritario); }
      if (isset($this->video)) { $this->nm_limpa_alfa($this->video); }
      if (isset($this->tipo_articulo)) { $this->nm_limpa_alfa($this->tipo_articulo); }
      if (isset($this->tipo_art_restaurante)) { $this->nm_limpa_alfa($this->tipo_art_restaurante); }
      if (isset($this->tipo_grup)) { $this->nm_limpa_alfa($this->tipo_grup); }
      if (isset($this->ano_modelo)) { $this->nm_limpa_alfa($this->ano_modelo); }
      if (isset($this->tipo_atributo)) { $this->nm_limpa_alfa($this->tipo_atributo); }
      if (isset($this->opc_res)) { $this->nm_limpa_alfa($this->opc_res); }
      if (isset($this->menu_res)) { $this->nm_limpa_alfa($this->menu_res); }
      if (isset($this->categoria)) { $this->nm_limpa_alfa($this->categoria); }
      if (isset($this->inc_valor)) { $this->nm_limpa_alfa($this->inc_valor); }
      if (isset($this->inc_porcentaje)) { $this->nm_limpa_alfa($this->inc_porcentaje); }
      if (isset($this->sobretasa)) { $this->nm_limpa_alfa($this->sobretasa); }
      if (isset($this->color_aux)) { $this->nm_limpa_alfa($this->color_aux); }
      if (isset($this->caracteristica_cotizacion)) { $this->nm_limpa_alfa($this->caracteristica_cotizacion); }
      if (isset($this->comsumible)) { $this->nm_limpa_alfa($this->comsumible); }
      if (isset($this->detalles)) { $this->nm_limpa_alfa($this->detalles); }
      if (isset($this->detalles_comboo)) { $this->nm_limpa_alfa($this->detalles_comboo); }
      if (isset($this->list)) { $this->nm_limpa_alfa($this->list); }
      if (isset($this->lista_venta)) { $this->nm_limpa_alfa($this->lista_venta); }
      if (isset($this->lista_venta_2)) { $this->nm_limpa_alfa($this->lista_venta_2); }
      if (isset($this->lista_venta_3)) { $this->nm_limpa_alfa($this->lista_venta_3); }
      if (isset($this->lista_venta_4)) { $this->nm_limpa_alfa($this->lista_venta_4); }
      if (isset($this->lista_venta_5)) { $this->nm_limpa_alfa($this->lista_venta_5); }
      if (isset($this->provee)) { $this->nm_limpa_alfa($this->provee); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "enviar_a_ecommerce")
          { 
              $this->sc_btn_enviar_a_ecommerce();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select'];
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
      //-- peso
      $this->field_config['peso']               = array();
      $this->field_config['peso']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['peso']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['peso']['symbol_dec'] = '';
      $this->field_config['peso']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['peso']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ultimo_costo
      $this->field_config['ultimo_costo']               = array();
      $this->field_config['ultimo_costo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['ultimo_costo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['ultimo_costo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['ultimo_costo']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['ultimo_costo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['ultimo_costo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- cantidad
      $this->field_config['cantidad']               = array();
      $this->field_config['cantidad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cantidad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cantidad']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cantidad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cantidad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- centrocost
      $this->field_config['centrocost']               = array();
      $this->field_config['centrocost']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['centrocost']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['centrocost']['symbol_dec'] = '';
      $this->field_config['centrocost']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['centrocost']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- inc_valor
      $this->field_config['inc_valor']               = array();
      $this->field_config['inc_valor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['inc_valor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['inc_valor']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['inc_valor']['symbol_mon'] = '';
      $this->field_config['inc_valor']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['inc_valor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- inc_porcentaje
      $this->field_config['inc_porcentaje']               = array();
      $this->field_config['inc_porcentaje']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['inc_porcentaje']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['inc_porcentaje']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['inc_porcentaje']['symbol_mon'] = '';
      $this->field_config['inc_porcentaje']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['inc_porcentaje']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- sobretasa
      $this->field_config['sobretasa']               = array();
      $this->field_config['sobretasa']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['sobretasa']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['sobretasa']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['sobretasa']['symbol_mon'] = '';
      $this->field_config['sobretasa']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['sobretasa']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipo_atributo
      $this->field_config['tipo_atributo']               = array();
      $this->field_config['tipo_atributo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_atributo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_atributo']['symbol_dec'] = '';
      $this->field_config['tipo_atributo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_atributo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- color_aux
      $this->field_config['color_aux']               = array();
      $this->field_config['color_aux']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['color_aux']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['color_aux']['symbol_dec'] = '';
      $this->field_config['color_aux']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['color_aux']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- caracteristica_cotizacion
      $this->field_config['caracteristica_cotizacion']               = array();
      $this->field_config['caracteristica_cotizacion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['caracteristica_cotizacion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['caracteristica_cotizacion']['symbol_dec'] = '';
      $this->field_config['caracteristica_cotizacion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['caracteristica_cotizacion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idarticulo
      $this->field_config['idarticulo']               = array();
      $this->field_config['idarticulo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idarticulo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idarticulo']['symbol_dec'] = '';
      $this->field_config['idarticulo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idarticulo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- garantia
      $this->field_config['garantia']               = array();
      $this->field_config['garantia']['symbol_grp'] = '';
      $this->field_config['garantia']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['garantia']['symbol_dec'] = '';
      $this->field_config['garantia']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['garantia']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- mejorprecio
      $this->field_config['mejorprecio']               = array();
      $this->field_config['mejorprecio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['mejorprecio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['mejorprecio']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['mejorprecio']['symbol_mon'] = '';
      $this->field_config['mejorprecio']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['mejorprecio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- prov_mejor
      $this->field_config['prov_mejor']               = array();
      $this->field_config['prov_mejor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['prov_mejor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['prov_mejor']['symbol_dec'] = '';
      $this->field_config['prov_mejor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['prov_mejor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- es_equivalente
      $this->field_config['es_equivalente']               = array();
      $this->field_config['es_equivalente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['es_equivalente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['es_equivalente']['symbol_dec'] = '';
      $this->field_config['es_equivalente']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['es_equivalente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- impuesto_consumo
      $this->field_config['impuesto_consumo']               = array();
      $this->field_config['impuesto_consumo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['impuesto_consumo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['impuesto_consumo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['impuesto_consumo']['symbol_mon'] = '';
      $this->field_config['impuesto_consumo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['impuesto_consumo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- color
      $this->field_config['color']               = array();
      $this->field_config['color']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['color']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['color']['symbol_dec'] = '';
      $this->field_config['color']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['color']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- aplica_conv
      $this->field_config['aplica_conv']               = array();
      $this->field_config['aplica_conv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['aplica_conv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['aplica_conv']['symbol_dec'] = '';
      $this->field_config['aplica_conv']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['aplica_conv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- conversion_id
      $this->field_config['conversion_id']               = array();
      $this->field_config['conversion_id']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['conversion_id']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['conversion_id']['symbol_dec'] = '';
      $this->field_config['conversion_id']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['conversion_id']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- diametro_interno
      $this->field_config['diametro_interno']               = array();
      $this->field_config['diametro_interno']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['diametro_interno']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['diametro_interno']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['diametro_interno']['symbol_mon'] = '';
      $this->field_config['diametro_interno']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['diametro_interno']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- diametro_externo
      $this->field_config['diametro_externo']               = array();
      $this->field_config['diametro_externo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['diametro_externo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['diametro_externo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['diametro_externo']['symbol_mon'] = '';
      $this->field_config['diametro_externo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['diametro_externo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- espesor
      $this->field_config['espesor']               = array();
      $this->field_config['espesor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['espesor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['espesor']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['espesor']['symbol_mon'] = '';
      $this->field_config['espesor']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['espesor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- largo
      $this->field_config['largo']               = array();
      $this->field_config['largo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['largo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['largo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['largo']['symbol_mon'] = '';
      $this->field_config['largo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['largo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- fecha_compra
      $this->field_config['fecha_compra']                 = array();
      $this->field_config['fecha_compra']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_compra']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_compra']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_compra');
      //-- art_module
      $this->field_config['art_module']               = array();
      $this->field_config['art_module']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['art_module']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['art_module']['symbol_dec'] = '';
      $this->field_config['art_module']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['art_module']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- art_descontinuado
      $this->field_config['art_descontinuado']               = array();
      $this->field_config['art_descontinuado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['art_descontinuado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['art_descontinuado']['symbol_dec'] = '';
      $this->field_config['art_descontinuado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['art_descontinuado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Gera_log_access'] = false;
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
          if ('validate_tipo_articulo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_articulo');
          }
          if ('validate_tipo_art_restaurante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_art_restaurante');
          }
          if ('validate_tipo_grup' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_grup');
          }
          if ('validate_menu_res' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'menu_res');
          }
          if ('validate_opc_res' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'opc_res');
          }
          if ('validate_prioritario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prioritario');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          if ('validate_referencia_anter' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'referencia_anter');
          }
          if ('validate_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre');
          }
          if ('validate_unidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'unidad');
          }
          if ('validate_categoria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'categoria');
          }
          if ('validate_subgrupo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subgrupo');
          }
          if ('validate_peso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'peso');
          }
          if ('validate_ultimo_costo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ultimo_costo');
          }
          if ('validate_cantidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cantidad');
          }
          if ('validate_video' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'video');
          }
          if ('validate_centrocost' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centrocost');
          }
          if ('validate_grupo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'grupo');
          }
          if ('validate_inc_valor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'inc_valor');
          }
          if ('validate_inc_porcentaje' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'inc_porcentaje');
          }
          if ('validate_sobretasa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sobretasa');
          }
          if ('validate_ano_modelo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ano_modelo');
          }
          if ('validate_tipo_atributo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_atributo');
          }
          if ('validate_color_aux' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'color_aux');
          }
          if ('validate_caracteristica_cotizacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'caracteristica_cotizacion');
          }
          if ('validate_cacteristicas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cacteristicas');
          }
          if ('validate_comsumible' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comsumible');
          }
          if ('validate_detalles_comboo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalles_comboo');
          }
          if ('validate_detalles' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalles');
          }
          if ('validate_lista_venta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_venta');
          }
          if ('validate_lista_venta_2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_venta_2');
          }
          if ('validate_lista_venta_3' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_venta_3');
          }
          if ('validate_lista_venta_4' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_venta_4');
          }
          if ('validate_lista_venta_5' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_venta_5');
          }
          if ('validate_list' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'list');
          }
          if ('validate_foto1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'foto1');
          }
          if ('validate_provee' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'provee');
          }
          form_res_insumo_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_nomautoman_onclick' == $this->NM_ajax_opcao)
          {
              $this->nomautoman_onClick();
          }
          if ('event_tipo_art_restaurante_onclick' == $this->NM_ajax_opcao)
          {
              $this->tipo_art_restaurante_onClick();
          }
          if ('event_scajaxbutton_enviar_a_ecommerce_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_enviar_a_ecommerce_onClick();
          }
          form_res_insumo_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->kit_inventario))
          {
              $x = 0; 
              $this->kit_inventario_1 = $this->kit_inventario;
              $this->kit_inventario = ""; 
              if ($this->kit_inventario_1 != "") 
              { 
                  foreach ($this->kit_inventario_1 as $dados_kit_inventario_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->kit_inventario .= ";";
                      } 
                      $this->kit_inventario .= $dados_kit_inventario_1;
                      $x++ ; 
                  } 
              } 
          } 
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
          if (is_array($this->prioritario))
          {
              $x = 0; 
              $this->prioritario_1 = $this->prioritario;
              $this->prioritario = ""; 
              if ($this->prioritario_1 != "") 
              { 
                  foreach ($this->prioritario_1 as $dados_prioritario_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->prioritario .= ";";
                      } 
                      $this->prioritario .= $dados_prioritario_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->video))
          {
              $x = 0; 
              $this->video_1 = $this->video;
              $this->video = ""; 
              if ($this->video_1 != "") 
              { 
                  foreach ($this->video_1 as $dados_video_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->video .= ";";
                      } 
                      $this->video .= $dados_video_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->opc_res))
          {
              $x = 0; 
              $this->opc_res_1 = $this->opc_res;
              $this->opc_res = ""; 
              if ($this->opc_res_1 != "") 
              { 
                  foreach ($this->opc_res_1 as $dados_opc_res_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->opc_res .= ";";
                      } 
                      $this->opc_res .= $dados_opc_res_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['nombre']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->nombre = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['nombre'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['fecha']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->fecha = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['fecha'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['referencia_anter']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->referencia_anter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']['referencia_anter'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_res_insumo_mob_pack_ajax_response();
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
          $this->cacteristicas = sc_strip_script($this->cacteristicas, $_SESSION['scriptcase']['charset']);
          $this->cacteristicas = sc_strip_tags($this->cacteristicas, $_SESSION['scriptcase']['charset']);
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_res_insumo_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_res_insumo_mob_pack_ajax_response();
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
          form_res_insumo_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_res_insumo_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("PRODUCTO") ?></TITLE>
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
<form name="Fdown" method="get" action="form_res_insumo_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_res_insumo_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_res_insumo_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_res_insumo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_res_insumo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_res_insumo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_res_insumo_mob_pack_ajax_response();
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
           case 'fecha':
               return "Fecha Ingreso";
               break;
           case 'tipo_articulo':
               return "Tipo Producto";
               break;
           case 'tipo_art_restaurante':
               return "Tipo Restaurante";
               break;
           case 'tipo_grup':
               return "Tipo Grupo";
               break;
           case 'menu_res':
               return "Categoria Menu";
               break;
           case 'opc_res':
               return "Producto Especial";
               break;
           case 'prioritario':
               return "Clasificacion";
               break;
           case 'estado':
               return "";
               break;
           case 'referencia_anter':
               return "Referencia";
               break;
           case 'nombre':
               return "Nombre";
               break;
           case 'unidad':
               return "Unidad";
               break;
           case 'categoria':
               return "Categoría";
               break;
           case 'subgrupo':
               return "Subcategoría";
               break;
           case 'peso':
               return "Peso (Gramos)";
               break;
           case 'ultimo_costo':
               return "Ultimo Costo";
               break;
           case 'cantidad':
               return "Cantidad Existente";
               break;
           case 'video':
               return "¿Producto en E-Commerce?";
               break;
           case 'centrocost':
               return "Centrocost";
               break;
           case 'grupo':
               return "Grupo Contable";
               break;
           case 'inc_valor':
               return "Valor INC ( $ )";
               break;
           case 'inc_porcentaje':
               return "INC (%)";
               break;
           case 'sobretasa':
               return "Vr. Otros imp.";
               break;
           case 'ano_modelo':
               return "Ano Modelo";
               break;
           case 'tipo_atributo':
               return "Tipo Atributo";
               break;
           case 'color_aux':
               return "Color Aux";
               break;
           case 'caracteristica_cotizacion':
               return "Caracteristica Cotizacion";
               break;
           case 'cacteristicas':
               return "";
               break;
           case 'comsumible':
               return "";
               break;
           case 'detalles_comboo':
               return "";
               break;
           case 'detalles':
               return "";
               break;
           case 'lista_venta':
               return "";
               break;
           case 'lista_venta_2':
               return "";
               break;
           case 'lista_venta_3':
               return "";
               break;
           case 'lista_venta_4':
               return "";
               break;
           case 'lista_venta_5':
               return "";
               break;
           case 'list':
               return "";
               break;
           case 'foto1':
               return "";
               break;
           case 'provee':
               return "";
               break;
           case 'idarticulo':
               return "Idarticulo";
               break;
           case 'codigo_bar':
               return "Codigo Barra";
               break;
           case 'kit_inventario':
               return "Kit Inventario";
               break;
           case 'nomautoman':
               return "Creacion del nombre";
               break;
           case 'marca':
               return "Marca";
               break;
           case 'modelo':
               return "Modelo";
               break;
           case 'garantia':
               return "Garantía (Meses)";
               break;
           case 'pagina':
               return "Pagina";
               break;
           case 'parte_numero':
               return "Parte Numero";
               break;
           case 'mejorprecio':
               return "Mejorprecio";
               break;
           case 'prov_mejor':
               return "Prov Mejor";
               break;
           case 'catalogo':
               return "¿Incluir en E-commerce?";
               break;
           case 'es_equivalente':
               return "Es Equivalente";
               break;
           case 'impuesto_consumo':
               return "Impuesto Consumo";
               break;
           case 'talla':
               return "Talla";
               break;
           case 'color':
               return "Color";
               break;
           case 'aplica_conv':
               return "Aplica Conv";
               break;
           case 'conversion_id':
               return "Conversion Id";
               break;
           case 'diametro_interno':
               return "Diametro Interno";
               break;
           case 'diametro_externo':
               return "Diametro Externo";
               break;
           case 'espesor':
               return "Espesor";
               break;
           case 'largo':
               return "Largo";
               break;
           case 'fecha_compra':
               return "Fecha Compra";
               break;
           case 'art_module':
               return "Art Module";
               break;
           case 'art_descontinuado':
               return "Art Descontinuado";
               break;
           case 'ficha':
               return "";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_res_insumo_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_res_insumo_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_res_insumo_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_res_insumo_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha' == $filtro)
        $this->ValidateField_fecha($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_articulo' == $filtro)
        $this->ValidateField_tipo_articulo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_art_restaurante' == $filtro)
        $this->ValidateField_tipo_art_restaurante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_grup' == $filtro)
        $this->ValidateField_tipo_grup($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'menu_res' == $filtro)
        $this->ValidateField_menu_res($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'opc_res' == $filtro)
        $this->ValidateField_opc_res($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prioritario' == $filtro)
        $this->ValidateField_prioritario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'referencia_anter' == $filtro)
        $this->ValidateField_referencia_anter($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre' == $filtro)
        $this->ValidateField_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'unidad' == $filtro)
        $this->ValidateField_unidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'categoria' == $filtro)
        $this->ValidateField_categoria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subgrupo' == $filtro)
        $this->ValidateField_subgrupo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'peso' == $filtro)
        $this->ValidateField_peso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ultimo_costo' == $filtro)
        $this->ValidateField_ultimo_costo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cantidad' == $filtro)
        $this->ValidateField_cantidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'video' == $filtro)
        $this->ValidateField_video($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centrocost' == $filtro)
        $this->ValidateField_centrocost($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'grupo' == $filtro)
        $this->ValidateField_grupo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'inc_valor' == $filtro)
        $this->ValidateField_inc_valor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'inc_porcentaje' == $filtro)
        $this->ValidateField_inc_porcentaje($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sobretasa' == $filtro)
        $this->ValidateField_sobretasa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ano_modelo' == $filtro)
        $this->ValidateField_ano_modelo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_atributo' == $filtro)
        $this->ValidateField_tipo_atributo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'color_aux' == $filtro)
        $this->ValidateField_color_aux($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'caracteristica_cotizacion' == $filtro)
        $this->ValidateField_caracteristica_cotizacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cacteristicas' == $filtro)
        $this->ValidateField_cacteristicas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comsumible' == $filtro)
        $this->ValidateField_comsumible($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalles_comboo' == $filtro)
        $this->ValidateField_detalles_comboo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalles' == $filtro)
        $this->ValidateField_detalles($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_venta' == $filtro)
        $this->ValidateField_lista_venta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_venta_2' == $filtro)
        $this->ValidateField_lista_venta_2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_venta_3' == $filtro)
        $this->ValidateField_lista_venta_3($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_venta_4' == $filtro)
        $this->ValidateField_lista_venta_4($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_venta_5' == $filtro)
        $this->ValidateField_lista_venta_5($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'list' == $filtro)
        $this->ValidateField_list($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'foto1' == $filtro)
        $this->ValidateField_foto1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'provee' == $filtro)
        $this->ValidateField_provee($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
        $hasError = false;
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
                  $hasError = true;
                  $Campos_Crit .= "Fecha Ingreso; " ; 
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
          $this->field_config['fecha']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha

    function ValidateField_tipo_articulo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_articulo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_articulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_articulo'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Tipo Producto" ; 
          if (!isset($Campos_Erros['tipo_articulo']))
          {
              $Campos_Erros['tipo_articulo'] = array();
          }
          $Campos_Erros['tipo_articulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['tipo_articulo']) || !is_array($this->NM_ajax_info['errList']['tipo_articulo']))
          {
              $this->NM_ajax_info['errList']['tipo_articulo'] = array();
          }
          $this->NM_ajax_info['errList']['tipo_articulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->tipo_articulo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']) && !in_array($this->tipo_articulo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_articulo']))
              {
                  $Campos_Erros['tipo_articulo'] = array();
              }
              $Campos_Erros['tipo_articulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_articulo']) || !is_array($this->NM_ajax_info['errList']['tipo_articulo']))
              {
                  $this->NM_ajax_info['errList']['tipo_articulo'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_articulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_articulo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_articulo

    function ValidateField_tipo_art_restaurante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_art_restaurante == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_art_restaurante']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_art_restaurante'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Tipo Restaurante" ;
          if (!isset($Campos_Erros['tipo_art_restaurante']))
          {
              $Campos_Erros['tipo_art_restaurante'] = array();
          }
          $Campos_Erros['tipo_art_restaurante'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_art_restaurante']) || !is_array($this->NM_ajax_info['errList']['tipo_art_restaurante']))
                  {
                      $this->NM_ajax_info['errList']['tipo_art_restaurante'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_art_restaurante'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_art_restaurante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_art_restaurante

    function ValidateField_tipo_grup(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_grup == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_grup']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['tipo_grup'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Tipo Grupo" ;
          if (!isset($Campos_Erros['tipo_grup']))
          {
              $Campos_Erros['tipo_grup'] = array();
          }
          $Campos_Erros['tipo_grup'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_grup']) || !is_array($this->NM_ajax_info['errList']['tipo_grup']))
                  {
                      $this->NM_ajax_info['errList']['tipo_grup'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_grup'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_grup';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_grup

    function ValidateField_menu_res(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->menu_res) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']) && !in_array($this->menu_res, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['menu_res']))
                   {
                       $Campos_Erros['menu_res'] = array();
                   }
                   $Campos_Erros['menu_res'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['menu_res']) || !is_array($this->NM_ajax_info['errList']['menu_res']))
                   {
                       $this->NM_ajax_info['errList']['menu_res'] = array();
                   }
                   $this->NM_ajax_info['errList']['menu_res'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'menu_res';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_menu_res

    function ValidateField_opc_res(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->opc_res == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->opc_res))
          {
              $x = 0; 
              $this->opc_res_1 = array(); 
              foreach ($this->opc_res as $ind => $dados_opc_res_1 ) 
              {
                  if ($dados_opc_res_1 != "") 
                  {
                      $this->opc_res_1[] = $dados_opc_res_1;
                  } 
              } 
              $this->opc_res = ""; 
              foreach ($this->opc_res_1 as $dados_opc_res_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->opc_res .= ";";
                   } 
                   $this->opc_res .= $dados_opc_res_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->opc_res === "" || is_null($this->opc_res))  
      { 
          $this->opc_res = 0;
          $this->sc_force_zero[] = 'opc_res';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'opc_res';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_opc_res

    function ValidateField_prioritario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->prioritario == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->prioritario))
          {
              $x = 0; 
              $this->prioritario_1 = array(); 
              foreach ($this->prioritario as $ind => $dados_prioritario_1 ) 
              {
                  if ($dados_prioritario_1 != "") 
                  {
                      $this->prioritario_1[] = $dados_prioritario_1;
                  } 
              } 
              $this->prioritario = ""; 
              foreach ($this->prioritario_1 as $dados_prioritario_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->prioritario .= ";";
                   } 
                   $this->prioritario .= $dados_prioritario_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->prioritario === "" || is_null($this->prioritario))  
      { 
          $this->prioritario = 0;
          $this->sc_force_zero[] = 'prioritario';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'prioritario';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_prioritario

    function ValidateField_estado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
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
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'estado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_estado

    function ValidateField_referencia_anter(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->referencia_anter) > 45) 
          { 
              $hasError = true;
              $Campos_Crit .= "Referencia " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['referencia_anter']))
              {
                  $Campos_Erros['referencia_anter'] = array();
              }
              $Campos_Erros['referencia_anter'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['referencia_anter']) || !is_array($this->NM_ajax_info['errList']['referencia_anter']))
              {
                  $this->NM_ajax_info['errList']['referencia_anter'] = array();
              }
              $this->NM_ajax_info['errList']['referencia_anter'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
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

    function ValidateField_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->nombre = sc_strtoupper($this->nombre); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre']))
              {
                  $Campos_Erros['nombre'] = array();
              }
              $Campos_Erros['nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre']) || !is_array($this->NM_ajax_info['errList']['nombre']))
              {
                  $this->NM_ajax_info['errList']['nombre'] = array();
              }
              $this->NM_ajax_info['errList']['nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre

    function ValidateField_unidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->unidad) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']) && !in_array($this->unidad, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['unidad']))
                   {
                       $Campos_Erros['unidad'] = array();
                   }
                   $Campos_Erros['unidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['unidad']) || !is_array($this->NM_ajax_info['errList']['unidad']))
                   {
                       $this->NM_ajax_info['errList']['unidad'] = array();
                   }
                   $this->NM_ajax_info['errList']['unidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'unidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_unidad

    function ValidateField_categoria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->categoria) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']) && !in_array($this->categoria, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['categoria']))
                   {
                       $Campos_Erros['categoria'] = array();
                   }
                   $Campos_Erros['categoria'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['categoria']) || !is_array($this->NM_ajax_info['errList']['categoria']))
                   {
                       $this->NM_ajax_info['errList']['categoria'] = array();
                   }
                   $this->NM_ajax_info['errList']['categoria'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'categoria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_categoria

    function ValidateField_subgrupo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->subgrupo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['subgrupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['subgrupo'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Subcategoría" ; 
          if (!isset($Campos_Erros['subgrupo']))
          {
              $Campos_Erros['subgrupo'] = array();
          }
          $Campos_Erros['subgrupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['subgrupo']) || !is_array($this->NM_ajax_info['errList']['subgrupo']))
          {
              $this->NM_ajax_info['errList']['subgrupo'] = array();
          }
          $this->NM_ajax_info['errList']['subgrupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->subgrupo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']) && !in_array($this->subgrupo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['subgrupo']))
              {
                  $Campos_Erros['subgrupo'] = array();
              }
              $Campos_Erros['subgrupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['subgrupo']) || !is_array($this->NM_ajax_info['errList']['subgrupo']))
              {
                  $this->NM_ajax_info['errList']['subgrupo'] = array();
              }
              $this->NM_ajax_info['errList']['subgrupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'subgrupo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_subgrupo

    function ValidateField_peso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->peso === "" || is_null($this->peso))  
      { 
          $this->peso = 0;
          $this->sc_force_zero[] = 'peso';
      } 
      nm_limpa_numero($this->peso, $this->field_config['peso']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->peso != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->peso) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Peso (Gramos): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['peso']))
                  {
                      $Campos_Erros['peso'] = array();
                  }
                  $Campos_Erros['peso'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['peso']) || !is_array($this->NM_ajax_info['errList']['peso']))
                  {
                      $this->NM_ajax_info['errList']['peso'] = array();
                  }
                  $this->NM_ajax_info['errList']['peso'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->peso, 12, 0, -0, 999999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Peso (Gramos); " ; 
                  if (!isset($Campos_Erros['peso']))
                  {
                      $Campos_Erros['peso'] = array();
                  }
                  $Campos_Erros['peso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['peso']) || !is_array($this->NM_ajax_info['errList']['peso']))
                  {
                      $this->NM_ajax_info['errList']['peso'] = array();
                  }
                  $this->NM_ajax_info['errList']['peso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'peso';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_peso

    function ValidateField_ultimo_costo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->ultimo_costo === "" || is_null($this->ultimo_costo))  
      { 
          $this->ultimo_costo = 0;
          $this->sc_force_zero[] = 'ultimo_costo';
      } 
      if (!empty($this->field_config['ultimo_costo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp'], $this->field_config['ultimo_costo']['symbol_mon']); 
          nm_limpa_valor($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp']) ; 
          if ('.' == substr($this->ultimo_costo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->ultimo_costo, 1)))
              {
                  $this->ultimo_costo = '';
              }
              else
              {
                  $this->ultimo_costo = '0' . $this->ultimo_costo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ultimo_costo != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->ultimo_costo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ultimo Costo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ultimo_costo']))
                  {
                      $Campos_Erros['ultimo_costo'] = array();
                  }
                  $Campos_Erros['ultimo_costo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ultimo_costo']) || !is_array($this->NM_ajax_info['errList']['ultimo_costo']))
                  {
                      $this->NM_ajax_info['errList']['ultimo_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['ultimo_costo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ultimo_costo, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ultimo Costo; " ; 
                  if (!isset($Campos_Erros['ultimo_costo']))
                  {
                      $Campos_Erros['ultimo_costo'] = array();
                  }
                  $Campos_Erros['ultimo_costo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ultimo_costo']) || !is_array($this->NM_ajax_info['errList']['ultimo_costo']))
                  {
                      $this->NM_ajax_info['errList']['ultimo_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['ultimo_costo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ultimo_costo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ultimo_costo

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
              $iTestSize = 12;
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
                  $Campos_Crit .= "Cantidad Existente: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->cantidad, 11, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cantidad Existente; " ; 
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

    function ValidateField_video(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
   if ($this->nmgp_opcao == "incluir")
   {
      if ($this->video == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->video))
          {
              $x = 0; 
              $this->video_1 = array(); 
              foreach ($this->video as $ind => $dados_video_1 ) 
              {
                  if ($dados_video_1 != "") 
                  {
                      $this->video_1[] = $dados_video_1;
                  } 
              } 
              $this->video = ""; 
              foreach ($this->video_1 as $dados_video_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->video .= ";";
                   } 
                   $this->video .= $dados_video_1;
                   $x++ ; 
              } 
          } 
      } 
   }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'video';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_video

    function ValidateField_centrocost(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->centrocost === "" || is_null($this->centrocost))  
      { 
          $this->centrocost = 0;
          $this->sc_force_zero[] = 'centrocost';
      } 
      nm_limpa_numero($this->centrocost, $this->field_config['centrocost']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->centrocost != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->centrocost) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Centrocost: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['centrocost']))
                  {
                      $Campos_Erros['centrocost'] = array();
                  }
                  $Campos_Erros['centrocost'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['centrocost']) || !is_array($this->NM_ajax_info['errList']['centrocost']))
                  {
                      $this->NM_ajax_info['errList']['centrocost'] = array();
                  }
                  $this->NM_ajax_info['errList']['centrocost'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->centrocost, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Centrocost; " ; 
                  if (!isset($Campos_Erros['centrocost']))
                  {
                      $Campos_Erros['centrocost'] = array();
                  }
                  $Campos_Erros['centrocost'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['centrocost']) || !is_array($this->NM_ajax_info['errList']['centrocost']))
                  {
                      $this->NM_ajax_info['errList']['centrocost'] = array();
                  }
                  $this->NM_ajax_info['errList']['centrocost'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'centrocost';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_centrocost

    function ValidateField_grupo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->grupo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['grupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['php_cmp_required']['grupo'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Grupo Contable" ; 
          if (!isset($Campos_Erros['grupo']))
          {
              $Campos_Erros['grupo'] = array();
          }
          $Campos_Erros['grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['grupo']) || !is_array($this->NM_ajax_info['errList']['grupo']))
          {
              $this->NM_ajax_info['errList']['grupo'] = array();
          }
          $this->NM_ajax_info['errList']['grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->grupo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']) && !in_array($this->grupo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['grupo']))
              {
                  $Campos_Erros['grupo'] = array();
              }
              $Campos_Erros['grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['grupo']) || !is_array($this->NM_ajax_info['errList']['grupo']))
              {
                  $this->NM_ajax_info['errList']['grupo'] = array();
              }
              $this->NM_ajax_info['errList']['grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'grupo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_grupo

    function ValidateField_inc_valor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->inc_valor === "" || is_null($this->inc_valor))  
      { 
          $this->inc_valor = 0;
          $this->sc_force_zero[] = 'inc_valor';
      } 
      if (!empty($this->field_config['inc_valor']['symbol_dec']))
      {
          $this->sc_remove_currency($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp'], $this->field_config['inc_valor']['symbol_mon']); 
          nm_limpa_valor($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp']) ; 
          if ('.' == substr($this->inc_valor, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->inc_valor, 1)))
              {
                  $this->inc_valor = '';
              }
              else
              {
                  $this->inc_valor = '0' . $this->inc_valor;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->inc_valor != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->inc_valor) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor INC ( $ ): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['inc_valor']))
                  {
                      $Campos_Erros['inc_valor'] = array();
                  }
                  $Campos_Erros['inc_valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['inc_valor']) || !is_array($this->NM_ajax_info['errList']['inc_valor']))
                  {
                      $this->NM_ajax_info['errList']['inc_valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['inc_valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->inc_valor, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor INC ( $ ); " ; 
                  if (!isset($Campos_Erros['inc_valor']))
                  {
                      $Campos_Erros['inc_valor'] = array();
                  }
                  $Campos_Erros['inc_valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['inc_valor']) || !is_array($this->NM_ajax_info['errList']['inc_valor']))
                  {
                      $this->NM_ajax_info['errList']['inc_valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['inc_valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'inc_valor';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_inc_valor

    function ValidateField_inc_porcentaje(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->inc_porcentaje === "" || is_null($this->inc_porcentaje))  
      { 
          $this->inc_porcentaje = 0;
          $this->sc_force_zero[] = 'inc_porcentaje';
      } 
      if (!empty($this->field_config['inc_porcentaje']['symbol_dec']))
      {
          $this->sc_remove_currency($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp'], $this->field_config['inc_porcentaje']['symbol_mon']); 
          nm_limpa_valor($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp']) ; 
          if ('.' == substr($this->inc_porcentaje, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->inc_porcentaje, 1)))
              {
                  $this->inc_porcentaje = '';
              }
              else
              {
                  $this->inc_porcentaje = '0' . $this->inc_porcentaje;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->inc_porcentaje != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->inc_porcentaje) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "INC (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['inc_porcentaje']))
                  {
                      $Campos_Erros['inc_porcentaje'] = array();
                  }
                  $Campos_Erros['inc_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['inc_porcentaje']) || !is_array($this->NM_ajax_info['errList']['inc_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['inc_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['inc_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->inc_porcentaje, 8, 2, -0, 9999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "INC (%); " ; 
                  if (!isset($Campos_Erros['inc_porcentaje']))
                  {
                      $Campos_Erros['inc_porcentaje'] = array();
                  }
                  $Campos_Erros['inc_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['inc_porcentaje']) || !is_array($this->NM_ajax_info['errList']['inc_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['inc_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['inc_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'inc_porcentaje';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_inc_porcentaje

    function ValidateField_sobretasa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sobretasa === "" || is_null($this->sobretasa))  
      { 
          $this->sobretasa = 0;
          $this->sc_force_zero[] = 'sobretasa';
      } 
      if (!empty($this->field_config['sobretasa']['symbol_dec']))
      {
          $this->sc_remove_currency($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp'], $this->field_config['sobretasa']['symbol_mon']); 
          nm_limpa_valor($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp']) ; 
          if ('.' == substr($this->sobretasa, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->sobretasa, 1)))
              {
                  $this->sobretasa = '';
              }
              else
              {
                  $this->sobretasa = '0' . $this->sobretasa;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->sobretasa != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->sobretasa) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vr. Otros imp.: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['sobretasa']))
                  {
                      $Campos_Erros['sobretasa'] = array();
                  }
                  $Campos_Erros['sobretasa'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['sobretasa']) || !is_array($this->NM_ajax_info['errList']['sobretasa']))
                  {
                      $this->NM_ajax_info['errList']['sobretasa'] = array();
                  }
                  $this->NM_ajax_info['errList']['sobretasa'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->sobretasa, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vr. Otros imp.; " ; 
                  if (!isset($Campos_Erros['sobretasa']))
                  {
                      $Campos_Erros['sobretasa'] = array();
                  }
                  $Campos_Erros['sobretasa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['sobretasa']) || !is_array($this->NM_ajax_info['errList']['sobretasa']))
                  {
                      $this->NM_ajax_info['errList']['sobretasa'] = array();
                  }
                  $this->NM_ajax_info['errList']['sobretasa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sobretasa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sobretasa

    function ValidateField_ano_modelo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ano_modelo) > 4) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ano Modelo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 4 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ano_modelo']))
              {
                  $Campos_Erros['ano_modelo'] = array();
              }
              $Campos_Erros['ano_modelo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 4 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ano_modelo']) || !is_array($this->NM_ajax_info['errList']['ano_modelo']))
              {
                  $this->NM_ajax_info['errList']['ano_modelo'] = array();
              }
              $this->NM_ajax_info['errList']['ano_modelo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 4 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ano_modelo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ano_modelo

    function ValidateField_tipo_atributo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_atributo === "" || is_null($this->tipo_atributo))  
      { 
          $this->tipo_atributo = 0;
          $this->sc_force_zero[] = 'tipo_atributo';
      } 
      nm_limpa_numero($this->tipo_atributo, $this->field_config['tipo_atributo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tipo_atributo != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->tipo_atributo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tipo Atributo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tipo_atributo']))
                  {
                      $Campos_Erros['tipo_atributo'] = array();
                  }
                  $Campos_Erros['tipo_atributo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_atributo']) || !is_array($this->NM_ajax_info['errList']['tipo_atributo']))
                  {
                      $this->NM_ajax_info['errList']['tipo_atributo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_atributo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tipo_atributo, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tipo Atributo; " ; 
                  if (!isset($Campos_Erros['tipo_atributo']))
                  {
                      $Campos_Erros['tipo_atributo'] = array();
                  }
                  $Campos_Erros['tipo_atributo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tipo_atributo']) || !is_array($this->NM_ajax_info['errList']['tipo_atributo']))
                  {
                      $this->NM_ajax_info['errList']['tipo_atributo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_atributo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_atributo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_atributo

    function ValidateField_color_aux(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->color_aux === "" || is_null($this->color_aux))  
      { 
          $this->color_aux = 0;
          $this->sc_force_zero[] = 'color_aux';
      } 
      nm_limpa_numero($this->color_aux, $this->field_config['color_aux']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->color_aux != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->color_aux) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Color Aux: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['color_aux']))
                  {
                      $Campos_Erros['color_aux'] = array();
                  }
                  $Campos_Erros['color_aux'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['color_aux']) || !is_array($this->NM_ajax_info['errList']['color_aux']))
                  {
                      $this->NM_ajax_info['errList']['color_aux'] = array();
                  }
                  $this->NM_ajax_info['errList']['color_aux'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->color_aux, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Color Aux; " ; 
                  if (!isset($Campos_Erros['color_aux']))
                  {
                      $Campos_Erros['color_aux'] = array();
                  }
                  $Campos_Erros['color_aux'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['color_aux']) || !is_array($this->NM_ajax_info['errList']['color_aux']))
                  {
                      $this->NM_ajax_info['errList']['color_aux'] = array();
                  }
                  $this->NM_ajax_info['errList']['color_aux'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'color_aux';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_color_aux

    function ValidateField_caracteristica_cotizacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->caracteristica_cotizacion === "" || is_null($this->caracteristica_cotizacion))  
      { 
          $this->caracteristica_cotizacion = 0;
          $this->sc_force_zero[] = 'caracteristica_cotizacion';
      } 
      nm_limpa_numero($this->caracteristica_cotizacion, $this->field_config['caracteristica_cotizacion']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->caracteristica_cotizacion != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->caracteristica_cotizacion) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Caracteristica Cotizacion: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['caracteristica_cotizacion']))
                  {
                      $Campos_Erros['caracteristica_cotizacion'] = array();
                  }
                  $Campos_Erros['caracteristica_cotizacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['caracteristica_cotizacion']) || !is_array($this->NM_ajax_info['errList']['caracteristica_cotizacion']))
                  {
                      $this->NM_ajax_info['errList']['caracteristica_cotizacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['caracteristica_cotizacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->caracteristica_cotizacion, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Caracteristica Cotizacion; " ; 
                  if (!isset($Campos_Erros['caracteristica_cotizacion']))
                  {
                      $Campos_Erros['caracteristica_cotizacion'] = array();
                  }
                  $Campos_Erros['caracteristica_cotizacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['caracteristica_cotizacion']) || !is_array($this->NM_ajax_info['errList']['caracteristica_cotizacion']))
                  {
                      $this->NM_ajax_info['errList']['caracteristica_cotizacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['caracteristica_cotizacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'caracteristica_cotizacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_caracteristica_cotizacion

    function ValidateField_cacteristicas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cacteristicas) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cacteristicas']))
              {
                  $Campos_Erros['cacteristicas'] = array();
              }
              $Campos_Erros['cacteristicas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cacteristicas']) || !is_array($this->NM_ajax_info['errList']['cacteristicas']))
              {
                  $this->NM_ajax_info['errList']['cacteristicas'] = array();
              }
              $this->NM_ajax_info['errList']['cacteristicas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cacteristicas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cacteristicas

    function ValidateField_comsumible(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->comsumible) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'comsumible';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_comsumible

    function ValidateField_detalles_comboo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalles_comboo) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'detalles_comboo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_detalles_comboo

    function ValidateField_detalles(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalles) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'detalles';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_detalles

    function ValidateField_lista_venta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->lista_venta) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_venta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_venta

    function ValidateField_lista_venta_2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->lista_venta_2) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_venta_2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_venta_2

    function ValidateField_lista_venta_3(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->lista_venta_3) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_venta_3';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_venta_3

    function ValidateField_lista_venta_4(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->lista_venta_4) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_venta_4';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_venta_4

    function ValidateField_lista_venta_5(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->lista_venta_5) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_venta_5';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_venta_5

    function ValidateField_list(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->list) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'list';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_list

    function ValidateField_foto1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        $bMU_addingFiles = false;
        $bMU_hasFiles    = false;
        if ($this->nmgp_opcao != "excluir")
        {
          if ('' != trim($this->ul_info_foto1))
          {
              $aUlList = explode('@scl@', $this->ul_info_foto1);
              foreach ($aUlList as $sUlItem)
              {
                  $aUlInfo = explode('@sci@', $sUlItem);
                  if ('add' == $aUlInfo[0] && !$teste_validade->ArqExtensao($aUlInfo[1], array('jpg', 'png', 'jpeg')))
                  {
                      $hasError = true;
                      $Campos_Crit .= ": " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                      if (!isset($Campos_Erros['foto1']))
                      {
                          $Campos_Erros['foto1'] = array();
                      }
                      $Campos_Erros['foto1'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                      if (!isset($this->NM_ajax_info['errList']['foto1']) || !is_array($this->NM_ajax_info['errList']['foto1']))
                      {
                          $this->NM_ajax_info['errList']['foto1'] = array();
                      }
                      $this->NM_ajax_info['errList']['foto1'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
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
              $old_value_fecha = $this->fecha;
              $old_value_peso = $this->peso;
              $old_value_ultimo_costo = $this->ultimo_costo;
              $old_value_cantidad = $this->cantidad;
              $old_value_centrocost = $this->centrocost;
              $old_value_inc_valor = $this->inc_valor;
              $old_value_inc_porcentaje = $this->inc_porcentaje;
              $old_value_sobretasa = $this->sobretasa;
              $old_value_tipo_atributo = $this->tipo_atributo;
              $old_value_color_aux = $this->color_aux;
              $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
              $this->nm_tira_formatacao();
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT COUNT(*) AS countTest FROM fotos_articulo WHERE id_articulo = " . $this->idarticulo . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->fecha = $old_value_fecha;
              $this->peso = $old_value_peso;
              $this->ultimo_costo = $old_value_ultimo_costo;
              $this->cantidad = $old_value_cantidad;
              $this->centrocost = $old_value_centrocost;
              $this->inc_valor = $old_value_inc_valor;
              $this->inc_porcentaje = $old_value_inc_porcentaje;
              $this->sobretasa = $old_value_sobretasa;
              $this->tipo_atributo = $old_value_tipo_atributo;
              $this->color_aux = $old_value_color_aux;
              $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                  }
                  exit;
              }
              $bMU_hasFiles = $rs_mu->fields[0] > 0;
              $rs_mu->Close();
          }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'foto1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_foto1

    function ValidateField_provee(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->provee) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'provee';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_provee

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
    $this->nmgp_dados_form['tipo_articulo'] = $this->tipo_articulo;
    $this->nmgp_dados_form['tipo_art_restaurante'] = $this->tipo_art_restaurante;
    $this->nmgp_dados_form['tipo_grup'] = $this->tipo_grup;
    $this->nmgp_dados_form['menu_res'] = $this->menu_res;
    $this->nmgp_dados_form['opc_res'] = $this->opc_res;
    $this->nmgp_dados_form['prioritario'] = $this->prioritario;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['referencia_anter'] = $this->referencia_anter;
    $this->nmgp_dados_form['nombre'] = $this->nombre;
    $this->nmgp_dados_form['unidad'] = $this->unidad;
    $this->nmgp_dados_form['categoria'] = $this->categoria;
    $this->nmgp_dados_form['subgrupo'] = $this->subgrupo;
    $this->nmgp_dados_form['peso'] = $this->peso;
    $this->nmgp_dados_form['ultimo_costo'] = $this->ultimo_costo;
    $this->nmgp_dados_form['cantidad'] = $this->cantidad;
    $this->nmgp_dados_form['video'] = $this->video;
    $this->nmgp_dados_form['centrocost'] = $this->centrocost;
    $this->nmgp_dados_form['grupo'] = $this->grupo;
    $this->nmgp_dados_form['inc_valor'] = $this->inc_valor;
    $this->nmgp_dados_form['inc_porcentaje'] = $this->inc_porcentaje;
    $this->nmgp_dados_form['sobretasa'] = $this->sobretasa;
    $this->nmgp_dados_form['ano_modelo'] = $this->ano_modelo;
    $this->nmgp_dados_form['tipo_atributo'] = $this->tipo_atributo;
    $this->nmgp_dados_form['color_aux'] = $this->color_aux;
    $this->nmgp_dados_form['caracteristica_cotizacion'] = $this->caracteristica_cotizacion;
    $this->nmgp_dados_form['cacteristicas'] = $this->cacteristicas;
    $this->nmgp_dados_form['comsumible'] = $this->comsumible;
    $this->nmgp_dados_form['detalles_comboo'] = $this->detalles_comboo;
    $this->nmgp_dados_form['detalles'] = $this->detalles;
    $this->nmgp_dados_form['lista_venta'] = $this->lista_venta;
    $this->nmgp_dados_form['lista_venta_2'] = $this->lista_venta_2;
    $this->nmgp_dados_form['lista_venta_3'] = $this->lista_venta_3;
    $this->nmgp_dados_form['lista_venta_4'] = $this->lista_venta_4;
    $this->nmgp_dados_form['lista_venta_5'] = $this->lista_venta_5;
    $this->nmgp_dados_form['list'] = $this->list;
    $this->nmgp_dados_form['foto1'] = $this->foto1;
    $this->nmgp_dados_form['provee'] = $this->provee;
    $this->nmgp_dados_form['idarticulo'] = $this->idarticulo;
    $this->nmgp_dados_form['codigo_bar'] = $this->codigo_bar;
    $this->nmgp_dados_form['kit_inventario'] = $this->kit_inventario;
    $this->nmgp_dados_form['nomautoman'] = $this->nomautoman;
    $this->nmgp_dados_form['marca'] = $this->marca;
    $this->nmgp_dados_form['modelo'] = $this->modelo;
    $this->nmgp_dados_form['garantia'] = $this->garantia;
    $this->nmgp_dados_form['pagina'] = $this->pagina;
    $this->nmgp_dados_form['parte_numero'] = $this->parte_numero;
    $this->nmgp_dados_form['mejorprecio'] = $this->mejorprecio;
    $this->nmgp_dados_form['prov_mejor'] = $this->prov_mejor;
    $this->nmgp_dados_form['catalogo'] = $this->catalogo;
    $this->nmgp_dados_form['es_equivalente'] = $this->es_equivalente;
    $this->nmgp_dados_form['impuesto_consumo'] = $this->impuesto_consumo;
    $this->nmgp_dados_form['talla'] = $this->talla;
    $this->nmgp_dados_form['color'] = $this->color;
    $this->nmgp_dados_form['aplica_conv'] = $this->aplica_conv;
    $this->nmgp_dados_form['conversion_id'] = $this->conversion_id;
    $this->nmgp_dados_form['diametro_interno'] = $this->diametro_interno;
    $this->nmgp_dados_form['diametro_externo'] = $this->diametro_externo;
    $this->nmgp_dados_form['espesor'] = $this->espesor;
    $this->nmgp_dados_form['largo'] = $this->largo;
    $this->nmgp_dados_form['fecha_compra'] = $this->fecha_compra;
    $this->nmgp_dados_form['art_module'] = $this->art_module;
    $this->nmgp_dados_form['art_descontinuado'] = $this->art_descontinuado;
    $this->nmgp_dados_form['ficha'] = $this->ficha;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha'] = $this->fecha;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      $this->Before_unformat['peso'] = $this->peso;
      nm_limpa_numero($this->peso, $this->field_config['peso']['symbol_grp']) ; 
      $this->Before_unformat['ultimo_costo'] = $this->ultimo_costo;
      if (!empty($this->field_config['ultimo_costo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp'], $this->field_config['ultimo_costo']['symbol_mon']);
         nm_limpa_valor($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp']);
      }
      $this->Before_unformat['cantidad'] = $this->cantidad;
      if (!empty($this->field_config['cantidad']['symbol_dec']))
      {
         nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']);
      }
      $this->Before_unformat['centrocost'] = $this->centrocost;
      nm_limpa_numero($this->centrocost, $this->field_config['centrocost']['symbol_grp']) ; 
      $this->Before_unformat['inc_valor'] = $this->inc_valor;
      if (!empty($this->field_config['inc_valor']['symbol_dec']))
      {
         $this->sc_remove_currency($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp'], $this->field_config['inc_valor']['symbol_mon']);
         nm_limpa_valor($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp']);
      }
      $this->Before_unformat['inc_porcentaje'] = $this->inc_porcentaje;
      if (!empty($this->field_config['inc_porcentaje']['symbol_dec']))
      {
         $this->sc_remove_currency($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp'], $this->field_config['inc_porcentaje']['symbol_mon']);
         nm_limpa_valor($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp']);
      }
      $this->Before_unformat['sobretasa'] = $this->sobretasa;
      if (!empty($this->field_config['sobretasa']['symbol_dec']))
      {
         $this->sc_remove_currency($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp'], $this->field_config['sobretasa']['symbol_mon']);
         nm_limpa_valor($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp']);
      }
      $this->Before_unformat['tipo_atributo'] = $this->tipo_atributo;
      nm_limpa_numero($this->tipo_atributo, $this->field_config['tipo_atributo']['symbol_grp']) ; 
      $this->Before_unformat['color_aux'] = $this->color_aux;
      nm_limpa_numero($this->color_aux, $this->field_config['color_aux']['symbol_grp']) ; 
      $this->Before_unformat['caracteristica_cotizacion'] = $this->caracteristica_cotizacion;
      nm_limpa_numero($this->caracteristica_cotizacion, $this->field_config['caracteristica_cotizacion']['symbol_grp']) ; 
      $this->Before_unformat['idarticulo'] = $this->idarticulo;
      nm_limpa_numero($this->idarticulo, $this->field_config['idarticulo']['symbol_grp']) ; 
      $this->Before_unformat['garantia'] = $this->garantia;
      nm_limpa_numero($this->garantia, $this->field_config['garantia']['symbol_grp']) ; 
      $this->Before_unformat['mejorprecio'] = $this->mejorprecio;
      if (!empty($this->field_config['mejorprecio']['symbol_dec']))
      {
         $this->sc_remove_currency($this->mejorprecio, $this->field_config['mejorprecio']['symbol_dec'], $this->field_config['mejorprecio']['symbol_grp'], $this->field_config['mejorprecio']['symbol_mon']);
         nm_limpa_valor($this->mejorprecio, $this->field_config['mejorprecio']['symbol_dec'], $this->field_config['mejorprecio']['symbol_grp']);
      }
      $this->Before_unformat['prov_mejor'] = $this->prov_mejor;
      nm_limpa_numero($this->prov_mejor, $this->field_config['prov_mejor']['symbol_grp']) ; 
      $this->Before_unformat['es_equivalente'] = $this->es_equivalente;
      nm_limpa_numero($this->es_equivalente, $this->field_config['es_equivalente']['symbol_grp']) ; 
      $this->Before_unformat['impuesto_consumo'] = $this->impuesto_consumo;
      if (!empty($this->field_config['impuesto_consumo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->impuesto_consumo, $this->field_config['impuesto_consumo']['symbol_dec'], $this->field_config['impuesto_consumo']['symbol_grp'], $this->field_config['impuesto_consumo']['symbol_mon']);
         nm_limpa_valor($this->impuesto_consumo, $this->field_config['impuesto_consumo']['symbol_dec'], $this->field_config['impuesto_consumo']['symbol_grp']);
      }
      $this->Before_unformat['color'] = $this->color;
      nm_limpa_numero($this->color, $this->field_config['color']['symbol_grp']) ; 
      $this->Before_unformat['aplica_conv'] = $this->aplica_conv;
      nm_limpa_numero($this->aplica_conv, $this->field_config['aplica_conv']['symbol_grp']) ; 
      $this->Before_unformat['conversion_id'] = $this->conversion_id;
      nm_limpa_numero($this->conversion_id, $this->field_config['conversion_id']['symbol_grp']) ; 
      $this->Before_unformat['diametro_interno'] = $this->diametro_interno;
      if (!empty($this->field_config['diametro_interno']['symbol_dec']))
      {
         $this->sc_remove_currency($this->diametro_interno, $this->field_config['diametro_interno']['symbol_dec'], $this->field_config['diametro_interno']['symbol_grp'], $this->field_config['diametro_interno']['symbol_mon']);
         nm_limpa_valor($this->diametro_interno, $this->field_config['diametro_interno']['symbol_dec'], $this->field_config['diametro_interno']['symbol_grp']);
      }
      $this->Before_unformat['diametro_externo'] = $this->diametro_externo;
      if (!empty($this->field_config['diametro_externo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->diametro_externo, $this->field_config['diametro_externo']['symbol_dec'], $this->field_config['diametro_externo']['symbol_grp'], $this->field_config['diametro_externo']['symbol_mon']);
         nm_limpa_valor($this->diametro_externo, $this->field_config['diametro_externo']['symbol_dec'], $this->field_config['diametro_externo']['symbol_grp']);
      }
      $this->Before_unformat['espesor'] = $this->espesor;
      if (!empty($this->field_config['espesor']['symbol_dec']))
      {
         $this->sc_remove_currency($this->espesor, $this->field_config['espesor']['symbol_dec'], $this->field_config['espesor']['symbol_grp'], $this->field_config['espesor']['symbol_mon']);
         nm_limpa_valor($this->espesor, $this->field_config['espesor']['symbol_dec'], $this->field_config['espesor']['symbol_grp']);
      }
      $this->Before_unformat['largo'] = $this->largo;
      if (!empty($this->field_config['largo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->largo, $this->field_config['largo']['symbol_dec'], $this->field_config['largo']['symbol_grp'], $this->field_config['largo']['symbol_mon']);
         nm_limpa_valor($this->largo, $this->field_config['largo']['symbol_dec'], $this->field_config['largo']['symbol_grp']);
      }
      $this->Before_unformat['fecha_compra'] = $this->fecha_compra;
      nm_limpa_data($this->fecha_compra, $this->field_config['fecha_compra']['date_sep']) ; 
      $this->Before_unformat['art_module'] = $this->art_module;
      nm_limpa_numero($this->art_module, $this->field_config['art_module']['symbol_grp']) ; 
      $this->Before_unformat['art_descontinuado'] = $this->art_descontinuado;
      nm_limpa_numero($this->art_descontinuado, $this->field_config['art_descontinuado']['symbol_grp']) ; 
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
      if ($Nome_Campo == "peso")
      {
          nm_limpa_numero($this->peso, $this->field_config['peso']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ultimo_costo")
      {
          if (!empty($this->field_config['ultimo_costo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp'], $this->field_config['ultimo_costo']['symbol_mon']);
             nm_limpa_valor($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_dec'], $this->field_config['ultimo_costo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cantidad")
      {
          if (!empty($this->field_config['cantidad']['symbol_dec']))
          {
             nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "centrocost")
      {
          nm_limpa_numero($this->centrocost, $this->field_config['centrocost']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "inc_valor")
      {
          if (!empty($this->field_config['inc_valor']['symbol_dec']))
          {
             $this->sc_remove_currency($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp'], $this->field_config['inc_valor']['symbol_mon']);
             nm_limpa_valor($this->inc_valor, $this->field_config['inc_valor']['symbol_dec'], $this->field_config['inc_valor']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "inc_porcentaje")
      {
          if (!empty($this->field_config['inc_porcentaje']['symbol_dec']))
          {
             $this->sc_remove_currency($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp'], $this->field_config['inc_porcentaje']['symbol_mon']);
             nm_limpa_valor($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_dec'], $this->field_config['inc_porcentaje']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "sobretasa")
      {
          if (!empty($this->field_config['sobretasa']['symbol_dec']))
          {
             $this->sc_remove_currency($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp'], $this->field_config['sobretasa']['symbol_mon']);
             nm_limpa_valor($this->sobretasa, $this->field_config['sobretasa']['symbol_dec'], $this->field_config['sobretasa']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_atributo")
      {
          nm_limpa_numero($this->tipo_atributo, $this->field_config['tipo_atributo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "color_aux")
      {
          nm_limpa_numero($this->color_aux, $this->field_config['color_aux']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "caracteristica_cotizacion")
      {
          nm_limpa_numero($this->caracteristica_cotizacion, $this->field_config['caracteristica_cotizacion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idarticulo")
      {
          nm_limpa_numero($this->idarticulo, $this->field_config['idarticulo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "garantia")
      {
          nm_limpa_numero($this->garantia, $this->field_config['garantia']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "mejorprecio")
      {
          if (!empty($this->field_config['mejorprecio']['symbol_dec']))
          {
             $this->sc_remove_currency($this->mejorprecio, $this->field_config['mejorprecio']['symbol_dec'], $this->field_config['mejorprecio']['symbol_grp'], $this->field_config['mejorprecio']['symbol_mon']);
             nm_limpa_valor($this->mejorprecio, $this->field_config['mejorprecio']['symbol_dec'], $this->field_config['mejorprecio']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "prov_mejor")
      {
          nm_limpa_numero($this->prov_mejor, $this->field_config['prov_mejor']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "es_equivalente")
      {
          nm_limpa_numero($this->es_equivalente, $this->field_config['es_equivalente']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "impuesto_consumo")
      {
          if (!empty($this->field_config['impuesto_consumo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->impuesto_consumo, $this->field_config['impuesto_consumo']['symbol_dec'], $this->field_config['impuesto_consumo']['symbol_grp'], $this->field_config['impuesto_consumo']['symbol_mon']);
             nm_limpa_valor($this->impuesto_consumo, $this->field_config['impuesto_consumo']['symbol_dec'], $this->field_config['impuesto_consumo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "color")
      {
          nm_limpa_numero($this->color, $this->field_config['color']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "aplica_conv")
      {
          nm_limpa_numero($this->aplica_conv, $this->field_config['aplica_conv']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "conversion_id")
      {
          nm_limpa_numero($this->conversion_id, $this->field_config['conversion_id']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "diametro_interno")
      {
          if (!empty($this->field_config['diametro_interno']['symbol_dec']))
          {
             $this->sc_remove_currency($this->diametro_interno, $this->field_config['diametro_interno']['symbol_dec'], $this->field_config['diametro_interno']['symbol_grp'], $this->field_config['diametro_interno']['symbol_mon']);
             nm_limpa_valor($this->diametro_interno, $this->field_config['diametro_interno']['symbol_dec'], $this->field_config['diametro_interno']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "diametro_externo")
      {
          if (!empty($this->field_config['diametro_externo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->diametro_externo, $this->field_config['diametro_externo']['symbol_dec'], $this->field_config['diametro_externo']['symbol_grp'], $this->field_config['diametro_externo']['symbol_mon']);
             nm_limpa_valor($this->diametro_externo, $this->field_config['diametro_externo']['symbol_dec'], $this->field_config['diametro_externo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "espesor")
      {
          if (!empty($this->field_config['espesor']['symbol_dec']))
          {
             $this->sc_remove_currency($this->espesor, $this->field_config['espesor']['symbol_dec'], $this->field_config['espesor']['symbol_grp'], $this->field_config['espesor']['symbol_mon']);
             nm_limpa_valor($this->espesor, $this->field_config['espesor']['symbol_dec'], $this->field_config['espesor']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "largo")
      {
          if (!empty($this->field_config['largo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->largo, $this->field_config['largo']['symbol_dec'], $this->field_config['largo']['symbol_grp'], $this->field_config['largo']['symbol_mon']);
             nm_limpa_valor($this->largo, $this->field_config['largo']['symbol_dec'], $this->field_config['largo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "art_module")
      {
          nm_limpa_numero($this->art_module, $this->field_config['art_module']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "art_descontinuado")
      {
          nm_limpa_numero($this->art_descontinuado, $this->field_config['art_descontinuado']['symbol_grp']) ; 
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
      if ('' !== $this->peso || (!empty($format_fields) && isset($format_fields['peso'])))
      {
          nmgp_Form_Num_Val($this->peso, $this->field_config['peso']['symbol_grp'], $this->field_config['peso']['symbol_dec'], "0", "S", $this->field_config['peso']['format_neg'], "", "", "-", $this->field_config['peso']['symbol_fmt']) ; 
      }
      if ('' !== $this->ultimo_costo || (!empty($format_fields) && isset($format_fields['ultimo_costo'])))
      {
          nmgp_Form_Num_Val($this->ultimo_costo, $this->field_config['ultimo_costo']['symbol_grp'], $this->field_config['ultimo_costo']['symbol_dec'], "2", "S", $this->field_config['ultimo_costo']['format_neg'], "", "", "-", $this->field_config['ultimo_costo']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['ultimo_costo']['symbol_mon'];
          $this->sc_add_currency($this->ultimo_costo, $sMonSymb, $this->field_config['ultimo_costo']['format_pos']); 
      }
      if ('' !== $this->cantidad || (!empty($format_fields) && isset($format_fields['cantidad'])))
      {
          nmgp_Form_Num_Val($this->cantidad, $this->field_config['cantidad']['symbol_grp'], $this->field_config['cantidad']['symbol_dec'], "0", "S", $this->field_config['cantidad']['format_neg'], "", "", "-", $this->field_config['cantidad']['symbol_fmt']) ; 
      }
      if ('' !== $this->centrocost || (!empty($format_fields) && isset($format_fields['centrocost'])))
      {
          nmgp_Form_Num_Val($this->centrocost, $this->field_config['centrocost']['symbol_grp'], $this->field_config['centrocost']['symbol_dec'], "0", "S", $this->field_config['centrocost']['format_neg'], "", "", "-", $this->field_config['centrocost']['symbol_fmt']) ; 
      }
      if ('' !== $this->inc_valor || (!empty($format_fields) && isset($format_fields['inc_valor'])))
      {
          nmgp_Form_Num_Val($this->inc_valor, $this->field_config['inc_valor']['symbol_grp'], $this->field_config['inc_valor']['symbol_dec'], "2", "S", $this->field_config['inc_valor']['format_neg'], "", "", "-", $this->field_config['inc_valor']['symbol_fmt']) ; 
      }
      if ('' !== $this->inc_porcentaje || (!empty($format_fields) && isset($format_fields['inc_porcentaje'])))
      {
          nmgp_Form_Num_Val($this->inc_porcentaje, $this->field_config['inc_porcentaje']['symbol_grp'], $this->field_config['inc_porcentaje']['symbol_dec'], "2", "S", $this->field_config['inc_porcentaje']['format_neg'], "", "", "-", $this->field_config['inc_porcentaje']['symbol_fmt']) ; 
      }
      if ('' !== $this->sobretasa || (!empty($format_fields) && isset($format_fields['sobretasa'])))
      {
          nmgp_Form_Num_Val($this->sobretasa, $this->field_config['sobretasa']['symbol_grp'], $this->field_config['sobretasa']['symbol_dec'], "2", "S", $this->field_config['sobretasa']['format_neg'], "", "", "-", $this->field_config['sobretasa']['symbol_fmt']) ; 
      }
      if ('' !== $this->tipo_atributo || (!empty($format_fields) && isset($format_fields['tipo_atributo'])))
      {
          nmgp_Form_Num_Val($this->tipo_atributo, $this->field_config['tipo_atributo']['symbol_grp'], $this->field_config['tipo_atributo']['symbol_dec'], "0", "S", $this->field_config['tipo_atributo']['format_neg'], "", "", "-", $this->field_config['tipo_atributo']['symbol_fmt']) ; 
      }
      if ('' !== $this->color_aux || (!empty($format_fields) && isset($format_fields['color_aux'])))
      {
          nmgp_Form_Num_Val($this->color_aux, $this->field_config['color_aux']['symbol_grp'], $this->field_config['color_aux']['symbol_dec'], "0", "S", $this->field_config['color_aux']['format_neg'], "", "", "-", $this->field_config['color_aux']['symbol_fmt']) ; 
      }
      if ('' !== $this->caracteristica_cotizacion || (!empty($format_fields) && isset($format_fields['caracteristica_cotizacion'])))
      {
          nmgp_Form_Num_Val($this->caracteristica_cotizacion, $this->field_config['caracteristica_cotizacion']['symbol_grp'], $this->field_config['caracteristica_cotizacion']['symbol_dec'], "0", "S", $this->field_config['caracteristica_cotizacion']['format_neg'], "", "", "-", $this->field_config['caracteristica_cotizacion']['symbol_fmt']) ; 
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
   }
//
   function nm_prep_date_change($cmp_date, $format_dt)
   {
       $vl_return  = "";
       if ($cmp_date != 'null') {
           $vl_return .= (strpos($format_dt, "yy") !== false) ? substr($cmp_date,  0, 4) : "";
           $vl_return .= (strpos($format_dt, "mm") !== false) ? substr($cmp_date,  5, 2) : "";
           $vl_return .= (strpos($format_dt, "dd") !== false) ? substr($cmp_date,  8, 2) : "";
           $vl_return .= (strpos($format_dt, "hh") !== false) ? substr($cmp_date, 11, 2) : "";
           $vl_return .= (strpos($format_dt, "ii") !== false) ? substr($cmp_date, 14, 2) : "";
           $vl_return .= (strpos($format_dt, "ss") !== false) ? substr($cmp_date, 17, 2) : "";
       }
       return $vl_return;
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
          $this->ajax_return_values_fecha();
          $this->ajax_return_values_tipo_articulo();
          $this->ajax_return_values_tipo_art_restaurante();
          $this->ajax_return_values_tipo_grup();
          $this->ajax_return_values_menu_res();
          $this->ajax_return_values_opc_res();
          $this->ajax_return_values_prioritario();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_referencia_anter();
          $this->ajax_return_values_nombre();
          $this->ajax_return_values_unidad();
          $this->ajax_return_values_categoria();
          $this->ajax_return_values_subgrupo();
          $this->ajax_return_values_peso();
          $this->ajax_return_values_ultimo_costo();
          $this->ajax_return_values_cantidad();
          $this->ajax_return_values_video();
          $this->ajax_return_values_centrocost();
          $this->ajax_return_values_grupo();
          $this->ajax_return_values_inc_valor();
          $this->ajax_return_values_inc_porcentaje();
          $this->ajax_return_values_sobretasa();
          $this->ajax_return_values_ano_modelo();
          $this->ajax_return_values_tipo_atributo();
          $this->ajax_return_values_color_aux();
          $this->ajax_return_values_caracteristica_cotizacion();
          $this->ajax_return_values_cacteristicas();
          $this->ajax_return_values_comsumible();
          $this->ajax_return_values_detalles_comboo();
          $this->ajax_return_values_detalles();
          $this->ajax_return_values_lista_venta();
          $this->ajax_return_values_lista_venta_2();
          $this->ajax_return_values_lista_venta_3();
          $this->ajax_return_values_lista_venta_4();
          $this->ajax_return_values_lista_venta_5();
          $this->ajax_return_values_list();
          $this->ajax_return_values_foto1();
          $this->ajax_return_values_provee();
          $this->ajax_return_values_idarticulo();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['idarticulo']['keyVal'] = form_res_insumo_mob_pack_protect_string($this->nmgp_dados_form['idarticulo']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['foreign_key']['id_maestro'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['where_filter'] = "id_maestro = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['where_detal']  = "id_maestro = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_consumible_mob_script_case_init'] ]['form_res_detalle_consumible_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['foreign_key']['id_producto'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['where_filter'] = "id_producto = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['where_detal']  = "id_producto = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_comerciales_1_mob_script_case_init'] ]['form_res_detalle_comerciales_1_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['foreign_key']['id_combo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['where_filter'] = "id_combo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['where_detal']  = "id_combo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_res_detalle_combo_mob_script_case_init'] ]['form_res_detalle_combo_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['foreign_key']['idarticulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['where_filter'] = "idarticulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['where_detal']  = "idarticulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_x_art_mob_script_case_init'] ]['form_lista_precios_x_art_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['foreign_key']['codarticulo_interno'] = $this->nmgp_dados_form['idarticulo'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['where_filter'] = "codarticulo_interno = " . $this->nmgp_dados_form['idarticulo'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['where_detal']  = "codarticulo_interno = " . $this->nmgp_dados_form['idarticulo'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['form_articuloprov_mob_script_case_init'] ]['form_articuloprov_mob']['total']);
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
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_articulo
   function ajax_return_values_tipo_articulo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_articulo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_articulo);
              $aLookup = array();
              $this->_tmp_lookup_tipo_articulo = $this->tipo_articulo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM tipo_articulo  ORDER BY id";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_articulo\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_articulo']) && !empty($this->NM_ajax_info['select_html']['tipo_articulo']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_articulo']);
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

                  if ($this->tipo_articulo == $sValue)
                  {
                      $this->_tmp_lookup_tipo_articulo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_articulo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_articulo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_articulo']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_articulo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_articulo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_articulo']['labList'] = $aLabel;
          }
   }

          //----- tipo_art_restaurante
   function ajax_return_values_tipo_art_restaurante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_art_restaurante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_art_restaurante);
              $aLookup = array();
              $this->_tmp_lookup_tipo_art_restaurante = $this->tipo_art_restaurante;

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("INSUMO")));
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("MENU")));
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('4') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("PROCESADO")));
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("NO APLICA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_art_restaurante'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_art_restaurante'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_art_restaurante'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_art_restaurante'][] = '3';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_art_restaurante\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_art_restaurante']) && !empty($this->NM_ajax_info['select_html']['tipo_art_restaurante']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_art_restaurante']);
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

                  if ($this->tipo_art_restaurante == $sValue)
                  {
                      $this->_tmp_lookup_tipo_art_restaurante = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_art_restaurante'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_art_restaurante']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_art_restaurante']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_art_restaurante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_art_restaurante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_art_restaurante']['labList'] = $aLabel;
          }
   }

          //----- tipo_grup
   function ajax_return_values_tipo_grup($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_grup", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_grup);
              $aLookup = array();
              $this->_tmp_lookup_tipo_grup = $this->tipo_grup;

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("NINGUNO")));
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("VENTAS (BEBIDAS,OTROS)")));
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("CONSUMIBLE")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_grup'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_grup'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_grup'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_grup\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_grup']) && !empty($this->NM_ajax_info['select_html']['tipo_grup']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_grup']);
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

                  if ($this->tipo_grup == $sValue)
                  {
                      $this->_tmp_lookup_tipo_grup = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_grup'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_grup']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_grup']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_grup']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_grup']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_grup']['labList'] = $aLabel;
          }
   }

          //----- menu_res
   function ajax_return_values_menu_res($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("menu_res", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->menu_res);
              $aLookup = array();
              $this->_tmp_lookup_menu_res = $this->menu_res;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string('NINGUNO')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM res_categoria_menu  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'][] = $rs->fields[0];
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
          $sSelComp = "name=\"menu_res\"";
          if (isset($this->NM_ajax_info['select_html']['menu_res']) && !empty($this->NM_ajax_info['select_html']['menu_res']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['menu_res']);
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

                  if ($this->menu_res == $sValue)
                  {
                      $this->_tmp_lookup_menu_res = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['menu_res'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['menu_res']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['menu_res']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['menu_res']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['menu_res']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['menu_res']['labList'] = $aLabel;
          }
   }

          //----- opc_res
   function ajax_return_values_opc_res($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("opc_res", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->opc_res);
              $aLookup = array();
              $this->_tmp_lookup_opc_res = $this->opc_res;

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_opc_res'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['opc_res']) && !empty($this->NM_ajax_info['select_html']['opc_res']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['opc_res']);
          }
          $this->NM_ajax_info['fldList']['opc_res'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-opc_res',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['opc_res']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['opc_res']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['opc_res']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['opc_res']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['opc_res']['labList'] = $aLabel;
          }
   }

          //----- prioritario
   function ajax_return_values_prioritario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("prioritario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->prioritario);
              $aLookup = array();
              $this->_tmp_lookup_prioritario = $this->prioritario;

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("Prioritario")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_prioritario'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['prioritario']) && !empty($this->NM_ajax_info['select_html']['prioritario']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['prioritario']);
          }
          $this->NM_ajax_info['fldList']['prioritario'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-prioritario',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['prioritario']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['prioritario']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['prioritario']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['prioritario']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['prioritario']['labList'] = $aLabel;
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

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("REFERENCIA INACTIVA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_estado'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['estado']) && !empty($this->NM_ajax_info['select_html']['estado']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['estado']);
          }
          $this->NM_ajax_info['fldList']['estado'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-estado',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estado']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estado']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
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

          //----- nombre
   function ajax_return_values_nombre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- unidad
   function ajax_return_values_unidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("unidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->unidad);
              $aLookup = array();
              $this->_tmp_lookup_unidad = $this->unidad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, CONCAT(descripcion, \" (\", nemonico,\")\")  FROM medidas  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'][] = $rs->fields[0];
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
          $sSelComp = "name=\"unidad\"";
          if (isset($this->NM_ajax_info['select_html']['unidad']) && !empty($this->NM_ajax_info['select_html']['unidad']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['unidad']);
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

                  if ($this->unidad == $sValue)
                  {
                      $this->_tmp_lookup_unidad = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['unidad'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['unidad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['unidad']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['unidad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['unidad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['unidad']['labList'] = $aLabel;
          }
   }

          //----- categoria
   function ajax_return_values_categoria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("categoria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->categoria);
              $aLookup = array();
              $this->_tmp_lookup_categoria = $this->categoria;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'][] = $rs->fields[0];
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
          $sSelComp = "name=\"categoria\"";
          if (isset($this->NM_ajax_info['select_html']['categoria']) && !empty($this->NM_ajax_info['select_html']['categoria']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['categoria']);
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

                  if ($this->categoria == $sValue)
                  {
                      $this->_tmp_lookup_categoria = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['categoria'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['categoria']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['categoria']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['categoria']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['categoria']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['categoria']['labList'] = $aLabel;
          }
   }

          //----- subgrupo
   function ajax_return_values_subgrupo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("subgrupo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->subgrupo);
              $aLookup = array();
              $this->_tmp_lookup_subgrupo = $this->subgrupo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0] . " - " . $rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"subgrupo\"";
          if (isset($this->NM_ajax_info['select_html']['subgrupo']) && !empty($this->NM_ajax_info['select_html']['subgrupo']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['subgrupo']);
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

                  if ($this->subgrupo == $sValue)
                  {
                      $this->_tmp_lookup_subgrupo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['subgrupo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['subgrupo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['subgrupo']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['subgrupo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['subgrupo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['subgrupo']['labList'] = $aLabel;
          }
   }

          //----- peso
   function ajax_return_values_peso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("peso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->peso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['peso'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ultimo_costo
   function ajax_return_values_ultimo_costo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ultimo_costo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ultimo_costo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ultimo_costo'] = array(
                       'row'    => '',
               'type'    => 'label',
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
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- video
   function ajax_return_values_video($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("video", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->video);
              $aLookup = array();
              $this->_tmp_lookup_video = $this->video;

$aLookup[] = array(form_res_insumo_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_video'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['video']) && !empty($this->NM_ajax_info['select_html']['video']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['video']);
          }
          $Nm_tp_obj = (isset($this->nmgp_refresh_fields) && in_array("video", $this->nmgp_refresh_fields)) ? 'checkbox' : 'text';
          $this->NM_ajax_info['fldList']['video'] = array(
                       'row'    => '',
               'type'    => $Nm_tp_obj,
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-video',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['video']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['video']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['video']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['video']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['video']['labList'] = $aLabel;
          }
   }

          //----- centrocost
   function ajax_return_values_centrocost($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centrocost", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centrocost);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['centrocost'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- grupo
   function ajax_return_values_grupo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("grupo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->grupo);
              $aLookup = array();
              $this->_tmp_lookup_grupo = $this->grupo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array(); 
}
$aLookup[] = array(form_res_insumo_mob_pack_protect_string('') => str_replace('<', '&lt;',form_res_insumo_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupo, concat(nombre,' - ','Cod ',idgrupo)  FROM grupo where 1 " . $_SESSION['consulgr'] . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_res_insumo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"grupo\"";
          if (isset($this->NM_ajax_info['select_html']['grupo']) && !empty($this->NM_ajax_info['select_html']['grupo']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['grupo']);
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

                  if ($this->grupo == $sValue)
                  {
                      $this->_tmp_lookup_grupo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['grupo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['grupo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['grupo']['valList'][$i] = form_res_insumo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['grupo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['grupo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['grupo']['labList'] = $aLabel;
          }
   }

          //----- inc_valor
   function ajax_return_values_inc_valor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("inc_valor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->inc_valor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['inc_valor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- inc_porcentaje
   function ajax_return_values_inc_porcentaje($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("inc_porcentaje", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->inc_porcentaje);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['inc_porcentaje'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- sobretasa
   function ajax_return_values_sobretasa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sobretasa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sobretasa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sobretasa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ano_modelo
   function ajax_return_values_ano_modelo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ano_modelo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ano_modelo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ano_modelo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- tipo_atributo
   function ajax_return_values_tipo_atributo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_atributo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_atributo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tipo_atributo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- color_aux
   function ajax_return_values_color_aux($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("color_aux", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->color_aux);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['color_aux'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- caracteristica_cotizacion
   function ajax_return_values_caracteristica_cotizacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("caracteristica_cotizacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->caracteristica_cotizacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['caracteristica_cotizacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cacteristicas
   function ajax_return_values_cacteristicas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cacteristicas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cacteristicas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cacteristicas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- comsumible
   function ajax_return_values_comsumible($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comsumible", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comsumible);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comsumible'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalles_comboo
   function ajax_return_values_detalles_comboo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalles_comboo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalles_comboo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalles_comboo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalles
   function ajax_return_values_detalles($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalles", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalles);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalles'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_venta
   function ajax_return_values_lista_venta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_venta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_venta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_venta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_venta_2
   function ajax_return_values_lista_venta_2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_venta_2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_venta_2);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_venta_2'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_venta_3
   function ajax_return_values_lista_venta_3($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_venta_3", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_venta_3);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_venta_3'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_venta_4
   function ajax_return_values_lista_venta_4($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_venta_4", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_venta_4);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_venta_4'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_venta_5
   function ajax_return_values_lista_venta_5($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_venta_5", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_venta_5);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_venta_5'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- list
   function ajax_return_values_list($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("list", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->list);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['list'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- foto1
   function ajax_return_values_foto1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("foto1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->foto1);
              $aLookup = array();
              $this->nm_tira_formatacao();
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT id, foto FROM fotos_articulo WHERE id_articulo = " . $this->idarticulo . " ORDER BY id ASC";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->nm_formatar_campos();
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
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
                  $muFile      = 'sc_foto1_' . md5(mt_rand(1, 1000) . microtime() . session_id());
                  $muFileTN    = $muFile . '_tn' . $muExtension;
                  $muFile      = $muFile . $muExtension;
                  if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['download_filenames']))
                  {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['download_filenames'] = array();
                  }
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['download_filenames'][$muFile] = $muData;
                  $muSubDir = "" . $_SESSION['nit_emp'];
                  $muDirOrig = $this->Ini->root . $this->Ini->path_imagens . $muSubDir . '/';
                  if (!@is_dir($muDirOrig))
                  {
                      @mkdir($muDirOrig);
                  }
                  @copy($muDirOrig . $muData, $this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile);
                  $muImgPrev = $muFile;
                  $sc_obj_img = new nm_trata_img($this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile, true);
                  $muHeight   = $sc_obj_img->getHeight();
                  $muWidth    = $sc_obj_img->getWidth();
                  $sc_obj_img->setWidth(100);
                  $sc_obj_img->setHeight(100);
                  $sc_obj_img->setManterAspecto(true);
                  $sc_obj_img->createImg($this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFileTN);
                  $muImgPrev = $muFileTN;
                  $muLink = "javascript:nm_mostra_img('" . $this->Ini->path_imag_temp . '/' . $muFile . "', '" . $muHeight . "', '" . $muWidth . "')";
                  $muLabel .= '<img src="' . $this->Ini->path_imag_temp . '/' . $muImgPrev . '" style="border-width: 0">';
                  $muHtmlItem  = '<span class="id_mu_item_foto1">';
                  $muHtmlItem .= '<span class="id_mu_data_foto1">';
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
                  $muHtmlItem .= '&nbsp; &nbsp';
                  $muHtmlItem   .= '<span class="id_mu_all_chkbx_foto1"><input type="checkbox" id="id_mu_chkbx_opt_foto1_' . $muItemCount . '" class="id_mu_chkbx_foto1" value="' . $muKey . '" /><label for="id_mu_chkbx_opt_foto1_' . $muItemCount . '">' . $this->Ini->Nm_lang['lang_errm_mu_delimg'] . '</label></span>';
                  $muHtmlItem   .= '</span>';
                  $muHtmlArray[] = $muHtmlItem;
                  $rs_mu->MoveNext();
                  $muItemCount++;
              }
              if (0 < sizeof($muHtmlArray))
              {
                  $muColCount = 4;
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
          $this->NM_ajax_info['fldList']['foto1'] = array(
                       'row'    => '',
               'type'    => 'multi_upload',
               'valList' => array($sTmpValue),
               'mulHtml' => $muHtml,
              );
          }
   }

          //----- provee
   function ajax_return_values_provee($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("provee", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->provee);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['provee'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- idarticulo
   function ajax_return_values_idarticulo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idarticulo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idarticulo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['idarticulo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("idarticulo", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['upload_dir'][$fieldName][] = $newName;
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
      if ($this->sc_evento == "novo" || $this->sc_evento == "incluir" || ($this->nmgp_opcao == "nada" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant'] == "novo") || (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl']))
      {
          if (!isset($this->nmgp_cmp_hidden["video"]))
          {
              $this->nmgp_cmp_hidden["video"] = "off"; $this->NM_ajax_info['fieldDisplay']['video'] = 'off';
          }
      }
      else
      {
      }
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_nombre = $this->nombre;
    $original_prioritario = $this->prioritario;
    $original_referencia_anter = $this->referencia_anter;
    $original_tipo_art_restaurante = $this->tipo_art_restaurante;
    $original_video = $this->video;
}
if (!isset($this->sc_temp_encabezadoart)) {$this->sc_temp_encabezadoart = (isset($_SESSION['encabezadoart'])) ? $_SESSION['encabezadoart'] : "";}
  if ($this->nomautoman ==2)
	{
	$this->sc_ajax_javascript('nm_field_disabled', array("nombre=disabled", ""));
;
    }


if ($this->nomautoman ==1)
	{
	$this->sc_ajax_javascript('nm_field_disabled', array("nombre=", ""));
;
	}


$this->sc_temp_encabezadoart="Ref:$this->referencia_anter  $this->nombre  <br> $this->parte_numero ";




if($this->tipo_art_restaurante  == 4 or $this->tipo_art_restaurante  == 2){
	$this->nmgp_cmp_hidden["prioritario"] = "off"; $this->NM_ajax_info['fieldDisplay']['prioritario'] = 'off';
}else{
	$this->nmgp_cmp_hidden["prioritario"] = "on"; $this->NM_ajax_info['fieldDisplay']['prioritario'] = 'on';
}

if ($this->hasReswabot()) {
	$this->NM_ajax_info['buttonDisplay']['enviar_a_ecommerce'] = $this->nmgp_botoes["enviar_a_ecommerce"] = "on";;
	$this->nmgp_cmp_hidden["video"] = "on"; $this->NM_ajax_info['fieldDisplay']['video'] = 'on';
} else {
	$this->NM_ajax_info['buttonDisplay']['enviar_a_ecommerce'] = $this->nmgp_botoes["enviar_a_ecommerce"] = "off";;
	$this->nmgp_cmp_hidden["video"] = "off"; $this->NM_ajax_info['fieldDisplay']['video'] = 'off';
}
if (isset($this->sc_temp_encabezadoart)) { $_SESSION['encabezadoart'] = $this->sc_temp_encabezadoart;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_nombre != $this->nombre || (isset($bFlagRead_nombre) && $bFlagRead_nombre)))
    {
        $this->ajax_return_values_nombre(true);
    }
    if (($original_prioritario != $this->prioritario || (isset($bFlagRead_prioritario) && $bFlagRead_prioritario)))
    {
        $this->ajax_return_values_prioritario(true);
    }
    if (($original_referencia_anter != $this->referencia_anter || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter)))
    {
        $this->ajax_return_values_referencia_anter(true);
    }
    if (($original_tipo_art_restaurante != $this->tipo_art_restaurante || (isset($bFlagRead_tipo_art_restaurante) && $bFlagRead_tipo_art_restaurante)))
    {
        $this->ajax_return_values_tipo_art_restaurante(true);
    }
    if (($original_video != $this->video || (isset($bFlagRead_video) && $bFlagRead_video)))
    {
        $this->ajax_return_values_video(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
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
      $this->ultimo_costo = str_replace($sc_parm1, $sc_parm2, $this->ultimo_costo); 
      $this->cantidad = str_replace($sc_parm1, $sc_parm2, $this->cantidad); 
      $this->inc_valor = str_replace($sc_parm1, $sc_parm2, $this->inc_valor); 
      $this->inc_porcentaje = str_replace($sc_parm1, $sc_parm2, $this->inc_porcentaje); 
      $this->sobretasa = str_replace($sc_parm1, $sc_parm2, $this->sobretasa); 
      $this->mejorprecio = str_replace($sc_parm1, $sc_parm2, $this->mejorprecio); 
      $this->impuesto_consumo = str_replace($sc_parm1, $sc_parm2, $this->impuesto_consumo); 
      $this->diametro_interno = str_replace($sc_parm1, $sc_parm2, $this->diametro_interno); 
      $this->diametro_externo = str_replace($sc_parm1, $sc_parm2, $this->diametro_externo); 
      $this->espesor = str_replace($sc_parm1, $sc_parm2, $this->espesor); 
      $this->largo = str_replace($sc_parm1, $sc_parm2, $this->largo); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->ultimo_costo = "'" . $this->ultimo_costo . "'";
      $this->cantidad = "'" . $this->cantidad . "'";
      $this->inc_valor = "'" . $this->inc_valor . "'";
      $this->inc_porcentaje = "'" . $this->inc_porcentaje . "'";
      $this->sobretasa = "'" . $this->sobretasa . "'";
      $this->mejorprecio = "'" . $this->mejorprecio . "'";
      $this->impuesto_consumo = "'" . $this->impuesto_consumo . "'";
      $this->diametro_interno = "'" . $this->diametro_interno . "'";
      $this->diametro_externo = "'" . $this->diametro_externo . "'";
      $this->espesor = "'" . $this->espesor . "'";
      $this->largo = "'" . $this->largo . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->ultimo_costo = str_replace("'", "", $this->ultimo_costo); 
      $this->cantidad = str_replace("'", "", $this->cantidad); 
      $this->inc_valor = str_replace("'", "", $this->inc_valor); 
      $this->inc_porcentaje = str_replace("'", "", $this->inc_porcentaje); 
      $this->sobretasa = str_replace("'", "", $this->sobretasa); 
      $this->mejorprecio = str_replace("'", "", $this->mejorprecio); 
      $this->impuesto_consumo = str_replace("'", "", $this->impuesto_consumo); 
      $this->diametro_interno = str_replace("'", "", $this->diametro_interno); 
      $this->diametro_externo = str_replace("'", "", $this->diametro_externo); 
      $this->espesor = str_replace("'", "", $this->espesor); 
      $this->largo = str_replace("'", "", $this->largo); 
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
      $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_centrocost = $this->centrocost;
    $original_grupo = $this->grupo;
    $original_nombre = $this->nombre;
    $original_referencia_anter = $this->referencia_anter;
    $original_subgrupo = $this->subgrupo;
}
  $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro']='off';


 
      $nm_select = "select linea_negocio from grupo where idgrupo=$this->grupo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsl = array();
     if ($this->grupo != "")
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
                      $this->dsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsl = false;
          $this->dsl_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->centrocost =$this->dsl[0][0];

 
      $nm_select = "Select idarticulo from articulo where centrocost=$this->centrocost  and referencia_anter=$this->referencia_anter "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
     if ($this->centrocost != "" && $this->referencia_anter != "")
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

if(!empty($this->ds4 )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Referencia ya existe";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_res_insumo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Referencia ya existe";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
        form_res_insumo_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}




if($this->referencia_anter ==NULL){
	 
      $nm_select = "Select referencia_anter from articulo where centrocost=$this->centrocost  order by referencia_anter DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
     if ($this->centrocost != "")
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
	$conse=$consecutivo+1;
	$this->referencia_anter =$conse;
}



if ($this->nomautoman ==2)
	{
		 
      $nm_select = "select nombre from grupo where idgrupo=$this->grupo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsgrupo = array();
     if ($this->grupo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsgrupo = false;
          $this->dsgrupo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	    $group=$this->dsgrupo[0][0]; 
	     
      $nm_select = "select nombre from subgrupo where idsubgrupo=$this->subgrupo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsubgrupo = array();
     if ($this->subgrupo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsubgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsubgrupo = false;
          $this->dsubgrupo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	    $sgroup=$this->dsubgrupo[0][0];
        
	    $this->nombre ="$group $sgroup";

	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_centrocost != $this->centrocost || (isset($bFlagRead_centrocost) && $bFlagRead_centrocost)))
    {
        $this->ajax_return_values_centrocost(true);
    }
    if (($original_grupo != $this->grupo || (isset($bFlagRead_grupo) && $bFlagRead_grupo)))
    {
        $this->ajax_return_values_grupo(true);
    }
    if (($original_nombre != $this->nombre || (isset($bFlagRead_nombre) && $bFlagRead_nombre)))
    {
        $this->ajax_return_values_nombre(true);
    }
    if (($original_referencia_anter != $this->referencia_anter || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter)))
    {
        $this->ajax_return_values_referencia_anter(true);
    }
    if (($original_subgrupo != $this->subgrupo || (isset($bFlagRead_subgrupo) && $bFlagRead_subgrupo)))
    {
        $this->ajax_return_values_subgrupo(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_grupo = $this->grupo;
    $original_nombre = $this->nombre;
    $original_subgrupo = $this->subgrupo;
}
  $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro']='off';


if ($this->nomautoman ==2)
	{
		 
      $nm_select = "select nombre from grupo where idgrupo=$this->grupo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsgrupo = array();
     if ($this->grupo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsgrupo = false;
          $this->dsgrupo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	    $group=$this->dsgrupo[0][0]; 
	     
      $nm_select = "select nombre from subgrupo where idsubgrupo=$this->subgrupo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsubgrupo = array();
     if ($this->subgrupo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsubgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsubgrupo = false;
          $this->dsubgrupo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	    $sgroup=$this->dsubgrupo[0][0];
        
	    $this->nombre ="$group $sgroup";

	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_grupo != $this->grupo || (isset($bFlagRead_grupo) && $bFlagRead_grupo)))
    {
        $this->ajax_return_values_grupo(true);
    }
    if (($original_nombre != $this->nombre || (isset($bFlagRead_nombre) && $bFlagRead_nombre)))
    {
        $this->ajax_return_values_nombre(true);
    }
    if (($original_subgrupo != $this->subgrupo || (isset($bFlagRead_subgrupo) && $bFlagRead_subgrupo)))
    {
        $this->ajax_return_values_subgrupo(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_tipo_articulo = $this->tipo_articulo;
}
  if($this->tipo_articulo ==3)
	{
		
     $nm_select =" DELETE FROM `art_servicios_interfaz` WHERE iden_articulo=$this->idarticulo "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	 
	    
     $nm_select ="DELETE FROM `detalle_servicos_tmovimiento` WHERE servicio_art =$this->idarticulo "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
	    
	}

if($this->tipo_articulo ==4)
	{
		
     $nm_select =" DELETE FROM `art_activosfijos_interfaz` WHERE iden_articulo=$this->idarticulo "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	 
	    
     $nm_select ="DELETE FROM `detalle_activosfijos_tmovimiento` WHERE servicio_art =$this->idarticulo "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
	    
	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_tipo_articulo != $this->tipo_articulo || (isset($bFlagRead_tipo_articulo) && $bFlagRead_tipo_articulo)))
    {
        $this->ajax_return_values_tipo_articulo(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['fecha'] = $this->fecha;
      $NM_val_form['tipo_articulo'] = $this->tipo_articulo;
      $NM_val_form['tipo_art_restaurante'] = $this->tipo_art_restaurante;
      $NM_val_form['tipo_grup'] = $this->tipo_grup;
      $NM_val_form['menu_res'] = $this->menu_res;
      $NM_val_form['opc_res'] = $this->opc_res;
      $NM_val_form['prioritario'] = $this->prioritario;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['referencia_anter'] = $this->referencia_anter;
      $NM_val_form['nombre'] = $this->nombre;
      $NM_val_form['unidad'] = $this->unidad;
      $NM_val_form['categoria'] = $this->categoria;
      $NM_val_form['subgrupo'] = $this->subgrupo;
      $NM_val_form['peso'] = $this->peso;
      $NM_val_form['ultimo_costo'] = $this->ultimo_costo;
      $NM_val_form['cantidad'] = $this->cantidad;
      $NM_val_form['video'] = $this->video;
      $NM_val_form['centrocost'] = $this->centrocost;
      $NM_val_form['grupo'] = $this->grupo;
      $NM_val_form['inc_valor'] = $this->inc_valor;
      $NM_val_form['inc_porcentaje'] = $this->inc_porcentaje;
      $NM_val_form['sobretasa'] = $this->sobretasa;
      $NM_val_form['ano_modelo'] = $this->ano_modelo;
      $NM_val_form['tipo_atributo'] = $this->tipo_atributo;
      $NM_val_form['color_aux'] = $this->color_aux;
      $NM_val_form['caracteristica_cotizacion'] = $this->caracteristica_cotizacion;
      $NM_val_form['cacteristicas'] = $this->cacteristicas;
      $NM_val_form['comsumible'] = $this->comsumible;
      $NM_val_form['detalles_comboo'] = $this->detalles_comboo;
      $NM_val_form['detalles'] = $this->detalles;
      $NM_val_form['lista_venta'] = $this->lista_venta;
      $NM_val_form['lista_venta_2'] = $this->lista_venta_2;
      $NM_val_form['lista_venta_3'] = $this->lista_venta_3;
      $NM_val_form['lista_venta_4'] = $this->lista_venta_4;
      $NM_val_form['lista_venta_5'] = $this->lista_venta_5;
      $NM_val_form['list'] = $this->list;
      $NM_val_form['foto1'] = $this->foto1;
      $NM_val_form['provee'] = $this->provee;
      $NM_val_form['idarticulo'] = $this->idarticulo;
      $NM_val_form['codigo_bar'] = $this->codigo_bar;
      $NM_val_form['kit_inventario'] = $this->kit_inventario;
      $NM_val_form['nomautoman'] = $this->nomautoman;
      $NM_val_form['marca'] = $this->marca;
      $NM_val_form['modelo'] = $this->modelo;
      $NM_val_form['garantia'] = $this->garantia;
      $NM_val_form['pagina'] = $this->pagina;
      $NM_val_form['parte_numero'] = $this->parte_numero;
      $NM_val_form['mejorprecio'] = $this->mejorprecio;
      $NM_val_form['prov_mejor'] = $this->prov_mejor;
      $NM_val_form['catalogo'] = $this->catalogo;
      $NM_val_form['es_equivalente'] = $this->es_equivalente;
      $NM_val_form['impuesto_consumo'] = $this->impuesto_consumo;
      $NM_val_form['talla'] = $this->talla;
      $NM_val_form['color'] = $this->color;
      $NM_val_form['aplica_conv'] = $this->aplica_conv;
      $NM_val_form['conversion_id'] = $this->conversion_id;
      $NM_val_form['diametro_interno'] = $this->diametro_interno;
      $NM_val_form['diametro_externo'] = $this->diametro_externo;
      $NM_val_form['espesor'] = $this->espesor;
      $NM_val_form['largo'] = $this->largo;
      $NM_val_form['fecha_compra'] = $this->fecha_compra;
      $NM_val_form['art_module'] = $this->art_module;
      $NM_val_form['art_descontinuado'] = $this->art_descontinuado;
      $NM_val_form['ficha'] = $this->ficha;
      if ($this->idarticulo === "" || is_null($this->idarticulo))  
      { 
          $this->idarticulo = 0;
      } 
      if ($this->referencia_anter === "" || is_null($this->referencia_anter))  
      { 
          $this->referencia_anter = 0;
          $this->sc_force_zero[] = 'referencia_anter';
      } 
      if ($this->kit_inventario === "" || is_null($this->kit_inventario))  
      { 
          $this->kit_inventario = 0;
          $this->sc_force_zero[] = 'kit_inventario';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->grupo === "" || is_null($this->grupo))  
      { 
          $this->grupo = 0;
          $this->sc_force_zero[] = 'grupo';
      } 
      if ($this->subgrupo === "" || is_null($this->subgrupo))  
      { 
          $this->subgrupo = 0;
          $this->sc_force_zero[] = 'subgrupo';
      } 
      if ($this->nomautoman === "" || is_null($this->nomautoman))  
      { 
          $this->nomautoman = 0;
          $this->sc_force_zero[] = 'nomautoman';
      } 
      if ($this->unidad === "" || is_null($this->unidad))  
      { 
          $this->unidad = 0;
          $this->sc_force_zero[] = 'unidad';
      } 
      if ($this->marca === "" || is_null($this->marca))  
      { 
          $this->marca = 0;
          $this->sc_force_zero[] = 'marca';
      } 
      if ($this->garantia === "" || is_null($this->garantia))  
      { 
          $this->garantia = 0;
          $this->sc_force_zero[] = 'garantia';
      } 
      if ($this->peso === "" || is_null($this->peso))  
      { 
          $this->peso = 0;
          $this->sc_force_zero[] = 'peso';
      } 
      if ($this->cantidad === "" || is_null($this->cantidad))  
      { 
          $this->cantidad = 0;
          $this->sc_force_zero[] = 'cantidad';
      } 
      if ($this->centrocost === "" || is_null($this->centrocost))  
      { 
          $this->centrocost = 0;
          $this->sc_force_zero[] = 'centrocost';
      } 
      if ($this->ultimo_costo === "" || is_null($this->ultimo_costo))  
      { 
          $this->ultimo_costo = 0;
          $this->sc_force_zero[] = 'ultimo_costo';
      } 
      if ($this->mejorprecio === "" || is_null($this->mejorprecio))  
      { 
          $this->mejorprecio = 0;
          $this->sc_force_zero[] = 'mejorprecio';
      } 
      if ($this->prov_mejor === "" || is_null($this->prov_mejor))  
      { 
          $this->prov_mejor = 0;
          $this->sc_force_zero[] = 'prov_mejor';
      } 
      if ($this->prioritario === "" || is_null($this->prioritario))  
      { 
          $this->prioritario = 0;
          $this->sc_force_zero[] = 'prioritario';
      } 
      if ($this->catalogo === "" || is_null($this->catalogo))  
      { 
          $this->catalogo = 0;
          $this->sc_force_zero[] = 'catalogo';
      } 
      if ($this->tipo_articulo === "" || is_null($this->tipo_articulo))  
      { 
          $this->tipo_articulo = 0;
          $this->sc_force_zero[] = 'tipo_articulo';
      } 
      if ($this->tipo_art_restaurante === "" || is_null($this->tipo_art_restaurante))  
      { 
          $this->tipo_art_restaurante = 0;
          $this->sc_force_zero[] = 'tipo_art_restaurante';
      } 
      if ($this->tipo_grup === "" || is_null($this->tipo_grup))  
      { 
          $this->tipo_grup = 0;
          $this->sc_force_zero[] = 'tipo_grup';
      } 
      if ($this->es_equivalente === "" || is_null($this->es_equivalente))  
      { 
          $this->es_equivalente = 0;
          $this->sc_force_zero[] = 'es_equivalente';
      } 
      if ($this->impuesto_consumo === "" || is_null($this->impuesto_consumo))  
      { 
          $this->impuesto_consumo = 0;
          $this->sc_force_zero[] = 'impuesto_consumo';
      } 
      if ($this->aplica_conv === "" || is_null($this->aplica_conv))  
      { 
          $this->aplica_conv = 0;
          $this->sc_force_zero[] = 'aplica_conv';
      } 
      if ($this->conversion_id === "" || is_null($this->conversion_id))  
      { 
          $this->conversion_id = 0;
          $this->sc_force_zero[] = 'conversion_id';
      } 
      if ($this->tipo_atributo === "" || is_null($this->tipo_atributo))  
      { 
          $this->tipo_atributo = 0;
          $this->sc_force_zero[] = 'tipo_atributo';
      } 
      if ($this->diametro_interno === "" || is_null($this->diametro_interno))  
      { 
          $this->diametro_interno = 0;
          $this->sc_force_zero[] = 'diametro_interno';
      } 
      if ($this->diametro_externo === "" || is_null($this->diametro_externo))  
      { 
          $this->diametro_externo = 0;
          $this->sc_force_zero[] = 'diametro_externo';
      } 
      if ($this->espesor === "" || is_null($this->espesor))  
      { 
          $this->espesor = 0;
          $this->sc_force_zero[] = 'espesor';
      } 
      if ($this->largo === "" || is_null($this->largo))  
      { 
          $this->largo = 0;
          $this->sc_force_zero[] = 'largo';
      } 
      if ($this->opc_res === "" || is_null($this->opc_res))  
      { 
          $this->opc_res = 0;
          $this->sc_force_zero[] = 'opc_res';
      } 
      if ($this->menu_res === "" || is_null($this->menu_res))  
      { 
          $this->menu_res = 0;
          $this->sc_force_zero[] = 'menu_res';
      } 
      if ($this->art_module === "" || is_null($this->art_module))  
      { 
          $this->art_module = 0;
          $this->sc_force_zero[] = 'art_module';
      } 
      if ($this->art_descontinuado === "" || is_null($this->art_descontinuado))  
      { 
          $this->art_descontinuado = 0;
          $this->sc_force_zero[] = 'art_descontinuado';
      } 
      if ($this->categoria === "" || is_null($this->categoria))  
      { 
          $this->categoria = 0;
          $this->sc_force_zero[] = 'categoria';
      } 
      if ($this->inc_valor === "" || is_null($this->inc_valor))  
      { 
          $this->inc_valor = 0;
          $this->sc_force_zero[] = 'inc_valor';
      } 
      if ($this->inc_porcentaje === "" || is_null($this->inc_porcentaje))  
      { 
          $this->inc_porcentaje = 0;
          $this->sc_force_zero[] = 'inc_porcentaje';
      } 
      if ($this->sobretasa === "" || is_null($this->sobretasa))  
      { 
          $this->sobretasa = 0;
          $this->sc_force_zero[] = 'sobretasa';
      } 
      if ($this->color_aux === "" || is_null($this->color_aux))  
      { 
          $this->color_aux = 0;
          $this->sc_force_zero[] = 'color_aux';
      } 
      if ($this->caracteristica_cotizacion === "" || is_null($this->caracteristica_cotizacion))  
      { 
          $this->caracteristica_cotizacion = 0;
          $this->sc_force_zero[] = 'caracteristica_cotizacion';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->codigo_bar_before_qstr = $this->codigo_bar;
          $this->codigo_bar = substr($this->Db->qstr($this->codigo_bar), 1, -1); 
          if ($this->codigo_bar == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codigo_bar = "null"; 
              $NM_val_null[] = "codigo_bar";
          } 
          $this->nombre_before_qstr = $this->nombre;
          $this->nombre = substr($this->Db->qstr($this->nombre), 1, -1); 
          if ($this->nombre == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre = "null"; 
              $NM_val_null[] = "nombre";
          } 
          $this->modelo_before_qstr = $this->modelo;
          $this->modelo = substr($this->Db->qstr($this->modelo), 1, -1); 
          if ($this->modelo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->modelo = "null"; 
              $NM_val_null[] = "modelo";
          } 
          $this->cacteristicas_before_qstr = $this->cacteristicas;
          $this->cacteristicas = substr($this->Db->qstr($this->cacteristicas), 1, -1); 
          if ($this->cacteristicas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cacteristicas = "null"; 
              $NM_val_null[] = "cacteristicas";
          } 
          $this->pagina_before_qstr = $this->pagina;
          $this->pagina = substr($this->Db->qstr($this->pagina), 1, -1); 
          if ($this->pagina == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pagina = "null"; 
              $NM_val_null[] = "pagina";
          } 
          $this->parte_numero_before_qstr = $this->parte_numero;
          $this->parte_numero = substr($this->Db->qstr($this->parte_numero), 1, -1); 
          if ($this->parte_numero == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parte_numero = "null"; 
              $NM_val_null[] = "parte_numero";
          } 
          if ($this->fecha == "")  
          { 
              $this->fecha = "null"; 
              $NM_val_null[] = "fecha";
          } 
          $this->video_before_qstr = $this->video;
          $this->video = substr($this->Db->qstr($this->video), 1, -1); 
          if ($this->video == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->video = "null"; 
              $NM_val_null[] = "video";
          } 
          $this->talla_before_qstr = $this->talla;
          $this->talla = substr($this->Db->qstr($this->talla), 1, -1); 
          if ($this->talla == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->talla = "null"; 
              $NM_val_null[] = "talla";
          } 
          $this->color_before_qstr = $this->color;
          $this->color = substr($this->Db->qstr($this->color), 1, -1); 
          if ($this->color == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->color = "null"; 
              $NM_val_null[] = "color";
          } 
          $this->ano_modelo_before_qstr = $this->ano_modelo;
          $this->ano_modelo = substr($this->Db->qstr($this->ano_modelo), 1, -1); 
          if ($this->ano_modelo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ano_modelo = "null"; 
              $NM_val_null[] = "ano_modelo";
          } 
          if ($this->fecha_compra == "")  
          { 
              $this->fecha_compra = "null"; 
              $NM_val_null[] = "fecha_compra";
          } 
          $this->comsumible_before_qstr = $this->comsumible;
          $this->comsumible = substr($this->Db->qstr($this->comsumible), 1, -1); 
          if ($this->comsumible == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comsumible = "null"; 
              $NM_val_null[] = "comsumible";
          } 
          $this->detalles_before_qstr = $this->detalles;
          $this->detalles = substr($this->Db->qstr($this->detalles), 1, -1); 
          if ($this->detalles == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalles = "null"; 
              $NM_val_null[] = "detalles";
          } 
          $this->detalles_comboo_before_qstr = $this->detalles_comboo;
          $this->detalles_comboo = substr($this->Db->qstr($this->detalles_comboo), 1, -1); 
          if ($this->detalles_comboo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalles_comboo = "null"; 
              $NM_val_null[] = "detalles_comboo";
          } 
          $this->list_before_qstr = $this->list;
          $this->list = substr($this->Db->qstr($this->list), 1, -1); 
          if ($this->list == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->list = "null"; 
              $NM_val_null[] = "list";
          } 
          $this->lista_venta_before_qstr = $this->lista_venta;
          $this->lista_venta = substr($this->Db->qstr($this->lista_venta), 1, -1); 
          if ($this->lista_venta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lista_venta = "null"; 
              $NM_val_null[] = "lista_venta";
          } 
          $this->lista_venta_2_before_qstr = $this->lista_venta_2;
          $this->lista_venta_2 = substr($this->Db->qstr($this->lista_venta_2), 1, -1); 
          if ($this->lista_venta_2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lista_venta_2 = "null"; 
              $NM_val_null[] = "lista_venta_2";
          } 
          $this->lista_venta_3_before_qstr = $this->lista_venta_3;
          $this->lista_venta_3 = substr($this->Db->qstr($this->lista_venta_3), 1, -1); 
          if ($this->lista_venta_3 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lista_venta_3 = "null"; 
              $NM_val_null[] = "lista_venta_3";
          } 
          $this->lista_venta_4_before_qstr = $this->lista_venta_4;
          $this->lista_venta_4 = substr($this->Db->qstr($this->lista_venta_4), 1, -1); 
          if ($this->lista_venta_4 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lista_venta_4 = "null"; 
              $NM_val_null[] = "lista_venta_4";
          } 
          $this->lista_venta_5_before_qstr = $this->lista_venta_5;
          $this->lista_venta_5 = substr($this->Db->qstr($this->lista_venta_5), 1, -1); 
          if ($this->lista_venta_5 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lista_venta_5 = "null"; 
              $NM_val_null[] = "lista_venta_5";
          } 
          $this->provee_before_qstr = $this->provee;
          $this->provee = substr($this->Db->qstr($this->provee), 1, -1); 
          if ($this->provee == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->provee = "null"; 
              $NM_val_null[] = "provee";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_res_insumo_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = #$this->fecha#, prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = EXTEND('$this->fecha', YEAR TO DAY), prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "referencia_anter = $this->referencia_anter, estado = $this->estado, grupo = $this->grupo, subgrupo = $this->subgrupo, nombre = '$this->nombre', unidad = $this->unidad, peso = $this->peso, cantidad = $this->cantidad, cacteristicas = '$this->cacteristicas', centrocost = $this->centrocost, ultimo_costo = $this->ultimo_costo, fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", prioritario = $this->prioritario, tipo_articulo = $this->tipo_articulo, tipo_art_restaurante = $this->tipo_art_restaurante, tipo_grup = $this->tipo_grup, ano_modelo = '$this->ano_modelo', tipo_atributo = $this->tipo_atributo, opc_res = $this->opc_res, menu_res = $this->menu_res, categoria = $this->categoria, inc_valor = $this->inc_valor, inc_porcentaje = $this->inc_porcentaje, sobretasa = $this->sobretasa, color_aux = $this->color_aux, caracteristica_cotizacion = $this->caracteristica_cotizacion"; 
              } 
              if (isset($NM_val_form['codigo_bar']) && $NM_val_form['codigo_bar'] != $this->nmgp_dados_select['codigo_bar']) 
              { 
                  $SC_fields_update[] = "codigo_bar = '$this->codigo_bar'"; 
              } 
              if (isset($NM_val_form['kit_inventario']) && $NM_val_form['kit_inventario'] != $this->nmgp_dados_select['kit_inventario']) 
              { 
                  $SC_fields_update[] = "kit_inventario = $this->kit_inventario"; 
              } 
              if (isset($NM_val_form['nomautoman']) && $NM_val_form['nomautoman'] != $this->nmgp_dados_select['nomautoman']) 
              { 
                  $SC_fields_update[] = "nomautoman = $this->nomautoman"; 
              } 
              if (isset($NM_val_form['marca']) && $NM_val_form['marca'] != $this->nmgp_dados_select['marca']) 
              { 
                  $SC_fields_update[] = "marca = $this->marca"; 
              } 
              if (isset($NM_val_form['modelo']) && $NM_val_form['modelo'] != $this->nmgp_dados_select['modelo']) 
              { 
                  $SC_fields_update[] = "modelo = '$this->modelo'"; 
              } 
              if (isset($NM_val_form['garantia']) && $NM_val_form['garantia'] != $this->nmgp_dados_select['garantia']) 
              { 
                  $SC_fields_update[] = "garantia = $this->garantia"; 
              } 
              if (isset($NM_val_form['pagina']) && $NM_val_form['pagina'] != $this->nmgp_dados_select['pagina']) 
              { 
                  $SC_fields_update[] = "pagina = '$this->pagina'"; 
              } 
              if (isset($NM_val_form['parte_numero']) && $NM_val_form['parte_numero'] != $this->nmgp_dados_select['parte_numero']) 
              { 
                  $SC_fields_update[] = "parte_numero = '$this->parte_numero'"; 
              } 
              if (isset($NM_val_form['mejorprecio']) && $NM_val_form['mejorprecio'] != $this->nmgp_dados_select['mejorprecio']) 
              { 
                  $SC_fields_update[] = "mejorprecio = $this->mejorprecio"; 
              } 
              if (isset($NM_val_form['prov_mejor']) && $NM_val_form['prov_mejor'] != $this->nmgp_dados_select['prov_mejor']) 
              { 
                  $SC_fields_update[] = "prov_mejor = $this->prov_mejor"; 
              } 
              if (isset($NM_val_form['video']) && $NM_val_form['video'] != $this->nmgp_dados_select['video']) 
              { 
                  $SC_fields_update[] = "video = '$this->video'"; 
              } 
              if (isset($NM_val_form['catalogo']) && $NM_val_form['catalogo'] != $this->nmgp_dados_select['catalogo']) 
              { 
                  $SC_fields_update[] = "catalogo = $this->catalogo"; 
              } 
              if (isset($NM_val_form['es_equivalente']) && $NM_val_form['es_equivalente'] != $this->nmgp_dados_select['es_equivalente']) 
              { 
                  $SC_fields_update[] = "es_equivalente = $this->es_equivalente"; 
              } 
              if (isset($NM_val_form['impuesto_consumo']) && $NM_val_form['impuesto_consumo'] != $this->nmgp_dados_select['impuesto_consumo']) 
              { 
                  $SC_fields_update[] = "impuesto_consumo = $this->impuesto_consumo"; 
              } 
              if (isset($NM_val_form['talla']) && $NM_val_form['talla'] != $this->nmgp_dados_select['talla']) 
              { 
                  $SC_fields_update[] = "talla = '$this->talla'"; 
              } 
              if (isset($NM_val_form['color']) && $NM_val_form['color'] != $this->nmgp_dados_select['color']) 
              { 
                  $SC_fields_update[] = "color = '$this->color'"; 
              } 
              if (isset($NM_val_form['aplica_conv']) && $NM_val_form['aplica_conv'] != $this->nmgp_dados_select['aplica_conv']) 
              { 
                  $SC_fields_update[] = "aplica_conv = $this->aplica_conv"; 
              } 
              if (isset($NM_val_form['conversion_id']) && $NM_val_form['conversion_id'] != $this->nmgp_dados_select['conversion_id']) 
              { 
                  $SC_fields_update[] = "conversion_id = $this->conversion_id"; 
              } 
              if (isset($NM_val_form['diametro_interno']) && $NM_val_form['diametro_interno'] != $this->nmgp_dados_select['diametro_interno']) 
              { 
                  $SC_fields_update[] = "diametro_interno = $this->diametro_interno"; 
              } 
              if (isset($NM_val_form['diametro_externo']) && $NM_val_form['diametro_externo'] != $this->nmgp_dados_select['diametro_externo']) 
              { 
                  $SC_fields_update[] = "diametro_externo = $this->diametro_externo"; 
              } 
              if (isset($NM_val_form['espesor']) && $NM_val_form['espesor'] != $this->nmgp_dados_select['espesor']) 
              { 
                  $SC_fields_update[] = "espesor = $this->espesor"; 
              } 
              if (isset($NM_val_form['largo']) && $NM_val_form['largo'] != $this->nmgp_dados_select['largo']) 
              { 
                  $SC_fields_update[] = "largo = $this->largo"; 
              } 
              if (isset($NM_val_form['fecha_compra']) && $NM_val_form['fecha_compra'] != $this->nmgp_dados_select['fecha_compra']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_compra = #$this->fecha_compra#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_compra = EXTEND('" . $this->fecha_compra . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_compra = " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['art_module']) && $NM_val_form['art_module'] != $this->nmgp_dados_select['art_module']) 
              { 
                  $SC_fields_update[] = "art_module = $this->art_module"; 
              } 
              if (isset($NM_val_form['art_descontinuado']) && $NM_val_form['art_descontinuado'] != $this->nmgp_dados_select['art_descontinuado']) 
              { 
                  $SC_fields_update[] = "art_descontinuado = $this->art_descontinuado"; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE idarticulo = $this->idarticulo ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE idarticulo = $this->idarticulo ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE idarticulo = $this->idarticulo ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE idarticulo = $this->idarticulo ";  
              }  
              else  
              {
                  $comando .= " WHERE idarticulo = $this->idarticulo ";  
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
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->codigo_bar = $this->codigo_bar_before_qstr;
              $this->nombre = $this->nombre_before_qstr;
              $this->modelo = $this->modelo_before_qstr;
              $this->cacteristicas = $this->cacteristicas_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->parte_numero = $this->parte_numero_before_qstr;
              $this->video = $this->video_before_qstr;
              $this->talla = $this->talla_before_qstr;
              $this->color = $this->color_before_qstr;
              $this->ano_modelo = $this->ano_modelo_before_qstr;
              $this->comsumible = $this->comsumible_before_qstr;
              $this->detalles = $this->detalles_before_qstr;
              $this->detalles_comboo = $this->detalles_comboo_before_qstr;
              $this->list = $this->list_before_qstr;
              $this->lista_venta = $this->lista_venta_before_qstr;
              $this->lista_venta_2 = $this->lista_venta_2_before_qstr;
              $this->lista_venta_3 = $this->lista_venta_3_before_qstr;
              $this->lista_venta_4 = $this->lista_venta_4_before_qstr;
              $this->lista_venta_5 = $this->lista_venta_5_before_qstr;
              $this->provee = $this->provee_before_qstr;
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
                      include_once 'form_res_insumo_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_foto1));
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
                          $sMUDelete = "SELECT foto FROM fotos_articulo WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotos_articulo WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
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
                          $iFileSize      = $this->sc_file_size($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "foto1");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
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
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
                  }

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "id_ficha";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_res_insumo_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_ficha));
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
                          $sMUDelete = "SELECT nombre FROM fichas_articulo WHERE id_ficha IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fichas_articulo WHERE id_ficha IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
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
                          $iFileSize      = $this->sc_file_size($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "ficha");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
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
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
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
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['idarticulo'])) { $this->idarticulo = $NM_val_form['idarticulo']; }
              elseif (isset($this->idarticulo)) { $this->nm_limpa_alfa($this->idarticulo); }
              if     (isset($NM_val_form) && isset($NM_val_form['referencia_anter'])) { $this->referencia_anter = $NM_val_form['referencia_anter']; }
              elseif (isset($this->referencia_anter)) { $this->nm_limpa_alfa($this->referencia_anter); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['grupo'])) { $this->grupo = $NM_val_form['grupo']; }
              elseif (isset($this->grupo)) { $this->nm_limpa_alfa($this->grupo); }
              if     (isset($NM_val_form) && isset($NM_val_form['subgrupo'])) { $this->subgrupo = $NM_val_form['subgrupo']; }
              elseif (isset($this->subgrupo)) { $this->nm_limpa_alfa($this->subgrupo); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre'])) { $this->nombre = $NM_val_form['nombre']; }
              elseif (isset($this->nombre)) { $this->nm_limpa_alfa($this->nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['unidad'])) { $this->unidad = $NM_val_form['unidad']; }
              elseif (isset($this->unidad)) { $this->nm_limpa_alfa($this->unidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['peso'])) { $this->peso = $NM_val_form['peso']; }
              elseif (isset($this->peso)) { $this->nm_limpa_alfa($this->peso); }
              if     (isset($NM_val_form) && isset($NM_val_form['cantidad'])) { $this->cantidad = $NM_val_form['cantidad']; }
              elseif (isset($this->cantidad)) { $this->nm_limpa_alfa($this->cantidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['cacteristicas'])) { $this->cacteristicas = $NM_val_form['cacteristicas']; }
              elseif (isset($this->cacteristicas)) { $this->nm_limpa_alfa($this->cacteristicas); }
              if     (isset($NM_val_form) && isset($NM_val_form['centrocost'])) { $this->centrocost = $NM_val_form['centrocost']; }
              elseif (isset($this->centrocost)) { $this->nm_limpa_alfa($this->centrocost); }
              if     (isset($NM_val_form) && isset($NM_val_form['ultimo_costo'])) { $this->ultimo_costo = $NM_val_form['ultimo_costo']; }
              elseif (isset($this->ultimo_costo)) { $this->nm_limpa_alfa($this->ultimo_costo); }
              if     (isset($NM_val_form) && isset($NM_val_form['prioritario'])) { $this->prioritario = $NM_val_form['prioritario']; }
              elseif (isset($this->prioritario)) { $this->nm_limpa_alfa($this->prioritario); }
              if     (isset($NM_val_form) && isset($NM_val_form['video'])) { $this->video = $NM_val_form['video']; }
              elseif (isset($this->video)) { $this->nm_limpa_alfa($this->video); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_articulo'])) { $this->tipo_articulo = $NM_val_form['tipo_articulo']; }
              elseif (isset($this->tipo_articulo)) { $this->nm_limpa_alfa($this->tipo_articulo); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_art_restaurante'])) { $this->tipo_art_restaurante = $NM_val_form['tipo_art_restaurante']; }
              elseif (isset($this->tipo_art_restaurante)) { $this->nm_limpa_alfa($this->tipo_art_restaurante); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_grup'])) { $this->tipo_grup = $NM_val_form['tipo_grup']; }
              elseif (isset($this->tipo_grup)) { $this->nm_limpa_alfa($this->tipo_grup); }
              if     (isset($NM_val_form) && isset($NM_val_form['ano_modelo'])) { $this->ano_modelo = $NM_val_form['ano_modelo']; }
              elseif (isset($this->ano_modelo)) { $this->nm_limpa_alfa($this->ano_modelo); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_atributo'])) { $this->tipo_atributo = $NM_val_form['tipo_atributo']; }
              elseif (isset($this->tipo_atributo)) { $this->nm_limpa_alfa($this->tipo_atributo); }
              if     (isset($NM_val_form) && isset($NM_val_form['opc_res'])) { $this->opc_res = $NM_val_form['opc_res']; }
              elseif (isset($this->opc_res)) { $this->nm_limpa_alfa($this->opc_res); }
              if     (isset($NM_val_form) && isset($NM_val_form['menu_res'])) { $this->menu_res = $NM_val_form['menu_res']; }
              elseif (isset($this->menu_res)) { $this->nm_limpa_alfa($this->menu_res); }
              if     (isset($NM_val_form) && isset($NM_val_form['categoria'])) { $this->categoria = $NM_val_form['categoria']; }
              elseif (isset($this->categoria)) { $this->nm_limpa_alfa($this->categoria); }
              if     (isset($NM_val_form) && isset($NM_val_form['inc_valor'])) { $this->inc_valor = $NM_val_form['inc_valor']; }
              elseif (isset($this->inc_valor)) { $this->nm_limpa_alfa($this->inc_valor); }
              if     (isset($NM_val_form) && isset($NM_val_form['inc_porcentaje'])) { $this->inc_porcentaje = $NM_val_form['inc_porcentaje']; }
              elseif (isset($this->inc_porcentaje)) { $this->nm_limpa_alfa($this->inc_porcentaje); }
              if     (isset($NM_val_form) && isset($NM_val_form['sobretasa'])) { $this->sobretasa = $NM_val_form['sobretasa']; }
              elseif (isset($this->sobretasa)) { $this->nm_limpa_alfa($this->sobretasa); }
              if     (isset($NM_val_form) && isset($NM_val_form['color_aux'])) { $this->color_aux = $NM_val_form['color_aux']; }
              elseif (isset($this->color_aux)) { $this->nm_limpa_alfa($this->color_aux); }
              if     (isset($NM_val_form) && isset($NM_val_form['caracteristica_cotizacion'])) { $this->caracteristica_cotizacion = $NM_val_form['caracteristica_cotizacion']; }
              elseif (isset($this->caracteristica_cotizacion)) { $this->nm_limpa_alfa($this->caracteristica_cotizacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['comsumible'])) { $this->comsumible = $NM_val_form['comsumible']; }
              elseif (isset($this->comsumible)) { $this->nm_limpa_alfa($this->comsumible); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalles'])) { $this->detalles = $NM_val_form['detalles']; }
              elseif (isset($this->detalles)) { $this->nm_limpa_alfa($this->detalles); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalles_comboo'])) { $this->detalles_comboo = $NM_val_form['detalles_comboo']; }
              elseif (isset($this->detalles_comboo)) { $this->nm_limpa_alfa($this->detalles_comboo); }
              if     (isset($NM_val_form) && isset($NM_val_form['list'])) { $this->list = $NM_val_form['list']; }
              elseif (isset($this->list)) { $this->nm_limpa_alfa($this->list); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_venta'])) { $this->lista_venta = $NM_val_form['lista_venta']; }
              elseif (isset($this->lista_venta)) { $this->nm_limpa_alfa($this->lista_venta); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_venta_2'])) { $this->lista_venta_2 = $NM_val_form['lista_venta_2']; }
              elseif (isset($this->lista_venta_2)) { $this->nm_limpa_alfa($this->lista_venta_2); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_venta_3'])) { $this->lista_venta_3 = $NM_val_form['lista_venta_3']; }
              elseif (isset($this->lista_venta_3)) { $this->nm_limpa_alfa($this->lista_venta_3); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_venta_4'])) { $this->lista_venta_4 = $NM_val_form['lista_venta_4']; }
              elseif (isset($this->lista_venta_4)) { $this->nm_limpa_alfa($this->lista_venta_4); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_venta_5'])) { $this->lista_venta_5 = $NM_val_form['lista_venta_5']; }
              elseif (isset($this->lista_venta_5)) { $this->nm_limpa_alfa($this->lista_venta_5); }
              if     (isset($NM_val_form) && isset($NM_val_form['provee'])) { $this->provee = $NM_val_form['provee']; }
              elseif (isset($this->provee)) { $this->nm_limpa_alfa($this->provee); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha', 'tipo_articulo', 'tipo_art_restaurante', 'tipo_grup', 'menu_res', 'opc_res', 'prioritario', 'estado', 'referencia_anter', 'nombre', 'unidad', 'categoria', 'subgrupo', 'peso', 'ultimo_costo', 'cantidad', 'video', 'centrocost', 'grupo', 'inc_valor', 'inc_porcentaje', 'sobretasa', 'ano_modelo', 'tipo_atributo', 'color_aux', 'caracteristica_cotizacion', 'cacteristicas', 'comsumible', 'detalles_comboo', 'detalles', 'lista_venta', 'lista_venta_2', 'lista_venta_3', 'lista_venta_4', 'lista_venta_5', 'list', 'foto1', 'provee'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "idarticulo, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->foto1_scfile_name, $dir_file, "foto1");
              if (trim($this->foto1_scfile_name) != $_test_file)
              {
                  $this->foto1_scfile_name = $_test_file;
                  $this->foto1 = $_test_file;
              }
              $_test_file = $this->fetchUniqueUploadName($this->ficha_scfile_name, $dir_file, "ficha");
              if (trim($this->ficha_scfile_name) != $_test_file)
              {
                  $this->ficha_scfile_name = $_test_file;
                  $this->ficha = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES ($this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, #$this->fecha#, $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, #$this->fecha_compra#, $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, EXTEND('$this->fecha', YEAR TO DAY), $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, EXTEND('$this->fecha_compra', YEAR TO DAY), $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion) VALUES (" . $NM_seq_auto . "$this->referencia_anter, '$this->codigo_bar', $this->kit_inventario, $this->estado, $this->grupo, $this->subgrupo, '$this->nombre', $this->nomautoman, $this->unidad, $this->marca, '$this->modelo', $this->garantia, $this->peso, $this->cantidad, '$this->cacteristicas', $this->centrocost, $this->ultimo_costo, '$this->pagina', '$this->parte_numero', $this->mejorprecio, $this->prov_mejor, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->prioritario, '$this->video', $this->catalogo, $this->tipo_articulo, $this->tipo_art_restaurante, $this->tipo_grup, $this->es_equivalente, $this->impuesto_consumo, '$this->talla', '$this->color', $this->aplica_conv, $this->conversion_id, '$this->ano_modelo', $this->tipo_atributo, $this->diametro_interno, $this->diametro_externo, $this->espesor, $this->largo, $this->opc_res, $this->menu_res, " . $this->Ini->date_delim . $this->fecha_compra . $this->Ini->date_delim1 . ", $this->art_module, $this->art_descontinuado, $this->categoria, $this->inc_valor, $this->inc_porcentaje, $this->sobretasa, $this->color_aux, $this->caracteristica_cotizacion)"; 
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
                              form_res_insumo_mob_pack_ajax_response();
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
                          form_res_insumo_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->idarticulo =  $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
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
                  $this->idarticulo = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->codigo_bar = $this->codigo_bar_before_qstr;
              $this->nombre = $this->nombre_before_qstr;
              $this->modelo = $this->modelo_before_qstr;
              $this->cacteristicas = $this->cacteristicas_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->parte_numero = $this->parte_numero_before_qstr;
              $this->video = $this->video_before_qstr;
              $this->talla = $this->talla_before_qstr;
              $this->color = $this->color_before_qstr;
              $this->ano_modelo = $this->ano_modelo_before_qstr;
              $this->comsumible = $this->comsumible_before_qstr;
              $this->detalles = $this->detalles_before_qstr;
              $this->detalles_comboo = $this->detalles_comboo_before_qstr;
              $this->list = $this->list_before_qstr;
              $this->lista_venta = $this->lista_venta_before_qstr;
              $this->lista_venta_2 = $this->lista_venta_2_before_qstr;
              $this->lista_venta_3 = $this->lista_venta_3_before_qstr;
              $this->lista_venta_4 = $this->lista_venta_4_before_qstr;
              $this->lista_venta_5 = $this->lista_venta_5_before_qstr;
              $this->provee = $this->provee_before_qstr;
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
                      include_once 'form_res_insumo_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_foto1));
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
                          $sMUDelete = "SELECT foto FROM fotos_articulo WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotos_articulo WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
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
                          $iFileSize      = $this->sc_file_size($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "foto1");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotos_articulo (" . $NM_cmp_auto . ", foto, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotos_articulo (foto, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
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
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
                  }

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "id_ficha";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_res_insumo_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_ficha));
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
                          $sMUDelete = "SELECT nombre FROM fichas_articulo WHERE id_ficha IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fichas_articulo WHERE id_ficha IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_res_insumo_mob_pack_ajax_response();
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
                          $iFileSize      = $this->sc_file_size($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2]);
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "ficha");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fichas_articulo (" . $NM_cmp_auto . ", nombre, id_articulo) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fichas_articulo (nombre, id_articulo) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->idarticulo . ")"; 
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
                                  form_res_insumo_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $_SESSION['nit_emp'];
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
                  }
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->codigo_bar = $this->codigo_bar_before_qstr;
              $this->nombre = $this->nombre_before_qstr;
              $this->modelo = $this->modelo_before_qstr;
              $this->cacteristicas = $this->cacteristicas_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->parte_numero = $this->parte_numero_before_qstr;
              $this->video = $this->video_before_qstr;
              $this->talla = $this->talla_before_qstr;
              $this->color = $this->color_before_qstr;
              $this->ano_modelo = $this->ano_modelo_before_qstr;
              $this->comsumible = $this->comsumible_before_qstr;
              $this->detalles = $this->detalles_before_qstr;
              $this->detalles_comboo = $this->detalles_comboo_before_qstr;
              $this->list = $this->list_before_qstr;
              $this->lista_venta = $this->lista_venta_before_qstr;
              $this->lista_venta_2 = $this->lista_venta_2_before_qstr;
              $this->lista_venta_3 = $this->lista_venta_3_before_qstr;
              $this->lista_venta_4 = $this->lista_venta_4_before_qstr;
              $this->lista_venta_5 = $this->lista_venta_5_before_qstr;
              $this->provee = $this->provee_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['enviar_a_ecommerce'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->idarticulo = substr($this->Db->qstr($this->idarticulo), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_maestro = " . $this->idarticulo . "";
              $this->form_res_detalle_consumible_mob->ini_controle();
              if ($this->form_res_detalle_consumible_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_producto = " . $this->idarticulo . "";
              $this->form_res_detalle_comerciales_1_mob->ini_controle();
              if ($this->form_res_detalle_comerciales_1_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_combo = " . $this->idarticulo . "";
              $this->form_res_detalle_combo_mob->ini_controle();
              if ($this->form_res_detalle_combo_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "idarticulo = " . $this->idarticulo . "";
              $this->form_lista_precios_x_art_mob->ini_controle();
              if ($this->form_lista_precios_x_art_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_articulo = " . $this->idarticulo . "";
              $this->form_lista_precios_venta_mob->ini_controle();
              if ($this->form_lista_precios_venta_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_articulo = " . $this->idarticulo . "";
              $this->form_lista_precios_venta_2_mob->ini_controle();
              if ($this->form_lista_precios_venta_2_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_articulo = " . $this->idarticulo . "";
              $this->form_lista_precios_venta_3_mob->ini_controle();
              if ($this->form_lista_precios_venta_3_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_articulo = " . $this->idarticulo . "";
              $this->form_lista_precios_venta_4_mob->ini_controle();
              if ($this->form_lista_precios_venta_4_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_articulo = " . $this->idarticulo . "";
              $this->form_lista_precios_venta_5_mob->ini_controle();
              if ($this->form_lista_precios_venta_5_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "codarticulo_interno = " . $this->idarticulo . "";
              $this->form_articuloprov_mob->ini_controle();
              if ($this->form_articuloprov_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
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
              $sMUDelete = "SELECT foto FROM fotos_articulo WHERE id_articulo = " . $this->idarticulo . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                  }
                   exit;
              }
              $sMUSubDir = "" . $_SESSION['nit_emp'];
              $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
              while (!$rs_mu->EOF)
              {
                  $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                  $rs_mu->MoveNext();
              }
              $rs_mu->Close();
              $sMUDelete = "DELETE FROM fotos_articulo WHERE id_articulo = " . $this->idarticulo . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
              $sMUDelete = "SELECT nombre FROM fichas_articulo WHERE id_articulo = " . $this->idarticulo . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                  }
                   exit;
              }
              $sMUSubDir = "" . $_SESSION['nit_emp'];
              $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
              while (!$rs_mu->EOF)
              {
                  $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                  $rs_mu->MoveNext();
              }
              $rs_mu->Close();
              $sMUDelete = "DELETE FROM fichas_articulo WHERE id_articulo = " . $this->idarticulo . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_res_insumo_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idarticulo = $this->idarticulo "); 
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
                          form_res_insumo_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_centrocost = $this->centrocost;
    $original_tipo_articulo = $this->tipo_articulo;
}
  $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro']='off';

 
      $nm_select = "select id from relacion_tcuenta_tmovimiento where movimiento=1  or movimiento=17 or movimiento=43 or movimiento=47"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dst = array();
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
                      $this->dst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dst = false;
          $this->dst_erro = $this->Db->ErrorMsg();
      } 
;
$contar_serv=count($this->dst );


switch($this->tipo_articulo ){
		
		case 3:
		
		$insert_table  = 'art_servicios_interfaz';      
		$insert_fields = array(   
			 'iden_articulo' => "'$this->idarticulo'",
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
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	if($contar_serv > 0)
		{
		
		for($v=0;$v<$contar_serv;$v++)
			{
				$refsinespacio=$this->dst[$v][0];
				
     $nm_select ="INSERT INTO `detalle_servicos_tmovimiento`(`id_master`, `servicio_art`) VALUES ($refsinespacio,							$this->idarticulo )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			}
		}

		break;
		
		case 4:
		
		$insert_table  = 'art_activosfijos_interfaz';      
		$insert_fields = array(   
			 'iden_articulo' => "'$this->idarticulo'",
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
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	if($contar_serv > 0)
		{
		
		for($v=0;$v<$contar_serv;$v++)
			{
				$refsinespacio=$this->dst[$v][0];
				
     $nm_select ="INSERT INTO `detalle_activosfijos_tmovimiento`(`id_master`, `servicio_art`) VALUES ($refsinespacio,							$this->idarticulo )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			}
		}

		break;
		
		}
 
      $nm_select = "select referencia_anter from articulo where idarticulo=$this->idarticulo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idarticulo != "")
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
$refsinespacio=$this->ds[0][0];

 
      $nm_select = "select (select nemonico from empresa_matriz),prefijo from empresa where codigoempresa=$this->centrocost "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscodigo = array();
     if ($this->centrocost != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscodigo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscodigo = false;
          $this->dscodigo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$cod=$this->dscodigo[0][0];
$pre=$this->dscodigo[0][1];

$codigo_bar_temp="$cod$pre$refsinespacio";


     $nm_select ="UPDATE articulo SET codigo_bar='$codigo_bar_temp' where idarticulo=$this->idarticulo "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_centrocost != $this->centrocost || (isset($bFlagRead_centrocost) && $bFlagRead_centrocost)))
    {
        $this->ajax_return_values_centrocost(true);
    }
    if (($original_tipo_articulo != $this->tipo_articulo || (isset($bFlagRead_tipo_articulo) && $bFlagRead_tipo_articulo)))
    {
        $this->ajax_return_values_tipo_articulo(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_tipo_articulo = $this->tipo_articulo;
}
  $movi_form = 1;


if($this->tipo_articulo ==3){

	for($i=0;$i<4;$i++){

		 
      $nm_select = "select id from relacion_tcuenta_tmovimiento where movimiento = $movi_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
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
                      $this->ds_serv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;	
		$contar_se=count($this->ds_serv );
		
		
		for($c=0;$c<$contar_se;$c++){

			$servic=$this->ds_serv[$c][0];

			 
      $nm_select = "select id from detalle_servicos_tmovimiento where  
			id_master =$servic and  servicio_art=$this->idarticulo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_det = array();
     if ($this->idarticulo != "")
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
                      $this->ds_det[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_det = false;
          $this->ds_det_erro = $this->Db->ErrorMsg();
      } 
     } 
;

			if(empty ($this->ds_det )){

				
     $nm_select ="INSERT INTO `detalle_servicos_tmovimiento`(id_master,`servicio_art`) VALUES 				($servic,$this->idarticulo )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

			}


		}



	}

}



if($this->tipo_articulo ==4){

	for($i=0;$i<4;$i++){

		 
      $nm_select = "select id from relacion_tcuenta_tmovimiento where movimiento = $movi_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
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
                      $this->ds_serv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;								$contar_se=count($this->ds_serv );
		
		
		for($c=0;$c<$contar_se;$c++){

			$servic=$this->ds_serv[$c][0];

			 
      $nm_select = "select id from detalle_activosfijos_tmovimiento where  
			id_master =$servic and  servicio_art=$this->idarticulo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_det = array();
     if ($this->idarticulo != "")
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
                      $this->ds_det[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_det = false;
          $this->ds_det_erro = $this->Db->ErrorMsg();
      } 
     } 
;

			if(empty ($this->ds_det )){

				
     $nm_select ="INSERT INTO `detalle_activosfijos_tmovimiento`(id_master,`servicio_art`) VALUES 				($servic,$this->idarticulo )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

			}


		}



	}

}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_tipo_articulo != $this->tipo_articulo || (isset($bFlagRead_tipo_articulo) && $bFlagRead_tipo_articulo)))
    {
        $this->ajax_return_values_tipo_articulo(true);
    }
}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['parms'] = "idarticulo?#?$this->idarticulo?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->idarticulo = null === $this->idarticulo ? null : substr($this->Db->qstr($this->idarticulo), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->idarticulo)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->idarticulo) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_res_insumo_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] = $qt_geral_reg_form_res_insumo_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->idarticulo))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "idarticulo < $this->idarticulo "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "idarticulo < $this->idarticulo "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "idarticulo < $this->idarticulo "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "idarticulo < $this->idarticulo "; 
              }
              else  
              {
                  $Key_Where = "idarticulo < $this->idarticulo "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_res_insumo_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] > $qt_geral_reg_form_res_insumo_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = $qt_geral_reg_form_res_insumo_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = $qt_geral_reg_form_res_insumo_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_res_insumo_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT idarticulo, referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, str_replace (convert(char(10),fecha_compra,102), '.', '-') + ' ' + convert(char(8),fecha_compra,20), art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT idarticulo, referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, convert(char(23),fecha,121), prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, convert(char(23),fecha_compra,121), art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT idarticulo, referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT idarticulo, referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, EXTEND(fecha, YEAR TO DAY), prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, EXTEND(fecha_compra, YEAR TO DAY), art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT idarticulo, referencia_anter, codigo_bar, kit_inventario, estado, grupo, subgrupo, nombre, nomautoman, unidad, marca, modelo, garantia, peso, cantidad, cacteristicas, centrocost, ultimo_costo, pagina, parte_numero, mejorprecio, prov_mejor, fecha, prioritario, video, catalogo, tipo_articulo, tipo_art_restaurante, tipo_grup, es_equivalente, impuesto_consumo, talla, color, aplica_conv, conversion_id, ano_modelo, tipo_atributo, diametro_interno, diametro_externo, espesor, largo, opc_res, menu_res, fecha_compra, art_module, art_descontinuado, categoria, inc_valor, inc_porcentaje, sobretasa, color_aux, caracteristica_cotizacion from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "idarticulo = $this->idarticulo"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "idarticulo = $this->idarticulo"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "idarticulo = $this->idarticulo"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "idarticulo = $this->idarticulo"; 
              }  
              else  
              {
                  $aWhere[] = "idarticulo = $this->idarticulo"; 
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
          $sc_order_by = "idarticulo";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['enviar_a_ecommerce'] = $this->nmgp_botoes['enviar_a_ecommerce'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['enviar_a_ecommerce'] = $this->nmgp_botoes['enviar_a_ecommerce'] = "off";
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
              $this->idarticulo = $rs->fields[0] ; 
              $this->nmgp_dados_select['idarticulo'] = $this->idarticulo;
              $this->referencia_anter = $rs->fields[1] ; 
              $this->nmgp_dados_select['referencia_anter'] = $this->referencia_anter;
              $this->codigo_bar = $rs->fields[2] ; 
              $this->nmgp_dados_select['codigo_bar'] = $this->codigo_bar;
              $this->kit_inventario = $rs->fields[3] ; 
              $this->nmgp_dados_select['kit_inventario'] = $this->kit_inventario;
              $this->estado = $rs->fields[4] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->grupo = $rs->fields[5] ; 
              $this->nmgp_dados_select['grupo'] = $this->grupo;
              $this->subgrupo = $rs->fields[6] ; 
              $this->nmgp_dados_select['subgrupo'] = $this->subgrupo;
              $this->nombre = $rs->fields[7] ; 
              $this->nmgp_dados_select['nombre'] = $this->nombre;
              $this->nomautoman = $rs->fields[8] ; 
              $this->nmgp_dados_select['nomautoman'] = $this->nomautoman;
              $this->unidad = $rs->fields[9] ; 
              $this->nmgp_dados_select['unidad'] = $this->unidad;
              $this->marca = $rs->fields[10] ; 
              $this->nmgp_dados_select['marca'] = $this->marca;
              $this->modelo = $rs->fields[11] ; 
              $this->nmgp_dados_select['modelo'] = $this->modelo;
              $this->garantia = $rs->fields[12] ; 
              $this->nmgp_dados_select['garantia'] = $this->garantia;
              $this->peso = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['peso'] = $this->peso;
              $this->cantidad = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['cantidad'] = $this->cantidad;
              $this->cacteristicas = $rs->fields[15] ; 
              $this->nmgp_dados_select['cacteristicas'] = $this->cacteristicas;
              $this->centrocost = $rs->fields[16] ; 
              $this->nmgp_dados_select['centrocost'] = $this->centrocost;
              $this->ultimo_costo = trim($rs->fields[17]) ; 
              $this->nmgp_dados_select['ultimo_costo'] = $this->ultimo_costo;
              $this->pagina = $rs->fields[18] ; 
              $this->nmgp_dados_select['pagina'] = $this->pagina;
              $this->parte_numero = $rs->fields[19] ; 
              $this->nmgp_dados_select['parte_numero'] = $this->parte_numero;
              $this->mejorprecio = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['mejorprecio'] = $this->mejorprecio;
              $this->prov_mejor = $rs->fields[21] ; 
              $this->nmgp_dados_select['prov_mejor'] = $this->prov_mejor;
              $this->fecha = $rs->fields[22] ; 
              $this->nmgp_dados_select['fecha'] = $this->fecha;
              $this->prioritario = $rs->fields[23] ; 
              $this->nmgp_dados_select['prioritario'] = $this->prioritario;
              $this->video = $rs->fields[24] ; 
              $this->nmgp_dados_select['video'] = $this->video;
              $this->catalogo = $rs->fields[25] ; 
              $this->nmgp_dados_select['catalogo'] = $this->catalogo;
              $this->tipo_articulo = $rs->fields[26] ; 
              $this->nmgp_dados_select['tipo_articulo'] = $this->tipo_articulo;
              $this->tipo_art_restaurante = $rs->fields[27] ; 
              $this->nmgp_dados_select['tipo_art_restaurante'] = $this->tipo_art_restaurante;
              $this->tipo_grup = $rs->fields[28] ; 
              $this->nmgp_dados_select['tipo_grup'] = $this->tipo_grup;
              $this->es_equivalente = $rs->fields[29] ; 
              $this->nmgp_dados_select['es_equivalente'] = $this->es_equivalente;
              $this->impuesto_consumo = trim($rs->fields[30]) ; 
              $this->nmgp_dados_select['impuesto_consumo'] = $this->impuesto_consumo;
              $this->talla = $rs->fields[31] ; 
              $this->nmgp_dados_select['talla'] = $this->talla;
              $this->color = $rs->fields[32] ; 
              $this->nmgp_dados_select['color'] = $this->color;
              $this->aplica_conv = $rs->fields[33] ; 
              $this->nmgp_dados_select['aplica_conv'] = $this->aplica_conv;
              $this->conversion_id = $rs->fields[34] ; 
              $this->nmgp_dados_select['conversion_id'] = $this->conversion_id;
              $this->ano_modelo = $rs->fields[35] ; 
              $this->nmgp_dados_select['ano_modelo'] = $this->ano_modelo;
              $this->tipo_atributo = $rs->fields[36] ; 
              $this->nmgp_dados_select['tipo_atributo'] = $this->tipo_atributo;
              $this->diametro_interno = trim($rs->fields[37]) ; 
              $this->nmgp_dados_select['diametro_interno'] = $this->diametro_interno;
              $this->diametro_externo = trim($rs->fields[38]) ; 
              $this->nmgp_dados_select['diametro_externo'] = $this->diametro_externo;
              $this->espesor = trim($rs->fields[39]) ; 
              $this->nmgp_dados_select['espesor'] = $this->espesor;
              $this->largo = trim($rs->fields[40]) ; 
              $this->nmgp_dados_select['largo'] = $this->largo;
              $this->opc_res = $rs->fields[41] ; 
              $this->nmgp_dados_select['opc_res'] = $this->opc_res;
              $this->menu_res = $rs->fields[42] ; 
              $this->nmgp_dados_select['menu_res'] = $this->menu_res;
              $this->fecha_compra = $rs->fields[43] ; 
              $this->nmgp_dados_select['fecha_compra'] = $this->fecha_compra;
              $this->art_module = $rs->fields[44] ; 
              $this->nmgp_dados_select['art_module'] = $this->art_module;
              $this->art_descontinuado = $rs->fields[45] ; 
              $this->nmgp_dados_select['art_descontinuado'] = $this->art_descontinuado;
              $this->categoria = $rs->fields[46] ; 
              $this->nmgp_dados_select['categoria'] = $this->categoria;
              $this->inc_valor = $rs->fields[47] ; 
              $this->nmgp_dados_select['inc_valor'] = $this->inc_valor;
              $this->inc_porcentaje = $rs->fields[48] ; 
              $this->nmgp_dados_select['inc_porcentaje'] = $this->inc_porcentaje;
              $this->sobretasa = $rs->fields[49] ; 
              $this->nmgp_dados_select['sobretasa'] = $this->sobretasa;
              $this->color_aux = $rs->fields[50] ; 
              $this->nmgp_dados_select['color_aux'] = $this->color_aux;
              $this->caracteristica_cotizacion = $rs->fields[51] ; 
              $this->nmgp_dados_select['caracteristica_cotizacion'] = $this->caracteristica_cotizacion;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->idarticulo = (string)$this->idarticulo; 
              $this->referencia_anter = (string)$this->referencia_anter; 
              $this->kit_inventario = (string)$this->kit_inventario; 
              $this->estado = (string)$this->estado; 
              $this->grupo = (string)$this->grupo; 
              $this->subgrupo = (string)$this->subgrupo; 
              $this->nomautoman = (string)$this->nomautoman; 
              $this->unidad = (string)$this->unidad; 
              $this->marca = (string)$this->marca; 
              $this->garantia = (string)$this->garantia; 
              $this->peso = (strpos(strtolower($this->peso), "e")) ? (float)$this->peso : $this->peso; 
              $this->peso = (string)$this->peso; 
              $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
              $this->cantidad = (string)$this->cantidad; 
              $this->centrocost = (string)$this->centrocost; 
              $this->ultimo_costo = (strpos(strtolower($this->ultimo_costo), "e")) ? (float)$this->ultimo_costo : $this->ultimo_costo; 
              $this->ultimo_costo = (string)$this->ultimo_costo; 
              $this->mejorprecio = (strpos(strtolower($this->mejorprecio), "e")) ? (float)$this->mejorprecio : $this->mejorprecio; 
              $this->mejorprecio = (string)$this->mejorprecio; 
              $this->prov_mejor = (string)$this->prov_mejor; 
              $this->prioritario = (string)$this->prioritario; 
              $this->catalogo = (string)$this->catalogo; 
              $this->tipo_articulo = (string)$this->tipo_articulo; 
              $this->tipo_art_restaurante = (string)$this->tipo_art_restaurante; 
              $this->tipo_grup = (string)$this->tipo_grup; 
              $this->es_equivalente = (string)$this->es_equivalente; 
              $this->impuesto_consumo = (strpos(strtolower($this->impuesto_consumo), "e")) ? (float)$this->impuesto_consumo : $this->impuesto_consumo; 
              $this->impuesto_consumo = (string)$this->impuesto_consumo; 
              $this->aplica_conv = (string)$this->aplica_conv; 
              $this->conversion_id = (string)$this->conversion_id; 
              $this->tipo_atributo = (string)$this->tipo_atributo; 
              $this->diametro_interno = (strpos(strtolower($this->diametro_interno), "e")) ? (float)$this->diametro_interno : $this->diametro_interno; 
              $this->diametro_interno = (string)$this->diametro_interno; 
              $this->diametro_externo = (strpos(strtolower($this->diametro_externo), "e")) ? (float)$this->diametro_externo : $this->diametro_externo; 
              $this->diametro_externo = (string)$this->diametro_externo; 
              $this->espesor = (strpos(strtolower($this->espesor), "e")) ? (float)$this->espesor : $this->espesor; 
              $this->espesor = (string)$this->espesor; 
              $this->largo = (strpos(strtolower($this->largo), "e")) ? (float)$this->largo : $this->largo; 
              $this->largo = (string)$this->largo; 
              $this->opc_res = (string)$this->opc_res; 
              $this->menu_res = (string)$this->menu_res; 
              $this->art_module = (string)$this->art_module; 
              $this->art_descontinuado = (string)$this->art_descontinuado; 
              $this->categoria = (string)$this->categoria; 
              $this->inc_valor = (string)$this->inc_valor; 
              $this->inc_porcentaje = (string)$this->inc_porcentaje; 
              $this->sobretasa = (string)$this->sobretasa; 
              $this->color_aux = (string)$this->color_aux; 
              $this->caracteristica_cotizacion = (string)$this->caracteristica_cotizacion; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['parms'] = "idarticulo?#?$this->idarticulo?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sub_dir'][1]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] < $qt_geral_reg_form_res_insumo_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao']   = '';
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
              $this->idarticulo = "";  
              $this->nmgp_dados_form["idarticulo"] = $this->idarticulo;
              $this->referencia_anter = "";  
              $this->nmgp_dados_form["referencia_anter"] = $this->referencia_anter;
              $this->codigo_bar = "";  
              $this->nmgp_dados_form["codigo_bar"] = $this->codigo_bar;
              $this->kit_inventario = "";  
              $this->nmgp_dados_form["kit_inventario"] = $this->kit_inventario;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->grupo = "";  
              $this->nmgp_dados_form["grupo"] = $this->grupo;
              $this->subgrupo = "";  
              $this->nmgp_dados_form["subgrupo"] = $this->subgrupo;
              $this->nombre = "";  
              $this->nmgp_dados_form["nombre"] = $this->nombre;
              $this->nomautoman = "";  
              $this->nmgp_dados_form["nomautoman"] = $this->nomautoman;
              $this->unidad = "";  
              $this->nmgp_dados_form["unidad"] = $this->unidad;
              $this->marca = "";  
              $this->nmgp_dados_form["marca"] = $this->marca;
              $this->modelo = "";  
              $this->nmgp_dados_form["modelo"] = $this->modelo;
              $this->garantia = "";  
              $this->nmgp_dados_form["garantia"] = $this->garantia;
              $this->peso = "";  
              $this->nmgp_dados_form["peso"] = $this->peso;
              $this->cantidad = "";  
              $this->nmgp_dados_form["cantidad"] = $this->cantidad;
              $this->cacteristicas = "";  
              $this->nmgp_dados_form["cacteristicas"] = $this->cacteristicas;
              $this->centrocost = "";  
              $this->nmgp_dados_form["centrocost"] = $this->centrocost;
              $this->ultimo_costo = "";  
              $this->nmgp_dados_form["ultimo_costo"] = $this->ultimo_costo;
              $this->pagina = "";  
              $this->nmgp_dados_form["pagina"] = $this->pagina;
              $this->parte_numero = "";  
              $this->nmgp_dados_form["parte_numero"] = $this->parte_numero;
              $this->mejorprecio = "";  
              $this->nmgp_dados_form["mejorprecio"] = $this->mejorprecio;
              $this->prov_mejor = "";  
              $this->nmgp_dados_form["prov_mejor"] = $this->prov_mejor;
              $this->fecha =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha"] = $this->fecha;
              $this->prioritario = "";  
              $this->nmgp_dados_form["prioritario"] = $this->prioritario;
              $this->video = "";  
              $this->nmgp_dados_form["video"] = $this->video;
              $this->catalogo = "";  
              $this->nmgp_dados_form["catalogo"] = $this->catalogo;
              $this->tipo_articulo = "";  
              $this->nmgp_dados_form["tipo_articulo"] = $this->tipo_articulo;
              $this->tipo_art_restaurante = "";  
              $this->nmgp_dados_form["tipo_art_restaurante"] = $this->tipo_art_restaurante;
              $this->tipo_grup = "";  
              $this->nmgp_dados_form["tipo_grup"] = $this->tipo_grup;
              $this->es_equivalente = "";  
              $this->nmgp_dados_form["es_equivalente"] = $this->es_equivalente;
              $this->impuesto_consumo = "";  
              $this->nmgp_dados_form["impuesto_consumo"] = $this->impuesto_consumo;
              $this->talla = "";  
              $this->nmgp_dados_form["talla"] = $this->talla;
              $this->color = "";  
              $this->nmgp_dados_form["color"] = $this->color;
              $this->aplica_conv = "";  
              $this->nmgp_dados_form["aplica_conv"] = $this->aplica_conv;
              $this->conversion_id = "";  
              $this->nmgp_dados_form["conversion_id"] = $this->conversion_id;
              $this->ano_modelo = "";  
              $this->nmgp_dados_form["ano_modelo"] = $this->ano_modelo;
              $this->tipo_atributo = "";  
              $this->nmgp_dados_form["tipo_atributo"] = $this->tipo_atributo;
              $this->diametro_interno = "";  
              $this->nmgp_dados_form["diametro_interno"] = $this->diametro_interno;
              $this->diametro_externo = "";  
              $this->nmgp_dados_form["diametro_externo"] = $this->diametro_externo;
              $this->espesor = "";  
              $this->nmgp_dados_form["espesor"] = $this->espesor;
              $this->largo = "";  
              $this->nmgp_dados_form["largo"] = $this->largo;
              $this->opc_res = "";  
              $this->nmgp_dados_form["opc_res"] = $this->opc_res;
              $this->menu_res = "";  
              $this->nmgp_dados_form["menu_res"] = $this->menu_res;
              $this->fecha_compra = "";  
              $this->fecha_compra_hora = "" ;  
              $this->nmgp_dados_form["fecha_compra"] = $this->fecha_compra;
              $this->art_module = "";  
              $this->nmgp_dados_form["art_module"] = $this->art_module;
              $this->art_descontinuado = "";  
              $this->nmgp_dados_form["art_descontinuado"] = $this->art_descontinuado;
              $this->categoria = "";  
              $this->nmgp_dados_form["categoria"] = $this->categoria;
              $this->inc_valor = "";  
              $this->nmgp_dados_form["inc_valor"] = $this->inc_valor;
              $this->inc_porcentaje = "";  
              $this->nmgp_dados_form["inc_porcentaje"] = $this->inc_porcentaje;
              $this->sobretasa = "";  
              $this->nmgp_dados_form["sobretasa"] = $this->sobretasa;
              $this->color_aux = "";  
              $this->nmgp_dados_form["color_aux"] = $this->color_aux;
              $this->caracteristica_cotizacion = "";  
              $this->nmgp_dados_form["caracteristica_cotizacion"] = $this->caracteristica_cotizacion;
              $this->comsumible = "";  
              $this->nmgp_dados_form["comsumible"] = $this->comsumible;
              $this->detalles = "";  
              $this->nmgp_dados_form["detalles"] = $this->detalles;
              $this->detalles_comboo = "";  
              $this->nmgp_dados_form["detalles_comboo"] = $this->detalles_comboo;
              $this->ficha = "";  
              $this->nmgp_dados_form["ficha"] = $this->ficha;
              $this->foto1 = "";  
              $this->nmgp_dados_form["foto1"] = $this->foto1;
              $this->list = "";  
              $this->nmgp_dados_form["list"] = $this->list;
              $this->lista_venta = "";  
              $this->nmgp_dados_form["lista_venta"] = $this->lista_venta;
              $this->lista_venta_2 = "";  
              $this->nmgp_dados_form["lista_venta_2"] = $this->lista_venta_2;
              $this->lista_venta_3 = "";  
              $this->nmgp_dados_form["lista_venta_3"] = $this->lista_venta_3;
              $this->lista_venta_4 = "";  
              $this->nmgp_dados_form["lista_venta_4"] = $this->lista_venta_4;
              $this->lista_venta_5 = "";  
              $this->nmgp_dados_form["lista_venta_5"] = $this->lista_venta_5;
              $this->provee = "";  
              $this->nmgp_dados_form["provee"] = $this->provee;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_consumible_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_combo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_comerciales_1_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_mob']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_2_mob']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_3_mob']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_4_mob']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_5_mob']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_x_art_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_articuloprov_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo < $this->idarticulo" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->idarticulo = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " where idarticulo > $this->idarticulo" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->idarticulo = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter']))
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
     $this->idarticulo = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idarticulo) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->idarticulo = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['idarticulo'] =  $this->idarticulo;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dados_select'];
           $this->SC_log_arr['fields']['referencia_anter']['0'] =  $nmgp_dados_select['referencia_anter'];
           $this->SC_log_arr['fields']['codigo_bar']['0'] =  $nmgp_dados_select['codigo_bar'];
           $this->SC_log_arr['fields']['kit_inventario']['0'] =  $nmgp_dados_select['kit_inventario'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['grupo']['0'] =  $nmgp_dados_select['grupo'];
           $this->SC_log_arr['fields']['subgrupo']['0'] =  $nmgp_dados_select['subgrupo'];
           $this->SC_log_arr['fields']['nombre']['0'] =  $nmgp_dados_select['nombre'];
           $this->SC_log_arr['fields']['nomautoman']['0'] =  $nmgp_dados_select['nomautoman'];
           $this->SC_log_arr['fields']['unidad']['0'] =  $nmgp_dados_select['unidad'];
           $this->SC_log_arr['fields']['marca']['0'] =  $nmgp_dados_select['marca'];
           $this->SC_log_arr['fields']['modelo']['0'] =  $nmgp_dados_select['modelo'];
           $this->SC_log_arr['fields']['garantia']['0'] =  $nmgp_dados_select['garantia'];
           $this->SC_log_arr['fields']['peso']['0'] =  $nmgp_dados_select['peso'];
           $this->SC_log_arr['fields']['cantidad']['0'] =  $nmgp_dados_select['cantidad'];
           $this->SC_log_arr['fields']['cacteristicas']['0'] =  $nmgp_dados_select['cacteristicas'];
           $this->SC_log_arr['fields']['centrocost']['0'] =  $nmgp_dados_select['centrocost'];
           $this->SC_log_arr['fields']['ultimo_costo']['0'] =  $nmgp_dados_select['ultimo_costo'];
           $this->SC_log_arr['fields']['pagina']['0'] =  $nmgp_dados_select['pagina'];
           $this->SC_log_arr['fields']['parte_numero']['0'] =  $nmgp_dados_select['parte_numero'];
           $this->SC_log_arr['fields']['mejorprecio']['0'] =  $nmgp_dados_select['mejorprecio'];
           $this->SC_log_arr['fields']['prov_mejor']['0'] =  $nmgp_dados_select['prov_mejor'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha'];
           $this->SC_log_arr['fields']['prioritario']['0'] =  $nmgp_dados_select['prioritario'];
           $this->SC_log_arr['fields']['video']['0'] =  $nmgp_dados_select['video'];
           $this->SC_log_arr['fields']['catalogo']['0'] =  $nmgp_dados_select['catalogo'];
           $this->SC_log_arr['fields']['tipo_articulo']['0'] =  $nmgp_dados_select['tipo_articulo'];
           $this->SC_log_arr['fields']['tipo_art_restaurante']['0'] =  $nmgp_dados_select['tipo_art_restaurante'];
           $this->SC_log_arr['fields']['tipo_grup']['0'] =  $nmgp_dados_select['tipo_grup'];
           $this->SC_log_arr['fields']['es_equivalente']['0'] =  $nmgp_dados_select['es_equivalente'];
           $this->SC_log_arr['fields']['impuesto_consumo']['0'] =  $nmgp_dados_select['impuesto_consumo'];
           $this->SC_log_arr['fields']['talla']['0'] =  $nmgp_dados_select['talla'];
           $this->SC_log_arr['fields']['color']['0'] =  $nmgp_dados_select['color'];
           $this->SC_log_arr['fields']['aplica_conv']['0'] =  $nmgp_dados_select['aplica_conv'];
           $this->SC_log_arr['fields']['conversion_id']['0'] =  $nmgp_dados_select['conversion_id'];
           $this->SC_log_arr['fields']['ano_modelo']['0'] =  $nmgp_dados_select['ano_modelo'];
           $this->SC_log_arr['fields']['tipo_atributo']['0'] =  $nmgp_dados_select['tipo_atributo'];
           $this->SC_log_arr['fields']['diametro_interno']['0'] =  $nmgp_dados_select['diametro_interno'];
           $this->SC_log_arr['fields']['diametro_externo']['0'] =  $nmgp_dados_select['diametro_externo'];
           $this->SC_log_arr['fields']['espesor']['0'] =  $nmgp_dados_select['espesor'];
           $this->SC_log_arr['fields']['largo']['0'] =  $nmgp_dados_select['largo'];
           $this->SC_log_arr['fields']['opc_res']['0'] =  $nmgp_dados_select['opc_res'];
           $this->SC_log_arr['fields']['menu_res']['0'] =  $nmgp_dados_select['menu_res'];
           $this->SC_log_arr['fields']['fecha_compra']['0'] =  $nmgp_dados_select['fecha_compra'];
           $this->SC_log_arr['fields']['art_module']['0'] =  $nmgp_dados_select['art_module'];
           $this->SC_log_arr['fields']['art_descontinuado']['0'] =  $nmgp_dados_select['art_descontinuado'];
           $this->SC_log_arr['fields']['categoria']['0'] =  $nmgp_dados_select['categoria'];
           $this->SC_log_arr['fields']['inc_valor']['0'] =  $nmgp_dados_select['inc_valor'];
           $this->SC_log_arr['fields']['inc_porcentaje']['0'] =  $nmgp_dados_select['inc_porcentaje'];
           $this->SC_log_arr['fields']['sobretasa']['0'] =  $nmgp_dados_select['sobretasa'];
           $this->SC_log_arr['fields']['color_aux']['0'] =  $nmgp_dados_select['color_aux'];
           $this->SC_log_arr['fields']['caracteristica_cotizacion']['0'] =  $nmgp_dados_select['caracteristica_cotizacion'];
           $this->SC_log_arr['fields']['comsumible']['0'] =  $nmgp_dados_select['comsumible'];
           $this->SC_log_arr['fields']['detalles']['0'] =  $nmgp_dados_select['detalles'];
           $this->SC_log_arr['fields']['detalles_comboo']['0'] =  $nmgp_dados_select['detalles_comboo'];
           $this->SC_log_arr['fields']['list']['0'] =  $nmgp_dados_select['list'];
           $this->SC_log_arr['fields']['lista_venta']['0'] =  $nmgp_dados_select['lista_venta'];
           $this->SC_log_arr['fields']['lista_venta_2']['0'] =  $nmgp_dados_select['lista_venta_2'];
           $this->SC_log_arr['fields']['lista_venta_3']['0'] =  $nmgp_dados_select['lista_venta_3'];
           $this->SC_log_arr['fields']['lista_venta_4']['0'] =  $nmgp_dados_select['lista_venta_4'];
           $this->SC_log_arr['fields']['lista_venta_5']['0'] =  $nmgp_dados_select['lista_venta_5'];
           $this->SC_log_arr['fields']['provee']['0'] =  $nmgp_dados_select['provee'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['referencia_anter']['1'] =  $this->referencia_anter;
       $this->SC_log_arr['fields']['codigo_bar']['1'] =  $this->codigo_bar;
       $this->SC_log_arr['fields']['kit_inventario']['1'] =  $this->kit_inventario;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['grupo']['1'] =  $this->grupo;
       $this->SC_log_arr['fields']['subgrupo']['1'] =  $this->subgrupo;
       $this->SC_log_arr['fields']['nombre']['1'] =  $this->nombre;
       $this->SC_log_arr['fields']['nomautoman']['1'] =  $this->nomautoman;
       $this->SC_log_arr['fields']['unidad']['1'] =  $this->unidad;
       $this->SC_log_arr['fields']['marca']['1'] =  $this->marca;
       $this->SC_log_arr['fields']['modelo']['1'] =  $this->modelo;
       $this->SC_log_arr['fields']['garantia']['1'] =  $this->garantia;
       $this->SC_log_arr['fields']['peso']['1'] =  $this->peso;
       $this->SC_log_arr['fields']['cantidad']['1'] =  $this->cantidad;
       $this->SC_log_arr['fields']['cacteristicas']['1'] =  $this->cacteristicas;
       $this->SC_log_arr['fields']['centrocost']['1'] =  $this->centrocost;
       $this->SC_log_arr['fields']['ultimo_costo']['1'] =  $this->ultimo_costo;
       $this->SC_log_arr['fields']['pagina']['1'] =  $this->pagina;
       $this->SC_log_arr['fields']['parte_numero']['1'] =  $this->parte_numero;
       $this->SC_log_arr['fields']['mejorprecio']['1'] =  $this->mejorprecio;
       $this->SC_log_arr['fields']['prov_mejor']['1'] =  $this->prov_mejor;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha;
       $this->SC_log_arr['fields']['prioritario']['1'] =  $this->prioritario;
       $this->SC_log_arr['fields']['video']['1'] =  $this->video;
       $this->SC_log_arr['fields']['catalogo']['1'] =  $this->catalogo;
       $this->SC_log_arr['fields']['tipo_articulo']['1'] =  $this->tipo_articulo;
       $this->SC_log_arr['fields']['tipo_art_restaurante']['1'] =  $this->tipo_art_restaurante;
       $this->SC_log_arr['fields']['tipo_grup']['1'] =  $this->tipo_grup;
       $this->SC_log_arr['fields']['es_equivalente']['1'] =  $this->es_equivalente;
       $this->SC_log_arr['fields']['impuesto_consumo']['1'] =  $this->impuesto_consumo;
       $this->SC_log_arr['fields']['talla']['1'] =  $this->talla;
       $this->SC_log_arr['fields']['color']['1'] =  $this->color;
       $this->SC_log_arr['fields']['aplica_conv']['1'] =  $this->aplica_conv;
       $this->SC_log_arr['fields']['conversion_id']['1'] =  $this->conversion_id;
       $this->SC_log_arr['fields']['ano_modelo']['1'] =  $this->ano_modelo;
       $this->SC_log_arr['fields']['tipo_atributo']['1'] =  $this->tipo_atributo;
       $this->SC_log_arr['fields']['diametro_interno']['1'] =  $this->diametro_interno;
       $this->SC_log_arr['fields']['diametro_externo']['1'] =  $this->diametro_externo;
       $this->SC_log_arr['fields']['espesor']['1'] =  $this->espesor;
       $this->SC_log_arr['fields']['largo']['1'] =  $this->largo;
       $this->SC_log_arr['fields']['opc_res']['1'] =  $this->opc_res;
       $this->SC_log_arr['fields']['menu_res']['1'] =  $this->menu_res;
       $this->SC_log_arr['fields']['fecha_compra']['1'] =  $this->fecha_compra;
       $this->SC_log_arr['fields']['art_module']['1'] =  $this->art_module;
       $this->SC_log_arr['fields']['art_descontinuado']['1'] =  $this->art_descontinuado;
       $this->SC_log_arr['fields']['categoria']['1'] =  $this->categoria;
       $this->SC_log_arr['fields']['inc_valor']['1'] =  $this->inc_valor;
       $this->SC_log_arr['fields']['inc_porcentaje']['1'] =  $this->inc_porcentaje;
       $this->SC_log_arr['fields']['sobretasa']['1'] =  $this->sobretasa;
       $this->SC_log_arr['fields']['color_aux']['1'] =  $this->color_aux;
       $this->SC_log_arr['fields']['caracteristica_cotizacion']['1'] =  $this->caracteristica_cotizacion;
       $this->SC_log_arr['fields']['comsumible']['1'] =  $this->comsumible;
       $this->SC_log_arr['fields']['detalles']['1'] =  $this->detalles;
       $this->SC_log_arr['fields']['detalles_comboo']['1'] =  $this->detalles_comboo;
       $this->SC_log_arr['fields']['list']['1'] =  $this->list;
       $this->SC_log_arr['fields']['lista_venta']['1'] =  $this->lista_venta;
       $this->SC_log_arr['fields']['lista_venta_2']['1'] =  $this->lista_venta_2;
       $this->SC_log_arr['fields']['lista_venta_3']['1'] =  $this->lista_venta_3;
       $this->SC_log_arr['fields']['lista_venta_4']['1'] =  $this->lista_venta_4;
       $this->SC_log_arr['fields']['lista_venta_5']['1'] =  $this->lista_venta_5;
       $this->SC_log_arr['fields']['provee']['1'] =  $this->provee;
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
       $Log_labels['referencia_anter'] =  "Referencia";
       $Log_labels['codigo_bar'] =  "Codigo Barra";
       $Log_labels['kit_inventario'] =  "Kit Inventario";
       $Log_labels['estado'] =  "";
       $Log_labels['grupo'] =  "Grupo Contable";
       $Log_labels['subgrupo'] =  "Subcategoría";
       $Log_labels['nombre'] =  "Nombre";
       $Log_labels['nomautoman'] =  "Creacion del nombre";
       $Log_labels['unidad'] =  "Unidad";
       $Log_labels['marca'] =  "Marca";
       $Log_labels['modelo'] =  "Modelo";
       $Log_labels['garantia'] =  "Garantía (Meses)";
       $Log_labels['peso'] =  "Peso (Gramos)";
       $Log_labels['cantidad'] =  "Cantidad Existente";
       $Log_labels['cacteristicas'] =  "";
       $Log_labels['centrocost'] =  "Centrocost";
       $Log_labels['ultimo_costo'] =  "Ultimo Costo";
       $Log_labels['pagina'] =  "Pagina";
       $Log_labels['parte_numero'] =  "Parte Numero";
       $Log_labels['mejorprecio'] =  "Mejorprecio";
       $Log_labels['prov_mejor'] =  "Prov Mejor";
       $Log_labels['fecha'] =  "Fecha Ingreso";
       $Log_labels['prioritario'] =  "Clasificacion";
       $Log_labels['video'] =  "¿Producto en E-Commerce?";
       $Log_labels['catalogo'] =  "¿Incluir en E-commerce?";
       $Log_labels['tipo_articulo'] =  "Tipo Producto";
       $Log_labels['tipo_art_restaurante'] =  "Tipo Restaurante";
       $Log_labels['tipo_grup'] =  "Tipo Grupo";
       $Log_labels['es_equivalente'] =  "Es Equivalente";
       $Log_labels['impuesto_consumo'] =  "Impuesto Consumo";
       $Log_labels['talla'] =  "Talla";
       $Log_labels['color'] =  "Color";
       $Log_labels['aplica_conv'] =  "Aplica Conv";
       $Log_labels['conversion_id'] =  "Conversion Id";
       $Log_labels['ano_modelo'] =  "Ano Modelo";
       $Log_labels['tipo_atributo'] =  "Tipo Atributo";
       $Log_labels['diametro_interno'] =  "Diametro Interno";
       $Log_labels['diametro_externo'] =  "Diametro Externo";
       $Log_labels['espesor'] =  "Espesor";
       $Log_labels['largo'] =  "Largo";
       $Log_labels['opc_res'] =  "Producto Especial";
       $Log_labels['menu_res'] =  "Categoria Menu";
       $Log_labels['fecha_compra'] =  "Fecha Compra";
       $Log_labels['art_module'] =  "Art Module";
       $Log_labels['art_descontinuado'] =  "Art Descontinuado";
       $Log_labels['categoria'] =  "Categoría";
       $Log_labels['inc_valor'] =  "Valor INC ( $ )";
       $Log_labels['inc_porcentaje'] =  "INC (%)";
       $Log_labels['sobretasa'] =  "Vr. Otros imp.";
       $Log_labels['color_aux'] =  "Color Aux";
       $Log_labels['caracteristica_cotizacion'] =  "Caracteristica Cotizacion";
       $Log_labels['comsumible'] =  "";
       $Log_labels['detalles'] =  "";
       $Log_labels['detalles_comboo'] =  "";
       $Log_labels['list'] =  "";
       $Log_labels['lista_venta'] =  "";
       $Log_labels['lista_venta_2'] =  "";
       $Log_labels['lista_venta_3'] =  "";
       $Log_labels['lista_venta_4'] =  "";
       $Log_labels['lista_venta_5'] =  "";
       $Log_labels['provee'] =  "";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['record_state'][$sc_seq_vert]['buttons']['update'];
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
function actualizar_etiquetas($sub, $art_et)
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select id_etiquetasf,orden from etiquetasf where idsub=$sub order by orden"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

$contar = count($this->ds );

if(!empty($this->ds ))
	{
		for($s=0;$s<$contar;$s++)
			{
				$id_et=$this->ds[$s][0];
			    $_ord=$this->ds[$s][1]; 
				 
      $nm_select = "select * from etiquetas where id_arti=$this->idarticulo  and etiquetaf=$id_et"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
     if ($this->idarticulo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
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
			
				if(empty($this->ds1 ))
					{
						$insert_table  = 'etiquetas';      
						$insert_fields = array(   
     					'id_arti' => "'$art_et'",
     					'etiquetaf' => "'$id_et'",
						'subgrupo' => "'$sub'",
						'orden' => "'$_ord'",	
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
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
					}
			}
	}
				
$this->nombre_articulo_etiqueta();
$this->eliminar_etiquetas($sub,$art_et);
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function eliminar_etiquetas($sub, $art_et)
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  

     $nm_select ="DELETE FROM etiquetas WHERE id_arti=$art_et and subgrupo<>$sub"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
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
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('form_articulo') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function insertar_etiquetas($art, $sub)
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select id_etiquetasf,orden from etiquetasf where idsub=$sub order by orden"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
$contar=count($this->ds );

if(!empty($this->ds ))
	{
		for($s=0;$s<$contar;$s++)
			{
				$etique=$this->ds[$s][0];
			    $_ord=$this->ds[$s][1];
				$insert_table  = 'etiquetas';      
				$insert_fields = array(   
     			'id_arti' => "'$art'",
     			'etiquetaf' => "'$etique'",
				'subgrupo' => "'$sub'",
				'orden' => "'$_ord'",	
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
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			}
	
	}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function nomautoman_onClick()
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  

if ($this->nomautoman ==2)
	{
	$this->sc_ajax_javascript('nm_field_disabled', array("nombre=disabled", ""));
;
    }
if ($this->nomautoman ==1)
	{
	$this->sc_ajax_javascript('nm_field_disabled', array("nombre=", ""));
;
	}

$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'nomautoman';
form_res_insumo_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function nombre_articulo_etiqueta()
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro']='off';

if ($this->nomautoman ==2)
	{

		 
      $nm_select = "select nombre from articulo  where idarticulo=$this->idarticulo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
     if ($this->idarticulo != "")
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
		$nom=$this->ds1[0][0];
		$pos = strpos($nom, '(');
		
		if ($pos !== false) 
			{
				$rest = substr($nom, 0, $pos); 
			}
		else
			{
				$rest=$nom;
			}
		$nom_1="";

		 
      $nm_select = "select * from etiquetas where id_arti=$this->idarticulo  order by etiquetaf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idarticulo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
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

		$contar=count($this->ds );

if(!empty($this->ds ))
	{
		for($s=0;$s<$contar;$s++)
			{
				$atri=$this->ds[$s][3];
			    $atrm=$this->ds[$s][4];
			    $afec=$this->ds[$s][5];
				 
      $nm_select = "select descripcion from atributos_etiquetas where id_atributo=$atri"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsatri = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsatri[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsatri = false;
          $this->dsatri_erro = $this->Db->ErrorMsg();
      } 
;
				$nom_acum=$this->dsatri[0][0];
				if($afec==1)
					{
					
						$nom_1="$nom_1($nom_acum$atrm)";
					}
				else
					{
						$nom_1=$nom_1;
					}
			
			}
				
				$finalnom="$rest$nom_1";
											
				$update_table  = 'articulo';      
				$update_where  = "idarticulo = '$this->idarticulo'"; 
				$update_fields = array(   
     			"nombre = '$finalnom'",
      );

			$update_sql = 'UPDATE ' . $update_table
   		 	. ' SET '   . implode(', ', $update_fields)
			. ' WHERE ' . $update_where;
			
     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
			$this->nombre =$finalnom;
		
	}
	
	}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function tipo_art_restaurante_onClick()
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
$original_tipo_art_restaurante = $this->tipo_art_restaurante;
$original_grupo = $this->grupo;
$original_subgrupo = $this->subgrupo;
$original_estado = $this->estado;
$original_prioritario = $this->prioritario;
$original_unidad = $this->unidad;
$original_tipo_grup = $this->tipo_grup;

if($this->tipo_art_restaurante  == 4 or $this->tipo_art_restaurante  == 2){
	$this->nmgp_cmp_hidden["prioritario"] = "off"; $this->NM_ajax_info['fieldDisplay']['prioritario'] = 'off';
	 
      $nm_select = "SELECT id FROM medidas WHERE descripcion = 'UNIDAD'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->data = array();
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
                      $this->data[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data = false;
          $this->data_erro = $this->Db->ErrorMsg();
      } 
;

    if ($this->data  != false)
    {
	  foreach($this->data  as $arr_menu){
        $this->unidad  = $arr_menu[0];
	  }
   
    }
	$this->tipo_grup =0;
	$this->sc_field_readonly("tipo_grup", 'on');
}else{
	
	$this->nmgp_cmp_hidden["prioritario"] = "on"; $this->NM_ajax_info['fieldDisplay']['prioritario'] = 'on';
	$this->sc_field_readonly("tipo_grup", 'off');
}


$modificado_tipo_art_restaurante = $this->tipo_art_restaurante;
$modificado_grupo = $this->grupo;
$modificado_subgrupo = $this->subgrupo;
$modificado_estado = $this->estado;
$modificado_prioritario = $this->prioritario;
$modificado_unidad = $this->unidad;
$modificado_tipo_grup = $this->tipo_grup;
$this->nm_formatar_campos('tipo_art_restaurante', 'grupo', 'subgrupo', 'estado', 'prioritario', 'unidad', 'tipo_grup');
if ($original_tipo_art_restaurante !== $modificado_tipo_art_restaurante || isset($this->nmgp_cmp_readonly['tipo_art_restaurante']) || (isset($bFlagRead_tipo_art_restaurante) && $bFlagRead_tipo_art_restaurante))
{
    $this->ajax_return_values_tipo_art_restaurante(true);
}
if ($original_grupo !== $modificado_grupo || isset($this->nmgp_cmp_readonly['grupo']) || (isset($bFlagRead_grupo) && $bFlagRead_grupo))
{
    $this->ajax_return_values_grupo(true);
}
if ($original_subgrupo !== $modificado_subgrupo || isset($this->nmgp_cmp_readonly['subgrupo']) || (isset($bFlagRead_subgrupo) && $bFlagRead_subgrupo))
{
    $this->ajax_return_values_subgrupo(true);
}
if ($original_estado !== $modificado_estado || isset($this->nmgp_cmp_readonly['estado']) || (isset($bFlagRead_estado) && $bFlagRead_estado))
{
    $this->ajax_return_values_estado(true);
}
if ($original_prioritario !== $modificado_prioritario || isset($this->nmgp_cmp_readonly['prioritario']) || (isset($bFlagRead_prioritario) && $bFlagRead_prioritario))
{
    $this->ajax_return_values_prioritario(true);
}
if ($original_unidad !== $modificado_unidad || isset($this->nmgp_cmp_readonly['unidad']) || (isset($bFlagRead_unidad) && $bFlagRead_unidad))
{
    $this->ajax_return_values_unidad(true);
}
if ($original_tipo_grup !== $modificado_tipo_grup || isset($this->nmgp_cmp_readonly['tipo_grup']) || (isset($bFlagRead_tipo_grup) && $bFlagRead_tipo_grup))
{
    $this->ajax_return_values_tipo_grup(true);
}
$this->NM_ajax_info['event_field'] = 'tipo';
form_res_insumo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function scajaxbutton_enviar_a_ecommerce_onClick()
{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
$original_nombre = $this->nombre;
$original_cacteristicas = $this->cacteristicas;
$original_subgrupo = $this->subgrupo;
$original_referencia_anter = $this->referencia_anter;

$body['name'] = addslashes($this->nombre );

if (!empty($this->cacteristicas )) {
	$body['description'] = addslashes($this->cacteristicas );
}

if (!empty($this->subgrupo )) {
	 
      $nm_select = "
		SELECT 
			idsubgrupo, 
			nombre 
		FROM 
			subgrupo 
		WHERE 
			idsubgrupo =  '".$this->subgrupo ."'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_subdgrupo = array();
     if ($this->subgrupo != "")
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
                      $this->ds_subdgrupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_subdgrupo = false;
          $this->ds_subdgrupo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
	if (!empty($this->ds_subdgrupo )) {
		$body['erp_subcategory_id'] = $this->ds_subdgrupo[0][0];
		$body['erp_subcategory_name'] = $this->ds_subdgrupo[0][1];
	}
}

$reswabot_data = $this->getCredencialesReswabot();

if ($reswabot_data['lista_de_precio'] && $reswabot_data['centro_costo']) {
	 
      $nm_select = "
		SELECT 
			valor_venta 
		FROM 
			lista_precios_venta 
		WHERE 
			maestro_id = '". $reswabot_data['lista_de_precio'] ."' AND
			id_articulo = '". $this->idarticulo  ."' AND 
			centro_costo = '". $reswabot_data['centro_costo'] ."'
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_precio_producto = array();
     if ($this->idarticulo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_precio_producto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_precio_producto = false;
          $this->ds_precio_producto_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
	$precioVenta = !empty($this->ds_precio_producto ) ? $this->ds_precio_producto[0][0] : 0;
	
	$body['price'] = (float) $precioVenta;
}

 
      $nm_select = "
	SELECT 
		a.idarticulo,
		a.referencia_anter,
		a.nombre,
		a.cacteristicas,
		rdc.categoria,
		rdc.cantidad
	FROM 
		res_detalle_combo rdc 
		JOIN articulo a ON a.idarticulo = rdc.producto
	WHERE 
		rdc.id_combo = '". $this->idarticulo  ."' AND 
		rdc.categoria IN (1, 2, 3)
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_artcombo = array();
     if ($this->idarticulo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_artcombo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_artcombo = false;
          $this->ds_artcombo_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$combo = [];

if (!empty($this->ds_artcombo )) {
	
	$combo_categorias = [
		1 => 'MAIN_COURSE',
		2 => 'SIDE',
		3 => 'DRINK',
	];
	
	foreach($this->ds_artcombo  as $art_combo){
		if (empty($art_combo[1])) {
			continue;
		}
		
		$combo_item_precio = 0;
		
		if ($reswabot_data['lista_de_precio'] && $reswabot_data['centro_costo']) {
			 
      $nm_select = "
				SELECT 
					valor_venta 
				FROM 
					lista_precios_venta 
				WHERE 
					maestro_id = '". $reswabot_data['lista_de_precio'] ."' AND
					id_articulo = '". $art_combo[0] ."' AND 
					centro_costo = '". $reswabot_data['centro_costo'] ."'
				LIMIT 1
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_precio_producto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_precio_producto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_precio_producto = false;
          $this->ds_precio_producto_erro = $this->Db->ErrorMsg();
      } 
;

			$precioVentaitr = !empty($this->ds_precio_producto ) ? $this->ds_precio_producto[0][0] : 0;

			$combo_item_precio = (float) $precioVentaitr;
		}
		
		$combo[] = [
			'product_id' => $art_combo[0], 
			'reference' => $art_combo[1],
			'name' => $art_combo[2], 
			'price' => $combo_item_precio,
			'description' => !empty($art_combo[3]) ? $art_combo[3] : "",
			'bundle_type' => !empty($art_combo[4]) ? $combo_categorias[$art_combo[4]] : null,
			'bundle_quantity' => !empty($art_combo[5]) ? $art_combo[5] : 0,
		];
	}
}

$body['bundle'] = $combo;


$resp = $this->upsertProductReswabot(
	$this->referencia_anter , 
	$body
);


if ($resp) {
	$text_imnag = "";
	$text_combo = "";
	 
      $nm_select = "SELECT foto FROM fotos_articulo WHERE id_articulo = '".$this->idarticulo ."' LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_artiphoto = array();
     if ($this->idarticulo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_artiphoto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_artiphoto = false;
          $this->ds_artiphoto_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
	if (!empty($this->ds_artiphoto )) {
		$photo = ".." . $this->Ini->path_imagens . "" . $this->sc_temp_nit_emp ."/". $this->ds_artiphoto[0][0];
		if (file_exists($photo)) {
			$respons = $this->productPhotoReswabot($this->referencia_anter , $photo);
			
			if ($respons) {
				$text_imnag = " y se actualizó la foto";
			}
		}
	}
	
	
     $nm_select ="UPDATE articulo SET video = 1 WHERE idarticulo = '".$this->idarticulo ."'"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	if (!empty($combo)) {
		$productIds = array_column($combo, 'product_id');
		$commaSeparated = implode(',', $productIds); 
		
		
     $nm_select ="UPDATE articulo SET video = 1 WHERE idarticulo IN ($commaSeparated)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_res_insumo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		
		$text_combo = " en combo";
	}
	
	$this->nm_mens_alert[] = "El producto se envio exitosamente al E-commerce" . $text_combo . " " . $text_imnag; $this->nm_params_alert[] = [
		'title' => 'Envio exitoso',
		'type' => 'success',
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El producto se envio exitosamente al E-commerce" . $text_combo . " " . $text_imnag, [
		'title' => 'Envio exitoso',
		'type' => 'success',
	]); }} else {
	$this->nm_mens_alert[] = "Algo salió mal, intente de nuevo."; $this->nm_params_alert[] = [
		'title' => 'Fallo en el envío',
		'type' => 'success',
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Algo salió mal, intente de nuevo.", [
		'title' => 'Fallo en el envío',
		'type' => 'success',
	]); }}



if (isset($this->sc_temp_nit_emp)) { $_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
$modificado_nombre = $this->nombre;
$modificado_cacteristicas = $this->cacteristicas;
$modificado_subgrupo = $this->subgrupo;
$modificado_referencia_anter = $this->referencia_anter;
$this->nm_formatar_campos('nombre', 'cacteristicas', 'subgrupo', 'referencia_anter');
if ($original_nombre !== $modificado_nombre || isset($this->nmgp_cmp_readonly['nombre']) || (isset($bFlagRead_nombre) && $bFlagRead_nombre))
{
    $this->ajax_return_values_nombre(true);
}
if ($original_cacteristicas !== $modificado_cacteristicas || isset($this->nmgp_cmp_readonly['cacteristicas']) || (isset($bFlagRead_cacteristicas) && $bFlagRead_cacteristicas))
{
    $this->ajax_return_values_cacteristicas(true);
}
if ($original_subgrupo !== $modificado_subgrupo || isset($this->nmgp_cmp_readonly['subgrupo']) || (isset($bFlagRead_subgrupo) && $bFlagRead_subgrupo))
{
    $this->ajax_return_values_subgrupo(true);
}
if ($original_referencia_anter !== $modificado_referencia_anter || isset($this->nmgp_cmp_readonly['referencia_anter']) || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter))
{
    $this->ajax_return_values_referencia_anter(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
form_res_insumo_mob_pack_ajax_response();
exit;
}
function hasReswabot()
	{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
		 
      $nm_select = "
			SELECT 
				id
			FROM
				config_webservices
			WHERE 
				ws_type = 'RESWABOT'
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_wabot_credenciales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_wabot_credenciales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_wabot_credenciales = false;
          $this->ds_wabot_credenciales_erro = $this->Db->ErrorMsg();
      } 
;
	
		return !empty($this->ds_wabot_credenciales ) ? true : false;
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function getCredencialesReswabot()
	{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  
		 
      $nm_select = "
			SELECT 
				ws_url,
				ws_key, 
				centro_costo,
				lista_precio_venta_id
			FROM
				config_webservices
			WHERE 
				ws_type = 'RESWABOT'
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_wabot_credenciales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_wabot_credenciales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_wabot_credenciales = false;
          $this->ds_wabot_credenciales_erro = $this->Db->ErrorMsg();
      } 
;

		if (empty($this->ds_wabot_credenciales )) return [];

		return [
			'url' => $this->ds_wabot_credenciales[0][0],
			'token' => $this->ds_wabot_credenciales[0][1],
			'centro_costo' => $this->ds_wabot_credenciales[0][2],
			'lista_de_precio' => $this->ds_wabot_credenciales[0][3],
		];
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function updateProductReswabot($productReference, $body)
	{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  	
		if (empty($body)) {
			return false;
		}
		
		$credenciales = $this->getCredencialesReswabot();
		
		$curl = curl_init();

		curl_setopt_array($curl, [
		  CURLOPT_URL => $credenciales['url'] . "/api/products/" . $productReference,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_SSL_VERIFYPEER => false,
		  CURLOPT_SSL_VERIFYHOST => false,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "PUT",
		  CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
		  CURLOPT_HTTPHEADER => [
			"Accept: application/json",
			"Content-Type: application/json",
			"Authorization: Bearer " . $credenciales['token'],
		  ],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);
		$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

		curl_close($curl);
		
		return $statusCode === 200 ? true : false;
	
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function upsertProductReswabot($productReference, $body)
	{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  	
		if (empty($body)) {
			return false;
		}
		
		$credenciales = $this->getCredencialesReswabot();
		
		$curl = curl_init();

		curl_setopt_array($curl, [
		  CURLOPT_URL => $credenciales['url'] . "/api/products/" . $productReference,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_SSL_VERIFYPEER => false,
		  CURLOPT_SSL_VERIFYHOST => false,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "PUT",
		  CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
		  CURLOPT_HTTPHEADER => [
			"Accept: application/json",
			"Content-Type: application/json",
			"Authorization: Bearer " . $credenciales['token'],
		  ],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);
		$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

		curl_close($curl);
		
		return $statusCode === 200 ? true : false;
	
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
}
function productPhotoReswabot($productReference, $photo)
	{
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'on';
  	
		if (empty($photo)) {
			return false;
		}
		
		$credenciales = $this->getCredencialesReswabot();
		
		$curl = curl_init();

		curl_setopt_array($curl, [
		  CURLOPT_URL => $credenciales['url'] . "/api/products/" . $productReference . "/photo",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_SSL_VERIFYPEER => false,
		  CURLOPT_SSL_VERIFYHOST => false,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "POST",
		  CURLOPT_POSTFIELDS => array('photo'=> new CURLFILE($photo)),
		  CURLOPT_HTTPHEADER => [
			"Accept: application/json",
			"Authorization: Bearer " . $credenciales['token'],
		  ],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);
		$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

		curl_close($curl);
		
		return $statusCode === 200 ? true : false;
	
$_SESSION['scriptcase']['form_res_insumo_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_res_insumo_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] . "';";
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
             $this->ajax_return_values_foto1(true);
         }
     }
        include_once("form_res_insumo_mob_form0.php");
        include_once("form_res_insumo_mob_form1.php");
        include_once("form_res_insumo_mob_form2.php");
        include_once("form_res_insumo_mob_form3.php");
        include_once("form_res_insumo_mob_form4.php");
        include_once("form_res_insumo_mob_form5.php");
        include_once("form_res_insumo_mob_form6.php");
        include_once("form_res_insumo_mob_form7.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag4' => '1',
                        'combo' => '2',
                        'plato' => '3',
                        'pag5' => '4',
                        'pag6' => '5',
                        'pag7' => '6',
                        'pag8' => '7',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                                3 => 'on',
                        ),
                        'pag4' => array(
                                4 => 'on',
                        ),
                        'combo' => array(
                                5 => 'on',
                        ),
                        'plato' => array(
                                6 => 'on',
                        ),
                        'pag5' => array(
                                7 => 'on',
                                8 => 'on',
                                9 => 'on',
                                10 => 'on',
                                11 => 'on',
                        ),
                        'pag6' => array(
                                12 => 'on',
                        ),
                        'pag7' => array(
                                13 => 'on',
                        ),
                        'pag8' => array(
                                14 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag1',
                        4 => 'pag4',
                        5 => 'combo',
                        6 => 'plato',
                        7 => 'pag5',
                        8 => 'pag5',
                        9 => 'pag5',
                        10 => 'pag5',
                        11 => 'pag5',
                        12 => 'pag6',
                        13 => 'pag7',
                        14 => 'pag8',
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("idarticulo", "referencia_anter", "codigo_bar", "kit_inventario", "estado", "grupo", "subgrupo", "nombre", "nomautoman", "unidad", "marca", "modelo", "garantia", "peso", "cantidad", "cacteristicas", "centrocost", "iva", "ultimo_costo", "pagina", "parte_numero", "mejorprecio", "prov_mejor", "fecha", "prioritario", "video", "catalogo", "tipo_articulo", "check_iva"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['table_refresh'])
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

   function jqueryButtonText($sModule)
   {
       $sClass = '';
       $sText  = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && ('image' == $this->arr_buttons['bcalendario']['type'] || 'button' == $this->arr_buttons['bcalendario']['type']))
           {
               if ('only_text' == $this->arr_buttons['bcalendario']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   $sText  = $this->arr_buttons['bcalendario']['value'];
               }
               elseif ('text_fontawesomeicon' == $this->arr_buttons['bcalendario']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   if ('text_right' == $this->arr_buttons['bcalendario']['display_position'])
                   {
                       $sText = "<i class='icon_fa " . $this->arr_buttons['bcalendario']['fontawesomeicon'] . "'></i> " . $this->arr_buttons['bcalendario']['value'];
                   }
                   else
                   {
                       $sText = $this->arr_buttons['bcalendario']['value'] . " <i class='icon_fa " . $this->arr_buttons['bcalendario']['fontawesomeicon'] . "'></i>";
                   }
               }
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && ('image' == $this->arr_buttons['bcalculadora']['type'] || 'button' == $this->arr_buttons['bcalculadora']['type']))
           {
               if ('only_text' == $this->arr_buttons['bcalculadora']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   $sText  = $this->arr_buttons['bcalculadora']['value'];
               }
               elseif ('text_fontawesomeicon' == $this->arr_buttons['bcalculadora']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   if ('text_right' == $this->arr_buttons['bcalendario']['display_position'])
                   {
                       $sText = "<i class='icon_fa " . $this->arr_buttons['bcalculadora']['fontawesomeicon'] . "'></i> " . $this->arr_buttons['bcalculadora']['value'];
                   }
                   else
                   {
                       $sText = $this->arr_buttons['bcalculadora']['value'] . " <i class='icon_fa " . $this->arr_buttons['bcalculadora']['fontawesomeicon'] . "'></i> ";
                   }
               }
           }
       }

       return '' == $sText ? array('', '') : array($sText, $sClass);
   } // jqueryButtonText


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['csrf_token'];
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

   function Form_lookup_tipo_articulo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM tipo_articulo  ORDER BY id";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_tipo_articulo'][] = $rs->fields[0];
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
   function Form_lookup_tipo_art_restaurante()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "INSUMO?#?1?#?N?@?";
       $nmgp_def_dados .= "MENU?#?2?#?N?@?";
       $nmgp_def_dados .= "PROCESADO?#?4?#?N?@?";
       $nmgp_def_dados .= "NO APLICA?#?3?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_grup()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NINGUNO?#?0?#?N?@?";
       $nmgp_def_dados .= "VENTAS (BEBIDAS,OTROS)?#?1?#?N?@?";
       $nmgp_def_dados .= "CONSUMIBLE?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_menu_res()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM res_categoria_menu  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_menu_res'][] = $rs->fields[0];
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
   function Form_lookup_opc_res()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_prioritario()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Prioritario?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_estado()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "REFERENCIA INACTIVA?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_unidad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, CONCAT(descripcion, \" (\", nemonico,\")\")  FROM medidas  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_unidad'][] = $rs->fields[0];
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
   function Form_lookup_categoria()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_categoria'][] = $rs->fields[0];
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
   function Form_lookup_subgrupo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_subgrupo'][] = $rs->fields[0];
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
   function Form_lookup_video()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_grupo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupo, concat(nombre,' - ','Cod ',idgrupo)  FROM grupo where 1 " . $_SESSION['consulgr'] . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['Lookup_grupo'][] = $rs->fields[0];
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
      $this->NM_case_insensitive = true;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_res_insumo_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "idarticulo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "referencia_anter", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "codigo_bar", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_kit_inventario($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "kit_inventario", $arg_search, $data_lookup);
              }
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
              $data_lookup = $this->SC_lookup_grupo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "grupo", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_subgrupo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "subgrupo", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_nomautoman($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "nomautoman", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_unidad($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "unidad", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_marca($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "marca", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_modelo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "modelo", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "garantia", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "peso", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cantidad", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cacteristicas", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "centrocost", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "ultimo_costo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "pagina", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "parte_numero", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "mejorprecio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "prov_mejor", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_prioritario($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "prioritario", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_video($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "video", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_catalogo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "catalogo", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_tipo_articulo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "tipo_articulo", $arg_search, $data_lookup);
              }
          }
      }
      if ($this->NM_case_insensitive)
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $comando = str_replace("#lowerI#", "UCase(", $comando);
          }
          else
          {
              $comando = str_replace("#lowerI#", "Upper(", $comando);
           }
          $comando = str_replace("#lowerF#", ")", $comando);
      }
      else
      {
          $comando = str_replace("#lowerI#", "", $comando);
          $comando = str_replace("#lowerF#", "", $comando);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_res_insumo_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['total'] = $qt_geral_reg_form_res_insumo_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_res_insumo_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_res_insumo_mob_pack_ajax_response();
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
      $nm_ini_lower = " #lowerI#";
      $nm_fim_lower = "#lowerF#";
      $nm_numeric[] = "idarticulo";$nm_numeric[] = "referencia_anter";$nm_numeric[] = "kit_inventario";$nm_numeric[] = "estado";$nm_numeric[] = "grupo";$nm_numeric[] = "subgrupo";$nm_numeric[] = "nomautoman";$nm_numeric[] = "unidad";$nm_numeric[] = "marca";$nm_numeric[] = "garantia";$nm_numeric[] = "peso";$nm_numeric[] = "cantidad";$nm_numeric[] = "centrocost";$nm_numeric[] = "ultimo_costo";$nm_numeric[] = "mejorprecio";$nm_numeric[] = "prov_mejor";$nm_numeric[] = "prioritario";$nm_numeric[] = "catalogo";$nm_numeric[] = "tipo_articulo";$nm_numeric[] = "tipo_art_restaurante";$nm_numeric[] = "tipo_grup";$nm_numeric[] = "es_equivalente";$nm_numeric[] = "impuesto_consumo";$nm_numeric[] = "aplica_conv";$nm_numeric[] = "conversion_id";$nm_numeric[] = "tipo_atributo";$nm_numeric[] = "diametro_interno";$nm_numeric[] = "diametro_externo";$nm_numeric[] = "espesor";$nm_numeric[] = "largo";$nm_numeric[] = "opc_res";$nm_numeric[] = "menu_res";$nm_numeric[] = "art_module";$nm_numeric[] = "art_descontinuado";$nm_numeric[] = "categoria";$nm_numeric[] = "inc_valor";$nm_numeric[] = "inc_porcentaje";$nm_numeric[] = "sobretasa";$nm_numeric[] = "color_aux";$nm_numeric[] = "caracteristica_cotizacion";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['decimal_db'] == ".")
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
         $nm_ini_lower = "";
         $nm_fim_lower = "";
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
      $Nm_datas['fecha'] = "date";$Nm_datas['fecha_compra'] = "date";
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
            $nm_ini_lower = "";
             $nm_fim_lower = "";
          }
          if (isset($Nm_datas[$campo_join]))
          {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
             $nm_aspas  = "#";
             $nm_aspas1 = "#";
          }
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['SC_sep_date1'];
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
   function SC_lookup_kit_inventario($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Descargar de Inventario";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
       $data_look['1'] = "REFERENCIA INACTIVA";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
   function SC_lookup_grupo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(nombre,' - ','Cod ',idgrupo), idgrupo FROM grupo WHERE (CAST (idgrupo AS TEXT) LIKE '%$campo%') AND (1 " . $_SESSION['consulgr'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(nombre,' - ','Cod ',idgrupo), idgrupo FROM grupo WHERE (concat(nombre,' - ','Cod ',idgrupo) LIKE '%$campo%') AND (1 " . $_SESSION['consulgr'] . ")" ; 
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
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
   function SC_lookup_subgrupo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, idsubgrupo FROM subgrupo WHERE (#lowerI#nombre) LIKE #lowerI#'%$campo%'))" ; 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "LIKE #lowerI#'$campo%')", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "NOT LIKE #lowerI#'%$campo%')", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "> #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", ">= #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "< #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "<= #lowerI#'$campo')", $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
   function SC_lookup_nomautoman($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Manual";
       $data_look['2'] = "Automatico";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
   function SC_lookup_unidad($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT CONCAT(descripcion,\" (\",nemonico,\")\"), id FROM medidas WHERE (CONCAT(descripcion,\" (\",nemonico,\")\") LIKE '%$campo%')" ; 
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
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
   function SC_lookup_marca($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT marca, id_marcas FROM marcas WHERE (#lowerI#marca) LIKE #lowerI#'%$campo%'))" ; 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "LIKE #lowerI#'$campo%')", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "NOT LIKE #lowerI#'%$campo%')", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "> #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", ">= #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "< #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "<= #lowerI#'$campo')", $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
   function SC_lookup_modelo($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_prioritario($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Prioritario";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
   function SC_lookup_video($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "SI";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
   function SC_lookup_catalogo($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "SI";
       $data_look['0'] = "NO";
       $result = array();
       if ($this->NM_case_insensitive)
       {
           $campo  = sc_strtoupper($campo);
       }
       foreach ($data_look as $chave => $label) 
       {
           if ($this->NM_case_insensitive)
           {
               $label  = sc_strtoupper($label);
           }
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
   function SC_lookup_tipo_articulo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT descripcion, id FROM tipo_articulo WHERE (#lowerI#descripcion) LIKE #lowerI#'%$campo%'))" ; 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "LIKE #lowerI#'$campo%')", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "NOT LIKE #lowerI#'%$campo%')", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "> #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", ">= #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "< #lowerI#'$campo')", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE #lowerI#'%$campo%')", "<= #lowerI#'$campo')", $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
       $nmgp_saida_form = "form_res_insumo_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_res_insumo_mob_fim.php";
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
       form_res_insumo_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_consumible_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_consumible_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_combo_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_combo_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_comerciales_1_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_detalle_comerciales_1_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_2_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_2_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_3_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_3_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_4_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_4_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_5_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_venta_5_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_x_art_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_lista_precios_x_art_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articuloprov_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articuloprov_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_res_insumo_mob_pack_ajax_response();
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
       form_res_insumo_mob_pack_ajax_response();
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

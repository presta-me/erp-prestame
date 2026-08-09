<?php
//
class form_inmuebles_mob_apl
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
   var $id_inmuebles;
   var $empleados_id_empleado;
   var $area_id_zona;
   var $area_id_zona_1;
   var $propietario_id_propietario;
   var $ubicacion_id_ubicacion;
   var $propiedad_id_propiedad;
   var $propiedad_id_propiedad_1;
   var $operacion;
   var $operacion_1;
   var $direccion;
   var $valor;
   var $fechaingreso;
   var $metros;
   var $dormitorios;
   var $banos;
   var $llaves;
   var $sala;
   var $comedor;
   var $cocina;
   var $terraza;
   var $estrato;
   var $hservicio;
   var $ascensor;
   var $patio;
   var $piscina;
   var $zlabores;
   var $garaje;
   var $jardines;
   var $closet;
   var $estudio;
   var $observaciones;
   var $estadoinmueble;
   var $estadoinmueble_1;
   var $admoninmueble;
   var $usuario;
   var $destino;
   var $destino_1;
   var $comision;
   var $iva;
   var $seguro_inmobiliario;
   var $nombre_seguro;
   var $nombre_seguro_1;
   var $porcentaje_seguro;
   var $mat_inmo;
   var $cedula_cat;
   var $servicio_publico;
   var $servicio_publico_1;
   var $doc;
   var $fotos;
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
          if (isset($this->NM_ajax_info['param']['admoninmueble']))
          {
              $this->admoninmueble = $this->NM_ajax_info['param']['admoninmueble'];
          }
          if (isset($this->NM_ajax_info['param']['area_id_zona']))
          {
              $this->area_id_zona = $this->NM_ajax_info['param']['area_id_zona'];
          }
          if (isset($this->NM_ajax_info['param']['ascensor']))
          {
              $this->ascensor = $this->NM_ajax_info['param']['ascensor'];
          }
          if (isset($this->NM_ajax_info['param']['banos']))
          {
              $this->banos = $this->NM_ajax_info['param']['banos'];
          }
          if (isset($this->NM_ajax_info['param']['cedula_cat']))
          {
              $this->cedula_cat = $this->NM_ajax_info['param']['cedula_cat'];
          }
          if (isset($this->NM_ajax_info['param']['closet']))
          {
              $this->closet = $this->NM_ajax_info['param']['closet'];
          }
          if (isset($this->NM_ajax_info['param']['cocina']))
          {
              $this->cocina = $this->NM_ajax_info['param']['cocina'];
          }
          if (isset($this->NM_ajax_info['param']['comedor']))
          {
              $this->comedor = $this->NM_ajax_info['param']['comedor'];
          }
          if (isset($this->NM_ajax_info['param']['comision']))
          {
              $this->comision = $this->NM_ajax_info['param']['comision'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['destino']))
          {
              $this->destino = $this->NM_ajax_info['param']['destino'];
          }
          if (isset($this->NM_ajax_info['param']['direccion']))
          {
              $this->direccion = $this->NM_ajax_info['param']['direccion'];
          }
          if (isset($this->NM_ajax_info['param']['doc']))
          {
              $this->doc = $this->NM_ajax_info['param']['doc'];
          }
          if (isset($this->NM_ajax_info['param']['dormitorios']))
          {
              $this->dormitorios = $this->NM_ajax_info['param']['dormitorios'];
          }
          if (isset($this->NM_ajax_info['param']['empleados_id_empleado']))
          {
              $this->empleados_id_empleado = $this->NM_ajax_info['param']['empleados_id_empleado'];
          }
          if (isset($this->NM_ajax_info['param']['estadoinmueble']))
          {
              $this->estadoinmueble = $this->NM_ajax_info['param']['estadoinmueble'];
          }
          if (isset($this->NM_ajax_info['param']['estrato']))
          {
              $this->estrato = $this->NM_ajax_info['param']['estrato'];
          }
          if (isset($this->NM_ajax_info['param']['estudio']))
          {
              $this->estudio = $this->NM_ajax_info['param']['estudio'];
          }
          if (isset($this->NM_ajax_info['param']['fechaingreso']))
          {
              $this->fechaingreso = $this->NM_ajax_info['param']['fechaingreso'];
          }
          if (isset($this->NM_ajax_info['param']['fotos']))
          {
              $this->fotos = $this->NM_ajax_info['param']['fotos'];
          }
          if (isset($this->NM_ajax_info['param']['garaje']))
          {
              $this->garaje = $this->NM_ajax_info['param']['garaje'];
          }
          if (isset($this->NM_ajax_info['param']['hservicio']))
          {
              $this->hservicio = $this->NM_ajax_info['param']['hservicio'];
          }
          if (isset($this->NM_ajax_info['param']['id_inmuebles']))
          {
              $this->id_inmuebles = $this->NM_ajax_info['param']['id_inmuebles'];
          }
          if (isset($this->NM_ajax_info['param']['iva']))
          {
              $this->iva = $this->NM_ajax_info['param']['iva'];
          }
          if (isset($this->NM_ajax_info['param']['jardines']))
          {
              $this->jardines = $this->NM_ajax_info['param']['jardines'];
          }
          if (isset($this->NM_ajax_info['param']['llaves']))
          {
              $this->llaves = $this->NM_ajax_info['param']['llaves'];
          }
          if (isset($this->NM_ajax_info['param']['mat_inmo']))
          {
              $this->mat_inmo = $this->NM_ajax_info['param']['mat_inmo'];
          }
          if (isset($this->NM_ajax_info['param']['metros']))
          {
              $this->metros = $this->NM_ajax_info['param']['metros'];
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
          if (isset($this->NM_ajax_info['param']['nombre_seguro']))
          {
              $this->nombre_seguro = $this->NM_ajax_info['param']['nombre_seguro'];
          }
          if (isset($this->NM_ajax_info['param']['observaciones']))
          {
              $this->observaciones = $this->NM_ajax_info['param']['observaciones'];
          }
          if (isset($this->NM_ajax_info['param']['operacion']))
          {
              $this->operacion = $this->NM_ajax_info['param']['operacion'];
          }
          if (isset($this->NM_ajax_info['param']['patio']))
          {
              $this->patio = $this->NM_ajax_info['param']['patio'];
          }
          if (isset($this->NM_ajax_info['param']['piscina']))
          {
              $this->piscina = $this->NM_ajax_info['param']['piscina'];
          }
          if (isset($this->NM_ajax_info['param']['porcentaje_seguro']))
          {
              $this->porcentaje_seguro = $this->NM_ajax_info['param']['porcentaje_seguro'];
          }
          if (isset($this->NM_ajax_info['param']['propiedad_id_propiedad']))
          {
              $this->propiedad_id_propiedad = $this->NM_ajax_info['param']['propiedad_id_propiedad'];
          }
          if (isset($this->NM_ajax_info['param']['propietario_id_propietario']))
          {
              $this->propietario_id_propietario = $this->NM_ajax_info['param']['propietario_id_propietario'];
          }
          if (isset($this->NM_ajax_info['param']['sala']))
          {
              $this->sala = $this->NM_ajax_info['param']['sala'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['seguro_inmobiliario']))
          {
              $this->seguro_inmobiliario = $this->NM_ajax_info['param']['seguro_inmobiliario'];
          }
          if (isset($this->NM_ajax_info['param']['servicio_publico']))
          {
              $this->servicio_publico = $this->NM_ajax_info['param']['servicio_publico'];
          }
          if (isset($this->NM_ajax_info['param']['terraza']))
          {
              $this->terraza = $this->NM_ajax_info['param']['terraza'];
          }
          if (isset($this->NM_ajax_info['param']['ubicacion_id_ubicacion']))
          {
              $this->ubicacion_id_ubicacion = $this->NM_ajax_info['param']['ubicacion_id_ubicacion'];
          }
          if (isset($this->NM_ajax_info['param']['ul_info_doc']))
          {
              $this->ul_info_doc = $this->NM_ajax_info['param']['ul_info_doc'];
          }
          if (isset($this->NM_ajax_info['param']['ul_info_fotos']))
          {
              $this->ul_info_fotos = $this->NM_ajax_info['param']['ul_info_fotos'];
          }
          if (isset($this->NM_ajax_info['param']['usuario']))
          {
              $this->usuario = $this->NM_ajax_info['param']['usuario'];
          }
          if (isset($this->NM_ajax_info['param']['valor']))
          {
              $this->valor = $this->NM_ajax_info['param']['valor'];
          }
          if (isset($this->NM_ajax_info['param']['zlabores']))
          {
              $this->zlabores = $this->NM_ajax_info['param']['zlabores'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['embutida_parms']);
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
                 nm_limpa_str_form_inmuebles_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_inmuebles_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
        $this->enlaces_head();
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['upload_field_info']['fotos'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_inmuebles_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'multi',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N1',
      );

      $_SESSION['sc_session'][$script_case_init]['form_inmuebles_mob']['upload_field_info']['doc'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_inmuebles_mob',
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

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_inmuebles_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_inmuebles_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_inmuebles_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_inmuebles_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_inmuebles_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_inmuebles_mob']['label'] = "ACTUALIZACIÒN DE INMUEBLE";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_inmuebles_mob")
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


      $this->arr_buttons['qr']['hint']             = "";
      $this->arr_buttons['qr']['type']             = "button";
      $this->arr_buttons['qr']['value']            = "QR - Aviso";
      $this->arr_buttons['qr']['display']          = "only_text";
      $this->arr_buttons['qr']['display_position'] = "text_right";
      $this->arr_buttons['qr']['style']            = "default";
      $this->arr_buttons['qr']['image']            = "sys__NM__qrhouse.png";

      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['form_inmuebles_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_inmuebles_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['QR'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_inmuebles_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_inmuebles_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_inmuebles_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_inmuebles_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_inmuebles_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_inmuebles_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_inmuebles/form_inmuebles_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_inmuebles_mob_erro.class.php"); 
      }
      $this->Erro      = new form_inmuebles_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao']))
         { 
             if ($this->id_inmuebles != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_inmuebles_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['QR'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['QR'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['botoes']['QR'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id_inmuebles)) { $this->nm_limpa_alfa($this->id_inmuebles); }
      if (isset($this->empleados_id_empleado)) { $this->nm_limpa_alfa($this->empleados_id_empleado); }
      if (isset($this->area_id_zona)) { $this->nm_limpa_alfa($this->area_id_zona); }
      if (isset($this->propietario_id_propietario)) { $this->nm_limpa_alfa($this->propietario_id_propietario); }
      if (isset($this->ubicacion_id_ubicacion)) { $this->nm_limpa_alfa($this->ubicacion_id_ubicacion); }
      if (isset($this->propiedad_id_propiedad)) { $this->nm_limpa_alfa($this->propiedad_id_propiedad); }
      if (isset($this->operacion)) { $this->nm_limpa_alfa($this->operacion); }
      if (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
      if (isset($this->valor)) { $this->nm_limpa_alfa($this->valor); }
      if (isset($this->metros)) { $this->nm_limpa_alfa($this->metros); }
      if (isset($this->dormitorios)) { $this->nm_limpa_alfa($this->dormitorios); }
      if (isset($this->banos)) { $this->nm_limpa_alfa($this->banos); }
      if (isset($this->llaves)) { $this->nm_limpa_alfa($this->llaves); }
      if (isset($this->sala)) { $this->nm_limpa_alfa($this->sala); }
      if (isset($this->comedor)) { $this->nm_limpa_alfa($this->comedor); }
      if (isset($this->cocina)) { $this->nm_limpa_alfa($this->cocina); }
      if (isset($this->terraza)) { $this->nm_limpa_alfa($this->terraza); }
      if (isset($this->estrato)) { $this->nm_limpa_alfa($this->estrato); }
      if (isset($this->hservicio)) { $this->nm_limpa_alfa($this->hservicio); }
      if (isset($this->ascensor)) { $this->nm_limpa_alfa($this->ascensor); }
      if (isset($this->patio)) { $this->nm_limpa_alfa($this->patio); }
      if (isset($this->piscina)) { $this->nm_limpa_alfa($this->piscina); }
      if (isset($this->zlabores)) { $this->nm_limpa_alfa($this->zlabores); }
      if (isset($this->garaje)) { $this->nm_limpa_alfa($this->garaje); }
      if (isset($this->jardines)) { $this->nm_limpa_alfa($this->jardines); }
      if (isset($this->closet)) { $this->nm_limpa_alfa($this->closet); }
      if (isset($this->estudio)) { $this->nm_limpa_alfa($this->estudio); }
      if (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }
      if (isset($this->estadoinmueble)) { $this->nm_limpa_alfa($this->estadoinmueble); }
      if (isset($this->admoninmueble)) { $this->nm_limpa_alfa($this->admoninmueble); }
      if (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
      if (isset($this->destino)) { $this->nm_limpa_alfa($this->destino); }
      if (isset($this->comision)) { $this->nm_limpa_alfa($this->comision); }
      if (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
      if (isset($this->seguro_inmobiliario)) { $this->nm_limpa_alfa($this->seguro_inmobiliario); }
      if (isset($this->nombre_seguro)) { $this->nm_limpa_alfa($this->nombre_seguro); }
      if (isset($this->porcentaje_seguro)) { $this->nm_limpa_alfa($this->porcentaje_seguro); }
      if (isset($this->mat_inmo)) { $this->nm_limpa_alfa($this->mat_inmo); }
      if (isset($this->cedula_cat)) { $this->nm_limpa_alfa($this->cedula_cat); }
      if (isset($this->servicio_publico)) { $this->nm_limpa_alfa($this->servicio_publico); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_inmuebles
      $this->field_config['id_inmuebles']               = array();
      $this->field_config['id_inmuebles']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_inmuebles']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_inmuebles']['symbol_dec'] = '';
      $this->field_config['id_inmuebles']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_inmuebles']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechaingreso
      $this->field_config['fechaingreso']                 = array();
      $this->field_config['fechaingreso']['date_format']  = "mm/dd/aaaa";
      $this->field_config['fechaingreso']['date_sep']     = "/";
      $this->field_config['fechaingreso']['date_display'] = "mm/dd/aaaa";
      $this->new_date_format('DT', 'fechaingreso');
      //-- ubicacion_id_ubicacion
      $this->field_config['ubicacion_id_ubicacion']               = array();
      $this->field_config['ubicacion_id_ubicacion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ubicacion_id_ubicacion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ubicacion_id_ubicacion']['symbol_dec'] = '';
      $this->field_config['ubicacion_id_ubicacion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ubicacion_id_ubicacion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor
      $this->field_config['valor']               = array();
      $this->field_config['valor']['symbol_grp'] = '.';
      $this->field_config['valor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor']['symbol_dec'] = ',';
      $this->field_config['valor']['symbol_mon'] = '$';
      $this->field_config['valor']['format_pos'] = '3';
      $this->field_config['valor']['format_neg'] = '';
      //-- admoninmueble
      $this->field_config['admoninmueble']               = array();
      $this->field_config['admoninmueble']['symbol_grp'] = '.';
      $this->field_config['admoninmueble']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['admoninmueble']['symbol_dec'] = ',';
      $this->field_config['admoninmueble']['symbol_mon'] = '$';
      $this->field_config['admoninmueble']['format_pos'] = '3';
      $this->field_config['admoninmueble']['format_neg'] = '';
      //-- comision
      $this->field_config['comision']               = array();
      $this->field_config['comision']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['comision']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['comision']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['comision']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['comision']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- iva
      $this->field_config['iva']               = array();
      $this->field_config['iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['iva']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- porcentaje_seguro
      $this->field_config['porcentaje_seguro']               = array();
      $this->field_config['porcentaje_seguro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['porcentaje_seguro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['porcentaje_seguro']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['porcentaje_seguro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['porcentaje_seguro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- empleados_id_empleado
      $this->field_config['empleados_id_empleado']               = array();
      $this->field_config['empleados_id_empleado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['empleados_id_empleado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['empleados_id_empleado']['symbol_dec'] = '';
      $this->field_config['empleados_id_empleado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['empleados_id_empleado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- propietario_id_propietario
      $this->field_config['propietario_id_propietario']               = array();
      $this->field_config['propietario_id_propietario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['propietario_id_propietario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['propietario_id_propietario']['symbol_dec'] = '';
      $this->field_config['propietario_id_propietario']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['propietario_id_propietario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- metros
      $this->field_config['metros']               = array();
      $this->field_config['metros']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['metros']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['metros']['symbol_dec'] = '';
      $this->field_config['metros']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['metros']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- comedor
      $this->field_config['comedor']               = array();
      $this->field_config['comedor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['comedor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['comedor']['symbol_dec'] = '';
      $this->field_config['comedor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['comedor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- piscina
      $this->field_config['piscina']               = array();
      $this->field_config['piscina']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['piscina']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['piscina']['symbol_dec'] = '';
      $this->field_config['piscina']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['piscina']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dormitorios
      $this->field_config['dormitorios']               = array();
      $this->field_config['dormitorios']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dormitorios']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dormitorios']['symbol_dec'] = '';
      $this->field_config['dormitorios']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dormitorios']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cocina
      $this->field_config['cocina']               = array();
      $this->field_config['cocina']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cocina']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cocina']['symbol_dec'] = '';
      $this->field_config['cocina']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cocina']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- terraza
      $this->field_config['terraza']               = array();
      $this->field_config['terraza']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['terraza']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['terraza']['symbol_dec'] = '';
      $this->field_config['terraza']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['terraza']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- garaje
      $this->field_config['garaje']               = array();
      $this->field_config['garaje']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['garaje']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['garaje']['symbol_dec'] = '';
      $this->field_config['garaje']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['garaje']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- banos
      $this->field_config['banos']               = array();
      $this->field_config['banos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['banos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['banos']['symbol_dec'] = '';
      $this->field_config['banos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['banos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estrato
      $this->field_config['estrato']               = array();
      $this->field_config['estrato']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estrato']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estrato']['symbol_dec'] = '';
      $this->field_config['estrato']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estrato']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- jardines
      $this->field_config['jardines']               = array();
      $this->field_config['jardines']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['jardines']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['jardines']['symbol_dec'] = '';
      $this->field_config['jardines']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['jardines']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- llaves
      $this->field_config['llaves']               = array();
      $this->field_config['llaves']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['llaves']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['llaves']['symbol_dec'] = '';
      $this->field_config['llaves']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['llaves']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- patio
      $this->field_config['patio']               = array();
      $this->field_config['patio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['patio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['patio']['symbol_dec'] = '';
      $this->field_config['patio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['patio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ascensor
      $this->field_config['ascensor']               = array();
      $this->field_config['ascensor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ascensor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ascensor']['symbol_dec'] = '';
      $this->field_config['ascensor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ascensor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- closet
      $this->field_config['closet']               = array();
      $this->field_config['closet']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['closet']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['closet']['symbol_dec'] = '';
      $this->field_config['closet']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['closet']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- sala
      $this->field_config['sala']               = array();
      $this->field_config['sala']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['sala']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['sala']['symbol_dec'] = '';
      $this->field_config['sala']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['sala']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- zlabores
      $this->field_config['zlabores']               = array();
      $this->field_config['zlabores']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['zlabores']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['zlabores']['symbol_dec'] = '';
      $this->field_config['zlabores']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['zlabores']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Gera_log_access'] = false;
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
          if ('validate_id_inmuebles' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_inmuebles');
          }
          if ('validate_fechaingreso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechaingreso');
          }
          if ('validate_usuario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'usuario');
          }
          if ('validate_operacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'operacion');
          }
          if ('validate_ubicacion_id_ubicacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ubicacion_id_ubicacion');
          }
          if ('validate_area_id_zona' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'area_id_zona');
          }
          if ('validate_propiedad_id_propiedad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'propiedad_id_propiedad');
          }
          if ('validate_direccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'direccion');
          }
          if ('validate_destino' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'destino');
          }
          if ('validate_mat_inmo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mat_inmo');
          }
          if ('validate_cedula_cat' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cedula_cat');
          }
          if ('validate_valor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor');
          }
          if ('validate_admoninmueble' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'admoninmueble');
          }
          if ('validate_servicio_publico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'servicio_publico');
          }
          if ('validate_comision' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comision');
          }
          if ('validate_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva');
          }
          if ('validate_seguro_inmobiliario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'seguro_inmobiliario');
          }
          if ('validate_nombre_seguro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_seguro');
          }
          if ('validate_porcentaje_seguro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'porcentaje_seguro');
          }
          if ('validate_empleados_id_empleado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empleados_id_empleado');
          }
          if ('validate_estadoinmueble' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estadoinmueble');
          }
          if ('validate_propietario_id_propietario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'propietario_id_propietario');
          }
          if ('validate_metros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'metros');
          }
          if ('validate_comedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comedor');
          }
          if ('validate_estudio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estudio');
          }
          if ('validate_piscina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'piscina');
          }
          if ('validate_dormitorios' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dormitorios');
          }
          if ('validate_cocina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cocina');
          }
          if ('validate_terraza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'terraza');
          }
          if ('validate_garaje' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'garaje');
          }
          if ('validate_banos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'banos');
          }
          if ('validate_hservicio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hservicio');
          }
          if ('validate_estrato' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estrato');
          }
          if ('validate_jardines' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'jardines');
          }
          if ('validate_llaves' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'llaves');
          }
          if ('validate_patio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'patio');
          }
          if ('validate_ascensor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ascensor');
          }
          if ('validate_closet' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'closet');
          }
          if ('validate_sala' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sala');
          }
          if ('validate_zlabores' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'zlabores');
          }
          if ('validate_observaciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observaciones');
          }
          if ('validate_fotos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fotos');
          }
          if ('validate_doc' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc');
          }
          form_inmuebles_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_fechaventa_onchange' == $this->NM_ajax_opcao)
          {
              $this->FechaVenta_onChange();
          }
          if ('event_operacion_onchange' == $this->NM_ajax_opcao)
          {
              $this->Operacion_onChange();
          }
          form_inmuebles_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_empleados_id_empleado' == $this->NM_ajax_opcao)
          {
              $this->empleados_id_empleado = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleados_id_empleado");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'][] = $rs->fields[0];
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
          if ('autocomp_propietario_id_propietario' == $this->NM_ajax_opcao)
          {
              $this->propietario_id_propietario = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario_id_propietario");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE razon_social LIKE '%" . substr($this->Db->qstr($this->propietario_id_propietario), 1, -1) . "%' ORDER BY razon_social";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'][] = $rs->fields[0];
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
          if ('autocomp_ubicacion_id_ubicacion' == $this->NM_ajax_opcao)
          {
              $this->ubicacion_id_ubicacion = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ubicacion_id_ubicacion");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE nombremunicipio LIKE '%" . substr($this->Db->qstr($this->ubicacion_id_ubicacion), 1, -1) . "%' ORDER BY nombremunicipio";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'][] = $rs->fields[0];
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
          form_inmuebles_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->destino))
          {
              $x = 0; 
              $this->destino_1 = $this->destino;
              $this->destino = ""; 
              if ($this->destino_1 != "") 
              { 
                  foreach ($this->destino_1 as $dados_destino_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->destino .= ";";
                      } 
                      $this->destino .= $dados_destino_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->servicio_publico))
          {
              $x = 0; 
              $this->servicio_publico_1 = $this->servicio_publico;
              $this->servicio_publico = ""; 
              if ($this->servicio_publico_1 != "") 
              { 
                  foreach ($this->servicio_publico_1 as $dados_servicio_publico_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->servicio_publico .= ";";
                      } 
                      $this->servicio_publico .= $dados_servicio_publico_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select']['operacion']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->operacion = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select']['operacion'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_inmuebles_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_inmuebles_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_inmuebles_mob_pack_ajax_response();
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
          form_inmuebles_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_inmuebles_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_inmuebles_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_inmuebles_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_inmuebles_mob_pack_ajax_response();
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
           case 'id_inmuebles':
               return "COD.INMUEBLE";
               break;
           case 'fechaingreso':
               return "FECHA DE INGRESO";
               break;
           case 'usuario':
               return "USUARIO";
               break;
           case 'operacion':
               return "OPERACION";
               break;
           case 'ubicacion_id_ubicacion':
               return "LOCALIDAD";
               break;
           case 'area_id_zona':
               return "ZONA";
               break;
           case 'propiedad_id_propiedad':
               return "TIPO DE INMUEBLE";
               break;
           case 'direccion':
               return "DIRECCION";
               break;
           case 'destino':
               return "DESTINO";
               break;
           case 'mat_inmo':
               return "MATRICULA IMOBILIARIA";
               break;
           case 'cedula_cat':
               return "CEDULA CATASTRAL";
               break;
           case 'valor':
               return "VR. CANON";
               break;
           case 'admoninmueble':
               return "VR. ADMON";
               break;
           case 'servicio_publico':
               return "SERVICIO INCLUIDO";
               break;
           case 'comision':
               return "COMISION DEL ARRENDAMIENTO(%)";
               break;
           case 'iva':
               return "IVA SOBRE LA COMISION (%)";
               break;
           case 'seguro_inmobiliario':
               return "TIENE GARANTIA INMOBILIARIA?";
               break;
           case 'nombre_seguro':
               return "NOMBRE SEGURO";
               break;
           case 'porcentaje_seguro':
               return "DSCTO. GARANTIA INMOBILIARIA (%)";
               break;
           case 'empleados_id_empleado':
               return "EMPLEADO RESPONSABLE";
               break;
           case 'estadoinmueble':
               return "ESTADO DEL INMUEBLE";
               break;
           case 'propietario_id_propietario':
               return "PROPIETARIO";
               break;
           case 'metros':
               return "Área (m2)";
               break;
           case 'comedor':
               return "Comedor";
               break;
           case 'estudio':
               return "Estudio";
               break;
           case 'piscina':
               return "Piscina";
               break;
           case 'dormitorios':
               return "Dormitorios";
               break;
           case 'cocina':
               return "Cocina";
               break;
           case 'terraza':
               return "Terraza";
               break;
           case 'garaje':
               return "Garajes";
               break;
           case 'banos':
               return "Baños";
               break;
           case 'hservicio':
               return "Hab. de Servicio";
               break;
           case 'estrato':
               return "Estrato";
               break;
           case 'jardines':
               return "Jardines";
               break;
           case 'llaves':
               return "LLaves";
               break;
           case 'patio':
               return "Patio";
               break;
           case 'ascensor':
               return "Ascensor";
               break;
           case 'closet':
               return "Closet";
               break;
           case 'sala':
               return "Sala";
               break;
           case 'zlabores':
               return "Zona de Labores";
               break;
           case 'observaciones':
               return "Observaciones";
               break;
           case 'fotos':
               return "fotos";
               break;
           case 'doc':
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_inmuebles_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_inmuebles_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_inmuebles_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_inmuebles_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_inmuebles' == $filtro)
        $this->ValidateField_id_inmuebles($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechaingreso' == $filtro)
        $this->ValidateField_fechaingreso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'usuario' == $filtro)
        $this->ValidateField_usuario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'operacion' == $filtro)
        $this->ValidateField_operacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ubicacion_id_ubicacion' == $filtro)
        $this->ValidateField_ubicacion_id_ubicacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'area_id_zona' == $filtro)
        $this->ValidateField_area_id_zona($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'propiedad_id_propiedad' == $filtro)
        $this->ValidateField_propiedad_id_propiedad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'direccion' == $filtro)
        $this->ValidateField_direccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'destino' == $filtro)
        $this->ValidateField_destino($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mat_inmo' == $filtro)
        $this->ValidateField_mat_inmo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cedula_cat' == $filtro)
        $this->ValidateField_cedula_cat($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor' == $filtro)
        $this->ValidateField_valor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'admoninmueble' == $filtro)
        $this->ValidateField_admoninmueble($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'servicio_publico' == $filtro)
        $this->ValidateField_servicio_publico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comision' == $filtro)
        $this->ValidateField_comision($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva' == $filtro)
        $this->ValidateField_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'seguro_inmobiliario' == $filtro)
        $this->ValidateField_seguro_inmobiliario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_seguro' == $filtro)
        $this->ValidateField_nombre_seguro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'porcentaje_seguro' == $filtro)
        $this->ValidateField_porcentaje_seguro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empleados_id_empleado' == $filtro)
        $this->ValidateField_empleados_id_empleado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estadoinmueble' == $filtro)
        $this->ValidateField_estadoinmueble($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'propietario_id_propietario' == $filtro)
        $this->ValidateField_propietario_id_propietario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'metros' == $filtro)
        $this->ValidateField_metros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comedor' == $filtro)
        $this->ValidateField_comedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estudio' == $filtro)
        $this->ValidateField_estudio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'piscina' == $filtro)
        $this->ValidateField_piscina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dormitorios' == $filtro)
        $this->ValidateField_dormitorios($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cocina' == $filtro)
        $this->ValidateField_cocina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'terraza' == $filtro)
        $this->ValidateField_terraza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'garaje' == $filtro)
        $this->ValidateField_garaje($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'banos' == $filtro)
        $this->ValidateField_banos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hservicio' == $filtro)
        $this->ValidateField_hservicio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estrato' == $filtro)
        $this->ValidateField_estrato($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'jardines' == $filtro)
        $this->ValidateField_jardines($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'llaves' == $filtro)
        $this->ValidateField_llaves($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'patio' == $filtro)
        $this->ValidateField_patio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ascensor' == $filtro)
        $this->ValidateField_ascensor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'closet' == $filtro)
        $this->ValidateField_closet($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sala' == $filtro)
        $this->ValidateField_sala($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'zlabores' == $filtro)
        $this->ValidateField_zlabores($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observaciones' == $filtro)
        $this->ValidateField_observaciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fotos' == $filtro)
        $this->ValidateField_fotos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'doc' == $filtro)
        $this->ValidateField_doc($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_inmuebles(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_inmuebles == "")  
      { 
          $this->id_inmuebles = 0;
      } 
      nm_limpa_numero($this->id_inmuebles, $this->field_config['id_inmuebles']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_inmuebles != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->id_inmuebles) > $iTestSize)  
              { 
                  $Campos_Crit .= "COD.INMUEBLE: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_inmuebles']))
                  {
                      $Campos_Erros['id_inmuebles'] = array();
                  }
                  $Campos_Erros['id_inmuebles'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_inmuebles']) || !is_array($this->NM_ajax_info['errList']['id_inmuebles']))
                  {
                      $this->NM_ajax_info['errList']['id_inmuebles'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_inmuebles'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_inmuebles, 20, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "COD.INMUEBLE; " ; 
                  if (!isset($Campos_Erros['id_inmuebles']))
                  {
                      $Campos_Erros['id_inmuebles'] = array();
                  }
                  $Campos_Erros['id_inmuebles'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_inmuebles']) || !is_array($this->NM_ajax_info['errList']['id_inmuebles']))
                  {
                      $this->NM_ajax_info['errList']['id_inmuebles'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_inmuebles'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_inmuebles

    function ValidateField_fechaingreso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechaingreso, $this->field_config['fechaingreso']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechaingreso']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechaingreso']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechaingreso']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechaingreso']['date_sep']) ; 
          if (trim($this->fechaingreso) != "")  
          { 
              if ($teste_validade->Data($this->fechaingreso, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "FECHA DE INGRESO; " ; 
                  if (!isset($Campos_Erros['fechaingreso']))
                  {
                      $Campos_Erros['fechaingreso'] = array();
                  }
                  $Campos_Erros['fechaingreso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechaingreso']) || !is_array($this->NM_ajax_info['errList']['fechaingreso']))
                  {
                      $this->NM_ajax_info['errList']['fechaingreso'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechaingreso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechaingreso']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechaingreso

    function ValidateField_usuario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->usuario) > 40) 
          { 
              $Campos_Crit .= "USUARIO " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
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

    function ValidateField_operacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->operacion == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['operacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['operacion'] == "on"))
      {
          $Campos_Falta[] = "OPERACION" ; 
          if (!isset($Campos_Erros['operacion']))
          {
              $Campos_Erros['operacion'] = array();
          }
          $Campos_Erros['operacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['operacion']) || !is_array($this->NM_ajax_info['errList']['operacion']))
          {
              $this->NM_ajax_info['errList']['operacion'] = array();
          }
          $this->NM_ajax_info['errList']['operacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->operacion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']) && !in_array($this->operacion, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['operacion']))
              {
                  $Campos_Erros['operacion'] = array();
              }
              $Campos_Erros['operacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['operacion']) || !is_array($this->NM_ajax_info['errList']['operacion']))
              {
                  $this->NM_ajax_info['errList']['operacion'] = array();
              }
              $this->NM_ajax_info['errList']['operacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_operacion

    function ValidateField_ubicacion_id_ubicacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->ubicacion_id_ubicacion, $this->field_config['ubicacion_id_ubicacion']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ubicacion_id_ubicacion != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->ubicacion_id_ubicacion) > $iTestSize)  
              { 
                  $Campos_Crit .= "LOCALIDAD: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ubicacion_id_ubicacion']))
                  {
                      $Campos_Erros['ubicacion_id_ubicacion'] = array();
                  }
                  $Campos_Erros['ubicacion_id_ubicacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']) || !is_array($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']))
                  {
                      $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ubicacion_id_ubicacion, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "LOCALIDAD; " ; 
                  if (!isset($Campos_Erros['ubicacion_id_ubicacion']))
                  {
                      $Campos_Erros['ubicacion_id_ubicacion'] = array();
                  }
                  $Campos_Erros['ubicacion_id_ubicacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']) || !is_array($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']))
                  {
                      $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['ubicacion_id_ubicacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['ubicacion_id_ubicacion'] == "on") 
           { 
              $Campos_Falta[] = "LOCALIDAD" ; 
              if (!isset($Campos_Erros['ubicacion_id_ubicacion']))
              {
                  $Campos_Erros['ubicacion_id_ubicacion'] = array();
              }
              $Campos_Erros['ubicacion_id_ubicacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']) || !is_array($this->NM_ajax_info['errList']['ubicacion_id_ubicacion']))
                  {
                      $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['ubicacion_id_ubicacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_ubicacion_id_ubicacion

    function ValidateField_area_id_zona(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->area_id_zona == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['area_id_zona']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['area_id_zona'] == "on"))
      {
          $Campos_Falta[] = "ZONA" ; 
          if (!isset($Campos_Erros['area_id_zona']))
          {
              $Campos_Erros['area_id_zona'] = array();
          }
          $Campos_Erros['area_id_zona'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['area_id_zona']) || !is_array($this->NM_ajax_info['errList']['area_id_zona']))
          {
              $this->NM_ajax_info['errList']['area_id_zona'] = array();
          }
          $this->NM_ajax_info['errList']['area_id_zona'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->area_id_zona) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']) && !in_array($this->area_id_zona, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['area_id_zona']))
              {
                  $Campos_Erros['area_id_zona'] = array();
              }
              $Campos_Erros['area_id_zona'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['area_id_zona']) || !is_array($this->NM_ajax_info['errList']['area_id_zona']))
              {
                  $this->NM_ajax_info['errList']['area_id_zona'] = array();
              }
              $this->NM_ajax_info['errList']['area_id_zona'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_area_id_zona

    function ValidateField_propiedad_id_propiedad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->propiedad_id_propiedad == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propiedad_id_propiedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propiedad_id_propiedad'] == "on"))
      {
          $Campos_Falta[] = "TIPO DE INMUEBLE" ; 
          if (!isset($Campos_Erros['propiedad_id_propiedad']))
          {
              $Campos_Erros['propiedad_id_propiedad'] = array();
          }
          $Campos_Erros['propiedad_id_propiedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['propiedad_id_propiedad']) || !is_array($this->NM_ajax_info['errList']['propiedad_id_propiedad']))
          {
              $this->NM_ajax_info['errList']['propiedad_id_propiedad'] = array();
          }
          $this->NM_ajax_info['errList']['propiedad_id_propiedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->propiedad_id_propiedad) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']) && !in_array($this->propiedad_id_propiedad, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['propiedad_id_propiedad']))
              {
                  $Campos_Erros['propiedad_id_propiedad'] = array();
              }
              $Campos_Erros['propiedad_id_propiedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['propiedad_id_propiedad']) || !is_array($this->NM_ajax_info['errList']['propiedad_id_propiedad']))
              {
                  $this->NM_ajax_info['errList']['propiedad_id_propiedad'] = array();
              }
              $this->NM_ajax_info['errList']['propiedad_id_propiedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_propiedad_id_propiedad

    function ValidateField_direccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->direccion) > 255) 
          { 
              $Campos_Crit .= "DIRECCION " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
              {
                  $this->NM_ajax_info['errList']['direccion'] = array();
              }
              $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_direccion

    function ValidateField_destino(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->destino) && !is_array($this->destino))
      {
          $this->destino = explode(";", $this->destino);
      }
      if (is_array($this->destino))
      {
          $x = 0; 
          $this->destino_1 = array(); 
          foreach ($this->destino as $ind => $dados_destino_1 ) 
          {
              if ($dados_destino_1 != "") 
              {
                  $this->destino_1[] = $dados_destino_1;
              } 
          } 
          $this->destino = ""; 
          if ($this->destino_1 != "") 
          { 
              foreach ($this->destino_1 as $dados_destino_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->destino .= ";";
                       } 
                       $this->destino .= $dados_destino_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']) && !in_array($dados_destino_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['destino']))
                           {
                               $Campos_Erros['destino'] = array();
                           }
                           $Campos_Erros['destino'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['destino']) || !is_array($this->NM_ajax_info['errList']['destino']))
                           {
                               $this->NM_ajax_info['errList']['destino'] = array();
                           }
                           $this->NM_ajax_info['errList']['destino'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
    } // ValidateField_destino

    function ValidateField_mat_inmo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->mat_inmo) > 30) 
          { 
              $Campos_Crit .= "MATRICULA IMOBILIARIA " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['mat_inmo']))
              {
                  $Campos_Erros['mat_inmo'] = array();
              }
              $Campos_Erros['mat_inmo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['mat_inmo']) || !is_array($this->NM_ajax_info['errList']['mat_inmo']))
              {
                  $this->NM_ajax_info['errList']['mat_inmo'] = array();
              }
              $this->NM_ajax_info['errList']['mat_inmo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_mat_inmo

    function ValidateField_cedula_cat(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cedula_cat) > 100) 
          { 
              $Campos_Crit .= "CEDULA CATASTRAL " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cedula_cat']))
              {
                  $Campos_Erros['cedula_cat'] = array();
              }
              $Campos_Erros['cedula_cat'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cedula_cat']) || !is_array($this->NM_ajax_info['errList']['cedula_cat']))
              {
                  $this->NM_ajax_info['errList']['cedula_cat'] = array();
              }
              $this->NM_ajax_info['errList']['cedula_cat'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_cedula_cat

    function ValidateField_valor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valor == "")  
      { 
          $this->valor = 0;
          $this->sc_force_zero[] = 'valor';
      } 
      if (!empty($this->field_config['valor']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_mon']); 
          nm_limpa_valor($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp']) ; 
          if ('.' == substr($this->valor, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor, 1)))
              {
                  $this->valor = '';
              }
              else
              {
                  $this->valor = '0' . $this->valor;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->valor) > $iTestSize)  
              { 
                  $Campos_Crit .= "VR. CANON: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor']))
                  {
                      $Campos_Erros['valor'] = array();
                  }
                  $Campos_Erros['valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor']) || !is_array($this->NM_ajax_info['errList']['valor']))
                  {
                      $this->NM_ajax_info['errList']['valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "VR. CANON; " ; 
                  if (!isset($Campos_Erros['valor']))
                  {
                      $Campos_Erros['valor'] = array();
                  }
                  $Campos_Erros['valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor']) || !is_array($this->NM_ajax_info['errList']['valor']))
                  {
                      $this->NM_ajax_info['errList']['valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valor

    function ValidateField_admoninmueble(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->admoninmueble == "")  
      { 
          $this->admoninmueble = 0;
          $this->sc_force_zero[] = 'admoninmueble';
      } 
      if (!empty($this->field_config['admoninmueble']['symbol_dec']))
      {
          $this->sc_remove_currency($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp'], $this->field_config['admoninmueble']['symbol_mon']); 
          nm_limpa_valor($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp']) ; 
          if ('.' == substr($this->admoninmueble, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->admoninmueble, 1)))
              {
                  $this->admoninmueble = '';
              }
              else
              {
                  $this->admoninmueble = '0' . $this->admoninmueble;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->admoninmueble != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->admoninmueble) > $iTestSize)  
              { 
                  $Campos_Crit .= "VR. ADMON: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['admoninmueble']))
                  {
                      $Campos_Erros['admoninmueble'] = array();
                  }
                  $Campos_Erros['admoninmueble'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['admoninmueble']) || !is_array($this->NM_ajax_info['errList']['admoninmueble']))
                  {
                      $this->NM_ajax_info['errList']['admoninmueble'] = array();
                  }
                  $this->NM_ajax_info['errList']['admoninmueble'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->admoninmueble, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "VR. ADMON; " ; 
                  if (!isset($Campos_Erros['admoninmueble']))
                  {
                      $Campos_Erros['admoninmueble'] = array();
                  }
                  $Campos_Erros['admoninmueble'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['admoninmueble']) || !is_array($this->NM_ajax_info['errList']['admoninmueble']))
                  {
                      $this->NM_ajax_info['errList']['admoninmueble'] = array();
                  }
                  $this->NM_ajax_info['errList']['admoninmueble'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_admoninmueble

    function ValidateField_servicio_publico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->servicio_publico == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->servicio_publico))
          {
              $x = 0; 
              $this->servicio_publico_1 = array(); 
              foreach ($this->servicio_publico as $ind => $dados_servicio_publico_1 ) 
              {
                  if ($dados_servicio_publico_1 != "") 
                  {
                      $this->servicio_publico_1[] = $dados_servicio_publico_1;
                  } 
              } 
              $this->servicio_publico = ""; 
              foreach ($this->servicio_publico_1 as $dados_servicio_publico_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->servicio_publico .= ";";
                   } 
                   $this->servicio_publico .= $dados_servicio_publico_1;
                   $x++ ; 
              } 
          } 
      } 
    } // ValidateField_servicio_publico

    function ValidateField_comision(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->comision == "")  
      { 
          $this->comision = 0;
          $this->sc_force_zero[] = 'comision';
      } 
      if (!empty($this->field_config['comision']['symbol_dec']))
      {
          nm_limpa_valor($this->comision, $this->field_config['comision']['symbol_dec'], $this->field_config['comision']['symbol_grp']) ; 
          if ('.' == substr($this->comision, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->comision, 1)))
              {
                  $this->comision = '';
              }
              else
              {
                  $this->comision = '0' . $this->comision;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->comision != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->comision) > $iTestSize)  
              { 
                  $Campos_Crit .= "COMISION DEL ARRENDAMIENTO(%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['comision']))
                  {
                      $Campos_Erros['comision'] = array();
                  }
                  $Campos_Erros['comision'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['comision']) || !is_array($this->NM_ajax_info['errList']['comision']))
                  {
                      $this->NM_ajax_info['errList']['comision'] = array();
                  }
                  $this->NM_ajax_info['errList']['comision'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->comision, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "COMISION DEL ARRENDAMIENTO(%); " ; 
                  if (!isset($Campos_Erros['comision']))
                  {
                      $Campos_Erros['comision'] = array();
                  }
                  $Campos_Erros['comision'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['comision']) || !is_array($this->NM_ajax_info['errList']['comision']))
                  {
                      $this->NM_ajax_info['errList']['comision'] = array();
                  }
                  $this->NM_ajax_info['errList']['comision'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_comision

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
              $iTestSize = 12;
              if (strlen($this->iva) > $iTestSize)  
              { 
                  $Campos_Crit .= "IVA SOBRE LA COMISION (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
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
              if ($teste_validade->Valor($this->iva, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "IVA SOBRE LA COMISION (%); " ; 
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

    function ValidateField_seguro_inmobiliario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->seguro_inmobiliario == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->seguro_inmobiliario == "")  
      { 
          $this->seguro_inmobiliario = 0;
          $this->sc_force_zero[] = 'seguro_inmobiliario';
      } 
      if ($this->seguro_inmobiliario != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario']) && !in_array($this->seguro_inmobiliario, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['seguro_inmobiliario']))
              {
                  $Campos_Erros['seguro_inmobiliario'] = array();
              }
              $Campos_Erros['seguro_inmobiliario'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['seguro_inmobiliario']) || !is_array($this->NM_ajax_info['errList']['seguro_inmobiliario']))
              {
                  $this->NM_ajax_info['errList']['seguro_inmobiliario'] = array();
              }
              $this->NM_ajax_info['errList']['seguro_inmobiliario'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_seguro_inmobiliario

    function ValidateField_nombre_seguro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->nombre_seguro) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']) && !in_array($this->nombre_seguro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['nombre_seguro']))
                   {
                       $Campos_Erros['nombre_seguro'] = array();
                   }
                   $Campos_Erros['nombre_seguro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['nombre_seguro']) || !is_array($this->NM_ajax_info['errList']['nombre_seguro']))
                   {
                       $this->NM_ajax_info['errList']['nombre_seguro'] = array();
                   }
                   $this->NM_ajax_info['errList']['nombre_seguro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_nombre_seguro

    function ValidateField_porcentaje_seguro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->porcentaje_seguro == "")  
      { 
          $this->porcentaje_seguro = 0;
          $this->sc_force_zero[] = 'porcentaje_seguro';
      } 
      if (!empty($this->field_config['porcentaje_seguro']['symbol_dec']))
      {
          nm_limpa_valor($this->porcentaje_seguro, $this->field_config['porcentaje_seguro']['symbol_dec'], $this->field_config['porcentaje_seguro']['symbol_grp']) ; 
          if ('.' == substr($this->porcentaje_seguro, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->porcentaje_seguro, 1)))
              {
                  $this->porcentaje_seguro = '';
              }
              else
              {
                  $this->porcentaje_seguro = '0' . $this->porcentaje_seguro;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->porcentaje_seguro != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->porcentaje_seguro) > $iTestSize)  
              { 
                  $Campos_Crit .= "DSCTO. GARANTIA INMOBILIARIA (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['porcentaje_seguro']))
                  {
                      $Campos_Erros['porcentaje_seguro'] = array();
                  }
                  $Campos_Erros['porcentaje_seguro'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_seguro']) || !is_array($this->NM_ajax_info['errList']['porcentaje_seguro']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_seguro'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_seguro'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->porcentaje_seguro, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "DSCTO. GARANTIA INMOBILIARIA (%); " ; 
                  if (!isset($Campos_Erros['porcentaje_seguro']))
                  {
                      $Campos_Erros['porcentaje_seguro'] = array();
                  }
                  $Campos_Erros['porcentaje_seguro'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_seguro']) || !is_array($this->NM_ajax_info['errList']['porcentaje_seguro']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_seguro'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_seguro'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_porcentaje_seguro

    function ValidateField_empleados_id_empleado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->empleados_id_empleado, $this->field_config['empleados_id_empleado']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->empleados_id_empleado != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->empleados_id_empleado) > $iTestSize)  
              { 
                  $Campos_Crit .= "EMPLEADO RESPONSABLE: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['empleados_id_empleado']))
                  {
                      $Campos_Erros['empleados_id_empleado'] = array();
                  }
                  $Campos_Erros['empleados_id_empleado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['empleados_id_empleado']) || !is_array($this->NM_ajax_info['errList']['empleados_id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['empleados_id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['empleados_id_empleado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->empleados_id_empleado, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "EMPLEADO RESPONSABLE; " ; 
                  if (!isset($Campos_Erros['empleados_id_empleado']))
                  {
                      $Campos_Erros['empleados_id_empleado'] = array();
                  }
                  $Campos_Erros['empleados_id_empleado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['empleados_id_empleado']) || !is_array($this->NM_ajax_info['errList']['empleados_id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['empleados_id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['empleados_id_empleado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['empleados_id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['empleados_id_empleado'] == "on") 
           { 
              $Campos_Falta[] = "EMPLEADO RESPONSABLE" ; 
              if (!isset($Campos_Erros['empleados_id_empleado']))
              {
                  $Campos_Erros['empleados_id_empleado'] = array();
              }
              $Campos_Erros['empleados_id_empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['empleados_id_empleado']) || !is_array($this->NM_ajax_info['errList']['empleados_id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['empleados_id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['empleados_id_empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_empleados_id_empleado

    function ValidateField_estadoinmueble(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->estadoinmueble) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']) && !in_array($this->estadoinmueble, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['estadoinmueble']))
                   {
                       $Campos_Erros['estadoinmueble'] = array();
                   }
                   $Campos_Erros['estadoinmueble'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['estadoinmueble']) || !is_array($this->NM_ajax_info['errList']['estadoinmueble']))
                   {
                       $this->NM_ajax_info['errList']['estadoinmueble'] = array();
                   }
                   $this->NM_ajax_info['errList']['estadoinmueble'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_estadoinmueble

    function ValidateField_propietario_id_propietario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->propietario_id_propietario, $this->field_config['propietario_id_propietario']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->propietario_id_propietario != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->propietario_id_propietario) > $iTestSize)  
              { 
                  $Campos_Crit .= "PROPIETARIO: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['propietario_id_propietario']))
                  {
                      $Campos_Erros['propietario_id_propietario'] = array();
                  }
                  $Campos_Erros['propietario_id_propietario'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['propietario_id_propietario']) || !is_array($this->NM_ajax_info['errList']['propietario_id_propietario']))
                  {
                      $this->NM_ajax_info['errList']['propietario_id_propietario'] = array();
                  }
                  $this->NM_ajax_info['errList']['propietario_id_propietario'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->propietario_id_propietario, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "PROPIETARIO; " ; 
                  if (!isset($Campos_Erros['propietario_id_propietario']))
                  {
                      $Campos_Erros['propietario_id_propietario'] = array();
                  }
                  $Campos_Erros['propietario_id_propietario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['propietario_id_propietario']) || !is_array($this->NM_ajax_info['errList']['propietario_id_propietario']))
                  {
                      $this->NM_ajax_info['errList']['propietario_id_propietario'] = array();
                  }
                  $this->NM_ajax_info['errList']['propietario_id_propietario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propietario_id_propietario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propietario_id_propietario'] == "on") 
           { 
              $Campos_Falta[] = "PROPIETARIO" ; 
              if (!isset($Campos_Erros['propietario_id_propietario']))
              {
                  $Campos_Erros['propietario_id_propietario'] = array();
              }
              $Campos_Erros['propietario_id_propietario'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['propietario_id_propietario']) || !is_array($this->NM_ajax_info['errList']['propietario_id_propietario']))
                  {
                      $this->NM_ajax_info['errList']['propietario_id_propietario'] = array();
                  }
                  $this->NM_ajax_info['errList']['propietario_id_propietario'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_propietario_id_propietario

    function ValidateField_metros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->metros == "")  
      { 
          $this->metros = 0;
          $this->sc_force_zero[] = 'metros';
      } 
      nm_limpa_numero($this->metros, $this->field_config['metros']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->metros != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->metros) > $iTestSize)  
              { 
                  $Campos_Crit .= "Área (m2): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['metros']))
                  {
                      $Campos_Erros['metros'] = array();
                  }
                  $Campos_Erros['metros'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['metros']) || !is_array($this->NM_ajax_info['errList']['metros']))
                  {
                      $this->NM_ajax_info['errList']['metros'] = array();
                  }
                  $this->NM_ajax_info['errList']['metros'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->metros, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Área (m2); " ; 
                  if (!isset($Campos_Erros['metros']))
                  {
                      $Campos_Erros['metros'] = array();
                  }
                  $Campos_Erros['metros'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['metros']) || !is_array($this->NM_ajax_info['errList']['metros']))
                  {
                      $this->NM_ajax_info['errList']['metros'] = array();
                  }
                  $this->NM_ajax_info['errList']['metros'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_metros

    function ValidateField_comedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->comedor == "")  
      { 
          $this->comedor = 0;
          $this->sc_force_zero[] = 'comedor';
      } 
      nm_limpa_numero($this->comedor, $this->field_config['comedor']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->comedor != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->comedor) > $iTestSize)  
              { 
                  $Campos_Crit .= "Comedor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['comedor']))
                  {
                      $Campos_Erros['comedor'] = array();
                  }
                  $Campos_Erros['comedor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['comedor']) || !is_array($this->NM_ajax_info['errList']['comedor']))
                  {
                      $this->NM_ajax_info['errList']['comedor'] = array();
                  }
                  $this->NM_ajax_info['errList']['comedor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->comedor, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Comedor; " ; 
                  if (!isset($Campos_Erros['comedor']))
                  {
                      $Campos_Erros['comedor'] = array();
                  }
                  $Campos_Erros['comedor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['comedor']) || !is_array($this->NM_ajax_info['errList']['comedor']))
                  {
                      $this->NM_ajax_info['errList']['comedor'] = array();
                  }
                  $this->NM_ajax_info['errList']['comedor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_comedor

    function ValidateField_estudio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->estudio) > 255) 
          { 
              $Campos_Crit .= "Estudio " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['estudio']))
              {
                  $Campos_Erros['estudio'] = array();
              }
              $Campos_Erros['estudio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['estudio']) || !is_array($this->NM_ajax_info['errList']['estudio']))
              {
                  $this->NM_ajax_info['errList']['estudio'] = array();
              }
              $this->NM_ajax_info['errList']['estudio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_estudio

    function ValidateField_piscina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->piscina == "")  
      { 
          $this->piscina = 0;
          $this->sc_force_zero[] = 'piscina';
      } 
      nm_limpa_numero($this->piscina, $this->field_config['piscina']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->piscina != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->piscina) > $iTestSize)  
              { 
                  $Campos_Crit .= "Piscina: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['piscina']))
                  {
                      $Campos_Erros['piscina'] = array();
                  }
                  $Campos_Erros['piscina'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['piscina']) || !is_array($this->NM_ajax_info['errList']['piscina']))
                  {
                      $this->NM_ajax_info['errList']['piscina'] = array();
                  }
                  $this->NM_ajax_info['errList']['piscina'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->piscina, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Piscina; " ; 
                  if (!isset($Campos_Erros['piscina']))
                  {
                      $Campos_Erros['piscina'] = array();
                  }
                  $Campos_Erros['piscina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['piscina']) || !is_array($this->NM_ajax_info['errList']['piscina']))
                  {
                      $this->NM_ajax_info['errList']['piscina'] = array();
                  }
                  $this->NM_ajax_info['errList']['piscina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_piscina

    function ValidateField_dormitorios(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dormitorios == "")  
      { 
          $this->dormitorios = 0;
          $this->sc_force_zero[] = 'dormitorios';
      } 
      nm_limpa_numero($this->dormitorios, $this->field_config['dormitorios']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dormitorios != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->dormitorios) > $iTestSize)  
              { 
                  $Campos_Crit .= "Dormitorios: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dormitorios']))
                  {
                      $Campos_Erros['dormitorios'] = array();
                  }
                  $Campos_Erros['dormitorios'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dormitorios']) || !is_array($this->NM_ajax_info['errList']['dormitorios']))
                  {
                      $this->NM_ajax_info['errList']['dormitorios'] = array();
                  }
                  $this->NM_ajax_info['errList']['dormitorios'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dormitorios, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Dormitorios; " ; 
                  if (!isset($Campos_Erros['dormitorios']))
                  {
                      $Campos_Erros['dormitorios'] = array();
                  }
                  $Campos_Erros['dormitorios'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dormitorios']) || !is_array($this->NM_ajax_info['errList']['dormitorios']))
                  {
                      $this->NM_ajax_info['errList']['dormitorios'] = array();
                  }
                  $this->NM_ajax_info['errList']['dormitorios'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_dormitorios

    function ValidateField_cocina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->cocina == "")  
      { 
          $this->cocina = 0;
          $this->sc_force_zero[] = 'cocina';
      } 
      nm_limpa_numero($this->cocina, $this->field_config['cocina']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cocina != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->cocina) > $iTestSize)  
              { 
                  $Campos_Crit .= "Cocina: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cocina']))
                  {
                      $Campos_Erros['cocina'] = array();
                  }
                  $Campos_Erros['cocina'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cocina']) || !is_array($this->NM_ajax_info['errList']['cocina']))
                  {
                      $this->NM_ajax_info['errList']['cocina'] = array();
                  }
                  $this->NM_ajax_info['errList']['cocina'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cocina, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Cocina; " ; 
                  if (!isset($Campos_Erros['cocina']))
                  {
                      $Campos_Erros['cocina'] = array();
                  }
                  $Campos_Erros['cocina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cocina']) || !is_array($this->NM_ajax_info['errList']['cocina']))
                  {
                      $this->NM_ajax_info['errList']['cocina'] = array();
                  }
                  $this->NM_ajax_info['errList']['cocina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_cocina

    function ValidateField_terraza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->terraza == "")  
      { 
          $this->terraza = 0;
          $this->sc_force_zero[] = 'terraza';
      } 
      nm_limpa_numero($this->terraza, $this->field_config['terraza']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->terraza != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->terraza) > $iTestSize)  
              { 
                  $Campos_Crit .= "Terraza: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['terraza']))
                  {
                      $Campos_Erros['terraza'] = array();
                  }
                  $Campos_Erros['terraza'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['terraza']) || !is_array($this->NM_ajax_info['errList']['terraza']))
                  {
                      $this->NM_ajax_info['errList']['terraza'] = array();
                  }
                  $this->NM_ajax_info['errList']['terraza'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->terraza, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Terraza; " ; 
                  if (!isset($Campos_Erros['terraza']))
                  {
                      $Campos_Erros['terraza'] = array();
                  }
                  $Campos_Erros['terraza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['terraza']) || !is_array($this->NM_ajax_info['errList']['terraza']))
                  {
                      $this->NM_ajax_info['errList']['terraza'] = array();
                  }
                  $this->NM_ajax_info['errList']['terraza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_terraza

    function ValidateField_garaje(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->garaje == "")  
      { 
          $this->garaje = 0;
          $this->sc_force_zero[] = 'garaje';
      } 
      nm_limpa_numero($this->garaje, $this->field_config['garaje']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->garaje != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->garaje) > $iTestSize)  
              { 
                  $Campos_Crit .= "Garajes: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['garaje']))
                  {
                      $Campos_Erros['garaje'] = array();
                  }
                  $Campos_Erros['garaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['garaje']) || !is_array($this->NM_ajax_info['errList']['garaje']))
                  {
                      $this->NM_ajax_info['errList']['garaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['garaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->garaje, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Garajes; " ; 
                  if (!isset($Campos_Erros['garaje']))
                  {
                      $Campos_Erros['garaje'] = array();
                  }
                  $Campos_Erros['garaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['garaje']) || !is_array($this->NM_ajax_info['errList']['garaje']))
                  {
                      $this->NM_ajax_info['errList']['garaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['garaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_garaje

    function ValidateField_banos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->banos == "")  
      { 
          $this->banos = 0;
          $this->sc_force_zero[] = 'banos';
      } 
      nm_limpa_numero($this->banos, $this->field_config['banos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->banos != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->banos) > $iTestSize)  
              { 
                  $Campos_Crit .= "Baños: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['banos']))
                  {
                      $Campos_Erros['banos'] = array();
                  }
                  $Campos_Erros['banos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['banos']) || !is_array($this->NM_ajax_info['errList']['banos']))
                  {
                      $this->NM_ajax_info['errList']['banos'] = array();
                  }
                  $this->NM_ajax_info['errList']['banos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->banos, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Baños; " ; 
                  if (!isset($Campos_Erros['banos']))
                  {
                      $Campos_Erros['banos'] = array();
                  }
                  $Campos_Erros['banos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['banos']) || !is_array($this->NM_ajax_info['errList']['banos']))
                  {
                      $this->NM_ajax_info['errList']['banos'] = array();
                  }
                  $this->NM_ajax_info['errList']['banos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_banos

    function ValidateField_hservicio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->hservicio) > 20) 
          { 
              $Campos_Crit .= "Hab. de Servicio " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['hservicio']))
              {
                  $Campos_Erros['hservicio'] = array();
              }
              $Campos_Erros['hservicio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['hservicio']) || !is_array($this->NM_ajax_info['errList']['hservicio']))
              {
                  $this->NM_ajax_info['errList']['hservicio'] = array();
              }
              $this->NM_ajax_info['errList']['hservicio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_hservicio

    function ValidateField_estrato(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estrato == "")  
      { 
          $this->estrato = 0;
          $this->sc_force_zero[] = 'estrato';
      } 
      nm_limpa_numero($this->estrato, $this->field_config['estrato']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->estrato != '')  
          { 
              $iTestSize = 6;
              if (strlen($this->estrato) > $iTestSize)  
              { 
                  $Campos_Crit .= "Estrato: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['estrato']))
                  {
                      $Campos_Erros['estrato'] = array();
                  }
                  $Campos_Erros['estrato'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['estrato']) || !is_array($this->NM_ajax_info['errList']['estrato']))
                  {
                      $this->NM_ajax_info['errList']['estrato'] = array();
                  }
                  $this->NM_ajax_info['errList']['estrato'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->estrato, 6, 0, 1, 6, "N") == false)  
              { 
                  $Campos_Crit .= "Estrato; " ; 
                  if (!isset($Campos_Erros['estrato']))
                  {
                      $Campos_Erros['estrato'] = array();
                  }
                  $Campos_Erros['estrato'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['estrato']) || !is_array($this->NM_ajax_info['errList']['estrato']))
                  {
                      $this->NM_ajax_info['errList']['estrato'] = array();
                  }
                  $this->NM_ajax_info['errList']['estrato'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_estrato

    function ValidateField_jardines(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->jardines == "")  
      { 
          $this->jardines = 0;
          $this->sc_force_zero[] = 'jardines';
      } 
      nm_limpa_numero($this->jardines, $this->field_config['jardines']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->jardines != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->jardines) > $iTestSize)  
              { 
                  $Campos_Crit .= "Jardines: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['jardines']))
                  {
                      $Campos_Erros['jardines'] = array();
                  }
                  $Campos_Erros['jardines'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['jardines']) || !is_array($this->NM_ajax_info['errList']['jardines']))
                  {
                      $this->NM_ajax_info['errList']['jardines'] = array();
                  }
                  $this->NM_ajax_info['errList']['jardines'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->jardines, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Jardines; " ; 
                  if (!isset($Campos_Erros['jardines']))
                  {
                      $Campos_Erros['jardines'] = array();
                  }
                  $Campos_Erros['jardines'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['jardines']) || !is_array($this->NM_ajax_info['errList']['jardines']))
                  {
                      $this->NM_ajax_info['errList']['jardines'] = array();
                  }
                  $this->NM_ajax_info['errList']['jardines'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_jardines

    function ValidateField_llaves(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->llaves == "")  
      { 
          $this->llaves = 0;
          $this->sc_force_zero[] = 'llaves';
      } 
      nm_limpa_numero($this->llaves, $this->field_config['llaves']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->llaves != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->llaves) > $iTestSize)  
              { 
                  $Campos_Crit .= "LLaves: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['llaves']))
                  {
                      $Campos_Erros['llaves'] = array();
                  }
                  $Campos_Erros['llaves'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['llaves']) || !is_array($this->NM_ajax_info['errList']['llaves']))
                  {
                      $this->NM_ajax_info['errList']['llaves'] = array();
                  }
                  $this->NM_ajax_info['errList']['llaves'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->llaves, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "LLaves; " ; 
                  if (!isset($Campos_Erros['llaves']))
                  {
                      $Campos_Erros['llaves'] = array();
                  }
                  $Campos_Erros['llaves'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['llaves']) || !is_array($this->NM_ajax_info['errList']['llaves']))
                  {
                      $this->NM_ajax_info['errList']['llaves'] = array();
                  }
                  $this->NM_ajax_info['errList']['llaves'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_llaves

    function ValidateField_patio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->patio == "")  
      { 
          $this->patio = 0;
          $this->sc_force_zero[] = 'patio';
      } 
      nm_limpa_numero($this->patio, $this->field_config['patio']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->patio != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->patio) > $iTestSize)  
              { 
                  $Campos_Crit .= "Patio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['patio']))
                  {
                      $Campos_Erros['patio'] = array();
                  }
                  $Campos_Erros['patio'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['patio']) || !is_array($this->NM_ajax_info['errList']['patio']))
                  {
                      $this->NM_ajax_info['errList']['patio'] = array();
                  }
                  $this->NM_ajax_info['errList']['patio'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->patio, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Patio; " ; 
                  if (!isset($Campos_Erros['patio']))
                  {
                      $Campos_Erros['patio'] = array();
                  }
                  $Campos_Erros['patio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['patio']) || !is_array($this->NM_ajax_info['errList']['patio']))
                  {
                      $this->NM_ajax_info['errList']['patio'] = array();
                  }
                  $this->NM_ajax_info['errList']['patio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_patio

    function ValidateField_ascensor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->ascensor == "")  
      { 
          $this->ascensor = 0;
          $this->sc_force_zero[] = 'ascensor';
      } 
      nm_limpa_numero($this->ascensor, $this->field_config['ascensor']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ascensor != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->ascensor) > $iTestSize)  
              { 
                  $Campos_Crit .= "Ascensor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ascensor']))
                  {
                      $Campos_Erros['ascensor'] = array();
                  }
                  $Campos_Erros['ascensor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ascensor']) || !is_array($this->NM_ajax_info['errList']['ascensor']))
                  {
                      $this->NM_ajax_info['errList']['ascensor'] = array();
                  }
                  $this->NM_ajax_info['errList']['ascensor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ascensor, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Ascensor; " ; 
                  if (!isset($Campos_Erros['ascensor']))
                  {
                      $Campos_Erros['ascensor'] = array();
                  }
                  $Campos_Erros['ascensor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ascensor']) || !is_array($this->NM_ajax_info['errList']['ascensor']))
                  {
                      $this->NM_ajax_info['errList']['ascensor'] = array();
                  }
                  $this->NM_ajax_info['errList']['ascensor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_ascensor

    function ValidateField_closet(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->closet == "")  
      { 
          $this->closet = 0;
          $this->sc_force_zero[] = 'closet';
      } 
      nm_limpa_numero($this->closet, $this->field_config['closet']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->closet != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->closet) > $iTestSize)  
              { 
                  $Campos_Crit .= "Closet: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['closet']))
                  {
                      $Campos_Erros['closet'] = array();
                  }
                  $Campos_Erros['closet'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['closet']) || !is_array($this->NM_ajax_info['errList']['closet']))
                  {
                      $this->NM_ajax_info['errList']['closet'] = array();
                  }
                  $this->NM_ajax_info['errList']['closet'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->closet, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Closet; " ; 
                  if (!isset($Campos_Erros['closet']))
                  {
                      $Campos_Erros['closet'] = array();
                  }
                  $Campos_Erros['closet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['closet']) || !is_array($this->NM_ajax_info['errList']['closet']))
                  {
                      $this->NM_ajax_info['errList']['closet'] = array();
                  }
                  $this->NM_ajax_info['errList']['closet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_closet

    function ValidateField_sala(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->sala == "")  
      { 
          $this->sala = 0;
          $this->sc_force_zero[] = 'sala';
      } 
      nm_limpa_numero($this->sala, $this->field_config['sala']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->sala != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->sala) > $iTestSize)  
              { 
                  $Campos_Crit .= "Sala: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['sala']))
                  {
                      $Campos_Erros['sala'] = array();
                  }
                  $Campos_Erros['sala'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['sala']) || !is_array($this->NM_ajax_info['errList']['sala']))
                  {
                      $this->NM_ajax_info['errList']['sala'] = array();
                  }
                  $this->NM_ajax_info['errList']['sala'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->sala, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Sala; " ; 
                  if (!isset($Campos_Erros['sala']))
                  {
                      $Campos_Erros['sala'] = array();
                  }
                  $Campos_Erros['sala'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['sala']) || !is_array($this->NM_ajax_info['errList']['sala']))
                  {
                      $this->NM_ajax_info['errList']['sala'] = array();
                  }
                  $this->NM_ajax_info['errList']['sala'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_sala

    function ValidateField_zlabores(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->zlabores == "")  
      { 
          $this->zlabores = 0;
          $this->sc_force_zero[] = 'zlabores';
      } 
      nm_limpa_numero($this->zlabores, $this->field_config['zlabores']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->zlabores != '')  
          { 
              $iTestSize = 10;
              if (strlen($this->zlabores) > $iTestSize)  
              { 
                  $Campos_Crit .= "Zona de Labores: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['zlabores']))
                  {
                      $Campos_Erros['zlabores'] = array();
                  }
                  $Campos_Erros['zlabores'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['zlabores']) || !is_array($this->NM_ajax_info['errList']['zlabores']))
                  {
                      $this->NM_ajax_info['errList']['zlabores'] = array();
                  }
                  $this->NM_ajax_info['errList']['zlabores'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->zlabores, 10, 0, -0, 9999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Zona de Labores; " ; 
                  if (!isset($Campos_Erros['zlabores']))
                  {
                      $Campos_Erros['zlabores'] = array();
                  }
                  $Campos_Erros['zlabores'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['zlabores']) || !is_array($this->NM_ajax_info['errList']['zlabores']))
                  {
                      $this->NM_ajax_info['errList']['zlabores'] = array();
                  }
                  $this->NM_ajax_info['errList']['zlabores'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_zlabores

    function ValidateField_observaciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observaciones) > 32767) 
          { 
              $Campos_Crit .= "Observaciones " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observaciones']))
              {
                  $Campos_Erros['observaciones'] = array();
              }
              $Campos_Erros['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observaciones']) || !is_array($this->NM_ajax_info['errList']['observaciones']))
              {
                  $this->NM_ajax_info['errList']['observaciones'] = array();
              }
              $this->NM_ajax_info['errList']['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observaciones

    function ValidateField_fotos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $bMU_addingFiles = false;
        $bMU_hasFiles    = false;
        if ($this->nmgp_opcao != "excluir")
        {
          if ('' != trim($this->ul_info_fotos))
          {
              $aUlList = explode('@scl@', $this->ul_info_fotos);
              foreach ($aUlList as $sUlItem)
              {
                  $aUlInfo = explode('@sci@', $sUlItem);
                  if ('add' == $aUlInfo[0] && !$teste_validade->ArqExtensao($aUlInfo[1], array()))
                  {
                      $Campos_Crit .= "fotos: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                      if (!isset($Campos_Erros['fotos']))
                      {
                          $Campos_Erros['fotos'] = array();
                      }
                      $Campos_Erros['fotos'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                      if (!isset($this->NM_ajax_info['errList']['fotos']) || !is_array($this->NM_ajax_info['errList']['fotos']))
                      {
                          $this->NM_ajax_info['errList']['fotos'] = array();
                      }
                      $this->NM_ajax_info['errList']['fotos'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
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
              $old_value_id_inmuebles = $this->id_inmuebles;
              $old_value_fechaingreso = $this->fechaingreso;
              $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
              $old_value_valor = $this->valor;
              $old_value_admoninmueble = $this->admoninmueble;
              $old_value_comision = $this->comision;
              $old_value_iva = $this->iva;
              $old_value_porcentaje_seguro = $this->porcentaje_seguro;
              $old_value_empleados_id_empleado = $this->empleados_id_empleado;
              $old_value_propietario_id_propietario = $this->propietario_id_propietario;
              $old_value_metros = $this->metros;
              $old_value_comedor = $this->comedor;
              $old_value_piscina = $this->piscina;
              $old_value_dormitorios = $this->dormitorios;
              $old_value_cocina = $this->cocina;
              $old_value_terraza = $this->terraza;
              $old_value_garaje = $this->garaje;
              $old_value_banos = $this->banos;
              $old_value_estrato = $this->estrato;
              $old_value_jardines = $this->jardines;
              $old_value_llaves = $this->llaves;
              $old_value_patio = $this->patio;
              $old_value_ascensor = $this->ascensor;
              $old_value_closet = $this->closet;
              $old_value_sala = $this->sala;
              $old_value_zlabores = $this->zlabores;
              $this->nm_tira_formatacao();
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT COUNT(*) AS countTest FROM fotografias WHERE ID_Inmueble = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->id_inmuebles = $old_value_id_inmuebles;
              $this->fechaingreso = $old_value_fechaingreso;
              $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
              $this->valor = $old_value_valor;
              $this->admoninmueble = $old_value_admoninmueble;
              $this->comision = $old_value_comision;
              $this->iva = $old_value_iva;
              $this->porcentaje_seguro = $old_value_porcentaje_seguro;
              $this->empleados_id_empleado = $old_value_empleados_id_empleado;
              $this->propietario_id_propietario = $old_value_propietario_id_propietario;
              $this->metros = $old_value_metros;
              $this->comedor = $old_value_comedor;
              $this->piscina = $old_value_piscina;
              $this->dormitorios = $old_value_dormitorios;
              $this->cocina = $old_value_cocina;
              $this->terraza = $old_value_terraza;
              $this->garaje = $old_value_garaje;
              $this->banos = $old_value_banos;
              $this->estrato = $old_value_estrato;
              $this->jardines = $old_value_jardines;
              $this->llaves = $old_value_llaves;
              $this->patio = $old_value_patio;
              $this->ascensor = $old_value_ascensor;
              $this->closet = $old_value_closet;
              $this->sala = $old_value_sala;
              $this->zlabores = $old_value_zlabores;
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                  exit;
              }
              $bMU_hasFiles = $rs_mu->fields[0] > 0;
              $rs_mu->Close();
          }
        }
    } // ValidateField_fotos

    function ValidateField_doc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
                  if ('add' == $aUlInfo[0] && !$teste_validade->ArqExtensao($aUlInfo[1], array()))
                  {
                      $Campos_Crit .= ": " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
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
              $old_value_id_inmuebles = $this->id_inmuebles;
              $old_value_fechaingreso = $this->fechaingreso;
              $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
              $old_value_valor = $this->valor;
              $old_value_admoninmueble = $this->admoninmueble;
              $old_value_comision = $this->comision;
              $old_value_iva = $this->iva;
              $old_value_porcentaje_seguro = $this->porcentaje_seguro;
              $old_value_empleados_id_empleado = $this->empleados_id_empleado;
              $old_value_propietario_id_propietario = $this->propietario_id_propietario;
              $old_value_metros = $this->metros;
              $old_value_comedor = $this->comedor;
              $old_value_piscina = $this->piscina;
              $old_value_dormitorios = $this->dormitorios;
              $old_value_cocina = $this->cocina;
              $old_value_terraza = $this->terraza;
              $old_value_garaje = $this->garaje;
              $old_value_banos = $this->banos;
              $old_value_estrato = $this->estrato;
              $old_value_jardines = $this->jardines;
              $old_value_llaves = $this->llaves;
              $old_value_patio = $this->patio;
              $old_value_ascensor = $this->ascensor;
              $old_value_closet = $this->closet;
              $old_value_sala = $this->sala;
              $old_value_zlabores = $this->zlabores;
              $this->nm_tira_formatacao();
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT COUNT(*) AS countTest FROM documentosinmueble WHERE id_inmuebledoc = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->id_inmuebles = $old_value_id_inmuebles;
              $this->fechaingreso = $old_value_fechaingreso;
              $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
              $this->valor = $old_value_valor;
              $this->admoninmueble = $old_value_admoninmueble;
              $this->comision = $old_value_comision;
              $this->iva = $old_value_iva;
              $this->porcentaje_seguro = $old_value_porcentaje_seguro;
              $this->empleados_id_empleado = $old_value_empleados_id_empleado;
              $this->propietario_id_propietario = $old_value_propietario_id_propietario;
              $this->metros = $old_value_metros;
              $this->comedor = $old_value_comedor;
              $this->piscina = $old_value_piscina;
              $this->dormitorios = $old_value_dormitorios;
              $this->cocina = $old_value_cocina;
              $this->terraza = $old_value_terraza;
              $this->garaje = $old_value_garaje;
              $this->banos = $old_value_banos;
              $this->estrato = $old_value_estrato;
              $this->jardines = $old_value_jardines;
              $this->llaves = $old_value_llaves;
              $this->patio = $old_value_patio;
              $this->ascensor = $old_value_ascensor;
              $this->closet = $old_value_closet;
              $this->sala = $old_value_sala;
              $this->zlabores = $old_value_zlabores;
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                  exit;
              }
              $bMU_hasFiles = $rs_mu->fields[0] > 0;
              $rs_mu->Close();
          }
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
    $this->nmgp_dados_form['id_inmuebles'] = $this->id_inmuebles;
    $this->nmgp_dados_form['fechaingreso'] = $this->fechaingreso;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['operacion'] = $this->operacion;
    $this->nmgp_dados_form['ubicacion_id_ubicacion'] = $this->ubicacion_id_ubicacion;
    $this->nmgp_dados_form['area_id_zona'] = $this->area_id_zona;
    $this->nmgp_dados_form['propiedad_id_propiedad'] = $this->propiedad_id_propiedad;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['destino'] = $this->destino;
    $this->nmgp_dados_form['mat_inmo'] = $this->mat_inmo;
    $this->nmgp_dados_form['cedula_cat'] = $this->cedula_cat;
    $this->nmgp_dados_form['valor'] = $this->valor;
    $this->nmgp_dados_form['admoninmueble'] = $this->admoninmueble;
    $this->nmgp_dados_form['servicio_publico'] = $this->servicio_publico;
    $this->nmgp_dados_form['comision'] = $this->comision;
    $this->nmgp_dados_form['iva'] = $this->iva;
    $this->nmgp_dados_form['seguro_inmobiliario'] = $this->seguro_inmobiliario;
    $this->nmgp_dados_form['nombre_seguro'] = $this->nombre_seguro;
    $this->nmgp_dados_form['porcentaje_seguro'] = $this->porcentaje_seguro;
    $this->nmgp_dados_form['empleados_id_empleado'] = $this->empleados_id_empleado;
    $this->nmgp_dados_form['estadoinmueble'] = $this->estadoinmueble;
    $this->nmgp_dados_form['propietario_id_propietario'] = $this->propietario_id_propietario;
    $this->nmgp_dados_form['metros'] = $this->metros;
    $this->nmgp_dados_form['comedor'] = $this->comedor;
    $this->nmgp_dados_form['estudio'] = $this->estudio;
    $this->nmgp_dados_form['piscina'] = $this->piscina;
    $this->nmgp_dados_form['dormitorios'] = $this->dormitorios;
    $this->nmgp_dados_form['cocina'] = $this->cocina;
    $this->nmgp_dados_form['terraza'] = $this->terraza;
    $this->nmgp_dados_form['garaje'] = $this->garaje;
    $this->nmgp_dados_form['banos'] = $this->banos;
    $this->nmgp_dados_form['hservicio'] = $this->hservicio;
    $this->nmgp_dados_form['estrato'] = $this->estrato;
    $this->nmgp_dados_form['jardines'] = $this->jardines;
    $this->nmgp_dados_form['llaves'] = $this->llaves;
    $this->nmgp_dados_form['patio'] = $this->patio;
    $this->nmgp_dados_form['ascensor'] = $this->ascensor;
    $this->nmgp_dados_form['closet'] = $this->closet;
    $this->nmgp_dados_form['sala'] = $this->sala;
    $this->nmgp_dados_form['zlabores'] = $this->zlabores;
    $this->nmgp_dados_form['observaciones'] = $this->observaciones;
    $this->nmgp_dados_form['fotos'] = $this->fotos;
    $this->nmgp_dados_form['doc'] = $this->doc;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->id_inmuebles, $this->field_config['id_inmuebles']['symbol_grp']) ; 
      nm_limpa_data($this->fechaingreso, $this->field_config['fechaingreso']['date_sep']) ; 
      nm_limpa_numero($this->ubicacion_id_ubicacion, $this->field_config['ubicacion_id_ubicacion']['symbol_grp']) ; 
      if (!empty($this->field_config['valor']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_mon']);
         nm_limpa_valor($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp']);
      }
      if (!empty($this->field_config['admoninmueble']['symbol_dec']))
      {
         $this->sc_remove_currency($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp'], $this->field_config['admoninmueble']['symbol_mon']);
         nm_limpa_valor($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp']);
      }
      if (!empty($this->field_config['comision']['symbol_dec']))
      {
         nm_limpa_valor($this->comision, $this->field_config['comision']['symbol_dec'], $this->field_config['comision']['symbol_grp']);
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
         nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
      }
      if (!empty($this->field_config['porcentaje_seguro']['symbol_dec']))
      {
         nm_limpa_valor($this->porcentaje_seguro, $this->field_config['porcentaje_seguro']['symbol_dec'], $this->field_config['porcentaje_seguro']['symbol_grp']);
      }
      nm_limpa_numero($this->empleados_id_empleado, $this->field_config['empleados_id_empleado']['symbol_grp']) ; 
      nm_limpa_numero($this->propietario_id_propietario, $this->field_config['propietario_id_propietario']['symbol_grp']) ; 
      nm_limpa_numero($this->metros, $this->field_config['metros']['symbol_grp']) ; 
      nm_limpa_numero($this->comedor, $this->field_config['comedor']['symbol_grp']) ; 
      nm_limpa_numero($this->piscina, $this->field_config['piscina']['symbol_grp']) ; 
      nm_limpa_numero($this->dormitorios, $this->field_config['dormitorios']['symbol_grp']) ; 
      nm_limpa_numero($this->cocina, $this->field_config['cocina']['symbol_grp']) ; 
      nm_limpa_numero($this->terraza, $this->field_config['terraza']['symbol_grp']) ; 
      nm_limpa_numero($this->garaje, $this->field_config['garaje']['symbol_grp']) ; 
      nm_limpa_numero($this->banos, $this->field_config['banos']['symbol_grp']) ; 
      nm_limpa_numero($this->estrato, $this->field_config['estrato']['symbol_grp']) ; 
      nm_limpa_numero($this->jardines, $this->field_config['jardines']['symbol_grp']) ; 
      nm_limpa_numero($this->llaves, $this->field_config['llaves']['symbol_grp']) ; 
      nm_limpa_numero($this->patio, $this->field_config['patio']['symbol_grp']) ; 
      nm_limpa_numero($this->ascensor, $this->field_config['ascensor']['symbol_grp']) ; 
      nm_limpa_numero($this->closet, $this->field_config['closet']['symbol_grp']) ; 
      nm_limpa_numero($this->sala, $this->field_config['sala']['symbol_grp']) ; 
      nm_limpa_numero($this->zlabores, $this->field_config['zlabores']['symbol_grp']) ; 
   }
   function nm_tira_formatacao_id_inmuebles($Val_in)
   {
      nm_limpa_numero($Val_in, $this->field_config['id_inmuebles']['symbol_grp']) ; 
      return $Val_in;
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
      if ($Nome_Campo == "id_inmuebles")
      {
          nm_limpa_numero($this->id_inmuebles, $this->field_config['id_inmuebles']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ubicacion_id_ubicacion")
      {
          nm_limpa_numero($this->ubicacion_id_ubicacion, $this->field_config['ubicacion_id_ubicacion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor")
      {
          if (!empty($this->field_config['valor']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_mon']);
             nm_limpa_valor($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "admoninmueble")
      {
          if (!empty($this->field_config['admoninmueble']['symbol_dec']))
          {
             $this->sc_remove_currency($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp'], $this->field_config['admoninmueble']['symbol_mon']);
             nm_limpa_valor($this->admoninmueble, $this->field_config['admoninmueble']['symbol_dec'], $this->field_config['admoninmueble']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "comision")
      {
          if (!empty($this->field_config['comision']['symbol_dec']))
          {
             nm_limpa_valor($this->comision, $this->field_config['comision']['symbol_dec'], $this->field_config['comision']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva")
      {
          if (!empty($this->field_config['iva']['symbol_dec']))
          {
             nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "porcentaje_seguro")
      {
          if (!empty($this->field_config['porcentaje_seguro']['symbol_dec']))
          {
             nm_limpa_valor($this->porcentaje_seguro, $this->field_config['porcentaje_seguro']['symbol_dec'], $this->field_config['porcentaje_seguro']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "empleados_id_empleado")
      {
          nm_limpa_numero($this->empleados_id_empleado, $this->field_config['empleados_id_empleado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "propietario_id_propietario")
      {
          nm_limpa_numero($this->propietario_id_propietario, $this->field_config['propietario_id_propietario']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "metros")
      {
          nm_limpa_numero($this->metros, $this->field_config['metros']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "comedor")
      {
          nm_limpa_numero($this->comedor, $this->field_config['comedor']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "piscina")
      {
          nm_limpa_numero($this->piscina, $this->field_config['piscina']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dormitorios")
      {
          nm_limpa_numero($this->dormitorios, $this->field_config['dormitorios']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cocina")
      {
          nm_limpa_numero($this->cocina, $this->field_config['cocina']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "terraza")
      {
          nm_limpa_numero($this->terraza, $this->field_config['terraza']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "garaje")
      {
          nm_limpa_numero($this->garaje, $this->field_config['garaje']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "banos")
      {
          nm_limpa_numero($this->banos, $this->field_config['banos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estrato")
      {
          nm_limpa_numero($this->estrato, $this->field_config['estrato']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "jardines")
      {
          nm_limpa_numero($this->jardines, $this->field_config['jardines']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "llaves")
      {
          nm_limpa_numero($this->llaves, $this->field_config['llaves']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "patio")
      {
          nm_limpa_numero($this->patio, $this->field_config['patio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ascensor")
      {
          nm_limpa_numero($this->ascensor, $this->field_config['ascensor']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "closet")
      {
          nm_limpa_numero($this->closet, $this->field_config['closet']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "sala")
      {
          nm_limpa_numero($this->sala, $this->field_config['sala']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "zlabores")
      {
          nm_limpa_numero($this->zlabores, $this->field_config['zlabores']['symbol_grp']) ; 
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
      if ('' !== $this->id_inmuebles || (!empty($format_fields) && isset($format_fields['id_inmuebles'])))
      {
          nmgp_Form_Num_Val($this->id_inmuebles, $this->field_config['id_inmuebles']['symbol_grp'], $this->field_config['id_inmuebles']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_inmuebles']['symbol_fmt']) ; 
      }
      if ((!empty($this->fechaingreso) && 'null' != $this->fechaingreso) || (!empty($format_fields) && isset($format_fields['fechaingreso'])))
      {
          nm_volta_data($this->fechaingreso, $this->field_config['fechaingreso']['date_format']) ; 
          nmgp_Form_Datas($this->fechaingreso, $this->field_config['fechaingreso']['date_format'], $this->field_config['fechaingreso']['date_sep']) ;  
      }
      elseif ('null' == $this->fechaingreso || '' == $this->fechaingreso)
      {
          $this->fechaingreso = '';
      }
      if ('' !== $this->ubicacion_id_ubicacion || (!empty($format_fields) && isset($format_fields['ubicacion_id_ubicacion'])))
      {
          nmgp_Form_Num_Val($this->ubicacion_id_ubicacion, $this->field_config['ubicacion_id_ubicacion']['symbol_grp'], $this->field_config['ubicacion_id_ubicacion']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['ubicacion_id_ubicacion']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor || (!empty($format_fields) && isset($format_fields['valor'])))
      {
          nmgp_Form_Num_Val($this->valor, $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valor']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valor']['symbol_mon'];
          $this->sc_add_currency($this->valor, $sMonSymb, $this->field_config['valor']['format_pos']); 
      }
      if ('' !== $this->admoninmueble || (!empty($format_fields) && isset($format_fields['admoninmueble'])))
      {
          nmgp_Form_Num_Val($this->admoninmueble, $this->field_config['admoninmueble']['symbol_grp'], $this->field_config['admoninmueble']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['admoninmueble']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['admoninmueble']['symbol_mon'];
          $this->sc_add_currency($this->admoninmueble, $sMonSymb, $this->field_config['admoninmueble']['format_pos']); 
      }
      if ('' !== $this->comision || (!empty($format_fields) && isset($format_fields['comision'])))
      {
          nmgp_Form_Num_Val($this->comision, $this->field_config['comision']['symbol_grp'], $this->field_config['comision']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['comision']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva || (!empty($format_fields) && isset($format_fields['iva'])))
      {
          nmgp_Form_Num_Val($this->iva, $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->porcentaje_seguro || (!empty($format_fields) && isset($format_fields['porcentaje_seguro'])))
      {
          nmgp_Form_Num_Val($this->porcentaje_seguro, $this->field_config['porcentaje_seguro']['symbol_grp'], $this->field_config['porcentaje_seguro']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['porcentaje_seguro']['symbol_fmt']) ; 
      }
      if ('' !== $this->empleados_id_empleado || (!empty($format_fields) && isset($format_fields['empleados_id_empleado'])))
      {
          nmgp_Form_Num_Val($this->empleados_id_empleado, $this->field_config['empleados_id_empleado']['symbol_grp'], $this->field_config['empleados_id_empleado']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['empleados_id_empleado']['symbol_fmt']) ; 
      }
      if ('' !== $this->propietario_id_propietario || (!empty($format_fields) && isset($format_fields['propietario_id_propietario'])))
      {
          nmgp_Form_Num_Val($this->propietario_id_propietario, $this->field_config['propietario_id_propietario']['symbol_grp'], $this->field_config['propietario_id_propietario']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['propietario_id_propietario']['symbol_fmt']) ; 
      }
      if ('' !== $this->metros || (!empty($format_fields) && isset($format_fields['metros'])))
      {
          nmgp_Form_Num_Val($this->metros, $this->field_config['metros']['symbol_grp'], $this->field_config['metros']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['metros']['symbol_fmt']) ; 
      }
      if ('' !== $this->comedor || (!empty($format_fields) && isset($format_fields['comedor'])))
      {
          nmgp_Form_Num_Val($this->comedor, $this->field_config['comedor']['symbol_grp'], $this->field_config['comedor']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['comedor']['symbol_fmt']) ; 
      }
      if ('' !== $this->piscina || (!empty($format_fields) && isset($format_fields['piscina'])))
      {
          nmgp_Form_Num_Val($this->piscina, $this->field_config['piscina']['symbol_grp'], $this->field_config['piscina']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['piscina']['symbol_fmt']) ; 
      }
      if ('' !== $this->dormitorios || (!empty($format_fields) && isset($format_fields['dormitorios'])))
      {
          nmgp_Form_Num_Val($this->dormitorios, $this->field_config['dormitorios']['symbol_grp'], $this->field_config['dormitorios']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['dormitorios']['symbol_fmt']) ; 
      }
      if ('' !== $this->cocina || (!empty($format_fields) && isset($format_fields['cocina'])))
      {
          nmgp_Form_Num_Val($this->cocina, $this->field_config['cocina']['symbol_grp'], $this->field_config['cocina']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['cocina']['symbol_fmt']) ; 
      }
      if ('' !== $this->terraza || (!empty($format_fields) && isset($format_fields['terraza'])))
      {
          nmgp_Form_Num_Val($this->terraza, $this->field_config['terraza']['symbol_grp'], $this->field_config['terraza']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['terraza']['symbol_fmt']) ; 
      }
      if ('' !== $this->garaje || (!empty($format_fields) && isset($format_fields['garaje'])))
      {
          nmgp_Form_Num_Val($this->garaje, $this->field_config['garaje']['symbol_grp'], $this->field_config['garaje']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['garaje']['symbol_fmt']) ; 
      }
      if ('' !== $this->banos || (!empty($format_fields) && isset($format_fields['banos'])))
      {
          nmgp_Form_Num_Val($this->banos, $this->field_config['banos']['symbol_grp'], $this->field_config['banos']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['banos']['symbol_fmt']) ; 
      }
      if ('' !== $this->estrato || (!empty($format_fields) && isset($format_fields['estrato'])))
      {
          nmgp_Form_Num_Val($this->estrato, $this->field_config['estrato']['symbol_grp'], $this->field_config['estrato']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['estrato']['symbol_fmt']) ; 
      }
      if ('' !== $this->jardines || (!empty($format_fields) && isset($format_fields['jardines'])))
      {
          nmgp_Form_Num_Val($this->jardines, $this->field_config['jardines']['symbol_grp'], $this->field_config['jardines']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['jardines']['symbol_fmt']) ; 
      }
      if ('' !== $this->llaves || (!empty($format_fields) && isset($format_fields['llaves'])))
      {
          nmgp_Form_Num_Val($this->llaves, $this->field_config['llaves']['symbol_grp'], $this->field_config['llaves']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['llaves']['symbol_fmt']) ; 
      }
      if ('' !== $this->patio || (!empty($format_fields) && isset($format_fields['patio'])))
      {
          nmgp_Form_Num_Val($this->patio, $this->field_config['patio']['symbol_grp'], $this->field_config['patio']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['patio']['symbol_fmt']) ; 
      }
      if ('' !== $this->ascensor || (!empty($format_fields) && isset($format_fields['ascensor'])))
      {
          nmgp_Form_Num_Val($this->ascensor, $this->field_config['ascensor']['symbol_grp'], $this->field_config['ascensor']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['ascensor']['symbol_fmt']) ; 
      }
      if ('' !== $this->closet || (!empty($format_fields) && isset($format_fields['closet'])))
      {
          nmgp_Form_Num_Val($this->closet, $this->field_config['closet']['symbol_grp'], $this->field_config['closet']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['closet']['symbol_fmt']) ; 
      }
      if ('' !== $this->sala || (!empty($format_fields) && isset($format_fields['sala'])))
      {
          nmgp_Form_Num_Val($this->sala, $this->field_config['sala']['symbol_grp'], $this->field_config['sala']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['sala']['symbol_fmt']) ; 
      }
      if ('' !== $this->zlabores || (!empty($format_fields) && isset($format_fields['zlabores'])))
      {
          nmgp_Form_Num_Val($this->zlabores, $this->field_config['zlabores']['symbol_grp'], $this->field_config['zlabores']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['zlabores']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fechaingreso']['date_format'];
      if ($this->fechaingreso != "")  
      { 
          nm_conv_data($this->fechaingreso, $this->field_config['fechaingreso']['date_format']) ; 
          $this->fechaingreso_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechaingreso_hora = substr($this->fechaingreso_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechaingreso_hora = substr($this->fechaingreso_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechaingreso_hora = substr($this->fechaingreso_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechaingreso_hora = substr($this->fechaingreso_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechaingreso_hora = substr($this->fechaingreso_hora, 0, -4);
          }
          $this->fechaingreso .= " " . $this->fechaingreso_hora ; 
      } 
      if ($this->fechaingreso == "" && $use_null)  
      { 
          $this->fechaingreso = "null" ; 
      } 
      $this->field_config['fechaingreso']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_id_inmuebles();
          $this->ajax_return_values_fechaingreso();
          $this->ajax_return_values_usuario();
          $this->ajax_return_values_operacion();
          $this->ajax_return_values_ubicacion_id_ubicacion();
          $this->ajax_return_values_area_id_zona();
          $this->ajax_return_values_propiedad_id_propiedad();
          $this->ajax_return_values_direccion();
          $this->ajax_return_values_destino();
          $this->ajax_return_values_mat_inmo();
          $this->ajax_return_values_cedula_cat();
          $this->ajax_return_values_valor();
          $this->ajax_return_values_admoninmueble();
          $this->ajax_return_values_servicio_publico();
          $this->ajax_return_values_comision();
          $this->ajax_return_values_iva();
          $this->ajax_return_values_seguro_inmobiliario();
          $this->ajax_return_values_nombre_seguro();
          $this->ajax_return_values_porcentaje_seguro();
          $this->ajax_return_values_empleados_id_empleado();
          $this->ajax_return_values_estadoinmueble();
          $this->ajax_return_values_propietario_id_propietario();
          $this->ajax_return_values_metros();
          $this->ajax_return_values_comedor();
          $this->ajax_return_values_estudio();
          $this->ajax_return_values_piscina();
          $this->ajax_return_values_dormitorios();
          $this->ajax_return_values_cocina();
          $this->ajax_return_values_terraza();
          $this->ajax_return_values_garaje();
          $this->ajax_return_values_banos();
          $this->ajax_return_values_hservicio();
          $this->ajax_return_values_estrato();
          $this->ajax_return_values_jardines();
          $this->ajax_return_values_llaves();
          $this->ajax_return_values_patio();
          $this->ajax_return_values_ascensor();
          $this->ajax_return_values_closet();
          $this->ajax_return_values_sala();
          $this->ajax_return_values_zlabores();
          $this->ajax_return_values_observaciones();
          $this->ajax_return_values_fotos();
          $this->ajax_return_values_doc();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_inmuebles']['keyVal'] = form_inmuebles_mob_pack_protect_string($this->nmgp_dados_form['id_inmuebles']);
          }
   } // ajax_return_values

          //----- id_inmuebles
   function ajax_return_values_id_inmuebles($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_inmuebles", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_inmuebles);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_inmuebles'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fechaingreso
   function ajax_return_values_fechaingreso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechaingreso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechaingreso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechaingreso'] = array(
                       'row'    => '',
               'type'    => 'label',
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
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- operacion
   function ajax_return_values_operacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("operacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->operacion);
              $aLookup = array();
              $this->_tmp_lookup_operacion = $this->operacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array(); 
}
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('') => form_inmuebles_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_operacion, nombre  FROM operacion  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"operacion\"";
          if (isset($this->NM_ajax_info['select_html']['operacion']) && !empty($this->NM_ajax_info['select_html']['operacion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['operacion'];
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

                  if ($this->operacion == $sValue)
                  {
                      $this->_tmp_lookup_operacion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['operacion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['operacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['operacion']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['operacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['operacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['operacion']['labList'] = $aLabel;
          }
   }

          //----- ubicacion_id_ubicacion
   function ajax_return_values_ubicacion_id_ubicacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ubicacion_id_ubicacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ubicacion_id_ubicacion);
              $aLookup = array();
              $this->_tmp_lookup_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ubicacion_id_ubicacion");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ubicacion_id_ubicacion), 1, -1) . " ORDER BY nombremunicipio";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->ubicacion_id_ubicacion)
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
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['ubicacion_id_ubicacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['ubicacion_id_ubicacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['ubicacion_id_ubicacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['ubicacion_id_ubicacion']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_ubicacion_id_ubicacion))]) ? $aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_ubicacion_id_ubicacion))] : "";
          $this->NM_ajax_info['fldList']['ubicacion_id_ubicacion_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- area_id_zona
   function ajax_return_values_area_id_zona($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("area_id_zona", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->area_id_zona);
              $aLookup = array();
              $this->_tmp_lookup_area_id_zona = $this->area_id_zona;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array(); 
}
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('') => form_inmuebles_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_Zona, Zona  FROM area  ORDER BY Zona";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'][] = $rs->fields[0];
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
          $sSelComp = "name=\"area_id_zona\"";
          if (isset($this->NM_ajax_info['select_html']['area_id_zona']) && !empty($this->NM_ajax_info['select_html']['area_id_zona']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['area_id_zona'];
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

                  if ($this->area_id_zona == $sValue)
                  {
                      $this->_tmp_lookup_area_id_zona = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['area_id_zona'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['area_id_zona']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['area_id_zona']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['area_id_zona']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['area_id_zona']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['area_id_zona']['labList'] = $aLabel;
          }
   }

          //----- propiedad_id_propiedad
   function ajax_return_values_propiedad_id_propiedad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("propiedad_id_propiedad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->propiedad_id_propiedad);
              $aLookup = array();
              $this->_tmp_lookup_propiedad_id_propiedad = $this->propiedad_id_propiedad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array(); 
}
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('') => form_inmuebles_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_PROPIEDAD, TIPO  FROM propiedad  ORDER BY TIPO";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'][] = $rs->fields[0];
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
          $sSelComp = "name=\"propiedad_id_propiedad\"";
          if (isset($this->NM_ajax_info['select_html']['propiedad_id_propiedad']) && !empty($this->NM_ajax_info['select_html']['propiedad_id_propiedad']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['propiedad_id_propiedad'];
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

                  if ($this->propiedad_id_propiedad == $sValue)
                  {
                      $this->_tmp_lookup_propiedad_id_propiedad = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['propiedad_id_propiedad'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['propiedad_id_propiedad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['propiedad_id_propiedad']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['propiedad_id_propiedad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['propiedad_id_propiedad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['propiedad_id_propiedad']['labList'] = $aLabel;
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

          //----- destino
   function ajax_return_values_destino($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("destino", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->destino);
              $aLookup = array();
              $this->_tmp_lookup_destino = $this->destino;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_destino, descripcion  FROM destino_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['destino']) && !empty($this->NM_ajax_info['select_html']['destino']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['destino'];
          }
          $this->NM_ajax_info['fldList']['destino'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 3,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-destino',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['destino']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['destino']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['destino']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['destino']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['destino']['labList'] = $aLabel;
          }
   }

          //----- mat_inmo
   function ajax_return_values_mat_inmo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mat_inmo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->mat_inmo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['mat_inmo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cedula_cat
   function ajax_return_values_cedula_cat($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cedula_cat", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cedula_cat);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cedula_cat'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- valor
   function ajax_return_values_valor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- admoninmueble
   function ajax_return_values_admoninmueble($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("admoninmueble", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->admoninmueble);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['admoninmueble'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- servicio_publico
   function ajax_return_values_servicio_publico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("servicio_publico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->servicio_publico);
              $aLookup = array();
              $this->_tmp_lookup_servicio_publico = $this->servicio_publico;

$aLookup[] = array(form_inmuebles_mob_pack_protect_string('1') => form_inmuebles_mob_pack_protect_string("ENERGIA"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('2') => form_inmuebles_mob_pack_protect_string("AGUA"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('3') => form_inmuebles_mob_pack_protect_string("GAS"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('4') => form_inmuebles_mob_pack_protect_string("TELEFONIA"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('5') => form_inmuebles_mob_pack_protect_string("TELEVISION"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('6') => form_inmuebles_mob_pack_protect_string("OTRO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '6';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['servicio_publico']) && !empty($this->NM_ajax_info['select_html']['servicio_publico']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['servicio_publico'];
          }
          $this->NM_ajax_info['fldList']['servicio_publico'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 3,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-servicio_publico',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['servicio_publico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['servicio_publico']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['servicio_publico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['servicio_publico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['servicio_publico']['labList'] = $aLabel;
          }
   }

          //----- comision
   function ajax_return_values_comision($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comision", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comision);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comision'] = array(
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

          //----- seguro_inmobiliario
   function ajax_return_values_seguro_inmobiliario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("seguro_inmobiliario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->seguro_inmobiliario);
              $aLookup = array();
              $this->_tmp_lookup_seguro_inmobiliario = $this->seguro_inmobiliario;

$aLookup[] = array(form_inmuebles_mob_pack_protect_string('1') => form_inmuebles_mob_pack_protect_string("SI"));
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('2') => form_inmuebles_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['seguro_inmobiliario']) && !empty($this->NM_ajax_info['select_html']['seguro_inmobiliario']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['seguro_inmobiliario'];
          }
          $this->NM_ajax_info['fldList']['seguro_inmobiliario'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['seguro_inmobiliario']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['seguro_inmobiliario']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['seguro_inmobiliario']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['seguro_inmobiliario']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['seguro_inmobiliario']['labList'] = $aLabel;
          }
   }

          //----- nombre_seguro
   function ajax_return_values_nombre_seguro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_seguro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_seguro);
              $aLookup = array();
              $this->_tmp_lookup_nombre_seguro = $this->nombre_seguro;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array(); 
}
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('') => form_inmuebles_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM aseguradoras  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'][] = $rs->fields[0];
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
          $sSelComp = "name=\"nombre_seguro\"";
          if (isset($this->NM_ajax_info['select_html']['nombre_seguro']) && !empty($this->NM_ajax_info['select_html']['nombre_seguro']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['nombre_seguro'];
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

                  if ($this->nombre_seguro == $sValue)
                  {
                      $this->_tmp_lookup_nombre_seguro = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['nombre_seguro'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['nombre_seguro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['nombre_seguro']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['nombre_seguro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['nombre_seguro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['nombre_seguro']['labList'] = $aLabel;
          }
   }

          //----- porcentaje_seguro
   function ajax_return_values_porcentaje_seguro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("porcentaje_seguro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->porcentaje_seguro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['porcentaje_seguro'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- empleados_id_empleado
   function ajax_return_values_empleados_id_empleado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empleados_id_empleado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empleados_id_empleado);
              $aLookup = array();
              $this->_tmp_lookup_empleados_id_empleado = $this->empleados_id_empleado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleados_id_empleado");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado)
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
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['empleados_id_empleado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['empleados_id_empleado']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['empleados_id_empleado']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['empleados_id_empleado']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_empleados_id_empleado))]) ? $aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_empleados_id_empleado))] : "";
          $this->NM_ajax_info['fldList']['empleados_id_empleado_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- estadoinmueble
   function ajax_return_values_estadoinmueble($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estadoinmueble", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estadoinmueble);
              $aLookup = array();
              $this->_tmp_lookup_estadoinmueble = $this->estadoinmueble;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array(); 
}
$aLookup[] = array(form_inmuebles_mob_pack_protect_string('') => form_inmuebles_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM estado_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'][] = $rs->fields[0];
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
          $sSelComp = "name=\"estadoinmueble\"";
          if (isset($this->NM_ajax_info['select_html']['estadoinmueble']) && !empty($this->NM_ajax_info['select_html']['estadoinmueble']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['estadoinmueble'];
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

                  if ($this->estadoinmueble == $sValue)
                  {
                      $this->_tmp_lookup_estadoinmueble = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['estadoinmueble'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estadoinmueble']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estadoinmueble']['valList'][$i] = form_inmuebles_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estadoinmueble']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estadoinmueble']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estadoinmueble']['labList'] = $aLabel;
          }
   }

          //----- propietario_id_propietario
   function ajax_return_values_propietario_id_propietario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("propietario_id_propietario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->propietario_id_propietario);
              $aLookup = array();
              $this->_tmp_lookup_propietario_id_propietario = $this->propietario_id_propietario;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario_id_propietario");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->propietario_id_propietario), 1, -1) . " ORDER BY razon_social";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->propietario_id_propietario)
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
              $aLookup[] = array(form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['propietario_id_propietario'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['propietario_id_propietario']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['propietario_id_propietario']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['propietario_id_propietario']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_propietario_id_propietario))]) ? $aLookup[0][form_inmuebles_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_propietario_id_propietario))] : "";
          $this->NM_ajax_info['fldList']['propietario_id_propietario_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- metros
   function ajax_return_values_metros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("metros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->metros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['metros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- comedor
   function ajax_return_values_comedor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comedor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comedor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comedor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- estudio
   function ajax_return_values_estudio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estudio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estudio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['estudio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- piscina
   function ajax_return_values_piscina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("piscina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->piscina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['piscina'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dormitorios
   function ajax_return_values_dormitorios($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dormitorios", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dormitorios);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dormitorios'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cocina
   function ajax_return_values_cocina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cocina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cocina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cocina'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- terraza
   function ajax_return_values_terraza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("terraza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->terraza);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['terraza'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- garaje
   function ajax_return_values_garaje($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("garaje", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->garaje);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['garaje'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- banos
   function ajax_return_values_banos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("banos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->banos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['banos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hservicio
   function ajax_return_values_hservicio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hservicio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hservicio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hservicio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- estrato
   function ajax_return_values_estrato($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estrato", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estrato);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['estrato'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- jardines
   function ajax_return_values_jardines($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("jardines", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->jardines);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['jardines'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- llaves
   function ajax_return_values_llaves($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("llaves", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->llaves);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['llaves'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- patio
   function ajax_return_values_patio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("patio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->patio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['patio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ascensor
   function ajax_return_values_ascensor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ascensor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ascensor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ascensor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- closet
   function ajax_return_values_closet($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("closet", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->closet);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['closet'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- sala
   function ajax_return_values_sala($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sala", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sala);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sala'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- zlabores
   function ajax_return_values_zlabores($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("zlabores", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->zlabores);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['zlabores'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- observaciones
   function ajax_return_values_observaciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observaciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observaciones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observaciones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fotos
   function ajax_return_values_fotos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fotos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fotos);
              $aLookup = array();
              $this->nm_tira_formatacao();
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT ID_foto, carga FROM fotografias WHERE ID_Inmueble = " . $this->id_inmuebles . " ORDER BY ID_foto ASC";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->nm_formatar_campos();
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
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
                  $muFile      = 'sc_fotos_' . md5(mt_rand(1, 1000) . microtime() . session_id());
                  $muFileTN    = $muFile . '_tn' . $muExtension;
                  $muFile      = $muFile . $muExtension;
                  if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames']))
                  {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames'] = array();
                  }
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames'][$muFile] = $muData;
                  $muSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                  $muDirOrig = $this->Ini->root . $this->Ini->path_imagens . $muSubDir . '/';
                  if (!@is_dir($muDirOrig))
                  {
                      @mkdir($muDirOrig);
                  }
                  @copy($muDirOrig . $muData, $this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile);
                  $muImgPrev = $muFile;
                  $sc_obj_img = new nm_trata_img($this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile);
                  $muHeight   = $sc_obj_img->getHeight();
                  $muWidth    = $sc_obj_img->getWidth();
                  $sc_obj_img->setWidth(100);
                  $sc_obj_img->setHeight(100);
                  $sc_obj_img->setManterAspecto(true);
                  $sc_obj_img->createImg($this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFileTN);
                  $muImgPrev = $muFileTN;
                  $muLink = "javascript:nm_mostra_img('" . $this->Ini->path_imag_temp . '/' . $muFile . "', '" . $muHeight . "', '" . $muWidth . "')";
                  $muLabel .= '<img src="' . $this->Ini->path_imag_temp . '/' . $muImgPrev . '" style="border-width: 0">';
                  $muHtmlItem  = '<span class="id_mu_item_fotos">';
                  $muHtmlItem .= '<span class="id_mu_data_fotos">';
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
                  $muHtmlItem   .= '<span class="id_mu_all_chkbx_fotos"><input type="checkbox" id="id_mu_chkbx_opt_fotos_' . $muItemCount . '" class="id_mu_chkbx_fotos" value="' . $muKey . '" /><label for="id_mu_chkbx_opt_fotos_' . $muItemCount . '">' . $this->Ini->Nm_lang['lang_errm_mu_delimg'] . '</label></span>';
                  $muHtmlItem   .= '</span>';
                  $muHtmlArray[] = $muHtmlItem;
                  $rs_mu->MoveNext();
                  $muItemCount++;
              }
              $muHtml = implode('<br />', $muHtmlArray);
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fotos'] = array(
                       'row'    => '',
               'type'    => 'multi_upload',
               'valList' => array($sTmpValue),
               'mulHtml' => $muHtml,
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
              $this->nm_converte_datas(null, true);
              $comando_multiul = "SELECT id, carga FROM documentosinmueble WHERE id_inmuebledoc = " . $this->id_inmuebles . " ORDER BY id ASC";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando_multiul;
              $this->nm_formatar_campos();
              $rs_mu = $this->Db->Execute($comando_multiul);
              if ($rs_mu === false && !$rs_mu->EOF)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, 'banco', $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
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
                  if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames']))
                  {
                      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames'] = array();
                  }
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['download_filenames'][$muFile] = $muData;
                  $muSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                  $muDirOrig = $this->Ini->path_doc . $muSubDir . '/';
                  if (!@is_dir($muDirOrig))
                  {
                      @mkdir($muDirOrig);
                  }
                  @copy($muDirOrig . $muData, $this->Ini->root . $this->Ini->path_imag_temp . '/' . $muFile);
                  $muLink = "javascript:nm_mostra_doc('documento_db', '" . str_replace("'", "\'", substr($muFile, 3)) . "', 'form_inmuebles')";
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
                  $muHtmlItem .= '&nbsp; &nbsp';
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['upload_dir'][$fieldName][] = $newName;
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
       $this->NM_ajax_info['btnVars']['var_btn_QR_codinmueble'] = $this->form_encode_input($this->nmgp_dados_form['id_inmuebles']);
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
        $this->enlaces_head();
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off'; 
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
      $this->valor = str_replace($sc_parm1, $sc_parm2, $this->valor); 
      $this->admoninmueble = str_replace($sc_parm1, $sc_parm2, $this->admoninmueble); 
      $this->comision = str_replace($sc_parm1, $sc_parm2, $this->comision); 
      $this->iva = str_replace($sc_parm1, $sc_parm2, $this->iva); 
      $this->porcentaje_seguro = str_replace($sc_parm1, $sc_parm2, $this->porcentaje_seguro); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->valor = "'" . $this->valor . "'";
      $this->admoninmueble = "'" . $this->admoninmueble . "'";
      $this->comision = "'" . $this->comision . "'";
      $this->iva = "'" . $this->iva . "'";
      $this->porcentaje_seguro = "'" . $this->porcentaje_seguro . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->valor = str_replace("'", "", $this->valor); 
      $this->admoninmueble = str_replace("'", "", $this->admoninmueble); 
      $this->comision = str_replace("'", "", $this->comision); 
      $this->iva = str_replace("'", "", $this->iva); 
      $this->porcentaje_seguro = str_replace("'", "", $this->porcentaje_seguro); 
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
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         

$delete_table  = 'fotografias';      
$delete_where  = "ID_Inmueble = 'ID_INMUEBLES'"; 

$delete_sql = 'DELETE FROM ' . $delete_table
    . ' WHERE '      . $delete_where;

     $nm_select = $delete_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_inmuebles_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['id_inmuebles'] = $this->id_inmuebles;
      $NM_val_form['fechaingreso'] = $this->fechaingreso;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['operacion'] = $this->operacion;
      $NM_val_form['ubicacion_id_ubicacion'] = $this->ubicacion_id_ubicacion;
      $NM_val_form['area_id_zona'] = $this->area_id_zona;
      $NM_val_form['propiedad_id_propiedad'] = $this->propiedad_id_propiedad;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['destino'] = $this->destino;
      $NM_val_form['mat_inmo'] = $this->mat_inmo;
      $NM_val_form['cedula_cat'] = $this->cedula_cat;
      $NM_val_form['valor'] = $this->valor;
      $NM_val_form['admoninmueble'] = $this->admoninmueble;
      $NM_val_form['servicio_publico'] = $this->servicio_publico;
      $NM_val_form['comision'] = $this->comision;
      $NM_val_form['iva'] = $this->iva;
      $NM_val_form['seguro_inmobiliario'] = $this->seguro_inmobiliario;
      $NM_val_form['nombre_seguro'] = $this->nombre_seguro;
      $NM_val_form['porcentaje_seguro'] = $this->porcentaje_seguro;
      $NM_val_form['empleados_id_empleado'] = $this->empleados_id_empleado;
      $NM_val_form['estadoinmueble'] = $this->estadoinmueble;
      $NM_val_form['propietario_id_propietario'] = $this->propietario_id_propietario;
      $NM_val_form['metros'] = $this->metros;
      $NM_val_form['comedor'] = $this->comedor;
      $NM_val_form['estudio'] = $this->estudio;
      $NM_val_form['piscina'] = $this->piscina;
      $NM_val_form['dormitorios'] = $this->dormitorios;
      $NM_val_form['cocina'] = $this->cocina;
      $NM_val_form['terraza'] = $this->terraza;
      $NM_val_form['garaje'] = $this->garaje;
      $NM_val_form['banos'] = $this->banos;
      $NM_val_form['hservicio'] = $this->hservicio;
      $NM_val_form['estrato'] = $this->estrato;
      $NM_val_form['jardines'] = $this->jardines;
      $NM_val_form['llaves'] = $this->llaves;
      $NM_val_form['patio'] = $this->patio;
      $NM_val_form['ascensor'] = $this->ascensor;
      $NM_val_form['closet'] = $this->closet;
      $NM_val_form['sala'] = $this->sala;
      $NM_val_form['zlabores'] = $this->zlabores;
      $NM_val_form['observaciones'] = $this->observaciones;
      $NM_val_form['fotos'] = $this->fotos;
      $NM_val_form['doc'] = $this->doc;
      if ($this->id_inmuebles == "")  
      { 
          $this->id_inmuebles = 0;
      } 
      if ($this->empleados_id_empleado == "")  
      { 
          $this->empleados_id_empleado = 0;
          $this->sc_force_zero[] = 'empleados_id_empleado';
      } 
      if ($this->area_id_zona == "")  
      { 
          $this->area_id_zona = 0;
          $this->sc_force_zero[] = 'area_id_zona';
      } 
      if ($this->propietario_id_propietario == "")  
      { 
          $this->propietario_id_propietario = 0;
          $this->sc_force_zero[] = 'propietario_id_propietario';
      } 
      if ($this->ubicacion_id_ubicacion == "")  
      { 
          $this->ubicacion_id_ubicacion = 0;
          $this->sc_force_zero[] = 'ubicacion_id_ubicacion';
      } 
      if ($this->propiedad_id_propiedad == "")  
      { 
          $this->propiedad_id_propiedad = 0;
          $this->sc_force_zero[] = 'propiedad_id_propiedad';
      } 
      if ($this->operacion == "")  
      { 
          $this->operacion = 0;
          $this->sc_force_zero[] = 'operacion';
      } 
      if ($this->valor == "")  
      { 
          $this->valor = 0;
          $this->sc_force_zero[] = 'valor';
      } 
      if ($this->metros == "")  
      { 
          $this->metros = 0;
          $this->sc_force_zero[] = 'metros';
      } 
      if ($this->dormitorios == "")  
      { 
          $this->dormitorios = 0;
          $this->sc_force_zero[] = 'dormitorios';
      } 
      if ($this->banos == "")  
      { 
          $this->banos = 0;
          $this->sc_force_zero[] = 'banos';
      } 
      if ($this->llaves == "")  
      { 
          $this->llaves = 0;
          $this->sc_force_zero[] = 'llaves';
      } 
      if ($this->sala == "")  
      { 
          $this->sala = 0;
          $this->sc_force_zero[] = 'sala';
      } 
      if ($this->comedor == "")  
      { 
          $this->comedor = 0;
          $this->sc_force_zero[] = 'comedor';
      } 
      if ($this->cocina == "")  
      { 
          $this->cocina = 0;
          $this->sc_force_zero[] = 'cocina';
      } 
      if ($this->terraza == "")  
      { 
          $this->terraza = 0;
          $this->sc_force_zero[] = 'terraza';
      } 
      if ($this->estrato == "")  
      { 
          $this->estrato = 0;
          $this->sc_force_zero[] = 'estrato';
      } 
      if ($this->ascensor == "")  
      { 
          $this->ascensor = 0;
          $this->sc_force_zero[] = 'ascensor';
      } 
      if ($this->patio == "")  
      { 
          $this->patio = 0;
          $this->sc_force_zero[] = 'patio';
      } 
      if ($this->piscina == "")  
      { 
          $this->piscina = 0;
          $this->sc_force_zero[] = 'piscina';
      } 
      if ($this->zlabores == "")  
      { 
          $this->zlabores = 0;
          $this->sc_force_zero[] = 'zlabores';
      } 
      if ($this->garaje == "")  
      { 
          $this->garaje = 0;
          $this->sc_force_zero[] = 'garaje';
      } 
      if ($this->jardines == "")  
      { 
          $this->jardines = 0;
          $this->sc_force_zero[] = 'jardines';
      } 
      if ($this->closet == "")  
      { 
          $this->closet = 0;
          $this->sc_force_zero[] = 'closet';
      } 
      if ($this->admoninmueble == "")  
      { 
          $this->admoninmueble = 0;
          $this->sc_force_zero[] = 'admoninmueble';
      } 
      if ($this->comision == "")  
      { 
          $this->comision = 0;
          $this->sc_force_zero[] = 'comision';
      } 
      if ($this->iva == "")  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if ($this->seguro_inmobiliario == "")  
      { 
          $this->seguro_inmobiliario = 0;
          $this->sc_force_zero[] = 'seguro_inmobiliario';
      } 
      if ($this->nombre_seguro == "")  
      { 
          $this->nombre_seguro = 0;
          $this->sc_force_zero[] = 'nombre_seguro';
      } 
      if ($this->porcentaje_seguro == "")  
      { 
          $this->porcentaje_seguro = 0;
          $this->sc_force_zero[] = 'porcentaje_seguro';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->direccion_before_qstr = $this->direccion;
          $this->direccion = substr($this->Db->qstr($this->direccion), 1, -1); 
          if ($this->direccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->direccion = "null"; 
              $NM_val_null[] = "direccion";
          } 
          if ($this->fechaingreso == "")  
          { 
              $this->fechaingreso = "null"; 
              $NM_val_null[] = "fechaingreso";
          } 
          $this->hservicio_before_qstr = $this->hservicio;
          $this->hservicio = substr($this->Db->qstr($this->hservicio), 1, -1); 
          if ($this->hservicio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->hservicio = "null"; 
              $NM_val_null[] = "hservicio";
          } 
          $this->estudio_before_qstr = $this->estudio;
          $this->estudio = substr($this->Db->qstr($this->estudio), 1, -1); 
          if ($this->estudio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->estudio = "null"; 
              $NM_val_null[] = "estudio";
          } 
          $this->observaciones_before_qstr = $this->observaciones;
          $this->observaciones = substr($this->Db->qstr($this->observaciones), 1, -1); 
          if ($this->observaciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observaciones = "null"; 
              $NM_val_null[] = "observaciones";
          } 
          $this->estadoinmueble_before_qstr = $this->estadoinmueble;
          $this->estadoinmueble = substr($this->Db->qstr($this->estadoinmueble), 1, -1); 
          if ($this->estadoinmueble == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->estadoinmueble = "null"; 
              $NM_val_null[] = "estadoinmueble";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->destino_before_qstr = $this->destino;
          $this->destino = substr($this->Db->qstr($this->destino), 1, -1); 
          if ($this->destino == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->destino = "null"; 
              $NM_val_null[] = "destino";
          } 
          $this->mat_inmo_before_qstr = $this->mat_inmo;
          $this->mat_inmo = substr($this->Db->qstr($this->mat_inmo), 1, -1); 
          if ($this->mat_inmo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->mat_inmo = "null"; 
              $NM_val_null[] = "mat_inmo";
          } 
          $this->cedula_cat_before_qstr = $this->cedula_cat;
          $this->cedula_cat = substr($this->Db->qstr($this->cedula_cat), 1, -1); 
          if ($this->cedula_cat == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cedula_cat = "null"; 
              $NM_val_null[] = "cedula_cat";
          } 
          $this->servicio_publico_before_qstr = $this->servicio_publico;
          $this->servicio_publico = substr($this->Db->qstr($this->servicio_publico), 1, -1); 
          if ($this->servicio_publico == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->servicio_publico = "null"; 
              $NM_val_null[] = "servicio_publico";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_inmuebles_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = #$this->fechaingreso#, Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = EXTEND('$this->fechaingreso', YEAR TO FRACTION), Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET Empleados_ID_Empleado = $this->empleados_id_empleado, Area_ID_Zona = $this->area_id_zona, Propietario_ID_PROPIETARIO = $this->propietario_id_propietario, Ubicacion_ID_UBICACION = $this->ubicacion_id_ubicacion, Propiedad_ID_PROPIEDAD = $this->propiedad_id_propiedad, Operacion = $this->operacion, Direccion = '$this->direccion', Valor = $this->valor, FechaIngreso = " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", Metros = $this->metros, Dormitorios = $this->dormitorios, Banos = $this->banos, LLaves = $this->llaves, Sala = $this->sala, Comedor = $this->comedor, Cocina = $this->cocina, Terraza = $this->terraza, Estrato = $this->estrato, Hservicio = '$this->hservicio', Ascensor = $this->ascensor, Patio = $this->patio, Piscina = $this->piscina, Zlabores = $this->zlabores, Garaje = $this->garaje, Jardines = $this->jardines, Closet = $this->closet, Estudio = '$this->estudio', Observaciones = '$this->observaciones', EstadoInmueble = '$this->estadoinmueble', AdmonInmueble = $this->admoninmueble, usuario = '$this->usuario', destino = '$this->destino', comision = $this->comision, iva = $this->iva, seguro_inmobiliario = $this->seguro_inmobiliario, nombre_seguro = $this->nombre_seguro, porcentaje_seguro = $this->porcentaje_seguro, mat_inmo = '$this->mat_inmo', cedula_cat = '$this->cedula_cat', servicio_publico = '$this->servicio_publico'";  
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE ID_INMUEBLES = $this->id_inmuebles ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE ID_INMUEBLES = $this->id_inmuebles ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE ID_INMUEBLES = $this->id_inmuebles ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE ID_INMUEBLES = $this->id_inmuebles ";  
              }  
              else  
              {
                  $comando .= " WHERE ID_INMUEBLES = $this->id_inmuebles ";  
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
                                  form_inmuebles_mob_pack_ajax_response();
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
                      $NM_cmp_auto = "ID_foto";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_inmuebles_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_fotos));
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
                          $sMUDelete = "SELECT carga FROM fotografias WHERE ID_foto IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotografias WHERE ID_foto IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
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
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "fotos");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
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
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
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
                      $NM_cmp_auto = "id";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_inmuebles_mob_doc_name.php';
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
                          $sMUDelete = "SELECT carga FROM documentosinmueble WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM documentosinmueble WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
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
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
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
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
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
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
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
          $this->direccion = $this->direccion_before_qstr;
          $this->hservicio = $this->hservicio_before_qstr;
          $this->estudio = $this->estudio_before_qstr;
          $this->observaciones = $this->observaciones_before_qstr;
          $this->estadoinmueble = $this->estadoinmueble_before_qstr;
          $this->usuario = $this->usuario_before_qstr;
          $this->destino = $this->destino_before_qstr;
          $this->mat_inmo = $this->mat_inmo_before_qstr;
          $this->cedula_cat = $this->cedula_cat_before_qstr;
          $this->servicio_publico = $this->servicio_publico_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_inmuebles'])) { $this->id_inmuebles = $NM_val_form['id_inmuebles']; }
              elseif (isset($this->id_inmuebles)) { $this->nm_limpa_alfa($this->id_inmuebles); }
              if     (isset($NM_val_form) && isset($NM_val_form['empleados_id_empleado'])) { $this->empleados_id_empleado = $NM_val_form['empleados_id_empleado']; }
              elseif (isset($this->empleados_id_empleado)) { $this->nm_limpa_alfa($this->empleados_id_empleado); }
              if     (isset($NM_val_form) && isset($NM_val_form['area_id_zona'])) { $this->area_id_zona = $NM_val_form['area_id_zona']; }
              elseif (isset($this->area_id_zona)) { $this->nm_limpa_alfa($this->area_id_zona); }
              if     (isset($NM_val_form) && isset($NM_val_form['propietario_id_propietario'])) { $this->propietario_id_propietario = $NM_val_form['propietario_id_propietario']; }
              elseif (isset($this->propietario_id_propietario)) { $this->nm_limpa_alfa($this->propietario_id_propietario); }
              if     (isset($NM_val_form) && isset($NM_val_form['ubicacion_id_ubicacion'])) { $this->ubicacion_id_ubicacion = $NM_val_form['ubicacion_id_ubicacion']; }
              elseif (isset($this->ubicacion_id_ubicacion)) { $this->nm_limpa_alfa($this->ubicacion_id_ubicacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['propiedad_id_propiedad'])) { $this->propiedad_id_propiedad = $NM_val_form['propiedad_id_propiedad']; }
              elseif (isset($this->propiedad_id_propiedad)) { $this->nm_limpa_alfa($this->propiedad_id_propiedad); }
              if     (isset($NM_val_form) && isset($NM_val_form['operacion'])) { $this->operacion = $NM_val_form['operacion']; }
              elseif (isset($this->operacion)) { $this->nm_limpa_alfa($this->operacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['direccion'])) { $this->direccion = $NM_val_form['direccion']; }
              elseif (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor'])) { $this->valor = $NM_val_form['valor']; }
              elseif (isset($this->valor)) { $this->nm_limpa_alfa($this->valor); }
              if     (isset($NM_val_form) && isset($NM_val_form['metros'])) { $this->metros = $NM_val_form['metros']; }
              elseif (isset($this->metros)) { $this->nm_limpa_alfa($this->metros); }
              if     (isset($NM_val_form) && isset($NM_val_form['dormitorios'])) { $this->dormitorios = $NM_val_form['dormitorios']; }
              elseif (isset($this->dormitorios)) { $this->nm_limpa_alfa($this->dormitorios); }
              if     (isset($NM_val_form) && isset($NM_val_form['banos'])) { $this->banos = $NM_val_form['banos']; }
              elseif (isset($this->banos)) { $this->nm_limpa_alfa($this->banos); }
              if     (isset($NM_val_form) && isset($NM_val_form['llaves'])) { $this->llaves = $NM_val_form['llaves']; }
              elseif (isset($this->llaves)) { $this->nm_limpa_alfa($this->llaves); }
              if     (isset($NM_val_form) && isset($NM_val_form['sala'])) { $this->sala = $NM_val_form['sala']; }
              elseif (isset($this->sala)) { $this->nm_limpa_alfa($this->sala); }
              if     (isset($NM_val_form) && isset($NM_val_form['comedor'])) { $this->comedor = $NM_val_form['comedor']; }
              elseif (isset($this->comedor)) { $this->nm_limpa_alfa($this->comedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['cocina'])) { $this->cocina = $NM_val_form['cocina']; }
              elseif (isset($this->cocina)) { $this->nm_limpa_alfa($this->cocina); }
              if     (isset($NM_val_form) && isset($NM_val_form['terraza'])) { $this->terraza = $NM_val_form['terraza']; }
              elseif (isset($this->terraza)) { $this->nm_limpa_alfa($this->terraza); }
              if     (isset($NM_val_form) && isset($NM_val_form['estrato'])) { $this->estrato = $NM_val_form['estrato']; }
              elseif (isset($this->estrato)) { $this->nm_limpa_alfa($this->estrato); }
              if     (isset($NM_val_form) && isset($NM_val_form['hservicio'])) { $this->hservicio = $NM_val_form['hservicio']; }
              elseif (isset($this->hservicio)) { $this->nm_limpa_alfa($this->hservicio); }
              if     (isset($NM_val_form) && isset($NM_val_form['ascensor'])) { $this->ascensor = $NM_val_form['ascensor']; }
              elseif (isset($this->ascensor)) { $this->nm_limpa_alfa($this->ascensor); }
              if     (isset($NM_val_form) && isset($NM_val_form['patio'])) { $this->patio = $NM_val_form['patio']; }
              elseif (isset($this->patio)) { $this->nm_limpa_alfa($this->patio); }
              if     (isset($NM_val_form) && isset($NM_val_form['piscina'])) { $this->piscina = $NM_val_form['piscina']; }
              elseif (isset($this->piscina)) { $this->nm_limpa_alfa($this->piscina); }
              if     (isset($NM_val_form) && isset($NM_val_form['zlabores'])) { $this->zlabores = $NM_val_form['zlabores']; }
              elseif (isset($this->zlabores)) { $this->nm_limpa_alfa($this->zlabores); }
              if     (isset($NM_val_form) && isset($NM_val_form['garaje'])) { $this->garaje = $NM_val_form['garaje']; }
              elseif (isset($this->garaje)) { $this->nm_limpa_alfa($this->garaje); }
              if     (isset($NM_val_form) && isset($NM_val_form['jardines'])) { $this->jardines = $NM_val_form['jardines']; }
              elseif (isset($this->jardines)) { $this->nm_limpa_alfa($this->jardines); }
              if     (isset($NM_val_form) && isset($NM_val_form['closet'])) { $this->closet = $NM_val_form['closet']; }
              elseif (isset($this->closet)) { $this->nm_limpa_alfa($this->closet); }
              if     (isset($NM_val_form) && isset($NM_val_form['estudio'])) { $this->estudio = $NM_val_form['estudio']; }
              elseif (isset($this->estudio)) { $this->nm_limpa_alfa($this->estudio); }
              if     (isset($NM_val_form) && isset($NM_val_form['observaciones'])) { $this->observaciones = $NM_val_form['observaciones']; }
              elseif (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['estadoinmueble'])) { $this->estadoinmueble = $NM_val_form['estadoinmueble']; }
              elseif (isset($this->estadoinmueble)) { $this->nm_limpa_alfa($this->estadoinmueble); }
              if     (isset($NM_val_form) && isset($NM_val_form['admoninmueble'])) { $this->admoninmueble = $NM_val_form['admoninmueble']; }
              elseif (isset($this->admoninmueble)) { $this->nm_limpa_alfa($this->admoninmueble); }
              if     (isset($NM_val_form) && isset($NM_val_form['usuario'])) { $this->usuario = $NM_val_form['usuario']; }
              elseif (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
              if     (isset($NM_val_form) && isset($NM_val_form['destino'])) { $this->destino = $NM_val_form['destino']; }
              elseif (isset($this->destino)) { $this->nm_limpa_alfa($this->destino); }
              if     (isset($NM_val_form) && isset($NM_val_form['comision'])) { $this->comision = $NM_val_form['comision']; }
              elseif (isset($this->comision)) { $this->nm_limpa_alfa($this->comision); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva'])) { $this->iva = $NM_val_form['iva']; }
              elseif (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['seguro_inmobiliario'])) { $this->seguro_inmobiliario = $NM_val_form['seguro_inmobiliario']; }
              elseif (isset($this->seguro_inmobiliario)) { $this->nm_limpa_alfa($this->seguro_inmobiliario); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_seguro'])) { $this->nombre_seguro = $NM_val_form['nombre_seguro']; }
              elseif (isset($this->nombre_seguro)) { $this->nm_limpa_alfa($this->nombre_seguro); }
              if     (isset($NM_val_form) && isset($NM_val_form['porcentaje_seguro'])) { $this->porcentaje_seguro = $NM_val_form['porcentaje_seguro']; }
              elseif (isset($this->porcentaje_seguro)) { $this->nm_limpa_alfa($this->porcentaje_seguro); }
              if     (isset($NM_val_form) && isset($NM_val_form['mat_inmo'])) { $this->mat_inmo = $NM_val_form['mat_inmo']; }
              elseif (isset($this->mat_inmo)) { $this->nm_limpa_alfa($this->mat_inmo); }
              if     (isset($NM_val_form) && isset($NM_val_form['cedula_cat'])) { $this->cedula_cat = $NM_val_form['cedula_cat']; }
              elseif (isset($this->cedula_cat)) { $this->nm_limpa_alfa($this->cedula_cat); }
              if     (isset($NM_val_form) && isset($NM_val_form['servicio_publico'])) { $this->servicio_publico = $NM_val_form['servicio_publico']; }
              elseif (isset($this->servicio_publico)) { $this->nm_limpa_alfa($this->servicio_publico); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_inmuebles', 'fechaingreso', 'usuario', 'operacion', 'ubicacion_id_ubicacion', 'area_id_zona', 'propiedad_id_propiedad', 'direccion', 'destino', 'mat_inmo', 'cedula_cat', 'valor', 'admoninmueble', 'servicio_publico', 'comision', 'iva', 'seguro_inmobiliario', 'nombre_seguro', 'porcentaje_seguro', 'empleados_id_empleado', 'estadoinmueble', 'propietario_id_propietario', 'metros', 'comedor', 'estudio', 'piscina', 'dormitorios', 'cocina', 'terraza', 'garaje', 'banos', 'hservicio', 'estrato', 'jardines', 'llaves', 'patio', 'ascensor', 'closet', 'sala', 'zlabores', 'observaciones', 'fotos', 'doc'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "ID_INMUEBLES, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->fotos_scfile_name, $dir_file, "fotos");
              if (trim($this->fotos_scfile_name) != $_test_file)
              {
                  $this->fotos_scfile_name = $_test_file;
                  $this->fotos = $_test_file;
              }
              $_test_file = $this->fetchUniqueUploadName($this->doc_scfile_name, $dir_file, "doc");
              if (trim($this->doc_scfile_name) != $_test_file)
              {
                  $this->doc_scfile_name = $_test_file;
                  $this->doc = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES ($this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, #$this->fechaingreso#, $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, EXTEND('$this->fechaingreso', YEAR TO FRACTION), $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico) VALUES (" . $NM_seq_auto . "$this->empleados_id_empleado, $this->area_id_zona, $this->propietario_id_propietario, $this->ubicacion_id_ubicacion, $this->propiedad_id_propiedad, $this->operacion, '$this->direccion', $this->valor, " . $this->Ini->date_delim . $this->fechaingreso . $this->Ini->date_delim1 . ", $this->metros, $this->dormitorios, $this->banos, $this->llaves, $this->sala, $this->comedor, $this->cocina, $this->terraza, $this->estrato, '$this->hservicio', $this->ascensor, $this->patio, $this->piscina, $this->zlabores, $this->garaje, $this->jardines, $this->closet, '$this->estudio', '$this->observaciones', '$this->estadoinmueble', $this->admoninmueble, '$this->usuario', '$this->destino', $this->comision, $this->iva, $this->seguro_inmobiliario, $this->nombre_seguro, $this->porcentaje_seguro, '$this->mat_inmo', '$this->cedula_cat', '$this->servicio_publico')"; 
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
                              form_inmuebles_mob_pack_ajax_response();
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
                          form_inmuebles_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_inmuebles =  $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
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
                  $this->id_inmuebles = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $aEraseFiles = array();

                  $NM_cmp_auto = '__!SC_REMOVE!__';
                  $NM_seq_auto = '__!SC_REMOVE!__';
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                  { 
                      $NM_seq_auto = "NULL";
                      $NM_cmp_auto = "ID_foto";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_inmuebles_mob_doc_name.php';
                  }
                  $aUlInfo = explode('@scl@', sc_upload_unprotect_chars($this->ul_info_fotos));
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
                          $sMUDelete = "SELECT carga FROM fotografias WHERE ID_foto IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM fotografias WHERE ID_foto IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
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
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
                          if (@is_dir($sMUDirDest))
                          {
                              $_test_file = $this->fetchUniqueUploadName($aUlFileData[1], $sMUDirDest, "fotos");
                              if (trim($aUlFileData[1]) != $_test_file)
                              {
                                  $aUlFileData[1] = $_test_file;
                              }
                          }
                          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                          { 
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO fotografias (" . $NM_cmp_auto . ", carga, ID_Inmueble) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO fotografias (carga, ID_Inmueble) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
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
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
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
                      $NM_cmp_auto = "id";
                  } 
                  if (!function_exists('sc_filename_unprotect_chars'))
                  {
                      include_once 'form_inmuebles_mob_doc_name.php';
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
                          $sMUDelete = "SELECT carga FROM documentosinmueble WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          while (!$rs_mu->EOF)
                          {
                              $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                              $rs_mu->MoveNext();
                          }
                          $rs_mu->Close();
                          $sMUDelete = "DELETE FROM documentosinmueble WHERE id IN (" . implode(', ', $aMUDelKey) . ")";
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
                          $rs_mu = $this->Db->Execute($sMUDelete);
                          if ($rs_mu === false)
                          {
                              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                              $this->NM_rollback_db();
                              if ($this->NM_ajax_flag)
                              {
                                  form_inmuebles_mob_pack_ajax_response();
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
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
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
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                          { 
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                          {
                              $comando = "INSERT INTO documentosinmueble (" . $NM_cmp_auto . ", carga, id_inmuebledoc) VALUES (" . $NM_seq_auto . ", " . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
                          }
                          else
                          {
                              $comando = "INSERT INTO documentosinmueble (carga, id_inmuebledoc) VALUES (" . $this->Db->qstr($aUlFileData[1]) . ", " . $this->id_inmuebles . ")"; 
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
                                  form_inmuebles_mob_pack_ajax_response();
                              }
                              exit;
                          }
                          $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
                          $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
                          if (!@is_dir($sMUDirDest))
                          {
                              nm_mkdir($sMUDirDest);
                          }
                          @copy($this->Ini->root . $this->Ini->path_imag_temp . '/' . $aUlFileData[2], $sMUDirDest . $aUlFileData[1]);
                      }
                  }
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_inmuebles = substr($this->Db->qstr($this->id_inmuebles), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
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
              $sMUDelete = "SELECT carga FROM fotografias WHERE ID_Inmueble = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                   exit;
              }
              $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
              $sMUDirDest = $this->Ini->root . $this->Ini->path_imagens .  $sMUSubDir . '/';
              while (!$rs_mu->EOF)
              {
                  $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                  $rs_mu->MoveNext();
              }
              $rs_mu->Close();
              $sMUDelete = "DELETE FROM fotografias WHERE ID_Inmueble = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
              $sMUDelete = "SELECT carga FROM documentosinmueble WHERE id_inmuebledoc = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                   exit;
              }
              $sMUSubDir = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
              $sMUDirDest = $this->Ini->path_doc . $sMUSubDir . '/';
              while (!$rs_mu->EOF)
              {
                  $aEraseFiles[] = array('dir' => $sMUDirDest, 'file' => $rs_mu->fields[0]);
                  $rs_mu->MoveNext();
              }
              $rs_mu->Close();
              $sMUDelete = "DELETE FROM documentosinmueble WHERE id_inmuebledoc = " . $this->id_inmuebles . "";
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $sMUDelete;
              $rs_mu = $this->Db->Execute($sMUDelete);
              if ($rs_mu === false)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg());
                  $this->NM_rollback_db();
                  if ($this->NM_ajax_flag)
                  {
                      form_inmuebles_mob_pack_ajax_response();
                  }
                  exit;
              }
              $rs_mu->Close();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where ID_INMUEBLES = $this->id_inmuebles "); 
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
                          form_inmuebles_mob_pack_ajax_response();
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
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         $insertar="INSERT INTO historico (fecha,id_inmueble,Direccion,Municipio,Valor_Arriendo,Valor_Admon,Propietario,Operacion)
VALUES (NOW(),$this->id_inmuebles ,'$this->direccion',$this->ubicacion_id_ubicacion ,'$this->valor','$this->admoninmueble',
		$this->propietario_id_propietario ,$this->operacion )";


     $nm_select = $insertar; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_inmuebles_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         $insertar="INSERT INTO historico (fecha,id_inmueble,Direccion,Municipio,Valor_Arriendo,Valor_Admon,Propietario,Operacion)
VALUES (NOW(),$this->id_inmuebles ,'$this->direccion',$this->ubicacion_id_ubicacion ,'$this->valor','$this->admoninmueble',
		$this->propietario_id_propietario ,$this->operacion )";


     $nm_select = $insertar; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_inmuebles_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['parms'] = "id_inmuebles?#?$this->id_inmuebles?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_inmuebles = substr($this->Db->qstr($this->id_inmuebles), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_inmuebles)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_inmuebles) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_inmuebles_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total'] = $qt_geral_reg_form_inmuebles_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_inmuebles))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "ID_INMUEBLES < $this->id_inmuebles "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "ID_INMUEBLES < $this->id_inmuebles "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "ID_INMUEBLES < $this->id_inmuebles "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "ID_INMUEBLES < $this->id_inmuebles "; 
              }
              else  
              {
                  $Key_Where = "ID_INMUEBLES < $this->id_inmuebles "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_inmuebles_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] > $qt_geral_reg_form_inmuebles_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = $qt_geral_reg_form_inmuebles_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = $qt_geral_reg_form_inmuebles_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT ID_INMUEBLES, Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, str_replace (convert(char(10),FechaIngreso,102), '.', '-') + ' ' + convert(char(8),FechaIngreso,20), Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT ID_INMUEBLES, Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, convert(char(23),FechaIngreso,121), Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT ID_INMUEBLES, Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT ID_INMUEBLES, Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, EXTEND(FechaIngreso, YEAR TO FRACTION), Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT ID_INMUEBLES, Empleados_ID_Empleado, Area_ID_Zona, Propietario_ID_PROPIETARIO, Ubicacion_ID_UBICACION, Propiedad_ID_PROPIEDAD, Operacion, Direccion, Valor, FechaIngreso, Metros, Dormitorios, Banos, LLaves, Sala, Comedor, Cocina, Terraza, Estrato, Hservicio, Ascensor, Patio, Piscina, Zlabores, Garaje, Jardines, Closet, Estudio, Observaciones, EstadoInmueble, AdmonInmueble, usuario, destino, comision, iva, seguro_inmobiliario, nombre_seguro, porcentaje_seguro, mat_inmo, cedula_cat, servicio_publico from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "ID_INMUEBLES = $this->id_inmuebles"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "ID_INMUEBLES = $this->id_inmuebles"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "ID_INMUEBLES = $this->id_inmuebles"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "ID_INMUEBLES = $this->id_inmuebles"; 
              }  
              else  
              {
                  $aWhere[] = "ID_INMUEBLES = $this->id_inmuebles"; 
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
          $sc_order_by = "ID_INMUEBLES";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['QR'] = $this->nmgp_botoes['QR'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['QR'] = $this->nmgp_botoes['QR'] = "off";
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
              $this->id_inmuebles = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_inmuebles'] = $this->id_inmuebles;
              $this->empleados_id_empleado = $rs->fields[1] ; 
              $this->nmgp_dados_select['empleados_id_empleado'] = $this->empleados_id_empleado;
              $this->area_id_zona = $rs->fields[2] ; 
              $this->nmgp_dados_select['area_id_zona'] = $this->area_id_zona;
              $this->propietario_id_propietario = $rs->fields[3] ; 
              $this->nmgp_dados_select['propietario_id_propietario'] = $this->propietario_id_propietario;
              $this->ubicacion_id_ubicacion = $rs->fields[4] ; 
              $this->nmgp_dados_select['ubicacion_id_ubicacion'] = $this->ubicacion_id_ubicacion;
              $this->propiedad_id_propiedad = $rs->fields[5] ; 
              $this->nmgp_dados_select['propiedad_id_propiedad'] = $this->propiedad_id_propiedad;
              $this->operacion = $rs->fields[6] ; 
              $this->nmgp_dados_select['operacion'] = $this->operacion;
              $this->direccion = $rs->fields[7] ; 
              $this->nmgp_dados_select['direccion'] = $this->direccion;
              $this->valor = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['valor'] = $this->valor;
              $this->fechaingreso = $rs->fields[9] ; 
              if (substr($this->fechaingreso, 10, 1) == "-") 
              { 
                 $this->fechaingreso = substr($this->fechaingreso, 0, 10) . " " . substr($this->fechaingreso, 11);
              } 
              if (substr($this->fechaingreso, 13, 1) == ".") 
              { 
                 $this->fechaingreso = substr($this->fechaingreso, 0, 13) . ":" . substr($this->fechaingreso, 14, 2) . ":" . substr($this->fechaingreso, 17);
              } 
              $this->nmgp_dados_select['fechaingreso'] = $this->fechaingreso;
              $this->metros = $rs->fields[10] ; 
              $this->nmgp_dados_select['metros'] = $this->metros;
              $this->dormitorios = $rs->fields[11] ; 
              $this->nmgp_dados_select['dormitorios'] = $this->dormitorios;
              $this->banos = $rs->fields[12] ; 
              $this->nmgp_dados_select['banos'] = $this->banos;
              $this->llaves = $rs->fields[13] ; 
              $this->nmgp_dados_select['llaves'] = $this->llaves;
              $this->sala = $rs->fields[14] ; 
              $this->nmgp_dados_select['sala'] = $this->sala;
              $this->comedor = $rs->fields[15] ; 
              $this->nmgp_dados_select['comedor'] = $this->comedor;
              $this->cocina = $rs->fields[16] ; 
              $this->nmgp_dados_select['cocina'] = $this->cocina;
              $this->terraza = $rs->fields[17] ; 
              $this->nmgp_dados_select['terraza'] = $this->terraza;
              $this->estrato = $rs->fields[18] ; 
              $this->nmgp_dados_select['estrato'] = $this->estrato;
              $this->hservicio = $rs->fields[19] ; 
              $this->nmgp_dados_select['hservicio'] = $this->hservicio;
              $this->ascensor = $rs->fields[20] ; 
              $this->nmgp_dados_select['ascensor'] = $this->ascensor;
              $this->patio = $rs->fields[21] ; 
              $this->nmgp_dados_select['patio'] = $this->patio;
              $this->piscina = $rs->fields[22] ; 
              $this->nmgp_dados_select['piscina'] = $this->piscina;
              $this->zlabores = $rs->fields[23] ; 
              $this->nmgp_dados_select['zlabores'] = $this->zlabores;
              $this->garaje = $rs->fields[24] ; 
              $this->nmgp_dados_select['garaje'] = $this->garaje;
              $this->jardines = $rs->fields[25] ; 
              $this->nmgp_dados_select['jardines'] = $this->jardines;
              $this->closet = $rs->fields[26] ; 
              $this->nmgp_dados_select['closet'] = $this->closet;
              $this->estudio = $rs->fields[27] ; 
              $this->nmgp_dados_select['estudio'] = $this->estudio;
              $this->observaciones = $rs->fields[28] ; 
              $this->nmgp_dados_select['observaciones'] = $this->observaciones;
              $this->estadoinmueble = $rs->fields[29] ; 
              $this->nmgp_dados_select['estadoinmueble'] = $this->estadoinmueble;
              $this->admoninmueble = trim($rs->fields[30]) ; 
              $this->nmgp_dados_select['admoninmueble'] = $this->admoninmueble;
              $this->usuario = $rs->fields[31] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->destino = $rs->fields[32] ; 
              $this->nmgp_dados_select['destino'] = $this->destino;
              $this->comision = trim($rs->fields[33]) ; 
              $this->nmgp_dados_select['comision'] = $this->comision;
              $this->iva = trim($rs->fields[34]) ; 
              $this->nmgp_dados_select['iva'] = $this->iva;
              $this->seguro_inmobiliario = $rs->fields[35] ; 
              $this->nmgp_dados_select['seguro_inmobiliario'] = $this->seguro_inmobiliario;
              $this->nombre_seguro = $rs->fields[36] ; 
              $this->nmgp_dados_select['nombre_seguro'] = $this->nombre_seguro;
              $this->porcentaje_seguro = trim($rs->fields[37]) ; 
              $this->nmgp_dados_select['porcentaje_seguro'] = $this->porcentaje_seguro;
              $this->mat_inmo = $rs->fields[38] ; 
              $this->nmgp_dados_select['mat_inmo'] = $this->mat_inmo;
              $this->cedula_cat = $rs->fields[39] ; 
              $this->nmgp_dados_select['cedula_cat'] = $this->cedula_cat;
              $this->servicio_publico = $rs->fields[40] ; 
              $this->nmgp_dados_select['servicio_publico'] = $this->servicio_publico;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_inmuebles = (string)$this->id_inmuebles; 
              $this->empleados_id_empleado = (string)$this->empleados_id_empleado; 
              $this->area_id_zona = (string)$this->area_id_zona; 
              $this->propietario_id_propietario = (string)$this->propietario_id_propietario; 
              $this->ubicacion_id_ubicacion = (string)$this->ubicacion_id_ubicacion; 
              $this->propiedad_id_propiedad = (string)$this->propiedad_id_propiedad; 
              $this->operacion = (string)$this->operacion; 
              $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
              $this->valor = (string)$this->valor; 
              $this->metros = (string)$this->metros; 
              $this->dormitorios = (string)$this->dormitorios; 
              $this->banos = (string)$this->banos; 
              $this->llaves = (string)$this->llaves; 
              $this->sala = (string)$this->sala; 
              $this->comedor = (string)$this->comedor; 
              $this->cocina = (string)$this->cocina; 
              $this->terraza = (string)$this->terraza; 
              $this->estrato = (string)$this->estrato; 
              $this->ascensor = (string)$this->ascensor; 
              $this->patio = (string)$this->patio; 
              $this->piscina = (string)$this->piscina; 
              $this->zlabores = (string)$this->zlabores; 
              $this->garaje = (string)$this->garaje; 
              $this->jardines = (string)$this->jardines; 
              $this->closet = (string)$this->closet; 
              $this->admoninmueble = (strpos(strtolower($this->admoninmueble), "e")) ? (float)$this->admoninmueble : $this->admoninmueble; 
              $this->admoninmueble = (string)$this->admoninmueble; 
              $this->comision = (strpos(strtolower($this->comision), "e")) ? (float)$this->comision : $this->comision; 
              $this->comision = (string)$this->comision; 
              $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
              $this->iva = (string)$this->iva; 
              $this->seguro_inmobiliario = (string)$this->seguro_inmobiliario; 
              $this->nombre_seguro = (string)$this->nombre_seguro; 
              $this->porcentaje_seguro = (strpos(strtolower($this->porcentaje_seguro), "e")) ? (float)$this->porcentaje_seguro : $this->porcentaje_seguro; 
              $this->porcentaje_seguro = (string)$this->porcentaje_seguro; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['parms'] = "id_inmuebles?#?$this->id_inmuebles?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sub_dir'][0]  = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sub_dir'][1]  = "" . $this->nm_tira_formatacao_id_inmuebles($this->id_inmuebles);
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['reg_start'] < $qt_geral_reg_form_inmuebles_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opcao']   = '';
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
              $this->id_inmuebles = "";  
              $this->nmgp_dados_form["id_inmuebles"] = $this->id_inmuebles;
              $this->empleados_id_empleado = "";  
              $this->nmgp_dados_form["empleados_id_empleado"] = $this->empleados_id_empleado;
              $this->area_id_zona = "";  
              $this->nmgp_dados_form["area_id_zona"] = $this->area_id_zona;
              $this->propietario_id_propietario = "";  
              $this->nmgp_dados_form["propietario_id_propietario"] = $this->propietario_id_propietario;
              $this->ubicacion_id_ubicacion = "";  
              $this->nmgp_dados_form["ubicacion_id_ubicacion"] = $this->ubicacion_id_ubicacion;
              $this->propiedad_id_propiedad = "";  
              $this->nmgp_dados_form["propiedad_id_propiedad"] = $this->propiedad_id_propiedad;
              $this->operacion = "";  
              $this->nmgp_dados_form["operacion"] = $this->operacion;
              $this->direccion = "";  
              $this->nmgp_dados_form["direccion"] = $this->direccion;
              $this->valor = "";  
              $this->nmgp_dados_form["valor"] = $this->valor;
              $this->fechaingreso =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fechaingreso"] = $this->fechaingreso;
              $this->metros = "";  
              $this->nmgp_dados_form["metros"] = $this->metros;
              $this->dormitorios = "";  
              $this->nmgp_dados_form["dormitorios"] = $this->dormitorios;
              $this->banos = "";  
              $this->nmgp_dados_form["banos"] = $this->banos;
              $this->llaves = "";  
              $this->nmgp_dados_form["llaves"] = $this->llaves;
              $this->sala = "";  
              $this->nmgp_dados_form["sala"] = $this->sala;
              $this->comedor = "";  
              $this->nmgp_dados_form["comedor"] = $this->comedor;
              $this->cocina = "";  
              $this->nmgp_dados_form["cocina"] = $this->cocina;
              $this->terraza = "";  
              $this->nmgp_dados_form["terraza"] = $this->terraza;
              $this->estrato = "0";  
              $this->nmgp_dados_form["estrato"] = $this->estrato;
              $this->hservicio = "";  
              $this->nmgp_dados_form["hservicio"] = $this->hservicio;
              $this->ascensor = "";  
              $this->nmgp_dados_form["ascensor"] = $this->ascensor;
              $this->patio = "";  
              $this->nmgp_dados_form["patio"] = $this->patio;
              $this->piscina = "";  
              $this->nmgp_dados_form["piscina"] = $this->piscina;
              $this->zlabores = "";  
              $this->nmgp_dados_form["zlabores"] = $this->zlabores;
              $this->garaje = "";  
              $this->nmgp_dados_form["garaje"] = $this->garaje;
              $this->jardines = "";  
              $this->nmgp_dados_form["jardines"] = $this->jardines;
              $this->closet = "";  
              $this->nmgp_dados_form["closet"] = $this->closet;
              $this->estudio = "";  
              $this->nmgp_dados_form["estudio"] = $this->estudio;
              $this->observaciones = "";  
              $this->nmgp_dados_form["observaciones"] = $this->observaciones;
              $this->estadoinmueble = "";  
              $this->nmgp_dados_form["estadoinmueble"] = $this->estadoinmueble;
              $this->admoninmueble = "";  
              $this->nmgp_dados_form["admoninmueble"] = $this->admoninmueble;
              $this->usuario = "" . $_SESSION['usr_login'] . "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->destino = "";  
              $this->nmgp_dados_form["destino"] = $this->destino;
              $this->comision = "";  
              $this->nmgp_dados_form["comision"] = $this->comision;
              $this->iva = "";  
              $this->nmgp_dados_form["iva"] = $this->iva;
              $this->seguro_inmobiliario = "";  
              $this->nmgp_dados_form["seguro_inmobiliario"] = $this->seguro_inmobiliario;
              $this->nombre_seguro = "";  
              $this->nmgp_dados_form["nombre_seguro"] = $this->nombre_seguro;
              $this->porcentaje_seguro = "";  
              $this->nmgp_dados_form["porcentaje_seguro"] = $this->porcentaje_seguro;
              $this->mat_inmo = "";  
              $this->nmgp_dados_form["mat_inmo"] = $this->mat_inmo;
              $this->cedula_cat = "";  
              $this->nmgp_dados_form["cedula_cat"] = $this->cedula_cat;
              $this->servicio_publico = "";  
              $this->nmgp_dados_form["servicio_publico"] = $this->servicio_publico;
              $this->doc = "";  
              $this->nmgp_dados_form["doc"] = $this->doc;
              $this->fotos = "";  
              $this->nmgp_dados_form["fotos"] = $this->fotos;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select'];
                  $this->empleados_id_empleado = $this->nmgp_dados_select['empleados_id_empleado'];  
                  $this->area_id_zona = $this->nmgp_dados_select['area_id_zona'];  
                  $this->propietario_id_propietario = $this->nmgp_dados_select['propietario_id_propietario'];  
                  $this->ubicacion_id_ubicacion = $this->nmgp_dados_select['ubicacion_id_ubicacion'];  
                  $this->propiedad_id_propiedad = $this->nmgp_dados_select['propiedad_id_propiedad'];  
                  $this->operacion = $this->nmgp_dados_select['operacion'];  
                  $this->direccion = $this->nmgp_dados_select['direccion'];  
                  $this->valor = $this->nmgp_dados_select['valor'];  
                  $this->fechaingreso = $this->nmgp_dados_select['fechaingreso'];  
                  $this->metros = $this->nmgp_dados_select['metros'];  
                  $this->dormitorios = $this->nmgp_dados_select['dormitorios'];  
                  $this->banos = $this->nmgp_dados_select['banos'];  
                  $this->llaves = $this->nmgp_dados_select['llaves'];  
                  $this->sala = $this->nmgp_dados_select['sala'];  
                  $this->comedor = $this->nmgp_dados_select['comedor'];  
                  $this->cocina = $this->nmgp_dados_select['cocina'];  
                  $this->terraza = $this->nmgp_dados_select['terraza'];  
                  $this->estrato = $this->nmgp_dados_select['estrato'];  
                  $this->hservicio = $this->nmgp_dados_select['hservicio'];  
                  $this->ascensor = $this->nmgp_dados_select['ascensor'];  
                  $this->patio = $this->nmgp_dados_select['patio'];  
                  $this->piscina = $this->nmgp_dados_select['piscina'];  
                  $this->zlabores = $this->nmgp_dados_select['zlabores'];  
                  $this->garaje = $this->nmgp_dados_select['garaje'];  
                  $this->jardines = $this->nmgp_dados_select['jardines'];  
                  $this->closet = $this->nmgp_dados_select['closet'];  
                  $this->estudio = $this->nmgp_dados_select['estudio'];  
                  $this->observaciones = $this->nmgp_dados_select['observaciones'];  
                  $this->estadoinmueble = $this->nmgp_dados_select['estadoinmueble'];  
                  $this->admoninmueble = $this->nmgp_dados_select['admoninmueble'];  
                  $this->usuario = $this->nmgp_dados_select['usuario'];  
                  $this->destino = $this->nmgp_dados_select['destino'];  
                  $this->comision = $this->nmgp_dados_select['comision'];  
                  $this->iva = $this->nmgp_dados_select['iva'];  
                  $this->seguro_inmobiliario = $this->nmgp_dados_select['seguro_inmobiliario'];  
                  $this->nombre_seguro = $this->nmgp_dados_select['nombre_seguro'];  
                  $this->porcentaje_seguro = $this->nmgp_dados_select['porcentaje_seguro'];  
                  $this->mat_inmo = $this->nmgp_dados_select['mat_inmo'];  
                  $this->cedula_cat = $this->nmgp_dados_select['cedula_cat'];  
                  $this->servicio_publico = $this->nmgp_dados_select['servicio_publico'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES < $this->id_inmuebles" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_inmuebles = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " where ID_INMUEBLES > $this->id_inmuebles" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_inmuebles = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_inmuebles = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(ID_INMUEBLES) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_inmuebles = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_inmuebles'] =  $this->id_inmuebles;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dados_select'];
           $this->SC_log_arr['fields']['Empleados_ID_Empleado']['0'] =  $nmgp_dados_select['empleados_id_empleado'];
           $this->SC_log_arr['fields']['Area_ID_Zona']['0'] =  $nmgp_dados_select['area_id_zona'];
           $this->SC_log_arr['fields']['Propietario_ID_PROPIETARIO']['0'] =  $nmgp_dados_select['propietario_id_propietario'];
           $this->SC_log_arr['fields']['Ubicacion_ID_UBICACION']['0'] =  $nmgp_dados_select['ubicacion_id_ubicacion'];
           $this->SC_log_arr['fields']['Propiedad_ID_PROPIEDAD']['0'] =  $nmgp_dados_select['propiedad_id_propiedad'];
           $this->SC_log_arr['fields']['Operacion']['0'] =  $nmgp_dados_select['operacion'];
           $this->SC_log_arr['fields']['Direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['Valor']['0'] =  $nmgp_dados_select['valor'];
           $this->SC_log_arr['fields']['FechaIngreso']['0'] =  $nmgp_dados_select['fechaingreso'];
           $this->SC_log_arr['fields']['Metros']['0'] =  $nmgp_dados_select['metros'];
           $this->SC_log_arr['fields']['Dormitorios']['0'] =  $nmgp_dados_select['dormitorios'];
           $this->SC_log_arr['fields']['Banos']['0'] =  $nmgp_dados_select['banos'];
           $this->SC_log_arr['fields']['LLaves']['0'] =  $nmgp_dados_select['llaves'];
           $this->SC_log_arr['fields']['Sala']['0'] =  $nmgp_dados_select['sala'];
           $this->SC_log_arr['fields']['Comedor']['0'] =  $nmgp_dados_select['comedor'];
           $this->SC_log_arr['fields']['Cocina']['0'] =  $nmgp_dados_select['cocina'];
           $this->SC_log_arr['fields']['Terraza']['0'] =  $nmgp_dados_select['terraza'];
           $this->SC_log_arr['fields']['Estrato']['0'] =  $nmgp_dados_select['estrato'];
           $this->SC_log_arr['fields']['Hservicio']['0'] =  $nmgp_dados_select['hservicio'];
           $this->SC_log_arr['fields']['Ascensor']['0'] =  $nmgp_dados_select['ascensor'];
           $this->SC_log_arr['fields']['Patio']['0'] =  $nmgp_dados_select['patio'];
           $this->SC_log_arr['fields']['Piscina']['0'] =  $nmgp_dados_select['piscina'];
           $this->SC_log_arr['fields']['Zlabores']['0'] =  $nmgp_dados_select['zlabores'];
           $this->SC_log_arr['fields']['Garaje']['0'] =  $nmgp_dados_select['garaje'];
           $this->SC_log_arr['fields']['Jardines']['0'] =  $nmgp_dados_select['jardines'];
           $this->SC_log_arr['fields']['Closet']['0'] =  $nmgp_dados_select['closet'];
           $this->SC_log_arr['fields']['Estudio']['0'] =  $nmgp_dados_select['estudio'];
           $this->SC_log_arr['fields']['Observaciones']['0'] =  $nmgp_dados_select['observaciones'];
           $this->SC_log_arr['fields']['EstadoInmueble']['0'] =  $nmgp_dados_select['estadoinmueble'];
           $this->SC_log_arr['fields']['AdmonInmueble']['0'] =  $nmgp_dados_select['admoninmueble'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['destino']['0'] =  $nmgp_dados_select['destino'];
           $this->SC_log_arr['fields']['comision']['0'] =  $nmgp_dados_select['comision'];
           $this->SC_log_arr['fields']['iva']['0'] =  $nmgp_dados_select['iva'];
           $this->SC_log_arr['fields']['seguro_inmobiliario']['0'] =  $nmgp_dados_select['seguro_inmobiliario'];
           $this->SC_log_arr['fields']['nombre_seguro']['0'] =  $nmgp_dados_select['nombre_seguro'];
           $this->SC_log_arr['fields']['porcentaje_seguro']['0'] =  $nmgp_dados_select['porcentaje_seguro'];
           $this->SC_log_arr['fields']['mat_inmo']['0'] =  $nmgp_dados_select['mat_inmo'];
           $this->SC_log_arr['fields']['cedula_cat']['0'] =  $nmgp_dados_select['cedula_cat'];
           $this->SC_log_arr['fields']['servicio_publico']['0'] =  $nmgp_dados_select['servicio_publico'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['Empleados_ID_Empleado']['1'] =  $this->empleados_id_empleado;
       $this->SC_log_arr['fields']['Area_ID_Zona']['1'] =  $this->area_id_zona;
       $this->SC_log_arr['fields']['Propietario_ID_PROPIETARIO']['1'] =  $this->propietario_id_propietario;
       $this->SC_log_arr['fields']['Ubicacion_ID_UBICACION']['1'] =  $this->ubicacion_id_ubicacion;
       $this->SC_log_arr['fields']['Propiedad_ID_PROPIEDAD']['1'] =  $this->propiedad_id_propiedad;
       $this->SC_log_arr['fields']['Operacion']['1'] =  $this->operacion;
       $this->SC_log_arr['fields']['Direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['Valor']['1'] =  $this->valor;
       $this->SC_log_arr['fields']['FechaIngreso']['1'] =  $this->fechaingreso;
       $this->SC_log_arr['fields']['Metros']['1'] =  $this->metros;
       $this->SC_log_arr['fields']['Dormitorios']['1'] =  $this->dormitorios;
       $this->SC_log_arr['fields']['Banos']['1'] =  $this->banos;
       $this->SC_log_arr['fields']['LLaves']['1'] =  $this->llaves;
       $this->SC_log_arr['fields']['Sala']['1'] =  $this->sala;
       $this->SC_log_arr['fields']['Comedor']['1'] =  $this->comedor;
       $this->SC_log_arr['fields']['Cocina']['1'] =  $this->cocina;
       $this->SC_log_arr['fields']['Terraza']['1'] =  $this->terraza;
       $this->SC_log_arr['fields']['Estrato']['1'] =  $this->estrato;
       $this->SC_log_arr['fields']['Hservicio']['1'] =  $this->hservicio;
       $this->SC_log_arr['fields']['Ascensor']['1'] =  $this->ascensor;
       $this->SC_log_arr['fields']['Patio']['1'] =  $this->patio;
       $this->SC_log_arr['fields']['Piscina']['1'] =  $this->piscina;
       $this->SC_log_arr['fields']['Zlabores']['1'] =  $this->zlabores;
       $this->SC_log_arr['fields']['Garaje']['1'] =  $this->garaje;
       $this->SC_log_arr['fields']['Jardines']['1'] =  $this->jardines;
       $this->SC_log_arr['fields']['Closet']['1'] =  $this->closet;
       $this->SC_log_arr['fields']['Estudio']['1'] =  $this->estudio;
       $this->SC_log_arr['fields']['Observaciones']['1'] =  $this->observaciones;
       $this->SC_log_arr['fields']['EstadoInmueble']['1'] =  $this->estadoinmueble;
       $this->SC_log_arr['fields']['AdmonInmueble']['1'] =  $this->admoninmueble;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['destino']['1'] =  $this->destino;
       $this->SC_log_arr['fields']['comision']['1'] =  $this->comision;
       $this->SC_log_arr['fields']['iva']['1'] =  $this->iva;
       $this->SC_log_arr['fields']['seguro_inmobiliario']['1'] =  $this->seguro_inmobiliario;
       $this->SC_log_arr['fields']['nombre_seguro']['1'] =  $this->nombre_seguro;
       $this->SC_log_arr['fields']['porcentaje_seguro']['1'] =  $this->porcentaje_seguro;
       $this->SC_log_arr['fields']['mat_inmo']['1'] =  $this->mat_inmo;
       $this->SC_log_arr['fields']['cedula_cat']['1'] =  $this->cedula_cat;
       $this->SC_log_arr['fields']['servicio_publico']['1'] =  $this->servicio_publico;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles']['record_state'][$sc_seq_vert]['buttons']['update'];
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
function FechaVenta_onChange()
{
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         
$original_fechaingreso = $this->fechaingreso;



$current_date = $this->fechaingreso ;
$amount_days  = $this->nm_data->Dif_Datas($fechaventa , 'aaaa-mm-dd', $current_date, 'aaaa-mm-dd');

if($amount_days  > 0)
{
}
elseif($amount_days  == 0)
{
}
elseif($amount_days  < 0)
{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= 'Fecha Anterior a Fecha de Ingreso';
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_inmuebles_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = 'Fecha Anterior a Fecha de Ingreso';
 }
;
}


$modificado_fechaingreso = $this->fechaingreso;
$this->nm_formatar_campos('fechaingreso');
if ($original_fechaingreso !== $modificado_fechaingreso || isset($this->nmgp_cmp_readonly['fechaingreso']) || (isset($bFlagRead_fechaingreso) && $bFlagRead_fechaingreso))
{
    $this->ajax_return_values_fechaingreso(true);
}
form_inmuebles_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
}
function Operacion_onChange()
{
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         
$original_operacion = $this->operacion;



if ($this->operacion  == '1')     
{
	$this->sc_field_readonly("fechaventa", 'on');
}
else      
{
	$this->sc_field_readonly("fechaventa", 'off');
}


$modificado_operacion = $this->operacion;
$this->nm_formatar_campos('operacion');
if ($original_operacion !== $modificado_operacion || isset($this->nmgp_cmp_readonly['operacion']) || (isset($bFlagRead_operacion) && $bFlagRead_operacion))
{
    $this->ajax_return_values_operacion(true);
}
form_inmuebles_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
}
function enlaces_head(){
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'on';
         
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['form_inmuebles_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_inmuebles_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['retorno_edit'] . "';";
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
             $this->ajax_return_values_fotos(true);
             $this->ajax_return_values_doc(true);
         }
     }
        include_once("form_inmuebles_mob_form0.php");
        include_once("form_inmuebles_mob_form1.php");
        include_once("form_inmuebles_mob_form2.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag2' => '1',
                        'Pag3' => '2',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                                3 => 'on',
                                4 => 'on',
                        ),
                        'pag2' => array(
                                5 => 'on',
                        ),
                        'Pag3' => array(
                                6 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag1',
                        4 => 'Pag1',
                        5 => 'pag2',
                        6 => 'Pag3',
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['csrf_token'];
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

   function Form_lookup_operacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_operacion, nombre  FROM operacion  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'][] = $rs->fields[0];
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
   function Form_lookup_area_id_zona()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_Zona, Zona  FROM area  ORDER BY Zona";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'][] = $rs->fields[0];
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
   function Form_lookup_propiedad_id_propiedad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_PROPIEDAD, TIPO  FROM propiedad  ORDER BY TIPO";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'][] = $rs->fields[0];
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
   function Form_lookup_destino()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_destino, descripcion  FROM destino_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'][] = $rs->fields[0];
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
   function Form_lookup_servicio_publico()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "ENERGIA?#?1?#??@?";
       $nmgp_def_dados .= "AGUA?#?2?#??@?";
       $nmgp_def_dados .= "GAS?#?3?#??@?";
       $nmgp_def_dados .= "TELEFONIA?#?4?#??@?";
       $nmgp_def_dados .= "TELEVISION?#?5?#??@?";
       $nmgp_def_dados .= "OTRO?#?6?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_seguro_inmobiliario()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_nombre_seguro()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM aseguradoras  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'][] = $rs->fields[0];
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
   function Form_lookup_estadoinmueble()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM estado_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_inmuebles_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "ID_INMUEBLES", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Empleados_ID_Empleado", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_area_id_zona($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "Area_ID_Zona", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Propietario_ID_PROPIETARIO", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Ubicacion_ID_UBICACION", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_propiedad_id_propiedad($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "Propiedad_ID_PROPIEDAD", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_operacion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "Operacion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Direccion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Valor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Metros", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Dormitorios", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Banos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "LLaves", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Sala", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Comedor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Cocina", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Terraza", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Estrato", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Hservicio", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Ascensor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Patio", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Piscina", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Zlabores", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Garaje", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Jardines", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Closet", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Estudio", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Observaciones", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_estadoinmueble($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "EstadoInmueble", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "AdmonInmueble", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_inmuebles_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['total'] = $qt_geral_reg_form_inmuebles_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_inmuebles_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_inmuebles_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_inmuebles";$nm_numeric[] = "empleados_id_empleado";$nm_numeric[] = "area_id_zona";$nm_numeric[] = "propietario_id_propietario";$nm_numeric[] = "ubicacion_id_ubicacion";$nm_numeric[] = "propiedad_id_propiedad";$nm_numeric[] = "operacion";$nm_numeric[] = "valor";$nm_numeric[] = "metros";$nm_numeric[] = "dormitorios";$nm_numeric[] = "banos";$nm_numeric[] = "llaves";$nm_numeric[] = "sala";$nm_numeric[] = "comedor";$nm_numeric[] = "cocina";$nm_numeric[] = "terraza";$nm_numeric[] = "estrato";$nm_numeric[] = "ascensor";$nm_numeric[] = "patio";$nm_numeric[] = "piscina";$nm_numeric[] = "zlabores";$nm_numeric[] = "garaje";$nm_numeric[] = "jardines";$nm_numeric[] = "closet";$nm_numeric[] = "admoninmueble";$nm_numeric[] = "comision";$nm_numeric[] = "iva";$nm_numeric[] = "seguro_inmobiliario";$nm_numeric[] = "nombre_seguro";$nm_numeric[] = "porcentaje_seguro";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['decimal_db'] == ".")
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
      $Nm_datas['fechaingreso'] = "datetime";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['SC_sep_date1'];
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
   function SC_lookup_empleados_id_empleado($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido), id_t FROM empleados WHERE (concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido, id_t FROM empleados WHERE (primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%')" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%')" ; 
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
   function SC_lookup_area_id_zona($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT Zona, ID_Zona FROM area WHERE (Zona LIKE '%$campo%')" ; 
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
   function SC_lookup_propietario_id_propietario($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT razon_social, idproveedores FROM proveedores WHERE (razon_social LIKE '%$campo%')" ; 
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
   function SC_lookup_ubicacion_id_ubicacion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombremunicipio, idmunicipios FROM municipio WHERE (nombremunicipio LIKE '%$campo%')" ; 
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
   function SC_lookup_propiedad_id_propiedad($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT TIPO, ID_PROPIEDAD FROM propiedad WHERE (TIPO LIKE '%$campo%')" ; 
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
   function SC_lookup_operacion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, id_operacion FROM operacion WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_estadoinmueble($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT descripcion, id FROM estado_inmueble WHERE (descripcion LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_inmuebles_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_inmuebles_mob_fim.php";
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
       form_inmuebles_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['masterValue']);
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

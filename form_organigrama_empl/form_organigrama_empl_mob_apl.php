<?php
//
class form_organigrama_empl_mob_apl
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
   var $id_t;
   var $id_empleado;
   var $primer_nombre;
   var $segundo_nombre;
   var $primer_apellido;
   var $segundo_apellido;
   var $sexo;
   var $direccion;
   var $estadociv;
   var $fnacimiento;
   var $telefono;
   var $celular;
   var $mail;
   var $cargo;
   var $cargo_1;
   var $salario;
   var $fecha_ing;
   var $fechafin;
   var $lugarnac;
   var $tipocont;
   var $ccost;
   var $eps;
   var $fechaeps;
   var $arl;
   var $fechaarl;
   var $fpen;
   var $fechapen;
   var $caja;
   var $fechacaja;
   var $riesgo;
   var $activo;
   var $formapago;
   var $estrato;
   var $escolaridad;
   var $tipo_sangre;
   var $fecharetiro;
   var $motivoret;
   var $foto;
   var $foto_scfile_name;
   var $foto_ul_name;
   var $foto_scfile_type;
   var $foto_ul_type;
   var $foto_limpa;
   var $foto_salva;
   var $out_foto;
   var $out1_foto;
   var $banco;
   var $ncuenta;
   var $tipocuenta;
   var $nrocarnet;
   var $fexpcarnet;
   var $fvencecarnet;
   var $profesion;
   var $observacion;
   var $empresa;
   var $fondocesan;
   var $fechafondocesa;
   var $identificatipo;
   var $rh;
   var $casa_propia;
   var $pratica_deporte;
   var $cual_deporte;
   var $alergico;
   var $nombre_alergia;
   var $personas_acargo;
   var $num_hijos;
   var $firma_digital;
   var $tipo_parametro;
   var $immediate_boss;
   var $termino_contrato;
   var $pago_auxilio;
   var $quincena_auxilio;
   var $metodo_pago;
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
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['cargo']))
          {
              $this->cargo = $this->NM_ajax_info['param']['cargo'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['foto']))
          {
              $this->foto = $this->NM_ajax_info['param']['foto'];
          }
          if (isset($this->NM_ajax_info['param']['foto_limpa']))
          {
              $this->foto_limpa = $this->NM_ajax_info['param']['foto_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['foto_salva']))
          {
              $this->foto_salva = $this->NM_ajax_info['param']['foto_salva'];
          }
          if (isset($this->NM_ajax_info['param']['foto_ul_name']))
          {
              $this->foto_ul_name = $this->NM_ajax_info['param']['foto_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['foto_ul_type']))
          {
              $this->foto_ul_type = $this->NM_ajax_info['param']['foto_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['id_t']))
          {
              $this->id_t = $this->NM_ajax_info['param']['id_t'];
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
          if (isset($this->NM_ajax_info['param']['primer_apellido']))
          {
              $this->primer_apellido = $this->NM_ajax_info['param']['primer_apellido'];
          }
          if (isset($this->NM_ajax_info['param']['primer_nombre']))
          {
              $this->primer_nombre = $this->NM_ajax_info['param']['primer_nombre'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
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
      if (isset($this->empkey) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["empkey"]) && isset($this->empkey)) 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["empkey"]) && isset($this->empkey)) 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['embutida_parms']);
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
                 nm_limpa_str_form_organigrama_empl_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->empkey)) 
          {
              $_SESSION['empkey'] = $this->empkey;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->empkey)) 
          {
              $_SESSION['empkey'] = $this->empkey;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_organigrama_empl_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_empkey)) {$this->sc_temp_empkey = (isset($_SESSION['empkey'])) ? $_SESSION['empkey'] : "";}
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

if( isset($_GET["empkey"]) ){
	$this->sc_temp_empkey = $_GET["empkey"];
}
if (isset($this->sc_temp_empkey)) { $_SESSION['empkey'] = $this->sc_temp_empkey;}
$_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_organigrama_empl_mob']['upload_field_info']['foto'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_organigrama_empl_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(jpg|png|gif)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '250',
          'upload_file_width'  => '250',
          'upload_file_aspect' => 'S',
          'upload_file_type'   => 'I',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_organigrama_empl_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_organigrama_empl_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_organigrama_empl_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_organigrama_empl_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_organigrama_empl_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_organigrama_empl_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " empleados";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_organigrama_empl_mob")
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
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);
      $this->Ini->form_table_width     = isset($str_form_table_width) && '' != trim($str_form_table_width) ? $str_form_table_width : '';



      $_SESSION['scriptcase']['error_icon']['form_organigrama_empl_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_organigrama_empl_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['foto_ul_name']) && '' != $this->NM_ajax_info['param']['foto_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_field_ul_name'][$this->foto_ul_name]))
          {
              $this->NM_ajax_info['param']['foto_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_field_ul_name'][$this->foto_ul_name];
          }
          $this->foto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['foto_ul_name'];
          $this->foto_scfile_name = substr($this->NM_ajax_info['param']['foto_ul_name'], 12);
          $this->foto_scfile_type = $this->NM_ajax_info['param']['foto_ul_type'];
          $this->foto_ul_name = $this->NM_ajax_info['param']['foto_ul_name'];
          $this->foto_ul_type = $this->NM_ajax_info['param']['foto_ul_type'];
      }
      elseif (isset($this->foto_ul_name) && '' != $this->foto_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_field_ul_name'][$this->foto_ul_name]))
          {
              $this->foto_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_field_ul_name'][$this->foto_ul_name];
          }
          $this->foto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->foto_ul_name;
          $this->foto_scfile_name = substr($this->foto_ul_name, 12);
          $this->foto_scfile_type = $this->foto_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "off";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "off";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "off";
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_orig'] = " where id_t = " . $_SESSION['empkey'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_pesq'] = " where id_t = " . $_SESSION['empkey'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_organigrama_empl_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_organigrama_empl_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_organigrama_empl_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form'];
          if (!isset($this->id_t)){$this->id_t = $this->nmgp_dados_form['id_t'];} 
          if (!isset($this->id_empleado)){$this->id_empleado = $this->nmgp_dados_form['id_empleado'];} 
          if (!isset($this->segundo_nombre)){$this->segundo_nombre = $this->nmgp_dados_form['segundo_nombre'];} 
          if (!isset($this->segundo_apellido)){$this->segundo_apellido = $this->nmgp_dados_form['segundo_apellido'];} 
          if (!isset($this->sexo)){$this->sexo = $this->nmgp_dados_form['sexo'];} 
          if (!isset($this->direccion)){$this->direccion = $this->nmgp_dados_form['direccion'];} 
          if (!isset($this->estadociv)){$this->estadociv = $this->nmgp_dados_form['estadociv'];} 
          if (!isset($this->fnacimiento)){$this->fnacimiento = $this->nmgp_dados_form['fnacimiento'];} 
          if (!isset($this->telefono)){$this->telefono = $this->nmgp_dados_form['telefono'];} 
          if (!isset($this->celular)){$this->celular = $this->nmgp_dados_form['celular'];} 
          if (!isset($this->mail)){$this->mail = $this->nmgp_dados_form['mail'];} 
          if (!isset($this->salario)){$this->salario = $this->nmgp_dados_form['salario'];} 
          if (!isset($this->fecha_ing)){$this->fecha_ing = $this->nmgp_dados_form['fecha_ing'];} 
          if (!isset($this->fechafin)){$this->fechafin = $this->nmgp_dados_form['fechafin'];} 
          if (!isset($this->lugarnac)){$this->lugarnac = $this->nmgp_dados_form['lugarnac'];} 
          if (!isset($this->tipocont)){$this->tipocont = $this->nmgp_dados_form['tipocont'];} 
          if (!isset($this->ccost)){$this->ccost = $this->nmgp_dados_form['ccost'];} 
          if (!isset($this->eps)){$this->eps = $this->nmgp_dados_form['eps'];} 
          if (!isset($this->fechaeps)){$this->fechaeps = $this->nmgp_dados_form['fechaeps'];} 
          if (!isset($this->arl)){$this->arl = $this->nmgp_dados_form['arl'];} 
          if (!isset($this->fechaarl)){$this->fechaarl = $this->nmgp_dados_form['fechaarl'];} 
          if (!isset($this->fpen)){$this->fpen = $this->nmgp_dados_form['fpen'];} 
          if (!isset($this->fechapen)){$this->fechapen = $this->nmgp_dados_form['fechapen'];} 
          if (!isset($this->caja)){$this->caja = $this->nmgp_dados_form['caja'];} 
          if (!isset($this->fechacaja)){$this->fechacaja = $this->nmgp_dados_form['fechacaja'];} 
          if (!isset($this->riesgo)){$this->riesgo = $this->nmgp_dados_form['riesgo'];} 
          if (!isset($this->activo)){$this->activo = $this->nmgp_dados_form['activo'];} 
          if (!isset($this->formapago)){$this->formapago = $this->nmgp_dados_form['formapago'];} 
          if (!isset($this->estrato)){$this->estrato = $this->nmgp_dados_form['estrato'];} 
          if (!isset($this->escolaridad)){$this->escolaridad = $this->nmgp_dados_form['escolaridad'];} 
          if (!isset($this->tipo_sangre)){$this->tipo_sangre = $this->nmgp_dados_form['tipo_sangre'];} 
          if (!isset($this->fecharetiro)){$this->fecharetiro = $this->nmgp_dados_form['fecharetiro'];} 
          if (!isset($this->motivoret)){$this->motivoret = $this->nmgp_dados_form['motivoret'];} 
          if (!isset($this->banco)){$this->banco = $this->nmgp_dados_form['banco'];} 
          if (!isset($this->ncuenta)){$this->ncuenta = $this->nmgp_dados_form['ncuenta'];} 
          if (!isset($this->tipocuenta)){$this->tipocuenta = $this->nmgp_dados_form['tipocuenta'];} 
          if (!isset($this->nrocarnet)){$this->nrocarnet = $this->nmgp_dados_form['nrocarnet'];} 
          if (!isset($this->fexpcarnet)){$this->fexpcarnet = $this->nmgp_dados_form['fexpcarnet'];} 
          if (!isset($this->fvencecarnet)){$this->fvencecarnet = $this->nmgp_dados_form['fvencecarnet'];} 
          if (!isset($this->profesion)){$this->profesion = $this->nmgp_dados_form['profesion'];} 
          if (!isset($this->observacion)){$this->observacion = $this->nmgp_dados_form['observacion'];} 
          if (!isset($this->empresa)){$this->empresa = $this->nmgp_dados_form['empresa'];} 
          if (!isset($this->fondocesan)){$this->fondocesan = $this->nmgp_dados_form['fondocesan'];} 
          if (!isset($this->fechafondocesa)){$this->fechafondocesa = $this->nmgp_dados_form['fechafondocesa'];} 
          if (!isset($this->identificatipo)){$this->identificatipo = $this->nmgp_dados_form['identificatipo'];} 
          if (!isset($this->rh)){$this->rh = $this->nmgp_dados_form['rh'];} 
          if (!isset($this->casa_propia)){$this->casa_propia = $this->nmgp_dados_form['casa_propia'];} 
          if (!isset($this->pratica_deporte)){$this->pratica_deporte = $this->nmgp_dados_form['pratica_deporte'];} 
          if (!isset($this->cual_deporte)){$this->cual_deporte = $this->nmgp_dados_form['cual_deporte'];} 
          if (!isset($this->alergico)){$this->alergico = $this->nmgp_dados_form['alergico'];} 
          if (!isset($this->nombre_alergia)){$this->nombre_alergia = $this->nmgp_dados_form['nombre_alergia'];} 
          if (!isset($this->personas_acargo)){$this->personas_acargo = $this->nmgp_dados_form['personas_acargo'];} 
          if (!isset($this->num_hijos)){$this->num_hijos = $this->nmgp_dados_form['num_hijos'];} 
          if (!isset($this->firma_digital)){$this->firma_digital = $this->nmgp_dados_form['firma_digital'];} 
          if (!isset($this->tipo_parametro)){$this->tipo_parametro = $this->nmgp_dados_form['tipo_parametro'];} 
          if (!isset($this->immediate_boss)){$this->immediate_boss = $this->nmgp_dados_form['immediate_boss'];} 
          if (!isset($this->termino_contrato)){$this->termino_contrato = $this->nmgp_dados_form['termino_contrato'];} 
          if (!isset($this->pago_auxilio)){$this->pago_auxilio = $this->nmgp_dados_form['pago_auxilio'];} 
          if (!isset($this->quincena_auxilio)){$this->quincena_auxilio = $this->nmgp_dados_form['quincena_auxilio'];} 
          if (!isset($this->metodo_pago)){$this->metodo_pago = $this->nmgp_dados_form['metodo_pago'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_organigrama_empl_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_organigrama_empl_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_organigrama_empl_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_organigrama_empl/form_organigrama_empl_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_organigrama_empl_mob_erro.class.php"); 
      }
      $this->Erro      = new form_organigrama_empl_mob_erro();
      $this->Erro->Ini = $this->Ini;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao']))
         { 
             if ($this->id_t != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_organigrama_empl_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
      if (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
      if (isset($this->cargo)) { $this->nm_limpa_alfa($this->cargo); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_t
      $this->field_config['id_t']               = array();
      $this->field_config['id_t']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_t']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_t']['symbol_dec'] = '';
      $this->field_config['id_t']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_t']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fnacimiento
      $this->field_config['fnacimiento']                 = array();
      $this->field_config['fnacimiento']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fnacimiento']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fnacimiento']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fnacimiento');
      //-- salario
      $this->field_config['salario']               = array();
      $this->field_config['salario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['salario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['salario']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['salario']['symbol_mon'] = '';
      $this->field_config['salario']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['salario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- fecha_ing
      $this->field_config['fecha_ing']                 = array();
      $this->field_config['fecha_ing']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_ing']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_ing']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_ing');
      //-- fechafin
      $this->field_config['fechafin']                 = array();
      $this->field_config['fechafin']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechafin']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechafin']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechafin');
      //-- lugarnac
      $this->field_config['lugarnac']               = array();
      $this->field_config['lugarnac']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lugarnac']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lugarnac']['symbol_dec'] = '';
      $this->field_config['lugarnac']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lugarnac']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipocont
      $this->field_config['tipocont']               = array();
      $this->field_config['tipocont']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipocont']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipocont']['symbol_dec'] = '';
      $this->field_config['tipocont']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipocont']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ccost
      $this->field_config['ccost']               = array();
      $this->field_config['ccost']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ccost']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ccost']['symbol_dec'] = '';
      $this->field_config['ccost']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ccost']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- eps
      $this->field_config['eps']               = array();
      $this->field_config['eps']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['eps']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['eps']['symbol_dec'] = '';
      $this->field_config['eps']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['eps']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechaeps
      $this->field_config['fechaeps']                 = array();
      $this->field_config['fechaeps']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechaeps']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechaeps']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechaeps');
      //-- arl
      $this->field_config['arl']               = array();
      $this->field_config['arl']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['arl']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['arl']['symbol_dec'] = '';
      $this->field_config['arl']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['arl']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechaarl
      $this->field_config['fechaarl']                 = array();
      $this->field_config['fechaarl']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechaarl']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechaarl']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechaarl');
      //-- fpen
      $this->field_config['fpen']               = array();
      $this->field_config['fpen']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['fpen']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['fpen']['symbol_dec'] = '';
      $this->field_config['fpen']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['fpen']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechapen
      $this->field_config['fechapen']                 = array();
      $this->field_config['fechapen']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechapen']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechapen']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechapen');
      //-- caja
      $this->field_config['caja']               = array();
      $this->field_config['caja']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['caja']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['caja']['symbol_dec'] = '';
      $this->field_config['caja']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['caja']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechacaja
      $this->field_config['fechacaja']                 = array();
      $this->field_config['fechacaja']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechacaja']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechacaja']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechacaja');
      //-- riesgo
      $this->field_config['riesgo']               = array();
      $this->field_config['riesgo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['riesgo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['riesgo']['symbol_dec'] = '';
      $this->field_config['riesgo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['riesgo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- formapago
      $this->field_config['formapago']               = array();
      $this->field_config['formapago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['formapago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['formapago']['symbol_dec'] = '';
      $this->field_config['formapago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['formapago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estrato
      $this->field_config['estrato']               = array();
      $this->field_config['estrato']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estrato']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estrato']['symbol_dec'] = '';
      $this->field_config['estrato']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estrato']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_sangre
      $this->field_config['tipo_sangre']               = array();
      $this->field_config['tipo_sangre']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_sangre']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_sangre']['symbol_dec'] = '';
      $this->field_config['tipo_sangre']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_sangre']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecharetiro
      $this->field_config['fecharetiro']                 = array();
      $this->field_config['fecharetiro']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecharetiro']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecharetiro']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecharetiro');
      //-- motivoret
      $this->field_config['motivoret']               = array();
      $this->field_config['motivoret']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['motivoret']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['motivoret']['symbol_dec'] = '';
      $this->field_config['motivoret']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['motivoret']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- banco
      $this->field_config['banco']               = array();
      $this->field_config['banco']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['banco']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['banco']['symbol_dec'] = '';
      $this->field_config['banco']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['banco']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fexpcarnet
      $this->field_config['fexpcarnet']                 = array();
      $this->field_config['fexpcarnet']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fexpcarnet']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fexpcarnet']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fexpcarnet');
      //-- fvencecarnet
      $this->field_config['fvencecarnet']                 = array();
      $this->field_config['fvencecarnet']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fvencecarnet']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fvencecarnet']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fvencecarnet');
      //-- empresa
      $this->field_config['empresa']               = array();
      $this->field_config['empresa']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['empresa']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['empresa']['symbol_dec'] = '';
      $this->field_config['empresa']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['empresa']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fondocesan
      $this->field_config['fondocesan']               = array();
      $this->field_config['fondocesan']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['fondocesan']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['fondocesan']['symbol_dec'] = '';
      $this->field_config['fondocesan']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['fondocesan']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechafondocesa
      $this->field_config['fechafondocesa']                 = array();
      $this->field_config['fechafondocesa']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechafondocesa']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechafondocesa']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechafondocesa');
      //-- identificatipo
      $this->field_config['identificatipo']               = array();
      $this->field_config['identificatipo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['identificatipo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['identificatipo']['symbol_dec'] = '';
      $this->field_config['identificatipo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['identificatipo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- casa_propia
      $this->field_config['casa_propia']               = array();
      $this->field_config['casa_propia']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['casa_propia']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['casa_propia']['symbol_dec'] = '';
      $this->field_config['casa_propia']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['casa_propia']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pratica_deporte
      $this->field_config['pratica_deporte']               = array();
      $this->field_config['pratica_deporte']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pratica_deporte']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pratica_deporte']['symbol_dec'] = '';
      $this->field_config['pratica_deporte']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pratica_deporte']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- alergico
      $this->field_config['alergico']               = array();
      $this->field_config['alergico']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['alergico']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['alergico']['symbol_dec'] = '';
      $this->field_config['alergico']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['alergico']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- personas_acargo
      $this->field_config['personas_acargo']               = array();
      $this->field_config['personas_acargo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['personas_acargo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['personas_acargo']['symbol_dec'] = '';
      $this->field_config['personas_acargo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['personas_acargo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- num_hijos
      $this->field_config['num_hijos']               = array();
      $this->field_config['num_hijos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['num_hijos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['num_hijos']['symbol_dec'] = '';
      $this->field_config['num_hijos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['num_hijos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_parametro
      $this->field_config['tipo_parametro']               = array();
      $this->field_config['tipo_parametro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_parametro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_parametro']['symbol_dec'] = '';
      $this->field_config['tipo_parametro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_parametro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- immediate_boss
      $this->field_config['immediate_boss']               = array();
      $this->field_config['immediate_boss']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['immediate_boss']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['immediate_boss']['symbol_dec'] = '';
      $this->field_config['immediate_boss']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['immediate_boss']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- termino_contrato
      $this->field_config['termino_contrato']               = array();
      $this->field_config['termino_contrato']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['termino_contrato']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['termino_contrato']['symbol_dec'] = '';
      $this->field_config['termino_contrato']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['termino_contrato']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pago_auxilio
      $this->field_config['pago_auxilio']               = array();
      $this->field_config['pago_auxilio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pago_auxilio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pago_auxilio']['symbol_dec'] = '';
      $this->field_config['pago_auxilio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pago_auxilio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- quincena_auxilio
      $this->field_config['quincena_auxilio']               = array();
      $this->field_config['quincena_auxilio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['quincena_auxilio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['quincena_auxilio']['symbol_dec'] = '';
      $this->field_config['quincena_auxilio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['quincena_auxilio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- metodo_pago
      $this->field_config['metodo_pago']               = array();
      $this->field_config['metodo_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['metodo_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['metodo_pago']['symbol_dec'] = '';
      $this->field_config['metodo_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['metodo_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Gera_log_access'] = false;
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
          if ('validate_foto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'foto');
          }
          if ('validate_primer_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_nombre');
          }
          if ('validate_primer_apellido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_apellido');
          }
          if ('validate_cargo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cargo');
          }
          form_organigrama_empl_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_organigrama_empl_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_organigrama_empl_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_organigrama_empl_mob_pack_ajax_response();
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
          form_organigrama_empl_mob_pack_ajax_response();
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
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_organigrama_empl_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " empleados") ?></TITLE>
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
<form name="Fdown" method="get" action="form_organigrama_empl_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_organigrama_empl_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_organigrama_empl_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_organigrama_empl_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_organigrama_empl_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_organigrama_empl_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_organigrama_empl_mob_pack_ajax_response();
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
           case 'foto':
               return "Foto";
               break;
           case 'primer_nombre':
               return "Primer Nombre";
               break;
           case 'primer_apellido':
               return "Primer Apellido";
               break;
           case 'cargo':
               return "Cargo";
               break;
           case 'id_t':
               return "ID";
               break;
           case 'id_empleado':
               return "Id Empleado";
               break;
           case 'segundo_nombre':
               return "Segundo Nombre";
               break;
           case 'segundo_apellido':
               return "Segundo Apellido";
               break;
           case 'sexo':
               return "Sexo";
               break;
           case 'direccion':
               return "Direccion";
               break;
           case 'estadociv':
               return "Estadociv";
               break;
           case 'fnacimiento':
               return "Fnacimiento";
               break;
           case 'telefono':
               return "Telefono";
               break;
           case 'celular':
               return "Celular";
               break;
           case 'mail':
               return "Mail";
               break;
           case 'salario':
               return "Salario";
               break;
           case 'fecha_ing':
               return "Fecha Ing";
               break;
           case 'fechafin':
               return "Fechafin";
               break;
           case 'lugarnac':
               return "Lugarnac";
               break;
           case 'tipocont':
               return "Tipocont";
               break;
           case 'ccost':
               return "Ccost";
               break;
           case 'eps':
               return "Eps";
               break;
           case 'fechaeps':
               return "Fechaeps";
               break;
           case 'arl':
               return "Arl";
               break;
           case 'fechaarl':
               return "Fechaarl";
               break;
           case 'fpen':
               return "Fpen";
               break;
           case 'fechapen':
               return "Fechapen";
               break;
           case 'caja':
               return "Caja";
               break;
           case 'fechacaja':
               return "Fechacaja";
               break;
           case 'riesgo':
               return "Riesgo";
               break;
           case 'activo':
               return "Activo";
               break;
           case 'formapago':
               return "Formapago";
               break;
           case 'estrato':
               return "Estrato";
               break;
           case 'escolaridad':
               return "Escolaridad";
               break;
           case 'tipo_sangre':
               return "Tipo Sangre";
               break;
           case 'fecharetiro':
               return "Fecharetiro";
               break;
           case 'motivoret':
               return "Motivoret";
               break;
           case 'banco':
               return "Banco";
               break;
           case 'ncuenta':
               return "Ncuenta";
               break;
           case 'tipocuenta':
               return "Tipocuenta";
               break;
           case 'nrocarnet':
               return "Nrocarnet";
               break;
           case 'fexpcarnet':
               return "Fexpcarnet";
               break;
           case 'fvencecarnet':
               return "Fvencecarnet";
               break;
           case 'profesion':
               return "Profesion";
               break;
           case 'observacion':
               return "Observacion";
               break;
           case 'empresa':
               return "Empresa";
               break;
           case 'fondocesan':
               return "Fondocesan";
               break;
           case 'fechafondocesa':
               return "Fechafondocesa";
               break;
           case 'identificatipo':
               return "Identificatipo";
               break;
           case 'rh':
               return "Rh";
               break;
           case 'casa_propia':
               return "Casa Propia";
               break;
           case 'pratica_deporte':
               return "Pratica Deporte";
               break;
           case 'cual_deporte':
               return "Cual Deporte";
               break;
           case 'alergico':
               return "Alergico";
               break;
           case 'nombre_alergia':
               return "Nombre Alergia";
               break;
           case 'personas_acargo':
               return "Personas Acargo";
               break;
           case 'num_hijos':
               return "Num Hijos";
               break;
           case 'firma_digital':
               return "Firma Digital";
               break;
           case 'tipo_parametro':
               return "Tipo Parametro";
               break;
           case 'immediate_boss':
               return "Immediate Boss";
               break;
           case 'termino_contrato':
               return "Termino Contrato";
               break;
           case 'pago_auxilio':
               return "Pago Auxilio";
               break;
           case 'quincena_auxilio':
               return "Quincena Auxilio";
               break;
           case 'metodo_pago':
               return "Metodo Pago";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_organigrama_empl_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_organigrama_empl_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_organigrama_empl_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_organigrama_empl_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'foto' == $filtro)
        $this->ValidateField_foto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_nombre' == $filtro)
        $this->ValidateField_primer_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_apellido' == $filtro)
        $this->ValidateField_primer_apellido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cargo' == $filtro)
        $this->ValidateField_cargo($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_foto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->foto;
            if ("" != $this->foto && "S" != $this->foto_limpa && !$teste_validade->ArqExtensao($this->foto, array('jpg', 'png', 'gif')))
            {
                $hasError = true;
                $Campos_Crit .= "Foto: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['foto']))
                {
                    $Campos_Erros['foto'] = array();
                }
                $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                {
                    $this->NM_ajax_info['errList']['foto'] = array();
                }
                $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'foto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_foto

    function ValidateField_primer_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_nombre) > 45) 
          { 
              $hasError = true;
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
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'primer_nombre';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_primer_nombre

    function ValidateField_primer_apellido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_apellido) > 45) 
          { 
              $hasError = true;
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
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'primer_apellido';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_primer_apellido

    function ValidateField_cargo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->cargo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']) && !in_array($this->cargo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cargo']))
                   {
                       $Campos_Erros['cargo'] = array();
                   }
                   $Campos_Erros['cargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cargo']) || !is_array($this->NM_ajax_info['errList']['cargo']))
                   {
                       $this->NM_ajax_info['errList']['cargo'] = array();
                   }
                   $this->NM_ajax_info['errList']['cargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cargo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cargo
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
          if ($this->foto == "none") 
          { 
              $this->foto = ""; 
          } 
          if ($this->foto != "") 
          { 
              if (!function_exists('sc_upload_unprotect_chars'))
              {
                  include_once 'form_organigrama_empl_mob_doc_name.php';
              }
              $this->foto = sc_upload_unprotect_chars($this->foto);
              $this->foto_scfile_name = sc_upload_unprotect_chars($this->foto_scfile_name);
              if ($nm_browser == "Opera")  
              { 
                  $this->foto_scfile_type = substr($this->foto_scfile_type, 0, strpos($this->foto_scfile_type, ";")) ; 
              } 
              if ($this->foto_scfile_type == "image/pjpeg" || $this->foto_scfile_type == "image/jpeg" || $this->foto_scfile_type == "image/gif" ||  
                  $this->foto_scfile_type == "image/png" || $this->foto_scfile_type == "image/x-png" || $this->foto_scfile_type == "image/bmp")  
              { 
                  if (is_file($this->foto))  
                  { 
                      if ($this->nmgp_opcao == "incluir")
                      { 
                          $this->SC_IMG_foto = $this->foto;
                      } 
                      else 
                      { 
                          $arq_foto = fopen($this->foto, "r") ; 
                          $reg_foto = fread($arq_foto, filesize($this->foto)) ; 
                          fclose($arq_foto) ;  
                      } 
                      $this->foto =  trim($this->foto_scfile_name) ;  
                      $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                     if ($this->nmgp_opcao != "incluir")
                     { 
                      if (nm_mkdir($dir_img))  
                      { 
                          $_test_file = $this->fetchUniqueUploadName($this->foto_scfile_name, $dir_img, "foto");
                          if (trim($this->foto_scfile_name) != $_test_file)
                          {
                              $this->foto_scfile_name = $_test_file;
                              $this->foto = $_test_file;
                          }
                          $arq_foto = fopen($dir_img . trim($this->foto_scfile_name), "w") ; 
                          fwrite($arq_foto, $reg_foto) ;  
                          fclose($arq_foto) ;  
                      } 
                      else 
                      { 
                          $Campos_Crit .= "Foto: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                          $this->foto = "";
                          if (!isset($Campos_Erros['foto']))
                          {
                              $Campos_Erros['foto'] = array();
                          }
                          $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                          if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                          {
                              $this->NM_ajax_info['errList']['foto'] = array();
                          }
                          $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      } 
                     } 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Foto " . $this->Ini->Nm_lang['lang_errm_upld']; 
                      $this->foto = "";
                      if (!isset($Campos_Erros['foto']))
                      {
                          $Campos_Erros['foto'] = array();
                      }
                      $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                      if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                      {
                          $this->NM_ajax_info['errList']['foto'] = array();
                      }
                      $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  } 
              } 
              else 
              { 
                  if ($nm_browser == "Konqueror")  
                  { 
                      $this->foto = "" ; 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Foto " . $this->Ini->Nm_lang['lang_errm_ivtp']; 
                      if (!isset($Campos_Erros['foto']))
                      {
                          $Campos_Erros['foto'] = array();
                      }
                      $Campos_Erros['foto'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                      if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                      {
                          $this->NM_ajax_info['errList']['foto'] = array();
                      }
                      $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                  } 
              } 
          } 
          elseif (!empty($this->foto_salva) && $this->foto_limpa != "S")
          {
              $this->foto = $this->foto_salva;
          }
      } 
      elseif (!empty($this->foto_salva) && $this->foto_limpa != "S")
      {
          $this->foto = $this->foto_salva;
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
    if (empty($this->foto))
    {
        $this->foto = $this->nmgp_dados_form['foto'];
    }
    $this->nmgp_dados_form['foto'] = $this->foto;
    $this->nmgp_dados_form['foto_limpa'] = $this->foto_limpa;
    $this->nmgp_dados_form['primer_nombre'] = $this->primer_nombre;
    $this->nmgp_dados_form['primer_apellido'] = $this->primer_apellido;
    $this->nmgp_dados_form['cargo'] = $this->cargo;
    $this->nmgp_dados_form['id_t'] = $this->id_t;
    $this->nmgp_dados_form['id_empleado'] = $this->id_empleado;
    $this->nmgp_dados_form['segundo_nombre'] = $this->segundo_nombre;
    $this->nmgp_dados_form['segundo_apellido'] = $this->segundo_apellido;
    $this->nmgp_dados_form['sexo'] = $this->sexo;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['estadociv'] = $this->estadociv;
    $this->nmgp_dados_form['fnacimiento'] = $this->fnacimiento;
    $this->nmgp_dados_form['telefono'] = $this->telefono;
    $this->nmgp_dados_form['celular'] = $this->celular;
    $this->nmgp_dados_form['mail'] = $this->mail;
    $this->nmgp_dados_form['salario'] = $this->salario;
    $this->nmgp_dados_form['fecha_ing'] = $this->fecha_ing;
    $this->nmgp_dados_form['fechafin'] = $this->fechafin;
    $this->nmgp_dados_form['lugarnac'] = $this->lugarnac;
    $this->nmgp_dados_form['tipocont'] = $this->tipocont;
    $this->nmgp_dados_form['ccost'] = $this->ccost;
    $this->nmgp_dados_form['eps'] = $this->eps;
    $this->nmgp_dados_form['fechaeps'] = $this->fechaeps;
    $this->nmgp_dados_form['arl'] = $this->arl;
    $this->nmgp_dados_form['fechaarl'] = $this->fechaarl;
    $this->nmgp_dados_form['fpen'] = $this->fpen;
    $this->nmgp_dados_form['fechapen'] = $this->fechapen;
    $this->nmgp_dados_form['caja'] = $this->caja;
    $this->nmgp_dados_form['fechacaja'] = $this->fechacaja;
    $this->nmgp_dados_form['riesgo'] = $this->riesgo;
    $this->nmgp_dados_form['activo'] = $this->activo;
    $this->nmgp_dados_form['formapago'] = $this->formapago;
    $this->nmgp_dados_form['estrato'] = $this->estrato;
    $this->nmgp_dados_form['escolaridad'] = $this->escolaridad;
    $this->nmgp_dados_form['tipo_sangre'] = $this->tipo_sangre;
    $this->nmgp_dados_form['fecharetiro'] = $this->fecharetiro;
    $this->nmgp_dados_form['motivoret'] = $this->motivoret;
    $this->nmgp_dados_form['banco'] = $this->banco;
    $this->nmgp_dados_form['ncuenta'] = $this->ncuenta;
    $this->nmgp_dados_form['tipocuenta'] = $this->tipocuenta;
    $this->nmgp_dados_form['nrocarnet'] = $this->nrocarnet;
    $this->nmgp_dados_form['fexpcarnet'] = $this->fexpcarnet;
    $this->nmgp_dados_form['fvencecarnet'] = $this->fvencecarnet;
    $this->nmgp_dados_form['profesion'] = $this->profesion;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['empresa'] = $this->empresa;
    $this->nmgp_dados_form['fondocesan'] = $this->fondocesan;
    $this->nmgp_dados_form['fechafondocesa'] = $this->fechafondocesa;
    $this->nmgp_dados_form['identificatipo'] = $this->identificatipo;
    $this->nmgp_dados_form['rh'] = $this->rh;
    $this->nmgp_dados_form['casa_propia'] = $this->casa_propia;
    $this->nmgp_dados_form['pratica_deporte'] = $this->pratica_deporte;
    $this->nmgp_dados_form['cual_deporte'] = $this->cual_deporte;
    $this->nmgp_dados_form['alergico'] = $this->alergico;
    $this->nmgp_dados_form['nombre_alergia'] = $this->nombre_alergia;
    $this->nmgp_dados_form['personas_acargo'] = $this->personas_acargo;
    $this->nmgp_dados_form['num_hijos'] = $this->num_hijos;
    $this->nmgp_dados_form['firma_digital'] = $this->firma_digital;
    $this->nmgp_dados_form['tipo_parametro'] = $this->tipo_parametro;
    $this->nmgp_dados_form['immediate_boss'] = $this->immediate_boss;
    $this->nmgp_dados_form['termino_contrato'] = $this->termino_contrato;
    $this->nmgp_dados_form['pago_auxilio'] = $this->pago_auxilio;
    $this->nmgp_dados_form['quincena_auxilio'] = $this->quincena_auxilio;
    $this->nmgp_dados_form['metodo_pago'] = $this->metodo_pago;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id_t'] = $this->id_t;
      nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      $this->Before_unformat['fnacimiento'] = $this->fnacimiento;
      nm_limpa_data($this->fnacimiento, $this->field_config['fnacimiento']['date_sep']) ; 
      $this->Before_unformat['salario'] = $this->salario;
      if (!empty($this->field_config['salario']['symbol_dec']))
      {
         $this->sc_remove_currency($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_mon']);
         nm_limpa_valor($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp']);
      }
      $this->Before_unformat['fecha_ing'] = $this->fecha_ing;
      nm_limpa_data($this->fecha_ing, $this->field_config['fecha_ing']['date_sep']) ; 
      $this->Before_unformat['fechafin'] = $this->fechafin;
      nm_limpa_data($this->fechafin, $this->field_config['fechafin']['date_sep']) ; 
      $this->Before_unformat['lugarnac'] = $this->lugarnac;
      nm_limpa_numero($this->lugarnac, $this->field_config['lugarnac']['symbol_grp']) ; 
      $this->Before_unformat['tipocont'] = $this->tipocont;
      nm_limpa_numero($this->tipocont, $this->field_config['tipocont']['symbol_grp']) ; 
      $this->Before_unformat['ccost'] = $this->ccost;
      nm_limpa_numero($this->ccost, $this->field_config['ccost']['symbol_grp']) ; 
      $this->Before_unformat['eps'] = $this->eps;
      nm_limpa_numero($this->eps, $this->field_config['eps']['symbol_grp']) ; 
      $this->Before_unformat['fechaeps'] = $this->fechaeps;
      nm_limpa_data($this->fechaeps, $this->field_config['fechaeps']['date_sep']) ; 
      $this->Before_unformat['arl'] = $this->arl;
      nm_limpa_numero($this->arl, $this->field_config['arl']['symbol_grp']) ; 
      $this->Before_unformat['fechaarl'] = $this->fechaarl;
      nm_limpa_data($this->fechaarl, $this->field_config['fechaarl']['date_sep']) ; 
      $this->Before_unformat['fpen'] = $this->fpen;
      nm_limpa_numero($this->fpen, $this->field_config['fpen']['symbol_grp']) ; 
      $this->Before_unformat['fechapen'] = $this->fechapen;
      nm_limpa_data($this->fechapen, $this->field_config['fechapen']['date_sep']) ; 
      $this->Before_unformat['caja'] = $this->caja;
      nm_limpa_numero($this->caja, $this->field_config['caja']['symbol_grp']) ; 
      $this->Before_unformat['fechacaja'] = $this->fechacaja;
      nm_limpa_data($this->fechacaja, $this->field_config['fechacaja']['date_sep']) ; 
      $this->Before_unformat['riesgo'] = $this->riesgo;
      nm_limpa_numero($this->riesgo, $this->field_config['riesgo']['symbol_grp']) ; 
      $this->Before_unformat['formapago'] = $this->formapago;
      nm_limpa_numero($this->formapago, $this->field_config['formapago']['symbol_grp']) ; 
      $this->Before_unformat['estrato'] = $this->estrato;
      nm_limpa_numero($this->estrato, $this->field_config['estrato']['symbol_grp']) ; 
      $this->Before_unformat['tipo_sangre'] = $this->tipo_sangre;
      nm_limpa_numero($this->tipo_sangre, $this->field_config['tipo_sangre']['symbol_grp']) ; 
      $this->Before_unformat['fecharetiro'] = $this->fecharetiro;
      nm_limpa_data($this->fecharetiro, $this->field_config['fecharetiro']['date_sep']) ; 
      $this->Before_unformat['motivoret'] = $this->motivoret;
      nm_limpa_numero($this->motivoret, $this->field_config['motivoret']['symbol_grp']) ; 
      $this->Before_unformat['banco'] = $this->banco;
      nm_limpa_numero($this->banco, $this->field_config['banco']['symbol_grp']) ; 
      $this->Before_unformat['fexpcarnet'] = $this->fexpcarnet;
      nm_limpa_data($this->fexpcarnet, $this->field_config['fexpcarnet']['date_sep']) ; 
      $this->Before_unformat['fvencecarnet'] = $this->fvencecarnet;
      nm_limpa_data($this->fvencecarnet, $this->field_config['fvencecarnet']['date_sep']) ; 
      $this->Before_unformat['empresa'] = $this->empresa;
      nm_limpa_numero($this->empresa, $this->field_config['empresa']['symbol_grp']) ; 
      $this->Before_unformat['fondocesan'] = $this->fondocesan;
      nm_limpa_numero($this->fondocesan, $this->field_config['fondocesan']['symbol_grp']) ; 
      $this->Before_unformat['fechafondocesa'] = $this->fechafondocesa;
      nm_limpa_data($this->fechafondocesa, $this->field_config['fechafondocesa']['date_sep']) ; 
      $this->Before_unformat['identificatipo'] = $this->identificatipo;
      nm_limpa_numero($this->identificatipo, $this->field_config['identificatipo']['symbol_grp']) ; 
      $this->Before_unformat['casa_propia'] = $this->casa_propia;
      nm_limpa_numero($this->casa_propia, $this->field_config['casa_propia']['symbol_grp']) ; 
      $this->Before_unformat['pratica_deporte'] = $this->pratica_deporte;
      nm_limpa_numero($this->pratica_deporte, $this->field_config['pratica_deporte']['symbol_grp']) ; 
      $this->Before_unformat['alergico'] = $this->alergico;
      nm_limpa_numero($this->alergico, $this->field_config['alergico']['symbol_grp']) ; 
      $this->Before_unformat['personas_acargo'] = $this->personas_acargo;
      nm_limpa_numero($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp']) ; 
      $this->Before_unformat['num_hijos'] = $this->num_hijos;
      nm_limpa_numero($this->num_hijos, $this->field_config['num_hijos']['symbol_grp']) ; 
      $this->Before_unformat['tipo_parametro'] = $this->tipo_parametro;
      nm_limpa_numero($this->tipo_parametro, $this->field_config['tipo_parametro']['symbol_grp']) ; 
      $this->Before_unformat['immediate_boss'] = $this->immediate_boss;
      nm_limpa_numero($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp']) ; 
      $this->Before_unformat['termino_contrato'] = $this->termino_contrato;
      nm_limpa_numero($this->termino_contrato, $this->field_config['termino_contrato']['symbol_grp']) ; 
      $this->Before_unformat['pago_auxilio'] = $this->pago_auxilio;
      nm_limpa_numero($this->pago_auxilio, $this->field_config['pago_auxilio']['symbol_grp']) ; 
      $this->Before_unformat['quincena_auxilio'] = $this->quincena_auxilio;
      nm_limpa_numero($this->quincena_auxilio, $this->field_config['quincena_auxilio']['symbol_grp']) ; 
      $this->Before_unformat['metodo_pago'] = $this->metodo_pago;
      nm_limpa_numero($this->metodo_pago, $this->field_config['metodo_pago']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_t")
      {
          nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "salario")
      {
          if (!empty($this->field_config['salario']['symbol_dec']))
          {
             $this->sc_remove_currency($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_mon']);
             nm_limpa_valor($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "lugarnac")
      {
          nm_limpa_numero($this->lugarnac, $this->field_config['lugarnac']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipocont")
      {
          nm_limpa_numero($this->tipocont, $this->field_config['tipocont']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ccost")
      {
          nm_limpa_numero($this->ccost, $this->field_config['ccost']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "eps")
      {
          nm_limpa_numero($this->eps, $this->field_config['eps']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "arl")
      {
          nm_limpa_numero($this->arl, $this->field_config['arl']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "fpen")
      {
          nm_limpa_numero($this->fpen, $this->field_config['fpen']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "caja")
      {
          nm_limpa_numero($this->caja, $this->field_config['caja']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "riesgo")
      {
          nm_limpa_numero($this->riesgo, $this->field_config['riesgo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "formapago")
      {
          nm_limpa_numero($this->formapago, $this->field_config['formapago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estrato")
      {
          nm_limpa_numero($this->estrato, $this->field_config['estrato']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_sangre")
      {
          nm_limpa_numero($this->tipo_sangre, $this->field_config['tipo_sangre']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "motivoret")
      {
          nm_limpa_numero($this->motivoret, $this->field_config['motivoret']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "banco")
      {
          nm_limpa_numero($this->banco, $this->field_config['banco']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "empresa")
      {
          nm_limpa_numero($this->empresa, $this->field_config['empresa']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "fondocesan")
      {
          nm_limpa_numero($this->fondocesan, $this->field_config['fondocesan']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "identificatipo")
      {
          nm_limpa_numero($this->identificatipo, $this->field_config['identificatipo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "casa_propia")
      {
          nm_limpa_numero($this->casa_propia, $this->field_config['casa_propia']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "pratica_deporte")
      {
          nm_limpa_numero($this->pratica_deporte, $this->field_config['pratica_deporte']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "alergico")
      {
          nm_limpa_numero($this->alergico, $this->field_config['alergico']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "personas_acargo")
      {
          nm_limpa_numero($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "num_hijos")
      {
          nm_limpa_numero($this->num_hijos, $this->field_config['num_hijos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_parametro")
      {
          nm_limpa_numero($this->tipo_parametro, $this->field_config['tipo_parametro']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "immediate_boss")
      {
          nm_limpa_numero($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "termino_contrato")
      {
          nm_limpa_numero($this->termino_contrato, $this->field_config['termino_contrato']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "pago_auxilio")
      {
          nm_limpa_numero($this->pago_auxilio, $this->field_config['pago_auxilio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "quincena_auxilio")
      {
          nm_limpa_numero($this->quincena_auxilio, $this->field_config['quincena_auxilio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "metodo_pago")
      {
          nm_limpa_numero($this->metodo_pago, $this->field_config['metodo_pago']['symbol_grp']) ; 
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
          $this->ajax_return_values_foto();
          $this->ajax_return_values_primer_nombre();
          $this->ajax_return_values_primer_apellido();
          $this->ajax_return_values_cargo();
          $this->ajax_return_values_id_t();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_t']['keyVal'] = form_organigrama_empl_mob_pack_protect_string($this->nmgp_dados_form['id_t']);
          }
   } // ajax_return_values

          //----- foto
   function ajax_return_values_foto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("foto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->foto);
              $aLookup = array();
   $out_foto = '';
   $out1_foto = '';
   if ($this->foto != "" && $this->foto != "none")   
   { 
       $path_foto = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->foto;
       $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
       if (is_file($path_foto))  
       { 
           $NM_ler_img = true;
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_" . $md5_foto . ".gif" ;  
           $out1_foto = $out_foto; 
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_foto = fopen($path_foto, "r") ; 
               $reg_foto = fread($tmp_foto, filesize($path_foto)) ; 
               fclose($tmp_foto) ;  
               $arq_foto = fopen($this->Ini->root . $out_foto, "w") ;  
               fwrite($arq_foto, $reg_foto) ;  
               fclose($arq_foto) ;  
           } 
           $NM_redim_img = true;
           $md5_foto  = md5($this->foto);
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_250250" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_foto, true);
                   $sc_obj_img->setWidth(250);
                   $sc_obj_img->setHeight(250);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_foto);
               } 
               else 
               { 
                   $out_foto = $out1_foto;
               } 
           } 
       } 
   } 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['foto'] = array(
                       'row'    => '',
               'type'    => 'imagem',
               'valList' => array($sTmpValue),
               'imgFile' => $out_foto,
               'imgOrig' => $out1_foto,
               'keepImg' => $sKeepImage,
               'hideName' => 'S',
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

          //----- cargo
   function ajax_return_values_cargo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cargo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cargo);
              $aLookup = array();
              $this->_tmp_lookup_cargo = $this->cargo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array(); 
}
$aLookup[] = array(form_organigrama_empl_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_organigrama_empl_mob_pack_protect_string('Seleccione una opcion')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_organigrama_empl_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_organigrama_empl_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cargo\"";
          if (isset($this->NM_ajax_info['select_html']['cargo']) && !empty($this->NM_ajax_info['select_html']['cargo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['cargo'];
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

                  if ($this->cargo == $sValue)
                  {
                      $this->_tmp_lookup_cargo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['cargo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cargo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cargo']['valList'][$i] = form_organigrama_empl_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cargo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cargo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cargo']['labList'] = $aLabel;
          }
   }

          //----- id_t
   function ajax_return_values_id_t($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_t", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_t);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_t'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['upload_dir'][$fieldName][] = $newName;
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
      $this->salario = str_replace($sc_parm1, $sc_parm2, $this->salario); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->salario = "'" . $this->salario . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->salario = str_replace("'", "", $this->salario); 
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
      $NM_val_form['foto'] = $this->foto;
      $NM_val_form['primer_nombre'] = $this->primer_nombre;
      $NM_val_form['primer_apellido'] = $this->primer_apellido;
      $NM_val_form['cargo'] = $this->cargo;
      $NM_val_form['id_t'] = $this->id_t;
      $NM_val_form['id_empleado'] = $this->id_empleado;
      $NM_val_form['segundo_nombre'] = $this->segundo_nombre;
      $NM_val_form['segundo_apellido'] = $this->segundo_apellido;
      $NM_val_form['sexo'] = $this->sexo;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['estadociv'] = $this->estadociv;
      $NM_val_form['fnacimiento'] = $this->fnacimiento;
      $NM_val_form['telefono'] = $this->telefono;
      $NM_val_form['celular'] = $this->celular;
      $NM_val_form['mail'] = $this->mail;
      $NM_val_form['salario'] = $this->salario;
      $NM_val_form['fecha_ing'] = $this->fecha_ing;
      $NM_val_form['fechafin'] = $this->fechafin;
      $NM_val_form['lugarnac'] = $this->lugarnac;
      $NM_val_form['tipocont'] = $this->tipocont;
      $NM_val_form['ccost'] = $this->ccost;
      $NM_val_form['eps'] = $this->eps;
      $NM_val_form['fechaeps'] = $this->fechaeps;
      $NM_val_form['arl'] = $this->arl;
      $NM_val_form['fechaarl'] = $this->fechaarl;
      $NM_val_form['fpen'] = $this->fpen;
      $NM_val_form['fechapen'] = $this->fechapen;
      $NM_val_form['caja'] = $this->caja;
      $NM_val_form['fechacaja'] = $this->fechacaja;
      $NM_val_form['riesgo'] = $this->riesgo;
      $NM_val_form['activo'] = $this->activo;
      $NM_val_form['formapago'] = $this->formapago;
      $NM_val_form['estrato'] = $this->estrato;
      $NM_val_form['escolaridad'] = $this->escolaridad;
      $NM_val_form['tipo_sangre'] = $this->tipo_sangre;
      $NM_val_form['fecharetiro'] = $this->fecharetiro;
      $NM_val_form['motivoret'] = $this->motivoret;
      $NM_val_form['banco'] = $this->banco;
      $NM_val_form['ncuenta'] = $this->ncuenta;
      $NM_val_form['tipocuenta'] = $this->tipocuenta;
      $NM_val_form['nrocarnet'] = $this->nrocarnet;
      $NM_val_form['fexpcarnet'] = $this->fexpcarnet;
      $NM_val_form['fvencecarnet'] = $this->fvencecarnet;
      $NM_val_form['profesion'] = $this->profesion;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['empresa'] = $this->empresa;
      $NM_val_form['fondocesan'] = $this->fondocesan;
      $NM_val_form['fechafondocesa'] = $this->fechafondocesa;
      $NM_val_form['identificatipo'] = $this->identificatipo;
      $NM_val_form['rh'] = $this->rh;
      $NM_val_form['casa_propia'] = $this->casa_propia;
      $NM_val_form['pratica_deporte'] = $this->pratica_deporte;
      $NM_val_form['cual_deporte'] = $this->cual_deporte;
      $NM_val_form['alergico'] = $this->alergico;
      $NM_val_form['nombre_alergia'] = $this->nombre_alergia;
      $NM_val_form['personas_acargo'] = $this->personas_acargo;
      $NM_val_form['num_hijos'] = $this->num_hijos;
      $NM_val_form['firma_digital'] = $this->firma_digital;
      $NM_val_form['tipo_parametro'] = $this->tipo_parametro;
      $NM_val_form['immediate_boss'] = $this->immediate_boss;
      $NM_val_form['termino_contrato'] = $this->termino_contrato;
      $NM_val_form['pago_auxilio'] = $this->pago_auxilio;
      $NM_val_form['quincena_auxilio'] = $this->quincena_auxilio;
      $NM_val_form['metodo_pago'] = $this->metodo_pago;
      if ($this->id_t === "" || is_null($this->id_t))  
      { 
          $this->id_t = 0;
      } 
      if ($this->cargo === "" || is_null($this->cargo))  
      { 
          $this->cargo = 0;
          $this->sc_force_zero[] = 'cargo';
      } 
      if ($this->salario === "" || is_null($this->salario))  
      { 
          $this->salario = 0;
          $this->sc_force_zero[] = 'salario';
      } 
      if ($this->lugarnac === "" || is_null($this->lugarnac))  
      { 
          $this->lugarnac = 0;
          $this->sc_force_zero[] = 'lugarnac';
      } 
      if ($this->tipocont === "" || is_null($this->tipocont))  
      { 
          $this->tipocont = 0;
          $this->sc_force_zero[] = 'tipocont';
      } 
      if ($this->ccost === "" || is_null($this->ccost))  
      { 
          $this->ccost = 0;
          $this->sc_force_zero[] = 'ccost';
      } 
      if ($this->eps === "" || is_null($this->eps))  
      { 
          $this->eps = 0;
          $this->sc_force_zero[] = 'eps';
      } 
      if ($this->arl === "" || is_null($this->arl))  
      { 
          $this->arl = 0;
          $this->sc_force_zero[] = 'arl';
      } 
      if ($this->fpen === "" || is_null($this->fpen))  
      { 
          $this->fpen = 0;
          $this->sc_force_zero[] = 'fpen';
      } 
      if ($this->caja === "" || is_null($this->caja))  
      { 
          $this->caja = 0;
          $this->sc_force_zero[] = 'caja';
      } 
      if ($this->riesgo === "" || is_null($this->riesgo))  
      { 
          $this->riesgo = 0;
          $this->sc_force_zero[] = 'riesgo';
      } 
      if ($this->formapago === "" || is_null($this->formapago))  
      { 
          $this->formapago = 0;
          $this->sc_force_zero[] = 'formapago';
      } 
      if ($this->estrato === "" || is_null($this->estrato))  
      { 
          $this->estrato = 0;
          $this->sc_force_zero[] = 'estrato';
      } 
      if ($this->tipo_sangre === "" || is_null($this->tipo_sangre))  
      { 
          $this->tipo_sangre = 0;
          $this->sc_force_zero[] = 'tipo_sangre';
      } 
      if ($this->motivoret === "" || is_null($this->motivoret))  
      { 
          $this->motivoret = 0;
          $this->sc_force_zero[] = 'motivoret';
      } 
      if ($this->banco === "" || is_null($this->banco))  
      { 
          $this->banco = 0;
          $this->sc_force_zero[] = 'banco';
      } 
      if ($this->empresa === "" || is_null($this->empresa))  
      { 
          $this->empresa = 0;
          $this->sc_force_zero[] = 'empresa';
      } 
      if ($this->fondocesan === "" || is_null($this->fondocesan))  
      { 
          $this->fondocesan = 0;
          $this->sc_force_zero[] = 'fondocesan';
      } 
      if ($this->identificatipo === "" || is_null($this->identificatipo))  
      { 
          $this->identificatipo = 0;
          $this->sc_force_zero[] = 'identificatipo';
      } 
      if ($this->casa_propia === "" || is_null($this->casa_propia))  
      { 
          $this->casa_propia = 0;
          $this->sc_force_zero[] = 'casa_propia';
      } 
      if ($this->pratica_deporte === "" || is_null($this->pratica_deporte))  
      { 
          $this->pratica_deporte = 0;
          $this->sc_force_zero[] = 'pratica_deporte';
      } 
      if ($this->alergico === "" || is_null($this->alergico))  
      { 
          $this->alergico = 0;
          $this->sc_force_zero[] = 'alergico';
      } 
      if ($this->personas_acargo === "" || is_null($this->personas_acargo))  
      { 
          $this->personas_acargo = 0;
          $this->sc_force_zero[] = 'personas_acargo';
      } 
      if ($this->num_hijos === "" || is_null($this->num_hijos))  
      { 
          $this->num_hijos = 0;
          $this->sc_force_zero[] = 'num_hijos';
      } 
      if ($this->tipo_parametro === "" || is_null($this->tipo_parametro))  
      { 
          $this->tipo_parametro = 0;
          $this->sc_force_zero[] = 'tipo_parametro';
      } 
      if ($this->immediate_boss === "" || is_null($this->immediate_boss))  
      { 
          $this->immediate_boss = 0;
          $this->sc_force_zero[] = 'immediate_boss';
      } 
      if ($this->termino_contrato === "" || is_null($this->termino_contrato))  
      { 
          $this->termino_contrato = 0;
          $this->sc_force_zero[] = 'termino_contrato';
      } 
      if ($this->pago_auxilio === "" || is_null($this->pago_auxilio))  
      { 
          $this->pago_auxilio = 0;
          $this->sc_force_zero[] = 'pago_auxilio';
      } 
      if ($this->quincena_auxilio === "" || is_null($this->quincena_auxilio))  
      { 
          $this->quincena_auxilio = 0;
          $this->sc_force_zero[] = 'quincena_auxilio';
      } 
      if ($this->metodo_pago === "" || is_null($this->metodo_pago))  
      { 
          $this->metodo_pago = 0;
          $this->sc_force_zero[] = 'metodo_pago';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->id_empleado_before_qstr = $this->id_empleado;
          $this->id_empleado = substr($this->Db->qstr($this->id_empleado), 1, -1); 
          if ($this->id_empleado == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->id_empleado = "null"; 
              $NM_val_null[] = "id_empleado";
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
          $this->sexo_before_qstr = $this->sexo;
          $this->sexo = substr($this->Db->qstr($this->sexo), 1, -1); 
          if ($this->sexo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sexo = "null"; 
              $NM_val_null[] = "sexo";
          } 
          $this->direccion_before_qstr = $this->direccion;
          $this->direccion = substr($this->Db->qstr($this->direccion), 1, -1); 
          if ($this->direccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->direccion = "null"; 
              $NM_val_null[] = "direccion";
          } 
          $this->estadociv_before_qstr = $this->estadociv;
          $this->estadociv = substr($this->Db->qstr($this->estadociv), 1, -1); 
          if ($this->estadociv == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->estadociv = "null"; 
              $NM_val_null[] = "estadociv";
          } 
          if ($this->fnacimiento == "")  
          { 
              $this->fnacimiento = "null"; 
              $NM_val_null[] = "fnacimiento";
          } 
          $this->telefono_before_qstr = $this->telefono;
          $this->telefono = substr($this->Db->qstr($this->telefono), 1, -1); 
          if ($this->telefono == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->telefono = "null"; 
              $NM_val_null[] = "telefono";
          } 
          $this->celular_before_qstr = $this->celular;
          $this->celular = substr($this->Db->qstr($this->celular), 1, -1); 
          if ($this->celular == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->celular = "null"; 
              $NM_val_null[] = "celular";
          } 
          $this->mail_before_qstr = $this->mail;
          $this->mail = substr($this->Db->qstr($this->mail), 1, -1); 
          if ($this->mail == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->mail = "null"; 
              $NM_val_null[] = "mail";
          } 
          if ($this->fecha_ing == "")  
          { 
              $this->fecha_ing = "null"; 
              $NM_val_null[] = "fecha_ing";
          } 
          if ($this->fechafin == "")  
          { 
              $this->fechafin = "null"; 
              $NM_val_null[] = "fechafin";
          } 
          if ($this->fechaeps == "")  
          { 
              $this->fechaeps = "null"; 
              $NM_val_null[] = "fechaeps";
          } 
          if ($this->fechaarl == "")  
          { 
              $this->fechaarl = "null"; 
              $NM_val_null[] = "fechaarl";
          } 
          if ($this->fechapen == "")  
          { 
              $this->fechapen = "null"; 
              $NM_val_null[] = "fechapen";
          } 
          if ($this->fechacaja == "")  
          { 
              $this->fechacaja = "null"; 
              $NM_val_null[] = "fechacaja";
          } 
          $this->activo_before_qstr = $this->activo;
          $this->activo = substr($this->Db->qstr($this->activo), 1, -1); 
          if ($this->activo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->activo = "null"; 
              $NM_val_null[] = "activo";
          } 
          $this->escolaridad_before_qstr = $this->escolaridad;
          $this->escolaridad = substr($this->Db->qstr($this->escolaridad), 1, -1); 
          if ($this->escolaridad == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->escolaridad = "null"; 
              $NM_val_null[] = "escolaridad";
          } 
          if ($this->fecharetiro == "")  
          { 
              $this->fecharetiro = "null"; 
              $NM_val_null[] = "fecharetiro";
          } 
          $this->foto_before_qstr = $this->foto;
          $this->foto = substr($this->Db->qstr($this->foto), 1, -1); 
          if ($this->foto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->foto = "null"; 
              $NM_val_null[] = "foto";
          } 
          $this->ncuenta_before_qstr = $this->ncuenta;
          $this->ncuenta = substr($this->Db->qstr($this->ncuenta), 1, -1); 
          if ($this->ncuenta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ncuenta = "null"; 
              $NM_val_null[] = "ncuenta";
          } 
          $this->tipocuenta_before_qstr = $this->tipocuenta;
          $this->tipocuenta = substr($this->Db->qstr($this->tipocuenta), 1, -1); 
          if ($this->tipocuenta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tipocuenta = "null"; 
              $NM_val_null[] = "tipocuenta";
          } 
          $this->nrocarnet_before_qstr = $this->nrocarnet;
          $this->nrocarnet = substr($this->Db->qstr($this->nrocarnet), 1, -1); 
          if ($this->nrocarnet == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nrocarnet = "null"; 
              $NM_val_null[] = "nrocarnet";
          } 
          if ($this->fexpcarnet == "")  
          { 
              $this->fexpcarnet = "null"; 
              $NM_val_null[] = "fexpcarnet";
          } 
          if ($this->fvencecarnet == "")  
          { 
              $this->fvencecarnet = "null"; 
              $NM_val_null[] = "fvencecarnet";
          } 
          $this->profesion_before_qstr = $this->profesion;
          $this->profesion = substr($this->Db->qstr($this->profesion), 1, -1); 
          if ($this->profesion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->profesion = "null"; 
              $NM_val_null[] = "profesion";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          if ($this->fechafondocesa == "")  
          { 
              $this->fechafondocesa = "null"; 
              $NM_val_null[] = "fechafondocesa";
          } 
          $this->rh_before_qstr = $this->rh;
          $this->rh = substr($this->Db->qstr($this->rh), 1, -1); 
          if ($this->rh == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->rh = "null"; 
              $NM_val_null[] = "rh";
          } 
          $this->cual_deporte_before_qstr = $this->cual_deporte;
          $this->cual_deporte = substr($this->Db->qstr($this->cual_deporte), 1, -1); 
          if ($this->cual_deporte == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cual_deporte = "null"; 
              $NM_val_null[] = "cual_deporte";
          } 
          $this->nombre_alergia_before_qstr = $this->nombre_alergia;
          $this->nombre_alergia = substr($this->Db->qstr($this->nombre_alergia), 1, -1); 
          if ($this->nombre_alergia == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_alergia = "null"; 
              $NM_val_null[] = "nombre_alergia";
          } 
          $this->firma_digital_before_qstr = $this->firma_digital;
          $this->firma_digital = substr($this->Db->qstr($this->firma_digital), 1, -1); 
          if ($this->firma_digital == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->firma_digital = "null"; 
              $NM_val_null[] = "firma_digital";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_organigrama_empl_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "primer_nombre = '$this->primer_nombre', primer_apellido = '$this->primer_apellido', Cargo = $this->cargo"; 
              } 
              if (isset($NM_val_form['id_empleado']) && $NM_val_form['id_empleado'] != $this->nmgp_dados_select['id_empleado']) 
              { 
                  $SC_fields_update[] = "id_empleado = '$this->id_empleado'"; 
              } 
              if (isset($NM_val_form['segundo_nombre']) && $NM_val_form['segundo_nombre'] != $this->nmgp_dados_select['segundo_nombre']) 
              { 
                  $SC_fields_update[] = "segundo_nombre = '$this->segundo_nombre'"; 
              } 
              if (isset($NM_val_form['segundo_apellido']) && $NM_val_form['segundo_apellido'] != $this->nmgp_dados_select['segundo_apellido']) 
              { 
                  $SC_fields_update[] = "segundo_apellido = '$this->segundo_apellido'"; 
              } 
              if (isset($NM_val_form['sexo']) && $NM_val_form['sexo'] != $this->nmgp_dados_select['sexo']) 
              { 
                  $SC_fields_update[] = "sexo = '$this->sexo'"; 
              } 
              if (isset($NM_val_form['direccion']) && $NM_val_form['direccion'] != $this->nmgp_dados_select['direccion']) 
              { 
                  $SC_fields_update[] = "direccion = '$this->direccion'"; 
              } 
              if (isset($NM_val_form['estadociv']) && $NM_val_form['estadociv'] != $this->nmgp_dados_select['estadociv']) 
              { 
                  $SC_fields_update[] = "estadociv = '$this->estadociv'"; 
              } 
              if (isset($NM_val_form['fnacimiento']) && $NM_val_form['fnacimiento'] != $this->nmgp_dados_select['fnacimiento']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fnacimiento = #$this->fnacimiento#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fnacimiento = EXTEND('" . $this->fnacimiento . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['telefono']) && $NM_val_form['telefono'] != $this->nmgp_dados_select['telefono']) 
              { 
                  $SC_fields_update[] = "Telefono = '$this->telefono'"; 
              } 
              if (isset($NM_val_form['celular']) && $NM_val_form['celular'] != $this->nmgp_dados_select['celular']) 
              { 
                  $SC_fields_update[] = "celular = '$this->celular'"; 
              } 
              if (isset($NM_val_form['mail']) && $NM_val_form['mail'] != $this->nmgp_dados_select['mail']) 
              { 
                  $SC_fields_update[] = "mail = '$this->mail'"; 
              } 
              if (isset($NM_val_form['salario']) && $NM_val_form['salario'] != $this->nmgp_dados_select['salario']) 
              { 
                  $SC_fields_update[] = "salario = $this->salario"; 
              } 
              if (isset($NM_val_form['fecha_ing']) && $NM_val_form['fecha_ing'] != $this->nmgp_dados_select['fecha_ing']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "Fecha_ing = #$this->fecha_ing#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "Fecha_ing = EXTEND('" . $this->fecha_ing . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['fechafin']) && $NM_val_form['fechafin'] != $this->nmgp_dados_select['fechafin']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechafin = #$this->fechafin#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechafin = EXTEND('" . $this->fechafin . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['lugarnac']) && $NM_val_form['lugarnac'] != $this->nmgp_dados_select['lugarnac']) 
              { 
                  $SC_fields_update[] = "lugarnac = $this->lugarnac"; 
              } 
              if (isset($NM_val_form['tipocont']) && $NM_val_form['tipocont'] != $this->nmgp_dados_select['tipocont']) 
              { 
                  $SC_fields_update[] = "tipocont = $this->tipocont"; 
              } 
              if (isset($NM_val_form['ccost']) && $NM_val_form['ccost'] != $this->nmgp_dados_select['ccost']) 
              { 
                  $SC_fields_update[] = "Ccost = $this->ccost"; 
              } 
              if (isset($NM_val_form['eps']) && $NM_val_form['eps'] != $this->nmgp_dados_select['eps']) 
              { 
                  $SC_fields_update[] = "eps = $this->eps"; 
              } 
              if (isset($NM_val_form['fechaeps']) && $NM_val_form['fechaeps'] != $this->nmgp_dados_select['fechaeps']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechaeps = #$this->fechaeps#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechaeps = EXTEND('" . $this->fechaeps . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['arl']) && $NM_val_form['arl'] != $this->nmgp_dados_select['arl']) 
              { 
                  $SC_fields_update[] = "arl = $this->arl"; 
              } 
              if (isset($NM_val_form['fechaarl']) && $NM_val_form['fechaarl'] != $this->nmgp_dados_select['fechaarl']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechaarl = #$this->fechaarl#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechaarl = EXTEND('" . $this->fechaarl . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['fpen']) && $NM_val_form['fpen'] != $this->nmgp_dados_select['fpen']) 
              { 
                  $SC_fields_update[] = "fpen = $this->fpen"; 
              } 
              if (isset($NM_val_form['fechapen']) && $NM_val_form['fechapen'] != $this->nmgp_dados_select['fechapen']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechapen = #$this->fechapen#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechapen = EXTEND('" . $this->fechapen . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['caja']) && $NM_val_form['caja'] != $this->nmgp_dados_select['caja']) 
              { 
                  $SC_fields_update[] = "caja = $this->caja"; 
              } 
              if (isset($NM_val_form['fechacaja']) && $NM_val_form['fechacaja'] != $this->nmgp_dados_select['fechacaja']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechacaja = #$this->fechacaja#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechacaja = EXTEND('" . $this->fechacaja . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['riesgo']) && $NM_val_form['riesgo'] != $this->nmgp_dados_select['riesgo']) 
              { 
                  $SC_fields_update[] = "riesgo = $this->riesgo"; 
              } 
              if (isset($NM_val_form['activo']) && $NM_val_form['activo'] != $this->nmgp_dados_select['activo']) 
              { 
                  $SC_fields_update[] = "activo = '$this->activo'"; 
              } 
              if (isset($NM_val_form['formapago']) && $NM_val_form['formapago'] != $this->nmgp_dados_select['formapago']) 
              { 
                  $SC_fields_update[] = "formapago = $this->formapago"; 
              } 
              if (isset($NM_val_form['estrato']) && $NM_val_form['estrato'] != $this->nmgp_dados_select['estrato']) 
              { 
                  $SC_fields_update[] = "estrato = $this->estrato"; 
              } 
              if (isset($NM_val_form['escolaridad']) && $NM_val_form['escolaridad'] != $this->nmgp_dados_select['escolaridad']) 
              { 
                  $SC_fields_update[] = "escolaridad = '$this->escolaridad'"; 
              } 
              if (isset($NM_val_form['tipo_sangre']) && $NM_val_form['tipo_sangre'] != $this->nmgp_dados_select['tipo_sangre']) 
              { 
                  $SC_fields_update[] = "tipo_sangre = $this->tipo_sangre"; 
              } 
              if (isset($NM_val_form['fecharetiro']) && $NM_val_form['fecharetiro'] != $this->nmgp_dados_select['fecharetiro']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecharetiro = #$this->fecharetiro#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecharetiro = EXTEND('" . $this->fecharetiro . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecharetiro = " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['motivoret']) && $NM_val_form['motivoret'] != $this->nmgp_dados_select['motivoret']) 
              { 
                  $SC_fields_update[] = "motivoret = $this->motivoret"; 
              } 
              if (isset($NM_val_form['banco']) && $NM_val_form['banco'] != $this->nmgp_dados_select['banco']) 
              { 
                  $SC_fields_update[] = "banco = $this->banco"; 
              } 
              if (isset($NM_val_form['ncuenta']) && $NM_val_form['ncuenta'] != $this->nmgp_dados_select['ncuenta']) 
              { 
                  $SC_fields_update[] = "ncuenta = '$this->ncuenta'"; 
              } 
              if (isset($NM_val_form['tipocuenta']) && $NM_val_form['tipocuenta'] != $this->nmgp_dados_select['tipocuenta']) 
              { 
                  $SC_fields_update[] = "tipocuenta = '$this->tipocuenta'"; 
              } 
              if (isset($NM_val_form['nrocarnet']) && $NM_val_form['nrocarnet'] != $this->nmgp_dados_select['nrocarnet']) 
              { 
                  $SC_fields_update[] = "nrocarnet = '$this->nrocarnet'"; 
              } 
              if (isset($NM_val_form['fexpcarnet']) && $NM_val_form['fexpcarnet'] != $this->nmgp_dados_select['fexpcarnet']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fexpcarnet = #$this->fexpcarnet#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fexpcarnet = EXTEND('" . $this->fexpcarnet . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['fvencecarnet']) && $NM_val_form['fvencecarnet'] != $this->nmgp_dados_select['fvencecarnet']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fvencecarnet = #$this->fvencecarnet#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fvencecarnet = EXTEND('" . $this->fvencecarnet . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['profesion']) && $NM_val_form['profesion'] != $this->nmgp_dados_select['profesion']) 
              { 
                  $SC_fields_update[] = "profesion = '$this->profesion'"; 
              } 
              if (isset($NM_val_form['observacion']) && $NM_val_form['observacion'] != $this->nmgp_dados_select['observacion']) 
              { 
                  $SC_fields_update[] = "observacion = '$this->observacion'"; 
              } 
              if (isset($NM_val_form['empresa']) && $NM_val_form['empresa'] != $this->nmgp_dados_select['empresa']) 
              { 
                  $SC_fields_update[] = "empresa = $this->empresa"; 
              } 
              if (isset($NM_val_form['fondocesan']) && $NM_val_form['fondocesan'] != $this->nmgp_dados_select['fondocesan']) 
              { 
                  $SC_fields_update[] = "fondocesan = $this->fondocesan"; 
              } 
              if (isset($NM_val_form['fechafondocesa']) && $NM_val_form['fechafondocesa'] != $this->nmgp_dados_select['fechafondocesa']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fechafondocesa = #$this->fechafondocesa#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fechafondocesa = EXTEND('" . $this->fechafondocesa . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['identificatipo']) && $NM_val_form['identificatipo'] != $this->nmgp_dados_select['identificatipo']) 
              { 
                  $SC_fields_update[] = "identificatipo = $this->identificatipo"; 
              } 
              if (isset($NM_val_form['rh']) && $NM_val_form['rh'] != $this->nmgp_dados_select['rh']) 
              { 
                  $SC_fields_update[] = "rh = '$this->rh'"; 
              } 
              if (isset($NM_val_form['casa_propia']) && $NM_val_form['casa_propia'] != $this->nmgp_dados_select['casa_propia']) 
              { 
                  $SC_fields_update[] = "casa_propia = $this->casa_propia"; 
              } 
              if (isset($NM_val_form['pratica_deporte']) && $NM_val_form['pratica_deporte'] != $this->nmgp_dados_select['pratica_deporte']) 
              { 
                  $SC_fields_update[] = "pratica_deporte = $this->pratica_deporte"; 
              } 
              if (isset($NM_val_form['cual_deporte']) && $NM_val_form['cual_deporte'] != $this->nmgp_dados_select['cual_deporte']) 
              { 
                  $SC_fields_update[] = "cual_deporte = '$this->cual_deporte'"; 
              } 
              if (isset($NM_val_form['alergico']) && $NM_val_form['alergico'] != $this->nmgp_dados_select['alergico']) 
              { 
                  $SC_fields_update[] = "alergico = $this->alergico"; 
              } 
              if (isset($NM_val_form['nombre_alergia']) && $NM_val_form['nombre_alergia'] != $this->nmgp_dados_select['nombre_alergia']) 
              { 
                  $SC_fields_update[] = "nombre_alergia = '$this->nombre_alergia'"; 
              } 
              if (isset($NM_val_form['personas_acargo']) && $NM_val_form['personas_acargo'] != $this->nmgp_dados_select['personas_acargo']) 
              { 
                  $SC_fields_update[] = "personas_acargo = $this->personas_acargo"; 
              } 
              if (isset($NM_val_form['num_hijos']) && $NM_val_form['num_hijos'] != $this->nmgp_dados_select['num_hijos']) 
              { 
                  $SC_fields_update[] = "num_hijos = $this->num_hijos"; 
              } 
              if (isset($NM_val_form['firma_digital']) && $NM_val_form['firma_digital'] != $this->nmgp_dados_select['firma_digital']) 
              { 
                  $SC_fields_update[] = "firma_digital = '$this->firma_digital'"; 
              } 
              if (isset($NM_val_form['tipo_parametro']) && $NM_val_form['tipo_parametro'] != $this->nmgp_dados_select['tipo_parametro']) 
              { 
                  $SC_fields_update[] = "tipo_parametro = $this->tipo_parametro"; 
              } 
              if (isset($NM_val_form['immediate_boss']) && $NM_val_form['immediate_boss'] != $this->nmgp_dados_select['immediate_boss']) 
              { 
                  $SC_fields_update[] = "immediate_boss = $this->immediate_boss"; 
              } 
              if (isset($NM_val_form['termino_contrato']) && $NM_val_form['termino_contrato'] != $this->nmgp_dados_select['termino_contrato']) 
              { 
                  $SC_fields_update[] = "termino_contrato = $this->termino_contrato"; 
              } 
              if (isset($NM_val_form['pago_auxilio']) && $NM_val_form['pago_auxilio'] != $this->nmgp_dados_select['pago_auxilio']) 
              { 
                  $SC_fields_update[] = "pago_auxilio = $this->pago_auxilio"; 
              } 
              if (isset($NM_val_form['quincena_auxilio']) && $NM_val_form['quincena_auxilio'] != $this->nmgp_dados_select['quincena_auxilio']) 
              { 
                  $SC_fields_update[] = "quincena_auxilio = $this->quincena_auxilio"; 
              } 
              if (isset($NM_val_form['metodo_pago']) && $NM_val_form['metodo_pago'] != $this->nmgp_dados_select['metodo_pago']) 
              { 
                  $SC_fields_update[] = "metodo_pago = $this->metodo_pago"; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $temp_cmd_sql = "";
              if ($this->foto_limpa == "S")
              {
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/";
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['foto']);
                  if ($this->foto != "null")
                  {
                      $this->foto = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "foto = '" . $this->foto . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "foto = '" . $this->foto . "'";
                  }
                  $this->foto = "";
              }
              else
              {
                  if ($this->foto != "none" && $this->foto != "")
                  {
                      $NM_conteudo =  $this->foto;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " foto = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " foto = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "foto";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              else  
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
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
                                  form_organigrama_empl_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->foto_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['foto_salva'] = array(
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
              $this->id_empleado = $this->id_empleado_before_qstr;
              $this->primer_nombre = $this->primer_nombre_before_qstr;
              $this->segundo_nombre = $this->segundo_nombre_before_qstr;
              $this->primer_apellido = $this->primer_apellido_before_qstr;
              $this->segundo_apellido = $this->segundo_apellido_before_qstr;
              $this->sexo = $this->sexo_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->estadociv = $this->estadociv_before_qstr;
              $this->telefono = $this->telefono_before_qstr;
              $this->celular = $this->celular_before_qstr;
              $this->mail = $this->mail_before_qstr;
              $this->activo = $this->activo_before_qstr;
              $this->escolaridad = $this->escolaridad_before_qstr;
              $this->foto = $this->foto_before_qstr;
              $this->ncuenta = $this->ncuenta_before_qstr;
              $this->tipocuenta = $this->tipocuenta_before_qstr;
              $this->nrocarnet = $this->nrocarnet_before_qstr;
              $this->profesion = $this->profesion_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->rh = $this->rh_before_qstr;
              $this->cual_deporte = $this->cual_deporte_before_qstr;
              $this->nombre_alergia = $this->nombre_alergia_before_qstr;
              $this->firma_digital = $this->firma_digital_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_t'])) { $this->id_t = $NM_val_form['id_t']; }
              elseif (isset($this->id_t)) { $this->nm_limpa_alfa($this->id_t); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_nombre'])) { $this->primer_nombre = $NM_val_form['primer_nombre']; }
              elseif (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_apellido'])) { $this->primer_apellido = $NM_val_form['primer_apellido']; }
              elseif (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
              if     (isset($NM_val_form) && isset($NM_val_form['cargo'])) { $this->cargo = $NM_val_form['cargo']; }
              elseif (isset($this->cargo)) { $this->nm_limpa_alfa($this->cargo); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('foto', 'primer_nombre', 'primer_apellido', 'cargo'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_t, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_organigrama_empl_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->foto_scfile_name, $dir_file, "foto");
              if (trim($this->foto_scfile_name) != $_test_file)
              {
                  $this->foto_scfile_name = $_test_file;
                  $this->foto = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES ('$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', #$this->fnacimiento#, '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, #$this->fecha_ing#, #$this->fechafin#, $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, #$this->fechaeps#, $this->arl, #$this->fechaarl#, $this->fpen, #$this->fechapen#, $this->caja, #$this->fechacaja#, $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, #$this->fecharetiro#, $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', #$this->fexpcarnet#, #$this->fvencecarnet#, '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, #$this->fechafondocesa#, $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', EXTEND('$this->fnacimiento', YEAR TO DAY), '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, EXTEND('$this->fecha_ing', YEAR TO DAY), EXTEND('$this->fechafin', YEAR TO DAY), $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, EXTEND('$this->fechaeps', YEAR TO DAY), $this->arl, EXTEND('$this->fechaarl', YEAR TO DAY), $this->fpen, EXTEND('$this->fechapen', YEAR TO DAY), $this->caja, EXTEND('$this->fechacaja', YEAR TO DAY), $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, EXTEND('$this->fecharetiro', YEAR TO DAY), $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', EXTEND('$this->fexpcarnet', YEAR TO DAY), EXTEND('$this->fvencecarnet', YEAR TO DAY), '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, EXTEND('$this->fechafondocesa', YEAR TO DAY), $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss, $this->termino_contrato, $this->pago_auxilio, $this->quincena_auxilio, $this->metodo_pago)"; 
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
                              form_organigrama_empl_mob_pack_ajax_response();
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
                          form_organigrama_empl_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_t =  $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']);
              }

              $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_img))  
              { 
                  $arq_foto = fopen($this->SC_IMG_foto, "r") ; 
                  $reg_foto = fread($arq_foto, filesize($this->SC_IMG_foto)) ; 
                  fclose($arq_foto) ;  
                  $arq_foto = fopen($dir_img . trim($this->foto_scfile_name), "w") ; 
                  fwrite($arq_foto, $reg_foto) ;  
                  fclose($arq_foto) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->id_empleado = $this->id_empleado_before_qstr;
              $this->primer_nombre = $this->primer_nombre_before_qstr;
              $this->segundo_nombre = $this->segundo_nombre_before_qstr;
              $this->primer_apellido = $this->primer_apellido_before_qstr;
              $this->segundo_apellido = $this->segundo_apellido_before_qstr;
              $this->sexo = $this->sexo_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->estadociv = $this->estadociv_before_qstr;
              $this->telefono = $this->telefono_before_qstr;
              $this->celular = $this->celular_before_qstr;
              $this->mail = $this->mail_before_qstr;
              $this->activo = $this->activo_before_qstr;
              $this->escolaridad = $this->escolaridad_before_qstr;
              $this->foto = $this->foto_before_qstr;
              $this->ncuenta = $this->ncuenta_before_qstr;
              $this->tipocuenta = $this->tipocuenta_before_qstr;
              $this->nrocarnet = $this->nrocarnet_before_qstr;
              $this->profesion = $this->profesion_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->rh = $this->rh_before_qstr;
              $this->cual_deporte = $this->cual_deporte_before_qstr;
              $this->nombre_alergia = $this->nombre_alergia_before_qstr;
              $this->firma_digital = $this->firma_digital_before_qstr;
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_t = substr($this->Db->qstr($this->id_t), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                          form_organigrama_empl_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['foto']);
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']);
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
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",")
        {
           $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'on';
 $this->sc_ajax_javascript('upd_parent');
$_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'off'; 
    }
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
      $_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'on';
 $this->sc_ajax_javascript('upd_parent');
$_SESSION['scriptcase']['form_organigrama_empl_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['parms'] = "id_t?#?$this->id_t?@?"; 
      }
      $this->nmgp_dados_form['foto'] = ""; 
      $this->foto_limpa = ""; 
      $this->foto_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_t = null === $this->id_t ? null : substr($this->Db->qstr($this->id_t), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'] . ")";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, str_replace (convert(char(10),fnacimiento,102), '.', '-') + ' ' + convert(char(8),fnacimiento,20), Telefono, celular, mail, Cargo, salario, str_replace (convert(char(10),Fecha_ing,102), '.', '-') + ' ' + convert(char(8),Fecha_ing,20), str_replace (convert(char(10),fechafin,102), '.', '-') + ' ' + convert(char(8),fechafin,20), lugarnac, tipocont, Ccost, eps, str_replace (convert(char(10),fechaeps,102), '.', '-') + ' ' + convert(char(8),fechaeps,20), arl, str_replace (convert(char(10),fechaarl,102), '.', '-') + ' ' + convert(char(8),fechaarl,20), fpen, str_replace (convert(char(10),fechapen,102), '.', '-') + ' ' + convert(char(8),fechapen,20), caja, str_replace (convert(char(10),fechacaja,102), '.', '-') + ' ' + convert(char(8),fechacaja,20), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, str_replace (convert(char(10),fecharetiro,102), '.', '-') + ' ' + convert(char(8),fecharetiro,20), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, str_replace (convert(char(10),fexpcarnet,102), '.', '-') + ' ' + convert(char(8),fexpcarnet,20), str_replace (convert(char(10),fvencecarnet,102), '.', '-') + ' ' + convert(char(8),fvencecarnet,20), profesion, observacion, empresa, fondocesan, str_replace (convert(char(10),fechafondocesa,102), '.', '-') + ' ' + convert(char(8),fechafondocesa,20), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, convert(char(23),fnacimiento,121), Telefono, celular, mail, Cargo, salario, convert(char(23),Fecha_ing,121), convert(char(23),fechafin,121), lugarnac, tipocont, Ccost, eps, convert(char(23),fechaeps,121), arl, convert(char(23),fechaarl,121), fpen, convert(char(23),fechapen,121), caja, convert(char(23),fechacaja,121), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, convert(char(23),fecharetiro,121), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, convert(char(23),fexpcarnet,121), convert(char(23),fvencecarnet,121), profesion, observacion, empresa, fondocesan, convert(char(23),fechafondocesa,121), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, EXTEND(fnacimiento, YEAR TO DAY), Telefono, celular, mail, Cargo, salario, EXTEND(Fecha_ing, YEAR TO DAY), EXTEND(fechafin, YEAR TO DAY), lugarnac, tipocont, Ccost, eps, EXTEND(fechaeps, YEAR TO DAY), arl, EXTEND(fechaarl, YEAR TO DAY), fpen, EXTEND(fechapen, YEAR TO DAY), caja, EXTEND(fechacaja, YEAR TO DAY), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, EXTEND(fecharetiro, YEAR TO DAY), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, EXTEND(fexpcarnet, YEAR TO DAY), EXTEND(fvencecarnet, YEAR TO DAY), profesion, observacion, empresa, fondocesan, EXTEND(fechafondocesa, YEAR TO DAY), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss, termino_contrato, pago_auxilio, quincena_auxilio, metodo_pago from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id_t = " . $_SESSION['empkey'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_t";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter'] = true;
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
              $this->id_t = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_t'] = $this->id_t;
              $this->id_empleado = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_empleado'] = $this->id_empleado;
              $this->primer_nombre = $rs->fields[2] ; 
              $this->nmgp_dados_select['primer_nombre'] = $this->primer_nombre;
              $this->segundo_nombre = $rs->fields[3] ; 
              $this->nmgp_dados_select['segundo_nombre'] = $this->segundo_nombre;
              $this->primer_apellido = $rs->fields[4] ; 
              $this->nmgp_dados_select['primer_apellido'] = $this->primer_apellido;
              $this->segundo_apellido = $rs->fields[5] ; 
              $this->nmgp_dados_select['segundo_apellido'] = $this->segundo_apellido;
              $this->sexo = $rs->fields[6] ; 
              $this->nmgp_dados_select['sexo'] = $this->sexo;
              $this->direccion = $rs->fields[7] ; 
              $this->nmgp_dados_select['direccion'] = $this->direccion;
              $this->estadociv = $rs->fields[8] ; 
              $this->nmgp_dados_select['estadociv'] = $this->estadociv;
              $this->fnacimiento = $rs->fields[9] ; 
              $this->nmgp_dados_select['fnacimiento'] = $this->fnacimiento;
              $this->telefono = $rs->fields[10] ; 
              $this->nmgp_dados_select['telefono'] = $this->telefono;
              $this->celular = $rs->fields[11] ; 
              $this->nmgp_dados_select['celular'] = $this->celular;
              $this->mail = $rs->fields[12] ; 
              $this->nmgp_dados_select['mail'] = $this->mail;
              $this->cargo = $rs->fields[13] ; 
              $this->nmgp_dados_select['cargo'] = $this->cargo;
              $this->salario = $rs->fields[14] ; 
              $this->nmgp_dados_select['salario'] = $this->salario;
              $this->fecha_ing = $rs->fields[15] ; 
              $this->nmgp_dados_select['fecha_ing'] = $this->fecha_ing;
              $this->fechafin = $rs->fields[16] ; 
              $this->nmgp_dados_select['fechafin'] = $this->fechafin;
              $this->lugarnac = $rs->fields[17] ; 
              $this->nmgp_dados_select['lugarnac'] = $this->lugarnac;
              $this->tipocont = $rs->fields[18] ; 
              $this->nmgp_dados_select['tipocont'] = $this->tipocont;
              $this->ccost = $rs->fields[19] ; 
              $this->nmgp_dados_select['ccost'] = $this->ccost;
              $this->eps = $rs->fields[20] ; 
              $this->nmgp_dados_select['eps'] = $this->eps;
              $this->fechaeps = $rs->fields[21] ; 
              $this->nmgp_dados_select['fechaeps'] = $this->fechaeps;
              $this->arl = $rs->fields[22] ; 
              $this->nmgp_dados_select['arl'] = $this->arl;
              $this->fechaarl = $rs->fields[23] ; 
              $this->nmgp_dados_select['fechaarl'] = $this->fechaarl;
              $this->fpen = $rs->fields[24] ; 
              $this->nmgp_dados_select['fpen'] = $this->fpen;
              $this->fechapen = $rs->fields[25] ; 
              $this->nmgp_dados_select['fechapen'] = $this->fechapen;
              $this->caja = $rs->fields[26] ; 
              $this->nmgp_dados_select['caja'] = $this->caja;
              $this->fechacaja = $rs->fields[27] ; 
              $this->nmgp_dados_select['fechacaja'] = $this->fechacaja;
              $this->riesgo = $rs->fields[28] ; 
              $this->nmgp_dados_select['riesgo'] = $this->riesgo;
              $this->activo = $rs->fields[29] ; 
              $this->nmgp_dados_select['activo'] = $this->activo;
              $this->formapago = $rs->fields[30] ; 
              $this->nmgp_dados_select['formapago'] = $this->formapago;
              $this->estrato = $rs->fields[31] ; 
              $this->nmgp_dados_select['estrato'] = $this->estrato;
              $this->escolaridad = $rs->fields[32] ; 
              $this->nmgp_dados_select['escolaridad'] = $this->escolaridad;
              $this->tipo_sangre = $rs->fields[33] ; 
              $this->nmgp_dados_select['tipo_sangre'] = $this->tipo_sangre;
              $this->fecharetiro = $rs->fields[34] ; 
              $this->nmgp_dados_select['fecharetiro'] = $this->fecharetiro;
              $this->motivoret = $rs->fields[35] ; 
              $this->nmgp_dados_select['motivoret'] = $this->motivoret;
              $this->foto = $rs->fields[36] ; 
              $this->nmgp_dados_select['foto'] = $this->foto;
              $this->banco = $rs->fields[37] ; 
              $this->nmgp_dados_select['banco'] = $this->banco;
              $this->ncuenta = $rs->fields[38] ; 
              $this->nmgp_dados_select['ncuenta'] = $this->ncuenta;
              $this->tipocuenta = $rs->fields[39] ; 
              $this->nmgp_dados_select['tipocuenta'] = $this->tipocuenta;
              $this->nrocarnet = $rs->fields[40] ; 
              $this->nmgp_dados_select['nrocarnet'] = $this->nrocarnet;
              $this->fexpcarnet = $rs->fields[41] ; 
              $this->nmgp_dados_select['fexpcarnet'] = $this->fexpcarnet;
              $this->fvencecarnet = $rs->fields[42] ; 
              $this->nmgp_dados_select['fvencecarnet'] = $this->fvencecarnet;
              $this->profesion = $rs->fields[43] ; 
              $this->nmgp_dados_select['profesion'] = $this->profesion;
              $this->observacion = $rs->fields[44] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->empresa = $rs->fields[45] ; 
              $this->nmgp_dados_select['empresa'] = $this->empresa;
              $this->fondocesan = $rs->fields[46] ; 
              $this->nmgp_dados_select['fondocesan'] = $this->fondocesan;
              $this->fechafondocesa = $rs->fields[47] ; 
              $this->nmgp_dados_select['fechafondocesa'] = $this->fechafondocesa;
              $this->identificatipo = $rs->fields[48] ; 
              $this->nmgp_dados_select['identificatipo'] = $this->identificatipo;
              $this->rh = $rs->fields[49] ; 
              $this->nmgp_dados_select['rh'] = $this->rh;
              $this->casa_propia = $rs->fields[50] ; 
              $this->nmgp_dados_select['casa_propia'] = $this->casa_propia;
              $this->pratica_deporte = $rs->fields[51] ; 
              $this->nmgp_dados_select['pratica_deporte'] = $this->pratica_deporte;
              $this->cual_deporte = $rs->fields[52] ; 
              $this->nmgp_dados_select['cual_deporte'] = $this->cual_deporte;
              $this->alergico = $rs->fields[53] ; 
              $this->nmgp_dados_select['alergico'] = $this->alergico;
              $this->nombre_alergia = $rs->fields[54] ; 
              $this->nmgp_dados_select['nombre_alergia'] = $this->nombre_alergia;
              $this->personas_acargo = $rs->fields[55] ; 
              $this->nmgp_dados_select['personas_acargo'] = $this->personas_acargo;
              $this->num_hijos = $rs->fields[56] ; 
              $this->nmgp_dados_select['num_hijos'] = $this->num_hijos;
              $this->firma_digital = $rs->fields[57] ; 
              $this->nmgp_dados_select['firma_digital'] = $this->firma_digital;
              $this->tipo_parametro = $rs->fields[58] ; 
              $this->nmgp_dados_select['tipo_parametro'] = $this->tipo_parametro;
              $this->immediate_boss = $rs->fields[59] ; 
              $this->nmgp_dados_select['immediate_boss'] = $this->immediate_boss;
              $this->termino_contrato = $rs->fields[60] ; 
              $this->nmgp_dados_select['termino_contrato'] = $this->termino_contrato;
              $this->pago_auxilio = $rs->fields[61] ; 
              $this->nmgp_dados_select['pago_auxilio'] = $this->pago_auxilio;
              $this->quincena_auxilio = $rs->fields[62] ; 
              $this->nmgp_dados_select['quincena_auxilio'] = $this->quincena_auxilio;
              $this->metodo_pago = $rs->fields[63] ; 
              $this->nmgp_dados_select['metodo_pago'] = $this->metodo_pago;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_t = (string)$this->id_t; 
              $this->cargo = (string)$this->cargo; 
              $this->salario = (string)$this->salario; 
              $this->lugarnac = (string)$this->lugarnac; 
              $this->tipocont = (string)$this->tipocont; 
              $this->ccost = (string)$this->ccost; 
              $this->eps = (string)$this->eps; 
              $this->arl = (string)$this->arl; 
              $this->fpen = (string)$this->fpen; 
              $this->caja = (string)$this->caja; 
              $this->riesgo = (string)$this->riesgo; 
              $this->formapago = (string)$this->formapago; 
              $this->estrato = (string)$this->estrato; 
              $this->tipo_sangre = (string)$this->tipo_sangre; 
              $this->motivoret = (string)$this->motivoret; 
              $this->banco = (string)$this->banco; 
              $this->empresa = (string)$this->empresa; 
              $this->fondocesan = (string)$this->fondocesan; 
              $this->identificatipo = (string)$this->identificatipo; 
              $this->casa_propia = (string)$this->casa_propia; 
              $this->pratica_deporte = (string)$this->pratica_deporte; 
              $this->alergico = (string)$this->alergico; 
              $this->personas_acargo = (string)$this->personas_acargo; 
              $this->num_hijos = (string)$this->num_hijos; 
              $this->tipo_parametro = (string)$this->tipo_parametro; 
              $this->immediate_boss = (string)$this->immediate_boss; 
              $this->termino_contrato = (string)$this->termino_contrato; 
              $this->pago_auxilio = (string)$this->pago_auxilio; 
              $this->quincena_auxilio = (string)$this->quincena_auxilio; 
              $this->metodo_pago = (string)$this->metodo_pago; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['parms'] = "id_t?#?$this->id_t?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['reg_start'] < $qt_geral_reg_form_organigrama_empl_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opcao']   = '';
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
              $this->id_t = "";  
              $this->nmgp_dados_form["id_t"] = $this->id_t;
              $this->id_empleado = "";  
              $this->nmgp_dados_form["id_empleado"] = $this->id_empleado;
              $this->primer_nombre = "";  
              $this->nmgp_dados_form["primer_nombre"] = $this->primer_nombre;
              $this->segundo_nombre = "";  
              $this->nmgp_dados_form["segundo_nombre"] = $this->segundo_nombre;
              $this->primer_apellido = "";  
              $this->nmgp_dados_form["primer_apellido"] = $this->primer_apellido;
              $this->segundo_apellido = "";  
              $this->nmgp_dados_form["segundo_apellido"] = $this->segundo_apellido;
              $this->sexo = "";  
              $this->nmgp_dados_form["sexo"] = $this->sexo;
              $this->direccion = "";  
              $this->nmgp_dados_form["direccion"] = $this->direccion;
              $this->estadociv = "";  
              $this->nmgp_dados_form["estadociv"] = $this->estadociv;
              $this->fnacimiento = "";  
              $this->fnacimiento_hora = "" ;  
              $this->nmgp_dados_form["fnacimiento"] = $this->fnacimiento;
              $this->telefono = "";  
              $this->nmgp_dados_form["telefono"] = $this->telefono;
              $this->celular = "";  
              $this->nmgp_dados_form["celular"] = $this->celular;
              $this->mail = "";  
              $this->nmgp_dados_form["mail"] = $this->mail;
              $this->cargo = "";  
              $this->nmgp_dados_form["cargo"] = $this->cargo;
              $this->salario = "";  
              $this->nmgp_dados_form["salario"] = $this->salario;
              $this->fecha_ing = "";  
              $this->fecha_ing_hora = "" ;  
              $this->nmgp_dados_form["fecha_ing"] = $this->fecha_ing;
              $this->fechafin = "";  
              $this->fechafin_hora = "" ;  
              $this->nmgp_dados_form["fechafin"] = $this->fechafin;
              $this->lugarnac = "";  
              $this->nmgp_dados_form["lugarnac"] = $this->lugarnac;
              $this->tipocont = "";  
              $this->nmgp_dados_form["tipocont"] = $this->tipocont;
              $this->ccost = "";  
              $this->nmgp_dados_form["ccost"] = $this->ccost;
              $this->eps = "";  
              $this->nmgp_dados_form["eps"] = $this->eps;
              $this->fechaeps = "";  
              $this->fechaeps_hora = "" ;  
              $this->nmgp_dados_form["fechaeps"] = $this->fechaeps;
              $this->arl = "";  
              $this->nmgp_dados_form["arl"] = $this->arl;
              $this->fechaarl = "";  
              $this->fechaarl_hora = "" ;  
              $this->nmgp_dados_form["fechaarl"] = $this->fechaarl;
              $this->fpen = "";  
              $this->nmgp_dados_form["fpen"] = $this->fpen;
              $this->fechapen = "";  
              $this->fechapen_hora = "" ;  
              $this->nmgp_dados_form["fechapen"] = $this->fechapen;
              $this->caja = "";  
              $this->nmgp_dados_form["caja"] = $this->caja;
              $this->fechacaja = "";  
              $this->fechacaja_hora = "" ;  
              $this->nmgp_dados_form["fechacaja"] = $this->fechacaja;
              $this->riesgo = "";  
              $this->nmgp_dados_form["riesgo"] = $this->riesgo;
              $this->activo = "";  
              $this->nmgp_dados_form["activo"] = $this->activo;
              $this->formapago = "";  
              $this->nmgp_dados_form["formapago"] = $this->formapago;
              $this->estrato = "";  
              $this->nmgp_dados_form["estrato"] = $this->estrato;
              $this->escolaridad = "";  
              $this->nmgp_dados_form["escolaridad"] = $this->escolaridad;
              $this->tipo_sangre = "";  
              $this->nmgp_dados_form["tipo_sangre"] = $this->tipo_sangre;
              $this->fecharetiro = "";  
              $this->fecharetiro_hora = "" ;  
              $this->nmgp_dados_form["fecharetiro"] = $this->fecharetiro;
              $this->motivoret = "";  
              $this->nmgp_dados_form["motivoret"] = $this->motivoret;
              $this->foto = "";  
              $this->foto_ul_name = "" ;  
              $this->foto_ul_type = "" ;  
              $this->nmgp_dados_form["foto"] = $this->foto;
              $this->banco = "";  
              $this->nmgp_dados_form["banco"] = $this->banco;
              $this->ncuenta = "";  
              $this->nmgp_dados_form["ncuenta"] = $this->ncuenta;
              $this->tipocuenta = "";  
              $this->nmgp_dados_form["tipocuenta"] = $this->tipocuenta;
              $this->nrocarnet = "";  
              $this->nmgp_dados_form["nrocarnet"] = $this->nrocarnet;
              $this->fexpcarnet = "";  
              $this->fexpcarnet_hora = "" ;  
              $this->nmgp_dados_form["fexpcarnet"] = $this->fexpcarnet;
              $this->fvencecarnet = "";  
              $this->fvencecarnet_hora = "" ;  
              $this->nmgp_dados_form["fvencecarnet"] = $this->fvencecarnet;
              $this->profesion = "";  
              $this->nmgp_dados_form["profesion"] = $this->profesion;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->empresa = "";  
              $this->nmgp_dados_form["empresa"] = $this->empresa;
              $this->fondocesan = "";  
              $this->nmgp_dados_form["fondocesan"] = $this->fondocesan;
              $this->fechafondocesa = "";  
              $this->fechafondocesa_hora = "" ;  
              $this->nmgp_dados_form["fechafondocesa"] = $this->fechafondocesa;
              $this->identificatipo = "";  
              $this->nmgp_dados_form["identificatipo"] = $this->identificatipo;
              $this->rh = "";  
              $this->nmgp_dados_form["rh"] = $this->rh;
              $this->casa_propia = "";  
              $this->nmgp_dados_form["casa_propia"] = $this->casa_propia;
              $this->pratica_deporte = "";  
              $this->nmgp_dados_form["pratica_deporte"] = $this->pratica_deporte;
              $this->cual_deporte = "";  
              $this->nmgp_dados_form["cual_deporte"] = $this->cual_deporte;
              $this->alergico = "";  
              $this->nmgp_dados_form["alergico"] = $this->alergico;
              $this->nombre_alergia = "";  
              $this->nmgp_dados_form["nombre_alergia"] = $this->nombre_alergia;
              $this->personas_acargo = "";  
              $this->nmgp_dados_form["personas_acargo"] = $this->personas_acargo;
              $this->num_hijos = "";  
              $this->nmgp_dados_form["num_hijos"] = $this->num_hijos;
              $this->firma_digital = "";  
              $this->nmgp_dados_form["firma_digital"] = $this->firma_digital;
              $this->tipo_parametro = "";  
              $this->nmgp_dados_form["tipo_parametro"] = $this->tipo_parametro;
              $this->immediate_boss = "";  
              $this->nmgp_dados_form["immediate_boss"] = $this->immediate_boss;
              $this->termino_contrato = "";  
              $this->nmgp_dados_form["termino_contrato"] = $this->termino_contrato;
              $this->pago_auxilio = "";  
              $this->nmgp_dados_form["pago_auxilio"] = $this->pago_auxilio;
              $this->quincena_auxilio = "";  
              $this->nmgp_dados_form["quincena_auxilio"] = $this->quincena_auxilio;
              $this->metodo_pago = "";  
              $this->nmgp_dados_form["metodo_pago"] = $this->metodo_pago;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['foreign_key'] as $sFKName => $sFKValue)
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
       $this->SC_log_arr['keys']['id_t'] =  $this->id_t;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_empleado']['0'] =  $nmgp_dados_select['id_empleado'];
           $this->SC_log_arr['fields']['primer_nombre']['0'] =  $nmgp_dados_select['primer_nombre'];
           $this->SC_log_arr['fields']['segundo_nombre']['0'] =  $nmgp_dados_select['segundo_nombre'];
           $this->SC_log_arr['fields']['primer_apellido']['0'] =  $nmgp_dados_select['primer_apellido'];
           $this->SC_log_arr['fields']['segundo_apellido']['0'] =  $nmgp_dados_select['segundo_apellido'];
           $this->SC_log_arr['fields']['sexo']['0'] =  $nmgp_dados_select['sexo'];
           $this->SC_log_arr['fields']['direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['estadociv']['0'] =  $nmgp_dados_select['estadociv'];
           $this->SC_log_arr['fields']['fnacimiento']['0'] =  $nmgp_dados_select['fnacimiento'];
           $this->SC_log_arr['fields']['Telefono']['0'] =  $nmgp_dados_select['telefono'];
           $this->SC_log_arr['fields']['celular']['0'] =  $nmgp_dados_select['celular'];
           $this->SC_log_arr['fields']['mail']['0'] =  $nmgp_dados_select['mail'];
           $this->SC_log_arr['fields']['Cargo']['0'] =  $nmgp_dados_select['cargo'];
           $this->SC_log_arr['fields']['salario']['0'] =  $nmgp_dados_select['salario'];
           $this->SC_log_arr['fields']['Fecha_ing']['0'] =  $nmgp_dados_select['fecha_ing'];
           $this->SC_log_arr['fields']['fechafin']['0'] =  $nmgp_dados_select['fechafin'];
           $this->SC_log_arr['fields']['lugarnac']['0'] =  $nmgp_dados_select['lugarnac'];
           $this->SC_log_arr['fields']['tipocont']['0'] =  $nmgp_dados_select['tipocont'];
           $this->SC_log_arr['fields']['Ccost']['0'] =  $nmgp_dados_select['ccost'];
           $this->SC_log_arr['fields']['eps']['0'] =  $nmgp_dados_select['eps'];
           $this->SC_log_arr['fields']['fechaeps']['0'] =  $nmgp_dados_select['fechaeps'];
           $this->SC_log_arr['fields']['arl']['0'] =  $nmgp_dados_select['arl'];
           $this->SC_log_arr['fields']['fechaarl']['0'] =  $nmgp_dados_select['fechaarl'];
           $this->SC_log_arr['fields']['fpen']['0'] =  $nmgp_dados_select['fpen'];
           $this->SC_log_arr['fields']['fechapen']['0'] =  $nmgp_dados_select['fechapen'];
           $this->SC_log_arr['fields']['caja']['0'] =  $nmgp_dados_select['caja'];
           $this->SC_log_arr['fields']['fechacaja']['0'] =  $nmgp_dados_select['fechacaja'];
           $this->SC_log_arr['fields']['riesgo']['0'] =  $nmgp_dados_select['riesgo'];
           $this->SC_log_arr['fields']['activo']['0'] =  $nmgp_dados_select['activo'];
           $this->SC_log_arr['fields']['formapago']['0'] =  $nmgp_dados_select['formapago'];
           $this->SC_log_arr['fields']['estrato']['0'] =  $nmgp_dados_select['estrato'];
           $this->SC_log_arr['fields']['escolaridad']['0'] =  $nmgp_dados_select['escolaridad'];
           $this->SC_log_arr['fields']['tipo_sangre']['0'] =  $nmgp_dados_select['tipo_sangre'];
           $this->SC_log_arr['fields']['fecharetiro']['0'] =  $nmgp_dados_select['fecharetiro'];
           $this->SC_log_arr['fields']['motivoret']['0'] =  $nmgp_dados_select['motivoret'];
           $this->SC_log_arr['fields']['foto']['0'] =  $nmgp_dados_select['foto'];
           $this->SC_log_arr['fields']['banco']['0'] =  $nmgp_dados_select['banco'];
           $this->SC_log_arr['fields']['ncuenta']['0'] =  $nmgp_dados_select['ncuenta'];
           $this->SC_log_arr['fields']['tipocuenta']['0'] =  $nmgp_dados_select['tipocuenta'];
           $this->SC_log_arr['fields']['nrocarnet']['0'] =  $nmgp_dados_select['nrocarnet'];
           $this->SC_log_arr['fields']['fexpcarnet']['0'] =  $nmgp_dados_select['fexpcarnet'];
           $this->SC_log_arr['fields']['fvencecarnet']['0'] =  $nmgp_dados_select['fvencecarnet'];
           $this->SC_log_arr['fields']['profesion']['0'] =  $nmgp_dados_select['profesion'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['empresa']['0'] =  $nmgp_dados_select['empresa'];
           $this->SC_log_arr['fields']['fondocesan']['0'] =  $nmgp_dados_select['fondocesan'];
           $this->SC_log_arr['fields']['fechafondocesa']['0'] =  $nmgp_dados_select['fechafondocesa'];
           $this->SC_log_arr['fields']['identificatipo']['0'] =  $nmgp_dados_select['identificatipo'];
           $this->SC_log_arr['fields']['rh']['0'] =  $nmgp_dados_select['rh'];
           $this->SC_log_arr['fields']['casa_propia']['0'] =  $nmgp_dados_select['casa_propia'];
           $this->SC_log_arr['fields']['pratica_deporte']['0'] =  $nmgp_dados_select['pratica_deporte'];
           $this->SC_log_arr['fields']['cual_deporte']['0'] =  $nmgp_dados_select['cual_deporte'];
           $this->SC_log_arr['fields']['alergico']['0'] =  $nmgp_dados_select['alergico'];
           $this->SC_log_arr['fields']['nombre_alergia']['0'] =  $nmgp_dados_select['nombre_alergia'];
           $this->SC_log_arr['fields']['personas_acargo']['0'] =  $nmgp_dados_select['personas_acargo'];
           $this->SC_log_arr['fields']['num_hijos']['0'] =  $nmgp_dados_select['num_hijos'];
           $this->SC_log_arr['fields']['firma_digital']['0'] =  $nmgp_dados_select['firma_digital'];
           $this->SC_log_arr['fields']['tipo_parametro']['0'] =  $nmgp_dados_select['tipo_parametro'];
           $this->SC_log_arr['fields']['immediate_boss']['0'] =  $nmgp_dados_select['immediate_boss'];
           $this->SC_log_arr['fields']['termino_contrato']['0'] =  $nmgp_dados_select['termino_contrato'];
           $this->SC_log_arr['fields']['pago_auxilio']['0'] =  $nmgp_dados_select['pago_auxilio'];
           $this->SC_log_arr['fields']['quincena_auxilio']['0'] =  $nmgp_dados_select['quincena_auxilio'];
           $this->SC_log_arr['fields']['metodo_pago']['0'] =  $nmgp_dados_select['metodo_pago'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_empleado']['1'] =  $this->id_empleado;
       $this->SC_log_arr['fields']['primer_nombre']['1'] =  $this->primer_nombre;
       $this->SC_log_arr['fields']['segundo_nombre']['1'] =  $this->segundo_nombre;
       $this->SC_log_arr['fields']['primer_apellido']['1'] =  $this->primer_apellido;
       $this->SC_log_arr['fields']['segundo_apellido']['1'] =  $this->segundo_apellido;
       $this->SC_log_arr['fields']['sexo']['1'] =  $this->sexo;
       $this->SC_log_arr['fields']['direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['estadociv']['1'] =  $this->estadociv;
       $this->SC_log_arr['fields']['fnacimiento']['1'] =  $this->fnacimiento;
       $this->SC_log_arr['fields']['Telefono']['1'] =  $this->telefono;
       $this->SC_log_arr['fields']['celular']['1'] =  $this->celular;
       $this->SC_log_arr['fields']['mail']['1'] =  $this->mail;
       $this->SC_log_arr['fields']['Cargo']['1'] =  $this->cargo;
       $this->SC_log_arr['fields']['salario']['1'] =  $this->salario;
       $this->SC_log_arr['fields']['Fecha_ing']['1'] =  $this->fecha_ing;
       $this->SC_log_arr['fields']['fechafin']['1'] =  $this->fechafin;
       $this->SC_log_arr['fields']['lugarnac']['1'] =  $this->lugarnac;
       $this->SC_log_arr['fields']['tipocont']['1'] =  $this->tipocont;
       $this->SC_log_arr['fields']['Ccost']['1'] =  $this->ccost;
       $this->SC_log_arr['fields']['eps']['1'] =  $this->eps;
       $this->SC_log_arr['fields']['fechaeps']['1'] =  $this->fechaeps;
       $this->SC_log_arr['fields']['arl']['1'] =  $this->arl;
       $this->SC_log_arr['fields']['fechaarl']['1'] =  $this->fechaarl;
       $this->SC_log_arr['fields']['fpen']['1'] =  $this->fpen;
       $this->SC_log_arr['fields']['fechapen']['1'] =  $this->fechapen;
       $this->SC_log_arr['fields']['caja']['1'] =  $this->caja;
       $this->SC_log_arr['fields']['fechacaja']['1'] =  $this->fechacaja;
       $this->SC_log_arr['fields']['riesgo']['1'] =  $this->riesgo;
       $this->SC_log_arr['fields']['activo']['1'] =  $this->activo;
       $this->SC_log_arr['fields']['formapago']['1'] =  $this->formapago;
       $this->SC_log_arr['fields']['estrato']['1'] =  $this->estrato;
       $this->SC_log_arr['fields']['escolaridad']['1'] =  $this->escolaridad;
       $this->SC_log_arr['fields']['tipo_sangre']['1'] =  $this->tipo_sangre;
       $this->SC_log_arr['fields']['fecharetiro']['1'] =  $this->fecharetiro;
       $this->SC_log_arr['fields']['motivoret']['1'] =  $this->motivoret;
       $this->SC_log_arr['fields']['foto']['1'] =  $this->foto;
       $this->SC_log_arr['fields']['banco']['1'] =  $this->banco;
       $this->SC_log_arr['fields']['ncuenta']['1'] =  $this->ncuenta;
       $this->SC_log_arr['fields']['tipocuenta']['1'] =  $this->tipocuenta;
       $this->SC_log_arr['fields']['nrocarnet']['1'] =  $this->nrocarnet;
       $this->SC_log_arr['fields']['fexpcarnet']['1'] =  $this->fexpcarnet;
       $this->SC_log_arr['fields']['fvencecarnet']['1'] =  $this->fvencecarnet;
       $this->SC_log_arr['fields']['profesion']['1'] =  $this->profesion;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['empresa']['1'] =  $this->empresa;
       $this->SC_log_arr['fields']['fondocesan']['1'] =  $this->fondocesan;
       $this->SC_log_arr['fields']['fechafondocesa']['1'] =  $this->fechafondocesa;
       $this->SC_log_arr['fields']['identificatipo']['1'] =  $this->identificatipo;
       $this->SC_log_arr['fields']['rh']['1'] =  $this->rh;
       $this->SC_log_arr['fields']['casa_propia']['1'] =  $this->casa_propia;
       $this->SC_log_arr['fields']['pratica_deporte']['1'] =  $this->pratica_deporte;
       $this->SC_log_arr['fields']['cual_deporte']['1'] =  $this->cual_deporte;
       $this->SC_log_arr['fields']['alergico']['1'] =  $this->alergico;
       $this->SC_log_arr['fields']['nombre_alergia']['1'] =  $this->nombre_alergia;
       $this->SC_log_arr['fields']['personas_acargo']['1'] =  $this->personas_acargo;
       $this->SC_log_arr['fields']['num_hijos']['1'] =  $this->num_hijos;
       $this->SC_log_arr['fields']['firma_digital']['1'] =  $this->firma_digital;
       $this->SC_log_arr['fields']['tipo_parametro']['1'] =  $this->tipo_parametro;
       $this->SC_log_arr['fields']['immediate_boss']['1'] =  $this->immediate_boss;
       $this->SC_log_arr['fields']['termino_contrato']['1'] =  $this->termino_contrato;
       $this->SC_log_arr['fields']['pago_auxilio']['1'] =  $this->pago_auxilio;
       $this->SC_log_arr['fields']['quincena_auxilio']['1'] =  $this->quincena_auxilio;
       $this->SC_log_arr['fields']['metodo_pago']['1'] =  $this->metodo_pago;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_organigrama_empl_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['retorno_edit'] . "';";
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
       $out_foto = "";  
   } 
   else 
   { 
       $out_foto = $this->foto;  
   } 
   if ($this->foto != "" && $this->foto != "none")   
   { 
       $path_foto = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->foto;
       $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
       if (is_file($path_foto))  
       { 
           $NM_ler_img = true;
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_foto = fopen($path_foto, "r") ; 
               $reg_foto = fread($tmp_foto, filesize($path_foto)) ; 
               fclose($tmp_foto) ;  
               $arq_foto = fopen($this->Ini->root . $out_foto, "w") ;  
               fwrite($arq_foto, $reg_foto) ;  
               fclose($arq_foto) ;  
           } 
           $NM_redim_img = true;
           $out1_foto = $out_foto; 
           $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_250250" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_foto, true);
                   $sc_obj_img->setWidth(250);
                   $sc_obj_img->setHeight(250);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_foto);
               } 
               else 
               { 
                   $out_foto = $out1_foto;
               } 
           } 
       if ($this->Ini->Export_img_zip) {
           $this->Ini->Img_export_zip[] = $this->Ini->root . $out_foto;
           $out_foto = str_replace($this->Ini->path_imag_temp . "/", "", $out_foto);
       } 
       } 
   } 
   if (isset($_POST['nmgp_opcao']) && 'excluir' == $_POST['nmgp_opcao'] && $this->sc_evento != "delete" && (!isset($this->sc_evento_old) || 'delete' != $this->sc_evento_old))
   {
       global $temp_out_foto;
       if (isset($temp_out_foto))
       {
           $out_foto = $temp_out_foto;
       }
       global $temp_out1_foto;
       if (isset($temp_out1_foto))
       {
           $out1_foto = $temp_out1_foto;
       }
   }
        $this->initFormPages();
    include_once("form_organigrama_empl_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['csrf_token'];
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

   function Form_lookup_cargo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'] = array(); 
    }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['Lookup_cargo'][] = $rs->fields[0];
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
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_organigrama_empl_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id_t", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_empleado", $arg_search, $data_search);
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
          $this->SC_monta_condicao($comando, "sexo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "direccion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "estadociv", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Telefono", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "celular", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "mail", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_cargo($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "Cargo", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "salario", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "lugarnac", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipocont", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "Ccost", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "eps", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "arl", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "fpen", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "caja", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "riesgo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "activo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "formapago", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "estrato", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "escolaridad", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipo_sangre", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "motivoret", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "foto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "banco", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ncuenta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipocuenta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "nrocarnet", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "profesion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "empresa", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "fondocesan", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "identificatipo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "rh", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "casa_propia", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "pratica_deporte", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cual_deporte", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "alergico", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "nombre_alergia", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "personas_acargo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "num_hijos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "firma_digital", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tipo_parametro", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "immediate_boss", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "termino_contrato", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "pago_auxilio", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "quincena_auxilio", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "metodo_pago", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter_form'] . " and (id_t = " . $_SESSION['empkey'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_t = " . $_SESSION['empkey'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_organigrama_empl_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['total'] = $qt_geral_reg_form_organigrama_empl_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_organigrama_empl_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_organigrama_empl_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_t";$nm_numeric[] = "cargo";$nm_numeric[] = "salario";$nm_numeric[] = "lugarnac";$nm_numeric[] = "tipocont";$nm_numeric[] = "ccost";$nm_numeric[] = "eps";$nm_numeric[] = "arl";$nm_numeric[] = "fpen";$nm_numeric[] = "caja";$nm_numeric[] = "riesgo";$nm_numeric[] = "formapago";$nm_numeric[] = "estrato";$nm_numeric[] = "tipo_sangre";$nm_numeric[] = "motivoret";$nm_numeric[] = "banco";$nm_numeric[] = "empresa";$nm_numeric[] = "fondocesan";$nm_numeric[] = "identificatipo";$nm_numeric[] = "casa_propia";$nm_numeric[] = "pratica_deporte";$nm_numeric[] = "alergico";$nm_numeric[] = "personas_acargo";$nm_numeric[] = "num_hijos";$nm_numeric[] = "tipo_parametro";$nm_numeric[] = "immediate_boss";$nm_numeric[] = "termino_contrato";$nm_numeric[] = "pago_auxilio";$nm_numeric[] = "quincena_auxilio";$nm_numeric[] = "metodo_pago";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['decimal_db'] == ".")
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
      $Nm_datas['fnacimiento'] = "date";$Nm_datas['fecha_ing'] = "date";$Nm_datas['fechafin'] = "date";$Nm_datas['fechaeps'] = "date";$Nm_datas['fechaarl'] = "date";$Nm_datas['fechapen'] = "date";$Nm_datas['fechacaja'] = "date";$Nm_datas['fecharetiro'] = "date";$Nm_datas['fexpcarnet'] = "date";$Nm_datas['fvencecarnet'] = "date";$Nm_datas['fechafondocesa'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['SC_sep_date1'];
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
   function SC_lookup_cargo($condicao, $campo)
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
       $nmgp_saida_form = "form_organigrama_empl_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_organigrama_empl_mob_fim.php";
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
       form_organigrama_empl_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_organigrama_empl_mob']['masterValue']);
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
}
?>

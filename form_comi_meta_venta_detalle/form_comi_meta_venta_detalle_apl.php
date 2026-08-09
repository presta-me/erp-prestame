<?php
//
class form_comi_meta_venta_detalle_apl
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
   var $id_;
   var $maestro_id_;
   var $item_grupo_id_;
   var $item_grupo_id__1;
   var $enero_;
   var $febrero_;
   var $marzo_;
   var $abril_;
   var $mayo_;
   var $junio_;
   var $julio_;
   var $agosto_;
   var $septiembre_;
   var $octubre_;
   var $noviembre_;
   var $diciembre_;
   var $rango_id_;
   var $rango_id__1;
   var $item_subgrupo_id_;
   var $item_subgrupo_id__1;
   var $item_articulo_id_;
   var $item_marca_id_;
   var $item_marca_id__1;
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
   var $sc_teve_incl = false;
   var $sc_teve_excl = false;
   var $sc_teve_alt  = false;
   var $sc_after_all_insert = false;
   var $sc_after_all_update = false;
   var $sc_after_all_delete = false;
   var $sc_max_reg = 50; 
   var $sc_max_reg_incl = 10; 
   var $form_vert_form_comi_meta_venta_detalle = array();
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
   var $Grid_editavel  = true;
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
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['abril_']))
          {
              $this->abril_ = $this->NM_ajax_info['param']['abril_'];
          }
          if (isset($this->NM_ajax_info['param']['agosto_']))
          {
              $this->agosto_ = $this->NM_ajax_info['param']['agosto_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['diciembre_']))
          {
              $this->diciembre_ = $this->NM_ajax_info['param']['diciembre_'];
          }
          if (isset($this->NM_ajax_info['param']['enero_']))
          {
              $this->enero_ = $this->NM_ajax_info['param']['enero_'];
          }
          if (isset($this->NM_ajax_info['param']['febrero_']))
          {
              $this->febrero_ = $this->NM_ajax_info['param']['febrero_'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['item_articulo_id_']))
          {
              $this->item_articulo_id_ = $this->NM_ajax_info['param']['item_articulo_id_'];
          }
          if (isset($this->NM_ajax_info['param']['item_grupo_id_']))
          {
              $this->item_grupo_id_ = $this->NM_ajax_info['param']['item_grupo_id_'];
          }
          if (isset($this->NM_ajax_info['param']['item_marca_id_']))
          {
              $this->item_marca_id_ = $this->NM_ajax_info['param']['item_marca_id_'];
          }
          if (isset($this->NM_ajax_info['param']['item_subgrupo_id_']))
          {
              $this->item_subgrupo_id_ = $this->NM_ajax_info['param']['item_subgrupo_id_'];
          }
          if (isset($this->NM_ajax_info['param']['julio_']))
          {
              $this->julio_ = $this->NM_ajax_info['param']['julio_'];
          }
          if (isset($this->NM_ajax_info['param']['junio_']))
          {
              $this->junio_ = $this->NM_ajax_info['param']['junio_'];
          }
          if (isset($this->NM_ajax_info['param']['marzo_']))
          {
              $this->marzo_ = $this->NM_ajax_info['param']['marzo_'];
          }
          if (isset($this->NM_ajax_info['param']['mayo_']))
          {
              $this->mayo_ = $this->NM_ajax_info['param']['mayo_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['noviembre_']))
          {
              $this->noviembre_ = $this->NM_ajax_info['param']['noviembre_'];
          }
          if (isset($this->NM_ajax_info['param']['octubre_']))
          {
              $this->octubre_ = $this->NM_ajax_info['param']['octubre_'];
          }
          if (isset($this->NM_ajax_info['param']['rango_id_']))
          {
              $this->rango_id_ = $this->NM_ajax_info['param']['rango_id_'];
          }
          if (isset($this->NM_ajax_info['param']['sc_clone']))
          {
              $this->sc_clone = $this->NM_ajax_info['param']['sc_clone'];
          }
          if (isset($this->NM_ajax_info['param']['sc_seq_clone']))
          {
              $this->sc_seq_clone = $this->NM_ajax_info['param']['sc_seq_clone'];
          }
          if (isset($this->NM_ajax_info['param']['sc_seq_vert']))
          {
              $this->sc_seq_vert = $this->NM_ajax_info['param']['sc_seq_vert'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['septiembre_']))
          {
              $this->septiembre_ = $this->NM_ajax_info['param']['septiembre_'];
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
      $this->sc_conv_var['id'] = "id_";
      $this->sc_conv_var['maestro_id'] = "maestro_id_";
      $this->sc_conv_var['item_grupo_id'] = "item_grupo_id_";
      $this->sc_conv_var['enero'] = "enero_";
      $this->sc_conv_var['febrero'] = "febrero_";
      $this->sc_conv_var['marzo'] = "marzo_";
      $this->sc_conv_var['abril'] = "abril_";
      $this->sc_conv_var['mayo'] = "mayo_";
      $this->sc_conv_var['junio'] = "junio_";
      $this->sc_conv_var['julio'] = "julio_";
      $this->sc_conv_var['agosto'] = "agosto_";
      $this->sc_conv_var['septiembre'] = "septiembre_";
      $this->sc_conv_var['octubre'] = "octubre_";
      $this->sc_conv_var['noviembre'] = "noviembre_";
      $this->sc_conv_var['diciembre'] = "diciembre_";
      $this->sc_conv_var['rango_id'] = "rango_id_";
      $this->sc_conv_var['item_subgrupo_id'] = "item_subgrupo_id_";
      $this->sc_conv_var['item_articulo_id'] = "item_articulo_id_";
      $this->sc_conv_var['item_marca_id'] = "item_marca_id_";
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
      if (isset($this->linea_negocio_id) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['linea_negocio_id'] = $this->linea_negocio_id;
      }
      if (isset($this->item_comision) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['item_comision'] = $this->item_comision;
      }
      if (isset($_POST["linea_negocio_id"]) && isset($this->linea_negocio_id)) 
      {
          $_SESSION['linea_negocio_id'] = $this->linea_negocio_id;
      }
      if (isset($_POST["item_comision"]) && isset($this->item_comision)) 
      {
          $_SESSION['item_comision'] = $this->item_comision;
      }
      if (isset($_GET["linea_negocio_id"]) && isset($this->linea_negocio_id)) 
      {
          $_SESSION['linea_negocio_id'] = $this->linea_negocio_id;
      }
      if (isset($_GET["item_comision"]) && isset($this->item_comision)) 
      {
          $_SESSION['item_comision'] = $this->item_comision;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['embutida_parms']);
      } 
      if (isset($this->nmgp_parms) && !empty($this->nmgp_parms)) 
      { 
          if (isset($_SESSION['nm_aba_bg_color'])) 
          { 
              unset($_SESSION['nm_aba_bg_color']);
          }   
          $this->NM_where_filter = "";
          $tem_where_parms       = false;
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
                 nm_limpa_str_form_comi_meta_venta_detalle($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id = " . $this->id_;
                     $this->has_where_params = true;
                     $tem_where_parms        = true;
                 }
                 elseif ($cadapar[0] == "NM_where_filter")
                 {
                     $this->has_where_params = false;
                     $tem_where_parms        = false;
                 }
             }
             $ix++;
          }
          if (isset($this->linea_negocio_id)) 
          {
              $_SESSION['linea_negocio_id'] = $this->linea_negocio_id;
          }
          if (isset($this->item_comision)) 
          {
              $_SESSION['item_comision'] = $this->item_comision;
          }
          if ($tem_where_parms)
          {
              $this->NM_where_filter .= ")";
          }
          elseif (empty($this->NM_where_filter))
          {
              unset($this->NM_where_filter);
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->linea_negocio_id)) 
          {
              $_SESSION['linea_negocio_id'] = $this->linea_negocio_id;
          }
          if (isset($this->item_comision)) 
          {
              $_SESSION['item_comision'] = $this->item_comision;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_comi_meta_venta_detalle_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_comi_meta_venta_detalle']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_comi_meta_venta_detalle']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_comi_meta_venta_detalle'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_comi_meta_venta_detalle']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_comi_meta_venta_detalle']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_comi_meta_venta_detalle') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_comi_meta_venta_detalle']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " comi_meta_venta_detalle";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_comi_meta_venta_detalle")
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
      $this->Ini->Img_status_ok       = "" == trim($str_img_status_ok_mult)   ? ""     : $str_img_status_ok_mult;
      $this->Ini->Img_status_err      = "" == trim($str_img_status_err_mult)  ? ""     : $str_img_status_err_mult;
      $this->Ini->Css_status          = "scFormInputErrorMult";
      $this->Ini->Css_status_pwd_box  = "scFormInputErrorMultPwdBox";
      $this->Ini->Css_status_pwd_text = "scFormInputErrorMultPwdText";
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



      $_SESSION['scriptcase']['error_icon']['form_comi_meta_venta_detalle']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_comi_meta_venta_detalle'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      if ('total' == $this->form_paginacao)
      {
          $this->nmgp_botoes['first']   = "off";
          $this->nmgp_botoes['back']    = "off";
          $this->nmgp_botoes['forward'] = "off";
          $this->nmgp_botoes['last']    = "off";
          $this->nmgp_botoes['navpage'] = "off";
          $this->nmgp_botoes['goto']    = "off";
          $this->nmgp_botoes['qtline']  = "off";
          $this->nmgp_botoes['summary'] = "off";
      }
      else
      {
      $this->nmgp_botoes['first'] = "off";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "off";
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      }
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_comi_meta_venta_detalle']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_comi_meta_venta_detalle'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_comi_meta_venta_detalle'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_comi_meta_venta_detalle", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_comi_meta_venta_detalle_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_comi_meta_venta_detalle_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_comi_meta_venta_detalle/form_comi_meta_venta_detalle_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_comi_meta_venta_detalle_erro.class.php"); 
      }
      $this->Erro      = new form_comi_meta_venta_detalle_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_item_articulo_id_ = $this->item_articulo_id_;
    $original_item_grupo_id_ = $this->item_grupo_id_;
    $original_item_marca_id_ = $this->item_marca_id_;
    $original_item_subgrupo_id_ = $this->item_subgrupo_id_;
}
if (!isset($this->sc_temp_item_comision)) {$this->sc_temp_item_comision = (isset($_SESSION['item_comision'])) ? $_SESSION['item_comision'] : "";}
  if ($this->sc_temp_item_comision == 5) {
	$this->NM_ajax_info['buttonDisplay']['new'] = $this->nmgp_botoes["new"] = "off";;
}


if ($this->sc_temp_item_comision == 1) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 2) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 3) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 4) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'on';
} else {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
}
if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_item_articulo_id_ != $this->item_articulo_id_ || (isset($bFlagRead_item_articulo_id_) && $bFlagRead_item_articulo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_articulo_id_);
        $this->NM_ajax_changed['item_articulo_id_'] = true;
    }
    if (($original_item_grupo_id_ != $this->item_grupo_id_ || (isset($bFlagRead_item_grupo_id_) && $bFlagRead_item_grupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_grupo_id_);
        $this->NM_ajax_changed['item_grupo_id_'] = true;
    }
    if (($original_item_marca_id_ != $this->item_marca_id_ || (isset($bFlagRead_item_marca_id_) && $bFlagRead_item_marca_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_marca_id_);
        $this->NM_ajax_changed['item_marca_id_'] = true;
    }
    if (($original_item_subgrupo_id_ != $this->item_subgrupo_id_ || (isset($bFlagRead_item_subgrupo_id_) && $bFlagRead_item_subgrupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_subgrupo_id_);
        $this->NM_ajax_changed['item_subgrupo_id_'] = true;
    }
}
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off'; 
      }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- item_articulo_id_
      $this->field_config['item_articulo_id_']               = array();
      $this->field_config['item_articulo_id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['item_articulo_id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['item_articulo_id_']['symbol_dec'] = '';
      $this->field_config['item_articulo_id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['item_articulo_id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- enero_
      $this->field_config['enero_']               = array();
      $this->field_config['enero_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['enero_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['enero_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['enero_']['symbol_mon'] = '';
      $this->field_config['enero_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['enero_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- febrero_
      $this->field_config['febrero_']               = array();
      $this->field_config['febrero_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['febrero_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['febrero_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['febrero_']['symbol_mon'] = '';
      $this->field_config['febrero_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['febrero_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- marzo_
      $this->field_config['marzo_']               = array();
      $this->field_config['marzo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['marzo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['marzo_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['marzo_']['symbol_mon'] = '';
      $this->field_config['marzo_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['marzo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- abril_
      $this->field_config['abril_']               = array();
      $this->field_config['abril_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['abril_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['abril_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['abril_']['symbol_mon'] = '';
      $this->field_config['abril_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['abril_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- mayo_
      $this->field_config['mayo_']               = array();
      $this->field_config['mayo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['mayo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['mayo_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['mayo_']['symbol_mon'] = '';
      $this->field_config['mayo_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['mayo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- junio_
      $this->field_config['junio_']               = array();
      $this->field_config['junio_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['junio_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['junio_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['junio_']['symbol_mon'] = '';
      $this->field_config['junio_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['junio_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- julio_
      $this->field_config['julio_']               = array();
      $this->field_config['julio_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['julio_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['julio_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['julio_']['symbol_mon'] = '';
      $this->field_config['julio_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['julio_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- agosto_
      $this->field_config['agosto_']               = array();
      $this->field_config['agosto_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['agosto_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['agosto_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['agosto_']['symbol_mon'] = '';
      $this->field_config['agosto_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['agosto_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- septiembre_
      $this->field_config['septiembre_']               = array();
      $this->field_config['septiembre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['septiembre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['septiembre_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['septiembre_']['symbol_mon'] = '';
      $this->field_config['septiembre_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['septiembre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- octubre_
      $this->field_config['octubre_']               = array();
      $this->field_config['octubre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['octubre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['octubre_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['octubre_']['symbol_mon'] = '';
      $this->field_config['octubre_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['octubre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- noviembre_
      $this->field_config['noviembre_']               = array();
      $this->field_config['noviembre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['noviembre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['noviembre_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['noviembre_']['symbol_mon'] = '';
      $this->field_config['noviembre_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['noviembre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- diciembre_
      $this->field_config['diciembre_']               = array();
      $this->field_config['diciembre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['diciembre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['diciembre_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['diciembre_']['symbol_mon'] = '';
      $this->field_config['diciembre_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['diciembre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- maestro_id_
      $this->field_config['maestro_id_']               = array();
      $this->field_config['maestro_id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['maestro_id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['maestro_id_']['symbol_dec'] = '';
      $this->field_config['maestro_id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['maestro_id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Gera_log_access'] = false;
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

      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opc_edit'] = true;  
      $this->SC_log_arr_vert = array();
      $sc_contr_vert = (isset($GLOBALS["sc_contr_vert"])) ? $GLOBALS["sc_contr_vert"] : "";
      $sc_seq_vert   = 1; 
      $sc_opc_salva  = $this->nmgp_opcao; 
      $sc_todas_Crit = "";
      $sc_check_excl = array(); 
      $sc_check_incl = array(); 
      if (isset($GLOBALS["sc_check_vert"]) && is_array($GLOBALS["sc_check_vert"])) 
      { 
          if ($this->nmgp_opcao == "incluir" || ($this->nmgp_opcao == "recarga" && $this->nmgp_opc_ant == "novo"))
          {
              $sc_check_incl = $GLOBALS["sc_check_vert"]; 
          }
          elseif ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir" || $this->nmgp_opcao == "recarga")
          {
              $sc_check_excl = $GLOBALS["sc_check_vert"]; 
          }
      } 
      elseif ($this->nmgp_opcao == 'incluir' && isset($_POST['upload_file_row']) && '' != $_POST['upload_file_row'])
      {
          $sc_check_incl = array($_POST['upload_file_row']);
      }
      if (empty($this->nmgp_opcao)) 
      { 
          $this->nmgp_opcao = "inicio";
      } 
      if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "novo";
         $this->nm_select_banco();
         $this->nm_gera_html();
         $this->NM_ajax_info['newline'] = NM_utf8_urldecode($this->New_Line);
         $this->NM_close_db();
         form_comi_meta_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_comi_meta_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->item_grupo_id_)) { $this->nm_limpa_alfa($this->item_grupo_id_); }
         if (isset($this->enero_)) { $this->nm_limpa_alfa($this->enero_); }
         if (isset($this->febrero_)) { $this->nm_limpa_alfa($this->febrero_); }
         if (isset($this->marzo_)) { $this->nm_limpa_alfa($this->marzo_); }
         if (isset($this->abril_)) { $this->nm_limpa_alfa($this->abril_); }
         if (isset($this->mayo_)) { $this->nm_limpa_alfa($this->mayo_); }
         if (isset($this->junio_)) { $this->nm_limpa_alfa($this->junio_); }
         if (isset($this->julio_)) { $this->nm_limpa_alfa($this->julio_); }
         if (isset($this->agosto_)) { $this->nm_limpa_alfa($this->agosto_); }
         if (isset($this->septiembre_)) { $this->nm_limpa_alfa($this->septiembre_); }
         if (isset($this->octubre_)) { $this->nm_limpa_alfa($this->octubre_); }
         if (isset($this->noviembre_)) { $this->nm_limpa_alfa($this->noviembre_); }
         if (isset($this->diciembre_)) { $this->nm_limpa_alfa($this->diciembre_); }
         if (isset($this->rango_id_)) { $this->nm_limpa_alfa($this->rango_id_); }
         if (isset($this->item_subgrupo_id_)) { $this->nm_limpa_alfa($this->item_subgrupo_id_); }
         if (isset($this->item_articulo_id_)) { $this->nm_limpa_alfa($this->item_articulo_id_); }
         if (isset($this->item_marca_id_)) { $this->nm_limpa_alfa($this->item_marca_id_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert];
             $this->maestro_id_ = $this->nmgp_dados_form['maestro_id_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'][] = $this->Campos_Mens_erro;
                  }
              }
         }
         else
         {
             if ($this->SC_log_atv)
             {
                 $this->SC_log_arr_vert[] = $this->SC_log_arr;
                 $this->SC_log_atv = false;
             }
             $this->NM_commit_db();
         }
         if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz'] == "ok")
          {
              if ($this->sc_teve_alt && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
              if ($this->sc_teve_excl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
         }
         $this->NM_close_db();
		if ('alterar' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmu']);
		}
		if ('incluir' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmi']);
		}
		if ('excluir' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmd']);
		}
         form_comi_meta_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_item_grupo_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'item_grupo_id_');
          }
          if ('validate_item_subgrupo_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'item_subgrupo_id_');
          }
          if ('validate_item_articulo_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'item_articulo_id_');
          }
          if ('validate_item_marca_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'item_marca_id_');
          }
          if ('validate_rango_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rango_id_');
          }
          if ('validate_enero_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'enero_');
          }
          if ('validate_febrero_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'febrero_');
          }
          if ('validate_marzo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'marzo_');
          }
          if ('validate_abril_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'abril_');
          }
          if ('validate_mayo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mayo_');
          }
          if ('validate_junio_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'junio_');
          }
          if ('validate_julio_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'julio_');
          }
          if ('validate_agosto_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'agosto_');
          }
          if ('validate_septiembre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'septiembre_');
          }
          if ('validate_octubre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'octubre_');
          }
          if ('validate_noviembre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'noviembre_');
          }
          if ('validate_diciembre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'diciembre_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          form_comi_meta_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_item_articulo_id_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_item_articulo_id_')))
          {
              if (isset($_GET['term'])) {
                  $this->item_articulo_id_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->item_articulo_id_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("item_articulo_id_");

   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['linea_negocio_id'] . "') AND CONCAT(referencia_anter, ' - ', nombre) LIKE '%" . substr($this->Db->qstr($this->item_articulo_id_), 1, -1) . "%' ORDER BY referencia_anter";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'][] = $rs->fields[0];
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
          form_comi_meta_venta_detalle_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->item_grupo_id_ = $GLOBALS["item_grupo_id_" . $sc_seq_vert]; 
         $this->item_subgrupo_id_ = $GLOBALS["item_subgrupo_id_" . $sc_seq_vert]; 
         $this->item_articulo_id_ = $GLOBALS["item_articulo_id_" . $sc_seq_vert]; 
         $this->item_marca_id_ = $GLOBALS["item_marca_id_" . $sc_seq_vert]; 
         $this->rango_id_ = $GLOBALS["rango_id_" . $sc_seq_vert]; 
         $this->enero_ = $GLOBALS["enero_" . $sc_seq_vert]; 
         $this->febrero_ = $GLOBALS["febrero_" . $sc_seq_vert]; 
         $this->marzo_ = $GLOBALS["marzo_" . $sc_seq_vert]; 
         $this->abril_ = $GLOBALS["abril_" . $sc_seq_vert]; 
         $this->mayo_ = $GLOBALS["mayo_" . $sc_seq_vert]; 
         $this->junio_ = $GLOBALS["junio_" . $sc_seq_vert]; 
         $this->julio_ = $GLOBALS["julio_" . $sc_seq_vert]; 
         $this->agosto_ = $GLOBALS["agosto_" . $sc_seq_vert]; 
         $this->septiembre_ = $GLOBALS["septiembre_" . $sc_seq_vert]; 
         $this->octubre_ = $GLOBALS["octubre_" . $sc_seq_vert]; 
         $this->noviembre_ = $GLOBALS["noviembre_" . $sc_seq_vert]; 
         $this->diciembre_ = $GLOBALS["diciembre_" . $sc_seq_vert]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert];
             $this->maestro_id_ = $this->nmgp_dados_form['maestro_id_']; 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->item_grupo_id_)) { $this->nm_limpa_alfa($this->item_grupo_id_); }
         if (isset($this->enero_)) { $this->nm_limpa_alfa($this->enero_); }
         if (isset($this->febrero_)) { $this->nm_limpa_alfa($this->febrero_); }
         if (isset($this->marzo_)) { $this->nm_limpa_alfa($this->marzo_); }
         if (isset($this->abril_)) { $this->nm_limpa_alfa($this->abril_); }
         if (isset($this->mayo_)) { $this->nm_limpa_alfa($this->mayo_); }
         if (isset($this->junio_)) { $this->nm_limpa_alfa($this->junio_); }
         if (isset($this->julio_)) { $this->nm_limpa_alfa($this->julio_); }
         if (isset($this->agosto_)) { $this->nm_limpa_alfa($this->agosto_); }
         if (isset($this->septiembre_)) { $this->nm_limpa_alfa($this->septiembre_); }
         if (isset($this->octubre_)) { $this->nm_limpa_alfa($this->octubre_); }
         if (isset($this->noviembre_)) { $this->nm_limpa_alfa($this->noviembre_); }
         if (isset($this->diciembre_)) { $this->nm_limpa_alfa($this->diciembre_); }
         if (isset($this->rango_id_)) { $this->nm_limpa_alfa($this->rango_id_); }
         if (isset($this->item_subgrupo_id_)) { $this->nm_limpa_alfa($this->item_subgrupo_id_); }
         if (isset($this->item_articulo_id_)) { $this->nm_limpa_alfa($this->item_articulo_id_); }
         if (isset($this->item_marca_id_)) { $this->nm_limpa_alfa($this->item_marca_id_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_disabled'] = array();
             $this->controle_form_vert(); 
             $this->nmgp_opcao = $sc_opc_salva; 
             if ($this->nmgp_opcao != "recarga"  && $this->nmgp_opcao != "muda_form" && ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != ""))
             {
                 $sc_todas_Crit .= (!empty($sc_todas_Crit)) ? "<br>" : ""; 
                 $sc_todas_Crit .= "<B>" . $this->Ini->Nm_lang['lang_errm_line'] . $sc_seq_vert . "</B>: "; 
                 $sc_todas_Crit .= $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
                 $this->Campos_Mens_erro = ""; 
             }
             elseif ($this->SC_log_atv)
             {
                 $this->SC_log_arr_vert[] = $this->SC_log_arr;
                 $this->SC_log_atv = false;
             }
             if ($this->nmgp_opcao != "recarga") 
             {
                $this->nm_guardar_campos();
                $this->nm_formatar_campos();
             }
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_grupo_id_'] =  $this->item_grupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_subgrupo_id_'] =  $this->item_subgrupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_articulo_id_'] =  $this->item_articulo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_marca_id_'] =  $this->item_marca_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['rango_id_'] =  $this->rango_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['enero_'] =  $this->enero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['febrero_'] =  $this->febrero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['marzo_'] =  $this->marzo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['abril_'] =  $this->abril_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['mayo_'] =  $this->mayo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['junio_'] =  $this->junio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['julio_'] =  $this->julio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['agosto_'] =  $this->agosto_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['septiembre_'] =  $this->septiembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['octubre_'] =  $this->octubre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['noviembre_'] =  $this->noviembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['diciembre_'] =  $this->diciembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['maestro_id_'] =  $this->maestro_id_; 
         }
         $sc_seq_vert++; 
      } 
      if (!empty($sc_todas_Crit)) 
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $sc_todas_Crit); 
          if ($this->nmgp_opcao == "incluir")
          { 
              $this->nmgp_opcao = "novo"; 
          }
      } 
      elseif ($this->nmgp_opcao == "incluir")
      { 
          $this->nmgp_opcao = "novo"; 
      }
      if ($this->nmgp_opcao == 'incluir' && isset($_POST['upload_file_row']) && '' != $_POST['upload_file_row'])
      {
          $this->nmgp_opcao = 'igual';
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form") 
      { 
          if ($this->sc_teve_incl) 
          { 
              $this->sc_after_all_insert = true;
          }
          if ($this->sc_teve_alt) 
          { 
              $this->sc_after_all_update = true;
          }
          if ($this->sc_teve_excl) 
          { 
              $this->sc_after_all_delete = true;
          }
          if (empty($sc_todas_Crit)) 
          { 
              $this->NM_commit_db(); 
              $this->nm_select_banco();
              $sc_check_excl = array(); 
          } 
          else
          { 
              $this->NM_rollback_db(); 
          } 
      } 
      if ($this->NM_ajax_flag && ('navigate_form' == $this->NM_ajax_opcao || !empty($this->nmgp_refresh_fields)))
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          $this->NM_close_db();
          form_comi_meta_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_comi_meta_venta_detalle);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          form_comi_meta_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz'] == "ok")
          {
              if ($this->sc_teve_alt && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
              if ($this->sc_teve_excl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
      }
      $this->nm_todas_criticas = $sc_todas_Crit;
      $this->nm_gera_html();
      $this->NM_close_db(); 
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
   function controle_form_vert()
   {
     global $nm_opc_lookup,$Campos_Crit, $Campos_Falta, $Campos_Erros, 
            $glo_senha_protect, $nm_apl_dependente, $nm_form_submit;

//
//-----> 
//
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_comi_meta_venta_detalle_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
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
   }
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_comi_meta_venta_detalle.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " comi_meta_venta_detalle") ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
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
<form name="Fdown" method="get" action="form_comi_meta_venta_detalle_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_comi_meta_venta_detalle"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="./" target="_self" style="display: none"> 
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
       foreach ($this->SC_log_arr_vert as $this->SC_log_arr)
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_comi_meta_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_comi_meta_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_comi_meta_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_comi_meta_venta_detalle_pack_ajax_response();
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
           case 'item_grupo_id_':
               return "Grupos";
               break;
           case 'item_subgrupo_id_':
               return "Subgrupos";
               break;
           case 'item_articulo_id_':
               return "Artículos";
               break;
           case 'item_marca_id_':
               return "Marca";
               break;
           case 'rango_id_':
               return "Rango";
               break;
           case 'enero_':
               return "Enero";
               break;
           case 'febrero_':
               return "Febrero";
               break;
           case 'marzo_':
               return "Marzo";
               break;
           case 'abril_':
               return "Abril";
               break;
           case 'mayo_':
               return "Mayo";
               break;
           case 'junio_':
               return "Junio";
               break;
           case 'julio_':
               return "Julio";
               break;
           case 'agosto_':
               return "Agosto";
               break;
           case 'septiembre_':
               return "Septiembre";
               break;
           case 'octubre_':
               return "Octubre";
               break;
           case 'noviembre_':
               return "Noviembre";
               break;
           case 'diciembre_':
               return "Diciembre";
               break;
           case 'id_':
               return "Id";
               break;
           case 'maestro_id_':
               return "Maestro Id";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle']))
              {
                  $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_comi_meta_venta_detalle'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'item_grupo_id_' == $filtro)
        $this->ValidateField_item_grupo_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'item_subgrupo_id_' == $filtro)
        $this->ValidateField_item_subgrupo_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'item_articulo_id_' == $filtro)
        $this->ValidateField_item_articulo_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'item_marca_id_' == $filtro)
        $this->ValidateField_item_marca_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rango_id_' == $filtro)
        $this->ValidateField_rango_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'enero_' == $filtro)
        $this->ValidateField_enero_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'febrero_' == $filtro)
        $this->ValidateField_febrero_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'marzo_' == $filtro)
        $this->ValidateField_marzo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'abril_' == $filtro)
        $this->ValidateField_abril_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mayo_' == $filtro)
        $this->ValidateField_mayo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'junio_' == $filtro)
        $this->ValidateField_junio_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'julio_' == $filtro)
        $this->ValidateField_julio_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'agosto_' == $filtro)
        $this->ValidateField_agosto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'septiembre_' == $filtro)
        $this->ValidateField_septiembre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'octubre_' == $filtro)
        $this->ValidateField_octubre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'noviembre_' == $filtro)
        $this->ValidateField_noviembre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'diciembre_' == $filtro)
        $this->ValidateField_diciembre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_' == $filtro)
        $this->ValidateField_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_item_grupo_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->item_grupo_id_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']) && !in_array($this->item_grupo_id_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['item_grupo_id_']))
                   {
                       $Campos_Erros['item_grupo_id_'] = array();
                   }
                   $Campos_Erros['item_grupo_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['item_grupo_id_']) || !is_array($this->NM_ajax_info['errList']['item_grupo_id_']))
                   {
                       $this->NM_ajax_info['errList']['item_grupo_id_'] = array();
                   }
                   $this->NM_ajax_info['errList']['item_grupo_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'item_grupo_id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_item_grupo_id_

    function ValidateField_item_subgrupo_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->item_subgrupo_id_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']) && !in_array($this->item_subgrupo_id_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['item_subgrupo_id_']))
                   {
                       $Campos_Erros['item_subgrupo_id_'] = array();
                   }
                   $Campos_Erros['item_subgrupo_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['item_subgrupo_id_']) || !is_array($this->NM_ajax_info['errList']['item_subgrupo_id_']))
                   {
                       $this->NM_ajax_info['errList']['item_subgrupo_id_'] = array();
                   }
                   $this->NM_ajax_info['errList']['item_subgrupo_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'item_subgrupo_id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_item_subgrupo_id_

    function ValidateField_item_articulo_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->item_articulo_id_ === "" || is_null($this->item_articulo_id_))  
      { 
          $this->item_articulo_id_ = 0;
          $this->sc_force_zero[] = 'item_articulo_id_';
      } 
      nm_limpa_numero($this->item_articulo_id_, $this->field_config['item_articulo_id_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->item_articulo_id_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->item_articulo_id_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['item_articulo_id_']))
                  {
                      $Campos_Erros['item_articulo_id_'] = array();
                  }
                  $Campos_Erros['item_articulo_id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['item_articulo_id_']) || !is_array($this->NM_ajax_info['errList']['item_articulo_id_']))
                  {
                      $this->NM_ajax_info['errList']['item_articulo_id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['item_articulo_id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->item_articulo_id_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículos; " ; 
                  if (!isset($Campos_Erros['item_articulo_id_']))
                  {
                      $Campos_Erros['item_articulo_id_'] = array();
                  }
                  $Campos_Erros['item_articulo_id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['item_articulo_id_']) || !is_array($this->NM_ajax_info['errList']['item_articulo_id_']))
                  {
                      $this->NM_ajax_info['errList']['item_articulo_id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['item_articulo_id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'item_articulo_id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_item_articulo_id_

    function ValidateField_item_marca_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->item_marca_id_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']) && !in_array($this->item_marca_id_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['item_marca_id_']))
                   {
                       $Campos_Erros['item_marca_id_'] = array();
                   }
                   $Campos_Erros['item_marca_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['item_marca_id_']) || !is_array($this->NM_ajax_info['errList']['item_marca_id_']))
                   {
                       $this->NM_ajax_info['errList']['item_marca_id_'] = array();
                   }
                   $this->NM_ajax_info['errList']['item_marca_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'item_marca_id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_item_marca_id_

    function ValidateField_rango_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rango_id_ == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['php_cmp_required']['rango_id_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['php_cmp_required']['rango_id_'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Rango" ; 
          if (!isset($Campos_Erros['rango_id_']))
          {
              $Campos_Erros['rango_id_'] = array();
          }
          $Campos_Erros['rango_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['rango_id_']) || !is_array($this->NM_ajax_info['errList']['rango_id_']))
          {
              $this->NM_ajax_info['errList']['rango_id_'] = array();
          }
          $this->NM_ajax_info['errList']['rango_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->rango_id_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']) && !in_array($this->rango_id_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['rango_id_']))
              {
                  $Campos_Erros['rango_id_'] = array();
              }
              $Campos_Erros['rango_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['rango_id_']) || !is_array($this->NM_ajax_info['errList']['rango_id_']))
              {
                  $this->NM_ajax_info['errList']['rango_id_'] = array();
              }
              $this->NM_ajax_info['errList']['rango_id_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rango_id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rango_id_

    function ValidateField_enero_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->enero_ === "" || is_null($this->enero_))  
      { 
          $this->enero_ = 0;
          $this->sc_force_zero[] = 'enero_';
      } 
      }
      if (!empty($this->field_config['enero_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp'], $this->field_config['enero_']['symbol_mon']); 
          nm_limpa_valor($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp']) ; 
          if ('.' == substr($this->enero_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->enero_, 1)))
              {
                  $this->enero_ = '';
              }
              else
              {
                  $this->enero_ = '0' . $this->enero_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->enero_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->enero_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Enero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['enero_']))
                  {
                      $Campos_Erros['enero_'] = array();
                  }
                  $Campos_Erros['enero_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['enero_']) || !is_array($this->NM_ajax_info['errList']['enero_']))
                  {
                      $this->NM_ajax_info['errList']['enero_'] = array();
                  }
                  $this->NM_ajax_info['errList']['enero_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->enero_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Enero; " ; 
                  if (!isset($Campos_Erros['enero_']))
                  {
                      $Campos_Erros['enero_'] = array();
                  }
                  $Campos_Erros['enero_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['enero_']) || !is_array($this->NM_ajax_info['errList']['enero_']))
                  {
                      $this->NM_ajax_info['errList']['enero_'] = array();
                  }
                  $this->NM_ajax_info['errList']['enero_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'enero_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_enero_

    function ValidateField_febrero_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->febrero_ === "" || is_null($this->febrero_))  
      { 
          $this->febrero_ = 0;
          $this->sc_force_zero[] = 'febrero_';
      } 
      }
      if (!empty($this->field_config['febrero_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp'], $this->field_config['febrero_']['symbol_mon']); 
          nm_limpa_valor($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp']) ; 
          if ('.' == substr($this->febrero_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->febrero_, 1)))
              {
                  $this->febrero_ = '';
              }
              else
              {
                  $this->febrero_ = '0' . $this->febrero_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->febrero_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->febrero_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Febrero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['febrero_']))
                  {
                      $Campos_Erros['febrero_'] = array();
                  }
                  $Campos_Erros['febrero_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['febrero_']) || !is_array($this->NM_ajax_info['errList']['febrero_']))
                  {
                      $this->NM_ajax_info['errList']['febrero_'] = array();
                  }
                  $this->NM_ajax_info['errList']['febrero_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->febrero_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Febrero; " ; 
                  if (!isset($Campos_Erros['febrero_']))
                  {
                      $Campos_Erros['febrero_'] = array();
                  }
                  $Campos_Erros['febrero_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['febrero_']) || !is_array($this->NM_ajax_info['errList']['febrero_']))
                  {
                      $this->NM_ajax_info['errList']['febrero_'] = array();
                  }
                  $this->NM_ajax_info['errList']['febrero_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'febrero_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_febrero_

    function ValidateField_marzo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->marzo_ === "" || is_null($this->marzo_))  
      { 
          $this->marzo_ = 0;
          $this->sc_force_zero[] = 'marzo_';
      } 
      }
      if (!empty($this->field_config['marzo_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp'], $this->field_config['marzo_']['symbol_mon']); 
          nm_limpa_valor($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp']) ; 
          if ('.' == substr($this->marzo_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->marzo_, 1)))
              {
                  $this->marzo_ = '';
              }
              else
              {
                  $this->marzo_ = '0' . $this->marzo_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->marzo_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->marzo_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Marzo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['marzo_']))
                  {
                      $Campos_Erros['marzo_'] = array();
                  }
                  $Campos_Erros['marzo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['marzo_']) || !is_array($this->NM_ajax_info['errList']['marzo_']))
                  {
                      $this->NM_ajax_info['errList']['marzo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['marzo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->marzo_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Marzo; " ; 
                  if (!isset($Campos_Erros['marzo_']))
                  {
                      $Campos_Erros['marzo_'] = array();
                  }
                  $Campos_Erros['marzo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['marzo_']) || !is_array($this->NM_ajax_info['errList']['marzo_']))
                  {
                      $this->NM_ajax_info['errList']['marzo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['marzo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'marzo_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_marzo_

    function ValidateField_abril_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->abril_ === "" || is_null($this->abril_))  
      { 
          $this->abril_ = 0;
          $this->sc_force_zero[] = 'abril_';
      } 
      }
      if (!empty($this->field_config['abril_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp'], $this->field_config['abril_']['symbol_mon']); 
          nm_limpa_valor($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp']) ; 
          if ('.' == substr($this->abril_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->abril_, 1)))
              {
                  $this->abril_ = '';
              }
              else
              {
                  $this->abril_ = '0' . $this->abril_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->abril_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->abril_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Abril: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['abril_']))
                  {
                      $Campos_Erros['abril_'] = array();
                  }
                  $Campos_Erros['abril_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['abril_']) || !is_array($this->NM_ajax_info['errList']['abril_']))
                  {
                      $this->NM_ajax_info['errList']['abril_'] = array();
                  }
                  $this->NM_ajax_info['errList']['abril_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->abril_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Abril; " ; 
                  if (!isset($Campos_Erros['abril_']))
                  {
                      $Campos_Erros['abril_'] = array();
                  }
                  $Campos_Erros['abril_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['abril_']) || !is_array($this->NM_ajax_info['errList']['abril_']))
                  {
                      $this->NM_ajax_info['errList']['abril_'] = array();
                  }
                  $this->NM_ajax_info['errList']['abril_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'abril_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_abril_

    function ValidateField_mayo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->mayo_ === "" || is_null($this->mayo_))  
      { 
          $this->mayo_ = 0;
          $this->sc_force_zero[] = 'mayo_';
      } 
      }
      if (!empty($this->field_config['mayo_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp'], $this->field_config['mayo_']['symbol_mon']); 
          nm_limpa_valor($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp']) ; 
          if ('.' == substr($this->mayo_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->mayo_, 1)))
              {
                  $this->mayo_ = '';
              }
              else
              {
                  $this->mayo_ = '0' . $this->mayo_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->mayo_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->mayo_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Mayo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['mayo_']))
                  {
                      $Campos_Erros['mayo_'] = array();
                  }
                  $Campos_Erros['mayo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['mayo_']) || !is_array($this->NM_ajax_info['errList']['mayo_']))
                  {
                      $this->NM_ajax_info['errList']['mayo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mayo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->mayo_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Mayo; " ; 
                  if (!isset($Campos_Erros['mayo_']))
                  {
                      $Campos_Erros['mayo_'] = array();
                  }
                  $Campos_Erros['mayo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['mayo_']) || !is_array($this->NM_ajax_info['errList']['mayo_']))
                  {
                      $this->NM_ajax_info['errList']['mayo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mayo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'mayo_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_mayo_

    function ValidateField_junio_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->junio_ === "" || is_null($this->junio_))  
      { 
          $this->junio_ = 0;
          $this->sc_force_zero[] = 'junio_';
      } 
      }
      if (!empty($this->field_config['junio_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp'], $this->field_config['junio_']['symbol_mon']); 
          nm_limpa_valor($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp']) ; 
          if ('.' == substr($this->junio_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->junio_, 1)))
              {
                  $this->junio_ = '';
              }
              else
              {
                  $this->junio_ = '0' . $this->junio_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->junio_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->junio_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Junio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['junio_']))
                  {
                      $Campos_Erros['junio_'] = array();
                  }
                  $Campos_Erros['junio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['junio_']) || !is_array($this->NM_ajax_info['errList']['junio_']))
                  {
                      $this->NM_ajax_info['errList']['junio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['junio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->junio_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Junio; " ; 
                  if (!isset($Campos_Erros['junio_']))
                  {
                      $Campos_Erros['junio_'] = array();
                  }
                  $Campos_Erros['junio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['junio_']) || !is_array($this->NM_ajax_info['errList']['junio_']))
                  {
                      $this->NM_ajax_info['errList']['junio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['junio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'junio_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_junio_

    function ValidateField_julio_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->julio_ === "" || is_null($this->julio_))  
      { 
          $this->julio_ = 0;
          $this->sc_force_zero[] = 'julio_';
      } 
      }
      if (!empty($this->field_config['julio_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp'], $this->field_config['julio_']['symbol_mon']); 
          nm_limpa_valor($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp']) ; 
          if ('.' == substr($this->julio_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->julio_, 1)))
              {
                  $this->julio_ = '';
              }
              else
              {
                  $this->julio_ = '0' . $this->julio_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->julio_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->julio_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Julio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['julio_']))
                  {
                      $Campos_Erros['julio_'] = array();
                  }
                  $Campos_Erros['julio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['julio_']) || !is_array($this->NM_ajax_info['errList']['julio_']))
                  {
                      $this->NM_ajax_info['errList']['julio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['julio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->julio_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Julio; " ; 
                  if (!isset($Campos_Erros['julio_']))
                  {
                      $Campos_Erros['julio_'] = array();
                  }
                  $Campos_Erros['julio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['julio_']) || !is_array($this->NM_ajax_info['errList']['julio_']))
                  {
                      $this->NM_ajax_info['errList']['julio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['julio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'julio_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_julio_

    function ValidateField_agosto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->agosto_ === "" || is_null($this->agosto_))  
      { 
          $this->agosto_ = 0;
          $this->sc_force_zero[] = 'agosto_';
      } 
      }
      if (!empty($this->field_config['agosto_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp'], $this->field_config['agosto_']['symbol_mon']); 
          nm_limpa_valor($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp']) ; 
          if ('.' == substr($this->agosto_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->agosto_, 1)))
              {
                  $this->agosto_ = '';
              }
              else
              {
                  $this->agosto_ = '0' . $this->agosto_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->agosto_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->agosto_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Agosto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['agosto_']))
                  {
                      $Campos_Erros['agosto_'] = array();
                  }
                  $Campos_Erros['agosto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['agosto_']) || !is_array($this->NM_ajax_info['errList']['agosto_']))
                  {
                      $this->NM_ajax_info['errList']['agosto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['agosto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->agosto_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Agosto; " ; 
                  if (!isset($Campos_Erros['agosto_']))
                  {
                      $Campos_Erros['agosto_'] = array();
                  }
                  $Campos_Erros['agosto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['agosto_']) || !is_array($this->NM_ajax_info['errList']['agosto_']))
                  {
                      $this->NM_ajax_info['errList']['agosto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['agosto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'agosto_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_agosto_

    function ValidateField_septiembre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->septiembre_ === "" || is_null($this->septiembre_))  
      { 
          $this->septiembre_ = 0;
          $this->sc_force_zero[] = 'septiembre_';
      } 
      }
      if (!empty($this->field_config['septiembre_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp'], $this->field_config['septiembre_']['symbol_mon']); 
          nm_limpa_valor($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp']) ; 
          if ('.' == substr($this->septiembre_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->septiembre_, 1)))
              {
                  $this->septiembre_ = '';
              }
              else
              {
                  $this->septiembre_ = '0' . $this->septiembre_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->septiembre_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->septiembre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Septiembre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['septiembre_']))
                  {
                      $Campos_Erros['septiembre_'] = array();
                  }
                  $Campos_Erros['septiembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['septiembre_']) || !is_array($this->NM_ajax_info['errList']['septiembre_']))
                  {
                      $this->NM_ajax_info['errList']['septiembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['septiembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->septiembre_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Septiembre; " ; 
                  if (!isset($Campos_Erros['septiembre_']))
                  {
                      $Campos_Erros['septiembre_'] = array();
                  }
                  $Campos_Erros['septiembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['septiembre_']) || !is_array($this->NM_ajax_info['errList']['septiembre_']))
                  {
                      $this->NM_ajax_info['errList']['septiembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['septiembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'septiembre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_septiembre_

    function ValidateField_octubre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->octubre_ === "" || is_null($this->octubre_))  
      { 
          $this->octubre_ = 0;
          $this->sc_force_zero[] = 'octubre_';
      } 
      }
      if (!empty($this->field_config['octubre_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp'], $this->field_config['octubre_']['symbol_mon']); 
          nm_limpa_valor($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp']) ; 
          if ('.' == substr($this->octubre_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->octubre_, 1)))
              {
                  $this->octubre_ = '';
              }
              else
              {
                  $this->octubre_ = '0' . $this->octubre_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->octubre_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->octubre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Octubre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['octubre_']))
                  {
                      $Campos_Erros['octubre_'] = array();
                  }
                  $Campos_Erros['octubre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['octubre_']) || !is_array($this->NM_ajax_info['errList']['octubre_']))
                  {
                      $this->NM_ajax_info['errList']['octubre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['octubre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->octubre_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Octubre; " ; 
                  if (!isset($Campos_Erros['octubre_']))
                  {
                      $Campos_Erros['octubre_'] = array();
                  }
                  $Campos_Erros['octubre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['octubre_']) || !is_array($this->NM_ajax_info['errList']['octubre_']))
                  {
                      $this->NM_ajax_info['errList']['octubre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['octubre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'octubre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_octubre_

    function ValidateField_noviembre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->noviembre_ === "" || is_null($this->noviembre_))  
      { 
          $this->noviembre_ = 0;
          $this->sc_force_zero[] = 'noviembre_';
      } 
      }
      if (!empty($this->field_config['noviembre_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp'], $this->field_config['noviembre_']['symbol_mon']); 
          nm_limpa_valor($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp']) ; 
          if ('.' == substr($this->noviembre_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->noviembre_, 1)))
              {
                  $this->noviembre_ = '';
              }
              else
              {
                  $this->noviembre_ = '0' . $this->noviembre_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->noviembre_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->noviembre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Noviembre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['noviembre_']))
                  {
                      $Campos_Erros['noviembre_'] = array();
                  }
                  $Campos_Erros['noviembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['noviembre_']) || !is_array($this->NM_ajax_info['errList']['noviembre_']))
                  {
                      $this->NM_ajax_info['errList']['noviembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['noviembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->noviembre_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Noviembre; " ; 
                  if (!isset($Campos_Erros['noviembre_']))
                  {
                      $Campos_Erros['noviembre_'] = array();
                  }
                  $Campos_Erros['noviembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['noviembre_']) || !is_array($this->NM_ajax_info['errList']['noviembre_']))
                  {
                      $this->NM_ajax_info['errList']['noviembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['noviembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'noviembre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_noviembre_

    function ValidateField_diciembre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->diciembre_ === "" || is_null($this->diciembre_))  
      { 
          $this->diciembre_ = 0;
          $this->sc_force_zero[] = 'diciembre_';
      } 
      }
      if (!empty($this->field_config['diciembre_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp'], $this->field_config['diciembre_']['symbol_mon']); 
          nm_limpa_valor($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp']) ; 
          if ('.' == substr($this->diciembre_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->diciembre_, 1)))
              {
                  $this->diciembre_ = '';
              }
              else
              {
                  $this->diciembre_ = '0' . $this->diciembre_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->diciembre_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->diciembre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Diciembre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['diciembre_']))
                  {
                      $Campos_Erros['diciembre_'] = array();
                  }
                  $Campos_Erros['diciembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['diciembre_']) || !is_array($this->NM_ajax_info['errList']['diciembre_']))
                  {
                      $this->NM_ajax_info['errList']['diciembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['diciembre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->diciembre_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Diciembre; " ; 
                  if (!isset($Campos_Erros['diciembre_']))
                  {
                      $Campos_Erros['diciembre_'] = array();
                  }
                  $Campos_Erros['diciembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['diciembre_']) || !is_array($this->NM_ajax_info['errList']['diciembre_']))
                  {
                      $this->NM_ajax_info['errList']['diciembre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['diciembre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'diciembre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_diciembre_

    function ValidateField_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_']))
                  {
                      $Campos_Erros['id_'] = array();
                  }
                  $Campos_Erros['id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_']) || !is_array($this->NM_ajax_info['errList']['id_']))
                  {
                      $this->NM_ajax_info['errList']['id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id; " ; 
                  if (!isset($Campos_Erros['id_']))
                  {
                      $Campos_Erros['id_'] = array();
                  }
                  $Campos_Erros['id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_']) || !is_array($this->NM_ajax_info['errList']['id_']))
                  {
                      $this->NM_ajax_info['errList']['id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_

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
    $this->nmgp_dados_form['item_grupo_id_'] = $this->item_grupo_id_;
    $this->nmgp_dados_form['item_subgrupo_id_'] = $this->item_subgrupo_id_;
    $this->nmgp_dados_form['item_articulo_id_'] = $this->item_articulo_id_;
    $this->nmgp_dados_form['item_marca_id_'] = $this->item_marca_id_;
    $this->nmgp_dados_form['rango_id_'] = $this->rango_id_;
    $this->nmgp_dados_form['enero_'] = $this->enero_;
    $this->nmgp_dados_form['febrero_'] = $this->febrero_;
    $this->nmgp_dados_form['marzo_'] = $this->marzo_;
    $this->nmgp_dados_form['abril_'] = $this->abril_;
    $this->nmgp_dados_form['mayo_'] = $this->mayo_;
    $this->nmgp_dados_form['junio_'] = $this->junio_;
    $this->nmgp_dados_form['julio_'] = $this->julio_;
    $this->nmgp_dados_form['agosto_'] = $this->agosto_;
    $this->nmgp_dados_form['septiembre_'] = $this->septiembre_;
    $this->nmgp_dados_form['octubre_'] = $this->octubre_;
    $this->nmgp_dados_form['noviembre_'] = $this->noviembre_;
    $this->nmgp_dados_form['diciembre_'] = $this->diciembre_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['maestro_id_'] = $this->maestro_id_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['item_articulo_id_'] = $this->item_articulo_id_;
      nm_limpa_numero($this->item_articulo_id_, $this->field_config['item_articulo_id_']['symbol_grp']) ; 
      $this->Before_unformat['enero_'] = $this->enero_;
      if (!empty($this->field_config['enero_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp'], $this->field_config['enero_']['symbol_mon']);
         nm_limpa_valor($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp']);
      }
      $this->Before_unformat['febrero_'] = $this->febrero_;
      if (!empty($this->field_config['febrero_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp'], $this->field_config['febrero_']['symbol_mon']);
         nm_limpa_valor($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp']);
      }
      $this->Before_unformat['marzo_'] = $this->marzo_;
      if (!empty($this->field_config['marzo_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp'], $this->field_config['marzo_']['symbol_mon']);
         nm_limpa_valor($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp']);
      }
      $this->Before_unformat['abril_'] = $this->abril_;
      if (!empty($this->field_config['abril_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp'], $this->field_config['abril_']['symbol_mon']);
         nm_limpa_valor($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp']);
      }
      $this->Before_unformat['mayo_'] = $this->mayo_;
      if (!empty($this->field_config['mayo_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp'], $this->field_config['mayo_']['symbol_mon']);
         nm_limpa_valor($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp']);
      }
      $this->Before_unformat['junio_'] = $this->junio_;
      if (!empty($this->field_config['junio_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp'], $this->field_config['junio_']['symbol_mon']);
         nm_limpa_valor($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp']);
      }
      $this->Before_unformat['julio_'] = $this->julio_;
      if (!empty($this->field_config['julio_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp'], $this->field_config['julio_']['symbol_mon']);
         nm_limpa_valor($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp']);
      }
      $this->Before_unformat['agosto_'] = $this->agosto_;
      if (!empty($this->field_config['agosto_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp'], $this->field_config['agosto_']['symbol_mon']);
         nm_limpa_valor($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp']);
      }
      $this->Before_unformat['septiembre_'] = $this->septiembre_;
      if (!empty($this->field_config['septiembre_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp'], $this->field_config['septiembre_']['symbol_mon']);
         nm_limpa_valor($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp']);
      }
      $this->Before_unformat['octubre_'] = $this->octubre_;
      if (!empty($this->field_config['octubre_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp'], $this->field_config['octubre_']['symbol_mon']);
         nm_limpa_valor($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp']);
      }
      $this->Before_unformat['noviembre_'] = $this->noviembre_;
      if (!empty($this->field_config['noviembre_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp'], $this->field_config['noviembre_']['symbol_mon']);
         nm_limpa_valor($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp']);
      }
      $this->Before_unformat['diciembre_'] = $this->diciembre_;
      if (!empty($this->field_config['diciembre_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp'], $this->field_config['diciembre_']['symbol_mon']);
         nm_limpa_valor($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp']);
      }
      $this->Before_unformat['id_'] = $this->id_;
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $this->Before_unformat['maestro_id_'] = $this->maestro_id_;
      nm_limpa_numero($this->maestro_id_, $this->field_config['maestro_id_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "item_articulo_id_")
      {
          nm_limpa_numero($this->item_articulo_id_, $this->field_config['item_articulo_id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "enero_")
      {
          if (!empty($this->field_config['enero_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp'], $this->field_config['enero_']['symbol_mon']);
             nm_limpa_valor($this->enero_, $this->field_config['enero_']['symbol_dec'], $this->field_config['enero_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "febrero_")
      {
          if (!empty($this->field_config['febrero_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp'], $this->field_config['febrero_']['symbol_mon']);
             nm_limpa_valor($this->febrero_, $this->field_config['febrero_']['symbol_dec'], $this->field_config['febrero_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "marzo_")
      {
          if (!empty($this->field_config['marzo_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp'], $this->field_config['marzo_']['symbol_mon']);
             nm_limpa_valor($this->marzo_, $this->field_config['marzo_']['symbol_dec'], $this->field_config['marzo_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "abril_")
      {
          if (!empty($this->field_config['abril_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp'], $this->field_config['abril_']['symbol_mon']);
             nm_limpa_valor($this->abril_, $this->field_config['abril_']['symbol_dec'], $this->field_config['abril_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "mayo_")
      {
          if (!empty($this->field_config['mayo_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp'], $this->field_config['mayo_']['symbol_mon']);
             nm_limpa_valor($this->mayo_, $this->field_config['mayo_']['symbol_dec'], $this->field_config['mayo_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "junio_")
      {
          if (!empty($this->field_config['junio_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp'], $this->field_config['junio_']['symbol_mon']);
             nm_limpa_valor($this->junio_, $this->field_config['junio_']['symbol_dec'], $this->field_config['junio_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "julio_")
      {
          if (!empty($this->field_config['julio_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp'], $this->field_config['julio_']['symbol_mon']);
             nm_limpa_valor($this->julio_, $this->field_config['julio_']['symbol_dec'], $this->field_config['julio_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "agosto_")
      {
          if (!empty($this->field_config['agosto_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp'], $this->field_config['agosto_']['symbol_mon']);
             nm_limpa_valor($this->agosto_, $this->field_config['agosto_']['symbol_dec'], $this->field_config['agosto_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "septiembre_")
      {
          if (!empty($this->field_config['septiembre_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp'], $this->field_config['septiembre_']['symbol_mon']);
             nm_limpa_valor($this->septiembre_, $this->field_config['septiembre_']['symbol_dec'], $this->field_config['septiembre_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "octubre_")
      {
          if (!empty($this->field_config['octubre_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp'], $this->field_config['octubre_']['symbol_mon']);
             nm_limpa_valor($this->octubre_, $this->field_config['octubre_']['symbol_dec'], $this->field_config['octubre_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "noviembre_")
      {
          if (!empty($this->field_config['noviembre_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp'], $this->field_config['noviembre_']['symbol_mon']);
             nm_limpa_valor($this->noviembre_, $this->field_config['noviembre_']['symbol_dec'], $this->field_config['noviembre_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "diciembre_")
      {
          if (!empty($this->field_config['diciembre_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp'], $this->field_config['diciembre_']['symbol_mon']);
             nm_limpa_valor($this->diciembre_, $this->field_config['diciembre_']['symbol_dec'], $this->field_config['diciembre_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "maestro_id_")
      {
          nm_limpa_numero($this->maestro_id_, $this->field_config['maestro_id_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->item_articulo_id_ || (!empty($format_fields) && isset($format_fields['item_articulo_id_'])))
      {
          nmgp_Form_Num_Val($this->item_articulo_id_, $this->field_config['item_articulo_id_']['symbol_grp'], $this->field_config['item_articulo_id_']['symbol_dec'], "0", "S", $this->field_config['item_articulo_id_']['format_neg'], "", "", "-", $this->field_config['item_articulo_id_']['symbol_fmt']) ; 
      }
      if ('' !== $this->enero_ || (!empty($format_fields) && isset($format_fields['enero_'])))
      {
          nmgp_Form_Num_Val($this->enero_, $this->field_config['enero_']['symbol_grp'], $this->field_config['enero_']['symbol_dec'], "2", "S", $this->field_config['enero_']['format_neg'], "", "", "-", $this->field_config['enero_']['symbol_fmt']) ; 
      }
      if ('' !== $this->febrero_ || (!empty($format_fields) && isset($format_fields['febrero_'])))
      {
          nmgp_Form_Num_Val($this->febrero_, $this->field_config['febrero_']['symbol_grp'], $this->field_config['febrero_']['symbol_dec'], "2", "S", $this->field_config['febrero_']['format_neg'], "", "", "-", $this->field_config['febrero_']['symbol_fmt']) ; 
      }
      if ('' !== $this->marzo_ || (!empty($format_fields) && isset($format_fields['marzo_'])))
      {
          nmgp_Form_Num_Val($this->marzo_, $this->field_config['marzo_']['symbol_grp'], $this->field_config['marzo_']['symbol_dec'], "2", "S", $this->field_config['marzo_']['format_neg'], "", "", "-", $this->field_config['marzo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->abril_ || (!empty($format_fields) && isset($format_fields['abril_'])))
      {
          nmgp_Form_Num_Val($this->abril_, $this->field_config['abril_']['symbol_grp'], $this->field_config['abril_']['symbol_dec'], "2", "S", $this->field_config['abril_']['format_neg'], "", "", "-", $this->field_config['abril_']['symbol_fmt']) ; 
      }
      if ('' !== $this->mayo_ || (!empty($format_fields) && isset($format_fields['mayo_'])))
      {
          nmgp_Form_Num_Val($this->mayo_, $this->field_config['mayo_']['symbol_grp'], $this->field_config['mayo_']['symbol_dec'], "2", "S", $this->field_config['mayo_']['format_neg'], "", "", "-", $this->field_config['mayo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->junio_ || (!empty($format_fields) && isset($format_fields['junio_'])))
      {
          nmgp_Form_Num_Val($this->junio_, $this->field_config['junio_']['symbol_grp'], $this->field_config['junio_']['symbol_dec'], "2", "S", $this->field_config['junio_']['format_neg'], "", "", "-", $this->field_config['junio_']['symbol_fmt']) ; 
      }
      if ('' !== $this->julio_ || (!empty($format_fields) && isset($format_fields['julio_'])))
      {
          nmgp_Form_Num_Val($this->julio_, $this->field_config['julio_']['symbol_grp'], $this->field_config['julio_']['symbol_dec'], "2", "S", $this->field_config['julio_']['format_neg'], "", "", "-", $this->field_config['julio_']['symbol_fmt']) ; 
      }
      if ('' !== $this->agosto_ || (!empty($format_fields) && isset($format_fields['agosto_'])))
      {
          nmgp_Form_Num_Val($this->agosto_, $this->field_config['agosto_']['symbol_grp'], $this->field_config['agosto_']['symbol_dec'], "2", "S", $this->field_config['agosto_']['format_neg'], "", "", "-", $this->field_config['agosto_']['symbol_fmt']) ; 
      }
      if ('' !== $this->septiembre_ || (!empty($format_fields) && isset($format_fields['septiembre_'])))
      {
          nmgp_Form_Num_Val($this->septiembre_, $this->field_config['septiembre_']['symbol_grp'], $this->field_config['septiembre_']['symbol_dec'], "2", "S", $this->field_config['septiembre_']['format_neg'], "", "", "-", $this->field_config['septiembre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->octubre_ || (!empty($format_fields) && isset($format_fields['octubre_'])))
      {
          nmgp_Form_Num_Val($this->octubre_, $this->field_config['octubre_']['symbol_grp'], $this->field_config['octubre_']['symbol_dec'], "2", "S", $this->field_config['octubre_']['format_neg'], "", "", "-", $this->field_config['octubre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->noviembre_ || (!empty($format_fields) && isset($format_fields['noviembre_'])))
      {
          nmgp_Form_Num_Val($this->noviembre_, $this->field_config['noviembre_']['symbol_grp'], $this->field_config['noviembre_']['symbol_dec'], "2", "S", $this->field_config['noviembre_']['format_neg'], "", "", "-", $this->field_config['noviembre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->diciembre_ || (!empty($format_fields) && isset($format_fields['diciembre_'])))
      {
          nmgp_Form_Num_Val($this->diciembre_, $this->field_config['diciembre_']['symbol_grp'], $this->field_config['diciembre_']['symbol_dec'], "2", "S", $this->field_config['diciembre_']['format_neg'], "", "", "-", $this->field_config['diciembre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_ || (!empty($format_fields) && isset($format_fields['id_'])))
      {
          nmgp_Form_Num_Val($this->id_, $this->field_config['id_']['symbol_grp'], $this->field_config['id_']['symbol_dec'], "0", "S", $this->field_config['id_']['format_neg'], "", "", "-", $this->field_config['id_']['symbol_fmt']) ; 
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
          $this->ajax_return_values_all_vert();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = form_comi_meta_venta_detalle_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['item_grupo_id_']) && $this->NM_ajax_changed['item_grupo_id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['item_grupo_id_'] = $this->item_grupo_id_;
                  }
                  if (isset($this->NM_ajax_changed['item_subgrupo_id_']) && $this->NM_ajax_changed['item_subgrupo_id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['item_subgrupo_id_'] = $this->item_subgrupo_id_;
                  }
                  if (isset($this->NM_ajax_changed['item_articulo_id_']) && $this->NM_ajax_changed['item_articulo_id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['item_articulo_id_'] = $this->item_articulo_id_;
                  }
                  if (isset($this->NM_ajax_changed['item_marca_id_']) && $this->NM_ajax_changed['item_marca_id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['item_marca_id_'] = $this->item_marca_id_;
                  }
                  if (isset($this->NM_ajax_changed['rango_id_']) && $this->NM_ajax_changed['rango_id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['rango_id_'] = $this->rango_id_;
                  }
                  if (isset($this->NM_ajax_changed['enero_']) && $this->NM_ajax_changed['enero_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['enero_'] = $this->enero_;
                  }
                  if (isset($this->NM_ajax_changed['febrero_']) && $this->NM_ajax_changed['febrero_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['febrero_'] = $this->febrero_;
                  }
                  if (isset($this->NM_ajax_changed['marzo_']) && $this->NM_ajax_changed['marzo_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['marzo_'] = $this->marzo_;
                  }
                  if (isset($this->NM_ajax_changed['abril_']) && $this->NM_ajax_changed['abril_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['abril_'] = $this->abril_;
                  }
                  if (isset($this->NM_ajax_changed['mayo_']) && $this->NM_ajax_changed['mayo_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['mayo_'] = $this->mayo_;
                  }
                  if (isset($this->NM_ajax_changed['junio_']) && $this->NM_ajax_changed['junio_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['junio_'] = $this->junio_;
                  }
                  if (isset($this->NM_ajax_changed['julio_']) && $this->NM_ajax_changed['julio_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['julio_'] = $this->julio_;
                  }
                  if (isset($this->NM_ajax_changed['agosto_']) && $this->NM_ajax_changed['agosto_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['agosto_'] = $this->agosto_;
                  }
                  if (isset($this->NM_ajax_changed['septiembre_']) && $this->NM_ajax_changed['septiembre_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['septiembre_'] = $this->septiembre_;
                  }
                  if (isset($this->NM_ajax_changed['octubre_']) && $this->NM_ajax_changed['octubre_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['octubre_'] = $this->octubre_;
                  }
                  if (isset($this->NM_ajax_changed['noviembre_']) && $this->NM_ajax_changed['noviembre_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['noviembre_'] = $this->noviembre_;
                  }
                  if (isset($this->NM_ajax_changed['diciembre_']) && $this->NM_ajax_changed['diciembre_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['diciembre_'] = $this->diciembre_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_form_comi_meta_venta_detalle[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_comi_meta_venta_detalle);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_comi_meta_venta_detalle as $sc_seq_vert => $aRecData)
          {
              $this->loadRecordState($sc_seq_vert);
              if ('navigate_form' == $this->NM_ajax_opcao) {
                  $this->NM_ajax_info['buttonDisplayVert'][] = array(
                      'seq'      => $sc_seq_vert,
                      'gridView' => true,
                      'delete'   => $this->nmgp_botoes['delete'],
                      'update'   => $this->nmgp_botoes['update'],
                  );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("item_grupo_id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['item_grupo_id_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
}
$aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string('') => str_replace('<', '&lt;',form_comi_meta_venta_detalle_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idgrupo, nombre  FROM grupo WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "'  ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"item_grupo_id_\"";
          if (isset($this->NM_ajax_info['select_html']['item_grupo_id_']) && !empty($this->NM_ajax_info['select_html']['item_grupo_id_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['item_grupo_id_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert]['valList'][$i] = form_comi_meta_venta_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['item_grupo_id_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("item_subgrupo_id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['item_subgrupo_id_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
}
$aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string('') => str_replace('<', '&lt;',form_comi_meta_venta_detalle_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "' ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"item_subgrupo_id_\"";
          if (isset($this->NM_ajax_info['select_html']['item_subgrupo_id_']) && !empty($this->NM_ajax_info['select_html']['item_subgrupo_id_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['item_subgrupo_id_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert]['valList'][$i] = form_comi_meta_venta_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("item_articulo_id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['item_articulo_id_']);
                  $this->item_articulo_id_ = $sTmpValue;
                  $this->nm_clear_val('item_articulo_id_');
                  $sTmpValue = $this->item_articulo_id_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->item_articulo_id_ = $aRecData['item_articulo_id_'];
   $this->nm_clear_val("item_articulo_id_");
   $aRecData['item_articulo_id_'] = $this->item_articulo_id_;

   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['linea_negocio_id'] . "') AND idarticulo = " . $aRecData['item_articulo_id_'] . " ORDER BY referencia_anter";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['item_articulo_id_'])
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
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['item_articulo_id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select2_ac',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['item_articulo_id_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['item_articulo_id_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['item_articulo_id_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['item_articulo_id_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_comi_meta_venta_detalle_pack_protect_string($aRecData['item_articulo_id_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("item_marca_id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['item_marca_id_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
}
$aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string('') => str_replace('<', '&lt;',form_comi_meta_venta_detalle_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"item_marca_id_\"";
          if (isset($this->NM_ajax_info['select_html']['item_marca_id_']) && !empty($this->NM_ajax_info['select_html']['item_marca_id_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['item_marca_id_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert]['valList'][$i] = form_comi_meta_venta_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['item_marca_id_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rango_id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['rango_id_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
}
$aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string('') => str_replace('<', '&lt;',form_comi_meta_venta_detalle_pack_protect_string('Elija un rango')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, id + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(id, ' - ', titulo)  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, id&' - '&titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, convert(char,id) + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, char(id)||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   else
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"rango_id_\"";
          if (isset($this->NM_ajax_info['select_html']['rango_id_']) && !empty($this->NM_ajax_info['select_html']['rango_id_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['rango_id_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert]['valList'][$i] = form_comi_meta_venta_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rango_id_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("enero_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['enero_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['enero_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("febrero_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['febrero_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['febrero_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("marzo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['marzo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['marzo_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("abril_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['abril_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['abril_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mayo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['mayo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['mayo_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("junio_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['junio_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['junio_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("julio_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['julio_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['julio_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("agosto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['agosto_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['agosto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("septiembre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['septiembre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['septiembre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("octubre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['octubre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['octubre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("noviembre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['noviembre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['noviembre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("diciembre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['diciembre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['diciembre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['upload_dir'][$fieldName][] = $newName;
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
  function nm_proc_onload_record($sc_seq_vert=0)
  {
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
          $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_item_articulo_id_ = $this->item_articulo_id_;
    $original_item_grupo_id_ = $this->item_grupo_id_;
    $original_item_marca_id_ = $this->item_marca_id_;
    $original_item_subgrupo_id_ = $this->item_subgrupo_id_;
}
if (!isset($this->sc_temp_item_comision)) {$this->sc_temp_item_comision = (isset($_SESSION['item_comision'])) ? $_SESSION['item_comision'] : "";}
  if ($this->sc_temp_item_comision == 1) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 2) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 3) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 4) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'on';
} else {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
}
if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_item_articulo_id_ != $this->item_articulo_id_ || (isset($bFlagRead_item_articulo_id_) && $bFlagRead_item_articulo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_articulo_id_);
        $this->NM_ajax_changed['item_articulo_id_'] = true;
    }
    if (($original_item_grupo_id_ != $this->item_grupo_id_ || (isset($bFlagRead_item_grupo_id_) && $bFlagRead_item_grupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_grupo_id_);
        $this->NM_ajax_changed['item_grupo_id_'] = true;
    }
    if (($original_item_marca_id_ != $this->item_marca_id_ || (isset($bFlagRead_item_marca_id_) && $bFlagRead_item_marca_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_marca_id_);
        $this->NM_ajax_changed['item_marca_id_'] = true;
    }
    if (($original_item_subgrupo_id_ != $this->item_subgrupo_id_ || (isset($bFlagRead_item_subgrupo_id_) && $bFlagRead_item_subgrupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_subgrupo_id_);
        $this->NM_ajax_changed['item_subgrupo_id_'] = true;
    }
}
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_item_articulo_id_ = $this->item_articulo_id_;
    $original_item_grupo_id_ = $this->item_grupo_id_;
    $original_item_marca_id_ = $this->item_marca_id_;
    $original_item_subgrupo_id_ = $this->item_subgrupo_id_;
}
if (!isset($this->sc_temp_item_comision)) {$this->sc_temp_item_comision = (isset($_SESSION['item_comision'])) ? $_SESSION['item_comision'] : "";}
  echo "<style>
.scFormLabelOddMult:hover {
	border-style: none !important;
}
</style>";

if ($this->sc_temp_item_comision == 1) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 2) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 3) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'on';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
} elseif ($this->sc_temp_item_comision == 4) {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "on"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'on';
} else {
	$this->nmgp_cmp_hidden["item_grupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_grupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_subgrupo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_subgrupo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_articulo_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_articulo_id_'] = 'off';
	$this->nmgp_cmp_hidden["item_marca_id_"] = "off"; $this->NM_ajax_info['fieldDisplay']['item_marca_id_'] = 'off';
}
if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_item_articulo_id_ != $this->item_articulo_id_ || (isset($bFlagRead_item_articulo_id_) && $bFlagRead_item_articulo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_articulo_id_);
        $this->NM_ajax_changed['item_articulo_id_'] = true;
    }
    if (($original_item_grupo_id_ != $this->item_grupo_id_ || (isset($bFlagRead_item_grupo_id_) && $bFlagRead_item_grupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_grupo_id_);
        $this->NM_ajax_changed['item_grupo_id_'] = true;
    }
    if (($original_item_marca_id_ != $this->item_marca_id_ || (isset($bFlagRead_item_marca_id_) && $bFlagRead_item_marca_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_marca_id_);
        $this->NM_ajax_changed['item_marca_id_'] = true;
    }
    if (($original_item_subgrupo_id_ != $this->item_subgrupo_id_ || (isset($bFlagRead_item_subgrupo_id_) && $bFlagRead_item_subgrupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_subgrupo_id_);
        $this->NM_ajax_changed['item_subgrupo_id_'] = true;
    }
}
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off'; 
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
      $this->enero_ = str_replace($sc_parm1, $sc_parm2, $this->enero_); 
      $this->febrero_ = str_replace($sc_parm1, $sc_parm2, $this->febrero_); 
      $this->marzo_ = str_replace($sc_parm1, $sc_parm2, $this->marzo_); 
      $this->abril_ = str_replace($sc_parm1, $sc_parm2, $this->abril_); 
      $this->mayo_ = str_replace($sc_parm1, $sc_parm2, $this->mayo_); 
      $this->junio_ = str_replace($sc_parm1, $sc_parm2, $this->junio_); 
      $this->julio_ = str_replace($sc_parm1, $sc_parm2, $this->julio_); 
      $this->agosto_ = str_replace($sc_parm1, $sc_parm2, $this->agosto_); 
      $this->septiembre_ = str_replace($sc_parm1, $sc_parm2, $this->septiembre_); 
      $this->octubre_ = str_replace($sc_parm1, $sc_parm2, $this->octubre_); 
      $this->noviembre_ = str_replace($sc_parm1, $sc_parm2, $this->noviembre_); 
      $this->diciembre_ = str_replace($sc_parm1, $sc_parm2, $this->diciembre_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->enero_ = "'" . $this->enero_ . "'";
      $this->febrero_ = "'" . $this->febrero_ . "'";
      $this->marzo_ = "'" . $this->marzo_ . "'";
      $this->abril_ = "'" . $this->abril_ . "'";
      $this->mayo_ = "'" . $this->mayo_ . "'";
      $this->junio_ = "'" . $this->junio_ . "'";
      $this->julio_ = "'" . $this->julio_ . "'";
      $this->agosto_ = "'" . $this->agosto_ . "'";
      $this->septiembre_ = "'" . $this->septiembre_ . "'";
      $this->octubre_ = "'" . $this->octubre_ . "'";
      $this->noviembre_ = "'" . $this->noviembre_ . "'";
      $this->diciembre_ = "'" . $this->diciembre_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->enero_ = str_replace("'", "", $this->enero_); 
      $this->febrero_ = str_replace("'", "", $this->febrero_); 
      $this->marzo_ = str_replace("'", "", $this->marzo_); 
      $this->abril_ = str_replace("'", "", $this->abril_); 
      $this->mayo_ = str_replace("'", "", $this->mayo_); 
      $this->junio_ = str_replace("'", "", $this->junio_); 
      $this->julio_ = str_replace("'", "", $this->julio_); 
      $this->agosto_ = str_replace("'", "", $this->agosto_); 
      $this->septiembre_ = str_replace("'", "", $this->septiembre_); 
      $this->octubre_ = str_replace("'", "", $this->octubre_); 
      $this->noviembre_ = str_replace("'", "", $this->noviembre_); 
      $this->diciembre_ = str_replace("'", "", $this->diciembre_); 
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
      global $sc_seq_vert,  $nm_form_submit, $teste_validade, $sc_where;
 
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
          $this->NM_gera_log_old($sc_seq_vert);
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
      $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_abril_ = $this->abril_;
    $original_agosto_ = $this->agosto_;
    $original_diciembre_ = $this->diciembre_;
    $original_enero_ = $this->enero_;
    $original_febrero_ = $this->febrero_;
    $original_item_articulo_id_ = $this->item_articulo_id_;
    $original_item_grupo_id_ = $this->item_grupo_id_;
    $original_item_marca_id_ = $this->item_marca_id_;
    $original_item_subgrupo_id_ = $this->item_subgrupo_id_;
    $original_julio_ = $this->julio_;
    $original_junio_ = $this->junio_;
    $original_marzo_ = $this->marzo_;
    $original_mayo_ = $this->mayo_;
    $original_noviembre_ = $this->noviembre_;
    $original_octubre_ = $this->octubre_;
    $original_rango_id_ = $this->rango_id_;
    $original_septiembre_ = $this->septiembre_;
}
if (!isset($this->sc_temp_item_comision)) {$this->sc_temp_item_comision = (isset($_SESSION['item_comision'])) ? $_SESSION['item_comision'] : "";}
   
      $nm_select = "SELECT tipo_comision FROM comi_rangos WHERE id = $this->rango_id_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo_rango = array();
     if ($this->rango_id_ != "")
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
                      $this->ds_tipo_rango[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo_rango = false;
          $this->ds_tipo_rango_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if (!$this->ds_tipo_rango[0][0]) {
	
	if ($this->validar_campos()) {
		$campos = $this->campos_requeridos();
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $campos;
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = $campos;
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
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

if ($this->sc_temp_item_comision == 1 && !$this->item_grupo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo grupo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo grupo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 2 && !$this->item_subgrupo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo subgrupo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo subgrupo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 3 && !$this->item_articulo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo artículo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo artículo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 4 && !$this->item_marca_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo marca es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo marca es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_abril_ != $this->abril_ || (isset($bFlagRead_abril_) && $bFlagRead_abril_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['valList'] = array($this->abril_);
        $this->NM_ajax_changed['abril_'] = true;
    }
    if (($original_agosto_ != $this->agosto_ || (isset($bFlagRead_agosto_) && $bFlagRead_agosto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['valList'] = array($this->agosto_);
        $this->NM_ajax_changed['agosto_'] = true;
    }
    if (($original_diciembre_ != $this->diciembre_ || (isset($bFlagRead_diciembre_) && $bFlagRead_diciembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['valList'] = array($this->diciembre_);
        $this->NM_ajax_changed['diciembre_'] = true;
    }
    if (($original_enero_ != $this->enero_ || (isset($bFlagRead_enero_) && $bFlagRead_enero_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['valList'] = array($this->enero_);
        $this->NM_ajax_changed['enero_'] = true;
    }
    if (($original_febrero_ != $this->febrero_ || (isset($bFlagRead_febrero_) && $bFlagRead_febrero_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['valList'] = array($this->febrero_);
        $this->NM_ajax_changed['febrero_'] = true;
    }
    if (($original_item_articulo_id_ != $this->item_articulo_id_ || (isset($bFlagRead_item_articulo_id_) && $bFlagRead_item_articulo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_articulo_id_);
        $this->NM_ajax_changed['item_articulo_id_'] = true;
    }
    if (($original_item_grupo_id_ != $this->item_grupo_id_ || (isset($bFlagRead_item_grupo_id_) && $bFlagRead_item_grupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_grupo_id_);
        $this->NM_ajax_changed['item_grupo_id_'] = true;
    }
    if (($original_item_marca_id_ != $this->item_marca_id_ || (isset($bFlagRead_item_marca_id_) && $bFlagRead_item_marca_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_marca_id_);
        $this->NM_ajax_changed['item_marca_id_'] = true;
    }
    if (($original_item_subgrupo_id_ != $this->item_subgrupo_id_ || (isset($bFlagRead_item_subgrupo_id_) && $bFlagRead_item_subgrupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_subgrupo_id_);
        $this->NM_ajax_changed['item_subgrupo_id_'] = true;
    }
    if (($original_julio_ != $this->julio_ || (isset($bFlagRead_julio_) && $bFlagRead_julio_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['valList'] = array($this->julio_);
        $this->NM_ajax_changed['julio_'] = true;
    }
    if (($original_junio_ != $this->junio_ || (isset($bFlagRead_junio_) && $bFlagRead_junio_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['valList'] = array($this->junio_);
        $this->NM_ajax_changed['junio_'] = true;
    }
    if (($original_marzo_ != $this->marzo_ || (isset($bFlagRead_marzo_) && $bFlagRead_marzo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['valList'] = array($this->marzo_);
        $this->NM_ajax_changed['marzo_'] = true;
    }
    if (($original_mayo_ != $this->mayo_ || (isset($bFlagRead_mayo_) && $bFlagRead_mayo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['valList'] = array($this->mayo_);
        $this->NM_ajax_changed['mayo_'] = true;
    }
    if (($original_noviembre_ != $this->noviembre_ || (isset($bFlagRead_noviembre_) && $bFlagRead_noviembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['valList'] = array($this->noviembre_);
        $this->NM_ajax_changed['noviembre_'] = true;
    }
    if (($original_octubre_ != $this->octubre_ || (isset($bFlagRead_octubre_) && $bFlagRead_octubre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['valList'] = array($this->octubre_);
        $this->NM_ajax_changed['octubre_'] = true;
    }
    if (($original_rango_id_ != $this->rango_id_ || (isset($bFlagRead_rango_id_) && $bFlagRead_rango_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['valList'] = array($this->rango_id_);
        $this->NM_ajax_changed['rango_id_'] = true;
    }
    if (($original_septiembre_ != $this->septiembre_ || (isset($bFlagRead_septiembre_) && $bFlagRead_septiembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['valList'] = array($this->septiembre_);
        $this->NM_ajax_changed['septiembre_'] = true;
    }
}
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_abril_ = $this->abril_;
    $original_agosto_ = $this->agosto_;
    $original_diciembre_ = $this->diciembre_;
    $original_enero_ = $this->enero_;
    $original_febrero_ = $this->febrero_;
    $original_item_articulo_id_ = $this->item_articulo_id_;
    $original_item_grupo_id_ = $this->item_grupo_id_;
    $original_item_marca_id_ = $this->item_marca_id_;
    $original_item_subgrupo_id_ = $this->item_subgrupo_id_;
    $original_julio_ = $this->julio_;
    $original_junio_ = $this->junio_;
    $original_marzo_ = $this->marzo_;
    $original_mayo_ = $this->mayo_;
    $original_noviembre_ = $this->noviembre_;
    $original_octubre_ = $this->octubre_;
    $original_rango_id_ = $this->rango_id_;
    $original_septiembre_ = $this->septiembre_;
}
if (!isset($this->sc_temp_item_comision)) {$this->sc_temp_item_comision = (isset($_SESSION['item_comision'])) ? $_SESSION['item_comision'] : "";}
   
      $nm_select = "SELECT tipo_comision FROM comi_rangos WHERE id = $this->rango_id_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo_rango = array();
     if ($this->rango_id_ != "")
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
                      $this->ds_tipo_rango[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo_rango = false;
          $this->ds_tipo_rango_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if (!$this->ds_tipo_rango[0][0]) {
	
	if ($this->validar_campos()) {
		$campos = $this->campos_requeridos();
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $campos;
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = $campos;
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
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

if ($this->sc_temp_item_comision == 1 && !$this->item_grupo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo grupo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo grupo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 2 && !$this->item_subgrupo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo subgrupo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo subgrupo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 3 && !$this->item_articulo_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo artículo es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo artículo es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
} elseif ($this->sc_temp_item_comision == 4 && !$this->item_marca_id_ ) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El campo marca es requerido.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_comi_meta_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El campo marca es requerido.";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
        form_comi_meta_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->sc_temp_item_comision)) { $_SESSION['item_comision'] = $this->sc_temp_item_comision;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_abril_ != $this->abril_ || (isset($bFlagRead_abril_) && $bFlagRead_abril_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['valList'] = array($this->abril_);
        $this->NM_ajax_changed['abril_'] = true;
    }
    if (($original_agosto_ != $this->agosto_ || (isset($bFlagRead_agosto_) && $bFlagRead_agosto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['valList'] = array($this->agosto_);
        $this->NM_ajax_changed['agosto_'] = true;
    }
    if (($original_diciembre_ != $this->diciembre_ || (isset($bFlagRead_diciembre_) && $bFlagRead_diciembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['valList'] = array($this->diciembre_);
        $this->NM_ajax_changed['diciembre_'] = true;
    }
    if (($original_enero_ != $this->enero_ || (isset($bFlagRead_enero_) && $bFlagRead_enero_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['valList'] = array($this->enero_);
        $this->NM_ajax_changed['enero_'] = true;
    }
    if (($original_febrero_ != $this->febrero_ || (isset($bFlagRead_febrero_) && $bFlagRead_febrero_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['valList'] = array($this->febrero_);
        $this->NM_ajax_changed['febrero_'] = true;
    }
    if (($original_item_articulo_id_ != $this->item_articulo_id_ || (isset($bFlagRead_item_articulo_id_) && $bFlagRead_item_articulo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_articulo_id_);
        $this->NM_ajax_changed['item_articulo_id_'] = true;
    }
    if (($original_item_grupo_id_ != $this->item_grupo_id_ || (isset($bFlagRead_item_grupo_id_) && $bFlagRead_item_grupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_grupo_id_);
        $this->NM_ajax_changed['item_grupo_id_'] = true;
    }
    if (($original_item_marca_id_ != $this->item_marca_id_ || (isset($bFlagRead_item_marca_id_) && $bFlagRead_item_marca_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_marca_id_);
        $this->NM_ajax_changed['item_marca_id_'] = true;
    }
    if (($original_item_subgrupo_id_ != $this->item_subgrupo_id_ || (isset($bFlagRead_item_subgrupo_id_) && $bFlagRead_item_subgrupo_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->item_subgrupo_id_);
        $this->NM_ajax_changed['item_subgrupo_id_'] = true;
    }
    if (($original_julio_ != $this->julio_ || (isset($bFlagRead_julio_) && $bFlagRead_julio_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['valList'] = array($this->julio_);
        $this->NM_ajax_changed['julio_'] = true;
    }
    if (($original_junio_ != $this->junio_ || (isset($bFlagRead_junio_) && $bFlagRead_junio_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['valList'] = array($this->junio_);
        $this->NM_ajax_changed['junio_'] = true;
    }
    if (($original_marzo_ != $this->marzo_ || (isset($bFlagRead_marzo_) && $bFlagRead_marzo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['valList'] = array($this->marzo_);
        $this->NM_ajax_changed['marzo_'] = true;
    }
    if (($original_mayo_ != $this->mayo_ || (isset($bFlagRead_mayo_) && $bFlagRead_mayo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['valList'] = array($this->mayo_);
        $this->NM_ajax_changed['mayo_'] = true;
    }
    if (($original_noviembre_ != $this->noviembre_ || (isset($bFlagRead_noviembre_) && $bFlagRead_noviembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['valList'] = array($this->noviembre_);
        $this->NM_ajax_changed['noviembre_'] = true;
    }
    if (($original_octubre_ != $this->octubre_ || (isset($bFlagRead_octubre_) && $bFlagRead_octubre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['valList'] = array($this->octubre_);
        $this->NM_ajax_changed['octubre_'] = true;
    }
    if (($original_rango_id_ != $this->rango_id_ || (isset($bFlagRead_rango_id_) && $bFlagRead_rango_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['valList'] = array($this->rango_id_);
        $this->NM_ajax_changed['rango_id_'] = true;
    }
    if (($original_septiembre_ != $this->septiembre_ || (isset($bFlagRead_septiembre_) && $bFlagRead_septiembre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['valList'] = array($this->septiembre_);
        $this->NM_ajax_changed['septiembre_'] = true;
    }
}
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      if ($this->nmgp_opcao == "alterar")
      {
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['item_grupo_id_'] == $this->item_grupo_id_ &&
              $this->nmgp_dados_select['item_subgrupo_id_'] == $this->item_subgrupo_id_ &&
              $this->nmgp_dados_select['item_articulo_id_'] == $this->item_articulo_id_ &&
              $this->nmgp_dados_select['item_marca_id_'] == $this->item_marca_id_ &&
              $this->nmgp_dados_select['rango_id_'] == $this->rango_id_ &&
              $this->nmgp_dados_select['enero_'] == $this->enero_ &&
              $this->nmgp_dados_select['febrero_'] == $this->febrero_ &&
              $this->nmgp_dados_select['marzo_'] == $this->marzo_ &&
              $this->nmgp_dados_select['abril_'] == $this->abril_ &&
              $this->nmgp_dados_select['mayo_'] == $this->mayo_ &&
              $this->nmgp_dados_select['junio_'] == $this->junio_ &&
              $this->nmgp_dados_select['julio_'] == $this->julio_ &&
              $this->nmgp_dados_select['agosto_'] == $this->agosto_ &&
              $this->nmgp_dados_select['septiembre_'] == $this->septiembre_ &&
              $this->nmgp_dados_select['octubre_'] == $this->octubre_ &&
              $this->nmgp_dados_select['noviembre_'] == $this->noviembre_ &&
              $this->nmgp_dados_select['diciembre_'] == $this->diciembre_ &&
              $this->nmgp_dados_select['id_'] == $this->id_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_grupo_id_'] = $this->item_grupo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_subgrupo_id_'] = $this->item_subgrupo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_articulo_id_'] = $this->item_articulo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_marca_id_'] = $this->item_marca_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['rango_id_'] = $this->rango_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['enero_'] = $this->enero_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['febrero_'] = $this->febrero_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['marzo_'] = $this->marzo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['abril_'] = $this->abril_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['mayo_'] = $this->mayo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['junio_'] = $this->junio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['julio_'] = $this->julio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['agosto_'] = $this->agosto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['septiembre_'] = $this->septiembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['octubre_'] = $this->octubre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['noviembre_'] = $this->noviembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['diciembre_'] = $this->diciembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
          }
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
      $NM_val_form['item_grupo_id_'] = $this->item_grupo_id_;
      $NM_val_form['item_subgrupo_id_'] = $this->item_subgrupo_id_;
      $NM_val_form['item_articulo_id_'] = $this->item_articulo_id_;
      $NM_val_form['item_marca_id_'] = $this->item_marca_id_;
      $NM_val_form['rango_id_'] = $this->rango_id_;
      $NM_val_form['enero_'] = $this->enero_;
      $NM_val_form['febrero_'] = $this->febrero_;
      $NM_val_form['marzo_'] = $this->marzo_;
      $NM_val_form['abril_'] = $this->abril_;
      $NM_val_form['mayo_'] = $this->mayo_;
      $NM_val_form['junio_'] = $this->junio_;
      $NM_val_form['julio_'] = $this->julio_;
      $NM_val_form['agosto_'] = $this->agosto_;
      $NM_val_form['septiembre_'] = $this->septiembre_;
      $NM_val_form['octubre_'] = $this->octubre_;
      $NM_val_form['noviembre_'] = $this->noviembre_;
      $NM_val_form['diciembre_'] = $this->diciembre_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['maestro_id_'] = $this->maestro_id_;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      if ($this->maestro_id_ === "" || is_null($this->maestro_id_))  
      { 
          $this->maestro_id_ = 0;
          $this->sc_force_zero[] = 'maestro_id_';
      } 
      if ($this->item_grupo_id_ === "" || is_null($this->item_grupo_id_))  
      { 
          $this->item_grupo_id_ = 0;
          $this->sc_force_zero[] = 'item_grupo_id_';
      } 
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->enero_ === "" || is_null($this->enero_))  
      { 
          $this->enero_ = 0;
          $this->sc_force_zero[] = 'enero_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->febrero_ === "" || is_null($this->febrero_))  
      { 
          $this->febrero_ = 0;
          $this->sc_force_zero[] = 'febrero_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->marzo_ === "" || is_null($this->marzo_))  
      { 
          $this->marzo_ = 0;
          $this->sc_force_zero[] = 'marzo_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->abril_ === "" || is_null($this->abril_))  
      { 
          $this->abril_ = 0;
          $this->sc_force_zero[] = 'abril_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->mayo_ === "" || is_null($this->mayo_))  
      { 
          $this->mayo_ = 0;
          $this->sc_force_zero[] = 'mayo_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->junio_ === "" || is_null($this->junio_))  
      { 
          $this->junio_ = 0;
          $this->sc_force_zero[] = 'junio_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->julio_ === "" || is_null($this->julio_))  
      { 
          $this->julio_ = 0;
          $this->sc_force_zero[] = 'julio_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->agosto_ === "" || is_null($this->agosto_))  
      { 
          $this->agosto_ = 0;
          $this->sc_force_zero[] = 'agosto_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->septiembre_ === "" || is_null($this->septiembre_))  
      { 
          $this->septiembre_ = 0;
          $this->sc_force_zero[] = 'septiembre_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->octubre_ === "" || is_null($this->octubre_))  
      { 
          $this->octubre_ = 0;
          $this->sc_force_zero[] = 'octubre_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->noviembre_ === "" || is_null($this->noviembre_))  
      { 
          $this->noviembre_ = 0;
          $this->sc_force_zero[] = 'noviembre_';
      } 
      }
      if ($this->nmgp_opcao == "alterar")
      {
      if ($this->diciembre_ === "" || is_null($this->diciembre_))  
      { 
          $this->diciembre_ = 0;
          $this->sc_force_zero[] = 'diciembre_';
      } 
      }
      if ($this->rango_id_ === "" || is_null($this->rango_id_))  
      { 
          $this->rango_id_ = 0;
          $this->sc_force_zero[] = 'rango_id_';
      } 
      if ($this->item_subgrupo_id_ === "" || is_null($this->item_subgrupo_id_))  
      { 
          $this->item_subgrupo_id_ = 0;
          $this->sc_force_zero[] = 'item_subgrupo_id_';
      } 
      if ($this->item_articulo_id_ === "" || is_null($this->item_articulo_id_))  
      { 
          $this->item_articulo_id_ = 0;
          $this->sc_force_zero[] = 'item_articulo_id_';
      } 
      if ($this->item_marca_id_ === "" || is_null($this->item_marca_id_))  
      { 
          $this->item_marca_id_ = 0;
          $this->sc_force_zero[] = 'item_marca_id_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
          if ($this->nmgp_opcao == "alterar") 
          {
          }
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_comi_meta_venta_detalle_pack_ajax_response();
              }
              exit; 
          }  
          $bUpdateOk = true;
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Campos_Mens_erro = $this->Ini->Nm_lang['lang_errm_nfnd']; 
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
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "item_grupo_id = $this->item_grupo_id_, enero = $this->enero_, febrero = $this->febrero_, marzo = $this->marzo_, abril = $this->abril_, mayo = $this->mayo_, junio = $this->junio_, julio = $this->julio_, agosto = $this->agosto_, septiembre = $this->septiembre_, octubre = $this->octubre_, noviembre = $this->noviembre_, diciembre = $this->diciembre_, rango_id = $this->rango_id_, item_subgrupo_id = $this->item_subgrupo_id_, item_articulo_id = $this->item_articulo_id_, item_marca_id = $this->item_marca_id_"; 
              } 
              if (isset($NM_val_form['maestro_id_']) && $NM_val_form['maestro_id_'] != $this->nmgp_dados_select['maestro_id_']) 
              { 
                  $SC_fields_update[] = "maestro_id = $this->maestro_id_"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id = $this->id_ ";  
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
                                  form_comi_meta_venta_detalle_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['item_grupo_id_'])) { $this->item_grupo_id_ = $NM_val_form['item_grupo_id_']; }
              elseif (isset($this->item_grupo_id_)) { $this->nm_limpa_alfa($this->item_grupo_id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['enero_'])) { $this->enero_ = $NM_val_form['enero_']; }
              elseif (isset($this->enero_)) { $this->nm_limpa_alfa($this->enero_); }
              if     (isset($NM_val_form) && isset($NM_val_form['febrero_'])) { $this->febrero_ = $NM_val_form['febrero_']; }
              elseif (isset($this->febrero_)) { $this->nm_limpa_alfa($this->febrero_); }
              if     (isset($NM_val_form) && isset($NM_val_form['marzo_'])) { $this->marzo_ = $NM_val_form['marzo_']; }
              elseif (isset($this->marzo_)) { $this->nm_limpa_alfa($this->marzo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['abril_'])) { $this->abril_ = $NM_val_form['abril_']; }
              elseif (isset($this->abril_)) { $this->nm_limpa_alfa($this->abril_); }
              if     (isset($NM_val_form) && isset($NM_val_form['mayo_'])) { $this->mayo_ = $NM_val_form['mayo_']; }
              elseif (isset($this->mayo_)) { $this->nm_limpa_alfa($this->mayo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['junio_'])) { $this->junio_ = $NM_val_form['junio_']; }
              elseif (isset($this->junio_)) { $this->nm_limpa_alfa($this->junio_); }
              if     (isset($NM_val_form) && isset($NM_val_form['julio_'])) { $this->julio_ = $NM_val_form['julio_']; }
              elseif (isset($this->julio_)) { $this->nm_limpa_alfa($this->julio_); }
              if     (isset($NM_val_form) && isset($NM_val_form['agosto_'])) { $this->agosto_ = $NM_val_form['agosto_']; }
              elseif (isset($this->agosto_)) { $this->nm_limpa_alfa($this->agosto_); }
              if     (isset($NM_val_form) && isset($NM_val_form['septiembre_'])) { $this->septiembre_ = $NM_val_form['septiembre_']; }
              elseif (isset($this->septiembre_)) { $this->nm_limpa_alfa($this->septiembre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['octubre_'])) { $this->octubre_ = $NM_val_form['octubre_']; }
              elseif (isset($this->octubre_)) { $this->nm_limpa_alfa($this->octubre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['noviembre_'])) { $this->noviembre_ = $NM_val_form['noviembre_']; }
              elseif (isset($this->noviembre_)) { $this->nm_limpa_alfa($this->noviembre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['diciembre_'])) { $this->diciembre_ = $NM_val_form['diciembre_']; }
              elseif (isset($this->diciembre_)) { $this->nm_limpa_alfa($this->diciembre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['rango_id_'])) { $this->rango_id_ = $NM_val_form['rango_id_']; }
              elseif (isset($this->rango_id_)) { $this->nm_limpa_alfa($this->rango_id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['item_subgrupo_id_'])) { $this->item_subgrupo_id_ = $NM_val_form['item_subgrupo_id_']; }
              elseif (isset($this->item_subgrupo_id_)) { $this->nm_limpa_alfa($this->item_subgrupo_id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['item_articulo_id_'])) { $this->item_articulo_id_ = $NM_val_form['item_articulo_id_']; }
              elseif (isset($this->item_articulo_id_)) { $this->nm_limpa_alfa($this->item_articulo_id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['item_marca_id_'])) { $this->item_marca_id_ = $NM_val_form['item_marca_id_']; }
              elseif (isset($this->item_marca_id_)) { $this->nm_limpa_alfa($this->item_marca_id_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('item_grupo_id_', 'item_subgrupo_id_', 'item_articulo_id_', 'item_marca_id_', 'rango_id_', 'enero_', 'febrero_', 'marzo_', 'abril_', 'mayo_', 'junio_', 'julio_', 'agosto_', 'septiembre_', 'octubre_', 'noviembre_', 'diciembre_', 'id_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['item_grupo_id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['item_subgrupo_id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['item_articulo_id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['item_marca_id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['rango_id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['enero_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['febrero_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['marzo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['abril_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['mayo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['junio_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['julio_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['agosto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['septiembre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['octubre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['noviembre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['diciembre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['decimal_db'] == ",") 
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
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES ($this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
              }
              else
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->enero_ != "")
                  { 
                       $compl_insert     .= ", enero";
                       $compl_insert_val .= ", $this->enero_";
                  } 
                  if ($this->febrero_ != "")
                  { 
                       $compl_insert     .= ", febrero";
                       $compl_insert_val .= ", $this->febrero_";
                  } 
                  if ($this->marzo_ != "")
                  { 
                       $compl_insert     .= ", marzo";
                       $compl_insert_val .= ", $this->marzo_";
                  } 
                  if ($this->abril_ != "")
                  { 
                       $compl_insert     .= ", abril";
                       $compl_insert_val .= ", $this->abril_";
                  } 
                  if ($this->mayo_ != "")
                  { 
                       $compl_insert     .= ", mayo";
                       $compl_insert_val .= ", $this->mayo_";
                  } 
                  if ($this->junio_ != "")
                  { 
                       $compl_insert     .= ", junio";
                       $compl_insert_val .= ", $this->junio_";
                  } 
                  if ($this->julio_ != "")
                  { 
                       $compl_insert     .= ", julio";
                       $compl_insert_val .= ", $this->julio_";
                  } 
                  if ($this->agosto_ != "")
                  { 
                       $compl_insert     .= ", agosto";
                       $compl_insert_val .= ", $this->agosto_";
                  } 
                  if ($this->septiembre_ != "")
                  { 
                       $compl_insert     .= ", septiembre";
                       $compl_insert_val .= ", $this->septiembre_";
                  } 
                  if ($this->octubre_ != "")
                  { 
                       $compl_insert     .= ", octubre";
                       $compl_insert_val .= ", $this->octubre_";
                  } 
                  if ($this->noviembre_ != "")
                  { 
                       $compl_insert     .= ", noviembre";
                       $compl_insert_val .= ", $this->noviembre_";
                  } 
                  if ($this->diciembre_ != "")
                  { 
                       $compl_insert     .= ", diciembre";
                       $compl_insert_val .= ", $this->diciembre_";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "maestro_id, item_grupo_id, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id $compl_insert) VALUES (" . $NM_seq_auto . "$this->maestro_id_, $this->item_grupo_id_, $this->rango_id_, $this->item_subgrupo_id_, $this->item_articulo_id_, $this->item_marca_id_ $compl_insert_val)"; 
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
                              form_comi_meta_venta_detalle_pack_ajax_response();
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
                          form_comi_meta_venta_detalle_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_ =  $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_I_E']++; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_grupo_id_'] = $this->item_grupo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_subgrupo_id_'] = $this->item_subgrupo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_articulo_id_'] = $this->item_articulo_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['item_marca_id_'] = $this->item_marca_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['rango_id_'] = $this->rango_id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['enero_'] = $this->enero_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['febrero_'] = $this->febrero_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['marzo_'] = $this->marzo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['abril_'] = $this->abril_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['mayo_'] = $this->mayo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['junio_'] = $this->junio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['julio_'] = $this->julio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['agosto_'] = $this->agosto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['septiembre_'] = $this->septiembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['octubre_'] = $this->octubre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['noviembre_'] = $this->noviembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['diciembre_'] = $this->diciembre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
              if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if (isset($this->item_grupo_id_)) { $this->nm_limpa_alfa($this->item_grupo_id_); }
              if (isset($this->enero_)) { $this->nm_limpa_alfa($this->enero_); }
              if (isset($this->febrero_)) { $this->nm_limpa_alfa($this->febrero_); }
              if (isset($this->marzo_)) { $this->nm_limpa_alfa($this->marzo_); }
              if (isset($this->abril_)) { $this->nm_limpa_alfa($this->abril_); }
              if (isset($this->mayo_)) { $this->nm_limpa_alfa($this->mayo_); }
              if (isset($this->junio_)) { $this->nm_limpa_alfa($this->junio_); }
              if (isset($this->julio_)) { $this->nm_limpa_alfa($this->julio_); }
              if (isset($this->agosto_)) { $this->nm_limpa_alfa($this->agosto_); }
              if (isset($this->septiembre_)) { $this->nm_limpa_alfa($this->septiembre_); }
              if (isset($this->octubre_)) { $this->nm_limpa_alfa($this->octubre_); }
              if (isset($this->noviembre_)) { $this->nm_limpa_alfa($this->noviembre_); }
              if (isset($this->diciembre_)) { $this->nm_limpa_alfa($this->diciembre_); }
              if (isset($this->rango_id_)) { $this->nm_limpa_alfa($this->rango_id_); }
              if (isset($this->item_subgrupo_id_)) { $this->nm_limpa_alfa($this->item_subgrupo_id_); }
              if (isset($this->item_articulo_id_)) { $this->nm_limpa_alfa($this->item_articulo_id_); }
              if (isset($this->item_marca_id_)) { $this->nm_limpa_alfa($this->item_marca_id_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idgrupo, nombre  FROM grupo WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "'  ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($this->item_grupo_id_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_item_grupo_id_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->item_grupo_id_)));
                  $this->NM_ajax_info['fldList']['item_grupo_id_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_item_grupo_id_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_grupo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_grupo_id_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_grupo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_grupo_id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "' ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($this->item_subgrupo_id_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_item_subgrupo_id_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->item_subgrupo_id_)));
                  $this->NM_ajax_info['fldList']['item_subgrupo_id_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_item_subgrupo_id_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_subgrupo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_subgrupo_id_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_subgrupo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_subgrupo_id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['item_articulo_id_'] = $this->item_articulo_id_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->item_articulo_id_ = $aRecData['item_articulo_id_'];
   $this->nm_clear_val("item_articulo_id_");
   $aRecData['item_articulo_id_'] = $this->item_articulo_id_;

   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['linea_negocio_id'] . "') AND idarticulo = " . $aRecData['item_articulo_id_'] . " ORDER BY referencia_anter";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['item_articulo_id_'])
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
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'][] = $rs->fields[0];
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
          $val_output = "";
          foreach ($aLookup as $iLookup => $aLookupDados)
          {
              $SV_cmp = $this->item_articulo_id_;
              $this->nm_clear_val("item_articulo_id_");
              if (isset($aLookupDados[$this->item_articulo_id_]))
              {
                  $val_output = $aLookupDados[$this->item_articulo_id_];
              }
              $this->item_articulo_id_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['item_articulo_id__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_item_articulo_id_ = $val_output;

                  $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->item_articulo_id_)));
                  $this->NM_ajax_info['fldList']['item_articulo_id_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_item_articulo_id_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_articulo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_articulo_id_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_articulo_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_articulo_id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($this->item_marca_id_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_item_marca_id_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->item_marca_id_)));
                  $this->NM_ajax_info['fldList']['item_marca_id_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_item_marca_id_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_marca_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_marca_id_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['item_marca_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['item_marca_id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, id + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(id, ' - ', titulo)  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, id&' - '&titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, convert(char,id) + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, char(id)||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   else
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_comi_meta_venta_detalle_pack_protect_string(NM_charset_to_utf8($this->rango_id_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_rango_id_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->rango_id_)));
                  $this->NM_ajax_info['fldList']['rango_id_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_rango_id_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['rango_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['rango_id_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['rango_id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['rango_id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->enero_)));
                  $this->NM_ajax_info['fldList']['enero_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_enero_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['enero_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['enero_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['enero_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['enero_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->febrero_)));
                  $this->NM_ajax_info['fldList']['febrero_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_febrero_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['febrero_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['febrero_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['febrero_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['febrero_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->marzo_)));
                  $this->NM_ajax_info['fldList']['marzo_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_marzo_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['marzo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['marzo_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['marzo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['marzo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->abril_)));
                  $this->NM_ajax_info['fldList']['abril_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_abril_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['abril_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['abril_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['abril_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['abril_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->mayo_)));
                  $this->NM_ajax_info['fldList']['mayo_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_mayo_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mayo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mayo_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mayo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mayo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->junio_)));
                  $this->NM_ajax_info['fldList']['junio_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_junio_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['junio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['junio_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['junio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['junio_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->julio_)));
                  $this->NM_ajax_info['fldList']['julio_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_julio_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['julio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['julio_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['julio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['julio_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->agosto_)));
                  $this->NM_ajax_info['fldList']['agosto_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_agosto_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['agosto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['agosto_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['agosto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['agosto_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->septiembre_)));
                  $this->NM_ajax_info['fldList']['septiembre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_septiembre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['septiembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['septiembre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['septiembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['septiembre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->octubre_)));
                  $this->NM_ajax_info['fldList']['octubre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_octubre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['octubre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['octubre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['octubre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['octubre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->noviembre_)));
                  $this->NM_ajax_info['fldList']['noviembre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_noviembre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['noviembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['noviembre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['noviembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['noviembre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->diciembre_)));
                  $this->NM_ajax_info['fldList']['diciembre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_diciembre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['diciembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['diciembre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['diciembre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['diciembre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_id_ = $this->id_;
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_)));
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_ = substr($this->Db->qstr($this->id_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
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
              $this->Campos_Mens_erro = $this->Ini->Nm_lang['lang_errm_dele_nfnd']; 
              $this->nmgp_opcao = "nada"; 
              $this->sc_evento = 'delete';
          } 
          else 
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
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
                          form_comi_meta_venta_detalle_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_I_E']--; 
              $this->sc_teve_excl = true; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['parms'] = "id_?#?$this->id_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_ = null === $this->id_ ? null : substr($this->Db->qstr($this->id_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_comi_meta_venta_detalle']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_qtd_reg'];
      }
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_comi_meta_venta_detalle = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'] . ")";
          }
      }
      $sc_where = "";
      if ('' != $sc_where_filter)
      {
          $sc_where = (isset($sc_where) && '' != $sc_where) ? $sc_where . ' and (' . $sc_where_filter . ')' : ' where ' . $sc_where_filter;
      }
      if (((isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao) || (isset($this->NM_btn_navega) && 'N' == $this->NM_btn_navega)) && !$this->has_where_params && 'novo' != $this->nmgp_opcao)
      {
          $aNewWhereCond = array();
          if (null != $this->id_)
          {
              $aNewWhereCond[] = "id = " . $this->id_;
          }
          if (!$this->NM_ajax_flag)
          {
              $this->NM_btn_navega = "S";
          }
          elseif (!empty($aNewWhereCond))
          {
              if ('' == $sc_where)
              {
                  $sc_where = " where (";
              }
              else
              {
                  $sc_where .= " and (";
              }
              $sc_where .= implode(" and ", $aNewWhereCond) . ")";
          }
      }
      if ('total' != $this->form_paginacao)
      {
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_comi_meta_venta_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total'] = $qt_geral_reg_form_comi_meta_venta_detalle;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id < $this->id_ "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              else  
              {
                  $Key_Where = "id < $this->id_ "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_comi_meta_venta_detalle = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_comi_meta_venta_detalle) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] > $qt_geral_reg_form_comi_meta_venta_detalle)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = $qt_geral_reg_form_comi_meta_venta_detalle - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = ($qt_geral_reg_form_comi_meta_venta_detalle + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $sc_order_by  = "";
      $sc_order_by = "id";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, maestro_id, item_grupo_id, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, maestro_id, item_grupo_id, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, maestro_id, item_grupo_id, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, maestro_id, item_grupo_id, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, maestro_id, item_grupo_id, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, rango_id, item_subgrupo_id, item_articulo_id, item_marca_id from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      if ($this->nmgp_opcao != "novo") 
      { 
      if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
      {
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
          $rs = $this->Db->Execute($nmgp_select) ;
      }
      elseif ('total' == $this->form_paginacao)
      {
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rs = $this->Db->Execute($nmgp_select) ; 
      }
      else
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start']) ;  
                  } 
              } 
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
              $this->nm_flag_saida_novo = "S"; 
              $this->nmgp_opcao = "novo"; 
              $this->sc_evento  = "novo"; 
              if ($this->aba_iframe)
              {
                  $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on")
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter'] = true;
              }
          }
          else
          {
              $sc_seq_vert = 1; 
          }
          if ('total' == $this->form_paginacao)
          {
              $bPagTest = true;
              $this->sc_max_reg = 0;
          }
          else
          {
              $bPagTest = $sc_seq_vert <= $this->sc_max_reg;
          }
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
          }
          while (!$rs->EOF && $bPagTest)
          { 
              if ('total' == $this->form_paginacao)
              {
                  $this->sc_max_reg++;
              }
              if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
              {
                  $guard_seq_vert = $sc_seq_vert;
                  $sc_seq_vert    = $this->nmgp_refresh_row;
              }
              if ('total' != $this->form_paginacao)
              {
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->maestro_id_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['maestro_id_'] = $this->maestro_id_;
              $this->item_grupo_id_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['item_grupo_id_'] = $this->item_grupo_id_;
              $this->enero_ = $rs->fields[3] ; 
              $this->nmgp_dados_select['enero_'] = $this->enero_;
              $this->febrero_ = $rs->fields[4] ; 
              $this->nmgp_dados_select['febrero_'] = $this->febrero_;
              $this->marzo_ = $rs->fields[5] ; 
              $this->nmgp_dados_select['marzo_'] = $this->marzo_;
              $this->abril_ = $rs->fields[6] ; 
              $this->nmgp_dados_select['abril_'] = $this->abril_;
              $this->mayo_ = $rs->fields[7] ; 
              $this->nmgp_dados_select['mayo_'] = $this->mayo_;
              $this->junio_ = $rs->fields[8] ; 
              $this->nmgp_dados_select['junio_'] = $this->junio_;
              $this->julio_ = $rs->fields[9] ; 
              $this->nmgp_dados_select['julio_'] = $this->julio_;
              $this->agosto_ = $rs->fields[10] ; 
              $this->nmgp_dados_select['agosto_'] = $this->agosto_;
              $this->septiembre_ = $rs->fields[11] ; 
              $this->nmgp_dados_select['septiembre_'] = $this->septiembre_;
              $this->octubre_ = $rs->fields[12] ; 
              $this->nmgp_dados_select['octubre_'] = $this->octubre_;
              $this->noviembre_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['noviembre_'] = $this->noviembre_;
              $this->diciembre_ = $rs->fields[14] ; 
              $this->nmgp_dados_select['diciembre_'] = $this->diciembre_;
              $this->rango_id_ = $rs->fields[15] ; 
              $this->nmgp_dados_select['rango_id_'] = $this->rango_id_;
              $this->item_subgrupo_id_ = $rs->fields[16] ; 
              $this->nmgp_dados_select['item_subgrupo_id_'] = $this->item_subgrupo_id_;
              $this->item_articulo_id_ = $rs->fields[17] ; 
              $this->nmgp_dados_select['item_articulo_id_'] = $this->item_articulo_id_;
              $this->item_marca_id_ = $rs->fields[18] ; 
              $this->nmgp_dados_select['item_marca_id_'] = $this->item_marca_id_;
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->maestro_id_ = (string)$this->maestro_id_; 
              $this->item_grupo_id_ = (string)$this->item_grupo_id_; 
              $this->enero_ = (string)$this->enero_; 
              $this->febrero_ = (string)$this->febrero_; 
              $this->marzo_ = (string)$this->marzo_; 
              $this->abril_ = (string)$this->abril_; 
              $this->mayo_ = (string)$this->mayo_; 
              $this->junio_ = (string)$this->junio_; 
              $this->julio_ = (string)$this->julio_; 
              $this->agosto_ = (string)$this->agosto_; 
              $this->septiembre_ = (string)$this->septiembre_; 
              $this->octubre_ = (string)$this->octubre_; 
              $this->noviembre_ = (string)$this->noviembre_; 
              $this->diciembre_ = (string)$this->diciembre_; 
              $this->rango_id_ = (string)$this->rango_id_; 
              $this->item_subgrupo_id_ = (string)$this->item_subgrupo_id_; 
              $this->item_articulo_id_ = (string)$this->item_articulo_id_; 
              $this->item_marca_id_ = (string)$this->item_marca_id_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_grupo_id_'] =  $this->item_grupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_subgrupo_id_'] =  $this->item_subgrupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_articulo_id_'] =  $this->item_articulo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_marca_id_'] =  $this->item_marca_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['rango_id_'] =  $this->rango_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['enero_'] =  $this->enero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['febrero_'] =  $this->febrero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['marzo_'] =  $this->marzo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['abril_'] =  $this->abril_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['mayo_'] =  $this->mayo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['junio_'] =  $this->junio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['julio_'] =  $this->julio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['agosto_'] =  $this->agosto_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['septiembre_'] =  $this->septiembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['octubre_'] =  $this->octubre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['noviembre_'] =  $this->noviembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['diciembre_'] =  $this->diciembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['maestro_id_'] =  $this->maestro_id_; 
              $sc_seq_vert++; 
              $rs->MoveNext() ; 
              if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
              {
                  $sc_seq_vert = $guard_seq_vert;
              }
              if ('total' != $this->form_paginacao)
              {
                  $bPagTest = $sc_seq_vert <= $this->sc_max_reg;
              }
          } 
          ksort ($this->form_vert_form_comi_meta_venta_detalle); 
          $rs->Close(); 
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['reg_start'] < (($qt_geral_reg_form_comi_meta_venta_detalle + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opcao'] = '';
          }
      } 
      if ($this->nmgp_opcao == "novo") 
      { 
          $sc_seq_vert = 1; 
          $sc_check_incl = array(); 
          if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao) 
          { 
              $sc_seq_vert = $this->sc_seq_vert; 
              $this->sc_evento = "novo"; 
              $this->sc_max_reg_incl = $this->sc_seq_vert; 
          } 
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_multi']) 
          { 
          } 
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_ = "";  
              $this->item_grupo_id_ = "";  
              $this->enero_ = "";  
              $this->febrero_ = "";  
              $this->marzo_ = "";  
              $this->abril_ = "";  
              $this->mayo_ = "";  
              $this->junio_ = "";  
              $this->julio_ = "";  
              $this->agosto_ = "";  
              $this->septiembre_ = "";  
              $this->octubre_ = "";  
              $this->noviembre_ = "";  
              $this->diciembre_ = "";  
              $this->rango_id_ = "";  
              $this->item_subgrupo_id_ = "";  
              $this->item_articulo_id_ = "";  
              $this->item_marca_id_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
                  {
                      if (isset($this->sc_conv_var[$sFKName]))
                      {
                          $sFKName = $this->sc_conv_var[$sFKName];
                      }
                      eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
                  }
              }
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_grupo_id_'] =  $this->item_grupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_subgrupo_id_'] =  $this->item_subgrupo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_articulo_id_'] =  $this->item_articulo_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_marca_id_'] =  $this->item_marca_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['rango_id_'] =  $this->rango_id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['enero_'] =  $this->enero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['febrero_'] =  $this->febrero_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['marzo_'] =  $this->marzo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['abril_'] =  $this->abril_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['mayo_'] =  $this->mayo_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['junio_'] =  $this->junio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['julio_'] =  $this->julio_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['agosto_'] =  $this->agosto_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['septiembre_'] =  $this->septiembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['octubre_'] =  $this->octubre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['noviembre_'] =  $this->noviembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['diciembre_'] =  $this->diciembre_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['maestro_id_'] =  $this->maestro_id_; 
              $sc_seq_vert++; 
          } 
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
          }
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
       $this->SC_log_arr['keys']['id'] =  $this->id_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['maestro_id']['0'] =  $nmgp_dados_select['maestro_id_'];
           $this->SC_log_arr['fields']['item_grupo_id']['0'] =  $nmgp_dados_select['item_grupo_id_'];
           $this->SC_log_arr['fields']['enero']['0'] =  $nmgp_dados_select['enero_'];
           $this->SC_log_arr['fields']['febrero']['0'] =  $nmgp_dados_select['febrero_'];
           $this->SC_log_arr['fields']['marzo']['0'] =  $nmgp_dados_select['marzo_'];
           $this->SC_log_arr['fields']['abril']['0'] =  $nmgp_dados_select['abril_'];
           $this->SC_log_arr['fields']['mayo']['0'] =  $nmgp_dados_select['mayo_'];
           $this->SC_log_arr['fields']['junio']['0'] =  $nmgp_dados_select['junio_'];
           $this->SC_log_arr['fields']['julio']['0'] =  $nmgp_dados_select['julio_'];
           $this->SC_log_arr['fields']['agosto']['0'] =  $nmgp_dados_select['agosto_'];
           $this->SC_log_arr['fields']['septiembre']['0'] =  $nmgp_dados_select['septiembre_'];
           $this->SC_log_arr['fields']['octubre']['0'] =  $nmgp_dados_select['octubre_'];
           $this->SC_log_arr['fields']['noviembre']['0'] =  $nmgp_dados_select['noviembre_'];
           $this->SC_log_arr['fields']['diciembre']['0'] =  $nmgp_dados_select['diciembre_'];
           $this->SC_log_arr['fields']['rango_id']['0'] =  $nmgp_dados_select['rango_id_'];
           $this->SC_log_arr['fields']['item_subgrupo_id']['0'] =  $nmgp_dados_select['item_subgrupo_id_'];
           $this->SC_log_arr['fields']['item_articulo_id']['0'] =  $nmgp_dados_select['item_articulo_id_'];
           $this->SC_log_arr['fields']['item_marca_id']['0'] =  $nmgp_dados_select['item_marca_id_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['maestro_id']['1'] =  $this->maestro_id_;
       $this->SC_log_arr['fields']['item_grupo_id']['1'] =  $this->item_grupo_id_;
       $this->SC_log_arr['fields']['enero']['1'] =  $this->enero_;
       $this->SC_log_arr['fields']['febrero']['1'] =  $this->febrero_;
       $this->SC_log_arr['fields']['marzo']['1'] =  $this->marzo_;
       $this->SC_log_arr['fields']['abril']['1'] =  $this->abril_;
       $this->SC_log_arr['fields']['mayo']['1'] =  $this->mayo_;
       $this->SC_log_arr['fields']['junio']['1'] =  $this->junio_;
       $this->SC_log_arr['fields']['julio']['1'] =  $this->julio_;
       $this->SC_log_arr['fields']['agosto']['1'] =  $this->agosto_;
       $this->SC_log_arr['fields']['septiembre']['1'] =  $this->septiembre_;
       $this->SC_log_arr['fields']['octubre']['1'] =  $this->octubre_;
       $this->SC_log_arr['fields']['noviembre']['1'] =  $this->noviembre_;
       $this->SC_log_arr['fields']['diciembre']['1'] =  $this->diciembre_;
       $this->SC_log_arr['fields']['rango_id']['1'] =  $this->rango_id_;
       $this->SC_log_arr['fields']['item_subgrupo_id']['1'] =  $this->item_subgrupo_id_;
       $this->SC_log_arr['fields']['item_articulo_id']['1'] =  $this->item_articulo_id_;
       $this->SC_log_arr['fields']['item_marca_id']['1'] =  $this->item_marca_id_;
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
       $Log_labels['maestro_id'] =  "Maestro Id";
       $Log_labels['item_grupo_id'] =  "Grupos";
       $Log_labels['enero'] =  "Enero";
       $Log_labels['febrero'] =  "Febrero";
       $Log_labels['marzo'] =  "Marzo";
       $Log_labels['abril'] =  "Abril";
       $Log_labels['mayo'] =  "Mayo";
       $Log_labels['junio'] =  "Junio";
       $Log_labels['julio'] =  "Julio";
       $Log_labels['agosto'] =  "Agosto";
       $Log_labels['septiembre'] =  "Septiembre";
       $Log_labels['octubre'] =  "Octubre";
       $Log_labels['noviembre'] =  "Noviembre";
       $Log_labels['diciembre'] =  "Diciembre";
       $Log_labels['rango_id'] =  "Rango";
       $Log_labels['item_subgrupo_id'] =  "Subgrupos";
       $Log_labels['item_articulo_id'] =  "Artículos";
       $Log_labels['item_marca_id'] =  "Marca";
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
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function campos_requeridos()
{
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
  
$campos = "";
	
if ($this->enero_  == '') { $campos .= "El campo <strong>Enero</strong> es requerido<br>"; }
if ($this->febrero_  == '') { $campos .= "El campo <strong>Febrero</strong> es requerido<br>"; }
if ($this->marzo_  == '') { $campos .= "El campo <strong>Marzo</strong> es requerido<br>"; }
if ($this->abril_  == '') { $campos .= "El campo <strong>Abril</strong> es requerido<br>"; }
if ($this->mayo_  == '') { $campos .= "El campo <strong>Mayo</strong> es requerido<br>"; }
if ($this->junio_  == '') { $campos .= "El campo <strong>Junio</strong> es requerido<br>"; }
if ($this->julio_  == '') { $campos .= "El campo <strong>Julio</strong> es requerido<br>"; }
if ($this->agosto_  == '') { $campos .= "El campo <strong>Agosto</strong> es requerido<br>"; }
if ($this->septiembre_  == '') { $campos .= "El campo <strong>Septiembre</strong> es requerido<br>"; }
if ($this->octubre_  == '') { $campos .= "El campo <strong>Octubre</strong> es requerido<br>"; }
if ($this->noviembre_  == '') { $campos .= "El campo <strong>Noviembre</strong> es requerido<br>"; }
if ($this->diciembre_  == '') { $campos .= "El campo <strong>Diciembre</strong> es requerido<br>"; }

return $campos;

$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
}
function validar_campos()
{
$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'on';
  
if (
	$this->enero_  == '' || 
	$this->febrero_  == '' || 
	$this->marzo_  == '' || 
	$this->abril_  == '' || 
	$this->mayo_  == '' || 
	$this->junio_  == '' || 
	$this->julio_  == '' || 
	$this->agosto_  == '' || 
	$this->septiembre_  == '' || 
	$this->octubre_  == '' || 
	$this->noviembre_  == '' || 
	$this->diciembre_  == ''
) {
	return true;
} else {
	return false;
}

$_SESSION['scriptcase']['form_comi_meta_venta_detalle']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_comi_meta_venta_detalle_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
   if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao)
   {
        $this->Form_Corpo(true);
   }
   elseif ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
   {
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['table_refresh'] = true;
        $this->Form_Table(true);
        $this->Form_Corpo(false, true);
   }
   else
   {
        $this->Form_Init();
        $this->Form_Table();
        $this->Form_Corpo();
        $this->Form_Fim();
   }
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_", "maestro_id_", "item_id", "enero_", "febrero_", "marzo_", "abril_", "mayo_", "junio_", "julio_", "agosto_", "septiembre_", "octubre_", "noviembre_", "diciembre_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['csrf_token'];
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

   function Form_lookup_item_grupo_id_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idgrupo, nombre  FROM grupo WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "'  ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = $rs->fields[0];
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
   function Form_lookup_item_subgrupo_id_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "' ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = $rs->fields[0];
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
   function Form_lookup_item_marca_id_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = $rs->fields[0];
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
   function Form_lookup_rango_id_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, id + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(id, ' - ', titulo)  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, id&' - '&titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, convert(char,id) + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, char(id)||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   else
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_comi_meta_venta_detalle_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "maestro_id", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "enero", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "febrero", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "marzo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "abril", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "mayo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "junio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "julio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "agosto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "septiembre", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "octubre", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "noviembre", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "diciembre", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_comi_meta_venta_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['total'] = $qt_geral_reg_form_comi_meta_venta_detalle;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_comi_meta_venta_detalle_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_comi_meta_venta_detalle_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "maestro_id";$nm_numeric[] = "item_grupo_id";$nm_numeric[] = "enero";$nm_numeric[] = "febrero";$nm_numeric[] = "marzo";$nm_numeric[] = "abril";$nm_numeric[] = "mayo";$nm_numeric[] = "junio";$nm_numeric[] = "julio";$nm_numeric[] = "agosto";$nm_numeric[] = "septiembre";$nm_numeric[] = "octubre";$nm_numeric[] = "noviembre";$nm_numeric[] = "diciembre";$nm_numeric[] = "rango_id";$nm_numeric[] = "item_subgrupo_id";$nm_numeric[] = "item_articulo_id";$nm_numeric[] = "item_marca_id";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['decimal_db'] == ".")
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
       $nmgp_saida_form = "form_comi_meta_venta_detalle_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_comi_meta_venta_detalle_fim.php";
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
       form_comi_meta_venta_detalle_pack_ajax_response();
       exit;
   }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

   <HTML>
   <HEAD>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']);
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

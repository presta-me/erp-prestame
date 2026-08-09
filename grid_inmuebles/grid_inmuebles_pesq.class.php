<?php

class grid_inmuebles_pesq
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $cmp_formatado;
   var $nm_data;
   var $Campos_Mens_erro;

   var $comando;
   var $comando_sum;
   var $comando_filtro;
   var $comando_ini;
   var $comando_fim;
   var $NM_operador;
   var $NM_data_qp;
   var $NM_path_filter;
   var $NM_curr_fil;
   var $nm_location;
   var $NM_ajax_opcao;
   var $NM_case_insensitive;
   var $nmgp_botoes = array();
   var $NM_fil_ant = array();

   /**
    * @access  public
    */
   function __construct()
   {
   }

   /**
    * @access  public
    * @global  string  $bprocessa  
    */
   function monta_busca()
   {
      global $bprocessa;
      include("../_lib/css/" . $this->Ini->str_schema_filter . "_filter.php");
      $this->Ini->Str_btn_filter = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Str_btn_filter_css  = trim($str_button) . "/" . trim($str_button) . ".css";
      include($this->Ini->path_btn . $this->Ini->Str_btn_filter);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['path_libs_php'] = $this->Ini->path_lib_php;
      $this->Img_sep_filter = "/" . trim($str_toolbar_separator);
      $this->Block_img_col  = trim($str_block_col);
      $this->Block_img_exp  = trim($str_block_exp);
      $this->Bubble_tail    = trim($str_bubble_tail);
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_config_btn.php", "F", "nmButtonOutput"); 
      $this->NM_case_insensitive = (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) ? true : false;
      $this->init();
      if ($this->NM_ajax_flag)
      {
          ob_start();
          $this->Arr_result = array();
          $this->processa_ajax();
          $Temp = ob_get_clean();
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          if ($this->Db)
          {
              $this->Db->Close(); 
          }
          exit;
      }
      if (isset($bprocessa) && "pesq" == $bprocessa)
      {
         $this->processa_busca();
      }
      else
      {
         $this->monta_formulario();
      }
   }

   /**
    * @access  public
    */
   function monta_formulario()
   {
      $this->monta_html_ini();
      $this->monta_cabecalho();
      $this->monta_form();
      $this->monta_html_fim();
   }

   /**
    * @access  public
    */
   function init()
   {
      global $bprocessa;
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
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_api.php", "", "") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->nm_data = new nm_data("es");
      $pos_path = strrpos($this->Ini->path_prod, "/");
      $this->NM_path_filter = $this->Ini->root . substr($this->Ini->path_prod, 0, $pos_path) . "/conf/filters/";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['opcao'] = "igual";
   }

   function processa_ajax()
   {
      global $NM_filters, $NM_filters_del, $nmgp_save_name, $nmgp_save_option, $NM_fields_refresh, $NM_parms_refresh, $Campo_bi, $Opc_bi, $NM_operador, $nmgp_save_origem;
//-- ajax metodos ---
      if ($this->NM_ajax_opcao == "ajax_filter_save")
      {
          ob_end_clean();
          ob_end_clean();
          $this->salva_filtro($nmgp_save_origem);
          $this->NM_fil_ant = $this->gera_array_filtros();
          $Nome_filter = "";
          $Opt_filter  = "<option value=\"\"></option>\r\n";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              if ($_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Tipo_filter[1] = sc_convert_encoding($Tipo_filter[1], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter = $Tipo_filter[1];
                  $Opt_filter .= "<option value=\"\">" . grid_inmuebles_pack_protect_string($Nome_filter) . "</option>\r\n";
              }
              $Opt_filter .= "<option value=\"" . grid_inmuebles_pack_protect_string($Tipo_filter[0]) . "\">.." . grid_inmuebles_pack_protect_string($Cada_filter) .  "</option>\r\n";
          }
          $Ajax_select  = "<SELECT id=\"sel_recup_filters_bot\" name=\"NM_filters_bot\" onChange=\"nm_submit_filter(this, 'bot')\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_bot", 'value' => $Ajax_select);
          $Ajax_select = "<SELECT id=\"sel_filters_del_bot\" name=\"NM_filters_del_bot\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_del_bot", 'value' => $Ajax_select);
      }

      if ($this->NM_ajax_opcao == "ajax_filter_delete")
      {
          ob_end_clean();
          ob_end_clean();
          $this->apaga_filtro();
          $this->NM_fil_ant = $this->gera_array_filtros();
          $Nome_filter = "";
          $Opt_filter  = "<option value=\"\"></option>\r\n";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              if ($_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Tipo_filter[1] = sc_convert_encoding($Tipo_filter[1], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter  = $Tipo_filter[1];
                  $Opt_filter .= "<option value=\"\">" .  grid_inmuebles_pack_protect_string($Nome_filter) . "</option>\r\n";
              }
              $Opt_filter .= "<option value=\"" . grid_inmuebles_pack_protect_string($Tipo_filter[0]) . "\">.." . grid_inmuebles_pack_protect_string($Cada_filter) .  "</option>\r\n";
          }
          $Ajax_select  = "<SELECT id=\"sel_recup_filters_bot\" style=\"display:". (count($this->NM_fil_ant)>0?'':'none') .";\" name=\"NM_filters_bot\" onChange=\"nm_submit_filter(this, 'bot')\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_bot", 'value' => $Ajax_select);
          $Ajax_select = "<SELECT id=\"sel_filters_del_bot\" name=\"NM_filters_del_bot\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_del_bot", 'value' => $Ajax_select);
      }
      if ($this->NM_ajax_opcao == "ajax_filter_select")
      {
          $this->Arr_result = $this->recupera_filtro($NM_filters);
      }

      if ($this->NM_ajax_opcao == 'autocomp_propietario_id_propietario')
      {
          $propietario_id_propietario = ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($_GET['q'])) ? sc_convert_encoding($_GET['q'], $_SESSION['scriptcase']['charset'], "UTF-8") : $_GET['q'];
          $nmgp_def_dados = $this->lookup_ajax_propietario_id_propietario($propietario_id_propietario);
          ob_end_clean();
          ob_end_clean();
          $count_aut_comp = 0;
          $resp_aut_comp  = array();
          foreach ($nmgp_def_dados as $Ind => $Lista)
          {
             if (is_array($Lista))
             {
                 foreach ($Lista as $Cod => $Valor)
                 {
                     if ($_GET['cod_desc'] == "S")
                     {
                         $Valor = $Cod . " - " . $Valor;
                     }
                     $resp_aut_comp[] = array('label' => $Valor , 'value' => $Cod);
                     $count_aut_comp++;
                 }
             }
             if ($count_aut_comp == $_GET['max_itens'])
             {
                 break;
             }
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($resp_aut_comp);
          $this->Db->Close(); 
          exit;
      }
      if ($this->NM_ajax_opcao == 'autocomp_ubicacion_id_ubicacion')
      {
          $ubicacion_id_ubicacion = ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($_GET['q'])) ? sc_convert_encoding($_GET['q'], $_SESSION['scriptcase']['charset'], "UTF-8") : $_GET['q'];
          $nmgp_def_dados = $this->lookup_ajax_ubicacion_id_ubicacion($ubicacion_id_ubicacion);
          ob_end_clean();
          ob_end_clean();
          $count_aut_comp = 0;
          $resp_aut_comp  = array();
          foreach ($nmgp_def_dados as $Ind => $Lista)
          {
             if (is_array($Lista))
             {
                 foreach ($Lista as $Cod => $Valor)
                 {
                     if ($_GET['cod_desc'] == "S")
                     {
                         $Valor = $Cod . " - " . $Valor;
                     }
                     $resp_aut_comp[] = array('label' => $Valor , 'value' => $Cod);
                     $count_aut_comp++;
                 }
             }
             if ($count_aut_comp == $_GET['max_itens'])
             {
                 break;
             }
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($resp_aut_comp);
          $this->Db->Close(); 
          exit;
      }
   }
   function lookup_ajax_propietario_id_propietario($propietario_id_propietario)
   {
      $propietario_id_propietario = substr($this->Db->qstr($propietario_id_propietario), 1, -1);
            if ($this->NM_case_insensitive)
      {
          $propietario_id_propietario = sc_strtoupper($propietario_id_propietario);
      }
      $propietario_id_propietario_look = substr($this->Db->qstr($propietario_id_propietario), 1, -1); 
      $nmgp_def_dados = array(); 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where   CAST (razon_social AS TEXT)  like '%" . $propietario_id_propietario . "%' order by razon_social"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where   CAST (razon_social AS VARCHAR)  like '%" . $propietario_id_propietario . "%' order by razon_social"; 
      }
      else
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where  razon_social like '%" . $propietario_id_propietario . "%' order by razon_social"; 
      }
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = NM_charset_to_utf8(trim($rs->fields[0]));
            $cmp2 = NM_charset_to_utf8(trim($rs->fields[1]));
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 

      return $nmgp_def_dados;
   }
   
   function lookup_ajax_ubicacion_id_ubicacion($ubicacion_id_ubicacion)
   {
      $ubicacion_id_ubicacion = substr($this->Db->qstr($ubicacion_id_ubicacion), 1, -1);
            if ($this->NM_case_insensitive)
      {
          $ubicacion_id_ubicacion = sc_strtoupper($ubicacion_id_ubicacion);
      }
      $ubicacion_id_ubicacion_look = substr($this->Db->qstr($ubicacion_id_ubicacion), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select idmunicipios, nombremunicipio from municipio where  nombremunicipio like '%" . $ubicacion_id_ubicacion . "%' order by nombremunicipio"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = NM_charset_to_utf8(trim($rs->fields[0]));
            $cmp2 = NM_charset_to_utf8(trim($rs->fields[1]));
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 

      return $nmgp_def_dados;
   }
   

   /**
    * @access  public
    */
   function processa_busca()
   {
      $this->inicializa_vars();
      $this->trata_campos();
      if (!empty($this->Campos_Mens_erro)) 
      {
          scriptcase_error_display($this->Campos_Mens_erro, ""); 
          $this->monta_formulario();
      }
      else
      {
          $this->finaliza_resultado();
      }
   }

   /**
    * @access  public
    */
   function and_or()
   {
      $posWhere = strpos(strtolower($this->comando), "where");
      if (FALSE === $posWhere)
      {
         $this->comando     .= " where (";
         $this->comando_sum .= " and (";
         $this->comando_fim  = " ) ";
      }
      if ($this->comando_ini == "ini")
      {
          if (FALSE !== $posWhere)
          {
              $this->comando     .= " and ( ";
              $this->comando_sum .= " and ( ";
              $this->comando_fim  = " ) ";
          }
         $this->comando_ini  = "";
      }
      elseif ("or" == $this->NM_operador)
      {
         $this->comando        .= " or ";
         $this->comando_sum    .= " or ";
         $this->comando_filtro .= " or ";
      }
      else
      {
         $this->comando        .= " and ";
         $this->comando_sum    .= " and ";
         $this->comando_filtro .= " and ";
      }
   }

   /**
    * @access  public
    * @param  string  $nome  
    * @param  string  $condicao  
    * @param  mixed  $campo  
    * @param  mixed  $campo2  
    * @param  string  $nome_campo  
    * @param  string  $tp_campo  
    * @global  array  $nmgp_tab_label  
    */
   function monta_condicao($nome, $condicao, $campo, $campo2 = "", $nome_campo="", $tp_campo="")
   {
      global $nmgp_tab_label;
      $condicao   = strtoupper($condicao);
      $nm_aspas   = "'";
      $nm_aspas1  = "'";
      $Nm_numeric = array();
      $nm_esp_postgres = array();
      $nm_ini_lower = " #lowerI#";
      $nm_fim_lower = "#lowerF#";
      $Nm_numeric[] = "id_inmuebles";$Nm_numeric[] = "empleados_id_empleado";$Nm_numeric[] = "area_id_zona";$Nm_numeric[] = "propietario_id_propietario";$Nm_numeric[] = "operacion";$Nm_numeric[] = "valor";$Nm_numeric[] = "metros";$Nm_numeric[] = "dormitorios";$Nm_numeric[] = "banos";$Nm_numeric[] = "llaves";$Nm_numeric[] = "sala";$Nm_numeric[] = "comedor";$Nm_numeric[] = "cocina";$Nm_numeric[] = "terraza";$Nm_numeric[] = "estrato";$Nm_numeric[] = "ascensor";$Nm_numeric[] = "patio";$Nm_numeric[] = "piscina";$Nm_numeric[] = "zlabores";$Nm_numeric[] = "garaje";$Nm_numeric[] = "jardines";$Nm_numeric[] = "closet";$Nm_numeric[] = "admoninmueble";
      $campo_join = strtolower(str_replace(".", "_", $nome));
      if (in_array($campo_join, $Nm_numeric))
      {
          if ($condicao == "EP" || $condicao == "NE")
          {
              return;
          }
         $nm_ini_lower = "";
         $nm_fim_lower = "";
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['decimal_db'] == ".")
         {
            $nm_aspas  = "";
            $nm_aspas1 = "";
         }
         if ($condicao != "IN")
         {
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['decimal_db'] == ".")
            {
               $campo  = str_replace(",", ".", $campo);
               $campo2 = str_replace(",", ".", $campo2);
            }
            if ($campo == "")
            {
               $campo = 0;
            }
            if ($campo2 == "")
            {
               $campo2 = 0;
            }
         }
      }
      $Nm_datas[] = "FechaIngreso";
      if (in_array($nome, $Nm_datas))
      {
         $nm_ini_lower = "";
         $nm_fim_lower = "";
      }
      if (in_array($campo_join, $Nm_datas))
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
             $nm_aspas  = "#";
             $nm_aspas1 = "#";
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['SC_sep_date']))
          {
              $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['SC_sep_date'];
              $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['SC_sep_date1'];
          }
      }
      if ($campo == "" && $condicao != "NU" && $condicao != "NN" && $condicao != "EP" && $condicao != "NE")
      {
         return;
      }
      else
      {
         $tmp_pos = strpos($campo, "##@@");
         if ($tmp_pos === false)
         {
             $res_lookup = $campo;
         }
         else
         {
             $res_lookup = substr($campo, $tmp_pos + 4);
             $campo = substr($campo, 0, $tmp_pos);
             if ($campo == "" && $condicao != "NU" && $condicao != "NN" && $condicao != "EP" && $condicao != "NE")
             {
                 return;
             }
         }
         $tmp_pos = strpos($this->cmp_formatado[$nome_campo], "##@@");
         if ($tmp_pos !== false)
         {
             $this->cmp_formatado[$nome_campo] = substr($this->cmp_formatado[$nome_campo], $tmp_pos + 4);
         }
         $this->and_or();
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         $campo2 = substr($this->Db->qstr($campo2), 1, -1);
         $nome_sum = "inmuebles.$nome";
         if ($tp_campo == "TIMESTAMP")
         {
             $tp_campo = "DATETIME";
         }
         if (in_array($campo_join, $Nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "II" || $condicao == "QP" || $condicao == "NP"))
         {
             $nome     = "CAST ($nome AS TEXT)";
             $nome_sum = "CAST ($nome_sum AS TEXT)";
         }
         if (in_array($campo_join, $nm_esp_postgres) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
         {
             $nome     = "CAST ($nome AS TEXT)";
             $nome_sum = "CAST ($nome_sum AS TEXT)";
         }
         if (substr($tp_campo, 0, 8) == "DATETIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "to_char ($nome, 'YYYY-MM-DD hh24:mi:ss')";
                 $nome_sum = "to_char ($nome_sum, 'YYYY-MM-DD hh24:mi:ss')";
             }
         }
         elseif (substr($tp_campo, 0, 4) == "DATE" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "to_char ($nome, 'YYYY-MM-DD')";
                 $nome_sum = "to_char ($nome_sum, 'YYYY-MM-DD')";
             }
         }
         elseif (substr($tp_campo, 0, 4) == "TIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "to_char ($nome, 'hh24:mi:ss')";
                 $nome_sum = "to_char ($nome_sum, 'hh24:mi:ss')";
             }
         }
         if ($tp_campo == "DATE" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "convert(char(10),$nome,121)";
                 $nome_sum = "convert(char(10),$nome_sum,121)";
             }
         }
         if ($tp_campo == "DATETIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "convert(char(19),$nome,121)";
                 $nome_sum = "convert(char(19),$nome_sum,121)";
             }
         }
         if (substr($tp_campo, 0, 8) == "DATETIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) && !$this->Date_part)
         {
             $nome     = "TO_DATE(TO_CHAR($nome, 'yyyy-mm-dd hh24:mi:ss'), 'yyyy-mm-dd hh24:mi:ss')";
             $nome_sum = "TO_DATE(TO_CHAR($nome_sum, 'yyyy-mm-dd hh24:mi:ss'), 'yyyy-mm-dd hh24:mi:ss')";
             $tp_campo = "DATETIME";
         }
         if (substr($tp_campo, 0, 8) == "DATETIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix) && !$this->Date_part)
         {
             $nome     = "EXTEND($nome, YEAR TO FRACTION)";
             $nome_sum = "EXTEND($nome_sum, YEAR TO FRACTION)";
         }
         elseif (substr($tp_campo, 0, 4) == "DATE" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix) && !$this->Date_part)
         {
             $nome     = "EXTEND($nome, YEAR TO DAY)";
             $nome_sum = "EXTEND($nome_sum, YEAR TO DAY)";
         }
         if (in_array($campo_join, $Nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress) && ($condicao == "II" || $condicao == "QP" || $condicao == "NP"))
         {
             $nome     = "CAST ($nome AS VARCHAR(255))";
             $nome_sum = "CAST ($nome_sum AS VARCHAR(255))";
         }
         if (substr($tp_campo, 0, 8) == "DATETIME" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "to_char ($nome, 'YYYY-MM-DD hh24:mi:ss')";
                 $nome_sum = "to_char ($nome_sum, 'YYYY-MM-DD hh24:mi:ss')";
             }
         }
         if (substr($tp_campo, 0, 4) == "DATE" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress) && !$this->Date_part)
         {
             if (in_array($condicao, array('II','QP','NP','IN','EP','NE'))) {
                 $nome     = "to_char ($nome, 'YYYY-MM-DD')";
                 $nome_sum = "to_char ($nome_sum, 'YYYY-MM-DD')";
             }
         }
         if ($this->NM_case_insensitive)
         {
            $campo  = sc_strtoupper($campo);
            $campo2 = sc_strtoupper($campo2);
         }
         switch ($condicao)
         {
            case "EQ":     // 
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " = " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower. " = " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "II":     // 
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " like '" . $campo . "%'";
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " like '" . $campo . "%'";
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . " like '" . $campo . "%'";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_strt'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
             case "QP";     // 
             case "NP";     // 
                $concat = " " . $this->NM_operador . " ";
                if ($condicao == "QP")
                {
                    $op_all    = " like ";
                    $lang_like = $this->Ini->Nm_lang['lang_srch_like'];
                }
                else
                {
                    $op_all    = " not like ";
                    $lang_like = $this->Ini->Nm_lang['lang_srch_not_like'];
                }
               $NM_cond    = "";
               $NM_cmd     = "";
               $NM_cmd_sum = "";
               if (substr($tp_campo, 0, 4) == "DATE" && $this->Date_part)
               {
                   if ($this->NM_data_qp['ano'] != "____")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_year'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['ano'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%Y', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%Y', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(year from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(year from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'YYYY') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'YYYY') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('year' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('year' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(year from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(year from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'YYYY')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'YYYY')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(year, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(year, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'YYYY') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'YYYY') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "year (" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                               $NM_cmd_sum .= "year (" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "year(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                           $NM_cmd_sum .= "year(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['ano'] . $this->End_date_part;
                       }
                   }
                   if ($this->NM_data_qp['mes'] != "__")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_mnth'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['mes'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%m', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%m', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(month from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(month from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'MM') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'MM') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('month' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('month' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(month from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(month from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'MM')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'MM')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(month, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(month, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'MM') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'MM') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "month (" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                               $NM_cmd_sum .= "month (" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "month(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                           $NM_cmd_sum .= "month(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['mes'] . $this->End_date_part;
                       }
                   }
                   if ($this->NM_data_qp['dia'] != "__")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_days'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['dia'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%d', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%d', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(day from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(day from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'DD') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'DD') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('day' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('day' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(day from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(day from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'DD')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'DD')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(day, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(day, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'DD') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'DD') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "DAYOFMONTH(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                               $NM_cmd_sum .= "DAYOFMONTH(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "day(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                           $NM_cmd_sum .= "day(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['dia'] . $this->End_date_part;
                       }
                   }
               }
               if (strpos($tp_campo, "TIME") !== false && $this->Date_part)
               {
                   if ($this->NM_data_qp['hor'] != "__")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_time'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['hor'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%H', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%H', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(hour from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(hour from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'hh24') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'hh24') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('hour' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('hour' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(hour from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(hour from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'HH24')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'HH24')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(hour, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(hour, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'hh24') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'hh24') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "hour(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                               $NM_cmd_sum .= "hour(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "hour(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                           $NM_cmd_sum .= "hour(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['hor'] . $this->End_date_part;
                       }
                   }
                   if ($this->NM_data_qp['min'] != "__")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_mint'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['min'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%M', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%M', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(minute from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(minute from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'mi') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'mi') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('minute' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('minute' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(minute from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(minute from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'MI')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'MI')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(minute, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(minute, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'mi') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'mi') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "minute(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                               $NM_cmd_sum .= "minute(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "minute(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                           $NM_cmd_sum .= "minute(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['min'] . $this->End_date_part;
                       }
                   }
                   if ($this->NM_data_qp['seg'] != "__")
                   {
                       $NM_cond    .= (empty($NM_cmd)) ? "" : " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " ";
                       $NM_cond    .= $this->Ini->Nm_lang['lang_srch_scnd'] . " " . $this->Lang_date_part . " " . $this->NM_data_qp['seg'];
                       $NM_cmd     .= (empty($NM_cmd)) ? "" : $concat;
                       $NM_cmd_sum .= (empty($NM_cmd_sum)) ? "" : $concat;
                       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
                       {
                           $NM_cmd     .= "strftime('%S', " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "strftime('%S', " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
                       {
                           $NM_cmd     .= "extract(second from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(second from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'ss') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'ss') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= $this->Ini_date_char . "extract('second' from " . $nome . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                               $NM_cmd_sum .= $this->Ini_date_char . "extract('second' from " . $nome_sum . ")" . $this->End_date_char . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           }
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
                       {
                           $NM_cmd     .= "extract(second from " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "extract(second from " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                       {
                           $NM_cmd     .= "TO_CHAR(" . $nome . ", 'SS')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "TO_CHAR(" . $nome_sum . ", 'SS')" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                       {
                           $NM_cmd     .= "DATEPART(second, " . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "DATEPART(second, " . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                       elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress))
                       {
                           if (trim($this->Operador_date_part) == "like" || trim($this->Operador_date_part) == "not like")
                           {
                               $NM_cmd     .= "to_char (" . $nome . ", 'ss') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                               $NM_cmd_sum .= "to_char (" . $nome_sum . ", 'ss') " . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           }
                           else
                           {
                               $NM_cmd     .= "second(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                               $NM_cmd_sum .= "second(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           }
                       }
                       else
                       {
                           $NM_cmd     .= "second(" . $nome . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                           $NM_cmd_sum .= "second(" . $nome_sum . ")" . $this->Operador_date_part . $this->Ini_date_part . $this->NM_data_qp['seg'] . $this->End_date_part;
                       }
                   }
               }
               if ($this->Date_part)
               {
                   if (!empty($NM_cmd))
                   {
                       $NM_cmd     = " (" . $NM_cmd . ")";
                       $NM_cmd_sum = " (" . $NM_cmd_sum . ")";
                       $this->comando        .= $NM_cmd;
                       $this->comando_sum    .= $NM_cmd_sum;
                       $this->comando_filtro .= $NM_cmd;
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . ": " . $NM_cond . "##*@@";
                   }
               }
               else
               {
                   $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . "'%" . $campo . "%'";
                   $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . $op_all . "'%" . $campo . "%'";
                   $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . "'%" . $campo . "%'";
                   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $lang_like . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
               }
            break;
            case "DF":     // 
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " <> " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_diff'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "GT":     // 
               $this->comando        .= " $nome > " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum > " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome > " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_grtr'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "GE":     // 
               $this->comando        .= " $nome >= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum >= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome >= " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_grtr_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "LT":     // 
               $this->comando        .= " $nome < " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum < " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome < " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_less'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "LE":     // 
               $this->comando        .= " $nome <= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum <= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome <= " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_less_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "BW":     // 
               $this->comando        .= " $nome between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $this->comando_filtro .= " $nome between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_betw'] . " " . $this->cmp_formatado[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " " . $this->cmp_formatado[$nome_campo . "_input_2"] . "##*@@";
            break;
            case "IN":     // 
               $nm_sc_valores = explode(",", $campo);
               $cond_str  = "";
               $nm_cond   = "";
               if (!empty($nm_sc_valores))
               {
                   foreach ($nm_sc_valores as $nm_sc_valor)
                   {
                      if (in_array($campo_join, $Nm_numeric) && substr_count($nm_sc_valor, ".") > 1)
                      {
                         $nm_sc_valor = str_replace(".", "", $nm_sc_valor);
                      }
                      if ("" != $cond_str)
                      {
                         $cond_str .= ",";
                         $nm_cond  .= " " . $this->Ini->Nm_lang['lang_srch_orr_cond'] . " ";
                      }
                      $cond_str .= $nm_aspas . $nm_sc_valor . $nm_aspas1;
                      $nm_cond  .= $nm_aspas . $nm_sc_valor . $nm_aspas1;
                   }
               }
               if ($this->NM_case_insensitive)
               {
                   $cond_str = sc_strtoupper($cond_str);
               }
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $cond_str . ")";
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " in (" . $cond_str . ")";
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $cond_str . ")";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_like'] . " " . $nm_cond . "##*@@";
            break;
            case "NU":     // 
               $this->comando        .= " $nome IS NULL ";
               $this->comando_sum    .= " $nome_sum IS NULL ";
               $this->comando_filtro .= " $nome IS NULL ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_null'] . "##*@@";
            break;
            case "NN":     // 
               $this->comando        .= " $nome IS NOT NULL ";
               $this->comando_sum    .= " $nome_sum IS NOT NULL ";
               $this->comando_filtro .= " $nome IS NOT NULL ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_nnul'] . "##*@@";
            break;
            case "EP":     // 
               $this->comando        .= " $nome = '' ";
               $this->comando_sum    .= " $nome_sum = '' ";
               $this->comando_filtro .= " $nome = '' ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_empty'] . "##*@@";
            break;
            case "NE":     // 
               $this->comando        .= " $nome <> '' ";
               $this->comando_sum    .= " $nome_sum <> '' ";
               $this->comando_filtro .= " $nome <> '' ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_nempty'] . "##*@@";
            break;
         }
      }
   }

   function nm_prep_date(&$val, $tp, $tsql, &$cond, $format_nd, $tp_nd)
   {
       $fill_dt = false;
       if ($tsql == "TIMESTAMP")
       {
           $tsql = "DATETIME";
       }
       $cond = strtoupper($cond);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && $tp != "ND")
       {
           if ($cond == "EP")
           {
               $cond = "NU";
           }
           if ($cond == "NE")
           {
               $cond = "NN";
           }
       }
       if ($cond == "NU" || $cond == "NN" || $cond == "EP" || $cond == "NE")
       {
           $val    = array();
           $val[0] = "";
           return;
       }
       if ($cond != "II" && $cond != "QP" && $cond != "NP")
       {
           $fill_dt = true;
       }
       if ($fill_dt)
       {
           $val[0]['dia'] = (!empty($val[0]['dia']) && strlen($val[0]['dia']) == 1) ? "0" . $val[0]['dia'] : $val[0]['dia'];
           $val[0]['mes'] = (!empty($val[0]['mes']) && strlen($val[0]['mes']) == 1) ? "0" . $val[0]['mes'] : $val[0]['mes'];
           if ($tp == "DH")
           {
               $val[0]['hor'] = (!empty($val[0]['hor']) && strlen($val[0]['hor']) == 1) ? "0" . $val[0]['hor'] : $val[0]['hor'];
               $val[0]['min'] = (!empty($val[0]['min']) && strlen($val[0]['min']) == 1) ? "0" . $val[0]['min'] : $val[0]['min'];
               $val[0]['seg'] = (!empty($val[0]['seg']) && strlen($val[0]['seg']) == 1) ? "0" . $val[0]['seg'] : $val[0]['seg'];
           }
           if ($cond == "BW")
           {
               $val[1]['dia'] = (!empty($val[1]['dia']) && strlen($val[1]['dia']) == 1) ? "0" . $val[1]['dia'] : $val[1]['dia'];
               $val[1]['mes'] = (!empty($val[1]['mes']) && strlen($val[1]['mes']) == 1) ? "0" . $val[1]['mes'] : $val[1]['mes'];
               if ($tp == "DH")
               {
                   $val[1]['hor'] = (!empty($val[1]['hor']) && strlen($val[1]['hor']) == 1) ? "0" . $val[1]['hor'] : $val[1]['hor'];
                   $val[1]['min'] = (!empty($val[1]['min']) && strlen($val[1]['min']) == 1) ? "0" . $val[1]['min'] : $val[1]['min'];
                   $val[1]['seg'] = (!empty($val[1]['seg']) && strlen($val[1]['seg']) == 1) ? "0" . $val[1]['seg'] : $val[1]['seg'];
               }
           }
       }
       if ($cond == "BW")
       {
           $this->NM_data_1 = array();
           $this->NM_data_1['ano'] = (isset($val[0]['ano']) && !empty($val[0]['ano'])) ? $val[0]['ano'] : "____";
           $this->NM_data_1['mes'] = (isset($val[0]['mes']) && !empty($val[0]['mes'])) ? $val[0]['mes'] : "__";
           $this->NM_data_1['dia'] = (isset($val[0]['dia']) && !empty($val[0]['dia'])) ? $val[0]['dia'] : "__";
           $this->NM_data_1['hor'] = (isset($val[0]['hor']) && !empty($val[0]['hor'])) ? $val[0]['hor'] : "__";
           $this->NM_data_1['min'] = (isset($val[0]['min']) && !empty($val[0]['min'])) ? $val[0]['min'] : "__";
           $this->NM_data_1['seg'] = (isset($val[0]['seg']) && !empty($val[0]['seg'])) ? $val[0]['seg'] : "__";
           $this->data_menor($this->NM_data_1);
           $this->NM_data_2 = array();
           $this->NM_data_2['ano'] = (isset($val[1]['ano']) && !empty($val[1]['ano'])) ? $val[1]['ano'] : "____";
           $this->NM_data_2['mes'] = (isset($val[1]['mes']) && !empty($val[1]['mes'])) ? $val[1]['mes'] : "__";
           $this->NM_data_2['dia'] = (isset($val[1]['dia']) && !empty($val[1]['dia'])) ? $val[1]['dia'] : "__";
           $this->NM_data_2['hor'] = (isset($val[1]['hor']) && !empty($val[1]['hor'])) ? $val[1]['hor'] : "__";
           $this->NM_data_2['min'] = (isset($val[1]['min']) && !empty($val[1]['min'])) ? $val[1]['min'] : "__";
           $this->NM_data_2['seg'] = (isset($val[1]['seg']) && !empty($val[1]['seg'])) ? $val[1]['seg'] : "__";
           $this->data_maior($this->NM_data_2);
           $val = array();
           if ($tp == "ND")
           {
               $out_dt1 = $format_nd;
               $out_dt1 = str_replace("yyyy", $this->NM_data_1['ano'], $out_dt1);
               $out_dt1 = str_replace("mm",   $this->NM_data_1['mes'], $out_dt1);
               $out_dt1 = str_replace("dd",   $this->NM_data_1['dia'], $out_dt1);
               $out_dt1 = str_replace("hh",   "", $out_dt1);
               $out_dt1 = str_replace("ii",   "", $out_dt1);
               $out_dt1 = str_replace("ss",   "", $out_dt1);
               $out_dt2 = $format_nd;
               $out_dt2 = str_replace("yyyy", $this->NM_data_2['ano'], $out_dt2);
               $out_dt2 = str_replace("mm",   $this->NM_data_2['mes'], $out_dt2);
               $out_dt2 = str_replace("dd",   $this->NM_data_2['dia'], $out_dt2);
               $out_dt2 = str_replace("hh",   "", $out_dt2);
               $out_dt2 = str_replace("ii",   "", $out_dt2);
               $out_dt2 = str_replace("ss",   "", $out_dt2);
               $val[0] = $out_dt1;
               $val[1] = $out_dt2;
               return;
           }
           if ($tsql == "TIME")
           {
               $val[0] = $this->NM_data_1['hor'] . ":" . $this->NM_data_1['min'] . ":" . $this->NM_data_1['seg'];
               $val[1] = $this->NM_data_2['hor'] . ":" . $this->NM_data_2['min'] . ":" . $this->NM_data_2['seg'];
           }
           elseif (substr($tsql, 0, 4) == "DATE")
           {
               $val[0] = $this->NM_data_1['ano'] . "-" . $this->NM_data_1['mes'] . "-" . $this->NM_data_1['dia'];
               $val[1] = $this->NM_data_2['ano'] . "-" . $this->NM_data_2['mes'] . "-" . $this->NM_data_2['dia'];
               if (strpos($tsql, "TIME") !== false)
               {
                   $val[0] .= " " . $this->NM_data_1['hor'] . ":" . $this->NM_data_1['min'] . ":" . $this->NM_data_1['seg'];
                   $val[1] .= " " . $this->NM_data_2['hor'] . ":" . $this->NM_data_2['min'] . ":" . $this->NM_data_2['seg'];
               }
           }
           return;
       }
       $this->NM_data_qp = array();
       $this->NM_data_qp['ano'] = (isset($val[0]['ano']) && $val[0]['ano'] != "") ? $val[0]['ano'] : "____";
       $this->NM_data_qp['mes'] = (isset($val[0]['mes']) && $val[0]['mes'] != "") ? $val[0]['mes'] : "__";
       $this->NM_data_qp['dia'] = (isset($val[0]['dia']) && $val[0]['dia'] != "") ? $val[0]['dia'] : "__";
       $this->NM_data_qp['hor'] = (isset($val[0]['hor']) && $val[0]['hor'] != "") ? $val[0]['hor'] : "__";
       $this->NM_data_qp['min'] = (isset($val[0]['min']) && $val[0]['min'] != "") ? $val[0]['min'] : "__";
       $this->NM_data_qp['seg'] = (isset($val[0]['seg']) && $val[0]['seg'] != "") ? $val[0]['seg'] : "__";
       if ($tp != "ND" && ($cond == "LE" || $cond == "LT" || $cond == "GE" || $cond == "GT"))
       {
           $count_fill = 0;
           foreach ($this->NM_data_qp as $x => $tx)
           {
               if (substr($tx, 0, 2) != "__")
               {
                   $count_fill++;
               }
           }
           if ($count_fill > 1)
           {
               if ($cond == "LE" || $cond == "GT")
               {
                   $this->data_maior($this->NM_data_qp);
               }
               else
               {
                   $this->data_menor($this->NM_data_qp);
               }
               if ($tsql == "TIME")
               {
                   $val[0] = $this->NM_data_qp['hor'] . ":" . $this->NM_data_qp['min'] . ":" . $this->NM_data_qp['seg'];
               }
               elseif (substr($tsql, 0, 4) == "DATE")
               {
                   $val[0] = $this->NM_data_qp['ano'] . "-" . $this->NM_data_qp['mes'] . "-" . $this->NM_data_qp['dia'];
                   if (strpos($tsql, "TIME") !== false)
                   {
                       $val[0] .= " " . $this->NM_data_qp['hor'] . ":" . $this->NM_data_qp['min'] . ":" . $this->NM_data_qp['seg'];
                   }
               }
               return;
           }
       }
       foreach ($this->NM_data_qp as $x => $tx)
       {
           if (substr($tx, 0, 2) == "__" && ($x == "dia" || $x == "mes" || $x == "ano"))
           {
               if (substr($tsql, 0, 4) == "DATE")
               {
                   $this->Date_part = true;
                   break;
               }
           }
           if (substr($tx, 0, 2) == "__" && ($x == "hor" || $x == "min" || $x == "seg"))
           {
               if (strpos($tsql, "TIME") !== false && ($tp == "DH" || ($tp == "DT" && $cond != "LE" && $cond != "LT" && $cond != "GE" && $cond != "GT")))
               {
                   $this->Date_part = true;
                   break;
               }
           }
       }
       if ($this->Date_part)
       {
           $this->Ini_date_part = "";
           $this->End_date_part = "";
           $this->Ini_date_char = "";
           $this->End_date_char = "";
           if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
           {
               $this->Ini_date_part = "'";
               $this->End_date_part = "'";
           }
           if ($tp != "ND")
           {
               if ($cond == "EQ")
               {
                   $this->Operador_date_part = " = ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_equl'];
               }
               elseif ($cond == "II")
               {
                   $this->Operador_date_part = " like ";
                   $this->Ini_date_part = "'";
                   $this->End_date_part = "%'";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_strt'];
                   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                   {
                       $this->Ini_date_char = "CAST (";
                       $this->End_date_char = " AS TEXT)";
                   }
               }
               elseif ($cond == "DF")
               {
                   $this->Operador_date_part = " <> ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_diff'];
               }
               elseif ($cond == "GT")
               {
                   $this->Operador_date_part = " > ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['pesq_cond_maior'];
               }
               elseif ($cond == "GE")
               {
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_grtr_equl'];
                   $this->Operador_date_part = " >= ";
               }
               elseif ($cond == "LT")
               {
                   $this->Operador_date_part = " < ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_less'];
               }
               elseif ($cond == "LE")
               {
                   $this->Operador_date_part = " <= ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_less_equl'];
               }
               elseif ($cond == "NP")
               {
                   $this->Operador_date_part = " not like ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_diff'];
                   $this->Ini_date_part = "'%";
                   $this->End_date_part = "%'";
                   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                   {
                       $this->Ini_date_char = "CAST (";
                       $this->End_date_char = " AS TEXT)";
                   }
               }
               else
               {
                   $this->Operador_date_part = " like ";
                   $this->Lang_date_part = $this->Ini->Nm_lang['lang_srch_equl'];
                   $this->Ini_date_part = "'%";
                   $this->End_date_part = "%'";
                   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
                   {
                       $this->Ini_date_char = "CAST (";
                       $this->End_date_char = " AS TEXT)";
                   }
               }
           }
           if ($cond == "DF")
           {
               $cond = "NP";
           }
           if ($cond != "NP")
           {
               $cond = "QP";
           }
       }
       $val = array();
       if ($tp != "ND" && ($cond == "QP" || $cond == "NP"))
       {
           $val[0] = "";
           if (substr($tsql, 0, 4) == "DATE")
           {
               $val[0] .= $this->NM_data_qp['ano'] . "-" . $this->NM_data_qp['mes'] . "-" . $this->NM_data_qp['dia'];
               if (strpos($tsql, "TIME") !== false)
               {
                   $val[0] .= " ";
               }
           }
           if (strpos($tsql, "TIME") !== false)
           {
               $val[0] .= $this->NM_data_qp['hor'] . ":" . $this->NM_data_qp['min'] . ":" . $this->NM_data_qp['seg'];
           }
           return;
       }
       if ($cond == "II" || $cond == "DF" || $cond == "EQ" || $cond == "LT" || $cond == "GE")
       {
           $this->data_menor($this->NM_data_qp);
       }
       else
       {
           $this->data_maior($this->NM_data_qp);
       }
       if ($tsql == "TIME")
       {
           $val[0] = $this->NM_data_qp['hor'] . ":" . $this->NM_data_qp['min'] . ":" . $this->NM_data_qp['seg'];
           return;
       }
       $format_sql = "";
       if (substr($tsql, 0, 4) == "DATE")
       {
           $format_sql .= $this->NM_data_qp['ano'] . "-" . $this->NM_data_qp['mes'] . "-" . $this->NM_data_qp['dia'];
           if (strpos($tsql, "TIME") !== false)
           {
               $format_sql .= " ";
           }
       }
       if (strpos($tsql, "TIME") !== false)
       {
           $format_sql .=  $this->NM_data_qp['hor'] . ":" . $this->NM_data_qp['min'] . ":" . $this->NM_data_qp['seg'];
       }
       if ($tp != "ND")
       {
           $val[0] = $format_sql;
           return;
       }
       if ($tp == "ND")
       {
           $format_nd = str_replace("yyyy", $this->NM_data_qp['ano'], $format_nd);
           $format_nd = str_replace("mm",   $this->NM_data_qp['mes'], $format_nd);
           $format_nd = str_replace("dd",   $this->NM_data_qp['dia'], $format_nd);
           $format_nd = str_replace("hh",   $this->NM_data_qp['hor'], $format_nd);
           $format_nd = str_replace("ii",   $this->NM_data_qp['min'], $format_nd);
           $format_nd = str_replace("ss",   $this->NM_data_qp['seg'], $format_nd);
           $val[0] = $format_nd;
           return;
       }
   }
   function data_menor(&$data_arr)
   {
       $data_arr["ano"] = ("____" == $data_arr["ano"]) ? "0001" : $data_arr["ano"];
       $data_arr["mes"] = ("__" == $data_arr["mes"])   ? "01" : $data_arr["mes"];
       $data_arr["dia"] = ("__" == $data_arr["dia"])   ? "01" : $data_arr["dia"];
       $data_arr["hor"] = ("__" == $data_arr["hor"])   ? "00" : $data_arr["hor"];
       $data_arr["min"] = ("__" == $data_arr["min"])   ? "00" : $data_arr["min"];
       $data_arr["seg"] = ("__" == $data_arr["seg"])   ? "00" : $data_arr["seg"];
   }

   function data_maior(&$data_arr)
   {
       $data_arr["ano"] = ("____" == $data_arr["ano"]) ? "9999" : $data_arr["ano"];
       $data_arr["mes"] = ("__" == $data_arr["mes"])   ? "12" : $data_arr["mes"];
       $data_arr["hor"] = ("__" == $data_arr["hor"])   ? "23" : $data_arr["hor"];
       $data_arr["min"] = ("__" == $data_arr["min"])   ? "59" : $data_arr["min"];
       $data_arr["seg"] = ("__" == $data_arr["seg"])   ? "59" : $data_arr["seg"];
       if ("__" == $data_arr["dia"])
       {
           $data_arr["dia"] = "31";
           if ($data_arr["mes"] == "04" || $data_arr["mes"] == "06" || $data_arr["mes"] == "09" || $data_arr["mes"] == "11")
           {
               $data_arr["dia"] = 30;
           }
           elseif ($data_arr["mes"] == "02")
           { 
                if  ($data_arr["ano"] % 4 == 0)
                {
                     $data_arr["dia"] = 29;
                }
                else 
                {
                     $data_arr["dia"] = 28;
                }
           }
       }
   }

   /**
    * @access  public
    * @param  string  $nm_data_hora  
    */
   function limpa_dt_hor_pesq(&$nm_data_hora)
   {
      $nm_data_hora = str_replace("Y", "", $nm_data_hora); 
      $nm_data_hora = str_replace("M", "", $nm_data_hora); 
      $nm_data_hora = str_replace("D", "", $nm_data_hora); 
      $nm_data_hora = str_replace("H", "", $nm_data_hora); 
      $nm_data_hora = str_replace("I", "", $nm_data_hora); 
      $nm_data_hora = str_replace("S", "", $nm_data_hora); 
      $tmp_pos = strpos($nm_data_hora, "--");
      if ($tmp_pos !== FALSE)
      {
          $nm_data_hora = str_replace("--", "-", $nm_data_hora); 
      }
      $tmp_pos = strpos($nm_data_hora, "::");
      if ($tmp_pos !== FALSE)
      {
          $nm_data_hora = str_replace("::", ":", $nm_data_hora); 
      }
   }

   /**
    * @access  public
    */
   function retorna_pesq()
   {
      global $nm_apl_dependente;
   $NM_retorno = "./";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML>
<HEAD>
 <TITLE>LISTADO INMUEBLES</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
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
<BODY class="scGridPage">
<FORM style="display:none;" name="form_ok" method="POST" action="<?php echo $NM_retorno; ?>" target="_self">
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="pesq"> 
</FORM>
<SCRIPT type="text/javascript">
 document.form_ok.submit();
</SCRIPT>
</BODY>
</HTML>
<?php
}

   /**
    * @access  public
    */
   function monta_html_ini()
   {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>LISTADO INMUEBLES</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_filter.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_filter<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_error.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_error<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Str_btn_filter_css ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_form.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>grid_inmuebles/grid_inmuebles_fil_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />
</HEAD>
<BODY class="scFilterPage">
<?php echo $this->Ini->Ajax_result_set ?>
<SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_js . "/browserSniffer.js" ?>"></SCRIPT>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery/js/jquery.js"></script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/scInput.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/jquery.scInput.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/jquery.scInput2.js"></script>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
        <script type="text/javascript">
          var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
          var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
          var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
        </script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></script>
 <script type="text/javascript" src="grid_inmuebles_ajax_search.js"></script>
 <script type="text/javascript" src="grid_inmuebles_ajax.js"></script>
 <script type="text/javascript">
   var sc_ajaxBg = '<?php echo $this->Ini->Color_bg_ajax ?>';
   var sc_ajaxBordC = '<?php echo $this->Ini->Border_c_ajax ?>';
   var sc_ajaxBordS = '<?php echo $this->Ini->Border_s_ajax ?>';
   var sc_ajaxBordW = '<?php echo $this->Ini->Border_w_ajax ?>';
 </script>
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
$Cod_Btn = nmButtonOutput($this->arr_buttons, "berrm_clse", "nmAjaxHideDebug()", "nmAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<div id="id_debug_window" style="display: none; position: absolute; left: 50px; top: 50px"><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo $Cod_Btn ?>&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>
 <SCRIPT type="text/javascript">

<?php
if (is_file($this->Ini->root . $this->Ini->path_link . "_lib/js/tab_erro_" . $this->Ini->str_lang . ".js"))
{
    $Tb_err_js = file($this->Ini->root . $this->Ini->path_link . "_lib/js/tab_erro_" . $this->Ini->str_lang . ".js");
    foreach ($Tb_err_js as $Lines)
    {
        if (NM_is_utf8($Lines) && $_SESSION['scriptcase']['charset'] != "UTF-8")
        {
            $Lines = sc_convert_encoding($Lines, $_SESSION['scriptcase']['charset'], "UTF-8");
        }
        echo $Lines;
    }
}
 if (NM_is_utf8($Lines) && $_SESSION['scriptcase']['charset'] != "UTF-8")
 {
    $Msg_Inval = sc_convert_encoding("Inv�lido", $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>
var SC_crit_inv = "<?php echo $Msg_Inval ?>";
var nmdg_Form = "F1";

function scJQCalendarAdd() {
  $("#sc_fechaingreso_jq").datepicker({
    beforeShow: function(input, inst) {
          var_dt_ini  = document.getElementById('SC_fechaingreso_dia').value + '/';
          var_dt_ini += document.getElementById('SC_fechaingreso_mes').value + '/';
          var_dt_ini += document.getElementById('SC_fechaingreso_ano').value;
          document.getElementById('sc_fechaingreso_jq').value = var_dt_ini;
    },
    onClose: function(dateText, inst) {
          aParts  = dateText.split("/");
          document.getElementById('SC_fechaingreso_dia').value = aParts[0];
          document.getElementById('SC_fechaingreso_mes').value = aParts[1];
          document.getElementById('SC_fechaingreso_ano').value = aParts[2];
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_sund"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_mond"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_tued"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_wend"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_thud"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_frid"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_satd"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    dayNamesMin: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_sund"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_mond"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_tued"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_wend"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_thud"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_frid"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_satd"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_days_sem"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("ddmmyyyy", "/"); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->Ini->path_botoes . "/" . $this->arr_buttons['bcalendario']['image']; ?>",
    buttonImageOnly: true
  });

  $("#sc_fechaingreso_jq2").datepicker({
    beforeShow: function(input, inst) {
          var_dt_ini  = document.getElementById('SC_fechaingreso_input_2_dia').value + '/';
          var_dt_ini += document.getElementById('SC_fechaingreso_input_2_mes').value + '/';
          var_dt_ini += document.getElementById('SC_fechaingreso_input_2_ano').value;
          document.getElementById('sc_fechaingreso_jq2').value = var_dt_ini;
    },
    onClose: function(dateText, inst) {
          aParts  = dateText.split("/");
          document.getElementById('SC_fechaingreso_input_2_dia').value = aParts[0];
          document.getElementById('SC_fechaingreso_input_2_mes').value = aParts[1];
          document.getElementById('SC_fechaingreso_input_2_ano').value = aParts[2];
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_sund"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_mond"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_tued"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_wend"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_thud"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_frid"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_days_satd"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    dayNamesMin: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_sund"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_mond"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_tued"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_wend"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_thud"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_frid"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_substr_days_satd"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_shrt_days_sem"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("ddmmyyyy", "/"); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->Ini->path_botoes . "/" . $this->arr_buttons['bcalendario']['image']; ?>",
    buttonImageOnly: true
  });

} // scJQCalendarAdd


 $(function() {

   SC_carga_evt_jquery();
   scLoadScInput('input:text.sc-js-input');
   scJQCalendarAdd('');
 });
var NM_index = 0;
var NM_hidden = new Array();
var NM_IE = (navigator.userAgent.indexOf('MSIE') > -1) ? 1 : 0;
function NM_hitTest(o, l)
{
    function getOffset(o){
        for(var r = {l: o.offsetLeft, t: o.offsetTop, r: o.offsetWidth, b: o.offsetHeight};
            o = o.offsetParent; r.l += o.offsetLeft, r.t += o.offsetTop);
        return r.r += r.l, r.b += r.t, r;
    }
    for(var b, s, r = [], a = getOffset(o), j = isNaN(l.length), i = (j ? l = [l] : l).length; i;
        b = getOffset(l[--i]), (a.l == b.l || (a.l > b.l ? a.l <= b.r : b.l <= a.r))
        && (a.t == b.t || (a.t > b.t ? a.t <= b.b : b.t <= a.b)) && (r[r.length] = l[i]));
    return j ? !!r.length : r;
}
var tem_obj = false;
function NM_show_menu(nn)
{
    if (!NM_IE)
    {
         return;
    }
    x = document.getElementById(nn);
    x.style.display = "block";
    obj_sel = document.body;
    tem_obj = true;
    x.ieFix = NM_hitTest(x, obj_sel.getElementsByTagName("select"));
    for (i = 0; i <  x.ieFix.length; i++)
    {
      if (x.ieFix[i].style.visibility != "hidden")
      {
          x.ieFix[i].style.visibility = "hidden";
          NM_hidden[NM_index] = x.ieFix[i];
          NM_index++;
      }
    }
}
function NM_hide_menu()
{
    if (!NM_IE)
    {
         return;
    }
    obj_del = document.body;
    if (tem_obj && obj_del == obj_sel)
    {
        for(var i = NM_hidden.length; i; NM_hidden[--i].style.visibility = "visible");
    }
    NM_index = 0;
    NM_hidden = new Array();
}
 function nm_campos_between(nm_campo, nm_cond, nm_nome_obj)
 {
  if (nm_cond.value == "bw")
  {
   nm_campo.style.display = "";
  }
  else
  {
    if (nm_campo)
    {
      nm_campo.style.display = "none";
    }
  }
  if (document.getElementById('id_hide_' + nm_nome_obj))
  {
      if (nm_cond.value == "nu" || nm_cond.value == "nn" || nm_cond.value == "ep" || nm_cond.value == "ne")
      {
          document.getElementById('id_hide_' + nm_nome_obj).style.display = 'none';
      }
      else
      {
          document.getElementById('id_hide_' + nm_nome_obj).style.display = '';
      }
  }
 }
 function nm_save_form(pos)
 {
  if (pos == 'top' && document.F1.nmgp_save_name_top.value == '')
  {
      return;
  }
  if (pos == 'bot' && document.F1.nmgp_save_name_bot.value == '')
  {
      return;
  }
  if (pos == 'fields' && document.F1.nmgp_save_name_fields.value == '')
  {
      return;
  }
  var str_out = "";
  str_out += 'SC_id_inmuebles_cond#NMF#' + search_get_sel_txt('SC_id_inmuebles_cond') + '@NMF@';
  str_out += 'SC_id_inmuebles#NMF#' + search_get_text('SC_id_inmuebles') + '@NMF@';
  str_out += 'SC_area_id_zona_cond#NMF#' + search_get_sel_txt('SC_area_id_zona_cond') + '@NMF@';
  str_out += 'SC_area_id_zona#NMF#' + search_get_select('SC_area_id_zona') + '@NMF@';
  str_out += 'SC_propietario_id_propietario_cond#NMF#' + search_get_sel_txt('SC_propietario_id_propietario_cond') + '@NMF@';
  str_out += 'SC_propietario_id_propietario#NMF#' + search_get_text('SC_propietario_id_propietario') + '@NMF@';
  str_out += 'id_ac_propietario_id_propietario#NMF#' + search_get_text('id_ac_propietario_id_propietario') + '@NMF@';
  str_out += 'SC_ubicacion_id_ubicacion_cond#NMF#' + search_get_sel_txt('SC_ubicacion_id_ubicacion_cond') + '@NMF@';
  str_out += 'SC_ubicacion_id_ubicacion#NMF#' + search_get_text('SC_ubicacion_id_ubicacion') + '@NMF@';
  str_out += 'id_ac_ubicacion_id_ubicacion#NMF#' + search_get_text('id_ac_ubicacion_id_ubicacion') + '@NMF@';
  str_out += 'SC_propiedad_id_propiedad_cond#NMF#' + search_get_sel_txt('SC_propiedad_id_propiedad_cond') + '@NMF@';
  str_out += 'SC_propiedad_id_propiedad#NMF#' + search_get_select('SC_propiedad_id_propiedad') + '@NMF@';
  str_out += 'SC_direccion_cond#NMF#' + search_get_sel_txt('SC_direccion_cond') + '@NMF@';
  str_out += 'SC_direccion#NMF#' + search_get_text('SC_direccion') + '@NMF@';
  str_out += 'SC_operacion_cond#NMF#' + search_get_sel_txt('SC_operacion_cond') + '@NMF@';
  str_out += 'SC_operacion#NMF#' + search_get_select('SC_operacion') + '@NMF@';
  str_out += 'SC_correo_cond#NMF#' + search_get_sel_txt('SC_correo_cond') + '@NMF@';
  str_out += 'SC_correo#NMF#' + search_get_text('SC_correo') + '@NMF@';
  str_out += 'SC_valor_cond#NMF#' + search_get_sel_txt('SC_valor_cond') + '@NMF@';
  str_out += 'SC_valor#NMF#' + search_get_text('SC_valor') + '@NMF@';
  str_out += 'SC_valor_input_2#NMF#' + search_get_text('SC_valor_input_2') + '@NMF@';
  str_out += 'SC_admoninmueble_cond#NMF#' + search_get_sel_txt('SC_admoninmueble_cond') + '@NMF@';
  str_out += 'SC_admoninmueble#NMF#' + search_get_text('SC_admoninmueble') + '@NMF@';
  str_out += 'SC_fechaingreso_cond#NMF#' + search_get_sel_txt('SC_fechaingreso_cond') + '@NMF@';
  str_out += 'SC_fechaingreso_dia#NMF#' + search_get_sel_txt('SC_fechaingreso_dia') + '@NMF@';
  str_out += 'SC_fechaingreso_mes#NMF#' + search_get_sel_txt('SC_fechaingreso_mes') + '@NMF@';
  str_out += 'SC_fechaingreso_ano#NMF#' + search_get_sel_txt('SC_fechaingreso_ano') + '@NMF@';
  str_out += 'SC_fechaingreso_input_2_dia#NMF#' + search_get_sel_txt('SC_fechaingreso_input_2_dia') + '@NMF@';
  str_out += 'SC_fechaingreso_input_2_mes#NMF#' + search_get_sel_txt('SC_fechaingreso_input_2_mes') + '@NMF@';
  str_out += 'SC_fechaingreso_input_2_ano#NMF#' + search_get_sel_txt('SC_fechaingreso_input_2_ano') + '@NMF@';
  str_out += 'SC_estrato_cond#NMF#' + search_get_sel_txt('SC_estrato_cond') + '@NMF@';
  str_out += 'SC_estrato#NMF#' + search_get_text('SC_estrato') + '@NMF@';
  str_out += 'SC_estrato_input_2#NMF#' + search_get_text('SC_estrato_input_2') + '@NMF@';
  str_out += 'SC_metros_cond#NMF#' + search_get_sel_txt('SC_metros_cond') + '@NMF@';
  str_out += 'SC_metros#NMF#' + search_get_text('SC_metros') + '@NMF@';
  str_out += 'SC_metros_input_2#NMF#' + search_get_text('SC_metros_input_2') + '@NMF@';
  str_out += 'SC_dormitorios_cond#NMF#' + search_get_sel_txt('SC_dormitorios_cond') + '@NMF@';
  str_out += 'SC_dormitorios#NMF#' + search_get_text('SC_dormitorios') + '@NMF@';
  str_out += 'SC_dormitorios_input_2#NMF#' + search_get_text('SC_dormitorios_input_2') + '@NMF@';
  str_out += 'SC_banos_cond#NMF#' + search_get_sel_txt('SC_banos_cond') + '@NMF@';
  str_out += 'SC_banos#NMF#' + search_get_text('SC_banos') + '@NMF@';
  str_out += 'SC_banos_input_2#NMF#' + search_get_text('SC_banos_input_2') + '@NMF@';
  str_out += 'SC_llaves_cond#NMF#' + search_get_sel_txt('SC_llaves_cond') + '@NMF@';
  str_out += 'SC_llaves#NMF#' + search_get_text('SC_llaves') + '@NMF@';
  str_out += 'SC_llaves_input_2#NMF#' + search_get_text('SC_llaves_input_2') + '@NMF@';
  str_out += 'SC_sala_cond#NMF#' + search_get_sel_txt('SC_sala_cond') + '@NMF@';
  str_out += 'SC_sala#NMF#' + search_get_text('SC_sala') + '@NMF@';
  str_out += 'SC_sala_input_2#NMF#' + search_get_text('SC_sala_input_2') + '@NMF@';
  str_out += 'SC_comedor_cond#NMF#' + search_get_sel_txt('SC_comedor_cond') + '@NMF@';
  str_out += 'SC_comedor#NMF#' + search_get_text('SC_comedor') + '@NMF@';
  str_out += 'SC_comedor_input_2#NMF#' + search_get_text('SC_comedor_input_2') + '@NMF@';
  str_out += 'SC_cocina_cond#NMF#' + search_get_sel_txt('SC_cocina_cond') + '@NMF@';
  str_out += 'SC_cocina#NMF#' + search_get_text('SC_cocina') + '@NMF@';
  str_out += 'SC_cocina_input_2#NMF#' + search_get_text('SC_cocina_input_2') + '@NMF@';
  str_out += 'SC_terraza_cond#NMF#' + search_get_sel_txt('SC_terraza_cond') + '@NMF@';
  str_out += 'SC_terraza#NMF#' + search_get_text('SC_terraza') + '@NMF@';
  str_out += 'SC_terraza_input_2#NMF#' + search_get_text('SC_terraza_input_2') + '@NMF@';
  str_out += 'SC_hservicio_cond#NMF#' + search_get_sel_txt('SC_hservicio_cond') + '@NMF@';
  str_out += 'SC_hservicio#NMF#' + search_get_text('SC_hservicio') + '@NMF@';
  str_out += 'SC_hservicio_input_2#NMF#' + search_get_text('SC_hservicio_input_2') + '@NMF@';
  str_out += 'SC_patio_cond#NMF#' + search_get_sel_txt('SC_patio_cond') + '@NMF@';
  str_out += 'SC_patio#NMF#' + search_get_text('SC_patio') + '@NMF@';
  str_out += 'SC_patio_input_2#NMF#' + search_get_text('SC_patio_input_2') + '@NMF@';
  str_out += 'SC_zlabores_cond#NMF#' + search_get_sel_txt('SC_zlabores_cond') + '@NMF@';
  str_out += 'SC_zlabores#NMF#' + search_get_text('SC_zlabores') + '@NMF@';
  str_out += 'SC_zlabores_input_2#NMF#' + search_get_text('SC_zlabores_input_2') + '@NMF@';
  str_out += 'SC_estudio_cond#NMF#' + search_get_sel_txt('SC_estudio_cond') + '@NMF@';
  str_out += 'SC_estudio#NMF#' + search_get_text('SC_estudio') + '@NMF@';
  str_out += 'SC_estudio_input_2#NMF#' + search_get_text('SC_estudio_input_2') + '@NMF@';
  str_out += 'SC_ascensor_cond#NMF#' + search_get_sel_txt('SC_ascensor_cond') + '@NMF@';
  str_out += 'SC_ascensor#NMF#' + search_get_text('SC_ascensor') + '@NMF@';
  str_out += 'SC_ascensor_input_2#NMF#' + search_get_text('SC_ascensor_input_2') + '@NMF@';
  str_out += 'SC_piscina_cond#NMF#' + search_get_sel_txt('SC_piscina_cond') + '@NMF@';
  str_out += 'SC_piscina#NMF#' + search_get_text('SC_piscina') + '@NMF@';
  str_out += 'SC_piscina_input_2#NMF#' + search_get_text('SC_piscina_input_2') + '@NMF@';
  str_out += 'SC_garaje_cond#NMF#' + search_get_sel_txt('SC_garaje_cond') + '@NMF@';
  str_out += 'SC_garaje#NMF#' + search_get_text('SC_garaje') + '@NMF@';
  str_out += 'SC_garaje_input_2#NMF#' + search_get_text('SC_garaje_input_2') + '@NMF@';
  str_out += 'SC_jardines_cond#NMF#' + search_get_sel_txt('SC_jardines_cond') + '@NMF@';
  str_out += 'SC_jardines#NMF#' + search_get_text('SC_jardines') + '@NMF@';
  str_out += 'SC_jardines_input_2#NMF#' + search_get_text('SC_jardines_input_2') + '@NMF@';
  str_out += 'SC_closet_cond#NMF#' + search_get_sel_txt('SC_closet_cond') + '@NMF@';
  str_out += 'SC_closet#NMF#' + search_get_text('SC_closet') + '@NMF@';
  str_out += 'SC_closet_input_2#NMF#' + search_get_text('SC_closet_input_2') + '@NMF@';
  str_out += 'SC_NM_operador#NMF#' + search_get_text('SC_NM_operador');
  str_out  = str_out.replace(/[+]/g, "__NM_PLUS__");
  str_out  = str_out.replace(/[&]/g, "__NM_AMP__");
  str_out  = str_out.replace(/[%]/g, "__NM_PRC__");
  var save_name = search_get_text('SC_nmgp_save_name_' + pos);
  var save_opt  = search_get_sel_txt('SC_nmgp_save_option_' + pos);
  ajax_save_filter(save_name, save_opt, str_out, pos);
 }
 function nm_submit_filter(obj_sel, pos)
 {
  index = obj_sel.selectedIndex;
  if (index == -1 || obj_sel.options[index].value == "") 
  {
      return false;
  }
  ajax_select_filter(obj_sel.options[index].value);
 }
 function nm_submit_filter_del(pos)
 {
  obj_sel = document.F1.elements['NM_filters_del_' + pos];
  index   = obj_sel.selectedIndex;
  if (index == -1 || obj_sel.options[index].value == "") 
  {
      return false;
  }
  parm = obj_sel.options[index].value;
  ajax_delete_filter(parm);
 }
 function search_get_select(obj_id)
 {
    var index = document.getElementById(obj_id).selectedIndex;
    if (index != -1) {
        return document.getElementById(obj_id).options[index].value;
    }
    else {
        return '';
    }
 }
 function search_get_selmult(obj_id)
 {
    var obj = document.getElementById(obj_id);
    var val = "_NM_array_";
    for (iSelect = 0; iSelect < obj.length; iSelect++)
    {
        if (obj[iSelect].selected)
        {
            val += "#NMARR#" + obj[iSelect].value;
        }
    }
    return val;
 }
 function search_get_Dselelect(obj_id)
 {
    var obj = document.getElementById(obj_id);
    var val = "_NM_array_";
    for (iSelect = 0; iSelect < obj.length; iSelect++)
    {
         val += "#NMARR#" + obj[iSelect].value;
    }
    return val;
 }
 function search_get_radio(obj_id)
 {
    var val  = "";
    if (document.getElementById(obj_id)) {
       var Nobj = document.getElementById(obj_id).name;
       var obj  = document.getElementsByName(Nobj);
       for (iRadio = 0; iRadio < obj.length; iRadio++) {
           if (obj[iRadio].checked) {
               val = obj[iRadio].value;
           }
       }
    }
    return val;
 }
 function search_get_checkbox(obj_id)
 {
    var val  = "_NM_array_";
    if (document.getElementById(obj_id)) {
       var Nobj = document.getElementById(obj_id).name;
       var obj  = document.getElementsByName(Nobj);
       if (!obj.length) {
           if (obj.checked) {
               val += "#NMARR#" + obj.value;
           }
       }
       else {
           for (iCheck = 0; iCheck < obj.length; iCheck++) {
               if (obj[iCheck].checked) {
                   val += "#NMARR#" + obj[iCheck].value;
               }
           }
       }
    }
    return val;
 }
 function search_get_text(obj_id)
 {
    var obj = document.getElementById(obj_id);
    return (obj) ? obj.value : '';
 }
 function search_get_sel_txt(obj_id)
 {
    var val = "";
    obj_part  = document.getElementById(obj_id);
    if (obj_part && obj_part.type.substr(0, 6) == 'select')
    {
        val = search_get_select(obj_id);
    }
    else
    {
        val = (obj_part) ? obj_part.value : '';
    }
    return val;
 }
 function search_get_html(obj_id)
 {
    var obj = document.getElementById(obj_id);
    return obj.innerHTML;
 }
function nm_open_popup(parms)
{
    NovaJanela = window.open (parms, '', 'resizable, scrollbars');
}
 </SCRIPT>
<script type="text/javascript">
 $(function() {
   $("#id_ac_propietario_id_propietario").autocomplete({
     minLength: 1,
     source: function (request, response) {
     $.ajax({
       url: "index.php",
       dataType: "json",
       data: {
          q: request.term,
          nmgp_opcao: "ajax_autocomp",
          nmgp_parms: "NM_ajax_opcao?#?autocomp_propietario_id_propietario",
          max_itens: "10",
          cod_desc: "N",
          script_case_init: <?php echo $this->Ini->sc_page ?>
        },
       success: function (data) {
         response(data);
       }
      });
    },
     select: function (event, ui) {
       $("#SC_propietario_id_propietario").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     focus: function (event, ui) {
       $("#SC_propietario_id_propietario").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     change: function (event, ui) {
       if (null == ui.item) {
          $("#SC_propietario_id_propietario").val( $(this).val() );
       }
     }
   });
   $("#id_ac_ubicacion_id_ubicacion").autocomplete({
     minLength: 1,
     source: function (request, response) {
     $.ajax({
       url: "index.php",
       dataType: "json",
       data: {
          q: request.term,
          nmgp_opcao: "ajax_autocomp",
          nmgp_parms: "NM_ajax_opcao?#?autocomp_ubicacion_id_ubicacion",
          max_itens: "10",
          cod_desc: "N",
          script_case_init: <?php echo $this->Ini->sc_page ?>
        },
       success: function (data) {
         response(data);
       }
      });
    },
     select: function (event, ui) {
       $("#SC_ubicacion_id_ubicacion").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     focus: function (event, ui) {
       $("#SC_ubicacion_id_ubicacion").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     change: function (event, ui) {
       if (null == ui.item) {
          $("#SC_ubicacion_id_ubicacion").val( $(this).val() );
       }
     }
   });
 });
</script>
 <FORM name="F1" action="./" method="post" target="_self"> 
 <INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
 <INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
 <INPUT type="hidden" name="nmgp_opcao" value="busca"> 
 <div id="idJSSpecChar" style="display:none;"></div>
 <div id="id_div_process" style="display: none; position: absolute"><table class="scFilterTable"><tr><td class="scFilterLabelOdd"><?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</td></tr></table></div>
 <div id="id_fatal_error" class="scFilterFieldOdd" style="display:none; position: absolute"></div>
<TABLE id="main_table" align="center" valign="top" >
<tr>
<td>
<div class="scFilterBorder">
  <div id="id_div_process_block" style="display: none; margin: 10px; whitespace: nowrap"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs'] ?>...</span></div>
<table cellspacing=0 cellpadding=0 width='100%'>
<?php
   }

   /**
    * @access  public
    * @global  string  $bprocessa  
    */
   /**
    * @access  public
    */
   function monta_cabecalho()
   {
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dashboard_info']['compact_mode'])
      {
          return;
      }
      $Str_date = strtolower($_SESSION['scriptcase']['reg_conf']['date_format']);
      $Lim   = strlen($Str_date);
      $Ult   = "";
      $Arr_D = array();
      for ($I = 0; $I < $Lim; $I++)
      {
          $Char = substr($Str_date, $I, 1);
          if ($Char != $Ult)
          {
              $Arr_D[] = $Char;
          }
          $Ult = $Char;
      }
      $Prim = true;
      $Str  = "";
      foreach ($Arr_D as $Cada_d)
      {
          $Str .= (!$Prim) ? $_SESSION['scriptcase']['reg_conf']['date_sep'] : "";
          $Str .= $Cada_d;
          $Prim = false;
      }
      $Str = str_replace("a", "Y", $Str);
      $Str = str_replace("y", "Y", $Str);
      $nm_data_fixa = date($Str); 
?>
 <TR align="center">
  <TD class="scFilterTableTd">
<style>
#lin1_col1 { padding-left:9px; padding-top:7px;  height:27px; overflow:hidden; text-align:left;}			 
#lin1_col2 { padding-right:9px; padding-top:7px; height:27px; text-align:right; overflow:hidden;   font-size:12px; font-weight:normal;}
</style>

<div style="width: 100%">
 <div class="scFilterHeader" style="height:11px; display: block; border-width:0px; "></div>
 <div style="height:37px; border-width:0px 0px 1px 0px;  border-style: dashed; border-color:#ddd; display: block">
 	<table style="width:100%; border-collapse:collapse; padding:0;">
    	<tr>
        	<td id="lin1_col1" class="scFilterHeaderFont"><span>LISTADO INMUEBLES</span></td>
            <td id="lin1_col2" class="scFilterHeaderFont"><span><?php echo $nm_data_fixa; ?></span></td>
        </tr>
    </table>		 
 </div>
</div>
  </TD>
 </TR>
<?php
   }

   /**
    * @access  public
    * @global  string  $nm_url_saida  $this->Ini->Nm_lang['pesq_global_nm_url_saida']
    * @global  integer  $nm_apl_dependente  $this->Ini->Nm_lang['pesq_global_nm_apl_dependente']
    * @global  string  $nmgp_parms  
    * @global  string  $bprocessa  $this->Ini->Nm_lang['pesq_global_bprocessa']
    */
   function monta_form()
   {
      global 
             $id_inmuebles_cond, $id_inmuebles,
             $area_id_zona_cond, $area_id_zona,
             $propietario_id_propietario_cond, $propietario_id_propietario, $propietario_id_propietario_autocomp,
             $ubicacion_id_ubicacion_cond, $ubicacion_id_ubicacion, $ubicacion_id_ubicacion_autocomp,
             $propiedad_id_propiedad_cond, $propiedad_id_propiedad,
             $direccion_cond, $direccion,
             $operacion_cond, $operacion,
             $correo_cond, $correo,
             $valor_cond, $valor, $valor_input_2,
             $admoninmueble_cond, $admoninmueble,
             $fechaingreso_cond, $fechaingreso, $fechaingreso_dia, $fechaingreso_mes, $fechaingreso_ano, $fechaingreso_input_2_dia, $fechaingreso_input_2_mes, $fechaingreso_input_2_ano,
             $estrato_cond, $estrato, $estrato_input_2,
             $metros_cond, $metros, $metros_input_2,
             $dormitorios_cond, $dormitorios, $dormitorios_input_2,
             $banos_cond, $banos, $banos_input_2,
             $llaves_cond, $llaves, $llaves_input_2,
             $sala_cond, $sala, $sala_input_2,
             $comedor_cond, $comedor, $comedor_input_2,
             $cocina_cond, $cocina, $cocina_input_2,
             $terraza_cond, $terraza, $terraza_input_2,
             $hservicio_cond, $hservicio, $hservicio_input_2,
             $patio_cond, $patio, $patio_input_2,
             $zlabores_cond, $zlabores, $zlabores_input_2,
             $estudio_cond, $estudio, $estudio_input_2,
             $ascensor_cond, $ascensor, $ascensor_input_2,
             $piscina_cond, $piscina, $piscina_input_2,
             $garaje_cond, $garaje, $garaje_input_2,
             $jardines_cond, $jardines, $jardines_input_2,
             $closet_cond, $closet, $closet_input_2,
             $nm_url_saida, $nm_apl_dependente, $nmgp_parms, $bprocessa, $nmgp_save_name, $NM_operador, $NM_filters, $nmgp_save_option, $NM_filters_del, $Script_BI;
      $Script_BI = "";
      $this->nmgp_botoes['clear'] = "on";
      $this->nmgp_botoes['save'] = "on";
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("grid_inmuebles", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
      {
          $this->aba_iframe = true;
      }
      $nmgp_tab_label = "";
      $delimitador = "##@@";
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']) && $bprocessa != "recarga" && $bprocessa != "save_form" && $bprocessa != "filter_save" && $bprocessa != "filter_delete")
      { 
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'] = NM_conv_charset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'], $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $id_inmuebles = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['id_inmuebles']; 
          $id_inmuebles_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['id_inmuebles_cond']; 
          $area_id_zona = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['area_id_zona']; 
          $area_id_zona_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['area_id_zona_cond']; 
          $propietario_id_propietario = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propietario_id_propietario']; 
          $propietario_id_propietario_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propietario_id_propietario_cond']; 
          $ubicacion_id_ubicacion = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ubicacion_id_ubicacion']; 
          $ubicacion_id_ubicacion_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ubicacion_id_ubicacion_cond']; 
          $propiedad_id_propiedad = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propiedad_id_propiedad']; 
          $propiedad_id_propiedad_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propiedad_id_propiedad_cond']; 
          $direccion = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['direccion']; 
          $direccion_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['direccion_cond']; 
          $operacion = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['operacion']; 
          $operacion_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['operacion_cond']; 
          $correo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['correo']; 
          $correo_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['correo_cond']; 
          $valor = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor']; 
          $valor_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor_input_2']; 
          $valor_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor_cond']; 
          $admoninmueble = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['admoninmueble']; 
          $admoninmueble_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['admoninmueble_cond']; 
          $fechaingreso_dia = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_dia']; 
          $fechaingreso_mes = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_mes']; 
          $fechaingreso_ano = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_ano']; 
          $fechaingreso_input_2_dia = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_dia']; 
          $fechaingreso_input_2_mes = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_mes']; 
          $fechaingreso_input_2_ano = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_ano']; 
          $fechaingreso_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_cond']; 
          $estrato = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato']; 
          $estrato_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato_input_2']; 
          $estrato_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato_cond']; 
          $metros = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros']; 
          $metros_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros_input_2']; 
          $metros_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros_cond']; 
          $dormitorios = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios']; 
          $dormitorios_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios_input_2']; 
          $dormitorios_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios_cond']; 
          $banos = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos']; 
          $banos_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos_input_2']; 
          $banos_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos_cond']; 
          $llaves = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves']; 
          $llaves_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves_input_2']; 
          $llaves_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves_cond']; 
          $sala = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala']; 
          $sala_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala_input_2']; 
          $sala_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala_cond']; 
          $comedor = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor']; 
          $comedor_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor_input_2']; 
          $comedor_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor_cond']; 
          $cocina = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina']; 
          $cocina_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina_input_2']; 
          $cocina_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina_cond']; 
          $terraza = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza']; 
          $terraza_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza_input_2']; 
          $terraza_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza_cond']; 
          $hservicio = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio']; 
          $hservicio_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio_input_2']; 
          $hservicio_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio_cond']; 
          $patio = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio']; 
          $patio_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio_input_2']; 
          $patio_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio_cond']; 
          $zlabores = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores']; 
          $zlabores_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores_input_2']; 
          $zlabores_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores_cond']; 
          $estudio = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio']; 
          $estudio_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio_input_2']; 
          $estudio_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio_cond']; 
          $ascensor = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor']; 
          $ascensor_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor_input_2']; 
          $ascensor_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor_cond']; 
          $piscina = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina']; 
          $piscina_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina_input_2']; 
          $piscina_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina_cond']; 
          $garaje = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje']; 
          $garaje_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje_input_2']; 
          $garaje_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje_cond']; 
          $jardines = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines']; 
          $jardines_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines_input_2']; 
          $jardines_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines_cond']; 
          $closet = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet']; 
          $closet_input_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet_input_2']; 
          $closet_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet_cond']; 
          $this->NM_operador = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['NM_operador']; 
          if (strtoupper($id_inmuebles_cond) != "II" && strtoupper($id_inmuebles_cond) != "QP" && strtoupper($id_inmuebles_cond) != "NP" && strtoupper($id_inmuebles_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($id_inmuebles, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($valor_cond) != "II" && strtoupper($valor_cond) != "QP" && strtoupper($valor_cond) != "NP" && strtoupper($valor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($valor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($valor_cond) != "II" && strtoupper($valor_cond) != "QP" && strtoupper($valor_cond) != "NP" && strtoupper($valor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($valor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($admoninmueble_cond) != "II" && strtoupper($admoninmueble_cond) != "QP" && strtoupper($admoninmueble_cond) != "NP" && strtoupper($admoninmueble_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($admoninmueble, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($estrato_cond) != "II" && strtoupper($estrato_cond) != "QP" && strtoupper($estrato_cond) != "NP" && strtoupper($estrato_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($estrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($estrato_cond) != "II" && strtoupper($estrato_cond) != "QP" && strtoupper($estrato_cond) != "NP" && strtoupper($estrato_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($estrato_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($metros_cond) != "II" && strtoupper($metros_cond) != "QP" && strtoupper($metros_cond) != "NP" && strtoupper($metros_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($metros, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($metros_cond) != "II" && strtoupper($metros_cond) != "QP" && strtoupper($metros_cond) != "NP" && strtoupper($metros_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($metros_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($dormitorios_cond) != "II" && strtoupper($dormitorios_cond) != "QP" && strtoupper($dormitorios_cond) != "NP" && strtoupper($dormitorios_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($dormitorios, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($dormitorios_cond) != "II" && strtoupper($dormitorios_cond) != "QP" && strtoupper($dormitorios_cond) != "NP" && strtoupper($dormitorios_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($dormitorios_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($banos_cond) != "II" && strtoupper($banos_cond) != "QP" && strtoupper($banos_cond) != "NP" && strtoupper($banos_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($banos, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($banos_cond) != "II" && strtoupper($banos_cond) != "QP" && strtoupper($banos_cond) != "NP" && strtoupper($banos_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($banos_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($llaves_cond) != "II" && strtoupper($llaves_cond) != "QP" && strtoupper($llaves_cond) != "NP" && strtoupper($llaves_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($llaves, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($llaves_cond) != "II" && strtoupper($llaves_cond) != "QP" && strtoupper($llaves_cond) != "NP" && strtoupper($llaves_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($llaves_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($sala_cond) != "II" && strtoupper($sala_cond) != "QP" && strtoupper($sala_cond) != "NP" && strtoupper($sala_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($sala, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($sala_cond) != "II" && strtoupper($sala_cond) != "QP" && strtoupper($sala_cond) != "NP" && strtoupper($sala_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($sala_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($comedor_cond) != "II" && strtoupper($comedor_cond) != "QP" && strtoupper($comedor_cond) != "NP" && strtoupper($comedor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($comedor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($comedor_cond) != "II" && strtoupper($comedor_cond) != "QP" && strtoupper($comedor_cond) != "NP" && strtoupper($comedor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($comedor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($cocina_cond) != "II" && strtoupper($cocina_cond) != "QP" && strtoupper($cocina_cond) != "NP" && strtoupper($cocina_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($cocina, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($cocina_cond) != "II" && strtoupper($cocina_cond) != "QP" && strtoupper($cocina_cond) != "NP" && strtoupper($cocina_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($cocina_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($terraza_cond) != "II" && strtoupper($terraza_cond) != "QP" && strtoupper($terraza_cond) != "NP" && strtoupper($terraza_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($terraza, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($terraza_cond) != "II" && strtoupper($terraza_cond) != "QP" && strtoupper($terraza_cond) != "NP" && strtoupper($terraza_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($terraza_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($patio_cond) != "II" && strtoupper($patio_cond) != "QP" && strtoupper($patio_cond) != "NP" && strtoupper($patio_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($patio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($patio_cond) != "II" && strtoupper($patio_cond) != "QP" && strtoupper($patio_cond) != "NP" && strtoupper($patio_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($patio_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($zlabores_cond) != "II" && strtoupper($zlabores_cond) != "QP" && strtoupper($zlabores_cond) != "NP" && strtoupper($zlabores_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($zlabores, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($zlabores_cond) != "II" && strtoupper($zlabores_cond) != "QP" && strtoupper($zlabores_cond) != "NP" && strtoupper($zlabores_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($zlabores_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($ascensor_cond) != "II" && strtoupper($ascensor_cond) != "QP" && strtoupper($ascensor_cond) != "NP" && strtoupper($ascensor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($ascensor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($ascensor_cond) != "II" && strtoupper($ascensor_cond) != "QP" && strtoupper($ascensor_cond) != "NP" && strtoupper($ascensor_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($ascensor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($piscina_cond) != "II" && strtoupper($piscina_cond) != "QP" && strtoupper($piscina_cond) != "NP" && strtoupper($piscina_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($piscina, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($piscina_cond) != "II" && strtoupper($piscina_cond) != "QP" && strtoupper($piscina_cond) != "NP" && strtoupper($piscina_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($piscina_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($garaje_cond) != "II" && strtoupper($garaje_cond) != "QP" && strtoupper($garaje_cond) != "NP" && strtoupper($garaje_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($garaje, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($garaje_cond) != "II" && strtoupper($garaje_cond) != "QP" && strtoupper($garaje_cond) != "NP" && strtoupper($garaje_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($garaje_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($jardines_cond) != "II" && strtoupper($jardines_cond) != "QP" && strtoupper($jardines_cond) != "NP" && strtoupper($jardines_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($jardines, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($jardines_cond) != "II" && strtoupper($jardines_cond) != "QP" && strtoupper($jardines_cond) != "NP" && strtoupper($jardines_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($jardines_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($closet_cond) != "II" && strtoupper($closet_cond) != "QP" && strtoupper($closet_cond) != "NP" && strtoupper($closet_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($closet, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          if (strtoupper($closet_cond) != "II" && strtoupper($closet_cond) != "QP" && strtoupper($closet_cond) != "NP" && strtoupper($closet_cond) != "IN") 
          { 
              nmgp_Form_Num_Val($closet_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
      } 
      if (!isset($id_inmuebles_cond) || empty($id_inmuebles_cond))
      {
         $id_inmuebles_cond = "eq";
      }
      if (!isset($area_id_zona_cond) || empty($area_id_zona_cond))
      {
         $area_id_zona_cond = "eq";
      }
      if (!isset($propietario_id_propietario_cond) || empty($propietario_id_propietario_cond))
      {
         $propietario_id_propietario_cond = "eq";
      }
      if (!isset($ubicacion_id_ubicacion_cond) || empty($ubicacion_id_ubicacion_cond))
      {
         $ubicacion_id_ubicacion_cond = "eq";
      }
      if (!isset($propiedad_id_propiedad_cond) || empty($propiedad_id_propiedad_cond))
      {
         $propiedad_id_propiedad_cond = "eq";
      }
      if (!isset($direccion_cond) || empty($direccion_cond))
      {
         $direccion_cond = "eq";
      }
      if (!isset($operacion_cond) || empty($operacion_cond))
      {
         $operacion_cond = "eq";
      }
      if (!isset($correo_cond) || empty($correo_cond))
      {
         $correo_cond = "eq";
      }
      if (!isset($valor_cond) || empty($valor_cond))
      {
         $valor_cond = "eq";
      }
      if (!isset($admoninmueble_cond) || empty($admoninmueble_cond))
      {
         $admoninmueble_cond = "eq";
      }
      if (!isset($fechaingreso_cond) || empty($fechaingreso_cond))
      {
         $fechaingreso_cond = "eq";
      }
      if (!isset($estrato_cond) || empty($estrato_cond))
      {
         $estrato_cond = "eq";
      }
      if (!isset($metros_cond) || empty($metros_cond))
      {
         $metros_cond = "eq";
      }
      if (!isset($dormitorios_cond) || empty($dormitorios_cond))
      {
         $dormitorios_cond = "eq";
      }
      if (!isset($banos_cond) || empty($banos_cond))
      {
         $banos_cond = "eq";
      }
      if (!isset($llaves_cond) || empty($llaves_cond))
      {
         $llaves_cond = "eq";
      }
      if (!isset($sala_cond) || empty($sala_cond))
      {
         $sala_cond = "eq";
      }
      if (!isset($comedor_cond) || empty($comedor_cond))
      {
         $comedor_cond = "eq";
      }
      if (!isset($cocina_cond) || empty($cocina_cond))
      {
         $cocina_cond = "eq";
      }
      if (!isset($terraza_cond) || empty($terraza_cond))
      {
         $terraza_cond = "eq";
      }
      if (!isset($hservicio_cond) || empty($hservicio_cond))
      {
         $hservicio_cond = "eq";
      }
      if (!isset($patio_cond) || empty($patio_cond))
      {
         $patio_cond = "eq";
      }
      if (!isset($zlabores_cond) || empty($zlabores_cond))
      {
         $zlabores_cond = "eq";
      }
      if (!isset($estudio_cond) || empty($estudio_cond))
      {
         $estudio_cond = "eq";
      }
      if (!isset($ascensor_cond) || empty($ascensor_cond))
      {
         $ascensor_cond = "eq";
      }
      if (!isset($piscina_cond) || empty($piscina_cond))
      {
         $piscina_cond = "eq";
      }
      if (!isset($garaje_cond) || empty($garaje_cond))
      {
         $garaje_cond = "eq";
      }
      if (!isset($jardines_cond) || empty($jardines_cond))
      {
         $jardines_cond = "eq";
      }
      if (!isset($closet_cond) || empty($closet_cond))
      {
         $closet_cond = "eq";
      }
      $display_aberto  = "style=display:";
      $display_fechado = "style=display:none";
      $opc_hide_input = array("nu","nn","ep","ne");
      $str_hide_id_inmuebles = (in_array($id_inmuebles_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_area_id_zona = (in_array($area_id_zona_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_propietario_id_propietario = (in_array($propietario_id_propietario_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_ubicacion_id_ubicacion = (in_array($ubicacion_id_ubicacion_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_propiedad_id_propiedad = (in_array($propiedad_id_propiedad_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_direccion = (in_array($direccion_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_operacion = (in_array($operacion_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_correo = (in_array($correo_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_valor = (in_array($valor_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_admoninmueble = (in_array($admoninmueble_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_fechaingreso = (in_array($fechaingreso_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_estrato = (in_array($estrato_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_metros = (in_array($metros_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_dormitorios = (in_array($dormitorios_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_banos = (in_array($banos_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_llaves = (in_array($llaves_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_sala = (in_array($sala_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_comedor = (in_array($comedor_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_cocina = (in_array($cocina_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_terraza = (in_array($terraza_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_hservicio = (in_array($hservicio_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_patio = (in_array($patio_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_zlabores = (in_array($zlabores_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_estudio = (in_array($estudio_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_ascensor = (in_array($ascensor_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_piscina = (in_array($piscina_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_garaje = (in_array($garaje_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_jardines = (in_array($jardines_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_closet = (in_array($closet_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;

      $str_display_id_inmuebles = ('bw' == $id_inmuebles_cond) ? $display_aberto : $display_fechado;
      $str_display_area_id_zona = ('bw' == $area_id_zona_cond) ? $display_aberto : $display_fechado;
      $str_display_propietario_id_propietario = ('bw' == $propietario_id_propietario_cond) ? $display_aberto : $display_fechado;
      $str_display_ubicacion_id_ubicacion = ('bw' == $ubicacion_id_ubicacion_cond) ? $display_aberto : $display_fechado;
      $str_display_propiedad_id_propiedad = ('bw' == $propiedad_id_propiedad_cond) ? $display_aberto : $display_fechado;
      $str_display_direccion = ('bw' == $direccion_cond) ? $display_aberto : $display_fechado;
      $str_display_operacion = ('bw' == $operacion_cond) ? $display_aberto : $display_fechado;
      $str_display_correo = ('bw' == $correo_cond) ? $display_aberto : $display_fechado;
      $str_display_valor = ('bw' == $valor_cond) ? $display_aberto : $display_fechado;
      $str_display_admoninmueble = ('bw' == $admoninmueble_cond) ? $display_aberto : $display_fechado;
      $str_display_fechaingreso = ('bw' == $fechaingreso_cond) ? $display_aberto : $display_fechado;
      $str_display_estrato = ('bw' == $estrato_cond) ? $display_aberto : $display_fechado;
      $str_display_metros = ('bw' == $metros_cond) ? $display_aberto : $display_fechado;
      $str_display_dormitorios = ('bw' == $dormitorios_cond) ? $display_aberto : $display_fechado;
      $str_display_banos = ('bw' == $banos_cond) ? $display_aberto : $display_fechado;
      $str_display_llaves = ('bw' == $llaves_cond) ? $display_aberto : $display_fechado;
      $str_display_sala = ('bw' == $sala_cond) ? $display_aberto : $display_fechado;
      $str_display_comedor = ('bw' == $comedor_cond) ? $display_aberto : $display_fechado;
      $str_display_cocina = ('bw' == $cocina_cond) ? $display_aberto : $display_fechado;
      $str_display_terraza = ('bw' == $terraza_cond) ? $display_aberto : $display_fechado;
      $str_display_hservicio = ('bw' == $hservicio_cond) ? $display_aberto : $display_fechado;
      $str_display_patio = ('bw' == $patio_cond) ? $display_aberto : $display_fechado;
      $str_display_zlabores = ('bw' == $zlabores_cond) ? $display_aberto : $display_fechado;
      $str_display_estudio = ('bw' == $estudio_cond) ? $display_aberto : $display_fechado;
      $str_display_ascensor = ('bw' == $ascensor_cond) ? $display_aberto : $display_fechado;
      $str_display_piscina = ('bw' == $piscina_cond) ? $display_aberto : $display_fechado;
      $str_display_garaje = ('bw' == $garaje_cond) ? $display_aberto : $display_fechado;
      $str_display_jardines = ('bw' == $jardines_cond) ? $display_aberto : $display_fechado;
      $str_display_closet = ('bw' == $closet_cond) ? $display_aberto : $display_fechado;

      if (!isset($id_inmuebles) || $id_inmuebles == "")
      {
          $id_inmuebles = "";
      }
      if (isset($id_inmuebles) && !empty($id_inmuebles))
      {
         $tmp_pos = strpos($id_inmuebles, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $id_inmuebles = substr($id_inmuebles, 0, $tmp_pos);
         }
      }
      if (!isset($area_id_zona) || $area_id_zona == "")
      {
          $area_id_zona = "";
      }
      if (isset($area_id_zona) && !empty($area_id_zona))
      {
         $tmp_pos = strpos($area_id_zona, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $area_id_zona = substr($area_id_zona, 0, $tmp_pos);
         }
      }
      if (!isset($propietario_id_propietario) || $propietario_id_propietario == "")
      {
          $propietario_id_propietario = "";
      }
      if (isset($propietario_id_propietario) && !empty($propietario_id_propietario))
      {
         $tmp_pos = strpos($propietario_id_propietario, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $propietario_id_propietario = substr($propietario_id_propietario, 0, $tmp_pos);
         }
      }
      if (!isset($ubicacion_id_ubicacion) || $ubicacion_id_ubicacion == "")
      {
          $ubicacion_id_ubicacion = "";
      }
      if (isset($ubicacion_id_ubicacion) && !empty($ubicacion_id_ubicacion))
      {
         $tmp_pos = strpos($ubicacion_id_ubicacion, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $ubicacion_id_ubicacion = substr($ubicacion_id_ubicacion, 0, $tmp_pos);
         }
      }
      if (!isset($propiedad_id_propiedad) || $propiedad_id_propiedad == "")
      {
          $propiedad_id_propiedad = "";
      }
      if (isset($propiedad_id_propiedad) && !empty($propiedad_id_propiedad))
      {
         $tmp_pos = strpos($propiedad_id_propiedad, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $propiedad_id_propiedad = substr($propiedad_id_propiedad, 0, $tmp_pos);
         }
      }
      if (!isset($direccion) || $direccion == "")
      {
          $direccion = "";
      }
      if (isset($direccion) && !empty($direccion))
      {
         $tmp_pos = strpos($direccion, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $direccion = substr($direccion, 0, $tmp_pos);
         }
      }
      if (!isset($operacion) || $operacion == "")
      {
          $operacion = "";
      }
      if (isset($operacion) && !empty($operacion))
      {
         $tmp_pos = strpos($operacion, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $operacion = substr($operacion, 0, $tmp_pos);
         }
      }
      if (!isset($correo) || $correo == "")
      {
          $correo = "";
      }
      if (isset($correo) && !empty($correo))
      {
         $tmp_pos = strpos($correo, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $correo = substr($correo, 0, $tmp_pos);
         }
      }
      if (!isset($valor) || $valor == "")
      {
          $valor = "";
      }
      if (isset($valor) && !empty($valor))
      {
         $tmp_pos = strpos($valor, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $valor = substr($valor, 0, $tmp_pos);
         }
      }
      if (!isset($admoninmueble) || $admoninmueble == "")
      {
          $admoninmueble = "";
      }
      if (isset($admoninmueble) && !empty($admoninmueble))
      {
         $tmp_pos = strpos($admoninmueble, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $admoninmueble = substr($admoninmueble, 0, $tmp_pos);
         }
      }
      if (!isset($fechaingreso) || $fechaingreso == "")
      {
          $fechaingreso = "";
      }
      if (isset($fechaingreso) && !empty($fechaingreso))
      {
         $tmp_pos = strpos($fechaingreso, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $fechaingreso = substr($fechaingreso, 0, $tmp_pos);
         }
      }
      if (!isset($estrato) || $estrato == "")
      {
          $estrato = "";
      }
      if (isset($estrato) && !empty($estrato))
      {
         $tmp_pos = strpos($estrato, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $estrato = substr($estrato, 0, $tmp_pos);
         }
      }
      if (!isset($metros) || $metros == "")
      {
          $metros = "";
      }
      if (isset($metros) && !empty($metros))
      {
         $tmp_pos = strpos($metros, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $metros = substr($metros, 0, $tmp_pos);
         }
      }
      if (!isset($dormitorios) || $dormitorios == "")
      {
          $dormitorios = "";
      }
      if (isset($dormitorios) && !empty($dormitorios))
      {
         $tmp_pos = strpos($dormitorios, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $dormitorios = substr($dormitorios, 0, $tmp_pos);
         }
      }
      if (!isset($banos) || $banos == "")
      {
          $banos = "";
      }
      if (isset($banos) && !empty($banos))
      {
         $tmp_pos = strpos($banos, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $banos = substr($banos, 0, $tmp_pos);
         }
      }
      if (!isset($llaves) || $llaves == "")
      {
          $llaves = "";
      }
      if (isset($llaves) && !empty($llaves))
      {
         $tmp_pos = strpos($llaves, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $llaves = substr($llaves, 0, $tmp_pos);
         }
      }
      if (!isset($sala) || $sala == "")
      {
          $sala = "";
      }
      if (isset($sala) && !empty($sala))
      {
         $tmp_pos = strpos($sala, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $sala = substr($sala, 0, $tmp_pos);
         }
      }
      if (!isset($comedor) || $comedor == "")
      {
          $comedor = "";
      }
      if (isset($comedor) && !empty($comedor))
      {
         $tmp_pos = strpos($comedor, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $comedor = substr($comedor, 0, $tmp_pos);
         }
      }
      if (!isset($cocina) || $cocina == "")
      {
          $cocina = "";
      }
      if (isset($cocina) && !empty($cocina))
      {
         $tmp_pos = strpos($cocina, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $cocina = substr($cocina, 0, $tmp_pos);
         }
      }
      if (!isset($terraza) || $terraza == "")
      {
          $terraza = "";
      }
      if (isset($terraza) && !empty($terraza))
      {
         $tmp_pos = strpos($terraza, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $terraza = substr($terraza, 0, $tmp_pos);
         }
      }
      if (!isset($hservicio) || $hservicio == "")
      {
          $hservicio = "";
      }
      if (isset($hservicio) && !empty($hservicio))
      {
         $tmp_pos = strpos($hservicio, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $hservicio = substr($hservicio, 0, $tmp_pos);
         }
      }
      if (!isset($patio) || $patio == "")
      {
          $patio = "";
      }
      if (isset($patio) && !empty($patio))
      {
         $tmp_pos = strpos($patio, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $patio = substr($patio, 0, $tmp_pos);
         }
      }
      if (!isset($zlabores) || $zlabores == "")
      {
          $zlabores = "";
      }
      if (isset($zlabores) && !empty($zlabores))
      {
         $tmp_pos = strpos($zlabores, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $zlabores = substr($zlabores, 0, $tmp_pos);
         }
      }
      if (!isset($estudio) || $estudio == "")
      {
          $estudio = "";
      }
      if (isset($estudio) && !empty($estudio))
      {
         $tmp_pos = strpos($estudio, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $estudio = substr($estudio, 0, $tmp_pos);
         }
      }
      if (!isset($ascensor) || $ascensor == "")
      {
          $ascensor = "";
      }
      if (isset($ascensor) && !empty($ascensor))
      {
         $tmp_pos = strpos($ascensor, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $ascensor = substr($ascensor, 0, $tmp_pos);
         }
      }
      if (!isset($piscina) || $piscina == "")
      {
          $piscina = "";
      }
      if (isset($piscina) && !empty($piscina))
      {
         $tmp_pos = strpos($piscina, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $piscina = substr($piscina, 0, $tmp_pos);
         }
      }
      if (!isset($garaje) || $garaje == "")
      {
          $garaje = "";
      }
      if (isset($garaje) && !empty($garaje))
      {
         $tmp_pos = strpos($garaje, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $garaje = substr($garaje, 0, $tmp_pos);
         }
      }
      if (!isset($jardines) || $jardines == "")
      {
          $jardines = "";
      }
      if (isset($jardines) && !empty($jardines))
      {
         $tmp_pos = strpos($jardines, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $jardines = substr($jardines, 0, $tmp_pos);
         }
      }
      if (!isset($closet) || $closet == "")
      {
          $closet = "";
      }
      if (isset($closet) && !empty($closet))
      {
         $tmp_pos = strpos($closet, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $closet = substr($closet, 0, $tmp_pos);
         }
      }
?>
 <TR align="center">
  <TD class="scFilterTableTd">
   <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
   <TR valign="top" >
  <TD width="100%" height="">
   <TABLE class="scFilterTable" id="hidden_bloco_0" valign="top" width="100%" style="height: 100%;">
   <tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['id_inmuebles'])) ? $this->New_label['id_inmuebles'] : "COD."; ?></TD>
      
      <INPUT type="hidden" id="SC_id_inmuebles_cond" name="id_inmuebles_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_id_inmuebles" <?php echo $str_hide_id_inmuebles?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['id_inmuebles'])) ? $this->New_label['id_inmuebles'] : "COD.";
 $nmgp_tab_label .= "id_inmuebles?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_id_inmuebles" name="id_inmuebles" value="<?php echo NM_encode_input($id_inmuebles) ?>" size=20 alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['area_id_zona'])) ? $this->New_label['area_id_zona'] : "ZONA"; ?></TD>
      
      <INPUT type="hidden" id="SC_area_id_zona_cond" name="area_id_zona_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_area_id_zona" <?php echo $str_hide_area_id_zona?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['area_id_zona'])) ? $this->New_label['area_id_zona'] : "ZONA";
 $nmgp_tab_label .= "area_id_zona?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>

<?php
      $area_id_zona_look = substr($this->Db->qstr($area_id_zona), 1, -1); 
      $nmgp_def_dados = "" ; 
      $nm_comando = "SELECT ID_Zona, Zona  FROM area  ORDER BY Zona"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['area_id_zona'] = array();
         while (!$rs->EOF) 
         { 
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['area_id_zona'][] = trim($rs->fields[0]);
            $nmgp_def_dados .= trim($rs->fields[1]) . "?#?" ; 
            $nmgp_def_dados .= trim($rs->fields[0]) . "?#?N?@?" ; 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
?>
   <span id="idAjaxSelect_area_id_zona">
      <SELECT class="scFilterObjectOdd" id="SC_area_id_zona" name="area_id_zona"  size="1">
       <OPTION value="">Escoger...</OPTION>
<?php
      $nm_opcoesx = str_replace("?#?@?#?", "?#?@ ?#?", $nmgp_def_dados);
      $nm_opcoes  = explode("?@?", $nm_opcoesx);
      foreach ($nm_opcoes as $nm_opcao)
      {
         if (!empty($nm_opcao))
         {
            $temp_bug_list = explode("?#?", $nm_opcao);
            list($nm_opc_val, $nm_opc_cod, $nm_opc_sel) = $temp_bug_list;
            if ($nm_opc_cod == "@ ") {$nm_opc_cod = trim($nm_opc_cod); }
            if ("" != $area_id_zona)
            {
                    $area_id_zona_sel = ($nm_opc_cod === $area_id_zona) ? "selected" : "";
            }
            else
            {
               $area_id_zona_sel = ("S" == $nm_opc_sel) ? "selected" : "";
            }
            $nm_sc_valor = $nm_opc_val;
            $nm_opc_val = $nm_sc_valor;
?>
       <OPTION value="<?php echo NM_encode_input($nm_opc_cod . $delimitador . $nm_opc_val); ?>" <?php echo $area_id_zona_sel; ?>><?php echo $nm_opc_val; ?></OPTION>
<?php
         }
      }
?>
      </SELECT>
   </span>
<?php
?>
        
        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['propietario_id_propietario'])) ? $this->New_label['propietario_id_propietario'] : "PROPIETARIO"; ?></TD>
      
      <INPUT type="hidden" id="SC_propietario_id_propietario_cond" name="propietario_id_propietario_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_propietario_id_propietario" <?php echo $str_hide_propietario_id_propietario?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['propietario_id_propietario'])) ? $this->New_label['propietario_id_propietario'] : "PROPIETARIO";
 $nmgp_tab_label .= "propietario_id_propietario?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<?php
      if ($propietario_id_propietario != "")
      {
      if ($this->NM_case_insensitive)
      {
          $propietario_id_propietario = sc_strtoupper($propietario_id_propietario);
      }
      $propietario_id_propietario_look = substr($this->Db->qstr($propietario_id_propietario), 1, -1); 
      $nmgp_def_dados = array(); 
   if (is_numeric($propietario_id_propietario))
   { 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      else
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = trim($rs->fields[0]);
            $cmp2 = trim($rs->fields[1]);
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
   } 
      }
      if (isset($nmgp_def_dados[0][$propietario_id_propietario]))
      {
          $sAutocompValue = $nmgp_def_dados[0][$propietario_id_propietario];
      }
      else
      {
          $sAutocompValue = $propietario_id_propietario;
      }
?>
<INPUT  type="text" id="SC_propietario_id_propietario" name="propietario_id_propietario" value="<?php echo NM_encode_input($propietario_id_propietario) ?>" size=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" style="display: none">
<input class="sc-js-input scFilterObjectEven" type="text" id="id_ac_propietario_id_propietario" name="propietario_id_propietario_autocomp" size="30" value="<?php echo NM_encode_input($sAutocompValue); ?>" alt="{datatype: 'text', maxLength: 30, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}">


        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['ubicacion_id_ubicacion'])) ? $this->New_label['ubicacion_id_ubicacion'] : "MUNICIPIO"; ?></TD>
      
      <INPUT type="hidden" id="SC_ubicacion_id_ubicacion_cond" name="ubicacion_id_ubicacion_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_ubicacion_id_ubicacion" <?php echo $str_hide_ubicacion_id_ubicacion?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['ubicacion_id_ubicacion'])) ? $this->New_label['ubicacion_id_ubicacion'] : "MUNICIPIO";
 $nmgp_tab_label .= "ubicacion_id_ubicacion?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<?php
      if ($ubicacion_id_ubicacion != "")
      {
      if ($this->NM_case_insensitive)
      {
          $ubicacion_id_ubicacion = sc_strtoupper($ubicacion_id_ubicacion);
      }
      $ubicacion_id_ubicacion_look = substr($this->Db->qstr($ubicacion_id_ubicacion), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select idmunicipios, nombremunicipio from municipio where idmunicipios = '$ubicacion_id_ubicacion_look' order by nombremunicipio"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = trim($rs->fields[0]);
            $cmp2 = trim($rs->fields[1]);
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
      }
      if (isset($nmgp_def_dados[0][$ubicacion_id_ubicacion]))
      {
          $sAutocompValue = $nmgp_def_dados[0][$ubicacion_id_ubicacion];
      }
      else
      {
          $sAutocompValue = $ubicacion_id_ubicacion;
      }
?>
<INPUT  type="text" id="SC_ubicacion_id_ubicacion" name="ubicacion_id_ubicacion" value="<?php echo NM_encode_input($ubicacion_id_ubicacion) ?>" size=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" style="display: none">
<input class="sc-js-input scFilterObjectEven" type="text" id="id_ac_ubicacion_id_ubicacion" name="ubicacion_id_ubicacion_autocomp" size="30" value="<?php echo NM_encode_input($sAutocompValue); ?>" alt="{datatype: 'text', maxLength: 30, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}">


        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['propiedad_id_propiedad'])) ? $this->New_label['propiedad_id_propiedad'] : "TIPO DE INMUEBLE"; ?></TD>
      
      <INPUT type="hidden" id="SC_propiedad_id_propiedad_cond" name="propiedad_id_propiedad_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_propiedad_id_propiedad" <?php echo $str_hide_propiedad_id_propiedad?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['propiedad_id_propiedad'])) ? $this->New_label['propiedad_id_propiedad'] : "TIPO DE INMUEBLE";
 $nmgp_tab_label .= "propiedad_id_propiedad?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>

<?php
      $propiedad_id_propiedad_look = substr($this->Db->qstr($propiedad_id_propiedad), 1, -1); 
      $nmgp_def_dados = "" ; 
      $nm_comando = "SELECT ID_PROPIEDAD, TIPO  FROM propiedad  ORDER BY TIPO"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['propiedad_id_propiedad'] = array();
         while (!$rs->EOF) 
         { 
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['propiedad_id_propiedad'][] = trim($rs->fields[0]);
            $nmgp_def_dados .= trim($rs->fields[1]) . "?#?" ; 
            $nmgp_def_dados .= trim($rs->fields[0]) . "?#?N?@?" ; 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
?>
   <span id="idAjaxSelect_propiedad_id_propiedad">
      <SELECT class="scFilterObjectOdd" id="SC_propiedad_id_propiedad" name="propiedad_id_propiedad"  size="1">
       <OPTION value="">Escoger...</OPTION>
<?php
      $nm_opcoesx = str_replace("?#?@?#?", "?#?@ ?#?", $nmgp_def_dados);
      $nm_opcoes  = explode("?@?", $nm_opcoesx);
      foreach ($nm_opcoes as $nm_opcao)
      {
         if (!empty($nm_opcao))
         {
            $temp_bug_list = explode("?#?", $nm_opcao);
            list($nm_opc_val, $nm_opc_cod, $nm_opc_sel) = $temp_bug_list;
            if ($nm_opc_cod == "@ ") {$nm_opc_cod = trim($nm_opc_cod); }
            if ("" != $propiedad_id_propiedad)
            {
                    $propiedad_id_propiedad_sel = ($nm_opc_cod === $propiedad_id_propiedad) ? "selected" : "";
            }
            else
            {
               $propiedad_id_propiedad_sel = ("S" == $nm_opc_sel) ? "selected" : "";
            }
            $nm_sc_valor = $nm_opc_val;
            $nm_opc_val = $nm_sc_valor;
?>
       <OPTION value="<?php echo NM_encode_input($nm_opc_cod . $delimitador . $nm_opc_val); ?>" <?php echo $propiedad_id_propiedad_sel; ?>><?php echo $nm_opc_val; ?></OPTION>
<?php
         }
      }
?>
      </SELECT>
   </span>
<?php
?>
        
        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "DIRECCION"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_direccion_cond" name="direccion_cond" onChange="nm_campos_between(document.getElementById('id_vis_direccion'), this, 'direccion')">
       <OPTION value="eq" <?php if ("eq" == $direccion_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="ii" <?php if ("ii" == $direccion_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_stts_with'] ?></OPTION>
       <OPTION value="qp" <?php if ("qp" == $direccion_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_like'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_direccion" <?php echo $str_hide_direccion?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "DIRECCION";
 $nmgp_tab_label .= "direccion?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_direccion" name="direccion" value="<?php echo NM_encode_input($direccion) ?>" size=50 alt="{datatype: 'text', maxLength: 255, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['operacion'])) ? $this->New_label['operacion'] : "TIPO DE OPERACION"; ?></TD>
      
      <INPUT type="hidden" id="SC_operacion_cond" name="operacion_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_operacion" <?php echo $str_hide_operacion?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['operacion'])) ? $this->New_label['operacion'] : "TIPO DE OPERACION";
 $nmgp_tab_label .= "operacion?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>

<?php
      $operacion_look = substr($this->Db->qstr($operacion), 1, -1); 
      $nmgp_def_dados = "" ; 
      $nm_comando = "SELECT id_operacion, nombre  FROM operacion  ORDER BY nombre"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['operacion'] = array();
         while (!$rs->EOF) 
         { 
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['operacion'][] = trim($rs->fields[0]);
            $nmgp_def_dados .= trim($rs->fields[1]) . "?#?" ; 
            $nmgp_def_dados .= trim($rs->fields[0]) . "?#?N?@?" ; 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
?>
   <span id="idAjaxSelect_operacion">
      <SELECT class="scFilterObjectEven" id="SC_operacion" name="operacion"  size="1">
       <OPTION value="">Escoger...</OPTION>
<?php
      $nm_opcoesx = str_replace("?#?@?#?", "?#?@ ?#?", $nmgp_def_dados);
      $nm_opcoes  = explode("?@?", $nm_opcoesx);
      foreach ($nm_opcoes as $nm_opcao)
      {
         if (!empty($nm_opcao))
         {
            $temp_bug_list = explode("?#?", $nm_opcao);
            list($nm_opc_val, $nm_opc_cod, $nm_opc_sel) = $temp_bug_list;
            if ($nm_opc_cod == "@ ") {$nm_opc_cod = trim($nm_opc_cod); }
            if ("" != $operacion)
            {
                    $operacion_sel = ($nm_opc_cod === $operacion) ? "selected" : "";
            }
            else
            {
               $operacion_sel = ("S" == $nm_opc_sel) ? "selected" : "";
            }
            $nm_sc_valor = $nm_opc_val;
            $nm_opc_val = $nm_sc_valor;
?>
       <OPTION value="<?php echo NM_encode_input($nm_opc_cod . $delimitador . $nm_opc_val); ?>" <?php echo $operacion_sel; ?>><?php echo $nm_opc_val; ?></OPTION>
<?php
         }
      }
?>
      </SELECT>
   </span>
<?php
?>
        
        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['correo'])) ? $this->New_label['correo'] : "Correo"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_correo_cond" name="correo_cond" onChange="nm_campos_between(document.getElementById('id_vis_correo'), this, 'correo')">
       <OPTION value="eq" <?php if ("eq" == $correo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="ii" <?php if ("ii" == $correo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_stts_with'] ?></OPTION>
       <OPTION value="qp" <?php if ("qp" == $correo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_like'] ?></OPTION>
       <OPTION value="df" <?php if ("df" == $correo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_dife'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_correo" <?php echo $str_hide_correo?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['correo'])) ? $this->New_label['correo'] : "Correo";
 $nmgp_tab_label .= "correo?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_correo" name="correo" value="<?php echo NM_encode_input($correo) ?>" size=10 alt="{datatype: 'text', maxLength: 20, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" class="sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['valor'])) ? $this->New_label['valor'] : "VR.ARRIENDO"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_valor_cond" name="valor_cond" onChange="nm_campos_between(document.getElementById('id_vis_valor'), this, 'valor')">
       <OPTION value="eq" <?php if ("eq" == $valor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $valor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_valor" <?php echo $str_hide_valor?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['valor'])) ? $this->New_label['valor'] : "VR.ARRIENDO";
 $nmgp_tab_label .= "valor?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_valor" name="valor" value="<?php echo NM_encode_input($valor) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_valor"  <?php echo $str_display_valor; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_valor_input_2" name="valor_input_2" value="<?php echo NM_encode_input($valor_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['admoninmueble'])) ? $this->New_label['admoninmueble'] : "VR. ADMON"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_admoninmueble_cond" name="admoninmueble_cond" onChange="nm_campos_between(document.getElementById('id_vis_admoninmueble'), this, 'admoninmueble')">
       <OPTION value="eq" <?php if ("eq" == $admoninmueble_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="ii" <?php if ("ii" == $admoninmueble_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_stts_with'] ?></OPTION>
       <OPTION value="qp" <?php if ("qp" == $admoninmueble_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_like'] ?></OPTION>
       <OPTION value="df" <?php if ("df" == $admoninmueble_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_dife'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_admoninmueble" <?php echo $str_hide_admoninmueble?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['admoninmueble'])) ? $this->New_label['admoninmueble'] : "VR. ADMON";
 $nmgp_tab_label .= "admoninmueble?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_admoninmueble" name="admoninmueble" value="<?php echo NM_encode_input($admoninmueble) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['fechaingreso'])) ? $this->New_label['fechaingreso'] : "FECHA INGRESO"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_fechaingreso_cond" name="fechaingreso_cond" onChange="nm_campos_between(document.getElementById('id_vis_fechaingreso'), this, 'fechaingreso')">
       <OPTION value="eq" <?php if ("eq" == $fechaingreso_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $fechaingreso_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_fechaingreso" <?php echo $str_hide_fechaingreso?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['fechaingreso'])) ? $this->New_label['fechaingreso'] : "FECHA INGRESO";
 $nmgp_tab_label .= "fechaingreso?#?" . $SC_Label . "?@?";
 $date_sep_bw = " ";
 if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($date_sep_bw))
 {
     $date_sep_bw = sc_convert_encoding($date_sep_bw, $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>

<?php
  $Form_base = "ddmmyyyy";
  $date_format_show = "";
  $Str_date = str_replace("a", "y", strtolower($_SESSION['scriptcase']['reg_conf']['date_format']));
  $Lim   = strlen($Str_date);
  $Str   = "";
  $Ult   = "";
  $Arr_D = array();
  for ($I = 0; $I < $Lim; $I++)
  {
      $Char = substr($Str_date, $I, 1);
      if ($Char != $Ult && "" != $Str)
      {
          $Arr_D[] = $Str;
          $Str     = $Char;
      }
      else
      {
          $Str    .= $Char;
      }
      $Ult = $Char;
  }
  $Arr_D[] = $Str;
  $Prim = true;
  foreach ($Arr_D as $Cada_d)
  {
      if (strpos($Form_base, $Cada_d) !== false)
      {
          $date_format_show .= (!$Prim) ? $_SESSION['scriptcase']['reg_conf']['date_sep'] : "";
          $date_format_show .= $Cada_d;
          $Prim = false;
      }
  }
  $Arr_format = $Arr_D;
  $date_format_show = str_replace("dd",   $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
  $date_format_show = str_replace("mm",   $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
  $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
  $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
  $date_format_show = str_replace("hh",   $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
  $date_format_show = str_replace("ii",   $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
  $date_format_show = str_replace("ss",   $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
  $date_format_show = "(" . $date_format_show .  ")";

?>

         <?php

foreach ($Arr_format as $Part_date)
{
?>
<?php
  if (substr($Part_date, 0,1) == "d")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_dia" name="fechaingreso_dia" value="<?php echo NM_encode_input($fechaingreso_dia); ?>" size="2" alt="{datatype: 'mask', maskList: '99', alignRight: true, maxLength: 2, autoTab: true, enterTab: false}">

<?php
  }
?>
<?php
  if (substr($Part_date, 0,1) == "m")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_mes" name="fechaingreso_mes" value="<?php echo NM_encode_input($fechaingreso_mes); ?>" size="2" alt="{datatype: 'mask', maskList: '99', alignRight: true, maxLength: 2, autoTab: true, enterTab: false}">

<?php
  }
?>
<?php
  if (substr($Part_date, 0,1) == "y")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_ano" name="fechaingreso_ano" value="<?php echo NM_encode_input($fechaingreso_ano); ?>" size="4" alt="{datatype: 'mask', maskList: '9999', alignRight: true, maxLength: 4, autoTab: true, enterTab: false}">
 
<?php
  }
?>

<?php

}

?>
<INPUT type="hidden" id="sc_fechaingreso_jq">
        <SPAN id="id_css_fechaingreso"  class="scFilterFieldFontEven">
 <?php echo $date_format_show ?>         </SPAN>
                 </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_fechaingreso"  <?php echo $str_display_fechaingreso; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>
         <BR>
         
         <?php

foreach ($Arr_format as $Part_date)
{
?>
<?php
  if (substr($Part_date, 0,1) == "d")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_input_2_dia" name="fechaingreso_input_2_dia" value="<?php echo NM_encode_input($fechaingreso_input_2_dia); ?>" size="2" alt="{datatype: 'mask', maskList: '99', alignRight: true, maxLength: 2, autoTab: true, enterTab: false}">

<?php
  }
?>
<?php
  if (substr($Part_date, 0,1) == "m")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_input_2_mes" name="fechaingreso_input_2_mes" value="<?php echo NM_encode_input($fechaingreso_input_2_mes); ?>" size="2" alt="{datatype: 'mask', maskList: '99', alignRight: true, maxLength: 2, autoTab: true, enterTab: false}">

<?php
  }
?>
<?php
  if (substr($Part_date, 0,1) == "y")
  {
?>
<INPUT class="sc-js-input scFilterObjectEven" type="text" id="SC_fechaingreso_input_2_ano" name="fechaingreso_input_2_ano" value="<?php echo NM_encode_input($fechaingreso_input_2_ano); ?>" size="4" alt="{datatype: 'mask', maskList: '9999', alignRight: true, maxLength: 4, autoTab: true, enterTab: false}">
 
<?php
  }
?>

<?php

}

?>
         <INPUT type="hidden" id="sc_fechaingreso_jq2">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['estrato'])) ? $this->New_label['estrato'] : "ESTRATO"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_estrato_cond" name="estrato_cond" onChange="nm_campos_between(document.getElementById('id_vis_estrato'), this, 'estrato')">
       <OPTION value="eq" <?php if ("eq" == $estrato_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $estrato_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_estrato" <?php echo $str_hide_estrato?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['estrato'])) ? $this->New_label['estrato'] : "ESTRATO";
 $nmgp_tab_label .= "estrato?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_estrato" name="estrato" value="<?php echo NM_encode_input($estrato) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_estrato"  <?php echo $str_display_estrato; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_estrato_input_2" name="estrato_input_2" value="<?php echo NM_encode_input($estrato_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['metros'])) ? $this->New_label['metros'] : "AREA (m2)"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_metros_cond" name="metros_cond" onChange="nm_campos_between(document.getElementById('id_vis_metros'), this, 'metros')">
       <OPTION value="eq" <?php if ("eq" == $metros_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $metros_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_metros" <?php echo $str_hide_metros?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['metros'])) ? $this->New_label['metros'] : "AREA (m2)";
 $nmgp_tab_label .= "metros?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_metros" name="metros" value="<?php echo NM_encode_input($metros) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_metros"  <?php echo $str_display_metros; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_metros_input_2" name="metros_input_2" value="<?php echo NM_encode_input($metros_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['dormitorios'])) ? $this->New_label['dormitorios'] : "ALCOBAS"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_dormitorios_cond" name="dormitorios_cond" onChange="nm_campos_between(document.getElementById('id_vis_dormitorios'), this, 'dormitorios')">
       <OPTION value="eq" <?php if ("eq" == $dormitorios_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $dormitorios_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_dormitorios" <?php echo $str_hide_dormitorios?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['dormitorios'])) ? $this->New_label['dormitorios'] : "ALCOBAS";
 $nmgp_tab_label .= "dormitorios?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_dormitorios" name="dormitorios" value="<?php echo NM_encode_input($dormitorios) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_dormitorios"  <?php echo $str_display_dormitorios; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_dormitorios_input_2" name="dormitorios_input_2" value="<?php echo NM_encode_input($dormitorios_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['banos'])) ? $this->New_label['banos'] : "BAÑOS"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_banos_cond" name="banos_cond" onChange="nm_campos_between(document.getElementById('id_vis_banos'), this, 'banos')">
       <OPTION value="eq" <?php if ("eq" == $banos_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $banos_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_banos" <?php echo $str_hide_banos?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['banos'])) ? $this->New_label['banos'] : "BAÑOS";
 $nmgp_tab_label .= "banos?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_banos" name="banos" value="<?php echo NM_encode_input($banos) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_banos"  <?php echo $str_display_banos; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_banos_input_2" name="banos_input_2" value="<?php echo NM_encode_input($banos_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['llaves'])) ? $this->New_label['llaves'] : "LLAVES"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_llaves_cond" name="llaves_cond" onChange="nm_campos_between(document.getElementById('id_vis_llaves'), this, 'llaves')">
       <OPTION value="eq" <?php if ("eq" == $llaves_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $llaves_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_llaves" <?php echo $str_hide_llaves?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['llaves'])) ? $this->New_label['llaves'] : "LLAVES";
 $nmgp_tab_label .= "llaves?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_llaves" name="llaves" value="<?php echo NM_encode_input($llaves) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_llaves"  <?php echo $str_display_llaves; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_llaves_input_2" name="llaves_input_2" value="<?php echo NM_encode_input($llaves_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['sala'])) ? $this->New_label['sala'] : "SALA"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_sala_cond" name="sala_cond" onChange="nm_campos_between(document.getElementById('id_vis_sala'), this, 'sala')">
       <OPTION value="eq" <?php if ("eq" == $sala_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $sala_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_sala" <?php echo $str_hide_sala?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['sala'])) ? $this->New_label['sala'] : "SALA";
 $nmgp_tab_label .= "sala?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_sala" name="sala" value="<?php echo NM_encode_input($sala) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_sala"  <?php echo $str_display_sala; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_sala_input_2" name="sala_input_2" value="<?php echo NM_encode_input($sala_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['comedor'])) ? $this->New_label['comedor'] : "COMEDOR"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_comedor_cond" name="comedor_cond" onChange="nm_campos_between(document.getElementById('id_vis_comedor'), this, 'comedor')">
       <OPTION value="eq" <?php if ("eq" == $comedor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $comedor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_comedor" <?php echo $str_hide_comedor?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['comedor'])) ? $this->New_label['comedor'] : "COMEDOR";
 $nmgp_tab_label .= "comedor?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_comedor" name="comedor" value="<?php echo NM_encode_input($comedor) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_comedor"  <?php echo $str_display_comedor; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_comedor_input_2" name="comedor_input_2" value="<?php echo NM_encode_input($comedor_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['cocina'])) ? $this->New_label['cocina'] : "COCINA"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_cocina_cond" name="cocina_cond" onChange="nm_campos_between(document.getElementById('id_vis_cocina'), this, 'cocina')">
       <OPTION value="eq" <?php if ("eq" == $cocina_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $cocina_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_cocina" <?php echo $str_hide_cocina?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['cocina'])) ? $this->New_label['cocina'] : "COCINA";
 $nmgp_tab_label .= "cocina?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_cocina" name="cocina" value="<?php echo NM_encode_input($cocina) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_cocina"  <?php echo $str_display_cocina; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_cocina_input_2" name="cocina_input_2" value="<?php echo NM_encode_input($cocina_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['terraza'])) ? $this->New_label['terraza'] : "TERRAZA"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_terraza_cond" name="terraza_cond" onChange="nm_campos_between(document.getElementById('id_vis_terraza'), this, 'terraza')">
       <OPTION value="eq" <?php if ("eq" == $terraza_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $terraza_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_terraza" <?php echo $str_hide_terraza?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['terraza'])) ? $this->New_label['terraza'] : "TERRAZA";
 $nmgp_tab_label .= "terraza?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_terraza" name="terraza" value="<?php echo NM_encode_input($terraza) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_terraza"  <?php echo $str_display_terraza; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_terraza_input_2" name="terraza_input_2" value="<?php echo NM_encode_input($terraza_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['hservicio'])) ? $this->New_label['hservicio'] : "ALCOBA SERV."; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_hservicio_cond" name="hservicio_cond" onChange="nm_campos_between(document.getElementById('id_vis_hservicio'), this, 'hservicio')">
       <OPTION value="eq" <?php if ("eq" == $hservicio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $hservicio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_hservicio" <?php echo $str_hide_hservicio?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['hservicio'])) ? $this->New_label['hservicio'] : "ALCOBA SERV.";
 $nmgp_tab_label .= "hservicio?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_hservicio" name="hservicio" value="<?php echo NM_encode_input($hservicio) ?>" size=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_hservicio"  <?php echo $str_display_hservicio; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_hservicio_input_2" name="hservicio_input_2" value="<?php echo NM_encode_input($hservicio_input_2) ?>"   size="20" class="sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['patio'])) ? $this->New_label['patio'] : "PATIO"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_patio_cond" name="patio_cond" onChange="nm_campos_between(document.getElementById('id_vis_patio'), this, 'patio')">
       <OPTION value="eq" <?php if ("eq" == $patio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $patio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_patio" <?php echo $str_hide_patio?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['patio'])) ? $this->New_label['patio'] : "PATIO";
 $nmgp_tab_label .= "patio?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_patio" name="patio" value="<?php echo NM_encode_input($patio) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_patio"  <?php echo $str_display_patio; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_patio_input_2" name="patio_input_2" value="<?php echo NM_encode_input($patio_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['zlabores'])) ? $this->New_label['zlabores'] : "Z.LABORES"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_zlabores_cond" name="zlabores_cond" onChange="nm_campos_between(document.getElementById('id_vis_zlabores'), this, 'zlabores')">
       <OPTION value="eq" <?php if ("eq" == $zlabores_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $zlabores_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_zlabores" <?php echo $str_hide_zlabores?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['zlabores'])) ? $this->New_label['zlabores'] : "Z.LABORES";
 $nmgp_tab_label .= "zlabores?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_zlabores" name="zlabores" value="<?php echo NM_encode_input($zlabores) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_zlabores"  <?php echo $str_display_zlabores; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_zlabores_input_2" name="zlabores_input_2" value="<?php echo NM_encode_input($zlabores_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['estudio'])) ? $this->New_label['estudio'] : "ESTUDIO"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_estudio_cond" name="estudio_cond" onChange="nm_campos_between(document.getElementById('id_vis_estudio'), this, 'estudio')">
       <OPTION value="eq" <?php if ("eq" == $estudio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $estudio_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_estudio" <?php echo $str_hide_estudio?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['estudio'])) ? $this->New_label['estudio'] : "ESTUDIO";
 $nmgp_tab_label .= "estudio?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_estudio" name="estudio" value="<?php echo NM_encode_input($estudio) ?>" size=50 alt="{datatype: 'text', maxLength: 255, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_estudio"  <?php echo $str_display_estudio; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_estudio_input_2" name="estudio_input_2" value="<?php echo NM_encode_input($estudio_input_2) ?>"   size="50" class="sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['ascensor'])) ? $this->New_label['ascensor'] : "ASCENSOR"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_ascensor_cond" name="ascensor_cond" onChange="nm_campos_between(document.getElementById('id_vis_ascensor'), this, 'ascensor')">
       <OPTION value="eq" <?php if ("eq" == $ascensor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $ascensor_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_ascensor" <?php echo $str_hide_ascensor?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['ascensor'])) ? $this->New_label['ascensor'] : "ASCENSOR";
 $nmgp_tab_label .= "ascensor?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_ascensor" name="ascensor" value="<?php echo NM_encode_input($ascensor) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_ascensor"  <?php echo $str_display_ascensor; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_ascensor_input_2" name="ascensor_input_2" value="<?php echo NM_encode_input($ascensor_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['piscina'])) ? $this->New_label['piscina'] : "PISCINA"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_piscina_cond" name="piscina_cond" onChange="nm_campos_between(document.getElementById('id_vis_piscina'), this, 'piscina')">
       <OPTION value="eq" <?php if ("eq" == $piscina_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $piscina_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_piscina" <?php echo $str_hide_piscina?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['piscina'])) ? $this->New_label['piscina'] : "PISCINA";
 $nmgp_tab_label .= "piscina?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_piscina" name="piscina" value="<?php echo NM_encode_input($piscina) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_piscina"  <?php echo $str_display_piscina; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_piscina_input_2" name="piscina_input_2" value="<?php echo NM_encode_input($piscina_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['garaje'])) ? $this->New_label['garaje'] : "GARAJE"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_garaje_cond" name="garaje_cond" onChange="nm_campos_between(document.getElementById('id_vis_garaje'), this, 'garaje')">
       <OPTION value="eq" <?php if ("eq" == $garaje_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $garaje_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_garaje" <?php echo $str_hide_garaje?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['garaje'])) ? $this->New_label['garaje'] : "GARAJE";
 $nmgp_tab_label .= "garaje?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_garaje" name="garaje" value="<?php echo NM_encode_input($garaje) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_garaje"  <?php echo $str_display_garaje; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_garaje_input_2" name="garaje_input_2" value="<?php echo NM_encode_input($garaje_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>
      <TD class="scFilterLabelEven"><?php echo (isset($this->New_label['jardines'])) ? $this->New_label['jardines'] : "JARDINES"; ?></TD>
     <TD class="scFilterFieldEven"> 
      <SELECT class="scFilterObjectEven" id="SC_jardines_cond" name="jardines_cond" onChange="nm_campos_between(document.getElementById('id_vis_jardines'), this, 'jardines')">
       <OPTION value="eq" <?php if ("eq" == $jardines_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $jardines_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_jardines" <?php echo $str_hide_jardines?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['jardines'])) ? $this->New_label['jardines'] : "JARDINES";
 $nmgp_tab_label .= "jardines?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_jardines" name="jardines" value="<?php echo NM_encode_input($jardines) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectEven">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_jardines"  <?php echo $str_display_jardines; ?> class="scFilterFieldFontEven">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_jardines_input_2" name="jardines_input_2" value="<?php echo NM_encode_input($jardines_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectEven">

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD class="scFilterLabelOdd"><?php echo (isset($this->New_label['closet'])) ? $this->New_label['closet'] : "CLOSET"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_closet_cond" name="closet_cond" onChange="nm_campos_between(document.getElementById('id_vis_closet'), this, 'closet')">
       <OPTION value="eq" <?php if ("eq" == $closet_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
       <OPTION value="bw" <?php if ("bw" == $closet_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_betw'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_closet" <?php echo $str_hide_closet?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['closet'])) ? $this->New_label['closet'] : "CLOSET";
 $nmgp_tab_label .= "closet?#?" . $SC_Label . "?@?";
 $date_sep_bw = "";
?>
<INPUT  type="text" id="SC_closet" name="closet" value="<?php echo NM_encode_input($closet) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input scFilterObjectOdd">        </TD>
       </TR>
       <TR valign="top">
        <TD id="id_vis_closet"  <?php echo $str_display_closet; ?> class="scFilterFieldFontOdd">
         <?php echo $date_sep_bw ?>&nbsp;
         <BR>
         <INPUT type="text" id="SC_closet_input_2" name="closet_input_2" value="<?php echo NM_encode_input($closet_input_2) ?>" size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo $_SESSION['scriptcase']['reg_conf']['grup_num'] ?>', allowNegative: false, onlyNegative: false, enterTab: false}" class="sc-js-input sc-js-input scFilterObjectOdd">

        </TD>
       </TR>
      </TABLE>
     </TD>


    <TD class="scFilterLabelOdd" colspan="3" >&nbsp;</TD>   </tr>
   </TABLE>
  </TD>
 </TR>
 </TABLE>
 </TD>
 </TR>
 <TR>
  <TD class="scFilterTableTd" align="center">
<INPUT type="hidden" id="SC_NM_operador" name="NM_operador" value="and">  </TD>
 </TR>
   <INPUT type="hidden" name="nmgp_tab_label" value="<?php echo NM_encode_input($nmgp_tab_label); ?>"> 
   <INPUT type="hidden" name="bprocessa" value="pesq"> 
 <?php
     if ($_SESSION['scriptcase']['proc_mobile'])
     {
     ?>
 <TR align="center">
  <TD class="scFilterTableTd">
   <table width="100%" class="scFilterToolbar"><tr>
    <td class="scFilterToolbarPadding" align="left" width="33%" nowrap>
    </td>
    <td class="scFilterToolbarPadding" align="center" width="33%" nowrap>
   <?php echo nmButtonOutput($this->arr_buttons, "bpesquisa", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200)", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200)", "sc_b_pesq_bot", "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone_hint'] . "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   if ($this->nmgp_botoes['clear'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "blimpar", "limpa_form()", "limpa_form()", "limpa_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (!isset($this->nmgp_botoes['save']) || $this->nmgp_botoes['save'] == "on")
   {
       $this->NM_fil_ant = $this->gera_array_filtros();
?>
     <span id="idAjaxSelect_NM_filters_bot">
       <SELECT class="scFilterToolbar_obj" id="sel_recup_filters_bot" name="NM_filters_bot" onChange="nm_submit_filter(this, 'bot')" size="1">
           <option value=""></option>
<?php
          $Nome_filter = "";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              $Select = "";
              if ($Cada_filter == $this->NM_curr_fil)
              {
                  $Select = "selected";
              }
              if (NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, $_SESSION['scriptcase']['charset'], "UTF-8");
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], $_SESSION['scriptcase']['charset'], "UTF-8");
              }
              elseif (!NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] == "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, "UTF-8", $_SESSION['scriptcase']['charset']);
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter = $Tipo_filter[1];
                  echo "           <option value=\"\">" . NM_encode_input($Nome_filter) . "</option>\r\n";
              }
?>
           <option value="<?php echo NM_encode_input($Tipo_filter[0]) . "\" " . $Select . ">.." . $Cada_filter ?></option>
<?php
          }
?>
       </SELECT>
     </span>
<?php
   }
?>
<?php
   if ($this->nmgp_botoes['save'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "bedit_filter", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus()", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus()", "Ativa_save_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (is_file("grid_inmuebles_help.txt"))
   {
      $Arq_WebHelp = file("grid_inmuebles_help.txt"); 
      if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
      {
          $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
          $Tmp = explode(";", $Arq_WebHelp[0]); 
          foreach ($Tmp as $Cada_help)
          {
              $Tmp1 = explode(":", $Cada_help); 
              if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "fil" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
              {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "')", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "')", "sc_b_help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
              }
          }
      }
   }
?>
<?php
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start'] == 'filter' && $nm_apl_dependente != 1)
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.form_cancel.submit()", "document.form_cancel.submit()", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.form_cancel.submit()", "document.form_cancel.submit()", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
    </td>
    <td class="scFilterToolbarPadding" align="right" width="33%" nowrap>
    </td>
   </tr></table>
<?php
   if ($this->nmgp_botoes['save'] == "on")
   {
?>
    </TD></TR><TR><TD>
    <DIV id="Salvar_filters_bot" style="display:none;z-index:9999;">
     <TABLE align="center" class="scFilterTable">
      <TR>
       <TD class="scFilterBlock">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top" class="scFilterBlockFont"><?php echo $this->Ini->Nm_lang['lang_othr_srch_head'] ?></td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "document.getElementById('Salvar_filters_bot').style.display = 'none'", "document.getElementById('Salvar_filters_bot').style.display = 'none'", "Cancel_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </TD>
      </TR>
      <TR>
       <TD class="scFilterFieldOdd">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top">
           <input class="scFilterObjectOdd" type="text" id="SC_nmgp_save_name_bot" name="nmgp_save_name_bot" value="">
          </td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bsalvar", "nm_save_form('bot')", "nm_save_form('bot')", "Save_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </TD>
      </TR>
      <TR>
       <TD class="scFilterFieldEven">
       <DIV id="Apaga_filters_bot" style="display:''">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top">
          <div id="idAjaxSelect_NM_filters_del_bot">
           <SELECT class="scFilterObjectOdd" id="sel_filters_del_bot" name="NM_filters_del_bot" size="1">
            <option value=""></option>
<?php
          $Nome_filter = "";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              $Select = "";
              if ($Cada_filter == $this->NM_curr_fil)
              {
                  $Select = "selected";
              }
              if (NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, $_SESSION['scriptcase']['charset'], "UTF-8");
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], $_SESSION['scriptcase']['charset'], "UTF-8");
              }
              elseif (!NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] == "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, "UTF-8", $_SESSION['scriptcase']['charset']);
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter = $Tipo_filter[1];
                  echo "            <option value=\"\">" . NM_encode_input($Nome_filter) . "</option>\r\n";
              }
?>
            <option value="<?php echo NM_encode_input($Tipo_filter[0]) . "\" " . $Select . ">.." . $Cada_filter ?></option>
<?php
          }
?>
           </SELECT>
          </div>
          </td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "nm_submit_filter_del('bot')", "nm_submit_filter_del('bot')", "Exc_filtro_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </DIV>
       </TD>
      </TR>
     </TABLE>
    </DIV> 
<?php
   }
?>
  </TD>
 </TR>
     <?php
     }
     else
     {
     ?>
 <TR align="center">
  <TD class="scFilterTableTd">
   <table width="100%" class="scFilterToolbar"><tr>
    <td class="scFilterToolbarPadding" align="left" width="33%" nowrap>
    </td>
    <td class="scFilterToolbarPadding" align="center" width="33%" nowrap>
   <?php echo nmButtonOutput($this->arr_buttons, "bpesquisa", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200)", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200)", "sc_b_pesq_bot", "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone_hint'] . "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   if ($this->nmgp_botoes['clear'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "blimpar", "limpa_form()", "limpa_form()", "limpa_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (!isset($this->nmgp_botoes['save']) || $this->nmgp_botoes['save'] == "on")
   {
       $this->NM_fil_ant = $this->gera_array_filtros();
?>
     <span id="idAjaxSelect_NM_filters_bot">
       <SELECT class="scFilterToolbar_obj" id="sel_recup_filters_bot" name="NM_filters_bot" onChange="nm_submit_filter(this, 'bot')" size="1">
           <option value=""></option>
<?php
          $Nome_filter = "";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              $Select = "";
              if ($Cada_filter == $this->NM_curr_fil)
              {
                  $Select = "selected";
              }
              if (NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, $_SESSION['scriptcase']['charset'], "UTF-8");
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], $_SESSION['scriptcase']['charset'], "UTF-8");
              }
              elseif (!NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] == "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, "UTF-8", $_SESSION['scriptcase']['charset']);
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter = $Tipo_filter[1];
                  echo "           <option value=\"\">" . NM_encode_input($Nome_filter) . "</option>\r\n";
              }
?>
           <option value="<?php echo NM_encode_input($Tipo_filter[0]) . "\" " . $Select . ">.." . $Cada_filter ?></option>
<?php
          }
?>
       </SELECT>
     </span>
<?php
   }
?>
<?php
   if ($this->nmgp_botoes['save'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "bedit_filter", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus()", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus()", "Ativa_save_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (is_file("grid_inmuebles_help.txt"))
   {
      $Arq_WebHelp = file("grid_inmuebles_help.txt"); 
      if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
      {
          $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
          $Tmp = explode(";", $Arq_WebHelp[0]); 
          foreach ($Tmp as $Cada_help)
          {
              $Tmp1 = explode(":", $Cada_help); 
              if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "fil" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
              {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "')", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "')", "sc_b_help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
              }
          }
      }
   }
?>
<?php
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start'] == 'filter' && $nm_apl_dependente != 1)
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.form_cancel.submit()", "document.form_cancel.submit()", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.form_cancel.submit()", "document.form_cancel.submit()", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
    </td>
    <td class="scFilterToolbarPadding" align="right" width="33%" nowrap>
    </td>
   </tr></table>
<?php
   if ($this->nmgp_botoes['save'] == "on")
   {
?>
    </TD></TR><TR><TD>
    <DIV id="Salvar_filters_bot" style="display:none;z-index:9999;">
     <TABLE align="center" class="scFilterTable">
      <TR>
       <TD class="scFilterBlock">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top" class="scFilterBlockFont"><?php echo $this->Ini->Nm_lang['lang_othr_srch_head'] ?></td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "document.getElementById('Salvar_filters_bot').style.display = 'none'", "document.getElementById('Salvar_filters_bot').style.display = 'none'", "Cancel_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </TD>
      </TR>
      <TR>
       <TD class="scFilterFieldOdd">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top">
           <input class="scFilterObjectOdd" type="text" id="SC_nmgp_save_name_bot" name="nmgp_save_name_bot" value="">
          </td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bsalvar", "nm_save_form('bot')", "nm_save_form('bot')", "Save_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </TD>
      </TR>
      <TR>
       <TD class="scFilterFieldEven">
       <DIV id="Apaga_filters_bot" style="display:''">
        <table style="border-width: 0px; border-collapse: collapse" width="100%">
         <tr>
          <td style="padding: 0px" valign="top">
          <div id="idAjaxSelect_NM_filters_del_bot">
           <SELECT class="scFilterObjectOdd" id="sel_filters_del_bot" name="NM_filters_del_bot" size="1">
            <option value=""></option>
<?php
          $Nome_filter = "";
          foreach ($this->NM_fil_ant as $Cada_filter => $Tipo_filter)
          {
              $Select = "";
              if ($Cada_filter == $this->NM_curr_fil)
              {
                  $Select = "selected";
              }
              if (NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] != "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, $_SESSION['scriptcase']['charset'], "UTF-8");
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], $_SESSION['scriptcase']['charset'], "UTF-8");
              }
              elseif (!NM_is_utf8($Cada_filter) && $_SESSION['scriptcase']['charset'] == "UTF-8")
              {
                  $Cada_filter    = sc_convert_encoding($Cada_filter, "UTF-8", $_SESSION['scriptcase']['charset']);
                  $Tipo_filter[0] = sc_convert_encoding($Tipo_filter[0], "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($Tipo_filter[1] != $Nome_filter)
              {
                  $Nome_filter = $Tipo_filter[1];
                  echo "            <option value=\"\">" . NM_encode_input($Nome_filter) . "</option>\r\n";
              }
?>
            <option value="<?php echo NM_encode_input($Tipo_filter[0]) . "\" " . $Select . ">.." . $Cada_filter ?></option>
<?php
          }
?>
           </SELECT>
          </div>
          </td>
          <td style="padding: 0px" align="right" valign="top">
           <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "nm_submit_filter_del('bot')", "nm_submit_filter_del('bot')", "Exc_filtro_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
          </td>
         </tr>
        </table>
       </DIV>
       </TD>
      </TR>
     </TABLE>
    </DIV> 
<?php
   }
?>
  </TD>
 </TR>
     <?php
     }
 ?>
<?php
   }

   function monta_html_fim()
   {
       global $bprocessa, $nm_url_saida, $Script_BI;
?>

</TABLE>
   <INPUT type="hidden" name="form_condicao" value="3">
</FORM> 
<?php
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['start'] == 'filter')
   {
?>
   <FORM style="display:none;" name="form_cancel"  method="POST" action="<?php echo $nm_url_saida; ?>" target="_self"> 
<?php
   }
   else
   {
?>
   <FORM style="display:none;" name="form_cancel"  method="POST" action="./" target="_self"> 
<?php
   }
?>
   <INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
   <INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<?php
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['orig_pesq'] == "grid")
   {
       $Ret_cancel_pesq = "volta_grid";
   }
   else
   {
       $Ret_cancel_pesq = "resumo";
   }
?>
   <INPUT type="hidden" name="nmgp_opcao" value="<?php echo $Ret_cancel_pesq; ?>"> 
   </FORM> 
<SCRIPT type="text/javascript">
<?php
   if (empty($this->NM_fil_ant))
   {
?>
      document.getElementById('Apaga_filters_bot').style.display = 'none';
      document.getElementById('sel_recup_filters_bot').style.display = 'none';
<?php
   }
?>
 function nm_submit_form()
 {
    document.F1.submit();
 }
 function limpa_form()
 {
   document.F1.reset();
   if (document.F1.NM_filters)
   {
       document.F1.NM_filters.selectedIndex = -1;
   }
   document.getElementById('Salvar_filters_bot').style.display = 'none';
   nm_campos_between(document.getElementById('id_vis_id_inmuebles'), document.F1.id_inmuebles_cond, 'id_inmuebles');
   document.F1.id_inmuebles.value = "";
   nm_campos_between(document.getElementById('id_vis_area_id_zona'), document.F1.area_id_zona_cond, 'area_id_zona');
   document.F1.area_id_zona.value = "";
   nm_campos_between(document.getElementById('id_vis_propietario_id_propietario'), document.F1.propietario_id_propietario_cond, 'propietario_id_propietario');
   document.F1.propietario_id_propietario.value = "";
   document.F1.propietario_id_propietario_autocomp.value = "";
   nm_campos_between(document.getElementById('id_vis_ubicacion_id_ubicacion'), document.F1.ubicacion_id_ubicacion_cond, 'ubicacion_id_ubicacion');
   document.F1.ubicacion_id_ubicacion.value = "";
   document.F1.ubicacion_id_ubicacion_autocomp.value = "";
   nm_campos_between(document.getElementById('id_vis_propiedad_id_propiedad'), document.F1.propiedad_id_propiedad_cond, 'propiedad_id_propiedad');
   document.F1.propiedad_id_propiedad.value = "";
   nm_campos_between(document.getElementById('id_vis_direccion'), document.F1.direccion_cond, 'direccion');
   document.F1.direccion.value = "";
   nm_campos_between(document.getElementById('id_vis_operacion'), document.F1.operacion_cond, 'operacion');
   document.F1.operacion.value = "";
   nm_campos_between(document.getElementById('id_vis_correo'), document.F1.correo_cond, 'correo');
   document.F1.correo.value = "";
   nm_campos_between(document.getElementById('id_vis_valor'), document.F1.valor_cond, 'valor');
   document.F1.valor.value = "";
   document.F1.valor_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_admoninmueble'), document.F1.admoninmueble_cond, 'admoninmueble');
   document.F1.admoninmueble.value = "";
   nm_campos_between(document.getElementById('id_vis_fechaingreso'), document.F1.fechaingreso_cond, 'fechaingreso');
   document.F1.fechaingreso_dia.value = "";
   document.F1.fechaingreso_mes.value = "";
   document.F1.fechaingreso_ano.value = "";
   document.F1.fechaingreso_input_2_dia.value = "";
   document.F1.fechaingreso_input_2_mes.value = "";
   document.F1.fechaingreso_input_2_ano.value = "";
   nm_campos_between(document.getElementById('id_vis_estrato'), document.F1.estrato_cond, 'estrato');
   document.F1.estrato.value = "";
   document.F1.estrato_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_metros'), document.F1.metros_cond, 'metros');
   document.F1.metros.value = "";
   document.F1.metros_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_dormitorios'), document.F1.dormitorios_cond, 'dormitorios');
   document.F1.dormitorios.value = "";
   document.F1.dormitorios_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_banos'), document.F1.banos_cond, 'banos');
   document.F1.banos.value = "";
   document.F1.banos_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_llaves'), document.F1.llaves_cond, 'llaves');
   document.F1.llaves.value = "";
   document.F1.llaves_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_sala'), document.F1.sala_cond, 'sala');
   document.F1.sala.value = "";
   document.F1.sala_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_comedor'), document.F1.comedor_cond, 'comedor');
   document.F1.comedor.value = "";
   document.F1.comedor_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_cocina'), document.F1.cocina_cond, 'cocina');
   document.F1.cocina.value = "";
   document.F1.cocina_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_terraza'), document.F1.terraza_cond, 'terraza');
   document.F1.terraza.value = "";
   document.F1.terraza_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_hservicio'), document.F1.hservicio_cond, 'hservicio');
   document.F1.hservicio.value = "";
   document.F1.hservicio_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_patio'), document.F1.patio_cond, 'patio');
   document.F1.patio.value = "";
   document.F1.patio_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_zlabores'), document.F1.zlabores_cond, 'zlabores');
   document.F1.zlabores.value = "";
   document.F1.zlabores_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_estudio'), document.F1.estudio_cond, 'estudio');
   document.F1.estudio.value = "";
   document.F1.estudio_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_ascensor'), document.F1.ascensor_cond, 'ascensor');
   document.F1.ascensor.value = "";
   document.F1.ascensor_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_piscina'), document.F1.piscina_cond, 'piscina');
   document.F1.piscina.value = "";
   document.F1.piscina_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_garaje'), document.F1.garaje_cond, 'garaje');
   document.F1.garaje.value = "";
   document.F1.garaje_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_jardines'), document.F1.jardines_cond, 'jardines');
   document.F1.jardines.value = "";
   document.F1.jardines_input_2.value = "";
   nm_campos_between(document.getElementById('id_vis_closet'), document.F1.closet_cond, 'closet');
   document.F1.closet.value = "";
   document.F1.closet_input_2.value = "";
 }
 function SC_carga_evt_jquery()
 {
    $('#SC_fechaingreso_dia').bind('change', function() {sc_grid_inmuebles_valida_dia(this)});
    $('#SC_fechaingreso_input_2_dia').bind('change', function() {sc_grid_inmuebles_valida_dia(this)});
    $('#SC_fechaingreso_input_2_mes').bind('change', function() {sc_grid_inmuebles_valida_mes(this)});
    $('#SC_fechaingreso_mes').bind('change', function() {sc_grid_inmuebles_valida_mes(this)});
 }
 function sc_grid_inmuebles_valida_dia(obj)
 {
     if (obj.value != "" && (obj.value < 1 || obj.value > 31))
     {
         if (confirm (Nm_erro['lang_jscr_ivdt'] +  " " + Nm_erro['lang_jscr_iday'] +  " " + Nm_erro['lang_jscr_wfix']))
         {
            Xfocus = setTimeout(function() { obj.focus(); }, 10);
         }
     }
 }
 function sc_grid_inmuebles_valida_mes(obj)
 {
     if (obj.value != "" && (obj.value < 1 || obj.value > 12))
     {
         if (confirm (Nm_erro['lang_jscr_ivdt'] +  " " + Nm_erro['lang_jscr_mnth'] +  " " + Nm_erro['lang_jscr_wfix']))
         {
            Xfocus = setTimeout(function() { obj.focus(); }, 10);
         }
     }
 }
</SCRIPT>
</BODY>
</HTML>
<?php
   }

   function gera_array_filtros()
   {
       $this->NM_fil_ant = array();
       $NM_patch   = "gestion_erp/grid_inmuebles";
       if (is_dir($this->NM_path_filter . $NM_patch))
       {
           $NM_dir = @opendir($this->NM_path_filter . $NM_patch);
           while (FALSE !== ($NM_arq = @readdir($NM_dir)))
           {
             if (@is_file($this->NM_path_filter . $NM_patch . "/" . $NM_arq))
             {
                 $Sc_v6 = false;
                 $NMcmp_filter = file($this->NM_path_filter . $NM_patch . "/" . $NM_arq);
                 $NMcmp_filter = explode("@NMF@", $NMcmp_filter[0]);
                 if (substr($NMcmp_filter[0], 0, 6) == "SC_V6_" || substr($NMcmp_filter[0], 0, 6) == "SC_V8_")
                 {
                     $Name_filter = substr($NMcmp_filter[0], 6);
                     if (!empty($Name_filter))
                     {
                         $nmgp_save_name = str_replace('/', ' ', $Name_filter);
                         $nmgp_save_name = str_replace('\\', ' ', $nmgp_save_name);
                         $nmgp_save_name = str_replace('.', ' ', $nmgp_save_name);
                         $this->NM_fil_ant[$Name_filter][0] = $NM_patch . "/" . $nmgp_save_name;
                         $this->NM_fil_ant[$Name_filter][1] = "" . $this->Ini->Nm_lang['lang_srch_public'] . "";
                         $Sc_v6 = true;
                     }
                 }
                 if (!$Sc_v6)
                 {
                     $this->NM_fil_ant[$NM_arq][0] = $NM_patch . "/" . $NM_arq;
                     $this->NM_fil_ant[$NM_arq][1] = "" . $this->Ini->Nm_lang['lang_srch_public'] . "";
                 }
             }
           }
       }
       return $this->NM_fil_ant;
   }
   /**
    * @access  public
    * @param  string  $NM_operador  $this->Ini->Nm_lang['pesq_global_NM_operador']
    * @param  array  $nmgp_tab_label  
    */
   function inicializa_vars()
   {
      global $NM_operador, $nmgp_tab_label;

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/");  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1);  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz;
      $this->Campos_Mens_erro = ""; 
      $this->nm_data = new nm_data("es");
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] = "";
      if (!empty($nmgp_tab_label))
      {
         $nm_tab_campos = explode("?@?", $nmgp_tab_label);
         $nmgp_tab_label = array();
         foreach ($nm_tab_campos as $cada_campo)
         {
             $parte_campo = explode("?#?", $cada_campo);
             $nmgp_tab_label[$parte_campo[0]] = $parte_campo[1];
         }
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_orig']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_orig'] = "";
      }
      $this->comando        = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_orig'];
      $this->comando_sum    = "";
      $this->comando_filtro = "";
      $this->comando_ini    = "ini";
      $this->comando_fim    = "";
      $this->NM_operador    = (isset($NM_operador) && ("and" == strtolower($NM_operador) || "or" == strtolower($NM_operador))) ? $NM_operador : "and";
   }

   function salva_filtro($nmgp_save_origem)
   {
      global $NM_filters_save, $nmgp_save_name, $nmgp_save_option, $script_case_init;
          $NM_filters_save = str_replace("__NM_PLUS__", "+", $NM_filters_save);
          $NM_str_filter  = "SC_V8_" . $nmgp_save_name . "@NMF@";
          $nmgp_save_name = str_replace('/', ' ', $nmgp_save_name);
          $nmgp_save_name = str_replace('\\', ' ', $nmgp_save_name);
          $nmgp_save_name = str_replace('.', ' ', $nmgp_save_name);
          if (!NM_is_utf8($nmgp_save_name))
          {
              $nmgp_save_name = sc_convert_encoding($nmgp_save_name, "UTF-8", $_SESSION['scriptcase']['charset']);
          }
          $NM_str_filter  .= $NM_filters_save;
          $NM_patch = $this->NM_path_filter;
          if (!is_dir($NM_patch))
          {
              $NMdir = mkdir($NM_patch, 0755);
          }
          $NM_patch .= "gestion_erp/";
          if (!is_dir($NM_patch))
          {
              $NMdir = mkdir($NM_patch, 0755);
          }
          $NM_patch .= "grid_inmuebles/";
          if (!is_dir($NM_patch))
          {
              $NMdir = mkdir($NM_patch, 0755);
          }
          $Parms_usr  = "";
          $NM_filter = fopen ($NM_patch . $nmgp_save_name, 'w');
          if (!NM_is_utf8($NM_str_filter))
          {
              $NM_str_filter = sc_convert_encoding($NM_str_filter, "UTF-8", $_SESSION['scriptcase']['charset']);
          }
          fwrite($NM_filter, $NM_str_filter);
          fclose($NM_filter);
   }
   function recupera_filtro($NM_filters)
   {
      global $NM_operador, $script_case_init;
      $NM_patch = $this->NM_path_filter . "/" . $NM_filters;
      if (!is_file($NM_patch))
      {
          $NM_filters = sc_convert_encoding($NM_filters, "UTF-8", $_SESSION['scriptcase']['charset']);
          $NM_patch = $this->NM_path_filter . "/" . $NM_filters;
      }
      $return_fields = array();
      $tp_fields     = array();
      $tb_fields_esp = array();
      $old_bi_opcs   = array("TP","HJ","OT","U7","SP","US","MM","UM","AM","PS","SS","P3","PM","P7","CY","LY","YY","M6","M3","M18","M24");
      $tp_fields['SC_id_inmuebles_cond'] = 'cond';
      $tp_fields['SC_id_inmuebles'] = 'text';
      $tp_fields['SC_area_id_zona_cond'] = 'cond';
      $tp_fields['SC_area_id_zona'] = 'select';
      $tp_fields['SC_propietario_id_propietario_cond'] = 'cond';
      $tp_fields['SC_propietario_id_propietario'] = 'text_aut';
      $tp_fields['id_ac_propietario_id_propietario'] = 'text_aut';
      $tp_fields['SC_ubicacion_id_ubicacion_cond'] = 'cond';
      $tp_fields['SC_ubicacion_id_ubicacion'] = 'text_aut';
      $tp_fields['id_ac_ubicacion_id_ubicacion'] = 'text_aut';
      $tp_fields['SC_propiedad_id_propiedad_cond'] = 'cond';
      $tp_fields['SC_propiedad_id_propiedad'] = 'select';
      $tp_fields['SC_direccion_cond'] = 'cond';
      $tp_fields['SC_direccion'] = 'text';
      $tp_fields['SC_operacion_cond'] = 'cond';
      $tp_fields['SC_operacion'] = 'select';
      $tp_fields['SC_correo_cond'] = 'cond';
      $tp_fields['SC_correo'] = 'text';
      $tp_fields['SC_valor_cond'] = 'cond';
      $tp_fields['SC_valor'] = 'text';
      $tp_fields['SC_valor_input_2'] = 'text';
      $tp_fields['SC_admoninmueble_cond'] = 'cond';
      $tp_fields['SC_admoninmueble'] = 'text';
      $tp_fields['SC_fechaingreso_cond'] = 'cond';
      $tp_fields['SC_fechaingreso_dia'] = 'text';
      $tp_fields['SC_fechaingreso_mes'] = 'text';
      $tp_fields['SC_fechaingreso_ano'] = 'text';
      $tp_fields['SC_fechaingreso_input_2_dia'] = 'text';
      $tp_fields['SC_fechaingreso_input_2_mes'] = 'text';
      $tp_fields['SC_fechaingreso_input_2_ano'] = 'text';
      $tp_fields['SC_estrato_cond'] = 'cond';
      $tp_fields['SC_estrato'] = 'text';
      $tp_fields['SC_estrato_input_2'] = 'text';
      $tp_fields['SC_metros_cond'] = 'cond';
      $tp_fields['SC_metros'] = 'text';
      $tp_fields['SC_metros_input_2'] = 'text';
      $tp_fields['SC_dormitorios_cond'] = 'cond';
      $tp_fields['SC_dormitorios'] = 'text';
      $tp_fields['SC_dormitorios_input_2'] = 'text';
      $tp_fields['SC_banos_cond'] = 'cond';
      $tp_fields['SC_banos'] = 'text';
      $tp_fields['SC_banos_input_2'] = 'text';
      $tp_fields['SC_llaves_cond'] = 'cond';
      $tp_fields['SC_llaves'] = 'text';
      $tp_fields['SC_llaves_input_2'] = 'text';
      $tp_fields['SC_sala_cond'] = 'cond';
      $tp_fields['SC_sala'] = 'text';
      $tp_fields['SC_sala_input_2'] = 'text';
      $tp_fields['SC_comedor_cond'] = 'cond';
      $tp_fields['SC_comedor'] = 'text';
      $tp_fields['SC_comedor_input_2'] = 'text';
      $tp_fields['SC_cocina_cond'] = 'cond';
      $tp_fields['SC_cocina'] = 'text';
      $tp_fields['SC_cocina_input_2'] = 'text';
      $tp_fields['SC_terraza_cond'] = 'cond';
      $tp_fields['SC_terraza'] = 'text';
      $tp_fields['SC_terraza_input_2'] = 'text';
      $tp_fields['SC_hservicio_cond'] = 'cond';
      $tp_fields['SC_hservicio'] = 'text';
      $tp_fields['SC_hservicio_input_2'] = 'text';
      $tp_fields['SC_patio_cond'] = 'cond';
      $tp_fields['SC_patio'] = 'text';
      $tp_fields['SC_patio_input_2'] = 'text';
      $tp_fields['SC_zlabores_cond'] = 'cond';
      $tp_fields['SC_zlabores'] = 'text';
      $tp_fields['SC_zlabores_input_2'] = 'text';
      $tp_fields['SC_estudio_cond'] = 'cond';
      $tp_fields['SC_estudio'] = 'text';
      $tp_fields['SC_estudio_input_2'] = 'text';
      $tp_fields['SC_ascensor_cond'] = 'cond';
      $tp_fields['SC_ascensor'] = 'text';
      $tp_fields['SC_ascensor_input_2'] = 'text';
      $tp_fields['SC_piscina_cond'] = 'cond';
      $tp_fields['SC_piscina'] = 'text';
      $tp_fields['SC_piscina_input_2'] = 'text';
      $tp_fields['SC_garaje_cond'] = 'cond';
      $tp_fields['SC_garaje'] = 'text';
      $tp_fields['SC_garaje_input_2'] = 'text';
      $tp_fields['SC_jardines_cond'] = 'cond';
      $tp_fields['SC_jardines'] = 'text';
      $tp_fields['SC_jardines_input_2'] = 'text';
      $tp_fields['SC_closet_cond'] = 'cond';
      $tp_fields['SC_closet'] = 'text';
      $tp_fields['SC_closet_input_2'] = 'text';
      $tp_fields['SC_NM_operador'] = 'text';
      if (is_file($NM_patch))
      {
          $SC_V8    = false;
          $NMfilter = file($NM_patch);
          $NMcmp_filter = explode("@NMF@", $NMfilter[0]);
          if (substr($NMcmp_filter[0], 0, 5) == "SC_V8")
          {
              $SC_V8 = true;
          }
          if (substr($NMcmp_filter[0], 0, 5) == "SC_V6" || substr($NMcmp_filter[0], 0, 5) == "SC_V8")
          {
              unset($NMcmp_filter[0]);
          }
          foreach ($NMcmp_filter as $Cada_cmp)
          {
              $Cada_cmp = explode("#NMF#", $Cada_cmp);
              if (isset($tb_fields_esp[$Cada_cmp[0]]))
              {
                  $Cada_cmp[0] = $tb_fields_esp[$Cada_cmp[0]];
              }
              if (!$SC_V8 && substr($Cada_cmp[0], 0, 11) != "div_ac_lab_" && substr($Cada_cmp[0], 0, 6) != "id_ac_")
              {
                  $Cada_cmp[0] = "SC_" . $Cada_cmp[0];
              }
              if (!isset($tp_fields[$Cada_cmp[0]]))
              {
                  continue;
              }
              $list   = array();
              $list_a = array();
              if (substr($Cada_cmp[1], 0, 10) == "_NM_array_")
              {
                  if (substr($Cada_cmp[1], 0, 17) == "_NM_array_#NMARR#")
                  {
                      $Sc_temp = explode("#NMARR#", substr($Cada_cmp[1], 17));
                      foreach ($Sc_temp as $Cada_val)
                      {
                          $list[]   = $Cada_val;
                          $tmp_pos  = strpos($Cada_val, "##@@");
                          $val_a    = ($tmp_pos !== false) ?  substr($Cada_val, $tmp_pos + 4) : $Cada_val;
                          $list_a[] = array('opt' => $Cada_val, 'value' => $val_a);
                      }
                  }
              }
              else
              {
                  $list[0] = $Cada_cmp[1];
              }
              if ($tp_fields[$Cada_cmp[0]] == 'dselect')
              {
                  $return_fields['set_dselect'][] = array('field' => $Cada_cmp[0], 'value' => $list_a);
              }
              elseif ($tp_fields[$Cada_cmp[0]] == 'fil_order')
              {
                  $return_fields['set_fil_order'][] = array('field' => $Cada_cmp[0], 'value' => $list);
              }
              elseif ($tp_fields[$Cada_cmp[0]] == 'selmult')
              {
                  if (count($list) == 1 && $list[0] == "")
                  {
                      continue;
                  }
                  $return_fields['set_selmult'][] = array('field' => $Cada_cmp[0], 'value' => $list);
              }
              elseif ($tp_fields[$Cada_cmp[0]] == 'checkbox')
              {
                  $return_fields['set_checkbox'][] = array('field' => $Cada_cmp[0], 'value' => $list);
              }
              else
              {
                  if (!isset($list[0]))
                  {
                      $list[0] = "";
                  }
                  if ($tp_fields[$Cada_cmp[0]] == 'html')
                  {
                      $return_fields['set_html'][] = array('field' => $Cada_cmp[0], 'value' => $list[0]);
                  }
                  elseif ($tp_fields[$Cada_cmp[0]] == 'radio')
                  {
                      $return_fields['set_radio'][] = array('field' => $Cada_cmp[0], 'value' => $list[0]);
                  }
                  elseif ($tp_fields[$Cada_cmp[0]] == 'cond' && in_array($list[0], $old_bi_opcs))
                  {
                      $Cada_cmp[1] = "bi_" . $list[0];
                      $return_fields['set_val'][] = array('field' => $Cada_cmp[0], 'value' => $Cada_cmp[1]);
                  }
                  else
                  {
                      $return_fields['set_val'][] = array('field' => $Cada_cmp[0], 'value' => $list[0]);
                  }
              }
          }
          $this->NM_curr_fil = $NM_filters;
      }
      return $return_fields;
   }
   function apaga_filtro()
   {
      global $NM_filters_del;
      if (isset($NM_filters_del) && !empty($NM_filters_del))
      { 
          $NM_patch = $this->NM_path_filter . "/" . $NM_filters_del;
          if (!is_file($NM_patch))
          {
              $NM_filters_del = sc_convert_encoding($NM_filters_del, "UTF-8", $_SESSION['scriptcase']['charset']);
              $NM_patch = $this->NM_path_filter . "/" . $NM_filters_del;
          }
          if (is_file($NM_patch))
          {
              @unlink($NM_patch);
          }
          if ($NM_filters_del == $this->NM_curr_fil)
          {
              $this->NM_curr_fil = "";
          }
      }
   }
   /**
    * @access  public
    */
   function trata_campos()
   {
      global $id_inmuebles_cond, $id_inmuebles,
             $area_id_zona_cond, $area_id_zona,
             $propietario_id_propietario_cond, $propietario_id_propietario, $propietario_id_propietario_autocomp,
             $ubicacion_id_ubicacion_cond, $ubicacion_id_ubicacion, $ubicacion_id_ubicacion_autocomp,
             $propiedad_id_propiedad_cond, $propiedad_id_propiedad,
             $direccion_cond, $direccion,
             $operacion_cond, $operacion,
             $correo_cond, $correo,
             $valor_cond, $valor, $valor_input_2,
             $admoninmueble_cond, $admoninmueble,
             $fechaingreso_cond, $fechaingreso, $fechaingreso_dia, $fechaingreso_mes, $fechaingreso_ano, $fechaingreso_input_2_dia, $fechaingreso_input_2_mes, $fechaingreso_input_2_ano,
             $estrato_cond, $estrato, $estrato_input_2,
             $metros_cond, $metros, $metros_input_2,
             $dormitorios_cond, $dormitorios, $dormitorios_input_2,
             $banos_cond, $banos, $banos_input_2,
             $llaves_cond, $llaves, $llaves_input_2,
             $sala_cond, $sala, $sala_input_2,
             $comedor_cond, $comedor, $comedor_input_2,
             $cocina_cond, $cocina, $cocina_input_2,
             $terraza_cond, $terraza, $terraza_input_2,
             $hservicio_cond, $hservicio, $hservicio_input_2,
             $patio_cond, $patio, $patio_input_2,
             $zlabores_cond, $zlabores, $zlabores_input_2,
             $estudio_cond, $estudio, $estudio_input_2,
             $ascensor_cond, $ascensor, $ascensor_input_2,
             $piscina_cond, $piscina, $piscina_input_2,
             $garaje_cond, $garaje, $garaje_input_2,
             $jardines_cond, $jardines, $jardines_input_2,
             $closet_cond, $closet, $closet_input_2, $nmgp_tab_label;

      $C_formatado = true;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_limpa.php", "F", "nm_limpa_valor") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      if (!empty($propietario_id_propietario_autocomp) && empty($propietario_id_propietario))
      {
          $propietario_id_propietario = $propietario_id_propietario_autocomp;
      }
      if (!empty($ubicacion_id_ubicacion_autocomp) && empty($ubicacion_id_ubicacion))
      {
          $ubicacion_id_ubicacion = $ubicacion_id_ubicacion_autocomp;
      }
      $id_inmuebles_cond_salva = $id_inmuebles_cond; 
      if (!isset($id_inmuebles_input_2) || $id_inmuebles_input_2 == "")
      {
          $id_inmuebles_input_2 = $id_inmuebles;
      }
      $area_id_zona_cond_salva = $area_id_zona_cond; 
      if (!isset($area_id_zona_input_2) || $area_id_zona_input_2 == "")
      {
          $area_id_zona_input_2 = $area_id_zona;
      }
      $propietario_id_propietario_cond_salva = $propietario_id_propietario_cond; 
      if (!isset($propietario_id_propietario_input_2) || $propietario_id_propietario_input_2 == "")
      {
          $propietario_id_propietario_input_2 = $propietario_id_propietario;
      }
      $ubicacion_id_ubicacion_cond_salva = $ubicacion_id_ubicacion_cond; 
      if (!isset($ubicacion_id_ubicacion_input_2) || $ubicacion_id_ubicacion_input_2 == "")
      {
          $ubicacion_id_ubicacion_input_2 = $ubicacion_id_ubicacion;
      }
      $propiedad_id_propiedad_cond_salva = $propiedad_id_propiedad_cond; 
      if (!isset($propiedad_id_propiedad_input_2) || $propiedad_id_propiedad_input_2 == "")
      {
          $propiedad_id_propiedad_input_2 = $propiedad_id_propiedad;
      }
      $direccion_cond_salva = $direccion_cond; 
      if (!isset($direccion_input_2) || $direccion_input_2 == "")
      {
          $direccion_input_2 = $direccion;
      }
      $operacion_cond_salva = $operacion_cond; 
      if (!isset($operacion_input_2) || $operacion_input_2 == "")
      {
          $operacion_input_2 = $operacion;
      }
      $correo_cond_salva = $correo_cond; 
      if (!isset($correo_input_2) || $correo_input_2 == "")
      {
          $correo_input_2 = $correo;
      }
      $valor_cond_salva = $valor_cond; 
      if (!isset($valor_input_2) || $valor_input_2 == "")
      {
          $valor_input_2 = $valor;
      }
      $admoninmueble_cond_salva = $admoninmueble_cond; 
      if (!isset($admoninmueble_input_2) || $admoninmueble_input_2 == "")
      {
          $admoninmueble_input_2 = $admoninmueble;
      }
      $fechaingreso_cond_salva = $fechaingreso_cond; 
      if (!isset($fechaingreso_input_2_dia) || $fechaingreso_input_2_dia == "")
      {
          $fechaingreso_input_2_dia = $fechaingreso_dia;
      }
      if (!isset($fechaingreso_input_2_mes) || $fechaingreso_input_2_mes == "")
      {
          $fechaingreso_input_2_mes = $fechaingreso_mes;
      }
      if (!isset($fechaingreso_input_2_ano) || $fechaingreso_input_2_ano == "")
      {
          $fechaingreso_input_2_ano = $fechaingreso_ano;
      }
      $estrato_cond_salva = $estrato_cond; 
      if (!isset($estrato_input_2) || $estrato_input_2 == "")
      {
          $estrato_input_2 = $estrato;
      }
      $metros_cond_salva = $metros_cond; 
      if (!isset($metros_input_2) || $metros_input_2 == "")
      {
          $metros_input_2 = $metros;
      }
      $dormitorios_cond_salva = $dormitorios_cond; 
      if (!isset($dormitorios_input_2) || $dormitorios_input_2 == "")
      {
          $dormitorios_input_2 = $dormitorios;
      }
      $banos_cond_salva = $banos_cond; 
      if (!isset($banos_input_2) || $banos_input_2 == "")
      {
          $banos_input_2 = $banos;
      }
      $llaves_cond_salva = $llaves_cond; 
      if (!isset($llaves_input_2) || $llaves_input_2 == "")
      {
          $llaves_input_2 = $llaves;
      }
      $sala_cond_salva = $sala_cond; 
      if (!isset($sala_input_2) || $sala_input_2 == "")
      {
          $sala_input_2 = $sala;
      }
      $comedor_cond_salva = $comedor_cond; 
      if (!isset($comedor_input_2) || $comedor_input_2 == "")
      {
          $comedor_input_2 = $comedor;
      }
      $cocina_cond_salva = $cocina_cond; 
      if (!isset($cocina_input_2) || $cocina_input_2 == "")
      {
          $cocina_input_2 = $cocina;
      }
      $terraza_cond_salva = $terraza_cond; 
      if (!isset($terraza_input_2) || $terraza_input_2 == "")
      {
          $terraza_input_2 = $terraza;
      }
      $hservicio_cond_salva = $hservicio_cond; 
      if (!isset($hservicio_input_2) || $hservicio_input_2 == "")
      {
          $hservicio_input_2 = $hservicio;
      }
      $patio_cond_salva = $patio_cond; 
      if (!isset($patio_input_2) || $patio_input_2 == "")
      {
          $patio_input_2 = $patio;
      }
      $zlabores_cond_salva = $zlabores_cond; 
      if (!isset($zlabores_input_2) || $zlabores_input_2 == "")
      {
          $zlabores_input_2 = $zlabores;
      }
      $estudio_cond_salva = $estudio_cond; 
      if (!isset($estudio_input_2) || $estudio_input_2 == "")
      {
          $estudio_input_2 = $estudio;
      }
      $ascensor_cond_salva = $ascensor_cond; 
      if (!isset($ascensor_input_2) || $ascensor_input_2 == "")
      {
          $ascensor_input_2 = $ascensor;
      }
      $piscina_cond_salva = $piscina_cond; 
      if (!isset($piscina_input_2) || $piscina_input_2 == "")
      {
          $piscina_input_2 = $piscina;
      }
      $garaje_cond_salva = $garaje_cond; 
      if (!isset($garaje_input_2) || $garaje_input_2 == "")
      {
          $garaje_input_2 = $garaje;
      }
      $jardines_cond_salva = $jardines_cond; 
      if (!isset($jardines_input_2) || $jardines_input_2 == "")
      {
          $jardines_input_2 = $jardines;
      }
      $closet_cond_salva = $closet_cond; 
      if (!isset($closet_input_2) || $closet_input_2 == "")
      {
          $closet_input_2 = $closet;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'];
      }
      if ($id_inmuebles_cond != "in")
      {
          nm_limpa_numero($id_inmuebles, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $id_inmuebles);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $id_inmuebles = implode(",", $Nm_sc_valores);
      }
      $tmp_pos = strpos($area_id_zona, "##@@");
      if ($tmp_pos === false) {
          $L_lookup = $area_id_zona;
      }
      else {
          $L_lookup = substr($area_id_zona, 0, $tmp_pos);
      }
      if ($this->NM_ajax_opcao != "ajax_grid_search_change_fil" && !empty($L_lookup) && !in_array($L_lookup, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['area_id_zona'])) {
          if (!empty($this->Campos_Mens_erro)) {$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "ZONA : " . $this->Ini->Nm_lang['lang_errm_ajax_data'];
      }
      $tmp_pos = strpos($propiedad_id_propiedad, "##@@");
      if ($tmp_pos === false) {
          $L_lookup = $propiedad_id_propiedad;
      }
      else {
          $L_lookup = substr($propiedad_id_propiedad, 0, $tmp_pos);
      }
      if ($this->NM_ajax_opcao != "ajax_grid_search_change_fil" && !empty($L_lookup) && !in_array($L_lookup, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['propiedad_id_propiedad'])) {
          if (!empty($this->Campos_Mens_erro)) {$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "TIPO DE INMUEBLE : " . $this->Ini->Nm_lang['lang_errm_ajax_data'];
      }
      $tmp_pos = strpos($operacion, "##@@");
      if ($tmp_pos === false) {
          $L_lookup = $operacion;
      }
      else {
          $L_lookup = substr($operacion, 0, $tmp_pos);
      }
      if ($this->NM_ajax_opcao != "ajax_grid_search_change_fil" && !empty($L_lookup) && !in_array($L_lookup, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['psq_check_ret']['operacion'])) {
          if (!empty($this->Campos_Mens_erro)) {$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "TIPO DE OPERACION : " . $this->Ini->Nm_lang['lang_errm_ajax_data'];
      }
      if ($valor_cond != "in")
      {
          nm_limpa_numero($valor, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $valor);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $valor = implode(",", $Nm_sc_valores);
      }
      if ($valor_cond != "in")
      {
          nm_limpa_numero($valor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($admoninmueble_cond != "in")
      {
          nm_limpa_numero($admoninmueble, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $admoninmueble);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $admoninmueble = implode(",", $Nm_sc_valores);
      }
      if ($estrato_cond != "in")
      {
          nm_limpa_numero($estrato, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $estrato);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $estrato = implode(",", $Nm_sc_valores);
      }
      if ($estrato_cond != "in")
      {
          nm_limpa_numero($estrato_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($metros_cond != "in")
      {
          nm_limpa_numero($metros, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $metros);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $metros = implode(",", $Nm_sc_valores);
      }
      if ($metros_cond != "in")
      {
          nm_limpa_numero($metros_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($dormitorios_cond != "in")
      {
          nm_limpa_numero($dormitorios, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $dormitorios);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $dormitorios = implode(",", $Nm_sc_valores);
      }
      if ($dormitorios_cond != "in")
      {
          nm_limpa_numero($dormitorios_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($banos_cond != "in")
      {
          nm_limpa_numero($banos, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $banos);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $banos = implode(",", $Nm_sc_valores);
      }
      if ($banos_cond != "in")
      {
          nm_limpa_numero($banos_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($llaves_cond != "in")
      {
          nm_limpa_numero($llaves, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $llaves);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $llaves = implode(",", $Nm_sc_valores);
      }
      if ($llaves_cond != "in")
      {
          nm_limpa_numero($llaves_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($sala_cond != "in")
      {
          nm_limpa_numero($sala, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $sala);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $sala = implode(",", $Nm_sc_valores);
      }
      if ($sala_cond != "in")
      {
          nm_limpa_numero($sala_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($comedor_cond != "in")
      {
          nm_limpa_numero($comedor, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $comedor);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $comedor = implode(",", $Nm_sc_valores);
      }
      if ($comedor_cond != "in")
      {
          nm_limpa_numero($comedor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($cocina_cond != "in")
      {
          nm_limpa_numero($cocina, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $cocina);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $cocina = implode(",", $Nm_sc_valores);
      }
      if ($cocina_cond != "in")
      {
          nm_limpa_numero($cocina_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($terraza_cond != "in")
      {
          nm_limpa_numero($terraza, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $terraza);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $terraza = implode(",", $Nm_sc_valores);
      }
      if ($terraza_cond != "in")
      {
          nm_limpa_numero($terraza_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($patio_cond != "in")
      {
          nm_limpa_numero($patio, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $patio);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $patio = implode(",", $Nm_sc_valores);
      }
      if ($patio_cond != "in")
      {
          nm_limpa_numero($patio_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($zlabores_cond != "in")
      {
          nm_limpa_numero($zlabores, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $zlabores);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $zlabores = implode(",", $Nm_sc_valores);
      }
      if ($zlabores_cond != "in")
      {
          nm_limpa_numero($zlabores_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($ascensor_cond != "in")
      {
          nm_limpa_numero($ascensor, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $ascensor);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $ascensor = implode(",", $Nm_sc_valores);
      }
      if ($ascensor_cond != "in")
      {
          nm_limpa_numero($ascensor_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($piscina_cond != "in")
      {
          nm_limpa_numero($piscina, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $piscina);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $piscina = implode(",", $Nm_sc_valores);
      }
      if ($piscina_cond != "in")
      {
          nm_limpa_numero($piscina_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($garaje_cond != "in")
      {
          nm_limpa_numero($garaje, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $garaje);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $garaje = implode(",", $Nm_sc_valores);
      }
      if ($garaje_cond != "in")
      {
          nm_limpa_numero($garaje_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($jardines_cond != "in")
      {
          nm_limpa_numero($jardines, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $jardines);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $jardines = implode(",", $Nm_sc_valores);
      }
      if ($jardines_cond != "in")
      {
          nm_limpa_numero($jardines_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      if ($closet_cond != "in")
      {
          nm_limpa_numero($closet, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      else
      {
          $Nm_sc_valores = explode(",", $closet);
          foreach ($Nm_sc_valores as $II => $Nm_sc_valor)
          {
              $Nm_sc_valor = trim($Nm_sc_valor);
              nm_limpa_numero($Nm_sc_valor, $_SESSION['scriptcase']['reg_conf']['grup_num']); 
              $Nm_sc_valores[$II] = $Nm_sc_valor;
          }
          $closet = implode(",", $Nm_sc_valores);
      }
      if ($closet_cond != "in")
      {
          nm_limpa_numero($closet_input_2, $_SESSION['scriptcase']['reg_conf']['grup_num']) ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['id_inmuebles'] = $id_inmuebles; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['id_inmuebles_cond'] = $id_inmuebles_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['area_id_zona'] = $area_id_zona; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['area_id_zona_cond'] = $area_id_zona_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propietario_id_propietario'] = $propietario_id_propietario; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propietario_id_propietario_cond'] = $propietario_id_propietario_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ubicacion_id_ubicacion'] = $ubicacion_id_ubicacion; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ubicacion_id_ubicacion_cond'] = $ubicacion_id_ubicacion_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propiedad_id_propiedad'] = $propiedad_id_propiedad; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['propiedad_id_propiedad_cond'] = $propiedad_id_propiedad_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['direccion'] = $direccion; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['direccion_cond'] = $direccion_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['operacion'] = $operacion; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['operacion_cond'] = $operacion_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['correo'] = $correo; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['correo_cond'] = $correo_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor'] = $valor; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor_input_2'] = $valor_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['valor_cond'] = $valor_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['admoninmueble'] = $admoninmueble; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['admoninmueble_cond'] = $admoninmueble_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_dia'] = $fechaingreso_dia; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_mes'] = $fechaingreso_mes; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_ano'] = $fechaingreso_ano; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_dia'] = $fechaingreso_input_2_dia; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_mes'] = $fechaingreso_input_2_mes; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2_ano'] = $fechaingreso_input_2_ano; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_cond'] = $fechaingreso_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato'] = $estrato; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato_input_2'] = $estrato_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estrato_cond'] = $estrato_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros'] = $metros; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros_input_2'] = $metros_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['metros_cond'] = $metros_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios'] = $dormitorios; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios_input_2'] = $dormitorios_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['dormitorios_cond'] = $dormitorios_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos'] = $banos; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos_input_2'] = $banos_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['banos_cond'] = $banos_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves'] = $llaves; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves_input_2'] = $llaves_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['llaves_cond'] = $llaves_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala'] = $sala; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala_input_2'] = $sala_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['sala_cond'] = $sala_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor'] = $comedor; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor_input_2'] = $comedor_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['comedor_cond'] = $comedor_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina'] = $cocina; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina_input_2'] = $cocina_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['cocina_cond'] = $cocina_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza'] = $terraza; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza_input_2'] = $terraza_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['terraza_cond'] = $terraza_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio'] = $hservicio; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio_input_2'] = $hservicio_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['hservicio_cond'] = $hservicio_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio'] = $patio; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio_input_2'] = $patio_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['patio_cond'] = $patio_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores'] = $zlabores; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores_input_2'] = $zlabores_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['zlabores_cond'] = $zlabores_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio'] = $estudio; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio_input_2'] = $estudio_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['estudio_cond'] = $estudio_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor'] = $ascensor; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor_input_2'] = $ascensor_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['ascensor_cond'] = $ascensor_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina'] = $piscina; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina_input_2'] = $piscina_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['piscina_cond'] = $piscina_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje'] = $garaje; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje_input_2'] = $garaje_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['garaje_cond'] = $garaje_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines'] = $jardines; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines_input_2'] = $jardines_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['jardines_cond'] = $jardines_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet'] = $closet; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet_input_2'] = $closet_input_2; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['closet_cond'] = $closet_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['NM_operador'] = $this->NM_operador; 
      if ($this->NM_ajax_flag && $this->NM_ajax_opcao == "ajax_grid_search")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'] = $Temp_Busca;
      }
      if ($propietario_id_propietario_cond != "in" && $propietario_id_propietario_cond != "bw" && !empty($propietario_id_propietario) && !is_numeric($propietario_id_propietario))
      {
          if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $this->Ini->Nm_lang['lang_errm_ajax_data'] . " : PROPIETARIO";
      }
      if ($propietario_id_propietario_cond == "bw" && ((!empty($propietario_id_propietario) && !is_numeric($propietario_id_propietario)) || (!empty($propietario_id_propietario_input_2) && !is_numeric($propietario_id_propietario_input_2)) ))
      {
          if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $this->Ini->Nm_lang['lang_errm_ajax_data'] . " : PROPIETARIO";
      }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      $Conteudo = $id_inmuebles;
      if (strtoupper($id_inmuebles_cond) != "II" && strtoupper($id_inmuebles_cond) != "QP" && strtoupper($id_inmuebles_cond) != "NP" && strtoupper($id_inmuebles_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['id_inmuebles'] = $Conteudo;
      $Conteudo = $area_id_zona;
      if (strpos($Conteudo, "##@@") !== false)
      {
          $Conteudo = substr($Conteudo, strpos($Conteudo, "##@@") + 4);
      }
      $this->cmp_formatado['area_id_zona'] = $Conteudo;
      if ($this->NM_case_insensitive)
      {
          $propietario_id_propietario = sc_strtoupper($propietario_id_propietario);
      }
      $propietario_id_propietario_look = substr($this->Db->qstr($propietario_id_propietario), 1, -1); 
      $nmgp_def_dados = array(); 
   if (is_numeric($propietario_id_propietario))
   { 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      else
      {
          $nm_comando = "select idproveedores, razon_social from proveedores where idproveedores = $propietario_id_propietario_look order by razon_social"; 
      }
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = NM_charset_to_utf8(trim($rs->fields[0]));
            $cmp2 = NM_charset_to_utf8(trim($rs->fields[1]));
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 
   } 

      if (!empty($nmgp_def_dados) && isset($cmp2) && !empty($cmp2))
      {
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
             $cmp2 = NM_conv_charset($cmp2, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cmp_formatado['propietario_id_propietario'] = $cmp2;
      }
      elseif (!empty($nmgp_def_dados) && isset($cmp1) && !empty($cmp1))
      {
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
             $cmp1 = NM_conv_charset($cmp1, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cmp_formatado['propietario_id_propietario'] = $cmp1;
      }
      else
      {
          $this->cmp_formatado['propietario_id_propietario'] = $propietario_id_propietario;
      }
      if ($this->NM_case_insensitive)
      {
          $ubicacion_id_ubicacion = sc_strtoupper($ubicacion_id_ubicacion);
      }
      $ubicacion_id_ubicacion_look = substr($this->Db->qstr($ubicacion_id_ubicacion), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select idmunicipios, nombremunicipio from municipio where idmunicipios = '$ubicacion_id_ubicacion_look' order by nombremunicipio"; 
      $this->Sel_case_sensitive($nm_comando);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         while (!$rs->EOF) 
         { 
            $cmp1 = NM_charset_to_utf8(trim($rs->fields[0]));
            $cmp2 = NM_charset_to_utf8(trim($rs->fields[1]));
            $nmgp_def_dados[] = array($cmp1 => $cmp2); 
            $rs->MoveNext() ; 
         } 
         $rs->Close() ; 
      } 
      else  
      {  
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit; 
      } 

      if (!empty($nmgp_def_dados) && isset($cmp2) && !empty($cmp2))
      {
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
             $cmp2 = NM_conv_charset($cmp2, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cmp_formatado['ubicacion_id_ubicacion'] = $cmp2;
      }
      elseif (!empty($nmgp_def_dados) && isset($cmp1) && !empty($cmp1))
      {
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
             $cmp1 = NM_conv_charset($cmp1, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cmp_formatado['ubicacion_id_ubicacion'] = $cmp1;
      }
      else
      {
          $this->cmp_formatado['ubicacion_id_ubicacion'] = $ubicacion_id_ubicacion;
      }
      $Conteudo = $propiedad_id_propiedad;
      if (strpos($Conteudo, "##@@") !== false)
      {
          $Conteudo = substr($Conteudo, strpos($Conteudo, "##@@") + 4);
      }
      $this->cmp_formatado['propiedad_id_propiedad'] = $Conteudo;
      $Conteudo = $direccion;
      $this->cmp_formatado['direccion'] = $Conteudo;
      $Conteudo = $operacion;
      if (strpos($Conteudo, "##@@") !== false)
      {
          $Conteudo = substr($Conteudo, strpos($Conteudo, "##@@") + 4);
      }
      $this->cmp_formatado['operacion'] = $Conteudo;
      $Conteudo = $correo;
      $this->cmp_formatado['correo'] = $Conteudo;
      $Conteudo = $valor;
      if (strtoupper($valor_cond) != "II" && strtoupper($valor_cond) != "QP" && strtoupper($valor_cond) != "NP" && strtoupper($valor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['valor'] = $Conteudo;
      $Conteudo = $valor_input_2;
      if (strtoupper($valor_cond) != "II" && strtoupper($valor_cond) != "QP" && strtoupper($valor_cond) != "NP" && strtoupper($valor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['valor_input_2'] = $Conteudo;
      $Conteudo = $admoninmueble;
      if (strtoupper($admoninmueble_cond) != "II" && strtoupper($admoninmueble_cond) != "QP" && strtoupper($admoninmueble_cond) != "NP" && strtoupper($admoninmueble_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['admoninmueble'] = $Conteudo;
      $Conteudo = $estrato;
      if (strtoupper($estrato_cond) != "II" && strtoupper($estrato_cond) != "QP" && strtoupper($estrato_cond) != "NP" && strtoupper($estrato_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['estrato'] = $Conteudo;
      $Conteudo = $estrato_input_2;
      if (strtoupper($estrato_cond) != "II" && strtoupper($estrato_cond) != "QP" && strtoupper($estrato_cond) != "NP" && strtoupper($estrato_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['estrato_input_2'] = $Conteudo;
      $Conteudo = $metros;
      if (strtoupper($metros_cond) != "II" && strtoupper($metros_cond) != "QP" && strtoupper($metros_cond) != "NP" && strtoupper($metros_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['metros'] = $Conteudo;
      $Conteudo = $metros_input_2;
      if (strtoupper($metros_cond) != "II" && strtoupper($metros_cond) != "QP" && strtoupper($metros_cond) != "NP" && strtoupper($metros_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['metros_input_2'] = $Conteudo;
      $Conteudo = $dormitorios;
      if (strtoupper($dormitorios_cond) != "II" && strtoupper($dormitorios_cond) != "QP" && strtoupper($dormitorios_cond) != "NP" && strtoupper($dormitorios_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['dormitorios'] = $Conteudo;
      $Conteudo = $dormitorios_input_2;
      if (strtoupper($dormitorios_cond) != "II" && strtoupper($dormitorios_cond) != "QP" && strtoupper($dormitorios_cond) != "NP" && strtoupper($dormitorios_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['dormitorios_input_2'] = $Conteudo;
      $Conteudo = $banos;
      if (strtoupper($banos_cond) != "II" && strtoupper($banos_cond) != "QP" && strtoupper($banos_cond) != "NP" && strtoupper($banos_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['banos'] = $Conteudo;
      $Conteudo = $banos_input_2;
      if (strtoupper($banos_cond) != "II" && strtoupper($banos_cond) != "QP" && strtoupper($banos_cond) != "NP" && strtoupper($banos_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['banos_input_2'] = $Conteudo;
      $Conteudo = $llaves;
      if (strtoupper($llaves_cond) != "II" && strtoupper($llaves_cond) != "QP" && strtoupper($llaves_cond) != "NP" && strtoupper($llaves_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['llaves'] = $Conteudo;
      $Conteudo = $llaves_input_2;
      if (strtoupper($llaves_cond) != "II" && strtoupper($llaves_cond) != "QP" && strtoupper($llaves_cond) != "NP" && strtoupper($llaves_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['llaves_input_2'] = $Conteudo;
      $Conteudo = $sala;
      if (strtoupper($sala_cond) != "II" && strtoupper($sala_cond) != "QP" && strtoupper($sala_cond) != "NP" && strtoupper($sala_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['sala'] = $Conteudo;
      $Conteudo = $sala_input_2;
      if (strtoupper($sala_cond) != "II" && strtoupper($sala_cond) != "QP" && strtoupper($sala_cond) != "NP" && strtoupper($sala_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['sala_input_2'] = $Conteudo;
      $Conteudo = $comedor;
      if (strtoupper($comedor_cond) != "II" && strtoupper($comedor_cond) != "QP" && strtoupper($comedor_cond) != "NP" && strtoupper($comedor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['comedor'] = $Conteudo;
      $Conteudo = $comedor_input_2;
      if (strtoupper($comedor_cond) != "II" && strtoupper($comedor_cond) != "QP" && strtoupper($comedor_cond) != "NP" && strtoupper($comedor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['comedor_input_2'] = $Conteudo;
      $Conteudo = $cocina;
      if (strtoupper($cocina_cond) != "II" && strtoupper($cocina_cond) != "QP" && strtoupper($cocina_cond) != "NP" && strtoupper($cocina_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['cocina'] = $Conteudo;
      $Conteudo = $cocina_input_2;
      if (strtoupper($cocina_cond) != "II" && strtoupper($cocina_cond) != "QP" && strtoupper($cocina_cond) != "NP" && strtoupper($cocina_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['cocina_input_2'] = $Conteudo;
      $Conteudo = $terraza;
      if (strtoupper($terraza_cond) != "II" && strtoupper($terraza_cond) != "QP" && strtoupper($terraza_cond) != "NP" && strtoupper($terraza_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['terraza'] = $Conteudo;
      $Conteudo = $terraza_input_2;
      if (strtoupper($terraza_cond) != "II" && strtoupper($terraza_cond) != "QP" && strtoupper($terraza_cond) != "NP" && strtoupper($terraza_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['terraza_input_2'] = $Conteudo;
      $Conteudo = $hservicio;
      $this->cmp_formatado['hservicio'] = $Conteudo;
      $Conteudo = $hservicio_input_2;
      $this->cmp_formatado['hservicio_input_2'] = $Conteudo;
      $Conteudo = $patio;
      if (strtoupper($patio_cond) != "II" && strtoupper($patio_cond) != "QP" && strtoupper($patio_cond) != "NP" && strtoupper($patio_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['patio'] = $Conteudo;
      $Conteudo = $patio_input_2;
      if (strtoupper($patio_cond) != "II" && strtoupper($patio_cond) != "QP" && strtoupper($patio_cond) != "NP" && strtoupper($patio_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['patio_input_2'] = $Conteudo;
      $Conteudo = $zlabores;
      if (strtoupper($zlabores_cond) != "II" && strtoupper($zlabores_cond) != "QP" && strtoupper($zlabores_cond) != "NP" && strtoupper($zlabores_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['zlabores'] = $Conteudo;
      $Conteudo = $zlabores_input_2;
      if (strtoupper($zlabores_cond) != "II" && strtoupper($zlabores_cond) != "QP" && strtoupper($zlabores_cond) != "NP" && strtoupper($zlabores_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['zlabores_input_2'] = $Conteudo;
      $Conteudo = $estudio;
      $this->cmp_formatado['estudio'] = $Conteudo;
      $Conteudo = $estudio_input_2;
      $this->cmp_formatado['estudio_input_2'] = $Conteudo;
      $Conteudo = $ascensor;
      if (strtoupper($ascensor_cond) != "II" && strtoupper($ascensor_cond) != "QP" && strtoupper($ascensor_cond) != "NP" && strtoupper($ascensor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['ascensor'] = $Conteudo;
      $Conteudo = $ascensor_input_2;
      if (strtoupper($ascensor_cond) != "II" && strtoupper($ascensor_cond) != "QP" && strtoupper($ascensor_cond) != "NP" && strtoupper($ascensor_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['ascensor_input_2'] = $Conteudo;
      $Conteudo = $piscina;
      if (strtoupper($piscina_cond) != "II" && strtoupper($piscina_cond) != "QP" && strtoupper($piscina_cond) != "NP" && strtoupper($piscina_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['piscina'] = $Conteudo;
      $Conteudo = $piscina_input_2;
      if (strtoupper($piscina_cond) != "II" && strtoupper($piscina_cond) != "QP" && strtoupper($piscina_cond) != "NP" && strtoupper($piscina_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['piscina_input_2'] = $Conteudo;
      $Conteudo = $garaje;
      if (strtoupper($garaje_cond) != "II" && strtoupper($garaje_cond) != "QP" && strtoupper($garaje_cond) != "NP" && strtoupper($garaje_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['garaje'] = $Conteudo;
      $Conteudo = $garaje_input_2;
      if (strtoupper($garaje_cond) != "II" && strtoupper($garaje_cond) != "QP" && strtoupper($garaje_cond) != "NP" && strtoupper($garaje_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['garaje_input_2'] = $Conteudo;
      $Conteudo = $jardines;
      if (strtoupper($jardines_cond) != "II" && strtoupper($jardines_cond) != "QP" && strtoupper($jardines_cond) != "NP" && strtoupper($jardines_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['jardines'] = $Conteudo;
      $Conteudo = $jardines_input_2;
      if (strtoupper($jardines_cond) != "II" && strtoupper($jardines_cond) != "QP" && strtoupper($jardines_cond) != "NP" && strtoupper($jardines_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['jardines_input_2'] = $Conteudo;
      $Conteudo = $closet;
      if (strtoupper($closet_cond) != "II" && strtoupper($closet_cond) != "QP" && strtoupper($closet_cond) != "NP" && strtoupper($closet_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['closet'] = $Conteudo;
      $Conteudo = $closet_input_2;
      if (strtoupper($closet_cond) != "II" && strtoupper($closet_cond) != "QP" && strtoupper($closet_cond) != "NP" && strtoupper($closet_cond) != "IN") 
      { 
          nmgp_Form_Num_Val($Conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      } 
      $this->cmp_formatado['closet_input_2'] = $Conteudo;
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca_ant']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'];
      }

      //----- $id_inmuebles
      $this->Date_part = false;
      if (isset($id_inmuebles) || $id_inmuebles_cond == "nu" || $id_inmuebles_cond == "nn" || $id_inmuebles_cond == "ep" || $id_inmuebles_cond == "ne")
      {
         $this->monta_condicao("ID_INMUEBLES", $id_inmuebles_cond, $id_inmuebles, "", "id_inmuebles");
      }

      //----- $area_id_zona
      $this->Date_part = false;
      if (isset($area_id_zona))
      {
         $this->monta_condicao("Area_ID_Zona", $area_id_zona_cond, $area_id_zona, "", "area_id_zona");
      }

      //----- $propietario_id_propietario
      $this->Date_part = false;
      if (isset($propietario_id_propietario) || $propietario_id_propietario_cond == "nu" || $propietario_id_propietario_cond == "nn" || $propietario_id_propietario_cond == "ep" || $propietario_id_propietario_cond == "ne")
      {
         $this->monta_condicao("Propietario_ID_PROPIETARIO", $propietario_id_propietario_cond, $propietario_id_propietario, "", "propietario_id_propietario");
      }

      //----- $ubicacion_id_ubicacion
      $this->Date_part = false;
      if (isset($ubicacion_id_ubicacion) || $ubicacion_id_ubicacion_cond == "nu" || $ubicacion_id_ubicacion_cond == "nn" || $ubicacion_id_ubicacion_cond == "ep" || $ubicacion_id_ubicacion_cond == "ne")
      {
         $this->monta_condicao("Ubicacion_ID_UBICACION", $ubicacion_id_ubicacion_cond, $ubicacion_id_ubicacion, "", "ubicacion_id_ubicacion");
      }

      //----- $propiedad_id_propiedad
      $this->Date_part = false;
      if (isset($propiedad_id_propiedad))
      {
         $this->monta_condicao("Propiedad_ID_PROPIEDAD", $propiedad_id_propiedad_cond, $propiedad_id_propiedad, "", "propiedad_id_propiedad");
      }

      //----- $direccion
      $this->Date_part = false;
      if (isset($direccion) || $direccion_cond == "nu" || $direccion_cond == "nn" || $direccion_cond == "ep" || $direccion_cond == "ne")
      {
         $this->monta_condicao("Direccion", $direccion_cond, $direccion, "", "direccion");
      }

      //----- $operacion
      $this->Date_part = false;
      if (isset($operacion))
      {
         $this->monta_condicao("Operacion", $operacion_cond, $operacion, "", "operacion");
      }

      //----- $valor
      $this->Date_part = false;
      if (isset($valor) || $valor_cond == "nu" || $valor_cond == "nn" || $valor_cond == "ep" || $valor_cond == "ne")
      {
         $this->monta_condicao("Valor", $valor_cond, $valor, $valor_input_2, "valor");
      }

      //----- $admoninmueble
      $this->Date_part = false;
      if (isset($admoninmueble) || $admoninmueble_cond == "nu" || $admoninmueble_cond == "nn" || $admoninmueble_cond == "ep" || $admoninmueble_cond == "ne")
      {
         $this->monta_condicao("AdmonInmueble", $admoninmueble_cond, $admoninmueble, "", "admoninmueble");
      }

      //----- $fechaingreso
      $this->Date_part = false;
      if ($fechaingreso_cond != "bi_TP")
      {
          $fechaingreso_cond = strtoupper($fechaingreso_cond);
          $Dtxt = "";
          $val  = array();
          $Dtxt .= $fechaingreso_ano;
          $Dtxt .= $fechaingreso_mes;
          $Dtxt .= $fechaingreso_dia;
          $val[0]['ano'] = $fechaingreso_ano;
          $val[0]['mes'] = $fechaingreso_mes;
          $val[0]['dia'] = $fechaingreso_dia;
          if ($fechaingreso_cond == "BW")
          {
              $val[1]['ano'] = $fechaingreso_input_2_ano;
              $val[1]['mes'] = $fechaingreso_input_2_mes;
              $val[1]['dia'] = $fechaingreso_input_2_dia;
          }
          $this->Operador_date_part = "";
          $this->Lang_date_part     = "";
          $this->nm_prep_date($val, "DT", "DATETIME", $fechaingreso_cond, "", "data");
          $fechaingreso = $val[0];
          $this->cmp_formatado['fechaingreso'] = $val[0];
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso'] = $val[0];
          $this->nm_data->SetaData($this->cmp_formatado['fechaingreso'], "YYYY-MM-DD HH:II:SS");
          $this->cmp_formatado['fechaingreso'] = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "dmY"));
          if ($fechaingreso_cond == "BW")
          {
              $fechaingreso_input_2     = $val[1];
              $this->cmp_formatado['fechaingreso_input_2'] = $val[1];
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']['fechaingreso_input_2'] = $val[1];
              $this->nm_data->SetaData($this->cmp_formatado['fechaingreso_input_2'], "YYYY-MM-DD HH:II:SS");
              $this->cmp_formatado['fechaingreso_input_2'] = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "dmY"));
          }
          if (!empty($Dtxt) || $fechaingreso_cond == "NU" || $fechaingreso_cond == "NN"|| $fechaingreso_cond == "EP"|| $fechaingreso_cond == "NE")
          {
              $this->monta_condicao("FechaIngreso", $fechaingreso_cond, $fechaingreso, $fechaingreso_input_2, 'fechaingreso', 'DATETIME');
          }
      }

      //----- $estrato
      $this->Date_part = false;
      if (isset($estrato) || $estrato_cond == "nu" || $estrato_cond == "nn" || $estrato_cond == "ep" || $estrato_cond == "ne")
      {
         $this->monta_condicao("Estrato", $estrato_cond, $estrato, $estrato_input_2, "estrato");
      }

      //----- $metros
      $this->Date_part = false;
      if (isset($metros) || $metros_cond == "nu" || $metros_cond == "nn" || $metros_cond == "ep" || $metros_cond == "ne")
      {
         $this->monta_condicao("Metros", $metros_cond, $metros, $metros_input_2, "metros");
      }

      //----- $dormitorios
      $this->Date_part = false;
      if (isset($dormitorios) || $dormitorios_cond == "nu" || $dormitorios_cond == "nn" || $dormitorios_cond == "ep" || $dormitorios_cond == "ne")
      {
         $this->monta_condicao("Dormitorios", $dormitorios_cond, $dormitorios, $dormitorios_input_2, "dormitorios");
      }

      //----- $banos
      $this->Date_part = false;
      if (isset($banos) || $banos_cond == "nu" || $banos_cond == "nn" || $banos_cond == "ep" || $banos_cond == "ne")
      {
         $this->monta_condicao("Banos", $banos_cond, $banos, $banos_input_2, "banos");
      }

      //----- $llaves
      $this->Date_part = false;
      if (isset($llaves) || $llaves_cond == "nu" || $llaves_cond == "nn" || $llaves_cond == "ep" || $llaves_cond == "ne")
      {
         $this->monta_condicao("LLaves", $llaves_cond, $llaves, $llaves_input_2, "llaves");
      }

      //----- $sala
      $this->Date_part = false;
      if (isset($sala) || $sala_cond == "nu" || $sala_cond == "nn" || $sala_cond == "ep" || $sala_cond == "ne")
      {
         $this->monta_condicao("Sala", $sala_cond, $sala, $sala_input_2, "sala");
      }

      //----- $comedor
      $this->Date_part = false;
      if (isset($comedor) || $comedor_cond == "nu" || $comedor_cond == "nn" || $comedor_cond == "ep" || $comedor_cond == "ne")
      {
         $this->monta_condicao("Comedor", $comedor_cond, $comedor, $comedor_input_2, "comedor");
      }

      //----- $cocina
      $this->Date_part = false;
      if (isset($cocina) || $cocina_cond == "nu" || $cocina_cond == "nn" || $cocina_cond == "ep" || $cocina_cond == "ne")
      {
         $this->monta_condicao("Cocina", $cocina_cond, $cocina, $cocina_input_2, "cocina");
      }

      //----- $terraza
      $this->Date_part = false;
      if (isset($terraza) || $terraza_cond == "nu" || $terraza_cond == "nn" || $terraza_cond == "ep" || $terraza_cond == "ne")
      {
         $this->monta_condicao("Terraza", $terraza_cond, $terraza, $terraza_input_2, "terraza");
      }

      //----- $hservicio
      $this->Date_part = false;
      if (isset($hservicio) || $hservicio_cond == "nu" || $hservicio_cond == "nn" || $hservicio_cond == "ep" || $hservicio_cond == "ne")
      {
         $this->monta_condicao("Hservicio", $hservicio_cond, $hservicio, $hservicio_input_2, "hservicio");
      }

      //----- $patio
      $this->Date_part = false;
      if (isset($patio) || $patio_cond == "nu" || $patio_cond == "nn" || $patio_cond == "ep" || $patio_cond == "ne")
      {
         $this->monta_condicao("Patio", $patio_cond, $patio, $patio_input_2, "patio");
      }

      //----- $zlabores
      $this->Date_part = false;
      if (isset($zlabores) || $zlabores_cond == "nu" || $zlabores_cond == "nn" || $zlabores_cond == "ep" || $zlabores_cond == "ne")
      {
         $this->monta_condicao("Zlabores", $zlabores_cond, $zlabores, $zlabores_input_2, "zlabores");
      }

      //----- $estudio
      $this->Date_part = false;
      if (isset($estudio) || $estudio_cond == "nu" || $estudio_cond == "nn" || $estudio_cond == "ep" || $estudio_cond == "ne")
      {
         $this->monta_condicao("Estudio", $estudio_cond, $estudio, $estudio_input_2, "estudio");
      }

      //----- $ascensor
      $this->Date_part = false;
      if (isset($ascensor) || $ascensor_cond == "nu" || $ascensor_cond == "nn" || $ascensor_cond == "ep" || $ascensor_cond == "ne")
      {
         $this->monta_condicao("Ascensor", $ascensor_cond, $ascensor, $ascensor_input_2, "ascensor");
      }

      //----- $piscina
      $this->Date_part = false;
      if (isset($piscina) || $piscina_cond == "nu" || $piscina_cond == "nn" || $piscina_cond == "ep" || $piscina_cond == "ne")
      {
         $this->monta_condicao("Piscina", $piscina_cond, $piscina, $piscina_input_2, "piscina");
      }

      //----- $garaje
      $this->Date_part = false;
      if (isset($garaje) || $garaje_cond == "nu" || $garaje_cond == "nn" || $garaje_cond == "ep" || $garaje_cond == "ne")
      {
         $this->monta_condicao("Garaje", $garaje_cond, $garaje, $garaje_input_2, "garaje");
      }

      //----- $jardines
      $this->Date_part = false;
      if (isset($jardines) || $jardines_cond == "nu" || $jardines_cond == "nn" || $jardines_cond == "ep" || $jardines_cond == "ne")
      {
         $this->monta_condicao("Jardines", $jardines_cond, $jardines, $jardines_input_2, "jardines");
      }

      //----- $closet
      $this->Date_part = false;
      if (isset($closet) || $closet_cond == "nu" || $closet_cond == "nn" || $closet_cond == "ep" || $closet_cond == "ne")
      {
         $this->monta_condicao("Closet", $closet_cond, $closet, $closet_input_2, "closet");
      }
   }

   /**
    * @access  public
    */
   function Sel_case_sensitive(&$comando_sel)
   {
      if ($this->NM_case_insensitive)
      {
          $comando_sel = str_replace("#lowerI#", "Upper(", $comando_sel);
          $comando_sel = str_replace("#lowerF#", ")", $comando_sel);
      }
      else
      {
          $comando_sel = str_replace("#lowerI#", "", $comando_sel);
          $comando_sel = str_replace("#lowerF#", "", $comando_sel);
      }
   }
   function finaliza_resultado()
   {
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_fast'] = "";
      if ("" == $this->comando_filtro)
      {
          $this->comando = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_orig'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']) && $_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'] = NM_conv_charset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'], "UTF-8", $_SESSION['scriptcase']['charset']);
      }

      $this->Sel_case_sensitive($this->comando);
      $this->Sel_case_sensitive($this->comando_sum);
      $this->Sel_case_sensitive($this->comando_filtro);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_lookup']  = $this->comando_sum . $this->comando_fim;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq']         = $this->comando . $this->comando_fim;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['opcao']              = "pesq";
      if ("" == $this->comando_filtro)
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_filtro'] = "";
      }
      else
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_filtro'] = " (" . $this->comando_filtro . ")";
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq'] != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_ant'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca_ant'] != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'])
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['cond_pesq'] .= $this->NM_operador;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['contr_array_resumo'] = "NAO";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['contr_total_geral']  = "NAO";
         unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['tot_geral']);
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_ant'] = $this->comando . $this->comando_fim;
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['fast_search']);

      $this->retorna_pesq();
   }
   function jqueryCalendarDtFormat($sFormat, $sSep)
   {
       $sFormat = chunk_split(str_replace('yyyy', 'yy', $sFormat), 2, $sSep);

       if ($sSep == substr($sFormat, -1))
       {
           $sFormat = substr($sFormat, 0, -1);
       }

       return $sFormat;
   } // jqueryCalendarDtFormat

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

   
   function css_obj_select_ajax($Obj)
   {
      switch ($Obj)
      {
         case "area_id_zona" : return ('class="scFilterObjectOdd"'); break;
         case "propiedad_id_propiedad" : return ('class="scFilterObjectOdd"'); break;
         case "operacion" : return ('class="scFilterObjectEven"'); break;
         default       : return ("");
      }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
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
              if ($cont2 >= $tam_campo)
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
   function nm_conv_data_db($dt_in, $form_in, $form_out)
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
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
function enlaces_head(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
}

?>

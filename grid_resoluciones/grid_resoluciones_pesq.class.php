<?php

class grid_resoluciones_pesq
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
      $this->Ini->Str_btn_filter = "scriptcase9_SweetBlue/scriptcase9_SweetBlue" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Str_btn_filter_css  = "scriptcase9_SweetBlue/scriptcase9_SweetBlue.css";
      $this->Ini->str_google_fonts = (isset($str_google_fonts) && !empty($str_google_fonts))?$str_google_fonts:'';
      include($this->Ini->path_btn . $this->Ini->Str_btn_filter);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['path_libs_php'] = $this->Ini->path_lib_php;
      $this->Img_sep_filter = "/" . trim($str_toolbar_separator);
      $this->Block_img_col  = trim($str_block_col);
      $this->Block_img_exp  = trim($str_block_exp);
      $this->Bubble_tail    = trim($str_bubble_tail);
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_config_btn.php", "F", "nmButtonOutput"); 
      $this->NM_case_insensitive = false;
      $this->init();
      if ($this->NM_ajax_flag)
      {
          ob_start();
          $this->Arr_result = array();
          $this->processa_ajax();
          $Temp = ob_get_clean();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "igual";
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
                  $Opt_filter .= "<option value=\"\">" . grid_resoluciones_pack_protect_string($Nome_filter) . "</option>\r\n";
              }
              $Opt_filter .= "<option value=\"" . grid_resoluciones_pack_protect_string($Tipo_filter[0]) . "\">.." . grid_resoluciones_pack_protect_string($Cada_filter) .  "</option>\r\n";
          }
          $Ajax_select  = "<SELECT id=\"sel_recup_filters_bot\" name=\"NM_filters_bot\" onChange=\"nm_submit_filter(this, 'bot');\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_bot", 'value' => $Ajax_select);
          $Ajax_select = "<SELECT id=\"sel_filters_del_bot\" class=\"scFilterToolbar_obj\" name=\"NM_filters_del_bot\" size=\"1\">\r\n";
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
                  $Opt_filter .= "<option value=\"\">" .  grid_resoluciones_pack_protect_string($Nome_filter) . "</option>\r\n";
              }
              $Opt_filter .= "<option value=\"" . grid_resoluciones_pack_protect_string($Tipo_filter[0]) . "\">.." . grid_resoluciones_pack_protect_string($Cada_filter) .  "</option>\r\n";
          }
          $Ajax_select  = "<SELECT id=\"sel_recup_filters_bot\" class=\"scFilterToolbar_obj\" style=\"display:". (count($this->NM_fil_ant)>0?'':'none') .";\" name=\"NM_filters_bot\" onChange=\"nm_submit_filter(this, 'bot');\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_bot", 'value' => $Ajax_select);
          $Ajax_select = "<SELECT id=\"sel_filters_del_bot\" class=\"scFilterToolbar_obj\" name=\"NM_filters_del_bot\" size=\"1\">\r\n";
          $Ajax_select .= $Opt_filter;
          $Ajax_select .= "</SELECT>\r\n";
          $this->Arr_result['setValue'][] = array('field' => "idAjaxSelect_NM_filters_del_bot", 'value' => $Ajax_select);
      }
      if ($this->NM_ajax_opcao == "ajax_filter_select")
      {
          ob_end_clean();
          ob_end_clean();
          $this->Arr_result = $this->recupera_filtro($NM_filters);
      }

      if ($this->NM_ajax_opcao == 'autocomp_prefijo')
      {
          $prefijo = ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($_GET['q'])) ? sc_convert_encoding($_GET['q'], $_SESSION['scriptcase']['charset'], "UTF-8") : $_GET['q'];
          $nmgp_def_dados = $this->lookup_ajax_prefijo($prefijo);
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
   function lookup_ajax_prefijo($prefijo)
   {
      $prefijo = substr($this->Db->qstr($prefijo), 1, -1);
            $prefijo_look = substr($this->Db->qstr($prefijo), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select prefijo, prefijo from factura_parametros where  prefijo like '%" . $prefijo . "%' order by prefijo"; 
      unset($cmp1,$cmp2);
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
      $nm_ini_lower = "";
      $nm_fim_lower = "";
      $Nm_numeric[] = "id_factp";$Nm_numeric[] = "idcentrocosto";$Nm_numeric[] = "res_electronica";$Nm_numeric[] = "es_pos_electronico";
      $campo_join = strtolower(str_replace(".", "_", $nome));
      if (in_array($campo_join, $Nm_numeric))
      {
          if ($condicao == "EP" || $condicao == "NE")
          {
              return;
          }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['decimal_db'] == ".")
         {
            $nm_aspas  = "";
            $nm_aspas1 = "";
         }
         if ($condicao != "IN")
         {
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['decimal_db'] == ".")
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
      $Nm_datas[] = "fecha_vence";$Nm_datas[] = "fecha_vence";
      if (in_array($campo_join, $Nm_datas))
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
             $nm_aspas  = "#";
             $nm_aspas1 = "#";
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date']))
          {
              $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date'];
              $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_sep_date1'];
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
         $nome_sum = "factura_parametros.$nome";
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
         if (in_array($campo_join, $Nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase) && ($condicao == "II" || $condicao == "QP" || $condicao == "NP"))
         {
             $nome     = "CAST ($nome AS VARCHAR)";
             $nome_sum = "CAST ($nome_sum AS VARCHAR)";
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
         switch ($condicao)
         {
            case "EQ":     // 
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower. " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "II":     // 
               if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && $this->NM_case_insensitive)
               {
                   $op_all       = " ilike ";
                   $nm_ini_lower = "";
                   $nm_fim_lower = "";
               }
               else
               {
                   $op_all = " like ";
               }
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . $nm_ini_lower . "'" . $campo . "%'" . $nm_fim_lower;
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . $op_all . $nm_ini_lower . "'" . $campo . "%'" . $nm_fim_lower;
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . $nm_ini_lower . "'" . $campo . "%'" . $nm_fim_lower;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_strt'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
             case "QP";     // 
             case "NP";     // 
                $concat = " " . $this->NM_operador . " ";
                if ($condicao == "QP")
                {
                    $op_all    = " #sc_like_# ";
                    $lang_like = $this->Ini->Nm_lang['lang_srch_like'];
                }
                else
                {
                    $op_all    = " not #sc_like_# ";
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
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . ": " . $NM_cond . "##*@@";
                   }
               }
               else
               {
                   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && $this->NM_case_insensitive)
                   {
                       $op_all       = str_replace("#sc_like_#", "ilike", $op_all);
                       $nm_ini_lower = "";
                       $nm_fim_lower = "";
                   }
                   else
                   {
                       $op_all = str_replace("#sc_like_#", "like", $op_all);
                   }
                   $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
                   $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . $op_all . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
                   $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . $op_all . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
                   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $lang_like . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
               }
            break;
            case "DF":     // 
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_diff'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "GT":     // 
               $this->comando        .= " $nome > " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum > " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome > " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_grtr'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "GE":     // 
               $this->comando        .= " $nome >= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum >= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome >= " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_grtr_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "LT":     // 
               $this->comando        .= " $nome < " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum < " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome < " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_less'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "LE":     // 
               $this->comando        .= " $nome <= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum <= " . $nm_aspas . $campo . $nm_aspas1;
               $this->comando_filtro .= " $nome <= " . $nm_aspas . $campo . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_less_equl'] . " " . $this->cmp_formatado[$nome_campo] . "##*@@";
            break;
            case "BW":     // 
               $this->comando        .= " $nome between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $this->comando_sum    .= " $nome_sum between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $this->comando_filtro .= " $nome between " . $nm_aspas . $campo . $nm_aspas1 . " and " . $nm_aspas . $campo2 . $nm_aspas1;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_betw'] . " " . $this->cmp_formatado[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_and_cond'] . " " . $this->cmp_formatado[$nome_campo . "_input_2"] . "##*@@";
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
                      $cond_str .= $nm_ini_lower . $nm_aspas . $nm_sc_valor . $nm_aspas1 . $nm_fim_lower;
                      $nm_cond  .= $nm_aspas . $nm_sc_valor . $nm_aspas1;
                   }
               }
               $this->comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $cond_str . ")";
               $this->comando_sum    .= $nm_ini_lower . $nome_sum . $nm_fim_lower . " in (" . $cond_str . ")";
               $this->comando_filtro .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $cond_str . ")";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_like'] . " " . $nm_cond . "##*@@";
            break;
            case "NU":     // 
               $this->comando        .= " $nome IS NULL ";
               $this->comando_sum    .= " $nome_sum IS NULL ";
               $this->comando_filtro .= " $nome IS NULL ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_null'] . "##*@@";
            break;
            case "NN":     // 
               $this->comando        .= " $nome IS NOT NULL ";
               $this->comando_sum    .= " $nome_sum IS NOT NULL ";
               $this->comando_filtro .= " $nome IS NOT NULL ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_nnul'] . "##*@@";
            break;
            case "EP":     // 
               $this->comando        .= " $nome = '' ";
               $this->comando_sum    .= " $nome_sum = '' ";
               $this->comando_filtro .= " $nome = '' ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_empty'] . "##*@@";
            break;
            case "NE":     // 
               $this->comando        .= " $nome <> '' ";
               $this->comando_sum    .= " $nome_sum <> '' ";
               $this->comando_filtro .= " $nome <> '' ";
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $nmgp_tab_label[$nome_campo] . " " . $this->Ini->Nm_lang['lang_srch_nempty'] . "##*@@";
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
 <TITLE>Resoluciones de facturación</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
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
<BODY class="scGridPage">
<FORM style="display:none;" name="form_ok" method="POST" action="<?php echo $NM_retorno; ?>" target="_self">
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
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
       header("X-XSS-Protection: 1; mode=block");
       header("X-Frame-Options: SAMEORIGIN");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Resoluciones de facturación</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <script type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/scInput.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/jquery.scInput.js"></script>
 <script type="text/javascript" src="../_lib/lib/js/jquery.scInput2.js"></script>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/select2/js/select2.full.min.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_error.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_error<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Str_btn_filter_css ?>" /> 
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/font-awesome/css/all.min.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_filter.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_filter<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>grid_resoluciones/grid_resoluciones_fil_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />
</HEAD>
<?php
$vertical_center = '';
?>
<BODY class="scFilterPage" style="<?php echo $vertical_center ?>">
<?php echo $this->Ini->Ajax_result_set ?>
<SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_js . "/browserSniffer.js" ?>"></SCRIPT>
   <script type="text/javascript">
     var applicationKeys = '';
     applicationKeys += 'ctrl+k';
     applicationKeys += ',';
     applicationKeys += 'ctrl+enter';
     applicationKeys += ',';
     applicationKeys += 'ctrl+e';
     applicationKeys += ',';
     applicationKeys += 'f1';
     applicationKeys += ',';
     applicationKeys += 'alt+q';
     var hotkeyList = '';
     function execHotKey(e, h) {
         var hotkey_fired = false
         switch (true) {
             case (['ctrl+k'].indexOf(h.key) > -1):
                 hotkey_fired = process_hotkeys('sys_format_lim');
                 break;
             case (['ctrl+enter'].indexOf(h.key) > -1):
                 hotkey_fired = process_hotkeys('sys_format_fi2');
                 break;
             case (['ctrl+e'].indexOf(h.key) > -1):
                 hotkey_fired = process_hotkeys('sys_format_edi');
                 break;
             case (['f1'].indexOf(h.key) > -1):
                 hotkey_fired = process_hotkeys('sys_format_webh');
                 break;
             case (['alt+q'].indexOf(h.key) > -1):
                 hotkey_fired = process_hotkeys('sys_format_sai');
                 break;
         }
         if (hotkey_fired) {
             e.preventDefault();
             return false;
         } else {
             return true;
         }
     }
   </script>
   <script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
   <script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
        <script type="text/javascript">
          var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
          var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
          var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) ?>";
        </script>
 <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></script>
 <script type="text/javascript" src="grid_resoluciones_ajax_search.js"></script>
 <script type="text/javascript" src="grid_resoluciones_ajax.js"></script>
 <script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
   var sc_ajaxBg = '<?php echo $this->Ini->Color_bg_ajax ?>';
   var sc_ajaxBordC = '<?php echo $this->Ini->Border_c_ajax ?>';
   var sc_ajaxBordS = '<?php echo $this->Ini->Border_s_ajax ?>';
   var sc_ajaxBordW = '<?php echo $this->Ini->Border_w_ajax ?>';
 </script>
<script type="text/javascript" src="grid_resoluciones_message.js"></script>
<link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_filter ?>_sweetalert.css" />
<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod']; ?>/third/sweetalert/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_prod']; ?>/third/sweetalert/polyfill.min.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
<script type="text/javascript">
$(function() {
<?php
if (count($this->nm_mens_alert) || count($this->Ini->nm_mens_alert)) {
   if (isset($this->Ini->nm_mens_alert) && !empty($this->Ini->nm_mens_alert))
   {
       if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
       {
           $this->nm_mens_alert   = array_merge($this->Ini->nm_mens_alert, $this->nm_mens_alert);
           $this->nm_params_alert = array_merge($this->Ini->nm_params_alert, $this->nm_params_alert);
       }
       else
       {
           $this->nm_mens_alert   = $this->Ini->nm_mens_alert;
           $this->nm_params_alert = $this->Ini->nm_params_alert;
       }
   }
   if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
   {
       foreach ($this->nm_mens_alert as $i_alert => $mensagem)
       {
           $alertParams = array();
           if (isset($this->nm_params_alert[$i_alert]))
           {
               foreach ($this->nm_params_alert[$i_alert] as $paramName => $paramValue)
               {
                   if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('background' == $paramName)
                   {
                       $image_param = $paramValue;
                       preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $paramValue, $matches, PREG_PATTERN_ORDER);
                       if (isset($matches[3])) {
                           foreach ($matches[3] as $match) {
                               if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                                   $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                               }
                           }
                       }
                       $paramValue = $image_param;
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
               }
           }
           $jsonParams = json_encode($alertParams);
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
           { 
               $this->Ini->Arr_result['AlertJS'][] = NM_charset_to_utf8($mensagem);
               $this->Ini->Arr_result['AlertJSParam'][] = $alertParams;
           } 
           else 
           { 
?>
       scJs_alert('<?php echo $mensagem ?>', <?php echo $jsonParams ?>);
<?php
           } 
       }
   }
}
?>
});
</script>
<?php
$displayError = ' style="display: none"';
if ('' != $this->Campos_Mens_erro) {
	$displayError = '';
}
?>
<div<?php echo $displayError; ?>>
	<table class="scErrorTable" cellspacing="0" cellpadding="0" align="center">
		<tr>
			<td class="scErrorTitle" align="left"><?php echo $this->Ini->Nm_lang['lang_errm_errt']; ?></td>
		</tr>
		<tr>
			<td class="scErrorMessage" align="center"><?php echo $this->Campos_Mens_erro; ?></td>
		</tr>
	</table>
</div>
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
 $Msg_Inval = "Inv�lido";
 if (NM_is_utf8($Lines) && $_SESSION['scriptcase']['charset'] != "UTF-8")
 {
    $Msg_Inval = sc_convert_encoding($Msg_Inval, $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>
var SC_crit_inv = "<?php echo $Msg_Inval ?>";
var nmdg_Form = "F1";

 $(function() {

   SC_carga_evt_jquery();
   scLoadScInput('input:text.sc-js-input');
   Sc_carga_select2('all');
 });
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
  str_out += 'SC_prefijo_cond#NMF#' + search_get_sel_txt('SC_prefijo_cond') + '@NMF@';
  str_out += 'SC_prefijo#NMF#' + search_get_text('SC_prefijo') + '@NMF@';
  str_out += 'id_ac_prefijo#NMF#' + search_get_text('id_ac_prefijo') + '@NMF@';
  str_out += 'SC_idcentrocosto_cond#NMF#' + search_get_sel_txt('SC_idcentrocosto_cond') + '@NMF@';
  str_out += 'SC_idcentrocosto#NMF#' + search_get_select('SC_idcentrocosto') + '@NMF@';
  str_out += 'SC_movimiento_cond#NMF#' + search_get_sel_txt('SC_movimiento_cond') + '@NMF@';
  str_out += 'SC_movimiento#NMF#' + search_get_select('SC_movimiento') + '@NMF@';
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
 function search_get_title(obj_id)
 {
    var obj = document.getElementById(obj_id);
    return (obj) ? obj.title : '';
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
   scClass = $("#id_ac_prefijo").attr('class').split(' ');
   scClass = scClass[ scClass.length-1 ];
   $("#id_ac_prefijo").autocomplete({
     minLength: 1,
     classes: { 'ui-autocomplete': scClass + 'Ac' },
     source: function (request, response) {
     $.ajax({
       url: "index.php",
       dataType: "json",
       data: {
          q: request.term,
          nmgp_opcao: "ajax_autocomp",
          nmgp_parms: "NM_ajax_opcao?#?autocomp_prefijo",
          max_itens: "10",
          cod_desc: "N",
          script_case_init: <?php echo $this->Ini->sc_page ?>
        },
       success: function (data) {
         if (data == "ss_time_out") {
             nm_move();
         }
         response(data);
       }
      });
    },
     select: function (event, ui) {
       $("#SC_prefijo").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     focus: function (event, ui) {
       $("#SC_prefijo").val(ui.item.value);
       $(this).val(ui.item.label);
       event.preventDefault();
     },
     change: function (event, ui) {
       if (null == ui.item) {
          $("#SC_prefijo").val( $(this).val() );
       }
     }
   });
 });
</script>
 <FORM name="F1" action="./" method="post" target="_self"> 
 <INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'])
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
        	<td id="lin1_col1" class="scFilterHeaderFont"><span>Resoluciones de facturación</span></td>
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
             $prefijo_cond, $prefijo, $prefijo_autocomp,
             $idcentrocosto_cond, $idcentrocosto,
             $movimiento_cond, $movimiento,
             $nm_url_saida, $nm_apl_dependente, $nmgp_parms, $bprocessa, $nmgp_save_name, $NM_operador, $NM_filters, $nmgp_save_option, $NM_filters_del, $Script_BI;
      $Script_BI = "";
      $this->nmgp_botoes['clear'] = "on";
      $this->nmgp_botoes['save'] = "on";
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("grid_resoluciones", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
      {
          $this->aba_iframe = true;
      }
      $nmgp_tab_label = "";
      $delimitador = "##@@";
      if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']) && $bprocessa != "recarga" && $bprocessa != "save_form" && $bprocessa != "filter_save" && $bprocessa != "filter_delete")
      {
      }
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']) && $bprocessa != "recarga" && $bprocessa != "save_form" && $bprocessa != "filter_save" && $bprocessa != "filter_delete")
      { 
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'] = NM_conv_charset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'], $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $prefijo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['prefijo']; 
          $prefijo_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['prefijo_cond']; 
          $idcentrocosto = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['idcentrocosto']; 
          $idcentrocosto_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['idcentrocosto_cond']; 
          $movimiento = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['movimiento']; 
          $movimiento_cond = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['movimiento_cond']; 
          $this->NM_operador = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['NM_operador']; 
      } 
      if (!isset($prefijo_cond) || empty($prefijo_cond))
      {
         $prefijo_cond = "qp";
      }
      if (!isset($idcentrocosto_cond) || empty($idcentrocosto_cond))
      {
         $idcentrocosto_cond = "eq";
      }
      if (!isset($movimiento_cond) || empty($movimiento_cond))
      {
         $movimiento_cond = "eq";
      }
      $display_aberto  = "style=display:";
      $display_fechado = "style=display:none";
      $opc_hide_input = array("nu","nn","ep","ne");
      $str_hide_prefijo = (in_array($prefijo_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_idcentrocosto = (in_array($idcentrocosto_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;
      $str_hide_movimiento = (in_array($movimiento_cond, $opc_hide_input)) ? $display_fechado : $display_aberto;

      if (!isset($prefijo) || $prefijo == "")
      {
          $prefijo = "";
      }
      if (isset($prefijo) && !empty($prefijo))
      {
         $tmp_pos = strpos($prefijo, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $prefijo = substr($prefijo, 0, $tmp_pos);
         }
      }
      if (!isset($idcentrocosto) || $idcentrocosto == "")
      {
          $idcentrocosto = "";
      }
      if (isset($idcentrocosto) && !empty($idcentrocosto))
      {
         $tmp_pos = strpos($idcentrocosto, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $idcentrocosto = substr($idcentrocosto, 0, $tmp_pos);
         }
      }
      if (!isset($movimiento) || $movimiento == "")
      {
          $movimiento = "";
      }
      if (isset($movimiento) && !empty($movimiento))
      {
         $tmp_pos = strpos($movimiento, "##@@");
         if ($tmp_pos === false)
         { }
         else
         {
         $movimiento = substr($movimiento, 0, $tmp_pos);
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





      <TD id='SC_prefijo_label' class="scFilterLabelOdd"><?php echo (isset($this->New_label['prefijo'])) ? $this->New_label['prefijo'] : "Prefijo"; ?></TD>
     <TD class="scFilterFieldOdd"> 
      <SELECT class="scFilterObjectOdd" id="SC_prefijo_cond" name="prefijo_cond" onChange="nm_campos_between(document.getElementById('id_vis_prefijo'), this, 'prefijo')">
       <OPTION value="qp" <?php if ("qp" == $prefijo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_like'] ?></OPTION>
       <OPTION value="eq" <?php if ("eq" == $prefijo_cond) { echo "selected"; } ?>><?php echo $this->Ini->Nm_lang['lang_srch_exac'] ?></OPTION>
      </SELECT>
       </TD>
     <TD  class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_prefijo" <?php echo $str_hide_prefijo?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['prefijo'])) ? $this->New_label['prefijo'] : "Prefijo";
 $nmgp_tab_label .= "prefijo?#?" . $SC_Label . "?@?";
 $date_sep_bw = " ";
 if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($date_sep_bw))
 {
     $date_sep_bw = sc_convert_encoding($date_sep_bw, $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>
<?php
      if ($prefijo != "")
      {
      $prefijo_look = substr($this->Db->qstr($prefijo), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select prefijo, prefijo from factura_parametros where prefijo = '$prefijo_look' order by prefijo"; 
      unset($cmp1,$cmp2);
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
      if (isset($nmgp_def_dados[0][$prefijo]))
      {
          $sAutocompValue = $nmgp_def_dados[0][$prefijo];
      }
      else
      {
          $sAutocompValue = $prefijo;
      }
?>
<INPUT  type="text" id="SC_prefijo" name="prefijo" value="<?php echo NM_encode_input($prefijo) ?>"  size=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}" style="display: none">
<input class="sc-js-input scFilterObjectOdd" type="text" id="id_ac_prefijo" name="prefijo_autocomp" size="30"  value="<?php echo NM_encode_input($sAutocompValue); ?>" alt="{datatype: 'text', maxLength: 30, allowedChars: '', lettersCase: '', autoTab: false, enterTab: false}">


        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr><tr>





      <TD id='SC_idcentrocosto_label' class="scFilterLabelEven"><?php echo (isset($this->New_label['idcentrocosto'])) ? $this->New_label['idcentrocosto'] : "Sede"; ?></TD>
      
      <INPUT type="hidden" id="SC_idcentrocosto_cond" name="idcentrocosto_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldEven">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_idcentrocosto" <?php echo $str_hide_idcentrocosto?> valign="top">
        <TD class="scFilterFieldFontEven">
           <?php
 $SC_Label = (isset($this->New_label['idcentrocosto'])) ? $this->New_label['idcentrocosto'] : "Sede";
 $nmgp_tab_label .= "idcentrocosto?#?" . $SC_Label . "?@?";
 $date_sep_bw = " ";
 if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($date_sep_bw))
 {
     $date_sep_bw = sc_convert_encoding($date_sep_bw, $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>

<?php
      $idcentrocosto_look = substr($this->Db->qstr($idcentrocosto), 1, -1); 
      $nmgp_def_dados = "" ; 
      $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial"; 
      unset($cmp1,$cmp2);
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      { 
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['idcentrocosto'] = array();
         while (!$rs->EOF) 
         { 
            $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['idcentrocosto'][] = trim($rs->fields[0]);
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
   <span id="idAjaxSelect_idcentrocosto">
      <SELECT class="scFilterObjectEven css_idcentrocosto_fil_obj" id="SC_idcentrocosto" name="idcentrocosto"  size="1">
       <OPTION value=""></OPTION>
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
            if ("" != $idcentrocosto)
            {
                    $idcentrocosto_sel = ($nm_opc_cod === $idcentrocosto) ? "selected" : "";
            }
            else
            {
               $idcentrocosto_sel = ("S" == $nm_opc_sel) ? "selected" : "";
            }
            $nm_sc_valor = $nm_opc_val;
            $nm_opc_val = $nm_sc_valor;
?>
       <OPTION value="<?php echo NM_encode_input($nm_opc_cod . $delimitador . $nm_opc_val); ?>" <?php echo $idcentrocosto_sel; ?>><?php echo $nm_opc_val; ?></OPTION>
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





      <TD id='SC_movimiento_label' class="scFilterLabelOdd"><?php echo (isset($this->New_label['movimiento'])) ? $this->New_label['movimiento'] : "Tipo de documento"; ?></TD>
      
      <INPUT type="hidden" id="SC_movimiento_cond" name="movimiento_cond" value="eq">
 
     <TD colspan=2 class="scFilterFieldOdd">
      <TABLE  border="0" cellpadding="0" cellspacing="0">
       <TR id="id_hide_movimiento" <?php echo $str_hide_movimiento?> valign="top">
        <TD class="scFilterFieldFontOdd">
           <?php
 $SC_Label = (isset($this->New_label['movimiento'])) ? $this->New_label['movimiento'] : "Tipo de documento";
 $nmgp_tab_label .= "movimiento?#?" . $SC_Label . "?@?";
 $date_sep_bw = " ";
 if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($date_sep_bw))
 {
     $date_sep_bw = sc_convert_encoding($date_sep_bw, $_SESSION['scriptcase']['charset'], "UTF-8");
 }
?>
 
<?php
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'] = array();
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "5";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "6";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "99";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "3";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "4";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "7";
  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'][] = "8";
 ?>

 <SELECT class="scFilterObjectOdd css_movimiento_fil_obj" id="SC_movimiento"  name="movimiento"  size="1">
 <OPTION value=""></option>
 <OPTION value="5##@@VENTA CONTADO"<?php if ($movimiento == "5") { echo " selected" ;} ?>>VENTA CONTADO</option>
 <OPTION value="6##@@VENTA CREDITO"<?php if ($movimiento == "6") { echo " selected" ;} ?>>VENTA CREDITO</option>
 <OPTION value="99##@@AMBAS VENTAS"<?php if ($movimiento == "99") { echo " selected" ;} ?>>AMBAS VENTAS</option>
 <OPTION value="3##@@NOTA CREDITO"<?php if ($movimiento == "3") { echo " selected" ;} ?>>NOTA CREDITO</option>
 <OPTION value="4##@@NOTA DEBITO"<?php if ($movimiento == "4") { echo " selected" ;} ?>>NOTA DEBITO</option>
 <OPTION value="7##@@CONTINGENCIA"<?php if ($movimiento == "7") { echo " selected" ;} ?>>CONTINGENCIA</option>
 <OPTION value="8##@@DOC. EQUIVALENTE COMPRA"<?php if ($movimiento == "8") { echo " selected" ;} ?>>DOC. EQUIVALENTE COMPRA</option>
 </SELECT>

        </TD>
       </TR>
      </TABLE>
     </TD>

   </tr>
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
   <?php echo nmButtonOutput($this->arr_buttons, "bpesquisa", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200);", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200);", "sc_b_pesq_bot", "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone_hint'] . "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   if ($this->nmgp_botoes['clear'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "blimpar", "limpa_form();", "limpa_form();", "limpa_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
       <SELECT class="scFilterToolbar_obj" id="sel_recup_filters_bot" name="NM_filters_bot" onChange="nm_submit_filter(this, 'bot');" size="1">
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
          <?php echo nmButtonOutput($this->arr_buttons, "bedit_filter", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus();", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus();", "Ativa_save_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (is_file("grid_resoluciones_help.txt"))
   {
      $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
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
          <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "sc_b_help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
              }
          }
      }
   }
?>
<?php
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start'] == 'filter' && $nm_apl_dependente != 1)
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.form_cancel.submit();", "document.form_cancel.submit();", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.form_cancel.submit();", "document.form_cancel.submit();", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bcancelar_appdiv", "document.getElementById('Salvar_filters_bot').style.display = 'none';", "document.getElementById('Salvar_filters_bot').style.display = 'none';", "Cancel_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bsalvar_appdiv", "nm_save_form('bot');", "nm_save_form('bot');", "Save_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bexcluir_appdiv", "nm_submit_filter_del('bot');", "nm_submit_filter_del('bot');", "Exc_filtro_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
   <?php echo nmButtonOutput($this->arr_buttons, "bpesquisa", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200);", "document.F1.bprocessa.value='pesq'; setTimeout(function() {nm_submit_form()}, 200);", "sc_b_pesq_bot", "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_srch_lone_hint'] . "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   if ($this->nmgp_botoes['clear'] == "on")
   {
?>
          <?php echo nmButtonOutput($this->arr_buttons, "blimpar", "limpa_form();", "limpa_form();", "limpa_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
       <SELECT class="scFilterToolbar_obj" id="sel_recup_filters_bot" name="NM_filters_bot" onChange="nm_submit_filter(this, 'bot');" size="1">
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
          <?php echo nmButtonOutput($this->arr_buttons, "bedit_filter", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus();", "document.getElementById('Salvar_filters_bot').style.display = ''; document.F1.nmgp_save_name_bot.focus();", "Ativa_save_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
?>
<?php
   if (is_file("grid_resoluciones_help.txt"))
   {
      $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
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
          <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "sc_b_help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
              }
          }
      }
   }
?>
<?php
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start'] == 'filter' && $nm_apl_dependente != 1)
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.form_cancel.submit();", "document.form_cancel.submit();", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.form_cancel.submit();", "document.form_cancel.submit();", "sc_b_cancel_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bcancelar_appdiv", "document.getElementById('Salvar_filters_bot').style.display = 'none';", "document.getElementById('Salvar_filters_bot').style.display = 'none';", "Cancel_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bsalvar_appdiv", "nm_save_form('bot');", "nm_save_form('bot');", "Save_frm_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
           <?php echo nmButtonOutput($this->arr_buttons, "bexcluir_appdiv", "nm_submit_filter_del('bot');", "nm_submit_filter_del('bot');", "Exc_filtro_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['start'] == 'filter')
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
<?php
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['orig_pesq'] == "grid")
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
       if ($_SESSION['scriptcase']['proc_mobile'])
       {
?>
      document.getElementById('Apaga_filters_bot').style.display = 'none';
      document.getElementById('sel_recup_filters_bot').style.display = 'none';
<?php
       }
       else
       {
?>
      document.getElementById('Apaga_filters_bot').style.display = 'none';
      document.getElementById('sel_recup_filters_bot').style.display = 'none';
<?php
       }
   }
?>
 function nm_move()
 {
     document.form_cancel.target = "_self"; 
     document.form_cancel.action = "./"; 
     document.form_cancel.submit(); 
 }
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
   document.F1.prefijo_cond.value = 'qp';
   nm_campos_between(document.getElementById('id_vis_prefijo'), document.F1.prefijo_cond, 'prefijo');
   document.F1.prefijo.value = "";
   document.F1.prefijo_autocomp.value = "";
   document.F1.idcentrocosto_cond.value = 'eq';
   nm_campos_between(document.getElementById('id_vis_idcentrocosto'), document.F1.idcentrocosto_cond, 'idcentrocosto');
   document.F1.idcentrocosto.value = "";
   document.F1.movimiento_cond.value = 'eq';
   nm_campos_between(document.getElementById('id_vis_movimiento'), document.F1.movimiento_cond, 'movimiento');
   Sc_carga_select2('all');
 }
 function Sc_carga_select2(Field)
 {
    if (Field == 'all' || Field == 'idcentrocosto') {
       Sc_carga_select2_idcentrocosto();
    }
 }
 function Sc_carga_select2_idcentrocosto()
 {
  $("#SC_idcentrocosto").select2(
    {
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
 }
 function SC_carga_evt_jquery()
 {
 }
   function process_hotkeys(hotkey)
   {
      if (hotkey == 'sys_format_fi2') { 
         var output =  $('#sc_b_pesq_bot').click();
         return (0 < output.length);
      }
      if (hotkey == 'sys_format_lim') { 
         var output =  $('#limpa_frm_bot').click();
         return (0 < output.length);
      }
      if (hotkey == 'sys_format_edi') { 
         var output =  $('#Ativa_save_bot').click();
         return (0 < output.length);
      }
      if (hotkey == 'sys_format_webh') { 
         var output =  $('#sc_b_help_bot').click();
         return (0 < output.length);
      }
      if (hotkey == 'sys_format_sai') { 
         var output =  $('#sc_b_cancel_bot').click();
         return (0 < output.length);
      }
   return false;
   }
</SCRIPT>
</BODY>
</HTML>
<?php
   }

   function gera_array_filtros()
   {
       $this->NM_fil_ant = array();
       $NM_patch   = "gestion_erp/grid_resoluciones";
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] = "";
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'] = "";
      }
      $this->comando        = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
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
          $NM_patch .= "grid_resoluciones/";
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
      $tp_fields['SC_prefijo_cond'] = 'cond';
      $tp_fields['SC_prefijo'] = 'text_aut';
      $tp_fields['id_ac_prefijo'] = 'text_aut';
      $tp_fields['SC_idcentrocosto_cond'] = 'cond';
      $tp_fields['SC_idcentrocosto'] = 'select';
      $tp_fields['SC_movimiento_cond'] = 'cond';
      $tp_fields['SC_movimiento'] = 'select';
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
              elseif ($tp_fields[$Cada_cmp[0]] == 'dselect')
              {
                  $list[]   = $Cada_cmp[1];
                  $tmp_pos  = strpos($Cada_cmp[1], "##@@");
                  $val_a    = ($tmp_pos !== false) ?  substr($Cada_cmp[1], $tmp_pos + 4) : $Cada_cmp[1];
                  $list_a[] = array('opt' => $Cada_cmp[1], 'value' => $val_a);
              }
              else
              {
                  $list[0] = $Cada_cmp[1];
              }
              if ($tp_fields[$Cada_cmp[0]] == 'select2_aut')
              {
                  if (!isset($list[0]))
                  {
                      $list[0] = "";
                  }
                  $return_fields['set_select2_aut'][] = array('field' => $Cada_cmp[0], 'value' => $list[0]);
              }
              elseif ($tp_fields[$Cada_cmp[0]] == 'dselect')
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
              elseif ($tp_fields[$Cada_cmp[0]] == 'ddcheckbox')
              {
                  $return_fields['set_ddcheckbox'][] = array('field' => $Cada_cmp[0], 'value' => $list);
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
      global $prefijo_cond, $prefijo, $prefijo_autocomp,
             $idcentrocosto_cond, $idcentrocosto,
             $movimiento_cond, $movimiento, $nmgp_tab_label;

      $C_formatado = true;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_limpa.php", "F", "nm_limpa_valor") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      if (!empty($prefijo_autocomp) && empty($prefijo))
      {
          $prefijo = $prefijo_autocomp;
      }
      $prefijo_cond_salva = $prefijo_cond; 
      if (!isset($prefijo_input_2) || $prefijo_input_2 == "")
      {
          $prefijo_input_2 = $prefijo;
      }
      $idcentrocosto_cond_salva = $idcentrocosto_cond; 
      if (!isset($idcentrocosto_input_2) || $idcentrocosto_input_2 == "")
      {
          $idcentrocosto_input_2 = $idcentrocosto;
      }
      $movimiento_cond_salva = $movimiento_cond; 
      if (!isset($movimiento_input_2) || $movimiento_input_2 == "")
      {
          $movimiento_input_2 = $movimiento;
      }
      $tmp_pos = strpos($idcentrocosto, "##@@");
      if ($tmp_pos === false) {
          $L_lookup = $idcentrocosto;
      }
      else {
          $L_lookup = substr($idcentrocosto, 0, $tmp_pos);
      }
      if ($this->NM_ajax_opcao != "ajax_grid_search_change_fil" && !empty($L_lookup) && !in_array($L_lookup, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['idcentrocosto'])) {
          if (!empty($this->Campos_Mens_erro)) {$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Sede : " . $this->Ini->Nm_lang['lang_errm_ajax_data'];
      }
      $tmp_pos = strpos($movimiento, "##@@");
      if ($tmp_pos === false) {
          $L_lookup = $movimiento;
      }
      else {
          $L_lookup = substr($movimiento, 0, $tmp_pos);
      }
      if ($this->NM_ajax_opcao != "ajax_grid_search_change_fil" && !empty($L_lookup) && !in_array($L_lookup, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['psq_check_ret']['movimiento'])) {
          if (!empty($this->Campos_Mens_erro)) {$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Tipo de documento : " . $this->Ini->Nm_lang['lang_errm_ajax_data'];
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['prefijo'] = $prefijo; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['prefijo_cond'] = $prefijo_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['idcentrocosto'] = $idcentrocosto; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['idcentrocosto_cond'] = $idcentrocosto_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['movimiento'] = $movimiento; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['movimiento_cond'] = $movimiento_cond_salva; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dyn_search']  = array(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']['NM_operador'] = $this->NM_operador; 
      if ($this->NM_ajax_flag && $this->NM_ajax_opcao == "ajax_grid_search")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'] = $Temp_Busca;
      }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      $nmgp_def_dados = array();
    if ($prefijo != '') {
      $prefijo_look = substr($this->Db->qstr($prefijo), 1, -1); 
      $nmgp_def_dados = array(); 
      $nm_comando = "select prefijo, prefijo from factura_parametros where prefijo = '$prefijo_look' order by prefijo"; 
      unset($cmp1,$cmp2);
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
          $this->cmp_formatado['prefijo'] = $cmp2;
      }
      elseif (!empty($nmgp_def_dados) && isset($cmp1) && !empty($cmp1))
      {
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
             $cmp1 = NM_conv_charset($cmp1, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cmp_formatado['prefijo'] = $cmp1;
      }
      else
      {
          $this->cmp_formatado['prefijo'] = $prefijo;
      }
      $Conteudo = $idcentrocosto;
      if (strpos($Conteudo, "##@@") !== false)
      {
          $Conteudo = substr($Conteudo, strpos($Conteudo, "##@@") + 4);
      }
      $this->cmp_formatado['idcentrocosto'] = $Conteudo;
      $Conteudo = $movimiento;
      if (strpos($Conteudo, "##@@") !== false)
      {
          $Conteudo = substr($Conteudo, strpos($Conteudo, "##@@") + 4);
      }
      $this->cmp_formatado['movimiento'] = $Conteudo;

      //----- $prefijo
      $this->Date_part = false;
      if (isset($prefijo) || $prefijo_cond == "nu" || $prefijo_cond == "nn" || $prefijo_cond == "ep" || $prefijo_cond == "ne")
      {
         $this->monta_condicao("prefijo", $prefijo_cond, $prefijo, "", "prefijo");
      }

      //----- $idcentrocosto
      $this->Date_part = false;
      if (isset($idcentrocosto))
      {
         $this->monta_condicao("idcentrocosto", $idcentrocosto_cond, $idcentrocosto, "", "idcentrocosto");
      }

      //----- $movimiento
      $this->Date_part = false;
      if (isset($movimiento))
      {
         $this->monta_condicao("movimiento", $movimiento_cond, $movimiento, "", "movimiento");
      }
   }

   /**
    * @access  public
    */
   function finaliza_resultado()
   {
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_fast'] = "";
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search']);
      if ("" == $this->comando_filtro)
      {
          $this->comando = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']) && $_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'] = NM_conv_charset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'], "UTF-8", $_SESSION['scriptcase']['charset']);
      }

      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_lookup']  = $this->comando_sum . $this->comando_fim;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq']         = $this->comando . $this->comando_fim;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']              = "pesq";
      if ("" == $this->comando_filtro)
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] = "";
      }
      else
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] = " (" . $this->comando_filtro . ")";
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'])
      {
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'] .= $this->NM_operador;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_array_resumo'] = "NAO";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_total_geral']  = "NAO";
         unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral']);
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];

      $this->retorna_pesq();
   }
   
   function css_obj_select_ajax($Obj)
   {
      switch ($Obj)
      {
         case "idcentrocosto" : return ('class="scFilterObjectEven css_idcentrocosto_fil_obj"'); break;
         default       : return ("");
      }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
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
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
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
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
   function nm_conv_data_db($dt_in, $form_in, $form_out)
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
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
function get_datos_api() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			tokenEmp, 
			tokenPass, 
			prefijo, 
			ambiente, 
			nomina 
		FROM 
			config_facturacion 
		WHERE 
			emproser = 3 
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dat_fel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dat_fel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dat_fel = false;
          $dat_fel_erro = $this->Db->ErrorMsg();
      } 
;

	return [
		"path" => $dat_fel[0][0], 
		"token" => $dat_fel[0][1], 
		"con_prefijo" => $dat_fel[0][2],
		"ambiente" => $dat_fel[0][3], 
		"amb_nomina" => $dat_fel[0][4],
	];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$array_observaciones = explode("\n", trim($string_observaciones) . " \n.");

	$map_observaciones = array_map(function ($item) {
		$texto = trim($item);
		if (!empty($texto)) return ["text" => $texto];
	}, $array_observaciones);

	$filter_observaciones = array_filter($map_observaciones, function ($value) {
		return !empty($value);
	});

	$observaciones = array_values($filter_observaciones);

	return $observaciones;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$tipo_venta_x = 0;
	$factura_doc_x = '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$prefijox = $obj_resolucion_x["prefijo"];
	$es_pos_electronico = $obj_resolucion_x["es_pos_electronico"];
	
	if ($es_pos_electronico) {
		$EF["resolution"] = [
			"prefix" 			=> $obj_resolucion_x["prefijo"],
			"resolution" 		=> $obj_resolucion_x["numero"],
			"resolution_date" 	=> $obj_resolucion_x["fecha_exp"],
			"from" 				=> $obj_resolucion_x["conse_inicial"],
			"to" 				=> $obj_resolucion_x["conse_final"],
			"date_from" 		=> $obj_resolucion_x["fecha_exp"],
			"date_to" 			=> $obj_resolucion_x["fecha_ven"],
		];
	}

	 
      $nm_select = "
		SELECT 
			TRIM(f.observacion),
			f.retefuente,
			f.reteica,
			f.reteiva,
			(SELECT tc.total_concepto FROM tipo_cuenta tc WHERE tc.id_t = f.tipo_cuenta),
			f.id_sucursal,
			f.tipo_cuenta,
			f.cliente,
			f.otros_dscto_excento,
			date(f.fecha_fact),
			f.tipo_venta,
			date(f.fecha_vence),
			f.doc_factura,
			f.datos_adicionales,
			f.id_ptv,
			f.subtotal
		FROM 
			factura_caja f 
		WHERE 
			f.id_t = $id_factura_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0] ." ". $pie_de_pagina;
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_doc_x 	= $data[9];
		$tipo_venta_x 	= $data[10];
		$fecha_ven_x 	= $data[11];
		$factura_doc_x 	= $data[12];
		$datos_aux 		= json_decode($data[13],true);
		$fact_idptv 	= $data[14];
		$fact_subttal 	= $data[15];
		
		if ($es_pos_electronico) {
			 
      $nm_select = "
				SELECT 
					p.sigla AS box_plate,
					(SELECT cc.razonsocial FROM centrocostos cc WHERE cc.codigoempresa = p.centro_costo) AS location_box,
					IF(p.cajero = 0, 'VENDEDOR 01', (SELECT CONCAT(e.primer_nombre, ' ', e.primer_apellido) FROM empleados e WHERE e.id_t = p.cajero)) AS cashier
				FROM 
					ptv p 
				WHERE 
					p.id_ptv = $fact_idptv
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cajdatos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cajdatos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cajdatos = false;
          $ds_cajdatos_erro = $this->Db->ErrorMsg();
      } 
;
			
			$EF["point_sale"] = [
				"box_plate" 	=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][0] : "N/A",
				"location_box" 	=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][1] : "N/A",
				"cashier" 		=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][2] : "N/A",
				"type_box" 		=> "POS",
				"sale_code" 	=> $factura_doc_x,
				"subtotal" 		=> $fact_subttal,
			];
		}
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((if(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase) + (cd.dscto_apli / cd.porbase), 2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.porbase,
			(ROUND((cd.dscto_apli / cd.porbase), 2)) dsto,
			(ROUND(((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase), 2)) vlr_dsto,
			IF(cd.gratis = 0, (ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100)), ivaobs) ivax,
			cd.apliva,
			COALESCE((SELECT nemonico FROM medidas WHERE id = unidad), 'UNI'),
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo = cd.articulo LIMIT 1),
			(ROUND((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.porbase), 2)),
			IF(cd.gratis = 3, ivaobs, 0) regalo
		FROM 
			factura_detalle_caja cd 
			left join factura_caja f ON (f.id_t=cd.id_factura)
		WHERE cd.id_factura = $id_factura_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_items )){

		$orderDetails = $ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x			= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];

			
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 	+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			


			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){
				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($concept_x == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje 
				FROM (
					SELECT t.base, (GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje, SUM((SELECT SUM((preciofinal/porbase)) 
					FROM factura_detalle_caja where id_factura=$id_factura_new AND grupo_art=gr.idgrupo)) as BT
					FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo_vta) 
					WHERE gr.idgrupo IN (select grupo_art from factura_detalle_caja where id_factura=$id_factura_new group by grupo_art) 
					GROUP BY gr.retegrupo_vta) r 
				WHERE r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;


				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;


			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "SELECT if($ica_sucur_x > 0, (SELECT ciudad FROM clientes_sucursales WHERE idt = $ica_sucur_x limit 1), municipio)
			FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_surica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_surica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_surica = false;
          $ds_surica_erro = $this->Db->ErrorMsg();
      } 
;

			$id_reteica=$ds_surica[0][0];

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where sw_reteica = 1 and municipio=$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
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
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($ds_retica )){
				$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
				$prx_rete = $ds_retica[0][0];
			}else{
				 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
				tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
				$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
				$prx_rete = $ds_retica[0][0]*10;
			}

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){
			$EF["withholding_tax_totals"] = $retenciones2;
		}	

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);


		 
      $nm_select = "
			SELECT
			   SUM(IF(cd.gratis = 0, ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100), cd.ivaobs) * cd.cant) AS ivax,
			   SUM(ROUND(((if(cd.gratis = 3, 0, cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant),
			   SUM(cd.incobs),
			   SUM(cd.otrobs),
			   SUM(IF(cd.gratis = 3, cd.ivaobs, 0)) regalo,
			   SUM(
			   		IF(
						(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 
						cd.cant, 
						IF((SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 0, (ROUND(((if(cd.gratis = 3,cd.pre_real,cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant)) 
					)
				)
			FROM
			   factura_caja f
			   JOIN factura_detalle_caja cd ON cd.id_factura = f.id_t
			WHERE 
				f.id_t = $id_factura_new
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_monetary_totals = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_monetary_totals[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_monetary_totals = false;
          $ds_monetary_totals_erro = $this->Db->ErrorMsg();
      } 
;

		$total_iva = 0;
		$total_inc = 0;
		$total_otros_impuestos = 0;
		$total_regalo = 0;

		$line_extension_amount = 0;
		$tax_exclusive_amount = 0;
		$tax_inclusive_amount = 0;
		$payable_amount = 0;

		if (!empty($ds_monetary_totals )) {
			$total_iva = $ds_monetary_totals[0][0];
			$total_inc = $ds_monetary_totals[0][2];
			$total_otros_impuestos = $ds_monetary_totals[0][3];
			$total_regalo = $ds_monetary_totals[0][4];

			$line_extension_amount = $ds_monetary_totals[0][1];	
			$tax_exclusive_amount = $ds_monetary_totals[0][5]; 		
			$tax_inclusive_amount = $total_iva + $line_extension_amount + $total_inc + $total_otros_impuestos;	


			$payable_amount = $tax_inclusive_amount - $otrdsto2_x;
		}



		$EF["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($line_extension_amount), 
			"tax_exclusive_amount" 	  => strval($tax_exclusive_amount), 
			"tax_inclusive_amount" 	  => strval($tax_inclusive_amount), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" 		  => strval($payable_amount) 
		];

		

		if(!empty($datos_aux["orden_pedido"])){
			$EF["order_reference"] = [
				"id"   		=> $datos_aux["orden_pedido"], 
				"issue_date"=> isset($datos_aux["fecha_orden"]) ? $datos_aux["fecha_orden"] : ''
			];
		}

		$EF["invoice_lines"] 	= $m_items;
		$EF["number"] 			= str_replace($prefijox,'',$factura_doc_x);
		
		$EF["sync"] 			= true;
		$EF["pdf"] 				= false;
		
		if ($es_pos_electronico) {
			$EF["type_document_id"] = 14;
		} else {
			$EF["type_document_id"] = 1;
			$EF["resolution_id"] 	= $id_cloudx;
		}

		$mensajj = '';

		 
      $nm_select = "
			SELECT 
				COALESCE(obligaciones,''),
				COALESCE(mail,''),
				COALESCE(direccion,''),
				LENGTH(identificacion),
				COALESCE(tributos,'ZY'),
				digito_verifica,
				identificacion,
				municipio,
				FIND_IN_SET(tipo_identi,'8,10,11'), 
				plazo
			FROM 
				clientes 
			WHERE 
				id_cliente = $cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		if($tipo_venta_x == 2){
			$EF["due_date"] = $fecha_ven_x;
			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 2,
				"payment_method_id" => 30,
				"payment_due_date" 	=> $fecha_ven_x, 
				"duration_measure" 	=> $clival[0][9] 
			]];
		}else{
			 
      $nm_select = "SELECT 
			CASE
				WHEN m.tipo_medio = 6 THEN '31'
				WHEN m.tipo_medio = 4 THEN '48'
				WHEN m.tipo_medio = 2 THEN '49'
				ELSE '10'
			END
			FROM factura_detalle_pago p join medios_pago m on (m.id_medio=p.medio_pago)
			WHERE p.id_factura=$id_factura_new LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pago = false;
          $ds_pago_erro = $this->Db->ErrorMsg();
      } 
;

			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 1,
				"payment_method_id" => $ds_pago[0][0]
			]];
		}

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				COALESCE(tributos, 'ZZ'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
			id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';
			
			$client_nam = str_replace("'", "", $datacli[1]);

			$EF["customer"] = [
				"identification_number" => $datacli[0],
				"name" 					=> $client_nam,
				"phone"				 	=> $tlf,
				"address" 				=> str_replace("'", "", $datacli[4]),
				"email"	 				=> $datacli[5],
				/*"merchant_registration" => "",*/
				/*"tax_detail_id" => "",*/
				"type_document_identification_id" => $this->type_identifity($datacli[6]),
				"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, /*1-> juridica, 2-> natural*/
				"type_liability_id" 	=> $datacli[10],
				"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
				"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
				"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2, /*1-> responsable, 2->no responsable iva*/
				"tax_detail_id"			=> ($datacli[8] == '48') ? 1 : 5, 
			];
			
			if ($es_pos_electronico) {
				$EF["buyer_benefit"] = [
					"code"	=> $datacli[0],
					"names_and_surnames" => $client_nam,
					"points" => 0,
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, 1, $doc_aux);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, $EF["type_document_id"], $doc_aux); 

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_tributos($tributo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($tributo) {
		case "01":
			return 1;
		case "04":
			return 2;
		case "ZA":
			return 4;
		case "ZZ":
			return 5;
		default:
			return 5;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$dd_pp = 0;
	$factura_doc_x='';
	
	$respara_prefi = "NTCP";
	$respara_from = 1;
	$respara_to = 10000;
	
	$condici_parmefact = empty($es_pos_electox) ? "and id_cloud>0" : "and es_pos_electronico = 1";

	 
      $nm_select = "
		SELECT 
			TRIM(d.observacion),
			d.retefuente,
			d.reteica,
			d.reteiva,
			(select total_concepto from tipo_cuenta where id_t=d.tipocuenta),
			d.id_sucursal,
			d.tipocuenta,
			d.cliente,
			d.otros_dscto_excento,
			date(f.fecha_fact),
			date(d.fecha),
			f.tipo_venta,
			(select factura from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			(select cufe_cude from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			coalesce((select id_factp from factura_parametros where idcentrocosto in (0,d.centro_costo) AND movimiento=3 $condici_parmefact order by idcentrocosto desc limit 1),0),
			d.tipo_devolucion_venta,
			d.descuento_pronto,
			d.factura,
			f.valor_neto
		FROM 
			devolucion_venta d 
			JOIN factura_caja f ON d.factura = f.id_t 
		WHERE 
			d.id_t = $id_dev_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_fact 	= $data[9];
		$fecha_doc_x 	= $data[10];
		$tipo_venta_x 	= $data[11];
		$doc_factura 	= $data[12];
		$cufe 			= $data[13];
		$tipodev 		= $data[15];
		$dd_pp 			= $data[16];
		$id_factura		= $data[17];
		$vlr_neto_fta	= $data[18];

		 
      $nm_select = "Select sum(d.valor) from devolucion_venta d where d.factura=$id_factura and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $v_saldo = array();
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
                        $v_saldo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $v_saldo = false;
          $v_saldo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($v_saldo )){
			if($vlr_neto_fta < $v_saldo[0][0]){
				return 'La devolucion sobrepasa el valor de la factura';
			}
		}

		if($data[14] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}
		
		if (empty($es_pos_electox)) {
			$v_cufe = $this->estado_documento($cufe,2);
			
			if($v_cufe > 0 & $tipo_operacion_x == 13){
				return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
			}
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[14]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[14].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
		
		$respara_prefi = $obj_resolucion_x["prefijo"];
		$respara_from = $obj_resolucion_x["conse_inicial"];
		$respara_to = $obj_resolucion_x["conse_final"];
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor) + (cd.dscto_apli/cd.basepor),2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.basepor,
			(ROUND((cd.dscto_apli/cd.basepor),2)) dsto,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)) vlr_dsto,
			if(cd.gratis = 0,(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)*(cd.utiva/100)),cd.ivaobs) ivax,
			cd.utiva,
			cd.unidad,
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			(ROUND((cd.pre_real/cd.basepor),2)),
			if(cd.gratis = 3,cd.ivaobs, 0) regalo
		FROM 
			devolucion_venta_detalle cd 
			left join devolucion_venta f ON (f.id_t=cd.id_devolucion)
		WHERE cd.id_devolucion = $id_dev_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_items )){

		$orderDetails = $ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x 		= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];


			/********************************************/
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 		+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){

				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($dd_pp > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($dd_pp),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($tot_aux), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		
		$ncrcorrection_concept_id = ($tipodev != 4) ? '1' : '2';
		$ncrcorrection_concept_id = empty($es_pos_electox) ? $ncrcorrection_concept_id : 17;
		
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $ncrcorrection_concept_id
		];

		if ($tipo_operacion_x == 13) {
			$EF["billing_reference"] = [
				"number" 		=> strval($doc_factura),
				"uuid" 			=> strval($cufe),	
				"issue_date" 	=> strval($fecha_fact) 
			];
		}
		
		if ($tipo_operacion_x == 14) {
			$start_date = date('Y-m-01', strtotime($fecha_fact));
			$end_date = date('Y-m-t', strtotime($fecha_fact));
			
			$EF["invoice_period"] = [
				"start_date" => $start_date,
				"end_date"	=> $end_date
			];
		}

		$EF["number"] = $consecutivo;
		
		$EF["type_document_id"] = empty($es_pos_electox) ? 5 : 15;
		$EF["sync"] = true;
		
		if (empty($es_pos_electox)) {
			$EF["resolution_id"] = $id_cloudx;
		} else {
			$EF["resolution"] = [
				"prefix" => $respara_prefi,
				"from" => $respara_from,
				"to" => $respara_to,
			];
		}
		
		$EF["type_operation_id"] = empty($es_pos_electox) ? $tipo_operacion_x : 33;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$mensajj = '';

		 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
		length(identificacion),coalesce(tributos,'ZY'),
		digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
		FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				COALESCE(direccion, ''),
				COALESCE(TRIM(mail), ''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				CONCAT(IF(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				IF(regimen = 1, '48', '49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				IF(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf = (filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/
		
		$tipoxxDoc = empty($es_pos_electox) ? 2 : 15;

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, $tipoxxDoc, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$consecutivo = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	d.cliente,
	date(f.fecha_fact),
	date(d.fecha),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	coalesce((select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=4 order by idcentrocosto desc limit 1),0),
	CASE
		WHEN d.concepto_fel = '1' THEN '7'
		WHEN d.concepto_fel = '2' THEN '8'
		WHEN d.concepto_fel = '3' THEN '9'
		ELSE '10'
	END
	from ndebito_fact_cliente d join factura_caja f on (d.fact=f.id_t) where d.id=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($clival )){

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from ndebito_detalle d where d.idmaestro=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $detalles = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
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
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $detalles = false;
          $detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($detalles )){

		$orderDetails = $detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dats = false;
          $dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $dats[0][1];
			$prx_iva		= ($dats[0][3]);
			$prx_otro 		= ($dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 		+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["requested_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["debit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $tipodev
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),
			"issue_date" 	=> strval($fecha_fact) 
		];

		$EF["number"] = $consecutivo;
		$EF["type_document_id"] = 6;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$consecutivo = '';
	$fecha_fact = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	f.cliente,
	date(d.fecha),
	date(f.fecha_fact),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=3 order by idcentrocosto desc limit 1),
	d.concepto_dian,
	f.valor_neto,
	d.valor
	from notas_credito d join factura_caja f on (d.id_factura=f.id_t) where d.idnota=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];
		$vlr_neto_fta 	= $data[8];
		$vlr_note		= $data[9];


		if($vlr_neto_fta < $vlr_note){
			return 'La Nota sobrepasa el valor de la factura';
		}

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($clival )){

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from notas_credito_detalle d where d.idmaestro=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $detalles = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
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
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $detalles = false;
          $detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($detalles )){

		$orderDetails = $detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dats = false;
          $dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $dats[0][1];
			$prx_iva		= ($dats[0][3]);
			$prx_otro 		= ($dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 	+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => ($tipodev != 4) ? '1' : '2'
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact)
		];

		$EF["number"] = str_replace($prefijox,'',$factura_doc_x);
		$EF["type_document_id"] = 5;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			select 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];	
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);

		return '';
	}else{
		return 'error al generar nota credito';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x 	= 0;
	$sub_aux 	= 0;
	$total_x 	= 0;
	$msgx 	= '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT cuenta,imp_consumo,sobretasa,retefuente,reteiva,reteica,iva,fecha_facturap,fecha_limite, 
	(otros_dscto_excento + otros_dscto_gravado), TRIM(SUBSTRING(serial, locate('>',serial) + 1, LENGTH(serial))) AS serial_x
	FROM _tmp_orden_compra  WHERE id=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maest = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maest = false;
          $ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_maest )){
		$mae_causa  = $ds_maest[0];
		$cliente_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x   = $mae_causa[7];
		$fecha_ven_x   = $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$factura_doc_x = $mae_causa[10];
		$conse = str_replace($prefijox,'',$factura_doc_x);

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, TRIM(a.nombre), d.recibida,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo), d.valor, d.dscto, d.imp_consumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.valor-(d.dscto/d.recibida)), a.codigo_bar
		FROM _tmp_detalle_orden_compra d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.idcausacion=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
			TRIM(identificacion), 
			coalesce(TRIM(correo_contacto),''),
			(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
			(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
			if(regimen=1,'48','49'),
			(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
			(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
			coalesce(direccion,''),
			SUBSTRING(TRIM(razon_social),1,100),
			concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
			termino_pago

		FROM proveedores WHERE idproveedores=$provee"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cta = array();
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
                        $ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cta = false;
          $ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($ds_cta )) ? $ds_cta[0][0] : 1;
		$termino_pago = 0;

		if(!empty($ds_cliente )){

			$datacli= $ds_cliente[0];
			$termino_pago = !empty($datacli[10]) ? $datacli[10] : 1;

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1,
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
			];
		}

		$orderDetails = $ds_items ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$grts           = 0;
			$art_id         = $detail[0];
			$nombre_x       = $detail[2];       
			$ref_x          = $detail[1];
			$cantidad_x     = $detail[3];
			$bols_x         = $detail[4];
			$product_price  = $detail[5];
			$dscto_x        = $detail[6];
			$tot_imp_bol    = $detail[7];
			$tot_imp_tas    = $detail[8];
			$prx_iva        = $detail[9];
			$vlr_iva_x      = $detail[10];
			$tipo_art_x     = $detail[11];
			$price_dsto     = $detail[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $detail[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			$itemm["invoice_period"] = [
				"start_date" => $fecha_doc_x,
				"form_generation_transmission_id" => 2
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((recibida*valor)-dscto) FROM _tmp_detalle_orden_compra where idcausacion=$idcausa AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from _tmp_detalle_orden_compra where idcausacion=$idcausa group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
			$prx_rete = $ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}  

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x) 
		];

		$Ecompra["invoice_lines"] 	 = $m_items;
		$Ecompra["number"]           = $conse;
		$Ecompra["type_document_id"] = 12; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		$Ecompra["due_date"] = $fecha_ven_x;
		$Ecompra["payment_forms"] = [[
			"payment_form_id"   => 2,
			"payment_method_id" => 30,
			"payment_due_date"  => $fecha_ven_x, 
			"duration_measure"  => $termino_pago 
		]];

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');

		return '';
	}else{
		return 'error al generar documento soporte';
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;

	$obj_resolucion_x = $this->get_resolucion_x($idresulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT n.tipo_cuenta,n.imp_consumo,n.sobretasa,n.retefuente,n.reteiva,n.reteica,n.iva,n.fechanotaprovee,n.fechanotaprovee,
	(n.otros_dscto_excento + n.otros_dscto_gravado) as otr,
	(select f.factura from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as doc_comp,
	(select f.cufe_cude from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as cufe,
	(select t.fecha_facturap from _tmp_orden_compra t where t.id = n.documento_factura limit 1) as fec_comp,
	n.serial FROM notacredito n WHERE n.idt=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maest = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maest = false;
          $ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_maest )){
		$mae_causa  = $ds_maest[0];
		$prov_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x= $mae_causa[7];
		$fecha_ven_x= $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$doc_factura= $mae_causa[10];
		$cufe 		= $mae_causa[11];
		$fecha_fact = $mae_causa[12];
		$factura_doc_x = $mae_causa[13];

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, (TRIM(a.nombre)) as nom, d.cant,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo) as grp, d.vruni, (d.descuento*d.cant), d.impoconsumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.vruni-d.descuento), a.codigo_bar
		FROM notacredito_detalle d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.notacreditoid=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle = false;
          $ds_detalle_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
		TRIM(identificacion), 
		coalesce(TRIM(correo_contacto),''),
		(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
		(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
		if(regimen=1,'48','49'),
		(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
		(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
		coalesce(direccion,''),
		SUBSTRING(TRIM(razon_social),1,100),
		concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
		termino_pago
		FROM proveedores WHERE idproveedores=$prov_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_provee = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_provee[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_provee = false;
          $ds_provee_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cta = array();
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
                        $ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cta = false;
          $ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($ds_cta )) ? $ds_cta[0][0] : 1;

		if(!empty($ds_provee )){

			$datacli= $ds_provee[0];

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1, 
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2 
			];
		}

		$detalle = $ds_detalle ;
		$m_items = [];
		$retenciones2 = [];

		foreach($detalle as $vlr){

			$grts           = 0;
			$art_id         = $vlr[0];
			$nombre_x       = $vlr[2];        
			$ref_x          = $vlr[1];
			$cantidad_x     = $vlr[3];
			$bols_x         = $vlr[4];
			$product_price  = $vlr[5];
			$dscto_x        = $vlr[6];
			$tot_imp_bol    = $vlr[7];
			$tot_imp_tas    = $vlr[8];
			$prx_iva        = $vlr[9];
			$vlr_iva_x      = $vlr[10];
			$tipo_art_x     = $vlr[11];
			$price_dsto     = $vlr[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $vlr[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((d.vruni*d.cant)-d.descuento) FROM notacredito_detalle where notacreditoid=$id_nota AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from notacredito_detalle where notacreditoid=$id_nota group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
			$prx_rete = $ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}   

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x)
		];

		$Ecompra["discrepancy_response"] = [
			"correction_concept_id" => 15
		];
		$Ecompra["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact) 
		];

		$Ecompra["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$Ecompra["credit_note_lines"]= $m_items;
		$Ecompra["number"]           = str_replace($prefijox,'',$factura_doc_x);
		$Ecompra["type_document_id"] = 13; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);

		return '';
	}else{
		return 'error al generar nota de ajuste';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$datax["environment"] = ["type_environment_id" => $ambiente];

	switch($tipox){
		case 1:
			$tipo_doc = 'invoice/';
			break;
		case 2:
			$tipo_doc = 'credit-note/';
			break;
		case 3:
			$tipo_doc = 'debit-note/';
			break;
		case 4:
			$tipo_doc = 'document-support';
			$tipox = 5;
			break;
		case 5:
			$tipo_doc = 'note-document-support';
			$tipox = 6;
			break;
		
		case 14:
			$tipo_doc = 'pos/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 15:
			$tipo_doc = 'pos/credit-note/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 16:
			$tipo_doc = 'pos/debit-note/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
	}
	
	$datos = json_encode($datax,JSON_UNESCAPED_UNICODE);

	$curl_x = curl_init();

	curl_setopt_array($curl_x, array(
		CURLOPT_URL => $path_url.'/ubl2.1/' . $tipo_doc,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $datos,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl_x),true);
	$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
	curl_close($curl_x);

	$response["xml_base64_bytes"] = '';
	$response["application_response_base64_bytes"] = '';
	$response["attached_document_base64_bytes"] = '';
	$response["pdf_base64_bytes"] = '';
	$response["zip_base64_bytes"] = '';
	$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
	$tcude = str_replace("'","",$tcude);

	if (substr($cod_curl_doc, 0, 1) === "2") {

		if (!empty($response["is_valid"])) {
			
			$cufee 	= $response["uuid"]; 
			$qrr   	= $response["qr_data"]; 

			if (
				($tipox <= 6 || in_array($tipox, [14, 15, 16])) && 
				isset($response["payload"]["customer"])
			) {
				$emails = $response["payload"]["customer"];
				$this->envio_correo($cufee, $emails["email"], $tipox, $new_id, $response); 
			}

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cufe_cude,cod_dian,qr,datos,mensaje,estado,fta,client,pos)              VALUES ('$tipox','$factura_x','$cufee','$cod_curl_doc','$qrr','$datos','',2,$new_id,$cliente_idx,'$doc_aux')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			return $cod_curl_doc;
		} else {
			$msgg = '';
			if (!empty($response['mail_sending_message']) || !empty($response['errors_messages'])) {
				if (is_array($response['errors_messages'])) {
					foreach($response['errors_messages'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else { 
					$msgg .= empty($msgg) ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE)  : $msgg;
				}

				if (is_array($response['mail_sending_message'])) {
					foreach ($response['mail_sending_message'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else {
					$msgg .= empty($msgg) ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
				}
			}

			if (isset($response['status_message'])) {
				$msgg .= $response['status_message'];
			}

			$msgg = addslashes($msgg);

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)              	VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			return $cod_curl_doc;
		}
	}

	if (substr($cod_curl_doc, 0, 1) === "4") {

		$msgg = '';

		if (isset($response['errors'])) {
			if (is_array($response['errors'])) {
				foreach($response['errors'] as $value){
					$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;
				}
			}
		}

		if (isset($response['message'])) {
			$msgg .= $response['message'];
		}

		$msgg = addslashes($msgg);

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

		return $cod_curl_doc;
	}

	if (substr($cod_curl_doc, 0, 1) === "5") {

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

		return $cod_curl_doc;
	} else {
		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

		return $cod_curl_doc;
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];
	$tipo_doc = '';

	 
      $nm_select = "SELECT tipo, cufe_cude, datos, client FROM factura_dian WHERE id=$id_doc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datosx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datosx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datosx = false;
          $datosx_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datosx )){
		$datax = $datosx[0];

		if(!$this->estado_documento($datax[1], 1)){
			$datos = json_decode($datax[2],true);

			if($datax[0] < 5){
				 
      $nm_select = "select TRIM(identificacion), SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
				FROM clientes WHERE id_cliente=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


				if(!empty($ds_cliente )){
					$datacli= $ds_cliente[0];

					$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name" 					=> $datacli[1],
						"phone"				 	=> $tlf,
						"address" 				=> $datacli[4],
						"email"	 				=> $datacli[5],
						"type_document_identification_id" => $this->type_identifity($datacli[6]),
						"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
						"type_liability_id" 	=> $datacli[10],
						"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
						"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
						"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
					];
				}
			}else{

				 
      $nm_select = "SELECT 
				TRIM(identificacion), 
				coalesce(TRIM(correo_contacto),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
				(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
				if(regimen=1,'48','49'),
				(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
				coalesce(direccion,''),
				SUBSTRING(TRIM(razon_social),1,100),
				concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,''))
				FROM proveedores WHERE idproveedores=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

				if(!empty($ds_cliente )){

					$datacli= $ds_cliente[0];
					$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name"                  => $datacli[8],
						"phone"                 => $tlf,
						"address"               => $datacli[7],
						"email"                 => $datacli[1],
						"type_document_identification_id" => $this->type_identifity('31'),
						"type_organization_id"  => 1,
						"country_id"            => 46,
						"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
						"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
					];
				}
			}

			$datos = json_encode($datos,JSON_UNESCAPED_UNICODE); 


			switch($datax[0]){
				case 1:
					$tipo_doc = 'invoice/';
					break;
				case 2:
					$tipo_doc = 'credit-note/';
					break;
				case 3:
					$tipo_doc = 'debit-note/';
					break;
				case 5:
					$tipo_doc = 'document-support';
					break;
				case 6:
					$tipo_doc = 'note-document-support';
					break;
					
				case 14:
					$tipo_doc = 'pos/';
					break;
				case 15:
					$tipo_doc = 'pos/credit-note/';
					break;
				case 16:
					$tipo_doc = 'pos/debit-note/';
					break;
			}

			$curl_x = curl_init();

			curl_setopt_array($curl_x, array(
				CURLOPT_URL => $path_url.'/ubl2.1/'.$tipo_doc,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 120,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $datos,
				CURLOPT_HTTPHEADER => array(
					'Accept: application/json',
					'Content-Type: application/json',
					'X-CSRF-TOKEN: ',
					'Authorization: Bearer '.$token
				),
			));

			$response = json_decode(curl_exec($curl_x),true);
			$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
			curl_close($curl_x);

			$response["xml_base64_bytes"] = '';
			$response["application_response_base64_bytes"] = '';
			$response["attached_document_base64_bytes"] = '';
			$response["pdf_base64_bytes"] = '';
			$response["zip_base64_bytes"] = '';
			$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
			$tcude = str_replace("'","",$tcude);

			if (substr($cod_curl_doc, 0, 1) === "2") {
				
				if(!empty($response["is_valid"])){
					
					$cufee 	= $response["uuid"]; 
					$qrr   	= $response["qr_data"]; 

					if ($datax[0] < 4 && isset($response["payload"]["customer"])) {
						$emails = $response["payload"]["customer"];
						$this->envio_correo($cufee,$emails["email"]);
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='', mensaje='', cufe_cude='$cufee', qr='$qrr', estado=2 WHERE id=$id_doc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
					return 1;
				}else{

					$msgg='';
					if(!empty($response['mail_sending_message']) or !empty($response['errors_messages'])){
						if(is_array($response['errors_messages'])){
							foreach($response['errors_messages'] as $value){$msgg .=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE) : $msgg;
						}

						if(is_array($response['mail_sending_message'])){
							foreach($response['mail_sending_message'] as $value){$msgg.=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
						}
					}
					if(isset($response['status_message'])){
						$msgg .= $response['status_message'];
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
					return 0;
				}
			}

			if (substr($cod_curl_doc, 0, 1) === "4" || substr($cod_curl_doc, 0, 1) === "5") {

				$msgg='';
				if(isset($response['errors'])){
					if(is_array($response['errors'])){
						foreach($response['errors'] as $value){$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;}
					}
				}
				if(isset($response['message'])){
					$msgg .= $response['message'];
				}

				
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

			}

			return 0;
		}
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	/*
		'resolution' 		=> $num_resolucion,
		'resolution_date' 	=> $fec_ini,
		'date_from'  		=> $fec_ini,
		'date_to'  			=> $fec_fin
	*/

	$data2 = array(
		'type_document_id' 	=> $tipo_doc_x,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	if($cod_curl_doc == 200){
		$this->sincronizar_resolucion();
	}

	return $cod_curl_doc;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$data2 = array(
		'type_document_id' 	=> $tipo_docx,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution/'.$id_api,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'X-CSRF-TOKEN: ',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	return $cod_curl_doc;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolutions',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response as $value){

		switch($value['type_document_id']){
			case 1:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (5,6,99)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
				break;
			case 5:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (3)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
				break;
			case 6:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (4)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
				break;
			case 12:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (8)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
				break;
			case 13:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (10)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
				break;
		}
	}
	return 1;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/environment',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS =>'{"type_environment_id": '.$ambiente.'}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response["resolutions"] as $value){
		if ($value["prefix"] != "SETP" && $value["resolution"] != "18760000001") {
			$tipo_doc 	= $value["type_document_id"];
			$prefijo_x 	= $value["prefix"];
			$num_resoln = $value["resolution"]; 
			$fec_ini 	= $value["resolution_date"];
			$desde 		= $value["from"];  	
			$hasta 		= $value["to"];  		
			$fec_ini 	= $value["date_from"];  
			$fec_fi 	= $value["date_to"];
			$id_clx		= $value['id'];
			$id_key		= $value['technical_key'];

			$consecutivo = $desde - 1;

			$text_rsl = "RESOLUCION DIAN #".$num_resoln." DEL $fec_ini RANGO DEL $prefijo_x $desde AL $prefijo_x $hasta";
			if($fec_ini != '0001-01-01'){
				switch($value['type_document_id']){
					case 1:
						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (5,6,99)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '99', '$consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx',TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 

						break;
					case 12:

						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (8)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '8', '$consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx', TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
						break;
				}
			}
		}
	}

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, convert(char(23),fecha_vence,121) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      else
      { 
          $nm_select = "
		SELECT  
			CASE
				WHEN movimiento = 3 THEN '5'
				WHEN movimiento = 4 THEN '6'
				ELSE '13'
			END,
			prefijo,
			valor_inicial,
			valor_final,
			if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()),'-01-01'),fecha_exp),
			fecha_vence
		FROM 
			factura_parametros 
		WHERE 
			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) 
			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)
	"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $data_rsl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $data_rsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $data_rsl = false;
          $data_rsl_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($data_rsl )) {
		foreach($data_rsl  as $aux_vlr) {
			$this->crear_resolucion($aux_vlr[0], $aux_vlr[1], $aux_vlr[2], $aux_vlr[3], '', $aux_vlr[4], $aux_vlr[5]);
		}
	} else {
		$this->sincronizar_resolucion();
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$tipo_a = ($tipo_aux == 2) ? 'events' : 'document';

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/'.$tipo_a.'/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;
	if($tipo_aux == 2){
		if(!empty($response['is_valid']) && is_array($response['events'])) {
			foreach($response['events'] as $value){
				if($value['response_code'] == '033'){
					$tipo_evento = 2;
					break;
				}
			}
			return $tipo_evento;
		}else if(isset($response['status_code'])){
			return ($response['status_code'] == '66') ? 1 : 0; 
		}else{
			return 1;
		}
	}
	if($tipo_aux == 1){
		if (isset($response['is_valid'])) {

			if (isset($response['class']) && $response['class'] == 'Payroll') {
				return $response; 
			}

			return ($response['is_valid'] == true) ? 1 : 0; 

		}else{
			return 0;
		}
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://tti.apifacturacionelectronica.com/api/ubl2.1/status/events/'.$cufex,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": 1
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer KhAL4k66xgk1YNPmHmObQpC8mBzSnXoS6u15A4jlRV0brGuEnU2tsL8EfJcKFXjGkGl5NbDryibNwKfw'
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;

	if(!empty($response['is_valid']) && is_array($response['events'])){
		foreach($response['events'] as $value){
			if($value['response_code'] == '033'){
				$tipo_evento = 2;
				break;
			}
		}
		return $tipo_evento;
	}else if(isset($response['status_code'])){
		return ($response['status_code'] == '66') ? 1 : 0; 
	}else{
		return 1;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/document/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	if($cod_curl_doc == 200){
		if($tipo_aux == 'pdf'){
			return $response['pdf_base64_bytes']; 
		}else{
			return $response['xml_base64_bytes']; 
		}
	}
	return '';

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			fc.datos_adicionales 
		FROM 
			factura_caja fc 
		WHERE 
			fc.id_t = '".$factura_id."' AND
			fc.datos_adicionales LIKE '%file_name%'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_caja_adicionales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_caja_adicionales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_caja_adicionales = false;
          $ds_factura_caja_adicionales_erro = $this->Db->ErrorMsg();
      } 
;

	if (empty($ds_factura_caja_adicionales ) && empty($ds_factura_caja_adicionales[0][0])) return [];

	$adicionales = json_decode($ds_factura_caja_adicionales[0][0], true);

	return !empty($adicionales['archivos']) ? $adicionales['archivos'] : [];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$anexos = [];
	$arr_archivos_adjuntos = $this->obtener_factura_adjuntos($factura_documento_id);

	if (empty($arr_archivos_adjuntos)) {
		return $anexos;
	}

	$zip_obj = new ZipArchive();
	$zipFilePath = '../_lib/tmp/archivos_adjuntos.zip';

	if ($zip_obj->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) {
				$zip_obj->addFile($file["path"], basename($file["path"]));
			}
		}

		$zip_obj->close();

		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) unlink($file["path"]);
		}
	}

	if (file_exists($zipFilePath)) {
		$zipFileBase64 = base64_encode(file_get_contents($zipFilePath));

		$anexos = [
			"name" => "archivos_adjuntos.zip",
			"base64_bytes" => $zipFileBase64,
		];

		unlink($zipFilePath);
	}

	return $anexos;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch ($documento_tipo) {
		case 1:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM 
					factura_caja fc 
					JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE 
					fc.id_t = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fta_factura_caja = array();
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
                        $ds_fta_factura_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fta_factura_caja = false;
          $ds_fta_factura_caja_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($ds_fta_factura_caja ) ? $ds_fta_factura_caja[0][0] : 0;

		case 2:

			$nota_directa = 0;

			 
      $nm_select = "SELECT fd.nota_directa FROM factura_dian fd WHERE fd.tipo = '$documento_tipo' AND 
					fd.fta = '$documento_id';
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nota_credito_directa = array();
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
                        $ds_nota_credito_directa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nota_credito_directa = false;
          $ds_nota_credito_directa_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty($ds_nota_credito_directa )){
				$nota_directa = $ds_nota_credito_directa[0][0];
			}

			if($nota_directa == 0){
				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						devolucion_venta dv
					JOIN centrocostos cc ON cc.codigoempresa = dv.centro_costo
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE dv.id_t = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_devol = array();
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
                        $ds_devol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_devol = false;
          $ds_devol_erro = $this->Db->ErrorMsg();
      } 
;
				return !empty($ds_devol ) ? $ds_devol[0][0] : 0;

			} else {

				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						notas_credito nc
					JOIN centrocostos cc ON cc.codigoempresa = nc.sede
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE nc.idnota = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_not_credito_dir = array();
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
                        $ds_not_credito_dir[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_not_credito_dir = false;
          $ds_not_credito_dir_erro = $this->Db->ErrorMsg();
      } 
;

				return !empty($ds_not_credito_dir ) ? $ds_not_credito_dir[0][0] : 0;

			}


		case 3:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM ndebito_fact_cliente ndfc
				JOIN empresa_subcentrocosto esub ON esub.id = ndfc.subcentro
				JOIN centrocostos cc ON cc.codigoempresa = esub.id_sede
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE ndfc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ndebito_client = array();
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
                        $ds_ndebito_client[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ndebito_client = false;
          $ds_ndebito_client_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($ds_ndebito_client ) ? $ds_ndebito_client[0][0] : 0;

		case 5:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM _tmp_orden_compra toc 
				JOIN centrocostos cc ON cc.codigoempresa = toc.ccostos
				JOIN empresa e ON e.codigoempresa = cc.codigoempresa
				WHERE toc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_docsoporte = array();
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
                        $ds_docsoporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_docsoporte = false;
          $ds_docsoporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($ds_docsoporte ) ? $ds_docsoporte[0][0] : 0;

		case 6:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM notacredito nc 
				JOIN centrocostos cc ON cc.codigoempresa = nc.centrocosto
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE nc.idt = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nota_doc_soporte = array();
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
                        $ds_nota_doc_soporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nota_doc_soporte = false;
          $ds_nota_doc_soporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($ds_nota_doc_soporte ) ? $ds_nota_doc_soporte[0][0] : 0;
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$x_document_base64 = '';

	$usa_pdf_proveedor = $this->usar_pdf_proveedor($documento_id, $documento_tipo);

	if ($usa_pdf_proveedor == 0) {
		return $x_document_base64;
	}

	if (!empty($documento_id) && !empty($documento_tipo)) {
		$ruta_pdf_s = "";
		switch ($documento_tipo) {

			case 1:
				$ruta_pdf_s = generar_pdf_factura_server($documento_id, $respuesta);
				break;
			case 2:
				$ruta_pdf_s = generar_pdf_nota_credito_server($documento_id, $respuesta);
				break;
			case 3:
				$ruta_pdf_s = generar_pdf_nota_debito_server($documento_id, $respuesta);
				break;
			case 5:
				$ruta_pdf_s = generar_pdf_doc_soporte_server($documento_id, $respuesta);
				break;
			case 6:
				$ruta_pdf_s	= generar_pdf_nota_doc_soporte_server($documento_id, $respuesta);
				break;

		}

		if(!empty($ruta_pdf_s)) {

			$x_document_base64 = convertir_factura_base64($ruta_pdf_s);


			unlink($ruta_pdf_s);
		}
	}

	return $x_document_base64;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  


	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	if($correo != ''){
		$emails = [];

		if ($documento_tipo == 1 && !empty($documento_id)) {
			$anexos_comprmidos = $this->comprimir_adjuntos($documento_id);

			if (!empty($anexos_comprmidos)) {
				$emails["annexes"] = $anexos_comprmidos;
			}
		}

		$pdf_base64 = $this->generar_pdf_base64($documento_id, $documento_tipo, $respuesta);

		if (!empty($pdf_base64)) {
			$emails["pdf_base64_bytes"] = $pdf_base64;
		}


		$curlx = curl_init();

		$correo = trim($correo);

		$emails["to"] = [["email" => $correo]];
		$emails["page_link"] = "https://terapps.net";

		$datax = json_encode($emails,JSON_UNESCAPED_UNICODE);

		curl_setopt_array($curlx, array(
			CURLOPT_URL => $path_url.'/ubl2.1/mail/send/'.$cufe,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 120,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>$datax,
			CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'Authorization: Bearer '.$token
			),
		));

		$response = json_decode(curl_exec($curlx),true);
		$cod_curl_x  = curl_getinfo($curlx, CURLINFO_HTTP_CODE);
		curl_close($curlx);

		if($cod_curl_x == 200){
			return 1; 
		}

	}else{
		return 0;
	}


$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($num){
		case "11":
			return 1;
			break; 
		case "12":
			return 2;
			break; 
		case "13":
			return 3;
			break; 
		case "21":   
			return 4;
			break; 
		case "22":
			return 5;
			break; 
		case "31":
			return 6; 
			break;
		case "41":
			return 7;
			break; 
		case "42":
			return 8;
			break; 
		case "50":
			return 9;
			break; 
		case "91":
			return 11;
			break;
		case "47":
			return 24;
			break;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($text){
		case "09":
			return 9;  
			/*AIU*/
			break;
		case "10":
			return 10;
			/*Estandar*/
			break;
		case "11":
			return 11;
			/*Mandatos*/
			break;
		case "12":
			return 12;
			/*Transporte*/
			break;
		case "20":
			return 13;
			/*Nota Crédito que referencia una factura electrónica.*/
			break;
		case "22":
			return 14;
			/*Nota Crédito sin referencia a facturas.*/
			break;
		case "30":
			return 16;
			/*Nota Débito que referencia una factura electrónica.*/
			break;
		case "32":
			return 17;
			/*Nota Débito sin referencia a facturas.*/
			break;
		case "13":
			return 25;
			/*Cambiario*/
			break;
		case "20-POS":
			return 27;
			/*Día Sin IVA*/
			break;
		case "DS10": 
			return 28;
			/*Residente*/
			break;
		case "DS11":
			return 29;
			/*No Residente*/
			break;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart = false;
          $ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($ds_ivart ))	{
		$resultt["porcc"] = ($ds_ivart[0][0]/100);
		$resultt["diner"] = $ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $ds_ivart[0][2];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	

	 
      $nm_select = "SELECT a.inc_porcentaje, a.inc_valor, 0 as p, a.sobretasa, 
	if(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, 1 , 0),
	if(FIND_IN_SET('4',replace(g.impuestos_compra,';',',')) > 0, 1 , 0) 
	FROM articulo a join grupo g ON (g.idgrupo=a.grupo)
	WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $imp_x = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $imp_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $imp_x = false;
          $imp_x_erro = $this->Db->ErrorMsg();
      } 
;

	$ret_imp = $imp_x[0][4];
	$ret_sob = $imp_x[0][5];

	$datoxx = [];
	if(!empty ($imp_x )){
		$datoxx["porcc"] 	= ($imp_x[0][0]/100)*$ret_imp;
		$datoxx["diner"] 	= $imp_x[0][1]*$ret_imp;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= $imp_x[0][3]*$ret_sob;
	}else{
		$datoxx["porcc"] 	= 0;
		$datoxx["diner"] 	= 0;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= 0;
	}

	return $datoxx;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_resolid = false;
          $ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($ds_resolid )){

		$conse_actual = $ds_resolid[0][5];
		$conse_fin = $ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_ven_xce = $ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_ven_xce) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["fecha_exp"] = $ds_resolid[0][16];
		$result_res["fecha_ven"] = $fecha_ven_xce;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $ds_resolid[0][6];
		$result_res["conse_final"] = $ds_resolid[0][7];
		$result_res["prefijo"] = $ds_resolid[0][2];
		$result_res["centro_costo"] = $ds_resolid[0][1];
		$result_res["observacion"] = $ds_resolid[0][9];
		$result_res["resolucion"] = $ds_resolid[0][3]." de ".$ds_resolid[0][2]." ".$ds_resolid[0][6]." a ".$ds_resolid[0][2]." ".$ds_resolid[0][7];
		$result_res["electronica"] = $ds_resolid[0][12];
		$result_res["numero"] = $ds_resolid[0][13];
		$result_res["id_cloud"] = $ds_resolid[0][19];
		$result_res["es_pos_electronico"] = $ds_resolid[0][20];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$status = false;

	 
      $nm_select = "SELECT factura FROM factura_dian WHERE id=$factura_dian_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_verificar = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_verificar[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_verificar = false;
          $ds_verificar_erro = $this->Db->ErrorMsg();
      } 
;

	$value_fact = !empty($ds_verificar ) ? $ds_verificar[0][0] : '';

	if(empty($value_fact)){
		return $status;
	}

	$datos_api = $this->get_datos_api();
	$path_url  = $datos_api["path"];
	$token     = $datos_api["token"];
	$ambiente  = $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/logs/'.$value_fact,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		)
	));

	$response = json_decode(curl_exec($curl), true);

	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);


	if(!empty($response[0]["is_valid"])){

		if($cod_curl_doc == 200) {

			$status = true;
			$cufe_cude = $response[0]["uuid"];
			$qr = $response[0]["qr_data"];
			$tipocufe = '';
			$mensaje = '';
			$estado = 2;

			$update_table  = 'factura_dian';
			$update_where  = "id = '". $factura_dian_id ."'";
			$update_fields = [
				"cufe_cude = '". $cufe_cude ."'",
				"qr = '". $qr ."'",
				"tipocufe = '". $tipocufe ."'",
				"mensaje = '". $mensaje ."'",
				"estado = '". $estado ."'"
			];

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
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}

	return $status;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getCountry($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$countries = [
		["id" => 1, "name" => "Afganistán", "code" => "AF"],
		["id" => 2, "name" => "Åland", "code" => "AX"],
		["id" => 3, "name" => "Albania", "code" => "AL"],
		["id" => 4, "name" => "Alemania", "code" => "DE"],
		["id" => 5, "name" => "Andorra", "code" => "AD"],
		["id" => 6, "name" => "Angola", "code" => "AO"],
		["id" => 7, "name" => "Anguila", "code" => "AI"],
		["id" => 8, "name" => "Antártida", "code" => "AQ"],
		["id" => 9, "name" => "Antigua y Barbuda", "code" => "AG"],
		["id" => 10, "name" => "Arabia Saudita", "code" => "SA"],
		["id" => 11, "name" => "Argelia", "code" => "DZ"],
		["id" => 12, "name" => "Argentina", "code" => "AR"],
		["id" => 13, "name" => "Armenia", "code" => "AM"],
		["id" => 14, "name" => "Aruba", "code" => "AW"],
		["id" => 15, "name" => "Australia", "code" => "AU"],
		["id" => 16, "name" => "Austria", "code" => "AT"],
		["id" => 17, "name" => "Azerbaiyán", "code" => "AZ"],
		["id" => 18, "name" => "Bahamas", "code" => "BS"],
		["id" => 19, "name" => "Bangladés", "code" => "BD"],
		["id" => 20, "name" => "Barbados", "code" => "BB"],
		["id" => 21, "name" => "Baréin", "code" => "BH"],
		["id" => 22, "name" => "Bélgica", "code" => "BE"],
		["id" => 23, "name" => "Belice", "code" => "BZ"],
		["id" => 24, "name" => "Benín", "code" => "BJ"],
		["id" => 25, "name" => "Bermudas", "code" => "BM"],
		["id" => 26, "name" => "Bielorrusia", "code" => "BY"],
		["id" => 27, "name" => "Bolivia", "code" => "BO"],
		["id" => 28, "name" => "Bonaire, San Eustaquio y Saba", "code" => "BQ"],
		["id" => 29, "name" => "Bosnia y Herzegovina", "code" => "BA"],
		["id" => 30, "name" => "Botsuana", "code" => "BW"],
		["id" => 31, "name" => "Brasil", "code" => "BR"],
		["id" => 32, "name" => "Brunéi", "code" => "BN"],
		["id" => 33, "name" => "Bulgaria", "code" => "BG"],
		["id" => 34, "name" => "Burkina Faso", "code" => "BF"],
		["id" => 35, "name" => "Burundi", "code" => "BI"],
		["id" => 36, "name" => "Bután", "code" => "BT"],
		["id" => 37, "name" => "Cabo Verde", "code" => "CV"],
		["id" => 38, "name" => "Camboya", "code" => "KH"],
		["id" => 39, "name" => "Camerún", "code" => "CM"],
		["id" => 40, "name" => "Canadá", "code" => "CA"],
		["id" => 41, "name" => "Catar", "code" => "QA"],
		["id" => 42, "name" => "Chad", "code" => "TD"],
		["id" => 43, "name" => "Chile", "code" => "CL"],
		["id" => 44, "name" => "China", "code" => "CN"],
		["id" => 45, "name" => "Chipre", "code" => "CY"],
		["id" => 46, "name" => "Colombia", "code" => "CO"],
		["id" => 47, "name" => "Comoras", "code" => "KM"],
		["id" => 48, "name" => "Corea del Norte", "code" => "KP"],
		["id" => 49, "name" => "Corea del Sur", "code" => "KR"],
		["id" => 50, "name" => "Costa de Marfil", "code" => "CI"],
		["id" => 51, "name" => "Costa Rica", "code" => "CR"],
		["id" => 52, "name" => "Croacia", "code" => "HR"],
		["id" => 53, "name" => "Cuba", "code" => "CU"],
		["id" => 54, "name" => "Curazao", "code" => "CW"],
		["id" => 55, "name" => "Dinamarca", "code" => "DK"],
		["id" => 56, "name" => "Dominica", "code" => "DM"],
		["id" => 57, "name" => "Ecuador", "code" => "EC"],
		["id" => 58, "name" => "Egipto", "code" => "EG"],
		["id" => 59, "name" => "El Salvador", "code" => "SV"],
		["id" => 60, "name" => "Emiratos Árabes Unidos", "code" => "AE"],
		["id" => 61, "name" => "Eritrea", "code" => "ER"],
		["id" => 62, "name" => "Eslovaquia", "code" => "SK"],
		["id" => 63, "name" => "Suecia", "code" => "SI"],
		["id" => 64, "name" => "España", "code" => "ES"],
		["id" => 65, "name" => "Estados Unidos", "code" => "US"],
		["id" => 66, "name" => "Estonia", "code" => "EE"],
		["id" => 67, "name" => "Etiopía", "code" => "ET"],
		["id" => 68, "name" => "Filipinas", "code" => "PH"],
		["id" => 69, "name" => "Finlandia", "code" => "FI"],
		["id" => 70, "name" => "Fiyi", "code" => "FJ"],
		["id" => 71, "name" => "Francia", "code" => "FR"],
		["id" => 72, "name" => "Gabón", "code" => "GA"],
		["id" => 73, "name" => "Gambia", "code" => "GM"],
		["id" => 74, "name" => "Georgia", "code" => "GE"],
		["id" => 75, "name" => "Ghana", "code" => "GH"],
		["id" => 76, "name" => "Gibraltar", "code" => "GI"],
		["id" => 77, "name" => "Granada", "code" => "GD"],
		["id" => 78, "name" => "Grecia", "code" => "GR"],
		["id" => 79, "name" => "Groenlandia", "code" => "GL"],
		["id" => 80, "name" => "Guadalupe", "code" => "GP"],
		["id" => 81, "name" => "Guam", "code" => "GU"],
		["id" => 82, "name" => "Guatemala", "code" => "GT"],
		["id" => 83, "name" => "Guayana Francesa", "code" => "GF"],
		["id" => 84, "name" => "Guernsey", "code" => "GG"],
		["id" => 85, "name" => "Guinea", "code" => "GN"],
		["id" => 86, "name" => "Guinea-Bisáu", "code" => "GW"],
		["id" => 87, "name" => "Guinea Ecuatorial", "code" => "GQ"],
		["id" => 88, "name" => "Guyana", "code" => "GY"],
		["id" => 89, "name" => "Haití", "code" => "HT"],
		["id" => 90, "name" => "Honduras", "code" => "HN"],
		["id" => 91, "name" => "Hong Kong", "code" => "HK"],
		["id" => 92, "name" => "Hungría", "code" => "HU"],
		["id" => 93, "name" => "India", "code" => "IN"],
		["id" => 94, "name" => "Indonesia", "code" => "ID"],
		["id" => 95, "name" => "Irak", "code" => "IQ"],
		["id" => 96, "name" => "Irán", "code" => "IR"],
		["id" => 97, "name" => "Irlanda", "code" => "IE"],
		["id" => 98, "name" => "Isla Bouvet", "code" => "BV"],
		["id" => 99, "name" => "Isla de Man", "code" => "IM"],
		["id" => 100, "name" => "Isla de Navidad", "code" => "CX"],
		["id" => 101, "name" => "Islandia", "code" => "IS"],
		["id" => 102, "name" => "Islas Caimán", "code" => "KY"],
		["id" => 103, "name" => "Islas Cocos", "code" => "CC"],
		["id" => 104, "name" => "Islas Cook", "code" => "CK"],
		["id" => 105, "name" => "Islas Feroe", "code" => "FO"],
		[
			"id" => 106,
			"name" => "Islas Georgias del Sur y Sandwich del Sur",
			"code" => "GS",
		],
		["id" => 107, "name" => "Islas Heard y McDonald", "code" => "HM"],
		["id" => 108, "name" => "Islas Malvinas", "code" => "FK"],
		["id" => 109, "name" => "Islas Marianas del Norte", "code" => "MP"],
		["id" => 110, "name" => "Islas Marshall", "code" => "MH"],
		["id" => 111, "name" => "Islas Pitcairn", "code" => "PN"],
		["id" => 112, "name" => "Islas Salomón", "code" => "SB"],
		["id" => 113, "name" => "Islas Turcas y Caicos", "code" => "TC"],
		[
			"id" => 114,
			"name" => "Islas ultramarinas de Estados Unidos",
			"code" => "UM",
		],
		["id" => 115, "name" => "Islas Vírgenes Británicas", "code" => "VG"],
		[
			"id" => 116,
			"name" => "Islas Vírgenes de los Estados Unidos",
			"code" => "VI",
		],
		["id" => 117, "name" => "Israel", "code" => "IL"],
		["id" => 118, "name" => "Italia", "code" => "IT"],
		["id" => 119, "name" => "Jamaica", "code" => "JM"],
		["id" => 120, "name" => "Japón", "code" => "JP"],
		["id" => 121, "name" => "Jersey", "code" => "JE"],
		["id" => 122, "name" => "Jordania", "code" => "JO"],
		["id" => 123, "name" => "Kazajistán", "code" => "KZ"],
		["id" => 124, "name" => "Kenia", "code" => "KE"],
		["id" => 125, "name" => "Kirguistán", "code" => "KG"],
		["id" => 126, "name" => "Kiribati", "code" => "KI"],
		["id" => 127, "name" => "Kuwait", "code" => "KW"],
		["id" => 128, "name" => "Laos", "code" => "LA"],
		["id" => 129, "name" => "Lesoto", "code" => "LS"],
		["id" => 130, "name" => "Letonia", "code" => "LV"],
		["id" => 131, "name" => "Líbano", "code" => "LB"],
		["id" => 132, "name" => "Liberia", "code" => "LR"],
		["id" => 133, "name" => "Libia", "code" => "LY"],
		["id" => 134, "name" => "Liechtenstein", "code" => "LI"],
		["id" => 135, "name" => "Lituania", "code" => "LT"],
		["id" => 136, "name" => "Luxemburgo", "code" => "LU"],
		["id" => 137, "name" => "Macao", "code" => "MO"],
		["id" => 138, "name" => "Macedonia", "code" => "MK"],
		["id" => 139, "name" => "Madagascar", "code" => "MG"],
		["id" => 140, "name" => "Malasia", "code" => "MY"],
		["id" => 141, "name" => "Malaui", "code" => "MW"],
		["id" => 142, "name" => "Maldivas", "code" => "MV"],
		["id" => 143, "name" => "Malí", "code" => "ML"],
		["id" => 144, "name" => "Malta", "code" => "MT"],
		["id" => 145, "name" => "Marruecos", "code" => "MA"],
		["id" => 146, "name" => "Martinica", "code" => "MQ"],
		["id" => 147, "name" => "Mauricio", "code" => "MU"],
		["id" => 148, "name" => "Mauritania", "code" => "MR"],
		["id" => 149, "name" => "Mayotte", "code" => "YT"],
		["id" => 150, "name" => "México", "code" => "MX"],
		["id" => 151, "name" => "Micronesia", "code" => "FM"],
		["id" => 152, "name" => "Moldavia", "code" => "MD"],
		["id" => 153, "name" => "Mónaco", "code" => "MC"],
		["id" => 154, "name" => "Mongolia", "code" => "MN"],
		["id" => 155, "name" => "Montenegro", "code" => "ME"],
		["id" => 156, "name" => "Montserrat", "code" => "MS"],
		["id" => 157, "name" => "Mozambique", "code" => "MZ"],
		["id" => 158, "name" => "Myanmar", "code" => "MM"],
		["id" => 159, "name" => "Namibia", "code" => "NA"],
		["id" => 160, "name" => "Nauru", "code" => "NR"],
		["id" => 161, "name" => "Nepal", "code" => "NP"],
		["id" => 162, "name" => "Nicaragua", "code" => "NI"],
		["id" => 163, "name" => "Níger", "code" => "NE"],
		["id" => 164, "name" => "Nigeria", "code" => "NG"],
		["id" => 165, "name" => "Niue", "code" => "UN"],
		["id" => 166, "name" => "Norfolk", "code" => "NF"],
		["id" => 167, "name" => "Noruega", "code" => "NO"],
		["id" => 168, "name" => "Nueva Caledonia", "code" => "NC"],
		["id" => 169, "name" => "Nueva Zelanda", "code" => "NZ"],
		["id" => 170, "name" => "Omán", "code" => "OM"],
		["id" => 171, "name" => "Países Bajos", "code" => "NL"],
		["id" => 172, "name" => "Pakistán", "code" => "PK"],
		["id" => 173, "name" => "Palaos", "code" => "PW"],
		["id" => 174, "name" => "Palestina", "code" => "PS"],
		["id" => 175, "name" => "Panamá", "code" => "PA"],
		["id" => 176, "name" => "Papúa Nueva Guinea", "code" => "PG"],
		["id" => 177, "name" => "Paraguay", "code" => "PY"],
		["id" => 178, "name" => "Perú", "code" => "PE"],
		["id" => 179, "name" => "Polinesia Francesa", "code" => "PF"],
		["id" => 180, "name" => "Polonia", "code" => "PL"],
		["id" => 181, "name" => "Portugal", "code" => "PT"],
		["id" => 182, "name" => "Puerto Rico", "code" => "PR"],
		["id" => 183, "name" => "Reino Unido", "code" => "GB"],
		[
			"id" => 184,
			"name" => "República Árabe Saharaui Democrática",
			"code" => "EH",
		],
		["id" => 185, "name" => "República Centroafricana", "code" => "CF"],
		["id" => 186, "name" => "República Checa", "code" => "CZ"],
		["id" => 187, "name" => "República del Congo", "code" => "CG"],
		[
			"id" => 188,
			"name" => "República Democrática del Congo",
			"code" => "CD",
		],
		["id" => 189, "name" => "República Dominicana", "code" => "DO"],
		["id" => 190, "name" => "Reunión", "code" => "RE"],
		["id" => 191, "name" => "Ruanda", "code" => "RW"],
		["id" => 192, "name" => "Rumania", "code" => "RO"],
		["id" => 193, "name" => "Rusia", "code" => "RU"],
		["id" => 194, "name" => "Samoa", "code" => "WS"],
		["id" => 195, "name" => "Samoa Americana", "code" => "AS"],
		["id" => 196, "name" => "San Bartolomé", "code" => "BL"],
		["id" => 197, "name" => "San Cristóbal y Nieves", "code" => "KN"],
		["id" => 198, "name" => "San Marino", "code" => "SM"],
		["id" => 199, "name" => "San Martín", "code" => "MF"],
		["id" => 200, "name" => "San Pedro y Miquelón", "code" => "PM"],
		["id" => 201, "name" => "San Vicente y las Granadinas", "code" => "VC"],
		[
			"id" => 202,
			"name" => "Santa Elena, Ascensión y Tristán de Acuña",
			"code" => "SH",
		],
		["id" => 203, "name" => "Santa Lucía", "code" => "LC"],
		["id" => 204, "name" => "Santo Tomé y Príncipe", "code" => "ST"],
		["id" => 205, "name" => "Senegal", "code" => "SN"],
		["id" => 206, "name" => "Serbia", "code" => "RS"],
		["id" => 207, "name" => "Seychelles", "code" => "SC"],
		["id" => 208, "name" => "Sierra Leona", "code" => "SL"],
		["id" => 209, "name" => "Singapur", "code" => "SG"],
		["id" => 210, "name" => "Sint Maarten", "code" => "SX"],
		["id" => 211, "name" => "Siria", "code" => "SY"],
		["id" => 212, "name" => "Somalia", "code" => "SO"],
		["id" => 213, "name" => "Sri Lanka", "code" => "LK"],
		["id" => 214, "name" => "Suazilandia", "code" => "SZ"],
		["id" => 215, "name" => "Sudáfrica", "code" => "ZA"],
		["id" => 216, "name" => "Sudán", "code" => "SD"],
		["id" => 217, "name" => "Sudán del Sur", "code" => "SS"],
		["id" => 219, "name" => "Suiza", "code" => "CH"],
		["id" => 220, "name" => "Surinam", "code" => "SR"],
		["id" => 221, "name" => "Svalbard y Jan Mayen", "code" => "SJ"],
		["id" => 222, "name" => "Tailandia", "code" => "TH"],
		["id" => 223, "name" => "Taiwán (República de China)", "code" => "TW"],
		["id" => 224, "name" => "Tanzania", "code" => "TZ"],
		["id" => 225, "name" => "Tayikistán", "code" => "TJ"],
		[
			"id" => 226,
			"name" => "Territorio Británico del Océano Índico",
			"code" => "IO",
		],
		[
			"id" => 227,
			"name" => "Tierras Australes y Antárticas Francesas",
			"code" => "TF",
		],
		["id" => 228, "name" => "Timor Oriental", "code" => "TL"],
		["id" => 229, "name" => "Togo", "code" => "TG"],
		["id" => 230, "name" => "Tokelau", "code" => "TK"],
		["id" => 231, "name" => "Tonga", "code" => "TO"],
		["id" => 232, "name" => "Trinidad y Tobago", "code" => "TT"],
		["id" => 233, "name" => "Túnez", "code" => "TN"],
		["id" => 234, "name" => "Turkmenistán", "code" => "TM"],
		["id" => 235, "name" => "Turquía", "code" => "TR"],
		["id" => 236, "name" => "Tuvalu", "code" => "TV"],
		["id" => 237, "name" => "Ucrania", "code" => "UA"],
		["id" => 238, "name" => "Uganda", "code" => "UG"],
		["id" => 239, "name" => "Uruguay", "code" => "UY"],
		["id" => 240, "name" => "Uzbekistán", "code" => "UZ"],
		["id" => 241, "name" => "Vanuatu", "code" => "VU"],
		["id" => 242, "name" => "Vaticano, Ciudad del", "code" => "VA"],
		["id" => 243, "name" => "Venezuela", "code" => "VE"],
		["id" => 244, "name" => "Vietnam", "code" => "VN"],
		["id" => 245, "name" => "Wallis y Futuna", "code" => "WF"],
		["id" => 246, "name" => "Yemen", "code" => "YE"],
		["id" => 247, "name" => "Yibuti", "code" => "DJ"],
		["id" => 248, "name" => "Zambia", "code" => "ZM"],
		["id" => 249, "name" => "Zimbabue", "code" => "ZW"],
	];

	return $this->getValueFromArray($countries, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getDepartment($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$departments = [
		["id" => 1, "name" => "Amazonas", "code" => "91"],
		["id" => 2, "name" => "Antioquia", "code" => "05"],
		["id" => 3, "name" => "Arauca", "code" => "81"],
		["id" => 4, "name" => "Atlántico", "code" => "08"],
		["id" => 5, "name" => "Bogotá", "code" => "11"],
		["id" => 6, "name" => "Bolívar", "code" => "13"],
		["id" => 7, "name" => "Boyacá", "code" => "15"],
		["id" => 8, "name" => "Caldas", "code" => "17"],
		["id" => 9, "name" => "Caquetá", "code" => "18"],
		["id" => 10, "name" => "Casanare", "code" => "85"],
		["id" => 11, "name" => "Cauca", "code" => "19"],
		["id" => 12, "name" => "Cesar", "code" => "20"],
		["id" => 13, "name" => "Chocó", "code" => "27"],
		["id" => 14, "name" => "Córdoba", "code" => "23"],
		["id" => 15, "name" => "Cundinamarca", "code" => "25"],
		["id" => 16, "name" => "Guainía", "code" => "94"],
		["id" => 17, "name" => "Guaviare", "code" => "95"],
		["id" => 18, "name" => "Huila", "code" => "41"],
		["id" => 19, "name" => "La Guajira", "code" => "44"],
		["id" => 20, "name" => "Magdalena", "code" => "47"],
		["id" => 21, "name" => "Meta", "code" => "50"],
		["id" => 22, "name" => "Nariño", "code" => "52"],
		["id" => 23, "name" => "Norte de Santander", "code" => "54"],
		["id" => 24, "name" => "Putumayo", "code" => "86"],
		["id" => 25, "name" => "Quindío", "code" => "63"],
		["id" => 26, "name" => "Risaralda", "code" => "66"],
		["id" => 27, "name" => "San Andrés y Providencia", "code" => "88"],
		["id" => 28, "name" => "Santander", "code" => "68"],
		["id" => 29, "name" => "Sucre", "code" => "70"],
		["id" => 30, "name" => "Tolima", "code" => "73"],
		["id" => 31, "name" => "Valle del Cauca", "code" => "76"],
		["id" => 32, "name" => "Vaupés", "code" => "97"],
		["id" => 33, "name" => "Vichada", "code" => "99"],
	];

	return $this->getValueFromArray($departments, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getMunicipality($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$municipalities = [
		["id" => 1, "name" => "Medellín", "code" => "05001"],
		["id" => 2, "name" => "Abejorral", "code" => "05002"],
		["id" => 3, "name" => "Abriaquí", "code" => "05004"],
		["id" => 4, "name" => "Alejandría", "code" => "05021"],
		["id" => 5, "name" => "Amagá", "code" => "05030"],
		["id" => 6, "name" => "Amalfi", "code" => "05031"],
		["id" => 7, "name" => "Andes", "code" => "05034"],
		["id" => 8, "name" => "Angelópolis", "code" => "05036"],
		["id" => 9, "name" => "Angostura", "code" => "05038"],
		["id" => 10, "name" => "Anorí", "code" => "05040"],
		["id" => 11, "name" => "Santa Fé De Antioquia", "code" => "05042"],
		["id" => 12, "name" => "Anzá", "code" => "05044"],
		["id" => 13, "name" => "Apartadó", "code" => "05045"],
		["id" => 14, "name" => "Arboletes", "code" => "05051"],
		["id" => 15, "name" => "Argelia", "code" => "05055"],
		["id" => 16, "name" => "Armenia", "code" => "05059"],
		["id" => 17, "name" => "Barbosa", "code" => "05079"],
		["id" => 18, "name" => "Belmira", "code" => "05086"],
		["id" => 19, "name" => "Bello", "code" => "05088"],
		["id" => 20, "name" => "Betania", "code" => "05091"],
		["id" => 21, "name" => "Betulia", "code" => "05093"],
		["id" => 22, "name" => "Ciudad Bolívar ", "code" => "05101"],
		["id" => 23, "name" => "Briceño", "code" => "05107"],
		["id" => 24, "name" => "Buriticá", "code" => "05113"],
		["id" => 25, "name" => "Cáceres", "code" => "05120"],
		["id" => 26, "name" => "Caicedo", "code" => "05125"],
		["id" => 27, "name" => "Caldas", "code" => "05129"],
		["id" => 28, "name" => "Campamento", "code" => "05134"],
		["id" => 29, "name" => "Cañasgordas", "code" => "05138"],
		["id" => 30, "name" => "Caracolí", "code" => "05142"],
		["id" => 31, "name" => "Caramanta", "code" => "05145"],
		["id" => 32, "name" => "Carepa", "code" => "05147"],
		["id" => 33, "name" => "El Carmen De Viboral", "code" => "05148"],
		["id" => 34, "name" => "Carolina", "code" => "05150"],
		["id" => 35, "name" => "Caucasia", "code" => "05154"],
		["id" => 36, "name" => "Chigorodó", "code" => "05172"],
		["id" => 37, "name" => "Cisneros", "code" => "05190"],
		["id" => 38, "name" => "Cocorná", "code" => "05197"],
		["id" => 39, "name" => "Concepción", "code" => "05206"],
		["id" => 40, "name" => "Concordia", "code" => "05209"],
		["id" => 41, "name" => "Copacabana", "code" => "05212"],
		["id" => 42, "name" => "Dabeiba", "code" => "05234"],
		["id" => 43, "name" => "Donmatías", "code" => "05237"],
		["id" => 44, "name" => "Ebéjico", "code" => "05240"],
		["id" => 45, "name" => "El Bagre ", "code" => "05250"],
		["id" => 46, "name" => "Entrerríos", "code" => "05264"],
		["id" => 47, "name" => "Envigado", "code" => "05266"],
		["id" => 48, "name" => "Fredonia", "code" => "05282"],
		["id" => 49, "name" => "Frontino", "code" => "05284"],
		["id" => 50, "name" => "Giraldo", "code" => "05306"],
		["id" => 51, "name" => "Girardota", "code" => "05308"],
		["id" => 52, "name" => "Gómez Plata ", "code" => "05310"],
		["id" => 53, "name" => "Granada", "code" => "05313"],
		["id" => 54, "name" => "Guadalupe", "code" => "05315"],
		["id" => 55, "name" => "Guarne", "code" => "05318"],
		["id" => 56, "name" => "Guatapé", "code" => "05321"],
		["id" => 57, "name" => "Heliconia", "code" => "05347"],
		["id" => 58, "name" => "Hispania", "code" => "05353"],
		["id" => 59, "name" => "Itagüí", "code" => "05360"],
		["id" => 60, "name" => "Ituango", "code" => "05361"],
		["id" => 61, "name" => "Jardín", "code" => "05364"],
		["id" => 62, "name" => "Jericó", "code" => "05368"],
		["id" => 63, "name" => "La Ceja ", "code" => "05376"],
		["id" => 64, "name" => "La Estrella ", "code" => "05380"],
		["id" => 65, "name" => "La Pintada ", "code" => "05390"],
		["id" => 66, "name" => "La Unión ", "code" => "05400"],
		["id" => 67, "name" => "Liborina", "code" => "05411"],
		["id" => 68, "name" => "Maceo", "code" => "05425"],
		["id" => 69, "name" => "Marinilla", "code" => "05440"],
		["id" => 70, "name" => "Montebello", "code" => "05467"],
		["id" => 71, "name" => "Murindó", "code" => "05475"],
		["id" => 72, "name" => "Mutatá", "code" => "05480"],
		["id" => 73, "name" => "Nariño", "code" => "05483"],
		["id" => 74, "name" => "Necoclí", "code" => "05490"],
		["id" => 75, "name" => "Nechí", "code" => "05495"],
		["id" => 76, "name" => "Olaya", "code" => "05501"],
		["id" => 77, "name" => "Peñol", "code" => "05541"],
		["id" => 78, "name" => "Peque", "code" => "05543"],
		["id" => 79, "name" => "Pueblorrico", "code" => "05576"],
		["id" => 80, "name" => "Puerto Berrío ", "code" => "05579"],
		["id" => 81, "name" => "Puerto Nare ", "code" => "05585"],
		["id" => 82, "name" => "Puerto Triunfo ", "code" => "05591"],
		["id" => 83, "name" => "Remedios", "code" => "05604"],
		["id" => 84, "name" => "Retiro", "code" => "05607"],
		["id" => 85, "name" => "Rionegro", "code" => "05615"],
		["id" => 86, "name" => "Sabanalarga", "code" => "05628"],
		["id" => 87, "name" => "Sabaneta", "code" => "05631"],
		["id" => 88, "name" => "Salgar", "code" => "05642"],
		["id" => 89, "name" => "San Andrés De Cuerquía", "code" => "05647"],
		["id" => 90, "name" => "San Carlos ", "code" => "05649"],
		["id" => 91, "name" => "San Francisco ", "code" => "05652"],
		["id" => 92, "name" => "San Jerónimo ", "code" => "05656"],
		["id" => 93, "name" => "San José De La Montaña ", "code" => "05658"],
		["id" => 94, "name" => "San Juan De Urabá", "code" => "05659"],
		["id" => 95, "name" => "San Luis ", "code" => "05660"],
		["id" => 96, "name" => "San Pedro De Los Milagros ", "code" => "05664"],
		["id" => 97, "name" => "San Pedro De Urabá", "code" => "05665"],
		["id" => 98, "name" => "San Rafael ", "code" => "05667"],
		["id" => 99, "name" => "San Roque ", "code" => "05670"],
		["id" => 100, "name" => "San Vicente Ferrer", "code" => "05674"],
		["id" => 101, "name" => "Santa Bárbara ", "code" => "05679"],
		["id" => 102, "name" => "Santa Rosa De Osos", "code" => "05686"],
		["id" => 103, "name" => "Santo Domingo ", "code" => "05690"],
		["id" => 104, "name" => "El Santuario ", "code" => "05697"],
		["id" => 105, "name" => "Segovia", "code" => "05736"],
		["id" => 106, "name" => "Sonsón", "code" => "05756"],
		["id" => 107, "name" => "Sopetrán", "code" => "05761"],
		["id" => 108, "name" => "Támesis", "code" => "05789"],
		["id" => 109, "name" => "Tarazá", "code" => "05790"],
		["id" => 110, "name" => "Tarso", "code" => "05792"],
		["id" => 111, "name" => "Titiribí", "code" => "05809"],
		["id" => 112, "name" => "Toledo", "code" => "05819"],
		["id" => 113, "name" => "Turbo", "code" => "05837"],
		["id" => 114, "name" => "Uramita", "code" => "05842"],
		["id" => 115, "name" => "Urrao", "code" => "05847"],
		["id" => 116, "name" => "Valdivia", "code" => "05854"],
		["id" => 117, "name" => "Valparaíso", "code" => "05856"],
		["id" => 118, "name" => "Vegachí", "code" => "05858"],
		["id" => 119, "name" => "Venecia", "code" => "05861"],
		["id" => 120, "name" => "Vigía Del Fuerte", "code" => "05873"],
		["id" => 121, "name" => "Yalí", "code" => "05885"],
		["id" => 122, "name" => "Yarumal", "code" => "05887"],
		["id" => 123, "name" => "Yolombó", "code" => "05890"],
		["id" => 124, "name" => "Yondó", "code" => "05893"],
		["id" => 125, "name" => "Zaragoza", "code" => "05895"],
		["id" => 126, "name" => "Barranquilla", "code" => "08001"],
		["id" => 127, "name" => "Baranoa", "code" => "08078"],
		["id" => 128, "name" => "Campo De La Cruz", "code" => "08137"],
		["id" => 129, "name" => "Candelaria", "code" => "08141"],
		["id" => 130, "name" => "Galapa", "code" => "08296"],
		["id" => 131, "name" => "Juan De Acosta", "code" => "08372"],
		["id" => 132, "name" => "Luruaco", "code" => "08421"],
		["id" => 133, "name" => "Malambo", "code" => "08433"],
		["id" => 134, "name" => "Manatí", "code" => "08436"],
		["id" => 135, "name" => "Palmar De Varela", "code" => "08520"],
		["id" => 136, "name" => "Piojó", "code" => "08549"],
		["id" => 137, "name" => "Polonuevo", "code" => "08558"],
		["id" => 138, "name" => "Ponedera", "code" => "08560"],
		["id" => 139, "name" => "Puerto Colombia ", "code" => "08573"],
		["id" => 140, "name" => "Repelón", "code" => "08606"],
		["id" => 141, "name" => "Sabanagrande", "code" => "08634"],
		["id" => 142, "name" => "Sabanalarga", "code" => "08638"],
		["id" => 143, "name" => "Santa Lucía ", "code" => "08675"],
		["id" => 144, "name" => "Santo Tomás ", "code" => "08685"],
		["id" => 145, "name" => "Soledad", "code" => "08758"],
		["id" => 146, "name" => "Suan", "code" => "08770"],
		["id" => 147, "name" => "Tubará", "code" => "08832"],
		["id" => 148, "name" => "Usiacurí", "code" => "08849"],
		["id" => 149, "name" => "Bogotá, D.C. ", "code" => "11001"],
		["id" => 150, "name" => "Cartagena De Indias", "code" => "13001"],
		["id" => 151, "name" => "Achí", "code" => "13006"],
		["id" => 152, "name" => "Altos Del Rosario", "code" => "13030"],
		["id" => 153, "name" => "Arenal", "code" => "13042"],
		["id" => 154, "name" => "Arjona", "code" => "13052"],
		["id" => 155, "name" => "Arroyohondo", "code" => "13062"],
		["id" => 156, "name" => "Barranco De Loba", "code" => "13074"],
		["id" => 157, "name" => "Calamar", "code" => "13140"],
		["id" => 158, "name" => "Cantagallo", "code" => "13160"],
		["id" => 159, "name" => "Cicuco", "code" => "13188"],
		["id" => 160, "name" => "Córdoba", "code" => "13212"],
		["id" => 161, "name" => "Clemencia", "code" => "13222"],
		["id" => 162, "name" => "El Carmen De Bolívar", "code" => "13244"],
		["id" => 163, "name" => "El Guamo ", "code" => "13248"],
		["id" => 164, "name" => "El Peñón ", "code" => "13268"],
		["id" => 165, "name" => "Hatillo De Loba", "code" => "13300"],
		["id" => 166, "name" => "Magangué", "code" => "13430"],
		["id" => 167, "name" => "Mahates", "code" => "13433"],
		["id" => 168, "name" => "Margarita", "code" => "13440"],
		["id" => 169, "name" => "María La Baja", "code" => "13442"],
		["id" => 170, "name" => "Montecristo", "code" => "13458"],
		["id" => 171, "name" => "Mompós", "code" => "13468"],
		["id" => 172, "name" => "Morales", "code" => "13473"],
		["id" => 173, "name" => "Norosí", "code" => "13490"],
		["id" => 174, "name" => "Pinillos", "code" => "13549"],
		["id" => 175, "name" => "Regidor", "code" => "13580"],
		["id" => 176, "name" => "Río Viejo ", "code" => "13600"],
		["id" => 177, "name" => "San Cristóbal ", "code" => "13620"],
		["id" => 178, "name" => "San Estanislao ", "code" => "13647"],
		["id" => 179, "name" => "San Fernando ", "code" => "13650"],
		["id" => 180, "name" => "San Jacinto ", "code" => "13654"],
		["id" => 181, "name" => "San Jacinto Del Cauca", "code" => "13655"],
		["id" => 182, "name" => "San Juan Nepomuceno", "code" => "13657"],
		["id" => 183, "name" => "San Martín De Loba", "code" => "13667"],
		["id" => 184, "name" => "San Pablo ", "code" => "13670"],
		["id" => 185, "name" => "Santa Catalina ", "code" => "13673"],
		["id" => 186, "name" => "Santa Rosa ", "code" => "13683"],
		["id" => 187, "name" => "Santa Rosa Del Sur", "code" => "13688"],
		["id" => 188, "name" => "Simití", "code" => "13744"],
		["id" => 189, "name" => "Soplaviento", "code" => "13760"],
		["id" => 190, "name" => "Talaigua Nuevo ", "code" => "13780"],
		["id" => 191, "name" => "Tiquisio", "code" => "13810"],
		["id" => 192, "name" => "Turbaco", "code" => "13836"],
		["id" => 193, "name" => "Turbaná", "code" => "13838"],
		["id" => 194, "name" => "Villanueva", "code" => "13873"],
		["id" => 195, "name" => "Zambrano", "code" => "13894"],
		["id" => 196, "name" => "Tunja", "code" => "15001"],
		["id" => 197, "name" => "Almeida", "code" => "15022"],
		["id" => 198, "name" => "Aquitania", "code" => "15047"],
		["id" => 199, "name" => "Arcabuco", "code" => "15051"],
		["id" => 200, "name" => "Belén", "code" => "15087"],
		["id" => 201, "name" => "Berbeo", "code" => "15090"],
		["id" => 202, "name" => "Betéitiva", "code" => "15092"],
		["id" => 203, "name" => "Boavita", "code" => "15097"],
		["id" => 204, "name" => "Boyacá", "code" => "15104"],
		["id" => 205, "name" => "Briceño", "code" => "15106"],
		["id" => 206, "name" => "Buenavista", "code" => "15109"],
		["id" => 207, "name" => "Busbanzá", "code" => "15114"],
		["id" => 208, "name" => "Caldas", "code" => "15131"],
		["id" => 209, "name" => "Campohermoso", "code" => "15135"],
		["id" => 210, "name" => "Cerinza", "code" => "15162"],
		["id" => 211, "name" => "Chinavita", "code" => "15172"],
		["id" => 212, "name" => "Chiquinquirá", "code" => "15176"],
		["id" => 213, "name" => "Chiscas", "code" => "15180"],
		["id" => 214, "name" => "Chita", "code" => "15183"],
		["id" => 215, "name" => "Chitaraque", "code" => "15185"],
		["id" => 216, "name" => "Chivatá", "code" => "15187"],
		["id" => 217, "name" => "Ciénega", "code" => "15189"],
		["id" => 218, "name" => "Cómbita", "code" => "15204"],
		["id" => 219, "name" => "Coper", "code" => "15212"],
		["id" => 220, "name" => "Corrales", "code" => "15215"],
		["id" => 221, "name" => "Covarachía", "code" => "15218"],
		["id" => 222, "name" => "Cubará", "code" => "15223"],
		["id" => 223, "name" => "Cucaita", "code" => "15224"],
		["id" => 224, "name" => "Cuítiva", "code" => "15226"],
		["id" => 225, "name" => "Chíquiza", "code" => "15232"],
		["id" => 226, "name" => "Chivor", "code" => "15236"],
		["id" => 227, "name" => "Duitama", "code" => "15238"],
		["id" => 228, "name" => "El Cocuy ", "code" => "15244"],
		["id" => 229, "name" => "El Espino ", "code" => "15248"],
		["id" => 230, "name" => "Firavitoba", "code" => "15272"],
		["id" => 231, "name" => "Floresta", "code" => "15276"],
		["id" => 232, "name" => "Gachantivá", "code" => "15293"],
		["id" => 233, "name" => "Gámeza", "code" => "15296"],
		["id" => 234, "name" => "Garagoa", "code" => "15299"],
		["id" => 235, "name" => "Guacamayas", "code" => "15317"],
		["id" => 236, "name" => "Guateque", "code" => "15322"],
		["id" => 237, "name" => "Guayatá", "code" => "15325"],
		["id" => 238, "name" => "Güicán De La Sierra", "code" => "15332"],
		["id" => 239, "name" => "Iza", "code" => "15362"],
		["id" => 240, "name" => "Jenesano", "code" => "15367"],
		["id" => 241, "name" => "Jericó", "code" => "15368"],
		["id" => 242, "name" => "Labranzagrande", "code" => "15377"],
		["id" => 243, "name" => "La Capilla ", "code" => "15380"],
		["id" => 244, "name" => "La Victoria ", "code" => "15401"],
		["id" => 245, "name" => "La Uvita ", "code" => "15403"],
		["id" => 246, "name" => "Villa De Leyva", "code" => "15407"],
		["id" => 247, "name" => "Macanal", "code" => "15425"],
		["id" => 248, "name" => "Maripí", "code" => "15442"],
		["id" => 249, "name" => "Miraflores", "code" => "15455"],
		["id" => 250, "name" => "Mongua", "code" => "15464"],
		["id" => 251, "name" => "Monguí", "code" => "15466"],
		["id" => 252, "name" => "Moniquirá", "code" => "15469"],
		["id" => 253, "name" => "Motavita", "code" => "15476"],
		["id" => 254, "name" => "Muzo", "code" => "15480"],
		["id" => 255, "name" => "Nobsa", "code" => "15491"],
		["id" => 256, "name" => "Nuevo Colón ", "code" => "15494"],
		["id" => 257, "name" => "Oicatá", "code" => "15500"],
		["id" => 258, "name" => "Otanche", "code" => "15507"],
		["id" => 259, "name" => "Pachavita", "code" => "15511"],
		["id" => 260, "name" => "Páez", "code" => "15514"],
		["id" => 261, "name" => "Paipa", "code" => "15516"],
		["id" => 262, "name" => "Pajarito", "code" => "15518"],
		["id" => 263, "name" => "Panqueba", "code" => "15522"],
		["id" => 264, "name" => "Pauna", "code" => "15531"],
		["id" => 265, "name" => "Paya", "code" => "15533"],
		["id" => 266, "name" => "Paz De Río", "code" => "15537"],
		["id" => 267, "name" => "Pesca", "code" => "15542"],
		["id" => 268, "name" => "Pisba", "code" => "15550"],
		["id" => 269, "name" => "Puerto Boyacá ", "code" => "15572"],
		["id" => 270, "name" => "Quípama", "code" => "15580"],
		["id" => 271, "name" => "Ramiriquí", "code" => "15599"],
		["id" => 272, "name" => "Ráquira", "code" => "15600"],
		["id" => 273, "name" => "Rondón", "code" => "15621"],
		["id" => 274, "name" => "Saboyá", "code" => "15632"],
		["id" => 275, "name" => "Sáchica", "code" => "15638"],
		["id" => 276, "name" => "Samacá", "code" => "15646"],
		["id" => 277, "name" => "San Eduardo ", "code" => "15660"],
		["id" => 278, "name" => "San José De Pare", "code" => "15664"],
		["id" => 279, "name" => "San Luis De Gaceno", "code" => "15667"],
		["id" => 280, "name" => "San Mateo ", "code" => "15673"],
		["id" => 281, "name" => "San Miguel De Sema", "code" => "15676"],
		["id" => 282, "name" => "San Pablo De Borbur", "code" => "15681"],
		["id" => 283, "name" => "Santana", "code" => "15686"],
		["id" => 284, "name" => "Santa María ", "code" => "15690"],
		["id" => 285, "name" => "Santa Rosa De Viterbo", "code" => "15693"],
		["id" => 286, "name" => "Santa Sofía ", "code" => "15696"],
		["id" => 287, "name" => "Sativanorte", "code" => "15720"],
		["id" => 288, "name" => "Sativasur", "code" => "15723"],
		["id" => 289, "name" => "Siachoque", "code" => "15740"],
		["id" => 290, "name" => "Soatá", "code" => "15753"],
		["id" => 291, "name" => "Socotá", "code" => "15755"],
		["id" => 292, "name" => "Socha", "code" => "15757"],
		["id" => 293, "name" => "Sogamoso", "code" => "15759"],
		["id" => 294, "name" => "Somondoco", "code" => "15761"],
		["id" => 295, "name" => "Sora", "code" => "15762"],
		["id" => 296, "name" => "Sotaquirá", "code" => "15763"],
		["id" => 297, "name" => "Soracá", "code" => "15764"],
		["id" => 298, "name" => "Susacón", "code" => "15774"],
		["id" => 299, "name" => "Sutamarchán", "code" => "15776"],
		["id" => 300, "name" => "Sutatenza", "code" => "15778"],
		["id" => 301, "name" => "Tasco", "code" => "15790"],
		["id" => 302, "name" => "Tenza", "code" => "15798"],
		["id" => 303, "name" => "Tibaná", "code" => "15804"],
		["id" => 304, "name" => "Tibasosa", "code" => "15806"],
		["id" => 305, "name" => "Tinjacá", "code" => "15808"],
		["id" => 306, "name" => "Tipacoque", "code" => "15810"],
		["id" => 307, "name" => "Toca", "code" => "15814"],
		["id" => 308, "name" => "Togüí", "code" => "15816"],
		["id" => 309, "name" => "Tópaga", "code" => "15820"],
		["id" => 310, "name" => "Tota", "code" => "15822"],
		["id" => 311, "name" => "Tununguá", "code" => "15832"],
		["id" => 312, "name" => "Turmequé", "code" => "15835"],
		["id" => 313, "name" => "Tuta", "code" => "15837"],
		["id" => 314, "name" => "Tutazá", "code" => "15839"],
		["id" => 315, "name" => "Úmbita", "code" => "15842"],
		["id" => 316, "name" => "Ventaquemada", "code" => "15861"],
		["id" => 317, "name" => "Viracachá", "code" => "15879"],
		["id" => 318, "name" => "Zetaquira", "code" => "15897"],
		["id" => 319, "name" => "Manizales", "code" => "17001"],
		["id" => 320, "name" => "Aguadas", "code" => "17013"],
		["id" => 321, "name" => "Anserma", "code" => "17042"],
		["id" => 322, "name" => "Aranzazu", "code" => "17050"],
		["id" => 323, "name" => "Belalcázar", "code" => "17088"],
		["id" => 324, "name" => "Chinchiná", "code" => "17174"],
		["id" => 325, "name" => "Filadelfia", "code" => "17272"],
		["id" => 326, "name" => "La Dorada ", "code" => "17380"],
		["id" => 327, "name" => "La Merced ", "code" => "17388"],
		["id" => 328, "name" => "Manzanares", "code" => "17433"],
		["id" => 329, "name" => "Marmato", "code" => "17442"],
		["id" => 330, "name" => "Marquetalia", "code" => "17444"],
		["id" => 331, "name" => "Marulanda", "code" => "17446"],
		["id" => 332, "name" => "Neira", "code" => "17486"],
		["id" => 333, "name" => "Norcasia", "code" => "17495"],
		["id" => 334, "name" => "Pácora", "code" => "17513"],
		["id" => 335, "name" => "Palestina", "code" => "17524"],
		["id" => 336, "name" => "Pensilvania", "code" => "17541"],
		["id" => 337, "name" => "Riosucio", "code" => "17614"],
		["id" => 338, "name" => "Risaralda", "code" => "17616"],
		["id" => 339, "name" => "Salamina", "code" => "17653"],
		["id" => 340, "name" => "Samaná", "code" => "17662"],
		["id" => 341, "name" => "San José ", "code" => "17665"],
		["id" => 342, "name" => "Supía", "code" => "17777"],
		["id" => 343, "name" => "Victoria", "code" => "17867"],
		["id" => 344, "name" => "Villamaría", "code" => "17873"],
		["id" => 345, "name" => "Viterbo", "code" => "17877"],
		["id" => 346, "name" => "Florencia", "code" => "18001"],
		["id" => 347, "name" => "Albania", "code" => "18029"],
		["id" => 348, "name" => "Belén De Los Andaquíes", "code" => "18094"],
		["id" => 349, "name" => "Cartagena Del Chairá", "code" => "18150"],
		["id" => 350, "name" => "Curillo", "code" => "18205"],
		["id" => 351, "name" => "El Doncello ", "code" => "18247"],
		["id" => 352, "name" => "El Paujíl ", "code" => "18256"],
		["id" => 353, "name" => "La Montañita ", "code" => "18410"],
		["id" => 354, "name" => "Milán", "code" => "18460"],
		["id" => 355, "name" => "Morelia", "code" => "18479"],
		["id" => 356, "name" => "Puerto Rico ", "code" => "18592"],
		["id" => 357, "name" => "San José Del Fragua", "code" => "18610"],
		["id" => 358, "name" => "San Vicente Del Caguán", "code" => "18753"],
		["id" => 359, "name" => "Solano", "code" => "18756"],
		["id" => 360, "name" => "Solita", "code" => "18785"],
		["id" => 361, "name" => "Valparaíso", "code" => "18860"],
		["id" => 362, "name" => "Popayán", "code" => "19001"],
		["id" => 363, "name" => "Almaguer", "code" => "19022"],
		["id" => 364, "name" => "Argelia", "code" => "19050"],
		["id" => 365, "name" => "Balboa", "code" => "19075"],
		["id" => 366, "name" => "Bolívar", "code" => "19100"],
		["id" => 367, "name" => "Buenos Aires ", "code" => "19110"],
		["id" => 368, "name" => "Cajibío", "code" => "19130"],
		["id" => 369, "name" => "Caldono", "code" => "19137"],
		["id" => 370, "name" => "Caloto", "code" => "19142"],
		["id" => 371, "name" => "Corinto", "code" => "19212"],
		["id" => 372, "name" => "El Tambo ", "code" => "19256"],
		["id" => 373, "name" => "Florencia", "code" => "19290"],
		["id" => 374, "name" => "Guachené", "code" => "19300"],
		["id" => 375, "name" => "Guapí", "code" => "19318"],
		["id" => 376, "name" => "Inzá", "code" => "19355"],
		["id" => 377, "name" => "Jambaló", "code" => "19364"],
		["id" => 378, "name" => "La Sierra ", "code" => "19392"],
		["id" => 379, "name" => "La Vega ", "code" => "19397"],
		["id" => 380, "name" => "López De Micay", "code" => "19418"],
		["id" => 381, "name" => "Mercaderes", "code" => "19450"],
		["id" => 382, "name" => "Miranda", "code" => "19455"],
		["id" => 383, "name" => "Morales", "code" => "19473"],
		["id" => 384, "name" => "Padilla", "code" => "19513"],
		["id" => 385, "name" => "Páez", "code" => "19517"],
		["id" => 386, "name" => "Patía", "code" => "19532"],
		["id" => 387, "name" => "Piamonte", "code" => "19533"],
		["id" => 388, "name" => "Piendamó - Tunía", "code" => "19548"],
		["id" => 389, "name" => "Puerto Tejada ", "code" => "19573"],
		["id" => 390, "name" => "Puracé", "code" => "19585"],
		["id" => 391, "name" => "Rosas", "code" => "19622"],
		["id" => 392, "name" => "San Sebastián ", "code" => "19693"],
		["id" => 393, "name" => "Santander De Quilichao", "code" => "19698"],
		["id" => 394, "name" => "Santa Rosa ", "code" => "19701"],
		["id" => 395, "name" => "Silvia", "code" => "19743"],
		["id" => 396, "name" => "Sotara", "code" => "19760"],
		["id" => 397, "name" => "Suárez", "code" => "19780"],
		["id" => 398, "name" => "Sucre", "code" => "19785"],
		["id" => 399, "name" => "Timbío", "code" => "19807"],
		["id" => 400, "name" => "Timbiquí", "code" => "19809"],
		["id" => 401, "name" => "Toribío", "code" => "19821"],
		["id" => 402, "name" => "Totoró", "code" => "19824"],
		["id" => 403, "name" => "Villa Rica ", "code" => "19845"],
		["id" => 404, "name" => "Valledupar", "code" => "20001"],
		["id" => 405, "name" => "Aguachica", "code" => "20011"],
		["id" => 406, "name" => "Agustín Codazzi ", "code" => "20013"],
		["id" => 407, "name" => "Astrea", "code" => "20032"],
		["id" => 408, "name" => "Becerril", "code" => "20045"],
		["id" => 409, "name" => "Bosconia", "code" => "20060"],
		["id" => 410, "name" => "Chimichagua", "code" => "20175"],
		["id" => 411, "name" => "Chiriguaná", "code" => "20178"],
		["id" => 412, "name" => "Curumaní", "code" => "20228"],
		["id" => 413, "name" => "El Copey ", "code" => "20238"],
		["id" => 414, "name" => "El Paso ", "code" => "20250"],
		["id" => 415, "name" => "Gamarra", "code" => "20295"],
		["id" => 416, "name" => "González", "code" => "20310"],
		["id" => 417, "name" => "La Gloria ", "code" => "20383"],
		["id" => 418, "name" => "La Jagua De Ibirico", "code" => "20400"],
		["id" => 419, "name" => "Manaure Balcón Del Cesar", "code" => "20443"],
		["id" => 420, "name" => "Pailitas", "code" => "20517"],
		["id" => 421, "name" => "Pelaya", "code" => "20550"],
		["id" => 422, "name" => "Pueblo Bello ", "code" => "20570"],
		["id" => 423, "name" => "Río De Oro", "code" => "20614"],
		["id" => 424, "name" => "La Paz ", "code" => "20621"],
		["id" => 425, "name" => "San Alberto ", "code" => "20710"],
		["id" => 426, "name" => "San Diego ", "code" => "20750"],
		["id" => 427, "name" => "San Martín ", "code" => "20770"],
		["id" => 428, "name" => "Tamalameque", "code" => "20787"],
		["id" => 429, "name" => "Montería", "code" => "23001"],
		["id" => 430, "name" => "Ayapel", "code" => "23068"],
		["id" => 431, "name" => "Buenavista", "code" => "23079"],
		["id" => 432, "name" => "Canalete", "code" => "23090"],
		["id" => 433, "name" => "Cereté", "code" => "23162"],
		["id" => 434, "name" => "Chimá", "code" => "23168"],
		["id" => 435, "name" => "Chinú", "code" => "23182"],
		["id" => 436, "name" => "Ciénaga De Oro", "code" => "23189"],
		["id" => 437, "name" => "Cotorra", "code" => "23300"],
		["id" => 438, "name" => "La Apartada ", "code" => "23350"],
		["id" => 439, "name" => "Lorica", "code" => "23417"],
		["id" => 440, "name" => "Los Córdobas ", "code" => "23419"],
		["id" => 441, "name" => "Momil", "code" => "23464"],
		["id" => 442, "name" => "Montelíbano", "code" => "23466"],
		["id" => 443, "name" => "Moñitos", "code" => "23500"],
		["id" => 444, "name" => "Planeta Rica ", "code" => "23555"],
		["id" => 445, "name" => "Pueblo Nuevo ", "code" => "23570"],
		["id" => 446, "name" => "Puerto Escondido ", "code" => "23574"],
		["id" => 447, "name" => "Puerto Libertador ", "code" => "23580"],
		["id" => 448, "name" => "Purísima De La Concepción", "code" => "23586"],
		["id" => 449, "name" => "Sahagún", "code" => "23660"],
		["id" => 450, "name" => "San Andrés De Sotavento", "code" => "23670"],
		["id" => 451, "name" => "San Antero ", "code" => "23672"],
		["id" => 452, "name" => "San Bernardo Del Viento", "code" => "23675"],
		["id" => 453, "name" => "San Carlos ", "code" => "23678"],
		["id" => 454, "name" => "San José De Uré", "code" => "23682"],
		["id" => 455, "name" => "San Pelayo ", "code" => "23686"],
		["id" => 456, "name" => "Tierralta", "code" => "23807"],
		["id" => 457, "name" => "Tuchín", "code" => "23815"],
		["id" => 458, "name" => "Valencia", "code" => "23855"],
		["id" => 459, "name" => "Agua De Dios", "code" => "25001"],
		["id" => 460, "name" => "Albán", "code" => "25019"],
		["id" => 461, "name" => "Anapoima", "code" => "25035"],
		["id" => 462, "name" => "Anolaima", "code" => "25040"],
		["id" => 463, "name" => "Arbeláez", "code" => "25053"],
		["id" => 464, "name" => "Beltrán", "code" => "25086"],
		["id" => 465, "name" => "Bituima", "code" => "25095"],
		["id" => 466, "name" => "Bojacá", "code" => "25099"],
		["id" => 467, "name" => "Cabrera", "code" => "25120"],
		["id" => 468, "name" => "Cachipay", "code" => "25123"],
		["id" => 469, "name" => "Cajicá", "code" => "25126"],
		["id" => 470, "name" => "Caparrapí", "code" => "25148"],
		["id" => 471, "name" => "Cáqueza", "code" => "25151"],
		["id" => 472, "name" => "Carmen De Carupa", "code" => "25154"],
		["id" => 473, "name" => "Chaguaní", "code" => "25168"],
		["id" => 474, "name" => "Chía", "code" => "25175"],
		["id" => 475, "name" => "Chipaque", "code" => "25178"],
		["id" => 476, "name" => "Choachí", "code" => "25181"],
		["id" => 477, "name" => "Chocontá", "code" => "25183"],
		["id" => 478, "name" => "Cogua", "code" => "25200"],
		["id" => 479, "name" => "Cota", "code" => "25214"],
		["id" => 480, "name" => "Cucunubá", "code" => "25224"],
		["id" => 481, "name" => "El Colegio ", "code" => "25245"],
		["id" => 482, "name" => "El Peñón ", "code" => "25258"],
		["id" => 483, "name" => "El Rosal ", "code" => "25260"],
		["id" => 484, "name" => "Facatativá", "code" => "25269"],
		["id" => 485, "name" => "Fómeque", "code" => "25279"],
		["id" => 486, "name" => "Fosca", "code" => "25281"],
		["id" => 487, "name" => "Funza", "code" => "25286"],
		["id" => 488, "name" => "Fúquene", "code" => "25288"],
		["id" => 489, "name" => "Fusagasugá", "code" => "25290"],
		["id" => 490, "name" => "Gachalá", "code" => "25293"],
		["id" => 491, "name" => "Gachancipá", "code" => "25295"],
		["id" => 492, "name" => "Gachetá", "code" => "25297"],
		["id" => 493, "name" => "Gama", "code" => "25299"],
		["id" => 494, "name" => "Girardot", "code" => "25307"],
		["id" => 495, "name" => "Granada", "code" => "25312"],
		["id" => 496, "name" => "Guachetá", "code" => "25317"],
		["id" => 497, "name" => "Guaduas", "code" => "25320"],
		["id" => 498, "name" => "Guasca", "code" => "25322"],
		["id" => 499, "name" => "Guataquí", "code" => "25324"],
		["id" => 500, "name" => "Guatavita", "code" => "25326"],
		["id" => 501, "name" => "Guayabal De Síquima", "code" => "25328"],
		["id" => 502, "name" => "Guayabetal", "code" => "25335"],
		["id" => 503, "name" => "Gutiérrez", "code" => "25339"],
		["id" => 504, "name" => "Jerusalén", "code" => "25368"],
		["id" => 505, "name" => "Junín", "code" => "25372"],
		["id" => 506, "name" => "La Calera ", "code" => "25377"],
		["id" => 507, "name" => "La Mesa ", "code" => "25386"],
		["id" => 508, "name" => "La Palma ", "code" => "25394"],
		["id" => 509, "name" => "La Peña ", "code" => "25398"],
		["id" => 510, "name" => "La Vega ", "code" => "25402"],
		["id" => 511, "name" => "Lenguazaque", "code" => "25407"],
		["id" => 512, "name" => "Machetá", "code" => "25426"],
		["id" => 513, "name" => "Madrid", "code" => "25430"],
		["id" => 514, "name" => "Manta", "code" => "25436"],
		["id" => 515, "name" => "Medina", "code" => "25438"],
		["id" => 516, "name" => "Mosquera", "code" => "25473"],
		["id" => 517, "name" => "Nariño", "code" => "25483"],
		["id" => 518, "name" => "Nemocón", "code" => "25486"],
		["id" => 519, "name" => "Nilo", "code" => "25488"],
		["id" => 520, "name" => "Nimaima", "code" => "25489"],
		["id" => 521, "name" => "Nocaima", "code" => "25491"],
		["id" => 522, "name" => "Venecia", "code" => "25506"],
		["id" => 523, "name" => "Pacho", "code" => "25513"],
		["id" => 524, "name" => "Paime", "code" => "25518"],
		["id" => 525, "name" => "Pandi", "code" => "25524"],
		["id" => 526, "name" => "Paratebueno", "code" => "25530"],
		["id" => 527, "name" => "Pasca", "code" => "25535"],
		["id" => 528, "name" => "Puerto Salgar ", "code" => "25572"],
		["id" => 529, "name" => "Pulí", "code" => "25580"],
		["id" => 530, "name" => "Quebradanegra", "code" => "25592"],
		["id" => 531, "name" => "Quetame", "code" => "25594"],
		["id" => 532, "name" => "Quipile", "code" => "25596"],
		["id" => 533, "name" => "Apulo", "code" => "25599"],
		["id" => 534, "name" => "Ricaurte", "code" => "25612"],
		[
			"id" => 535,
			"name" => "San Antonio Del Tequendama",
			"code" => "25645",
		],
		["id" => 536, "name" => "San Bernardo ", "code" => "25649"],
		["id" => 537, "name" => "San Cayetano ", "code" => "25653"],
		["id" => 538, "name" => "San Francisco ", "code" => "25658"],
		["id" => 539, "name" => "San Juan De Rioseco", "code" => "25662"],
		["id" => 540, "name" => "Sasaima", "code" => "25718"],
		["id" => 541, "name" => "Sesquilé", "code" => "25736"],
		["id" => 542, "name" => "Sibaté", "code" => "25740"],
		["id" => 543, "name" => "Silvania", "code" => "25743"],
		["id" => 544, "name" => "Simijaca", "code" => "25745"],
		["id" => 545, "name" => "Soacha", "code" => "25754"],
		["id" => 546, "name" => "Sopó", "code" => "25758"],
		["id" => 547, "name" => "Subachoque", "code" => "25769"],
		["id" => 548, "name" => "Suesca", "code" => "25772"],
		["id" => 549, "name" => "Supatá", "code" => "25777"],
		["id" => 550, "name" => "Susa", "code" => "25779"],
		["id" => 551, "name" => "Sutatausa", "code" => "25781"],
		["id" => 552, "name" => "Tabio", "code" => "25785"],
		["id" => 553, "name" => "Tausa", "code" => "25793"],
		["id" => 554, "name" => "Tena", "code" => "25797"],
		["id" => 555, "name" => "Tenjo", "code" => "25799"],
		["id" => 556, "name" => "Tibacuy", "code" => "25805"],
		["id" => 557, "name" => "Tibirita", "code" => "25807"],
		["id" => 558, "name" => "Tocaima", "code" => "25815"],
		["id" => 559, "name" => "Tocancipá", "code" => "25817"],
		["id" => 560, "name" => "Topaipí", "code" => "25823"],
		["id" => 561, "name" => "Ubalá", "code" => "25839"],
		["id" => 562, "name" => "Ubaque", "code" => "25841"],
		[
			"id" => 563,
			"name" => "Villa De San Diego De Ubaté",
			"code" => "25843",
		],
		["id" => 564, "name" => "Une", "code" => "25845"],
		["id" => 565, "name" => "Útica", "code" => "25851"],
		["id" => 566, "name" => "Vergara", "code" => "25862"],
		["id" => 567, "name" => "Vianí", "code" => "25867"],
		["id" => 568, "name" => "Villagómez", "code" => "25871"],
		["id" => 569, "name" => "Villapinzón", "code" => "25873"],
		["id" => 570, "name" => "Villeta", "code" => "25875"],
		["id" => 571, "name" => "Viotá", "code" => "25878"],
		["id" => 572, "name" => "Yacopí", "code" => "25885"],
		["id" => 573, "name" => "Zipacón", "code" => "25898"],
		["id" => 574, "name" => "Zipaquirá", "code" => "25899"],
		["id" => 575, "name" => "Quibdó", "code" => "27001"],
		["id" => 576, "name" => "Acandí", "code" => "27006"],
		["id" => 577, "name" => "Alto Baudó ", "code" => "27025"],
		["id" => 578, "name" => "Atrato", "code" => "27050"],
		["id" => 579, "name" => "Bagadó", "code" => "27073"],
		["id" => 580, "name" => "Bahía Solano ", "code" => "27075"],
		["id" => 581, "name" => "Bajo Baudó ", "code" => "27077"],
		["id" => 582, "name" => "Bojayá", "code" => "27099"],
		["id" => 583, "name" => "El Cantón Del San Pablo ", "code" => "27135"],
		["id" => 584, "name" => "Carmen Del Darién", "code" => "27150"],
		["id" => 585, "name" => "Cértegui", "code" => "27160"],
		["id" => 586, "name" => "Condoto", "code" => "27205"],
		["id" => 587, "name" => "El Carmen De Atrato", "code" => "27245"],
		["id" => 588, "name" => "El Litoral Del San Juan ", "code" => "27250"],
		["id" => 589, "name" => "Istmina", "code" => "27361"],
		["id" => 590, "name" => "Juradó", "code" => "27372"],
		["id" => 591, "name" => "Lloró", "code" => "27413"],
		["id" => 592, "name" => "Medio Atrato ", "code" => "27425"],
		["id" => 593, "name" => "Medio Baudó ", "code" => "27430"],
		["id" => 594, "name" => "Medio San Juan", "code" => "27450"],
		["id" => 595, "name" => "Nóvita", "code" => "27491"],
		["id" => 596, "name" => "Nuquí", "code" => "27495"],
		["id" => 597, "name" => "Río Iró ", "code" => "27580"],
		["id" => 598, "name" => "Río Quito ", "code" => "27600"],
		["id" => 599, "name" => "Riosucio", "code" => "27615"],
		["id" => 600, "name" => "San José Del Palmar", "code" => "27660"],
		["id" => 601, "name" => "Sipí", "code" => "27745"],
		["id" => 602, "name" => "Tadó", "code" => "27787"],
		["id" => 603, "name" => "Unguía", "code" => "27800"],
		["id" => 604, "name" => "Unión Panamericana ", "code" => "27810"],
		["id" => 605, "name" => "Neiva", "code" => "41001"],
		["id" => 606, "name" => "Acevedo", "code" => "41006"],
		["id" => 607, "name" => "Agrado", "code" => "41013"],
		["id" => 608, "name" => "Aipe", "code" => "41016"],
		["id" => 609, "name" => "Algeciras", "code" => "41020"],
		["id" => 610, "name" => "Altamira", "code" => "41026"],
		["id" => 611, "name" => "Baraya", "code" => "41078"],
		["id" => 612, "name" => "Campoalegre", "code" => "41132"],
		["id" => 613, "name" => "Colombia", "code" => "41206"],
		["id" => 614, "name" => "Elías", "code" => "41244"],
		["id" => 615, "name" => "Garzón", "code" => "41298"],
		["id" => 616, "name" => "Gigante", "code" => "41306"],
		["id" => 617, "name" => "Guadalupe", "code" => "41319"],
		["id" => 618, "name" => "Hobo", "code" => "41349"],
		["id" => 619, "name" => "Íquira", "code" => "41357"],
		["id" => 620, "name" => "Isnos", "code" => "41359"],
		["id" => 621, "name" => "La Argentina ", "code" => "41378"],
		["id" => 622, "name" => "La Plata ", "code" => "41396"],
		["id" => 623, "name" => "Nátaga", "code" => "41483"],
		["id" => 624, "name" => "Oporapa", "code" => "41503"],
		["id" => 625, "name" => "Paicol", "code" => "41518"],
		["id" => 626, "name" => "Palermo", "code" => "41524"],
		["id" => 627, "name" => "Palestina", "code" => "41530"],
		["id" => 628, "name" => "Pital", "code" => "41548"],
		["id" => 629, "name" => "Pitalito", "code" => "41551"],
		["id" => 630, "name" => "Rivera", "code" => "41615"],
		["id" => 631, "name" => "Saladoblanco", "code" => "41660"],
		["id" => 632, "name" => "San Agustín ", "code" => "41668"],
		["id" => 633, "name" => "Santa María ", "code" => "41676"],
		["id" => 634, "name" => "Suaza", "code" => "41770"],
		["id" => 635, "name" => "Tarqui", "code" => "41791"],
		["id" => 636, "name" => "Tesalia", "code" => "41797"],
		["id" => 637, "name" => "Tello", "code" => "41799"],
		["id" => 638, "name" => "Teruel", "code" => "41801"],
		["id" => 639, "name" => "Timaná", "code" => "41807"],
		["id" => 640, "name" => "Villavieja", "code" => "41872"],
		["id" => 641, "name" => "Yaguará", "code" => "41885"],
		["id" => 642, "name" => "Riohacha", "code" => "44001"],
		["id" => 643, "name" => "Albania", "code" => "44035"],
		["id" => 644, "name" => "Barrancas", "code" => "44078"],
		["id" => 645, "name" => "Dibulla", "code" => "44090"],
		["id" => 646, "name" => "Distracción", "code" => "44098"],
		["id" => 647, "name" => "El Molino ", "code" => "44110"],
		["id" => 648, "name" => "Fonseca", "code" => "44279"],
		["id" => 649, "name" => "Hatonuevo", "code" => "44378"],
		["id" => 650, "name" => "La Jagua Del Pilar", "code" => "44420"],
		["id" => 651, "name" => "Maicao", "code" => "44430"],
		["id" => 652, "name" => "Manaure", "code" => "44560"],
		["id" => 653, "name" => "San Juan Del Cesar", "code" => "44650"],
		["id" => 654, "name" => "Uribia", "code" => "44847"],
		["id" => 655, "name" => "Urumita", "code" => "44855"],
		["id" => 656, "name" => "Villanueva", "code" => "44874"],
		["id" => 657, "name" => "Santa Marta ", "code" => "47001"],
		["id" => 658, "name" => "Algarrobo", "code" => "47030"],
		["id" => 659, "name" => "Aracataca", "code" => "47053"],
		["id" => 660, "name" => "Ariguaní", "code" => "47058"],
		["id" => 661, "name" => "Cerro De San Antonio", "code" => "47161"],
		["id" => 662, "name" => "Chivolo", "code" => "47170"],
		["id" => 663, "name" => "Ciénaga", "code" => "47189"],
		["id" => 664, "name" => "Concordia", "code" => "47205"],
		["id" => 665, "name" => "El Banco ", "code" => "47245"],
		["id" => 666, "name" => "El Piñón ", "code" => "47258"],
		["id" => 667, "name" => "El Retén ", "code" => "47268"],
		["id" => 668, "name" => "Fundación", "code" => "47288"],
		["id" => 669, "name" => "Guamal", "code" => "47318"],
		["id" => 670, "name" => "Nueva Granada ", "code" => "47460"],
		["id" => 671, "name" => "Pedraza", "code" => "47541"],
		["id" => 672, "name" => "Pijiño Del Carmen", "code" => "47545"],
		["id" => 673, "name" => "Pivijay", "code" => "47551"],
		["id" => 674, "name" => "Plato", "code" => "47555"],
		["id" => 675, "name" => "Puebloviejo", "code" => "47570"],
		["id" => 676, "name" => "Remolino", "code" => "47605"],
		["id" => 677, "name" => "Sabanas De San Ángel", "code" => "47660"],
		["id" => 678, "name" => "Salamina", "code" => "47675"],
		[
			"id" => 679,
			"name" => "San Sebastián De Buenavista",
			"code" => "47692",
		],
		["id" => 680, "name" => "San Zenón ", "code" => "47703"],
		["id" => 681, "name" => "Santa Ana ", "code" => "47707"],
		["id" => 682, "name" => "Santa Bárbara De Pinto", "code" => "47720"],
		["id" => 683, "name" => "Sitionuevo", "code" => "47745"],
		["id" => 684, "name" => "Tenerife", "code" => "47798"],
		["id" => 685, "name" => "Zapayán", "code" => "47960"],
		["id" => 686, "name" => "Zona Bananera ", "code" => "47980"],
		["id" => 687, "name" => "Villavicencio", "code" => "50001"],
		["id" => 688, "name" => "Acacías", "code" => "50006"],
		["id" => 689, "name" => "Barranca De Upía", "code" => "50110"],
		["id" => 690, "name" => "Cabuyaro", "code" => "50124"],
		["id" => 691, "name" => "Castilla La Nueva", "code" => "50150"],
		["id" => 692, "name" => "Cubarral", "code" => "50223"],
		["id" => 693, "name" => "Cumaral", "code" => "50226"],
		["id" => 694, "name" => "El Calvario ", "code" => "50245"],
		["id" => 695, "name" => "El Castillo ", "code" => "50251"],
		["id" => 696, "name" => "El Dorado ", "code" => "50270"],
		["id" => 697, "name" => "Fuente De Oro", "code" => "50287"],
		["id" => 698, "name" => "Granada", "code" => "50313"],
		["id" => 699, "name" => "Guamal", "code" => "50318"],
		["id" => 700, "name" => "Mapiripán", "code" => "50325"],
		["id" => 701, "name" => "Mesetas", "code" => "50330"],
		["id" => 702, "name" => "La Macarena ", "code" => "50350"],
		["id" => 703, "name" => "Uribe", "code" => "50370"],
		["id" => 704, "name" => "Lejanías", "code" => "50400"],
		["id" => 705, "name" => "Puerto Concordia ", "code" => "50450"],
		["id" => 706, "name" => "Puerto Gaitán ", "code" => "50568"],
		["id" => 707, "name" => "Puerto López ", "code" => "50573"],
		["id" => 708, "name" => "Puerto Lleras ", "code" => "50577"],
		["id" => 709, "name" => "Puerto Rico ", "code" => "50590"],
		["id" => 710, "name" => "Restrepo", "code" => "50606"],
		["id" => 711, "name" => "San Carlos De Guaroa", "code" => "50680"],
		["id" => 712, "name" => "San Juan De Arama", "code" => "50683"],
		["id" => 713, "name" => "San Juanito ", "code" => "50686"],
		["id" => 714, "name" => "San Martín ", "code" => "50689"],
		["id" => 715, "name" => "Vistahermosa", "code" => "50711"],
		["id" => 716, "name" => "Pasto", "code" => "52001"],
		["id" => 717, "name" => "Albán", "code" => "52019"],
		["id" => 718, "name" => "Aldana", "code" => "52022"],
		["id" => 719, "name" => "Ancuyá", "code" => "52036"],
		["id" => 720, "name" => "Arboleda", "code" => "52051"],
		["id" => 721, "name" => "Barbacoas", "code" => "52079"],
		["id" => 722, "name" => "Belén", "code" => "52083"],
		["id" => 723, "name" => "Buesaco", "code" => "52110"],
		["id" => 724, "name" => "Colón", "code" => "52203"],
		["id" => 725, "name" => "Consacá", "code" => "52207"],
		["id" => 726, "name" => "Contadero", "code" => "52210"],
		["id" => 727, "name" => "Córdoba", "code" => "52215"],
		["id" => 728, "name" => "Cuaspúd", "code" => "52224"],
		["id" => 729, "name" => "Cumbal", "code" => "52227"],
		["id" => 730, "name" => "Cumbitara", "code" => "52233"],
		["id" => 731, "name" => "Chachagüí", "code" => "52240"],
		["id" => 732, "name" => "El Charco ", "code" => "52250"],
		["id" => 733, "name" => "El Peñol ", "code" => "52254"],
		["id" => 734, "name" => "El Rosario ", "code" => "52256"],
		["id" => 735, "name" => "El Tablón De Gómez", "code" => "52258"],
		["id" => 736, "name" => "El Tambo ", "code" => "52260"],
		["id" => 737, "name" => "Funes", "code" => "52287"],
		["id" => 738, "name" => "Guachucal", "code" => "52317"],
		["id" => 739, "name" => "Guaitarilla", "code" => "52320"],
		["id" => 740, "name" => "Gualmatán", "code" => "52323"],
		["id" => 741, "name" => "Iles", "code" => "52352"],
		["id" => 742, "name" => "Imués", "code" => "52354"],
		["id" => 743, "name" => "Ipiales", "code" => "52356"],
		["id" => 744, "name" => "La Cruz ", "code" => "52378"],
		["id" => 745, "name" => "La Florida ", "code" => "52381"],
		["id" => 746, "name" => "La Llanada ", "code" => "52385"],
		["id" => 747, "name" => "La Tola ", "code" => "52390"],
		["id" => 748, "name" => "La Unión ", "code" => "52399"],
		["id" => 749, "name" => "Leiva", "code" => "52405"],
		["id" => 750, "name" => "Linares", "code" => "52411"],
		["id" => 751, "name" => "Los Andes ", "code" => "52418"],
		["id" => 752, "name" => "Magüí", "code" => "52427"],
		["id" => 753, "name" => "Mallama", "code" => "52435"],
		["id" => 754, "name" => "Mosquera", "code" => "52473"],
		["id" => 755, "name" => "Nariño", "code" => "52480"],
		["id" => 756, "name" => "Olaya Herrera ", "code" => "52490"],
		["id" => 757, "name" => "Ospina", "code" => "52506"],
		["id" => 758, "name" => "Francisco Pizarro ", "code" => "52520"],
		["id" => 759, "name" => "Policarpa", "code" => "52540"],
		["id" => 760, "name" => "Potosí", "code" => "52560"],
		["id" => 761, "name" => "Providencia", "code" => "52565"],
		["id" => 762, "name" => "Puerres", "code" => "52573"],
		["id" => 763, "name" => "Pupiales", "code" => "52585"],
		["id" => 764, "name" => "Ricaurte", "code" => "52612"],
		["id" => 765, "name" => "Roberto Payán ", "code" => "52621"],
		["id" => 766, "name" => "Samaniego", "code" => "52678"],
		["id" => 767, "name" => "Sandoná", "code" => "52683"],
		["id" => 768, "name" => "San Bernardo ", "code" => "52685"],
		["id" => 769, "name" => "San Lorenzo ", "code" => "52687"],
		["id" => 770, "name" => "San Pablo ", "code" => "52693"],
		["id" => 771, "name" => "San Pedro De Cartago", "code" => "52694"],
		["id" => 772, "name" => "Santa Bárbara ", "code" => "52696"],
		["id" => 773, "name" => "Santacruz", "code" => "52699"],
		["id" => 774, "name" => "Sapuyes", "code" => "52720"],
		["id" => 775, "name" => "Taminango", "code" => "52786"],
		["id" => 776, "name" => "Tangua", "code" => "52788"],
		["id" => 777, "name" => "San Andrés De Tumaco", "code" => "52835"],
		["id" => 778, "name" => "Túquerres", "code" => "52838"],
		["id" => 779, "name" => "Yacuanquer", "code" => "52885"],
		["id" => 780, "name" => "San José De Cúcuta", "code" => "54001"],
		["id" => 781, "name" => "Ábrego", "code" => "54003"],
		["id" => 782, "name" => "Arboledas", "code" => "54051"],
		["id" => 783, "name" => "Bochalema", "code" => "54099"],
		["id" => 784, "name" => "Bucarasica", "code" => "54109"],
		["id" => 785, "name" => "Cácota", "code" => "54125"],
		["id" => 786, "name" => "Cáchira", "code" => "54128"],
		["id" => 787, "name" => "Chinácota", "code" => "54172"],
		["id" => 788, "name" => "Chitagá", "code" => "54174"],
		["id" => 789, "name" => "Convención", "code" => "54206"],
		["id" => 790, "name" => "Cucutilla", "code" => "54223"],
		["id" => 791, "name" => "Durania", "code" => "54239"],
		["id" => 792, "name" => "El Carmen ", "code" => "54245"],
		["id" => 793, "name" => "El Tarra ", "code" => "54250"],
		["id" => 794, "name" => "El Zulia ", "code" => "54261"],
		["id" => 795, "name" => "Gramalote", "code" => "54313"],
		["id" => 796, "name" => "Hacarí", "code" => "54344"],
		["id" => 797, "name" => "Herrán", "code" => "54347"],
		["id" => 798, "name" => "Labateca", "code" => "54377"],
		["id" => 799, "name" => "La Esperanza ", "code" => "54385"],
		["id" => 800, "name" => "La Playa ", "code" => "54398"],
		["id" => 801, "name" => "Los Patios ", "code" => "54405"],
		["id" => 802, "name" => "Lourdes", "code" => "54418"],
		["id" => 803, "name" => "Mutiscua", "code" => "54480"],
		["id" => 804, "name" => "Ocaña", "code" => "54498"],
		["id" => 805, "name" => "Pamplona", "code" => "54518"],
		["id" => 806, "name" => "Pamplonita", "code" => "54520"],
		["id" => 807, "name" => "Puerto Santander ", "code" => "54553"],
		["id" => 808, "name" => "Ragonvalia", "code" => "54599"],
		["id" => 809, "name" => "Salazar", "code" => "54660"],
		["id" => 810, "name" => "San Calixto ", "code" => "54670"],
		["id" => 811, "name" => "San Cayetano ", "code" => "54673"],
		["id" => 812, "name" => "Santiago", "code" => "54680"],
		["id" => 813, "name" => "Sardinata", "code" => "54720"],
		["id" => 814, "name" => "Silos", "code" => "54743"],
		["id" => 815, "name" => "Teorama", "code" => "54800"],
		["id" => 816, "name" => "Tibú", "code" => "54810"],
		["id" => 817, "name" => "Toledo", "code" => "54820"],
		["id" => 818, "name" => "Villa Caro ", "code" => "54871"],
		["id" => 819, "name" => "Villa Del Rosario", "code" => "54874"],
		["id" => 820, "name" => "Armenia", "code" => "63001"],
		["id" => 821, "name" => "Buenavista", "code" => "63111"],
		["id" => 822, "name" => "Calarcá", "code" => "63130"],
		["id" => 823, "name" => "Circasia", "code" => "63190"],
		["id" => 824, "name" => "Córdoba", "code" => "63212"],
		["id" => 825, "name" => "Filandia", "code" => "63272"],
		["id" => 826, "name" => "Génova", "code" => "63302"],
		["id" => 827, "name" => "La Tebaida ", "code" => "63401"],
		["id" => 828, "name" => "Montenegro", "code" => "63470"],
		["id" => 829, "name" => "Pijao", "code" => "63548"],
		["id" => 830, "name" => "Quimbaya", "code" => "63594"],
		["id" => 831, "name" => "Salento", "code" => "63690"],
		["id" => 832, "name" => "Pereira", "code" => "66001"],
		["id" => 833, "name" => "Apía", "code" => "66045"],
		["id" => 834, "name" => "Balboa", "code" => "66075"],
		["id" => 835, "name" => "Belén De Umbría", "code" => "66088"],
		["id" => 836, "name" => "Dosquebradas", "code" => "66170"],
		["id" => 837, "name" => "Guática", "code" => "66318"],
		["id" => 838, "name" => "La Celia ", "code" => "66383"],
		["id" => 839, "name" => "La Virginia ", "code" => "66400"],
		["id" => 840, "name" => "Marsella", "code" => "66440"],
		["id" => 841, "name" => "Mistrató", "code" => "66456"],
		["id" => 842, "name" => "Pueblo Rico ", "code" => "66572"],
		["id" => 843, "name" => "Quinchía", "code" => "66594"],
		["id" => 844, "name" => "Santa Rosa De Cabal", "code" => "66682"],
		["id" => 845, "name" => "Santuario", "code" => "66687"],
		["id" => 846, "name" => "Bucaramanga", "code" => "68001"],
		["id" => 847, "name" => "Aguada", "code" => "68013"],
		["id" => 848, "name" => "Albania", "code" => "68020"],
		["id" => 849, "name" => "Aratoca", "code" => "68051"],
		["id" => 850, "name" => "Barbosa", "code" => "68077"],
		["id" => 851, "name" => "Barichara", "code" => "68079"],
		["id" => 852, "name" => "Barrancabermeja", "code" => "68081"],
		["id" => 853, "name" => "Betulia", "code" => "68092"],
		["id" => 854, "name" => "Bolívar", "code" => "68101"],
		["id" => 855, "name" => "Cabrera", "code" => "68121"],
		["id" => 856, "name" => "California", "code" => "68132"],
		["id" => 857, "name" => "Capitanejo", "code" => "68147"],
		["id" => 858, "name" => "Carcasí", "code" => "68152"],
		["id" => 859, "name" => "Cepitá", "code" => "68160"],
		["id" => 860, "name" => "Cerrito", "code" => "68162"],
		["id" => 861, "name" => "Charalá", "code" => "68167"],
		["id" => 862, "name" => "Charta", "code" => "68169"],
		["id" => 863, "name" => "Chima", "code" => "68176"],
		["id" => 864, "name" => "Chipatá", "code" => "68179"],
		["id" => 865, "name" => "Cimitarra", "code" => "68190"],
		["id" => 866, "name" => "Concepción", "code" => "68207"],
		["id" => 867, "name" => "Confines", "code" => "68209"],
		["id" => 868, "name" => "Contratación", "code" => "68211"],
		["id" => 869, "name" => "Coromoro", "code" => "68217"],
		["id" => 870, "name" => "Curití", "code" => "68229"],
		["id" => 871, "name" => "El Carmen De Chucurí", "code" => "68235"],
		["id" => 872, "name" => "El Guacamayo ", "code" => "68245"],
		["id" => 873, "name" => "El Peñón ", "code" => "68250"],
		["id" => 874, "name" => "El Playón ", "code" => "68255"],
		["id" => 875, "name" => "Encino", "code" => "68264"],
		["id" => 876, "name" => "Enciso", "code" => "68266"],
		["id" => 877, "name" => "Florián", "code" => "68271"],
		["id" => 878, "name" => "Floridablanca", "code" => "68276"],
		["id" => 879, "name" => "Galán", "code" => "68296"],
		["id" => 880, "name" => "Gámbita", "code" => "68298"],
		["id" => 881, "name" => "Girón", "code" => "68307"],
		["id" => 882, "name" => "Guaca", "code" => "68318"],
		["id" => 883, "name" => "Guadalupe", "code" => "68320"],
		["id" => 884, "name" => "Guapotá", "code" => "68322"],
		["id" => 885, "name" => "Guavatá", "code" => "68324"],
		["id" => 886, "name" => "Güepsa", "code" => "68327"],
		["id" => 887, "name" => "Hato", "code" => "68344"],
		["id" => 888, "name" => "Jesús María ", "code" => "68368"],
		["id" => 889, "name" => "Jordán", "code" => "68370"],
		["id" => 890, "name" => "La Belleza ", "code" => "68377"],
		["id" => 891, "name" => "Landázuri", "code" => "68385"],
		["id" => 892, "name" => "La Paz ", "code" => "68397"],
		["id" => 893, "name" => "Lebrija", "code" => "68406"],
		["id" => 894, "name" => "Los Santos ", "code" => "68418"],
		["id" => 895, "name" => "Macaravita", "code" => "68425"],
		["id" => 896, "name" => "Málaga", "code" => "68432"],
		["id" => 897, "name" => "Matanza", "code" => "68444"],
		["id" => 898, "name" => "Mogotes", "code" => "68464"],
		["id" => 899, "name" => "Molagavita", "code" => "68468"],
		["id" => 900, "name" => "Ocamonte", "code" => "68498"],
		["id" => 901, "name" => "Oiba", "code" => "68500"],
		["id" => 902, "name" => "Onzaga", "code" => "68502"],
		["id" => 903, "name" => "Palmar", "code" => "68522"],
		["id" => 904, "name" => "Palmas Del Socorro", "code" => "68524"],
		["id" => 905, "name" => "Páramo", "code" => "68533"],
		["id" => 906, "name" => "Piedecuesta", "code" => "68547"],
		["id" => 907, "name" => "Pinchote", "code" => "68549"],
		["id" => 908, "name" => "Puente Nacional ", "code" => "68572"],
		["id" => 909, "name" => "Puerto Parra ", "code" => "68573"],
		["id" => 910, "name" => "Puerto Wilches ", "code" => "68575"],
		["id" => 911, "name" => "Rionegro", "code" => "68615"],
		["id" => 912, "name" => "Sabana De Torres", "code" => "68655"],
		["id" => 913, "name" => "San Andrés ", "code" => "68669"],
		["id" => 914, "name" => "San Benito ", "code" => "68673"],
		["id" => 915, "name" => "San Gil ", "code" => "68679"],
		["id" => 916, "name" => "San Joaquín ", "code" => "68682"],
		["id" => 917, "name" => "San José De Miranda", "code" => "68684"],
		["id" => 918, "name" => "San Miguel ", "code" => "68686"],
		["id" => 919, "name" => "San Vicente De Chucurí", "code" => "68689"],
		["id" => 920, "name" => "Santa Bárbara ", "code" => "68705"],
		["id" => 921, "name" => "Santa Helena Del Opón", "code" => "68720"],
		["id" => 922, "name" => "Simacota", "code" => "68745"],
		["id" => 923, "name" => "Socorro", "code" => "68755"],
		["id" => 924, "name" => "Suaita", "code" => "68770"],
		["id" => 925, "name" => "Sucre", "code" => "68773"],
		["id" => 926, "name" => "Suratá", "code" => "68780"],
		["id" => 927, "name" => "Tona", "code" => "68820"],
		["id" => 928, "name" => "Valle De San José", "code" => "68855"],
		["id" => 929, "name" => "Vélez", "code" => "68861"],
		["id" => 930, "name" => "Vetas", "code" => "68867"],
		["id" => 931, "name" => "Villanueva", "code" => "68872"],
		["id" => 932, "name" => "Zapatoca", "code" => "68895"],
		["id" => 933, "name" => "Sincelejo", "code" => "70001"],
		["id" => 934, "name" => "Buenavista", "code" => "70110"],
		["id" => 935, "name" => "Caimito", "code" => "70124"],
		["id" => 936, "name" => "Colosó", "code" => "70204"],
		["id" => 937, "name" => "Corozal", "code" => "70215"],
		["id" => 938, "name" => "Coveñas", "code" => "70221"],
		["id" => 939, "name" => "Chalán", "code" => "70230"],
		["id" => 940, "name" => "El Roble ", "code" => "70233"],
		["id" => 941, "name" => "Galeras", "code" => "70235"],
		["id" => 942, "name" => "Guaranda", "code" => "70265"],
		["id" => 943, "name" => "La Unión ", "code" => "70400"],
		["id" => 944, "name" => "Los Palmitos ", "code" => "70418"],
		["id" => 945, "name" => "Majagual", "code" => "70429"],
		["id" => 946, "name" => "Morroa", "code" => "70473"],
		["id" => 947, "name" => "Ovejas", "code" => "70508"],
		["id" => 948, "name" => "Palmito", "code" => "70523"],
		["id" => 949, "name" => "Sampués", "code" => "70670"],
		["id" => 950, "name" => "San Benito Abad", "code" => "70678"],
		["id" => 951, "name" => "San Juan De Betulia", "code" => "70702"],
		["id" => 952, "name" => "San Marcos ", "code" => "70708"],
		["id" => 953, "name" => "San Onofre ", "code" => "70713"],
		["id" => 954, "name" => "San Pedro ", "code" => "70717"],
		["id" => 955, "name" => "San Luis De Sincé", "code" => "70742"],
		["id" => 956, "name" => "Sucre", "code" => "70771"],
		["id" => 957, "name" => "Santiago De Tolú", "code" => "70820"],
		["id" => 958, "name" => "Tolú Viejo ", "code" => "70823"],
		["id" => 959, "name" => "Ibagué", "code" => "73001"],
		["id" => 960, "name" => "Alpujarra", "code" => "73024"],
		["id" => 961, "name" => "Alvarado", "code" => "73026"],
		["id" => 962, "name" => "Ambalema", "code" => "73030"],
		["id" => 963, "name" => "Anzoátegui", "code" => "73043"],
		["id" => 964, "name" => "Armero", "code" => "73055"],
		["id" => 965, "name" => "Ataco", "code" => "73067"],
		["id" => 966, "name" => "Cajamarca", "code" => "73124"],
		["id" => 967, "name" => "Carmen De Apicalá", "code" => "73148"],
		["id" => 968, "name" => "Casabianca", "code" => "73152"],
		["id" => 969, "name" => "Chaparral", "code" => "73168"],
		["id" => 970, "name" => "Coello", "code" => "73200"],
		["id" => 971, "name" => "Coyaima", "code" => "73217"],
		["id" => 972, "name" => "Cunday", "code" => "73226"],
		["id" => 973, "name" => "Dolores", "code" => "73236"],
		["id" => 974, "name" => "Espinal", "code" => "73268"],
		["id" => 975, "name" => "Falan", "code" => "73270"],
		["id" => 976, "name" => "Flandes", "code" => "73275"],
		["id" => 977, "name" => "Fresno", "code" => "73283"],
		["id" => 978, "name" => "Guamo", "code" => "73319"],
		["id" => 979, "name" => "Herveo", "code" => "73347"],
		["id" => 980, "name" => "Honda", "code" => "73349"],
		["id" => 981, "name" => "Icononzo", "code" => "73352"],
		["id" => 982, "name" => "Lérida", "code" => "73408"],
		["id" => 983, "name" => "Líbano", "code" => "73411"],
		[
			"id" => 984,
			"name" => "San Sebastián De Mariquita",
			"code" => "73443",
		],
		["id" => 985, "name" => "Melgar", "code" => "73449"],
		["id" => 986, "name" => "Murillo", "code" => "73461"],
		["id" => 987, "name" => "Natagaima", "code" => "73483"],
		["id" => 988, "name" => "Ortega", "code" => "73504"],
		["id" => 989, "name" => "Palocabildo", "code" => "73520"],
		["id" => 990, "name" => "Piedras", "code" => "73547"],
		["id" => 991, "name" => "Planadas", "code" => "73555"],
		["id" => 992, "name" => "Prado", "code" => "73563"],
		["id" => 993, "name" => "Purificación", "code" => "73585"],
		["id" => 994, "name" => "Rioblanco", "code" => "73616"],
		["id" => 995, "name" => "Roncesvalles", "code" => "73622"],
		["id" => 996, "name" => "Rovira", "code" => "73624"],
		["id" => 997, "name" => "Saldaña", "code" => "73671"],
		["id" => 998, "name" => "San Antonio ", "code" => "73675"],
		["id" => 999, "name" => "San Luis ", "code" => "73678"],
		["id" => 1000, "name" => "Santa Isabel ", "code" => "73686"],
		["id" => 1001, "name" => "Suárez", "code" => "73770"],
		["id" => 1002, "name" => "Valle De San Juan", "code" => "73854"],
		["id" => 1003, "name" => "Venadillo", "code" => "73861"],
		["id" => 1004, "name" => "Villahermosa", "code" => "73870"],
		["id" => 1005, "name" => "Villarrica", "code" => "73873"],
		["id" => 1006, "name" => "Cali", "code" => "76001"],
		["id" => 1007, "name" => "Alcalá", "code" => "76020"],
		["id" => 1008, "name" => "Andalucía", "code" => "76036"],
		["id" => 1009, "name" => "Ansermanuevo", "code" => "76041"],
		["id" => 1010, "name" => "Argelia", "code" => "76054"],
		["id" => 1011, "name" => "Bolívar", "code" => "76100"],
		["id" => 1012, "name" => "Buenaventura", "code" => "76109"],
		["id" => 1013, "name" => "Guadalajara De Buga", "code" => "76111"],
		["id" => 1014, "name" => "Bugalagrande", "code" => "76113"],
		["id" => 1015, "name" => "Caicedonia", "code" => "76122"],
		["id" => 1016, "name" => "Calima", "code" => "76126"],
		["id" => 1017, "name" => "Candelaria", "code" => "76130"],
		["id" => 1018, "name" => "Cartago", "code" => "76147"],
		["id" => 1019, "name" => "Dagua", "code" => "76233"],
		["id" => 1020, "name" => "El Águila ", "code" => "76243"],
		["id" => 1021, "name" => "El Cairo ", "code" => "76246"],
		["id" => 1022, "name" => "El Cerrito ", "code" => "76248"],
		["id" => 1023, "name" => "El Dovio ", "code" => "76250"],
		["id" => 1024, "name" => "Florida", "code" => "76275"],
		["id" => 1025, "name" => "Ginebra", "code" => "76306"],
		["id" => 1026, "name" => "Guacarí", "code" => "76318"],
		["id" => 1027, "name" => "Jamundí", "code" => "76364"],
		["id" => 1028, "name" => "La Cumbre ", "code" => "76377"],
		["id" => 1029, "name" => "La Unión ", "code" => "76400"],
		["id" => 1030, "name" => "La Victoria ", "code" => "76403"],
		["id" => 1031, "name" => "Obando", "code" => "76497"],
		["id" => 1032, "name" => "Palmira", "code" => "76520"],
		["id" => 1033, "name" => "Pradera", "code" => "76563"],
		["id" => 1034, "name" => "Restrepo", "code" => "76606"],
		["id" => 1035, "name" => "Riofrío", "code" => "76616"],
		["id" => 1036, "name" => "Roldanillo", "code" => "76622"],
		["id" => 1037, "name" => "San Pedro ", "code" => "76670"],
		["id" => 1038, "name" => "Sevilla", "code" => "76736"],
		["id" => 1039, "name" => "Toro", "code" => "76823"],
		["id" => 1040, "name" => "Trujillo", "code" => "76828"],
		["id" => 1041, "name" => "Tuluá", "code" => "76834"],
		["id" => 1042, "name" => "Ulloa", "code" => "76845"],
		["id" => 1043, "name" => "Versalles", "code" => "76863"],
		["id" => 1044, "name" => "Vijes", "code" => "76869"],
		["id" => 1045, "name" => "Yotoco", "code" => "76890"],
		["id" => 1046, "name" => "Yumbo", "code" => "76892"],
		["id" => 1047, "name" => "Zarzal", "code" => "76895"],
		["id" => 1048, "name" => "Arauca", "code" => "81001"],
		["id" => 1049, "name" => "Arauquita", "code" => "81065"],
		["id" => 1050, "name" => "Cravo Norte ", "code" => "81220"],
		["id" => 1051, "name" => "Fortul", "code" => "81300"],
		["id" => 1052, "name" => "Puerto Rondón ", "code" => "81591"],
		["id" => 1053, "name" => "Saravena", "code" => "81736"],
		["id" => 1054, "name" => "Tame", "code" => "81794"],
		["id" => 1055, "name" => "Yopal", "code" => "85001"],
		["id" => 1056, "name" => "Aguazul", "code" => "85010"],
		["id" => 1057, "name" => "Chámeza", "code" => "85015"],
		["id" => 1058, "name" => "Hato Corozal ", "code" => "85125"],
		["id" => 1059, "name" => "La Salina ", "code" => "85136"],
		["id" => 1060, "name" => "Maní", "code" => "85139"],
		["id" => 1061, "name" => "Monterrey", "code" => "85162"],
		["id" => 1062, "name" => "Nunchía", "code" => "85225"],
		["id" => 1063, "name" => "Orocué", "code" => "85230"],
		["id" => 1064, "name" => "Paz De Ariporo", "code" => "85250"],
		["id" => 1065, "name" => "Pore", "code" => "85263"],
		["id" => 1066, "name" => "Recetor", "code" => "85279"],
		["id" => 1067, "name" => "Sabanalarga", "code" => "85300"],
		["id" => 1068, "name" => "Sácama", "code" => "85315"],
		["id" => 1069, "name" => "San Luis De Palenque", "code" => "85325"],
		["id" => 1070, "name" => "Támara", "code" => "85400"],
		["id" => 1071, "name" => "Tauramena", "code" => "85410"],
		["id" => 1072, "name" => "Trinidad", "code" => "85430"],
		["id" => 1073, "name" => "Villanueva", "code" => "85440"],
		["id" => 1074, "name" => "Mocoa", "code" => "86001"],
		["id" => 1075, "name" => "Colón", "code" => "86219"],
		["id" => 1076, "name" => "Orito", "code" => "86320"],
		["id" => 1077, "name" => "Puerto Asís ", "code" => "86568"],
		["id" => 1078, "name" => "Puerto Caicedo ", "code" => "86569"],
		["id" => 1079, "name" => "Puerto Guzmán ", "code" => "86571"],
		["id" => 1080, "name" => "Puerto Leguízamo ", "code" => "86573"],
		["id" => 1081, "name" => "Sibundoy", "code" => "86749"],
		["id" => 1082, "name" => "San Francisco ", "code" => "86755"],
		["id" => 1083, "name" => "San Miguel ", "code" => "86757"],
		["id" => 1084, "name" => "Santiago", "code" => "86760"],
		["id" => 1085, "name" => "Valle Del Guamuez", "code" => "86865"],
		["id" => 1086, "name" => "Villagarzón", "code" => "86885"],
		["id" => 1087, "name" => "San Andrés ", "code" => "88001"],
		["id" => 1088, "name" => "Providencia", "code" => "88564"],
		["id" => 1089, "name" => "Leticia", "code" => "91001"],
		["id" => 1090, "name" => "El Encanto ", "code" => "91263"],
		["id" => 1091, "name" => "La Chorrera ", "code" => "91405"],
		["id" => 1092, "name" => "La Pedrera ", "code" => "91407"],
		["id" => 1093, "name" => "La Victoria ", "code" => "91430"],
		["id" => 1094, "name" => "Mirití - Paraná", "code" => "91460"],
		["id" => 1095, "name" => "Puerto Alegría ", "code" => "91530"],
		["id" => 1096, "name" => "Puerto Arica ", "code" => "91536"],
		["id" => 1097, "name" => "Puerto Nariño ", "code" => "91540"],
		["id" => 1098, "name" => "Puerto Santander ", "code" => "91669"],
		["id" => 1099, "name" => "Tarapacá", "code" => "91798"],
		["id" => 1100, "name" => "Inírida", "code" => "94001"],
		["id" => 1101, "name" => "Barranco Minas ", "code" => "94343"],
		["id" => 1102, "name" => "Mapiripana", "code" => "94663"],
		["id" => 1103, "name" => "San Felipe ", "code" => "94883"],
		["id" => 1104, "name" => "Puerto Colombia ", "code" => "94884"],
		["id" => 1105, "name" => "La Guadalupe ", "code" => "94885"],
		["id" => 1106, "name" => "Cacahual", "code" => "94886"],
		["id" => 1107, "name" => "Pana Pana ", "code" => "94887"],
		["id" => 1108, "name" => "Morichal", "code" => "94888"],
		["id" => 1109, "name" => "San José Del Guaviare", "code" => "95001"],
		["id" => 1110, "name" => "Calamar", "code" => "95015"],
		["id" => 1111, "name" => "El Retorno ", "code" => "95025"],
		["id" => 1112, "name" => "Miraflores", "code" => "95200"],
		["id" => 1113, "name" => "Mitú", "code" => "97001"],
		["id" => 1114, "name" => "Carurú", "code" => "97161"],
		["id" => 1115, "name" => "Pacoa", "code" => "97511"],
		["id" => 1116, "name" => "Taraira", "code" => "97666"],
		["id" => 1117, "name" => "Papunahua", "code" => "97777"],
		["id" => 1118, "name" => "Yavaraté", "code" => "97889"],
		["id" => 1119, "name" => "Puerto Carreño ", "code" => "99001"],
		["id" => 1120, "name" => "La Primavera ", "code" => "99524"],
		["id" => 1121, "name" => "Santa Rosalía ", "code" => "99624"],
		["id" => 1122, "name" => "Cumaribo", "code" => "99773"],
	];

	return $this->getValueFromArray($municipalities, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getTypeWorker($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$type_workers =  [
		[
			"id" => 1, 
			"name" => "Dependiente", 
			"code" => "01" 
		], 
		[
			"id" => 2, 
			"name" => "Servicio domestico", 
			"code" => "02" 
		], 
		[
			"id" => 3, 
			"name" => "Madre comunitaria", 
			"code" => "04" 
		], 
		[
			"id" => 4, 
			"name" => "Aprendices del Sena en etapa lectiva", 
			"code" => "12" 
		], 
		[
			"id" => 5, 
			"name" => "Funcionarios públicos sin tope máximo de ibc", 
			"code" => "18" 
		], 
		[
			"id" => 6, 
			"name" => "Aprendices del SENA en etapa productiva", 
			"code" => "19" 
		], 
		[
			"id" => 7, 
			"name" => "Estudiantes de postgrado en salud", 
			"code" => "21" 
		], 
		[
			"id" => 8, 
			"name" => "Profesor de establecimiento particular", 
			"code" => "22" 
		], 
		[
			"id" => 9, 
			"name" => "Estudiantes aportes solo riesgos laborales", 
			"code" => "23" 
		], 
		[
			"id" => 10, 
			"name" => "Dependiente entidades o universidades públicas con régimen especial en salud", 
			"code" => "30" 
		], 
		[
			"id" => 11, 
			"name" => "Cooperados o pre cooperativas de trabajo asociado", 
			"code" => "31" 
		], 
		[
			"id" => 12, 
			"name" => "Trabajador dependiente de entidad beneficiaria del sistema general de participaciones - aportes patronales", 
			"code" => "47" 
		], 
		[
			"id" => 13, 
			"name" => "Trabajador de tiempo parcial", 
			"code" => "51" 
		], 
		[
			"id" => 14, 
			"name" => "Pre pensionado de entidad en liquidación.", 
			"code" => "54" 
		], 
		[
			"id" => 15, 
			"name" => "Pre pensionado con aporte voluntario a salud", 
			"code" => "56" 
		], 
		[
			"id" => 16, 
			"name" => "Estudiantes de prácticas laborales en el sector público", 
			"code" => "58" 
		] 
	] ;

	return $this->getValueFromArray($type_workers, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getValueFromArray($data, $key, $value) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	foreach ($data as $item) {
		if ($item[$key] === $value) {
			return $item;
		}
	}
	return null;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getAPICloudConfiguracion() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
	 
      $nm_select = "
		SELECT 
			funcionalidades_extras 
		FROM 
			erp_principal.empresas 
		WHERE 
			NIT = '$this->sc_temp_nit_emp' AND 
			funcionalidades_extras IS NOT NULL
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_config = false;
          $ds_config_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (empty($ds_config )) return [];
	
	$decode_data = json_decode($ds_config[0][0], true);
	
	$data = [];	
	
	if (!empty($decode_data["nel_env"])) {
		$data["nomina"] = [
			"type_environment_id" => $decode_data["nel_env"]["nel_env_type_environment_id"],
		  	"id" => $decode_data["nel_env"]["nel_env_id"],
		  	"pin" => $decode_data["nel_env"]["nel_env_pin"],
		  	"test_set_id" => $decode_data["nel_env"]["nel_env_test_set_id"],
		];
	}
	
	if (!empty($decode_data["pos_env"])) {
		$data["pos"] = [
			"type_environment_id" => $decode_data["pos_env"]["pos_env_type_environment_id"],
		  	"id" => $decode_data["pos_env"]["pos_env_id"],
		  	"pin" => $decode_data["pos_env"]["pos_env_pin"],
		  	"test_set_id" => $decode_data["pos_env"]["pos_env_test_set_id"],
		];
	}
	
	return $data;
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
}

?>

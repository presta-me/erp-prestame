<?php

class requisiciones_para_tramitar_no_agrupado_xml
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Arquivo_view;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();
   var $count_ger;

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_xml()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
              $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
              $Temp = ob_get_clean();
              $oJson = new Services_JSON();
              echo $oJson->encode($this->Arr_result);
              exit;
          }
          else
          {
              $this->progress_bar_end();
          }
      }
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_requisiciones_para_tramitar_no_agrupado($cadapar[1]);
                   nm_protect_num_requisiciones_para_tramitar_no_agrupado($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['requisiciones_para_tramitar_no_agrupado']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["usr_empresa"]);
      }
      if (isset($prospecto)) 
      {
          $_SESSION['prospecto'] = $prospecto;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["prospecto"]);
      }
      if (isset($total_chked)) 
      {
          $_SESSION['total_chked'] = $total_chked;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["total_chked"]);
      }
      if (isset($total_solicitado)) 
      {
          $_SESSION['total_solicitado'] = $total_solicitado;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["total_solicitado"]);
      }
      if (isset($id_art_reqq)) 
      {
          $_SESSION['id_art_reqq'] = $id_art_reqq;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["id_art_reqq"]);
      }
      if (isset($total_rechazado)) 
      {
          $_SESSION['total_rechazado'] = $total_rechazado;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["total_rechazado"]);
      }
      if (isset($sedes_usuario)) 
      {
          $_SESSION['sedes_usuario'] = $sedes_usuario;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["sedes_usuario"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["usr_login"]);
      }
      if (isset($i)) 
      {
          $_SESSION['i'] = $i;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["i"]);
      }
      if (isset($k)) 
      {
          $_SESSION['k'] = $k;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["k"]);
      }
      if (isset($lnegocio)) 
      {
          $_SESSION['lnegocio'] = $lnegocio;
          nm_limpa_str_requisiciones_para_tramitar_no_agrupado($_SESSION["lnegocio"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->New_Format  = false;
      $this->Xml_tag_label = false;
      $this->Tem_xml_res = false;
      $this->Xml_password = "";
      if (isset($_REQUEST['nm_xml_tag']) && !empty($_REQUEST['nm_xml_tag']))
      {
          $this->New_Format = ($_REQUEST['nm_xml_tag'] == "tag") ? true : false;
      }
      if (isset($_REQUEST['nm_xml_label']) && !empty($_REQUEST['nm_xml_label']))
      {
          $this->Xml_tag_label = ($_REQUEST['nm_xml_label'] == "S") ? true : false;
      }
      $this->Tem_xml_res  = true;
      if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
      { 
          $this->Tem_xml_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false) ? true : false;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "requisiciones_para_tramitar_no_agrupado/requisiciones_para_tramitar_no_agrupado_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_label'];
          $this->New_Format    = true;
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "requisiciones_para_tramitar_no_agrupado_total.class.php"); 
      $this->Tot      = new requisiciones_para_tramitar_no_agrupado_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['tot_geral'][1];
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_return']);
          if ($this->Tem_xml_res) {
              $PB_plus = intval ($this->count_ger * 0.04);
              $PB_plus = ($PB_plus < 2) ? 2 : $PB_plus;
          }
          else {
              $PB_plus = intval ($this->count_ger * 0.02);
              $PB_plus = ($PB_plus < 1) ? 1 : $PB_plus;
          }
          $PB_tot = $this->count_ger + $PB_plus;
          $this->PB_dif = $PB_tot - $this->count_ger;
          $this->pb->setTotalSteps($PB_tot);
      }
      $this->nm_data    = new nm_data("es");
      $this->Arquivo      = "sc_xml";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arq_zip      = $this->Arquivo . "_requisiciones_para_tramitar_no_agrupado.zip";
      $this->Arquivo     .= "_requisiciones_para_tramitar_no_agrupado";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "requisiciones_para_tramitar_no_agrupado.xml";
      $this->Tit_zip      = "requisiciones_para_tramitar_no_agrupado.zip";
      $this->Grava_view   = false;
      if (strtolower($_SESSION['scriptcase']['charset']) != strtolower($_SESSION['scriptcase']['charset_html']))
      {
          $this->Grava_view = true;
      }
   }

   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }

   //----- 
   function grava_arquivo()
   {
      global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_no_agrupado']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_no_agrupado']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_no_agrupado']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->ref = $Busca_temp['ref']; 
          $tmp_pos = strpos($this->ref, "##@@");
          if ($tmp_pos !== false && !is_array($this->ref))
          {
              $this->ref = substr($this->ref, 0, $tmp_pos);
          }
          $this->nombre = $Busca_temp['nombre']; 
          $tmp_pos = strpos($this->nombre, "##@@");
          if ($tmp_pos !== false && !is_array($this->nombre))
          {
              $this->nombre = substr($this->nombre, 0, $tmp_pos);
          }
          $this->grupo = $Busca_temp['grupo']; 
          $tmp_pos = strpos($this->grupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->grupo))
          {
              $this->grupo = substr($this->grupo, 0, $tmp_pos);
          }
          $this->subgrupo = $Busca_temp['subgrupo']; 
          $tmp_pos = strpos($this->subgrupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->subgrupo))
          {
              $this->subgrupo = substr($this->subgrupo, 0, $tmp_pos);
          }
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
          $this->subcentro = $Busca_temp['subcentro']; 
          $tmp_pos = strpos($this->subcentro, "##@@");
          if ($tmp_pos !== false && !is_array($this->subcentro))
          {
              $this->subcentro = substr($this->subcentro, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
if (!isset($_SESSION['k'])) {$_SESSION['k'] = "";}
if (!isset($this->sc_temp_k)) {$this->sc_temp_k = (isset($_SESSION['k'])) ? $_SESSION['k'] : "";}
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['sedes_usuario'])) {$_SESSION['sedes_usuario'] = "";}
if (!isset($this->sc_temp_sedes_usuario)) {$this->sc_temp_sedes_usuario = (isset($_SESSION['sedes_usuario'])) ? $_SESSION['sedes_usuario'] : "";}
if (!isset($_SESSION['lnegocio'])) {$_SESSION['lnegocio'] = "";}
if (!isset($this->sc_temp_lnegocio)) {$this->sc_temp_lnegocio = (isset($_SESSION['lnegocio'])) ? $_SESSION['lnegocio'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['total_rechazado'])) {$_SESSION['total_rechazado'] = "";}
if (!isset($this->sc_temp_total_rechazado)) {$this->sc_temp_total_rechazado = (isset($_SESSION['total_rechazado'])) ? $_SESSION['total_rechazado'] : "";}
if (!isset($_SESSION['id_art_reqq'])) {$_SESSION['id_art_reqq'] = "";}
if (!isset($this->sc_temp_id_art_reqq)) {$this->sc_temp_id_art_reqq = (isset($_SESSION['id_art_reqq'])) ? $_SESSION['id_art_reqq'] : "";}
if (!isset($_SESSION['total_solicitado'])) {$_SESSION['total_solicitado'] = "";}
if (!isset($this->sc_temp_total_solicitado)) {$this->sc_temp_total_solicitado = (isset($_SESSION['total_solicitado'])) ? $_SESSION['total_solicitado'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  $this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();
$this->sc_temp_total_solicitado = array();
$this->sc_temp_id_art_reqq = array();

$this->sc_temp_k=0;
$this->sc_temp_total_rechazado=array();

if($this->sc_temp_usr_empresa == 0){
	
	 
      $nm_select = "SELECT (SELECT ccost FROM empleados AS e WHERE e.id_t = name) FROM sec_users WHERE login = '$this->sc_temp_usr_login'"; 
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
	
	$sede = $this->ds[0][0];
	
	 
      $nm_select = "
			SELECT 
				c.idmatriz 
			FROM 
				centrocostos AS c  
			WHERE 
				codigoempresa = (SELECT id_sede FROM empresa_subcentrocosto WHERE id = $sede)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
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
;
	
	$mat=$this->ds1[0][0];
	
	$this->sc_temp_lnegocio = $mat;
	
}else{

	$this->sc_temp_lnegocio = $this->sc_temp_usr_empresa;
}

$this->sc_temp_sedes_usuario = "";


 
      $nm_select = "SELECT login FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login' AND group_id = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_admin = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_admin[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_admin = false;
          $this->ds_admin_erro = $this->Db->ErrorMsg();
      } 
;

if(empty($this->ds_admin )){

	 
      $nm_select = "
	SELECT 
		GROUP_CONCAT(r.sede)
	FROM(

		SELECT 
			g.sede AS sede
		FROM 
			gestion_contratos g 	
		WHERE 
			FIND_IN_SET('$this->sc_temp_usr_login',g.personal_compras) 
	
		UNION 	
			SELECT
				c.codigoempresa AS sede
			FROM 
				centrocostos c
		WHERE 		
			FIND_IN_SET('$this->sc_temp_usr_login',c.personal_compras)
		
	) AS r "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sedes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_sedes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sedes = false;
          $this->ds_sedes_erro = $this->Db->ErrorMsg();
      } 
;
	
	
	
	if(!empty($this->ds_sedes[0][0])){
		
		$cadena_sedes =  $this->ds_sedes[0][0];

		$this->sc_temp_sedes_usuario = " AND FIND_IN_SET(r.centrocosto,'$cadena_sedes')";
		
	}else{
		
		 
      $nm_select = "SELECT no_tramitar_requisiciones,all_sedes FROM sec_users WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_user = array();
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
                        $this->ds_user[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_user = false;
          $this->ds_user_erro = $this->Db->ErrorMsg();
      } 
;
		
		if($this->ds_user[0][0] == 1){ 
			
			$this->sc_temp_sedes_usuario = " AND FIND_IN_SET(r.centrocosto,'0')";
		}
		
		if($this->ds_user[0][0] == 0){ 
			
			
			if($this->ds_user[0][1] == 0){ 
				 
      $nm_select = "SELECT centro FROM sec_users WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_user1 = array();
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
                        $this->ds_user1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_user1 = false;
          $this->ds_user1_erro = $this->Db->ErrorMsg();
      } 
;

				if(!empty($this->ds_user1[0][0])){

					$sub_centro = $this->ds_user1[0][0];

					 
      $nm_select = "SELECT id_sede FROM empresa_subcentrocosto WHERE id = '$sub_centro'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centro = array();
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
                        $this->ds_centro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centro = false;
          $this->ds_centro_erro = $this->Db->ErrorMsg();
      } 
;

					$centro_costo_id = !empty($this->ds_centro[0][0]) ? $this->ds_centro[0][0] : 0;

					$this->sc_temp_sedes_usuario = " AND FIND_IN_SET(r.centrocosto,'$centro_costo_id')";

				} else {

					 
      $nm_select = "
						SELECT 
							(SELECT id_sede FROM empresa_subcentrocosto WHERE id = Ccost) 
						FROM 
							empleados 
						WHERE 
							id_t = (SELECT name FROM sec_users WHERE login = '$this->sc_temp_usr_login')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centro_costo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_centro_costo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centro_costo = false;
          $this->ds_centro_costo_erro = $this->Db->ErrorMsg();
      } 
;

					$sede = !empty($this->ds_centro_costo[0][0]) ? $this->ds_centro_costo[0][0] : 0; 

					$this->sc_temp_sedes_usuario = " AND FIND_IN_SET(r.centrocosto,'$sede')";
				}
				
			}else{ 
				
				$this->sc_temp_sedes_usuario = '';
			}
			
		}
	}	
		
}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_total_solicitado)) {$_SESSION['total_solicitado'] = $this->sc_temp_total_solicitado;}
if (isset($this->sc_temp_id_art_reqq)) {$_SESSION['id_art_reqq'] = $this->sc_temp_id_art_reqq;}
if (isset($this->sc_temp_total_rechazado)) {$_SESSION['total_rechazado'] = $this->sc_temp_total_rechazado;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_lnegocio)) {$_SESSION['lnegocio'] = $this->sc_temp_lnegocio;}
if (isset($this->sc_temp_sedes_usuario)) {$_SESSION['sedes_usuario'] = $this->sc_temp_sedes_usuario;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
if (isset($this->sc_temp_k)) {$_SESSION['k'] = $this->sc_temp_k;}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'] .= ".xml";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
      { 
          $xml_charset = $_SESSION['scriptcase']['charset'];
          $this->Xml_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
          $xml_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
          fwrite($xml_f, "<?xml version=\"1.0\" encoding=\"$xml_charset\" ?>\r\n");
          fwrite($xml_f, "<root>\r\n");
          if ($this->Grava_view)
          {
              $xml_charset_v = $_SESSION['scriptcase']['charset_html'];
              $xml_v         = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view, "w");
              fwrite($xml_v, "<?xml version=\"1.0\" encoding=\"$xml_charset_v\" ?>\r\n");
              fwrite($xml_v, "<root>\r\n");
          }
      }
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT subcentro, requ, ref, nombre, grupo, subgrupo, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, orden_servicio, idarticulo, id, art_req_id from (SELECT  	(SELECT idarticulo FROM articulo WHERE idarticulo = producto) AS idarticulo, 	(SELECT LPAD(referencia_anter,5,'0') FROM articulo WHERE idarticulo=producto) AS ref, 	(SELECT estado FROM articulo WHERE idarticulo=producto) AS estado, 	(SELECT grupo FROM articulo WHERE idarticulo=producto) AS grupo, 	(SELECT subgrupo FROM articulo WHERE idarticulo=producto) AS subgrupo, 	(SELECT nombre FROM articulo WHERE idarticulo=producto) AS nombre, 	undmedida AS unidad, 	(SELECT marca FROM articulo WHERE idarticulo=producto) AS marca, 	(SELECT cantidad FROM articulo WHERE idarticulo=producto) AS cantidad, 	cant_pendiente AS SOLICITADO , 	(SELECT ultimo_costo FROM articulo WHERE idarticulo=producto) AS ultimo_costo, 	(SELECT `id_artp` FROM `articulo_proveedor` WHERE `codarticulo_interno`=producto AND precio_actual=(SELECT  MIN(NULLIF(precio_actual,0)) FROM articulo_proveedor WHERE `codarticulo_interno`=producto) limit 1) AS dato, 	IFNULL((SELECT COALESCE(precio_actual,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS mejorprecio, 	IFNULL((SELECT COALESCE(cod_provee,0) FROM articulo_proveedor WHERE id_artp = (SELECT dato )),0) AS prov_mejor, 	producto, 	r.cod AS requ,         r.subcentro, 	COALESCE((SELECT po.numero_orden FROM presupuesto_ot po WHERE po.id = r.orden_servicio), '- - -') AS orden_servicio, r.id, ar.id as art_req_id, r.centrocosto FROM  	articulo_req ar 	INNER JOIN requisiciones r ON idrequi = r.id WHERE  	ar.bandera='E' AND ar.ordenid = 0 " . $_SESSION['sedes_usuario'] . " AND producto IN (SELECT idarticulo FROM articulo WHERE centrocost=" . $_SESSION['lnegocio'] . " AND tipo_art_restaurante = 0) having SOLICITADO > 0  ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      if (!$rs->EOF)
      {
         $this->subcentro = $rs->fields[0] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->requ = $rs->fields[1] ;  
         $this->ref = $rs->fields[2] ;  
         $this->nombre = $rs->fields[3] ;  
         $this->grupo = $rs->fields[4] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[5] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->unidad = $rs->fields[6] ;  
         $this->unidad = (string)$this->unidad;
         $this->marca = $rs->fields[7] ;  
         $this->marca = (string)$this->marca;
         $this->cantidad = $rs->fields[8] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->solicitado = $rs->fields[9] ;  
         $this->solicitado = (strpos(strtolower($this->solicitado), "e")) ? (float)$this->solicitado : $this->solicitado; 
         $this->solicitado = (string)$this->solicitado;
         $this->ultimo_costo = $rs->fields[10] ;  
         $this->ultimo_costo = (strpos(strtolower($this->ultimo_costo), "e")) ? (float)$this->ultimo_costo : $this->ultimo_costo; 
         $this->ultimo_costo = (string)$this->ultimo_costo;
         $this->mejorprecio = $rs->fields[11] ;  
         $this->mejorprecio = (strpos(strtolower($this->mejorprecio), "e")) ? (float)$this->mejorprecio : $this->mejorprecio; 
         $this->mejorprecio = (string)$this->mejorprecio;
         $this->prov_mejor = $rs->fields[12] ;  
         $this->prov_mejor = (string)$this->prov_mejor;
         $this->orden_servicio = $rs->fields[13] ;  
         $this->idarticulo = $rs->fields[14] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->id = $rs->fields[15] ;  
         $this->id = (string)$this->id;
         $this->art_req_id = $rs->fields[16] ;  
         $this->art_req_id = (string)$this->art_req_id;
   $_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<requisiciones_para_tramitar_no_agrupado>\r\n";
         }
         else
         {
             $this->xml_registro = "<requisiciones_para_tramitar_no_agrupado";
         }
         $this->subcentro = $rs->fields[0] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->requ = $rs->fields[1] ;  
         $this->ref = $rs->fields[2] ;  
         $this->nombre = $rs->fields[3] ;  
         $this->grupo = $rs->fields[4] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[5] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->unidad = $rs->fields[6] ;  
         $this->unidad = (string)$this->unidad;
         $this->marca = $rs->fields[7] ;  
         $this->marca = (string)$this->marca;
         $this->cantidad = $rs->fields[8] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->solicitado = $rs->fields[9] ;  
         $this->solicitado = (strpos(strtolower($this->solicitado), "e")) ? (float)$this->solicitado : $this->solicitado; 
         $this->solicitado = (string)$this->solicitado;
         $this->ultimo_costo = $rs->fields[10] ;  
         $this->ultimo_costo = (strpos(strtolower($this->ultimo_costo), "e")) ? (float)$this->ultimo_costo : $this->ultimo_costo; 
         $this->ultimo_costo = (string)$this->ultimo_costo;
         $this->mejorprecio = $rs->fields[11] ;  
         $this->mejorprecio = (strpos(strtolower($this->mejorprecio), "e")) ? (float)$this->mejorprecio : $this->mejorprecio; 
         $this->mejorprecio = (string)$this->mejorprecio;
         $this->prov_mejor = $rs->fields[12] ;  
         $this->prov_mejor = (string)$this->prov_mejor;
         $this->orden_servicio = $rs->fields[13] ;  
         $this->idarticulo = $rs->fields[14] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->id = $rs->fields[15] ;  
         $this->id = (string)$this->id;
         $this->art_req_id = $rs->fields[16] ;  
         $this->art_req_id = (string)$this->art_req_id;
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - unidad
         $this->look_unidad = $this->unidad; 
         $this->Lookup->lookup_unidad($this->look_unidad, $this->unidad) ; 
         $this->look_unidad = ($this->look_unidad == "&nbsp;") ? "" : $this->look_unidad; 
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         //----- lookup - prov_mejor
         $this->look_prov_mejor = $this->prov_mejor; 
         $this->Lookup->lookup_prov_mejor($this->look_prov_mejor, $this->prov_mejor) ; 
         $this->look_prov_mejor = ($this->look_prov_mejor == "&nbsp;") ? "" : $this->look_prov_mejor; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  $_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro']='off';


$diferencia=($this->mejorprecio -$this->ultimo_costo )/$this->mejorprecio ;

if($diferencia > 0 and $this->mejorprecio  > 0)
	{
		if($diferencia>0.20)
			{
				$this->NM_field_style["mejorprecio"] = "background-color:#ff0033;font-size:15px;color:#000000;font-family:arial;font-weight:sans-serif;";
			}
	}

if($diferencia < 0 and $this->mejorprecio  > 0 )
	{
		if($diferencia<-0.20)
		{
			$this->NM_field_style["mejorprecio"] = "background-color:#66cc00;font-size:15px;color:#000000;font-family:arial;font-weight:sans-serif;";
		}
}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</requisiciones_para_tramitar_no_agrupado>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['embutida'])
      { 
          if (!$this->New_Format)
          {
              $this->xml_registro = "";
          }
          $_SESSION['scriptcase']['export_return'] = $this->xml_registro;
      }
      else
      { 
          fwrite($xml_f, "</root>");
          fclose($xml_f);
          if ($this->Grava_view)
          {
             fwrite($xml_v, "</root>");
             fclose($xml_v);
          }
          if ($this->Tem_xml_res)
          { 
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "requisiciones_para_tramitar_no_agrupado_res_xml.class.php");
              $this->Res = new requisiciones_para_tramitar_no_agrupado_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Xml_password != "" || $this->Tem_xml_res)
          { 
              $str_zip    = "";
              $Parm_pass  = ($this->Xml_password != "") ? " -p" : "";
              $Zip_f      = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input  = (FALSE !== strpos($this->Xml_f, ' ')) ? " \"" . $this->Xml_f . "\"" :  $this->Xml_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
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
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
              unlink($Arq_input);
              $this->Arquivo = $this->Arq_zip;
              $this->Xml_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
              if ($this->Tem_xml_res)
              { 
                  $str_zip   = "";
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_file']['xml'];
                  $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_file']['xml']);
              }
              if ($this->Grava_view)
              {
                  $str_zip    = "";
                  $xml_view_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view;
                  $zip_view_f = str_replace(".zip", "_view.zip", $this->Zip_f);
                  $zip_arq_v  = str_replace(".zip", "_view.zip", $this->Arq_zip);
                  $Zip_f      = (FALSE !== strpos($zip_view_f, ' ')) ? " \"" . $zip_view_f . "\"" :  $zip_view_f;
                  $Arq_input  = (FALSE !== strpos($xml_view_ff, ' ')) ? " \"" . $xml_view_f . "\"" :  $xml_view_f;
                  if (is_file($Zip_f)) {
                      unlink($Zip_f);
                  }
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      chdir($this->Ini->path_third . "/zip/windows");
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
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
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      chdir($this->Ini->path_third . "/zip/mac/bin");
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                  unlink($Arq_input);
                  $this->Arquivo_view = $zip_arq_v;
                  if ($this->Tem_xml_res)
                  { 
                      $str_zip   = "";
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_file']['view'];
                      $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                      if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                      {
                          $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         nmgp_Form_Num_Val($this->look_subcentro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_subcentro))
         {
             $this->look_subcentro = sc_convert_encoding($this->look_subcentro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro"; 
         }
         else
         {
             $SC_Label = "subcentro"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_subcentro) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_subcentro) . "\"";
         }
   }
   //----- requ
   function NM_export_requ()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->requ))
         {
             $this->requ = sc_convert_encoding($this->requ, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['requ'])) ? $this->New_label['requ'] : "Requ"; 
         }
         else
         {
             $SC_Label = "requ"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->requ) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->requ) . "\"";
         }
   }
   //----- ref
   function NM_export_ref()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ref))
         {
             $this->ref = sc_convert_encoding($this->ref, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['ref'])) ? $this->New_label['ref'] : "Ref"; 
         }
         else
         {
             $SC_Label = "ref"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ref) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ref) . "\"";
         }
   }
   //----- nombre
   function NM_export_nombre()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nombre))
         {
             $this->nombre = sc_convert_encoding($this->nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
         }
         else
         {
             $SC_Label = "nombre"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nombre) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nombre) . "\"";
         }
   }
   //----- grupo
   function NM_export_grupo()
   {
         nmgp_Form_Num_Val($this->look_grupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_grupo))
         {
             $this->look_grupo = sc_convert_encoding($this->look_grupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo"; 
         }
         else
         {
             $SC_Label = "grupo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_grupo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_grupo) . "\"";
         }
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         nmgp_Form_Num_Val($this->look_subgrupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_subgrupo))
         {
             $this->look_subgrupo = sc_convert_encoding($this->look_subgrupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subgrupo"; 
         }
         else
         {
             $SC_Label = "subgrupo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_subgrupo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_subgrupo) . "\"";
         }
   }
   //----- unidad
   function NM_export_unidad()
   {
         nmgp_Form_Num_Val($this->look_unidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_unidad))
         {
             $this->look_unidad = sc_convert_encoding($this->look_unidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['unidad'])) ? $this->New_label['unidad'] : "Und."; 
         }
         else
         {
             $SC_Label = "unidad"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_unidad) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_unidad) . "\"";
         }
   }
   //----- marca
   function NM_export_marca()
   {
         nmgp_Form_Num_Val($this->look_marca, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_marca))
         {
             $this->look_marca = sc_convert_encoding($this->look_marca, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
         }
         else
         {
             $SC_Label = "marca"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_marca) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_marca) . "\"";
         }
   }
   //----- cantidad
   function NM_export_cantidad()
   {
             nmgp_Form_Num_Val($this->cantidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cantidad'])) ? $this->New_label['cantidad'] : "Cant.Emp."; 
         }
         else
         {
             $SC_Label = "cantidad"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cantidad) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cantidad) . "\"";
         }
   }
   //----- solicitado
   function NM_export_solicitado()
   {
             nmgp_Form_Num_Val($this->solicitado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['solicitado'])) ? $this->New_label['solicitado'] : "Cant. Sol."; 
         }
         else
         {
             $SC_Label = "solicitado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->solicitado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->solicitado) . "\"";
         }
   }
   //----- ultimo_costo
   function NM_export_ultimo_costo()
   {
             nmgp_Form_Num_Val($this->ultimo_costo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['ultimo_costo'])) ? $this->New_label['ultimo_costo'] : "Ultimo Costo"; 
         }
         else
         {
             $SC_Label = "ultimo_costo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ultimo_costo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ultimo_costo) . "\"";
         }
   }
   //----- mejorprecio
   function NM_export_mejorprecio()
   {
             nmgp_Form_Num_Val($this->mejorprecio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mejorprecio'])) ? $this->New_label['mejorprecio'] : "Mejor Precio"; 
         }
         else
         {
             $SC_Label = "mejorprecio"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mejorprecio) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mejorprecio) . "\"";
         }
   }
   //----- prov_mejor
   function NM_export_prov_mejor()
   {
         nmgp_Form_Num_Val($this->look_prov_mejor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_prov_mejor))
         {
             $this->look_prov_mejor = sc_convert_encoding($this->look_prov_mejor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['prov_mejor'])) ? $this->New_label['prov_mejor'] : "Mejor Prov."; 
         }
         else
         {
             $SC_Label = "prov_mejor"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_prov_mejor) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_prov_mejor) . "\"";
         }
   }
   //----- orden_servicio
   function NM_export_orden_servicio()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->orden_servicio))
         {
             $this->orden_servicio = sc_convert_encoding($this->orden_servicio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['orden_servicio'])) ? $this->New_label['orden_servicio'] : "ODS"; 
         }
         else
         {
             $SC_Label = "orden_servicio"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->orden_servicio) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->orden_servicio) . "\"";
         }
   }

   //----- 
   function trata_dados($conteudo)
   {
      $str_temp =  $conteudo;
      $str_temp =  str_replace("<br />", "",  $str_temp);
      $str_temp =  str_replace("&", "&amp;",  $str_temp);
      $str_temp =  str_replace("<", "&lt;",   $str_temp);
      $str_temp =  str_replace(">", "&gt;",   $str_temp);
      $str_temp =  str_replace("'", "&apos;", $str_temp);
      $str_temp =  str_replace('"', "&quot;",  $str_temp);
      $str_temp =  str_replace('(', "_",  $str_temp);
      $str_temp =  str_replace(')', "",  $str_temp);
      return ($str_temp);
   }

   function clear_tag(&$conteudo)
   {
      $out = (is_numeric(substr($conteudo, 0, 1)) || substr($conteudo, 0, 1) == "") ? "_" : "";
      $str_temp = "abcdefghijklmnopqrstuvwxyz0123456789";
      for ($i = 0; $i < strlen($conteudo); $i++)
      {
          $char = substr($conteudo, $i, 1);
          $ok = false;
          for ($z = 0; $z < strlen($str_temp); $z++)
          {
              if (strtolower($char) == substr($str_temp, $z, 1))
              {
                  $ok = true;
                  break;
              }
          }
          $out .= ($ok) ? $char : "_";
      }
      $conteudo = $out;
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>PLANEAR COMPRA :: XML</TITLE>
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
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">XML</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo_view ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="requisiciones_para_tramitar_no_agrupado_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="requisiciones_para_tramitar_no_agrupado"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_no_agrupado']['xml_return']); ?>"> 
</FORM> 
</BODY>
</HTML>
<?php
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
function actualizar_bandera($articuloprod, $codigoc, $id_req)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro']='off';
			
 
      $nm_select = "select idrequi,id,centrocosto from articulo_req where bandera='E' and producto = $articuloprod AND idrequi = $id_req"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsreqarticulo = array();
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
                        $this->dsreqarticulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsreqarticulo = false;
          $this->dsreqarticulo_erro = $this->Db->ErrorMsg();
      } 
;


$codigosid = count($this->dsreqarticulo );

for($y=0;$y<$codigosid;$y++) {

	$temporal=$this->dsreqarticulo[$y][0];
	
	$tmpid=$this->dsreqarticulo[$y][1];
	
	if($temporal != 0) {
		
		
     $nm_select = "UPDATE articulo_req SET bandera='$codigoc',contadorbandera=0,cant_pendiente=0 			WHERE id = $tmpid"; 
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

		
     $nm_select = "UPDATE requisiciones SET estado = 3 WHERE id = $temporal"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function actualizar_calculos_oc($numorden)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		SUM((cantidad*valor) -dscto +iva),
		SUM(cantidad*valor),
		SUM(dscto),
		SUM(iva),
		SUM(cantidad) 
	FROM 
		detalle_orden_compra WHERE id_ordenc = $numorden"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

 $totalorden = ($this->dataset[0][0]);
 $sub_total= ($this->dataset[0][1]);
 $descuentos= ($this->dataset[0][2]);
 $impuestoiva=($this->dataset[0][3]);
 $item= ($this->dataset[0][4]); 


     $nm_select = "UPDATE orden_compra SET total = $totalorden, subtotal = $sub_total, descuento=$descuentos, iva=$impuestoiva ,cant_items = $item   WHERE id = $numorden"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function actualizar_presupuesto($art_rec, $req_id)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT orden_servicio FROM requisiciones WHERE id=$req_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                        $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dsr )){

	$ods_id=$this->dsr[0][0];

	 
      $nm_select = "SELECT id  FROM presupuesto_ods WHERE idpresupuesto_ot = $ods_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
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
                        $this->dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsn = false;
          $this->dsn_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsn )){

		$presupuesto_id = $this->dsn[0][0];

		 
      $nm_select = "SELECT producto, cantidad FROM articulo_req WHERE idrequi = $req_id and producto = $art_rec"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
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
                        $this->dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->dsf )){


			foreach($this->dsf  as $value){

				$art_r = $value[0];

				$cant_r = $value[1];


				 
      $nm_select = "
			SELECT 
				saldo_cant,
				cant
			FROM 
				presupuesto_detalle_ods 
			WHERE 
				articulo = $art_r AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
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
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
;

				if(!empty($this->dss )){

					$cant_saldo = $this->dss[0][0];

					$this->cantidad = $this->dss[0][1];


					if($this->cantidad >= $cant_r){

						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $cant_r WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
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


					}else{


						$restante = $cant_r - $this->cantidad;

						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $this->cantidad WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 1"; 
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


						
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $restante WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 2"; 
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
				}else{
					
     $nm_select = "UPDATE presupuesto_detalle_ods SET saldo_cant = saldo_cant + $cant_r WHERE articulo = $art_r  			AND id_presupuesto_ot = $presupuesto_id AND bandera = 2"; 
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

		}
	}
}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function buscar_precio_iva_art($productoart, $id_proveeart)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
if (!isset($_SESSION['prospecto'])) {$_SESSION['prospecto'] = "";}
if (!isset($this->sc_temp_prospecto)) {$this->sc_temp_prospecto = (isset($_SESSION['prospecto'])) ? $_SESSION['prospecto'] : "";}
  
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro']='off';

$outiva=iva_articulo($productoart,'iva_compra');

	
 
      $nm_select = "select valor from proyecto_detalleoc,proyecto_orden_compra 
where id_proyectoc=$this->sc_temp_prospecto and estado=1 and articulo=$productoart and proveedor=$id_proveeart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs = array();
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
                        $this->rs[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs = false;
          $this->rs_erro = $this->Db->ErrorMsg();
      } 
;


if (isset($this->rs[0][0]))     
{
    $outvalor = $this->rs[0][0];
}
		else     
{
	$outvalor = 0;
}

 
      $nm_select = "select dscto from articulo_proveedor where cod_provee=$id_proveeart and codarticulo_interno=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctop = array();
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
                        $this->dsctop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctop = false;
          $this->dsctop_erro = $this->Db->ErrorMsg();
      } 
;
$dscto_new_oc=$this->dsctop[0][0];
if($dscto_new_oc > 0){
	$valordscto=$this->dsctop[0][0];
}else{
	
	$valordscto=0;
}

return array ($outiva,$outvalor,$valordscto);
if (isset($this->sc_temp_prospecto)) {$_SESSION['prospecto'] = $this->sc_temp_prospecto;}
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function calculos($quanty, $valorartprovee, $descuentoprovee, $ivacobradoart)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  
$dsctototal =(($quanty*$valorartprovee)*$descuentoprovee)/100;

$resuliva   =((($quanty*$valorartprovee) - $dsctototal)*$ivacobradoart/100);

$totalcampo =((($quanty*$valorartprovee)-$dsctototal)+$resuliva);


return array ($dsctototal,$resuliva,$totalcampo);

$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
function update_bandera($ident, $idoc, $cant_comprar)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'on';
  

     $nm_select = "UPDATE articulo_req SET contadorbandera = 0, ordenid = $idoc, cant_pendiente=$cant_comprar WHERE id = $ident"; 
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
$_SESSION['scriptcase']['requisiciones_para_tramitar_no_agrupado']['contr_erro'] = 'off';
}
}

?>

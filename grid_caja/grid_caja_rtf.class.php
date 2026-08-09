<?php

class grid_caja_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
      $this->Texto_tag = "";
   }

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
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
                   nm_limpa_str_grid_caja($cadapar[1]);
                   nm_protect_num_grid_caja($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_caja']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($verfecha)) 
      {
          $_SESSION['verfecha'] = $verfecha;
          nm_limpa_str_grid_caja($_SESSION["verfecha"]);
      }
      if (isset($vercentro)) 
      {
          $_SESSION['vercentro'] = $vercentro;
          nm_limpa_str_grid_caja($_SESSION["vercentro"]);
      }
      if (isset($verptv)) 
      {
          $_SESSION['verptv'] = $verptv;
          nm_limpa_str_grid_caja($_SESSION["verptv"]);
      }
      if (isset($varusuario)) 
      {
          $_SESSION['varusuario'] = $varusuario;
          nm_limpa_str_grid_caja($_SESSION["varusuario"]);
      }
      if (isset($vartipomov)) 
      {
          $_SESSION['vartipomov'] = $vartipomov;
          nm_limpa_str_grid_caja($_SESSION["vartipomov"]);
      }
      if (isset($glo_cant_pos)) 
      {
          $_SESSION['glo_cant_pos'] = $glo_cant_pos;
          nm_limpa_str_grid_caja($_SESSION["glo_cant_pos"]);
      }
      if (isset($glo_cant_neg)) 
      {
          $_SESSION['glo_cant_neg'] = $glo_cant_neg;
          nm_limpa_str_grid_caja($_SESSION["glo_cant_neg"]);
      }
      if (isset($glo_actual)) 
      {
          $_SESSION['glo_actual'] = $glo_actual;
          nm_limpa_str_grid_caja($_SESSION["glo_actual"]);
      }
      if (isset($glo_saldo_anterior)) 
      {
          $_SESSION['glo_saldo_anterior'] = $glo_saldo_anterior;
          nm_limpa_str_grid_caja($_SESSION["glo_saldo_anterior"]);
      }
      if (isset($glo_existe)) 
      {
          $_SESSION['glo_existe'] = $glo_existe;
          nm_limpa_str_grid_caja($_SESSION["glo_existe"]);
      }
      if (isset($consolidado_mov)) 
      {
          $_SESSION['consolidado_mov'] = $consolidado_mov;
          nm_limpa_str_grid_caja($_SESSION["consolidado_mov"]);
      }
      if (isset($retorno_vacio)) 
      {
          $_SESSION['retorno_vacio'] = $retorno_vacio;
          nm_limpa_str_grid_caja($_SESSION["retorno_vacio"]);
      }
      if (isset($nit_emp)) 
      {
          $_SESSION['nit_emp'] = $nit_emp;
          nm_limpa_str_grid_caja($_SESSION["nit_emp"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_caja_total.class.php"); 
      $this->Tot      = new grid_caja_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][1];
          $this->sum_entrada = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][2];
          $this->sum_entrada_t = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][3];
          $this->sum_otros = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][4];
          $this->sum_salida = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][5];
          $this->sum_nota_cre = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][6];
          $this->sum_anuladas = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['tot_geral'][7];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_caja']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_caja";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_caja.rtf";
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
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_caja']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_caja']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_caja']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->centro_costo = $Busca_temp['centro_costo']; 
          $tmp_pos = strpos($this->centro_costo, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro_costo))
          {
              $this->centro_costo = substr($this->centro_costo, 0, $tmp_pos);
          }
          $this->idcaja_ptv = $Busca_temp['idcaja_ptv']; 
          $tmp_pos = strpos($this->idcaja_ptv, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcaja_ptv))
          {
              $this->idcaja_ptv = substr($this->idcaja_ptv, 0, $tmp_pos);
          }
          $this->usuario = $Busca_temp['usuario']; 
          $tmp_pos = strpos($this->usuario, "##@@");
          if ($tmp_pos !== false && !is_array($this->usuario))
          {
              $this->usuario = substr($this->usuario, 0, $tmp_pos);
          }
          $this->tipo_mov = $Busca_temp['tipo_mov']; 
          $tmp_pos = strpos($this->tipo_mov, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_mov))
          {
              $this->tipo_mov = substr($this->tipo_mov, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'on';
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
if (!isset($_SESSION['consolidado_mov'])) {$_SESSION['consolidado_mov'] = "";}
if (!isset($this->sc_temp_consolidado_mov)) {$this->sc_temp_consolidado_mov = (isset($_SESSION['consolidado_mov'])) ? $_SESSION['consolidado_mov'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['vartipomov'])) {$_SESSION['vartipomov'] = "";}
if (!isset($this->sc_temp_vartipomov)) {$this->sc_temp_vartipomov = (isset($_SESSION['vartipomov'])) ? $_SESSION['vartipomov'] : "";}
if (!isset($_SESSION['varusuario'])) {$_SESSION['varusuario'] = "";}
if (!isset($this->sc_temp_varusuario)) {$this->sc_temp_varusuario = (isset($_SESSION['varusuario'])) ? $_SESSION['varusuario'] : "";}
if (!isset($_SESSION['verptv'])) {$_SESSION['verptv'] = "";}
if (!isset($this->sc_temp_verptv)) {$this->sc_temp_verptv = (isset($_SESSION['verptv'])) ? $_SESSION['verptv'] : "";}
if (!isset($_SESSION['vercentro'])) {$_SESSION['vercentro'] = "";}
if (!isset($this->sc_temp_vercentro)) {$this->sc_temp_vercentro = (isset($_SESSION['vercentro'])) ? $_SESSION['vercentro'] : "";}
if (!isset($_SESSION['glo_saldo_anterior'])) {$_SESSION['glo_saldo_anterior'] = "";}
if (!isset($this->sc_temp_glo_saldo_anterior)) {$this->sc_temp_glo_saldo_anterior = (isset($_SESSION['glo_saldo_anterior'])) ? $_SESSION['glo_saldo_anterior'] : "";}
if (!isset($_SESSION['glo_actual'])) {$_SESSION['glo_actual'] = "";}
if (!isset($this->sc_temp_glo_actual)) {$this->sc_temp_glo_actual = (isset($_SESSION['glo_actual'])) ? $_SESSION['glo_actual'] : "";}
if (!isset($_SESSION['glo_cant_neg'])) {$_SESSION['glo_cant_neg'] = "";}
if (!isset($this->sc_temp_glo_cant_neg)) {$this->sc_temp_glo_cant_neg = (isset($_SESSION['glo_cant_neg'])) ? $_SESSION['glo_cant_neg'] : "";}
if (!isset($_SESSION['glo_cant_pos'])) {$_SESSION['glo_cant_pos'] = "";}
if (!isset($this->sc_temp_glo_cant_pos)) {$this->sc_temp_glo_cant_pos = (isset($_SESSION['glo_cant_pos'])) ? $_SESSION['glo_cant_pos'] : "";}
 $this->sc_temp_glo_cant_pos=0;
$this->sc_temp_glo_cant_neg=0;
$this->sc_temp_glo_actual=0;
$this->sc_temp_glo_saldo_anterior=0;

if($this->sc_temp_vercentro>0){
	$cad = " and centro_costo=$this->sc_temp_vercentro ";

}else{
	$cad ='';
}

if($this->sc_temp_verptv>0){
	$cad = " and idcaja_ptv = $this->sc_temp_verptv ";	
}

if($this->sc_temp_varusuario<>''){
	
	$cad1 = " and usuario='$this->sc_temp_varusuario' ";

}else{
	$cad1 ='';
}

if($this->sc_temp_vartipomov>0){
	$cad2 = " and tipo_mov=$this->sc_temp_vartipomov ";

}else{
	$cad2 ='';
}

$busqueda=$this->sc_where_atual ;
$sql='SELECT  id_caja,fecha FROM caja '.$this->sc_where_atual .' and anulado=0 and medio in (1,7) ORDER BY fecha limit 1';
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
if(!empty($this->dataset[0][0])){
	$this->sc_temp_glo_existe = $this->dataset[0][0];
	$_fechaopera = $this->nm_conv_data_db($this->dataset[0][1], "aaaa-mm-dd", "db_format");


	 
      $nm_select = "SELECT REPLACE(REPLACE(REPLACE(FORMAT(sum(valor),2), \".\", \"@\"), \",\", \".\"), \"@\", \",\") as expr1,
	COALESCE(sum(valor),0)
	FROM caja WHERE anulado=0 and medio in (1,7) and (fecha < '".$_fechaopera."') $cad $cad1 $cad2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dop = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dop = false;
          $this->dop_erro = $this->Db->ErrorMsg();
      } 
;
	$_anterior_n = empty($this->dop[0][0]) ? 0 : $this->dop[0][0];
	$_anterior=$this->dop[0][1];
	$this->sc_temp_glo_saldo_anterior = empty($this->dop[0][1]) ? 0 : $this->dop[0][1];

	 
      $nm_select = "SELECT  REPLACE(REPLACE(REPLACE(FORMAT(sum(case when valor >0 then valor else 0 end),2), \".\", \"@\"), \",\", \".\"), \"@\", 	\",\") as prod_1_count,
	 REPLACE(REPLACE(REPLACE(FORMAT(sum(case when valor < 0 then valor else 0 end),2), \".\", \"@\"), \",\", \".\"), \"@\", \",\") as prod_2_count,
	(sum(case when valor > 0 then valor else 0 end) + sum(case when valor < 0 then valor else 0 end))  as saldo
	FROM caja $busqueda and anulado = 0 and medio in (1,7)  ORDER BY fecha "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datasal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datasal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datasal = false;
          $this->datasal_erro = $this->Db->ErrorMsg();
      } 
;

	$this->sc_temp_glo_cant_pos = empty($this->datasal[0][0]) ? 0 : $this->datasal[0][0];
	$this->sc_temp_glo_cant_neg = empty($this->datasal[0][1]) ? 0 : $this->datasal[0][1];
	$sal_mov = empty($this->datasal[0][2]) ? 0 : $this->datasal[0][2];

	$this->sc_temp_glo_actual=number_format(($sal_mov+$_anterior),2,",",".");



	$this->sc_temp_consolidado_mov=' Saldo anterior = '.$_anterior_n.' --> Mov. Entrada= '.$this->sc_temp_glo_cant_pos.' --> Mov. Salidas = '. $this->sc_temp_glo_cant_neg.' --> Saldo actual = '.$this->sc_temp_glo_actual;

	$this->sc_temp_retorno_vacio='false';
}else{
	$this->sc_temp_retorno_vacio='true';
	$this->sc_temp_glo_cant_pos=0;
	$this->sc_temp_glo_cant_neg=0;
	$this->sc_temp_glo_actual=0;
	$this->sc_temp_glo_saldo_anterior=0;
	$this->sc_temp_consolidado_mov='';
}
if (isset($this->sc_temp_glo_cant_pos)) {$_SESSION['glo_cant_pos'] = $this->sc_temp_glo_cant_pos;}
if (isset($this->sc_temp_glo_cant_neg)) {$_SESSION['glo_cant_neg'] = $this->sc_temp_glo_cant_neg;}
if (isset($this->sc_temp_glo_actual)) {$_SESSION['glo_actual'] = $this->sc_temp_glo_actual;}
if (isset($this->sc_temp_glo_saldo_anterior)) {$_SESSION['glo_saldo_anterior'] = $this->sc_temp_glo_saldo_anterior;}
if (isset($this->sc_temp_vercentro)) {$_SESSION['vercentro'] = $this->sc_temp_vercentro;}
if (isset($this->sc_temp_verptv)) {$_SESSION['verptv'] = $this->sc_temp_verptv;}
if (isset($this->sc_temp_varusuario)) {$_SESSION['varusuario'] = $this->sc_temp_varusuario;}
if (isset($this->sc_temp_vartipomov)) {$_SESSION['vartipomov'] = $this->sc_temp_vartipomov;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_consolidado_mov)) {$_SESSION['consolidado_mov'] = $this->sc_temp_consolidado_mov;}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
$_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha2'])) ? $this->New_label['fecha2'] : "Fecha"; 
          if ($Cada_col == "fecha2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['centro_costo'])) ? $this->New_label['centro_costo'] : "Sede"; 
          if ($Cada_col == "centro_costo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro"; 
          if ($Cada_col == "subcentro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tercero'])) ? $this->New_label['tercero'] : "Tercero"; 
          if ($Cada_col == "tercero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_mov'])) ? $this->New_label['tipo_mov'] : "Mov."; 
          if ($Cada_col == "tipo_mov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['medio'])) ? $this->New_label['medio'] : "Medio"; 
          if ($Cada_col == "medio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Usuario"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['factura'])) ? $this->New_label['factura'] : "Fact."; 
          if ($Cada_col == "factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cod_documento'])) ? $this->New_label['cod_documento'] : "Doc."; 
          if ($Cada_col == "cod_documento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['entrada'])) ? $this->New_label['entrada'] : "Ent. Efec $"; 
          if ($Cada_col == "entrada" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['entrada_t'])) ? $this->New_label['entrada_t'] : "Ent. Tarj. $"; 
          if ($Cada_col == "entrada_t" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['comp'])) ? $this->New_label['comp'] : "Comp."; 
          if ($Cada_col == "comp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['otros'])) ? $this->New_label['otros'] : "Otros $"; 
          if ($Cada_col == "otros" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['salida'])) ? $this->New_label['salida'] : "Salida $"; 
          if ($Cada_col == "salida" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nota_cre'])) ? $this->New_label['nota_cre'] : "Redimido $"; 
          if ($Cada_col == "nota_cre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['anuladas'])) ? $this->New_label['anuladas'] : "Anuladas $"; 
          if ($Cada_col == "anuladas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['acum'])) ? $this->New_label['acum'] : "Saldo. $"; 
          if ($Cada_col == "acum" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_caja'])) ? $this->New_label['id_caja'] : "Id Caja"; 
          if ($Cada_col == "id_caja" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),(fecha),102), '.', '-') + ' ' + convert(char(8),(fecha),20) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, str_replace (convert(char(10),date(fecha),102), '.', '-') + ' ' + convert(char(8),date(fecha),20) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT (fecha) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, date(fecha) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),(fecha),121) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, convert(char(23),date(fecha),121) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT (fecha) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, date(fecha) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND((fecha), YEAR TO FRACTION) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, EXTEND(date(fecha), YEAR TO DAY) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT (fecha) as fecha2, centro_costo, subcentro, tipo_mov, medio, usuario, factura, cod_documento, id_caja, date(fecha) as fecha, if(anulado=0 and medio IN (1,7),valor,0) as valor, anulado, idcaja_ptv from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['order_grid'];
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
         $this->fecha2 = $rs->fields[0] ;  
         $this->centro_costo = $rs->fields[1] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->subcentro = $rs->fields[2] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->tipo_mov = $rs->fields[3] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->medio = $rs->fields[4] ;  
         $this->medio = (string)$this->medio;
         $this->usuario = $rs->fields[5] ;  
         $this->factura = $rs->fields[6] ;  
         $this->factura = (string)$this->factura;
         $this->cod_documento = $rs->fields[7] ;  
         $this->id_caja = $rs->fields[8] ;  
         $this->id_caja = (string)$this->id_caja;
         $this->fecha = $rs->fields[9] ;  
         $this->valor = $rs->fields[10] ;  
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->anulado = $rs->fields[11] ;  
         $this->anulado = (string)$this->anulado;
         $this->idcaja_ptv = $rs->fields[12] ;  
         $this->idcaja_ptv = (string)$this->idcaja_ptv;
   $_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php

$_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'off';
      }
      $this->acum = 0;
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->fecha2 = $rs->fields[0] ;  
         $this->centro_costo = $rs->fields[1] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->subcentro = $rs->fields[2] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->tipo_mov = $rs->fields[3] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->medio = $rs->fields[4] ;  
         $this->medio = (string)$this->medio;
         $this->usuario = $rs->fields[5] ;  
         $this->factura = $rs->fields[6] ;  
         $this->factura = (string)$this->factura;
         $this->cod_documento = $rs->fields[7] ;  
         $this->id_caja = $rs->fields[8] ;  
         $this->id_caja = (string)$this->id_caja;
         $this->fecha = $rs->fields[9] ;  
         $this->valor = $rs->fields[10] ;  
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->anulado = $rs->fields[11] ;  
         $this->anulado = (string)$this->anulado;
         $this->idcaja_ptv = $rs->fields[12] ;  
         $this->idcaja_ptv = (string)$this->idcaja_ptv;
         //----- lookup - centro_costo
         $this->look_centro_costo = $this->centro_costo; 
         $this->Lookup->lookup_centro_costo($this->look_centro_costo, $this->centro_costo) ; 
         $this->look_centro_costo = ($this->look_centro_costo == "&nbsp;") ? "" : $this->look_centro_costo; 
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         //----- lookup - tipo_mov
         $this->look_tipo_mov = $this->tipo_mov; 
         $this->Lookup->lookup_tipo_mov($this->look_tipo_mov, $this->tipo_mov) ; 
         $this->look_tipo_mov = ($this->look_tipo_mov == "&nbsp;") ? "" : $this->look_tipo_mov; 
         //----- lookup - medio
         $this->look_medio = $this->medio; 
         $this->Lookup->lookup_medio($this->look_medio, $this->medio) ; 
         $this->look_medio = ($this->look_medio == "&nbsp;") ? "" : $this->look_medio; 
         //----- lookup - factura
         $this->look_factura = $this->factura; 
         $this->Lookup->lookup_factura($this->look_factura, $this->factura) ; 
         $this->look_factura = ($this->look_factura == "&nbsp;") ? "" : $this->look_factura; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_saldo_anterior'])) {$_SESSION['glo_saldo_anterior'] = "";}
if (!isset($this->sc_temp_glo_saldo_anterior)) {$this->sc_temp_glo_saldo_anterior = (isset($_SESSION['glo_saldo_anterior'])) ? $_SESSION['glo_saldo_anterior'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
 $_SESSION['scriptcase']['grid_caja']['contr_erro']='off';

if($this->sc_temp_retorno_vacio='false'){
	if($this->id_caja ==$this->sc_temp_glo_existe){
		$this->acum =$this->acum +$this->sc_temp_glo_saldo_anterior;
	}
}

if($this->valor <0){

	$this->salida =abs($this->valor );
	$this->entrada =0;
	$this->nota_cre =0;
	$this->anuladas =0;
	$this->entrada_t =0;
	$this->otros =0;

}else{
	 
      $nm_select = "select m.valor from caja as m where m.id_caja = $this->id_caja  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsa = array();
     if ($this->id_caja !== "")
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
                        $this->dsa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsa = false;
          $this->dsa_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$vc=$this->dsa[0][0];

	switch($this->medio ){
		case 1:
			$this->entrada =abs($this->valor );
			$this->salida =0;
			$this->nota_cre =0;
			$this->anuladas =0;
			$this->entrada_t =0;
			$this->otros =0;
			break;
		case ($this->medio ==2 || $this->medio ==4 || $this->medio ==7):

			$this->entrada_t =abs($vc);
			$this->salida =0;
			$this->nota_cre =0;
			$this->anuladas =0;
			$this->entrada =0;
			$this->otros =0;
			break;
		case ($this->medio ==5 || $this->medio ==6):
			$this->entrada_t =0;
			$this->salida =0;
			$this->nota_cre =abs($vc);
			$this->anuladas =0;
			$this->entrada =0;
			$this->otros =0;
			break;
		default :
			$this->entrada_t =0;
			$this->salida =0;
			$this->nota_cre =0;
			$this->anuladas =0;
			$this->entrada =0;
			$this->otros =abs($vc);
			break;
	}

}

if($this->anulado ==1){
	 
      $nm_select = "select m.valor from caja as m where m.id_caja = $this->id_caja  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsa = array();
     if ($this->id_caja !== "")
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
                        $this->dsa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsa = false;
          $this->dsa_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->nota_cre =0;
	$this->salida =0;
	$this->entrada =0;
	$this->anuladas =abs($this->dsa[0][0]);
	$this->entrada_t =0;
	$this->otros =0;
}	


$this->tercero ='';

switch ($this->tipo_mov ) {

	case 5:	
			 
      $nm_select = "SELECT CONCAT(c.identificacion, ' - ', c.razon_social)
						FROM clientes c
						JOIN factura_caja f ON c.id_cliente = f.cliente
						WHERE f.id_t = $this->factura  
						"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->factura !== "")
     { 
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
     } 
;
			$this->tercero =$this->ds[0][0];

		
		break;
	case 6:
		
			 
      $nm_select = "select concat(identificacion,' - ',razon_social) from clientes where id_cliente=(select cliente from factura_caja 
		where id_t=$this->factura  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->factura !== "")
     { 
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
     } 
;
			$this->tercero =$this->ds[0][0];
		
		break;
	case 7:
		
			 
      $nm_select = "select concat(identificacion,' - ',razon_social) from clientes where id_cliente=(select cliente from 
		devolucion_venta where id_t=$documento )"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 8:
		
			 
      $nm_select = "select concat(identificacion,' - ',razon_social) from clientes where id_cliente=(select cliente from 
		devolucion_venta where id_t=$documento )"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 11:
		
			 
      $nm_select = "select concat(nit,' - ',razonsocial) from empresa_matriz where codigoempresa=1"; 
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
			$this->tercero =$this->ds[0][0];

		
		break;
	case 12:
		
			 
      $nm_select = "select concat(nit,' - ',razonsocial) from empresa_matriz where codigoempresa=1"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;

	case 19:
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero from           								io_caja where serial='$this->cod_documento' and movimiento =9)"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;

	case ($this->tipo_mov ==20 || $this->tipo_mov == 72 || $this->tipo_mov == 112):
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero from           								io_caja where serial='$this->cod_documento' and movimiento =9)"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;	

	case ($this->tipo_mov ==22 || $this->tipo_mov == 106):
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero from           								io_caja where serial='$this->cod_documento' and movimiento =10)"; 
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
			$this->tercero =$this->ds[0][0];

		
		break;



		break;	

	case 39:
		
			 
      $nm_select = "SELECT concat(identificacion,' - ',razonsocial) FROM terceros WHERE identificacion = '$this->sc_temp_nit_emp'"; 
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
			$this->tercero =$this->ds[0][0];

		
		break;	

	case 66:
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero from           								io_caja where serial='$this->cod_documento' and movimiento =10)"; 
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
			$this->tercero =$this->ds[0][0];

		
		break;	

	case 24:
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero 
		from io_caja where serial='$this->cod_documento')"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 25:
		
			 
      $nm_select = "select concat(identificacion,' - ',razonsocial) from terceros where id=(select tercero from           								io_caja where serial='$this->cod_documento' and movimiento=10 limit 1) "; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 32:
		
			 
      $nm_select = "select concat(nit,' - ',razonsocial) from empresa_matriz where codigoempresa=1"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 45:
		
			 
      $nm_select = "SELECT CONCAT(t.identificacion, ' - ', t.razonsocial)
				FROM terceros t
				JOIN io_caja io ON t.id = io.tercero
				WHERE io.id_caja = $this->cod_documento   AND io.movimiento = 9"; 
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
			$this->tercero =$this->ds[0][0];
		
		break;
	case 46:
		 
      $nm_select = "SELECT CONCAT(t.identificacion, ' - ', t.razonsocial)
				FROM terceros t
				JOIN io_caja io ON t.id = io.tercero
				WHERE io.id_caja = $this->cod_documento   AND io.movimiento = 10"; 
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
			$this->tercero =$this->ds[0][0];
		break;
}




$this->NM_field_style["salida"] = "background-color:#f2f5a9;";

$this->NM_field_style["entrada"] = "background-color:#81f7be;";

$this->NM_field_style["entrada_t"] = "background-color:#81f7be;";

$this->NM_field_style["otros"] = "background-color:#81f7be;";

$this->NM_field_style["nota_cre"] = "background-color:#f7dc6f;";

$this->NM_field_style["anuladas"] = "background-color:#f5a9a9;";


 
      $nm_select = "
select 
IF($this->factura  >0,(SELECT GROUP_CONCAT(v.numero_tarjeta,' ')
	FROM factura_detalle_pago AS v WHERE v.id_factura IN ($this->factura  ) AND v.numero_tarjeta <>'' and 
	medio IN (2,4)),
	(SELECT d.recibo
	FROM  hotel_anticipo_chek AS d WHERE d.anticipoid in 
	(SELECT b.id_caja FROM io_caja AS b WHERE b.serial IN ('$this->cod_documento')) 
	AND d.id_formulario=9)) as vhc
from 
caja
where
id_caja=$this->id_caja  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dst = array();
     if ($this->factura !== "" && $this->factura !== "" && $this->id_caja !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
     } 
;
if(!empty($this->dst )){
	$this->comp =$this->dst[0][0];
}else{
	$this->comp ='';
}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_glo_saldo_anterior)) {$_SESSION['glo_saldo_anterior'] = $this->sc_temp_glo_saldo_anterior;}
$_SESSION['scriptcase']['grid_caja']['contr_erro'] = 'off'; 
         $this->acum += $this->valor;
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fecha2
   function NM_export_fecha2()
   {
             if (substr($this->fecha2, 10, 1) == "-") 
             { 
                 $this->fecha2 = substr($this->fecha2, 0, 10) . " " . substr($this->fecha2, 11);
             } 
             if (substr($this->fecha2, 13, 1) == ".") 
             { 
                $this->fecha2 = substr($this->fecha2, 0, 13) . ":" . substr($this->fecha2, 14, 2) . ":" . substr($this->fecha2, 17);
             } 
             $conteudo_x =  $this->fecha2;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha2, "YYYY-MM-DD HH:II:SS  ");
                 $this->fecha2 = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         $this->fecha2 = NM_charset_to_utf8($this->fecha2);
         $this->fecha2 = str_replace('<', '&lt;', $this->fecha2);
         $this->fecha2 = str_replace('>', '&gt;', $this->fecha2);
         $this->Texto_tag .= "<td>" . $this->fecha2 . "</td>\r\n";
   }
   //----- centro_costo
   function NM_export_centro_costo()
   {
         nmgp_Form_Num_Val($this->look_centro_costo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_centro_costo = NM_charset_to_utf8($this->look_centro_costo);
         $this->look_centro_costo = str_replace('<', '&lt;', $this->look_centro_costo);
         $this->look_centro_costo = str_replace('>', '&gt;', $this->look_centro_costo);
         $this->Texto_tag .= "<td>" . $this->look_centro_costo . "</td>\r\n";
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         nmgp_Form_Num_Val($this->look_subcentro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_subcentro = NM_charset_to_utf8($this->look_subcentro);
         $this->look_subcentro = str_replace('<', '&lt;', $this->look_subcentro);
         $this->look_subcentro = str_replace('>', '&gt;', $this->look_subcentro);
         $this->Texto_tag .= "<td>" . $this->look_subcentro . "</td>\r\n";
   }
   //----- tercero
   function NM_export_tercero()
   {
         $this->tercero = html_entity_decode($this->tercero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tercero = strip_tags($this->tercero);
         $this->tercero = NM_charset_to_utf8($this->tercero);
         $this->tercero = str_replace('<', '&lt;', $this->tercero);
         $this->tercero = str_replace('>', '&gt;', $this->tercero);
         $this->Texto_tag .= "<td>" . $this->tercero . "</td>\r\n";
   }
   //----- tipo_mov
   function NM_export_tipo_mov()
   {
         nmgp_Form_Num_Val($this->look_tipo_mov, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo_mov = NM_charset_to_utf8($this->look_tipo_mov);
         $this->look_tipo_mov = str_replace('<', '&lt;', $this->look_tipo_mov);
         $this->look_tipo_mov = str_replace('>', '&gt;', $this->look_tipo_mov);
         $this->Texto_tag .= "<td>" . $this->look_tipo_mov . "</td>\r\n";
   }
   //----- medio
   function NM_export_medio()
   {
         nmgp_Form_Num_Val($this->look_medio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_medio = NM_charset_to_utf8($this->look_medio);
         $this->look_medio = str_replace('<', '&lt;', $this->look_medio);
         $this->look_medio = str_replace('>', '&gt;', $this->look_medio);
         $this->Texto_tag .= "<td>" . $this->look_medio . "</td>\r\n";
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         $this->usuario = NM_charset_to_utf8($this->usuario);
         $this->usuario = str_replace('<', '&lt;', $this->usuario);
         $this->usuario = str_replace('>', '&gt;', $this->usuario);
         $this->Texto_tag .= "<td>" . $this->usuario . "</td>\r\n";
   }
   //----- factura
   function NM_export_factura()
   {
         nmgp_Form_Num_Val($this->look_factura, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_factura = NM_charset_to_utf8($this->look_factura);
         $this->look_factura = str_replace('<', '&lt;', $this->look_factura);
         $this->look_factura = str_replace('>', '&gt;', $this->look_factura);
         $this->Texto_tag .= "<td>" . $this->look_factura . "</td>\r\n";
   }
   //----- cod_documento
   function NM_export_cod_documento()
   {
         $this->cod_documento = html_entity_decode($this->cod_documento, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cod_documento = strip_tags($this->cod_documento);
         $this->cod_documento = NM_charset_to_utf8($this->cod_documento);
         $this->cod_documento = str_replace('<', '&lt;', $this->cod_documento);
         $this->cod_documento = str_replace('>', '&gt;', $this->cod_documento);
         $this->Texto_tag .= "<td>" . $this->cod_documento . "</td>\r\n";
   }
   //----- entrada
   function NM_export_entrada()
   {
             nmgp_Form_Num_Val($this->entrada, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->entrada = NM_charset_to_utf8($this->entrada);
         $this->entrada = str_replace('<', '&lt;', $this->entrada);
         $this->entrada = str_replace('>', '&gt;', $this->entrada);
         $this->Texto_tag .= "<td>" . $this->entrada . "</td>\r\n";
   }
   //----- entrada_t
   function NM_export_entrada_t()
   {
             nmgp_Form_Num_Val($this->entrada_t, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->entrada_t = NM_charset_to_utf8($this->entrada_t);
         $this->entrada_t = str_replace('<', '&lt;', $this->entrada_t);
         $this->entrada_t = str_replace('>', '&gt;', $this->entrada_t);
         $this->Texto_tag .= "<td>" . $this->entrada_t . "</td>\r\n";
   }
   //----- comp
   function NM_export_comp()
   {
         $this->comp = html_entity_decode($this->comp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->comp = strip_tags($this->comp);
         $this->comp = NM_charset_to_utf8($this->comp);
         $this->comp = str_replace('<', '&lt;', $this->comp);
         $this->comp = str_replace('>', '&gt;', $this->comp);
         $this->Texto_tag .= "<td>" . $this->comp . "</td>\r\n";
   }
   //----- otros
   function NM_export_otros()
   {
             nmgp_Form_Num_Val($this->otros, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->otros = NM_charset_to_utf8($this->otros);
         $this->otros = str_replace('<', '&lt;', $this->otros);
         $this->otros = str_replace('>', '&gt;', $this->otros);
         $this->Texto_tag .= "<td>" . $this->otros . "</td>\r\n";
   }
   //----- salida
   function NM_export_salida()
   {
             nmgp_Form_Num_Val($this->salida, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->salida = NM_charset_to_utf8($this->salida);
         $this->salida = str_replace('<', '&lt;', $this->salida);
         $this->salida = str_replace('>', '&gt;', $this->salida);
         $this->Texto_tag .= "<td>" . $this->salida . "</td>\r\n";
   }
   //----- nota_cre
   function NM_export_nota_cre()
   {
             nmgp_Form_Num_Val($this->nota_cre, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->nota_cre = NM_charset_to_utf8($this->nota_cre);
         $this->nota_cre = str_replace('<', '&lt;', $this->nota_cre);
         $this->nota_cre = str_replace('>', '&gt;', $this->nota_cre);
         $this->Texto_tag .= "<td>" . $this->nota_cre . "</td>\r\n";
   }
   //----- anuladas
   function NM_export_anuladas()
   {
             nmgp_Form_Num_Val($this->anuladas, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->anuladas = NM_charset_to_utf8($this->anuladas);
         $this->anuladas = str_replace('<', '&lt;', $this->anuladas);
         $this->anuladas = str_replace('>', '&gt;', $this->anuladas);
         $this->Texto_tag .= "<td>" . $this->anuladas . "</td>\r\n";
   }
   //----- acum
   function NM_export_acum()
   {
         $acum_save = $this->acum;
             nmgp_Form_Num_Val($this->acum, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->acum = NM_charset_to_utf8($this->acum);
         $this->acum = str_replace('<', '&lt;', $this->acum);
         $this->acum = str_replace('>', '&gt;', $this->acum);
         $this->Texto_tag .= "<td>" . $this->acum . "</td>\r\n";
         $this->acum = $acum_save;
   }
   //----- id_caja
   function NM_export_id_caja()
   {
             nmgp_Form_Num_Val($this->id_caja, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->id_caja = NM_charset_to_utf8($this->id_caja);
         $this->id_caja = str_replace('<', '&lt;', $this->id_caja);
         $this->id_caja = str_replace('>', '&gt;', $this->id_caja);
         $this->Texto_tag .= "<td>" . $this->id_caja . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_caja'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE> MOVIMIENTOS DE  CAJA --> <?php echo $_SESSION['consolidado_mov'] ?>  :: RTF</TITLE>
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
   <td class="scExportTitle" style="height: 25px">RTF</td>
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
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_caja_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_caja"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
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
}

?>

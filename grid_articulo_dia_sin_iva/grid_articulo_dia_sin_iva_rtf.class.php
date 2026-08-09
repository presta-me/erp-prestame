<?php

class grid_articulo_dia_sin_iva_rtf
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
                   nm_limpa_str_grid_articulo_dia_sin_iva($cadapar[1]);
                   nm_protect_num_grid_articulo_dia_sin_iva($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_articulo_dia_sin_iva']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($busca)) 
      {
          $_SESSION['busca'] = $busca;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["busca"]);
      }
      if (isset($id_cambio)) 
      {
          $_SESSION['id_cambio'] = $id_cambio;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["id_cambio"]);
      }
      if (isset($i)) 
      {
          $_SESSION['i'] = $i;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["i"]);
      }
      if (isset($total_chked)) 
      {
          $_SESSION['total_chked'] = $total_chked;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["total_chked"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["usr_empresa"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_grid_articulo_dia_sin_iva($_SESSION["usr_centrocostos"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_articulo_dia_sin_iva_total.class.php"); 
      $this->Tot      = new grid_articulo_dia_sin_iva_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_articulo_dia_sin_iva']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_articulo_dia_sin_iva";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_articulo_dia_sin_iva.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo_dia_sin_iva']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo_dia_sin_iva']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_articulo_dia_sin_iva']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idarticulo = $Busca_temp['idarticulo']; 
          $tmp_pos = strpos($this->idarticulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idarticulo))
          {
              $this->idarticulo = substr($this->idarticulo, 0, $tmp_pos);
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
          $this->iva = $Busca_temp['iva']; 
          $tmp_pos = strpos($this->iva, "##@@");
          if ($tmp_pos !== false && !is_array($this->iva))
          {
              $this->iva = substr($this->iva, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_articulo_dia_sin_iva']['contr_erro'] = 'on';
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['busca'])) {$_SESSION['busca'] = "";}
if (!isset($this->sc_temp_busca)) {$this->sc_temp_busca = (isset($_SESSION['busca'])) ? $_SESSION['busca'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['id_cambio'])) {$_SESSION['id_cambio'] = "";}
if (!isset($this->sc_temp_id_cambio)) {$this->sc_temp_id_cambio = (isset($_SESSION['id_cambio'])) ? $_SESSION['id_cambio'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
 ?>
<style>
	.scGridRefinedSearchPadding{
		
		display: none;
	}
</style>
<?php

$cambioiden=$this->sc_temp_id_cambio;


$this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();

 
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
	if(!empty ($this->dsu )){
	$gr=$this->dsu[0][0];
		if($gr==1){
			$this->sc_temp_busca=" and tipo_art_restaurante = 0 and idarticulo NOT IN (select producto from 
			dia_sin_iva_det where idmaestro=$cambioiden)";
		}else{
			$this->sc_temp_busca=" and tipo_art_restaurante = 0  and centrocost=$this->sc_temp_usr_empresa and idarticulo NOT IN (select producto from 
			dia_sin_iva_det where idmaestro=$cambioiden)";
		}	
	}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_id_cambio)) {$_SESSION['id_cambio'] = $this->sc_temp_id_cambio;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_busca)) {$_SESSION['busca'] = $this->sc_temp_busca;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
$_SESSION['scriptcase']['grid_articulo_dia_sin_iva']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['referencia_anter'])) ? $this->New_label['referencia_anter'] : "Ref."; 
          if ($Cada_col == "referencia_anter" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['parte_numero'])) ? $this->New_label['parte_numero'] : "Parte Numero"; 
          if ($Cada_col == "parte_numero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo"; 
          if ($Cada_col == "grupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['iva'])) ? $this->New_label['iva'] : "IVA"; 
          if ($Cada_col == "iva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subgrupo"; 
          if ($Cada_col == "subgrupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
          if ($Cada_col == "nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
          if ($Cada_col == "marca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['modelo'])) ? $this->New_label['modelo'] : "Modelo"; 
          if ($Cada_col == "modelo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT referencia_anter, parte_numero, grupo, iva, subgrupo, nombre, marca, modelo, idarticulo from (SELECT      idarticulo,     referencia_anter,     grupo,     subgrupo,     nombre,     marca,    parte_numero,    modelo,  (select porcentaje from tabla_iva where id =(select iva_grupo from grupo where idgrupo=grupo)) as iva FROM      articulo where 1 " . $_SESSION['busca'] . "     ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['order_grid'];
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
         $this->referencia_anter = $rs->fields[0] ;  
         $this->parte_numero = $rs->fields[1] ;  
         $this->grupo = $rs->fields[2] ;  
         $this->grupo = (string)$this->grupo;
         $this->iva = $rs->fields[3] ;  
         $this->iva =  str_replace(",", ".", $this->iva);
         $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
         $this->iva = (string)$this->iva;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->nombre = $rs->fields[5] ;  
         $this->marca = $rs->fields[6] ;  
         $this->marca = (string)$this->marca;
         $this->modelo = $rs->fields[7] ;  
         $this->modelo = (string)$this->modelo;
         $this->idarticulo = $rs->fields[8] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->Orig_referencia_anter = $this->referencia_anter;
         $this->Orig_parte_numero = $this->parte_numero;
         $this->Orig_grupo = $this->grupo;
         $this->Orig_iva = $this->iva;
         $this->Orig_subgrupo = $this->subgrupo;
         $this->Orig_nombre = $this->nombre;
         $this->Orig_marca = $this->marca;
         $this->Orig_modelo = $this->modelo;
         $this->Orig_idarticulo = $this->idarticulo;
   $_SESSION['scriptcase']['grid_articulo_dia_sin_iva']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_articulo_dia_sin_iva']['contr_erro'] = 'off';
      }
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
         $this->referencia_anter = $rs->fields[0] ;  
         $this->parte_numero = $rs->fields[1] ;  
         $this->grupo = $rs->fields[2] ;  
         $this->grupo = (string)$this->grupo;
         $this->iva = $rs->fields[3] ;  
         $this->iva =  str_replace(",", ".", $this->iva);
         $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
         $this->iva = (string)$this->iva;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->nombre = $rs->fields[5] ;  
         $this->marca = $rs->fields[6] ;  
         $this->marca = (string)$this->marca;
         $this->modelo = $rs->fields[7] ;  
         $this->modelo = (string)$this->modelo;
         $this->idarticulo = $rs->fields[8] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->Orig_referencia_anter = $this->referencia_anter;
         $this->Orig_parte_numero = $this->parte_numero;
         $this->Orig_grupo = $this->grupo;
         $this->Orig_iva = $this->iva;
         $this->Orig_subgrupo = $this->subgrupo;
         $this->Orig_nombre = $this->nombre;
         $this->Orig_marca = $this->marca;
         $this->Orig_modelo = $this->modelo;
         $this->Orig_idarticulo = $this->idarticulo;
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         //----- lookup - modelo
         $this->look_modelo = $this->modelo; 
         $this->Lookup->lookup_modelo($this->look_modelo, $this->modelo) ; 
         $this->look_modelo = ($this->look_modelo == "&nbsp;") ? "" : $this->look_modelo; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- referencia_anter
   function NM_export_referencia_anter()
   {
         $this->referencia_anter = html_entity_decode($this->referencia_anter, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->referencia_anter = strip_tags($this->referencia_anter);
         $this->referencia_anter = NM_charset_to_utf8($this->referencia_anter);
         $this->referencia_anter = str_replace('<', '&lt;', $this->referencia_anter);
         $this->referencia_anter = str_replace('>', '&gt;', $this->referencia_anter);
         $this->Texto_tag .= "<td>" . $this->referencia_anter . "</td>\r\n";
   }
   //----- parte_numero
   function NM_export_parte_numero()
   {
         $this->parte_numero = html_entity_decode($this->parte_numero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->parte_numero = strip_tags($this->parte_numero);
         $this->parte_numero = NM_charset_to_utf8($this->parte_numero);
         $this->parte_numero = str_replace('<', '&lt;', $this->parte_numero);
         $this->parte_numero = str_replace('>', '&gt;', $this->parte_numero);
         $this->Texto_tag .= "<td>" . $this->parte_numero . "</td>\r\n";
   }
   //----- grupo
   function NM_export_grupo()
   {
         nmgp_Form_Num_Val($this->look_grupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_grupo = NM_charset_to_utf8($this->look_grupo);
         $this->look_grupo = str_replace('<', '&lt;', $this->look_grupo);
         $this->look_grupo = str_replace('>', '&gt;', $this->look_grupo);
         $this->Texto_tag .= "<td>" . $this->look_grupo . "</td>\r\n";
   }
   //----- iva
   function NM_export_iva()
   {
             nmgp_Form_Num_Val($this->iva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->iva = NM_charset_to_utf8($this->iva);
         $this->iva = str_replace('<', '&lt;', $this->iva);
         $this->iva = str_replace('>', '&gt;', $this->iva);
         $this->Texto_tag .= "<td>" . $this->iva . "</td>\r\n";
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         nmgp_Form_Num_Val($this->look_subgrupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_subgrupo = NM_charset_to_utf8($this->look_subgrupo);
         $this->look_subgrupo = str_replace('<', '&lt;', $this->look_subgrupo);
         $this->look_subgrupo = str_replace('>', '&gt;', $this->look_subgrupo);
         $this->Texto_tag .= "<td>" . $this->look_subgrupo . "</td>\r\n";
   }
   //----- nombre
   function NM_export_nombre()
   {
         $this->nombre = html_entity_decode($this->nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre = strip_tags($this->nombre);
         $this->nombre = NM_charset_to_utf8($this->nombre);
         $this->nombre = str_replace('<', '&lt;', $this->nombre);
         $this->nombre = str_replace('>', '&gt;', $this->nombre);
         $this->Texto_tag .= "<td>" . $this->nombre . "</td>\r\n";
   }
   //----- marca
   function NM_export_marca()
   {
         nmgp_Form_Num_Val($this->look_marca, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_marca = NM_charset_to_utf8($this->look_marca);
         $this->look_marca = str_replace('<', '&lt;', $this->look_marca);
         $this->look_marca = str_replace('>', '&gt;', $this->look_marca);
         $this->Texto_tag .= "<td>" . $this->look_marca . "</td>\r\n";
   }
   //----- modelo
   function NM_export_modelo()
   {
         nmgp_Form_Num_Val($this->look_modelo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_modelo = NM_charset_to_utf8($this->look_modelo);
         $this->look_modelo = str_replace('<', '&lt;', $this->look_modelo);
         $this->look_modelo = str_replace('>', '&gt;', $this->look_modelo);
         $this->Texto_tag .= "<td>" . $this->look_modelo . "</td>\r\n";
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_articulo_dia_sin_iva'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>PASO 2 : SELECCIONAR LOS PRODUCTOS :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_articulo_dia_sin_iva_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_articulo_dia_sin_iva"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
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
}

?>

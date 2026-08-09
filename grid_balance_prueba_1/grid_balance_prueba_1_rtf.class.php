<?php

class grid_balance_prueba_1_rtf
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
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_balance_prueba_1";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_balance_prueba_1.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba_1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cuenta_comp'])) ? $this->New_label['cuenta_comp'] : "CUENTA COMPLEMENTARIA"; 
          if ($Cada_col == "cuenta_comp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cuenta'])) ? $this->New_label['cuenta'] : "CUENTA BASICA"; 
          if ($Cada_col == "cuenta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['descripcion'])) ? $this->New_label['descripcion'] : "DESCRIPCION DE LA CUENTA"; 
          if ($Cada_col == "descripcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['debitosaldo'])) ? $this->New_label['debitosaldo'] : "VALOR DEBITO"; 
          if ($Cada_col == "debitosaldo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['creditosaldo'])) ? $this->New_label['creditosaldo'] : "VALOR CREDITO"; 
          if ($Cada_col == "creditosaldo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['debito2'])) ? $this->New_label['debito2'] : "VALOR DEBITO"; 
          if ($Cada_col == "debito2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['credito2'])) ? $this->New_label['credito2'] : "VALOR CREDITO"; 
          if ($Cada_col == "credito2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['debito3'])) ? $this->New_label['debito3'] : "VALOR DEBITO"; 
          if ($Cada_col == "debito3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['credito3'])) ? $this->New_label['credito3'] : "VALOR CREDITO"; 
          if ($Cada_col == "credito3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_puc'])) ? $this->New_label['id_puc'] : "Id Puc"; 
          if ($Cada_col == "id_puc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : ""; 
          if ($Cada_col == "grupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['titulo'])) {$_SESSION['titulo'] = "";}
if (!isset($this->sc_temp_titulo)) {$this->sc_temp_titulo = (isset($_SESSION['titulo'])) ? $_SESSION['titulo'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
         $_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';


 
      $nm_select = "select niif from parametrizacion_contabilidad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_puc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_puc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_puc = false;
          $this->ds_puc_erro = $this->Db->ErrorMsg();
      } 
;

$comple=$this->ds_puc[0][0];


if($comple==1)
	{
		$this->sc_temp_glo_complemento=1;
	}
else
	{
		$this->sc_temp_glo_complemento=0;
	}


switch ($this->sc_temp_tipobalance) {
    case 1:
        $this->sc_temp_titulo="BASICO/FORENSE";
        break;
    case 2:
        $this->sc_temp_titulo="DIFERENCIAS NIIF";
        break;
    case 3:
        $this->sc_temp_titulo="NIIF";
        break;
}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_titulo)) {$_SESSION['titulo'] = $this->sc_temp_titulo;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT concat(cuenta_cmp,' ',cuenta) as cuenta_comp, cuenta, descripcion, id_puc, grupo, naturaleza, cuenta_cmp from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      if (!$rs->EOF)
      {
         $this->cuenta_comp = $rs->fields[0] ;  
         $this->cuenta = $rs->fields[1] ;  
         $this->descripcion = $rs->fields[2] ;  
         $this->id_puc = $rs->fields[3] ;  
         $this->id_puc = (string)$this->id_puc;
         $this->grupo = $rs->fields[4] ;  
         $this->grupo = (string)$this->grupo;
         $this->naturaleza = $rs->fields[5] ;  
         $this->naturaleza = (string)$this->naturaleza;
         $this->cuenta_cmp = $rs->fields[6] ;  
   $_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
         ?>
<script>
	$(document).ready(function(){
		$("tr .scGridFieldOdd:contains('*')").hide();
	    $("tr .scGridFieldEven:contains('*')").hide();
	
	});
	
</script>	
<?php


?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->cuenta_comp = $rs->fields[0] ;  
         $this->cuenta = $rs->fields[1] ;  
         $this->descripcion = $rs->fields[2] ;  
         $this->id_puc = $rs->fields[3] ;  
         $this->id_puc = (string)$this->id_puc;
         $this->grupo = $rs->fields[4] ;  
         $this->grupo = (string)$this->grupo;
         $this->naturaleza = $rs->fields[5] ;  
         $this->naturaleza = (string)$this->naturaleza;
         $this->cuenta_cmp = $rs->fields[6] ;  
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo); 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
         $_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';

$this->debito3 =0;
$this->credito3 =0;
$this->debitosaldo =0;
$this->creditosaldo =0;
$this->debito2 =0;
$this->credito2 =0;

$this->saldos_aux();$this->movimiento_aux();

$this->saldos(1,9);$this->saldos(2,9);$this->saldos(4,9);$this->saldos(6,9);$this->saldos(9,9);
if($this->sc_temp_tipobalance!=1)
	{
$this->saldos(1,11);
$this->saldos(2,11);
$this->saldos(4,11);
$this->saldos(6,11);
$this->saldos(9,11);
$this->saldos(9,11);
	}
	




$this->mov_asientos(1,9);$this->mov_asientos(2,9);$this->mov_asientos(4,9);$this->mov_asientos(6,9);$this->mov_asientos(9,9);
if($this->sc_temp_tipobalance!=1)
	{
$this->mov_asientos(1,11);
$this->mov_asientos(2,11);
$this->mov_asientos(4,11);
$this->mov_asientos(6,11);
$this->mov_asientos(9,11);
$this->mov_asientos(9,11);
	
	}


if($this->naturaleza ==1)
	{
	$vardeb=($this->debitosaldo -$this->creditosaldo )+($this->debito2 -$this->credito2 );
	if($vardeb<0)
		{
			$this->credito3 =abs($vardeb);
			$this->debito3 =0;
		}
		else
		{
			$this->debito3 =$vardeb;
			$this->credito3 =0;
		}
	
	if($vardeb==0)
		{
			$this->credito3 =0;
			$this->debito3 =0;
		}
		
	}
	


if($this->naturaleza ==2)
	{
	$varcre=($this->creditosaldo -$this->debitosaldo )+($this->credito2 -$this->debito2 );
	if($varcre<0)
		{
			$this->debito3 =abs($varcre);
			$this->credito3 =0;
		}
		else
		{
			$this->credito3 =$varcre;
			$this->debito3 =0;
		}
	if($varcre==0)
		{
			$this->credito3 =0;
			$this->debito3 =0;
		}
	}
	


if ($this->debitosaldo ==0 and $this->creditosaldo ==0 and $this->debito2 ==0 and $this->credito2 ==0 and $this->debito3 ==0 and $this->credito3 ==0)
	{
		$this->debito2 ='*';
		$this->credito2 ='*';
	}

if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['field_order'] as $Cada_col)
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
      $rs->Close();
   }
   //----- cuenta_comp
   function NM_export_cuenta_comp()
   {
         $this->cuenta_comp = html_entity_decode($this->cuenta_comp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta_comp = strip_tags($this->cuenta_comp);
         if (!NM_is_utf8($this->cuenta_comp))
         {
             $this->cuenta_comp = sc_convert_encoding($this->cuenta_comp, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cuenta_comp = str_replace('<', '&lt;', $this->cuenta_comp);
         $this->cuenta_comp = str_replace('>', '&gt;', $this->cuenta_comp);
         $this->Texto_tag .= "<td>" . $this->cuenta_comp . "</td>\r\n";
   }
   //----- cuenta
   function NM_export_cuenta()
   {
         $this->cuenta = html_entity_decode($this->cuenta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta = strip_tags($this->cuenta);
         if (!NM_is_utf8($this->cuenta))
         {
             $this->cuenta = sc_convert_encoding($this->cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cuenta = str_replace('<', '&lt;', $this->cuenta);
         $this->cuenta = str_replace('>', '&gt;', $this->cuenta);
         $this->Texto_tag .= "<td>" . $this->cuenta . "</td>\r\n";
   }
   //----- descripcion
   function NM_export_descripcion()
   {
         $this->descripcion = html_entity_decode($this->descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->descripcion = strip_tags($this->descripcion);
         if (!NM_is_utf8($this->descripcion))
         {
             $this->descripcion = sc_convert_encoding($this->descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->descripcion = str_replace('<', '&lt;', $this->descripcion);
         $this->descripcion = str_replace('>', '&gt;', $this->descripcion);
         $this->Texto_tag .= "<td>" . $this->descripcion . "</td>\r\n";
   }
   //----- debitosaldo
   function NM_export_debitosaldo()
   {
         nmgp_Form_Num_Val($this->debitosaldo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->debitosaldo))
         {
             $this->debitosaldo = sc_convert_encoding($this->debitosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->debitosaldo = str_replace('<', '&lt;', $this->debitosaldo);
         $this->debitosaldo = str_replace('>', '&gt;', $this->debitosaldo);
         $this->Texto_tag .= "<td>" . $this->debitosaldo . "</td>\r\n";
   }
   //----- creditosaldo
   function NM_export_creditosaldo()
   {
         nmgp_Form_Num_Val($this->creditosaldo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->creditosaldo))
         {
             $this->creditosaldo = sc_convert_encoding($this->creditosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->creditosaldo = str_replace('<', '&lt;', $this->creditosaldo);
         $this->creditosaldo = str_replace('>', '&gt;', $this->creditosaldo);
         $this->Texto_tag .= "<td>" . $this->creditosaldo . "</td>\r\n";
   }
   //----- debito2
   function NM_export_debito2()
   {
         nmgp_Form_Num_Val($this->debito2, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->debito2))
         {
             $this->debito2 = sc_convert_encoding($this->debito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->debito2 = str_replace('<', '&lt;', $this->debito2);
         $this->debito2 = str_replace('>', '&gt;', $this->debito2);
         $this->Texto_tag .= "<td>" . $this->debito2 . "</td>\r\n";
   }
   //----- credito2
   function NM_export_credito2()
   {
         nmgp_Form_Num_Val($this->credito2, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->credito2))
         {
             $this->credito2 = sc_convert_encoding($this->credito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->credito2 = str_replace('<', '&lt;', $this->credito2);
         $this->credito2 = str_replace('>', '&gt;', $this->credito2);
         $this->Texto_tag .= "<td>" . $this->credito2 . "</td>\r\n";
   }
   //----- debito3
   function NM_export_debito3()
   {
         nmgp_Form_Num_Val($this->debito3, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->debito3))
         {
             $this->debito3 = sc_convert_encoding($this->debito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->debito3 = str_replace('<', '&lt;', $this->debito3);
         $this->debito3 = str_replace('>', '&gt;', $this->debito3);
         $this->Texto_tag .= "<td>" . $this->debito3 . "</td>\r\n";
   }
   //----- credito3
   function NM_export_credito3()
   {
         nmgp_Form_Num_Val($this->credito3, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->credito3))
         {
             $this->credito3 = sc_convert_encoding($this->credito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->credito3 = str_replace('<', '&lt;', $this->credito3);
         $this->credito3 = str_replace('>', '&gt;', $this->credito3);
         $this->Texto_tag .= "<td>" . $this->credito3 . "</td>\r\n";
   }
   //----- id_puc
   function NM_export_id_puc()
   {
         nmgp_Form_Num_Val($this->id_puc, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_puc))
         {
             $this->id_puc = sc_convert_encoding($this->id_puc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_puc = str_replace('<', '&lt;', $this->id_puc);
         $this->id_puc = str_replace('>', '&gt;', $this->id_puc);
         $this->Texto_tag .= "<td>" . $this->id_puc . "</td>\r\n";
   }
   //----- grupo
   function NM_export_grupo()
   {
         if (!NM_is_utf8($this->look_grupo))
         {
             $this->look_grupo = sc_convert_encoding($this->look_grupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_grupo = str_replace('<', '&lt;', $this->look_grupo);
         $this->look_grupo = str_replace('>', '&gt;', $this->look_grupo);
         $this->Texto_tag .= "<td>" . $this->look_grupo . "</td>\r\n";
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba_1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>BALANCE DE PRUEBA <?php echo $_SESSION['titulo'] ?> :: RTF</TITLE>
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
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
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
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_balance_prueba_1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_balance_prueba_1"> 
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
function mov_asientos($numcaracter, $num_menor)
{
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insql'])) {$_SESSION['insql'] = "";}
if (!isset($this->sc_temp_insql)) {$this->sc_temp_insql = (isset($_SESSION['insql'])) ? $_SESSION['insql'] : "";}
         
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';


if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp ==''){

	if(strlen($this->cuenta )==$numcaracter){

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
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

		$resul_deb3=$this->ds4[0][0];
		$resul_cre3=$this->ds4[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
		{
			$this->debito2 =0;
			$this->credito2 =0;
		}
		else
		{
			$this->debito2 =$this->ds4[0][0];
			$this->credito2 =$this->ds4[0][1];
		}
	}

}

if($this->sc_temp_glo_complemento !=1){

	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp ==''){

		if(strlen($cuentapuc )==$numcaracter){

			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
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

			$resul_deb3=$this->ds4[0][0];
			$resul_cre3=$this->ds4[0][1];

			if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
			else
			{
				$this->debito2 =$this->ds4[0][0];
				$this->credito2 =$this->ds4[0][1];
			}
		}
	}
}else{

	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !=''){

		if(strlen($this->cuenta )==$numcaracter){

			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor  and  tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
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

			$resul_deb3=$this->ds4[0][0];
			$resul_cre3=$this->ds4[0][1];

			if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
			else
			{
				$this->debito2 =$this->ds4[0][0];
				$this->credito2 =$this->ds4[0][1];
			}
		}
	}
}


if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  ==''){

	if(strlen($this->cuenta )==$numcaracter){

		if($num_menor==11)
			$num_menor1=9;
		else
			$num_menor1=$num_menor;

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor1 and tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;

		if($this->sc_temp_glo_complemento !=1){
			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
				where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 					tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}else{

			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
				where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= 11 and 					tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;

		}

		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
		{
			$this->debito2 =0;
			$this->credito2 =0;
		}
		else
		{
			$this->debito2 =$resul_deb3;
			$this->credito2 =$resul_cre3;
		}
	}
}
if (isset($this->sc_temp_insql)) {$_SESSION['insql'] = $this->sc_temp_insql;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off';
}
function movimiento_aux()
{
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insql'])) {$_SESSION['insql'] = "";}
if (!isset($this->sc_temp_insql)) {$this->sc_temp_insql = (isset($_SESSION['insql'])) ? $_SESSION['insql'] : "";}
         
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';

if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')


	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;
	

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}


if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2  and $this->cuenta_cmp =='')
	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;

$resul_deb=$this->dsm[0][0];
$resul_cre=$this->dsm[0][1];

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}
}
else
	{
	
		if($this->sc_temp_tipobalance==2  and $this->cuenta_cmp  !='')
	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9) and tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;

$resul_deb=$this->dsm[0][0];
$resul_cre=$this->dsm[0][1];

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}
	
	}



if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{



		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{	
	
			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
								cuenta='$this->cuenta' and tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else
		{
			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
								SUBSTRING(cuenta,3, 9)='$this->cuenta' and tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		
		}
	
	
	
	
	
		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];
	
		

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$resul_deb3;
				$this->credito2 =$resul_cre3;
			}
	
	
	}
if (isset($this->sc_temp_insql)) {$_SESSION['insql'] = $this->sc_temp_insql;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off';
}
function saldos($numcaracter, $num_menor)
{
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insqlf'])) {$_SESSION['insqlf'] = "";}
if (!isset($this->sc_temp_insqlf)) {$this->sc_temp_insqlf = (isset($_SESSION['insqlf'])) ? $_SESSION['insqlf'] : "";}
         
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';

if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')


	{


if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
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
;
	
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp =='')
	{


if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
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
;
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

}
else
	{
	
		if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !='')
	{


if(strlen($this->cuenta )==$numcaracter)
	{


	 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=1 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf ) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=1 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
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
;
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

	
	}



if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{

if(strlen($this->cuenta )==$numcaracter)
	{
	
	if($num_menor==11)
			$num_menor1=9;
		else
			$num_menor1=$num_menor;

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor1 and 		 		 tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{
	
	     
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 		 tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else
		{
		
		  
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= 11 and 		 		 tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		
		}
	
	
		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];
	
		

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	
	}
if (isset($this->sc_temp_insqlf)) {$_SESSION['insqlf'] = $this->sc_temp_insqlf;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off';
}
function saldos_aux()
{
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insqlf'])) {$_SESSION['insqlf'] = "";}
if (!isset($this->sc_temp_insqlf)) {$this->sc_temp_insqlf = (isset($_SESSION['insqlf'])) ? $_SESSION['insqlf'] : "";}
         
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro']='off';


if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp ==''){

	 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta = '$this->cuenta' and tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;

	$resul_deb3=$this->dsaux[0][0];
	$resul_cre3=$this->dsaux[0][1];

	if($resul_deb3==0 and  $resul_cre3==0){
		$this->debitosaldo =0;
		$this->creditosaldo =0;
	}else{
		if($resul_deb3>$resul_cre3){
			$this->debitosaldo =$resul_deb3-$resul_cre3;
			$this->creditosaldo =0;
		}
		if($resul_cre3>$resul_deb3){
			$this->debitosaldo =0;
			$this->creditosaldo =$resul_cre3-$resul_deb3;
		}
	}
}

if($this->sc_temp_glo_complemento !=1){

	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp ==''){


		 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and   tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and   tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and   tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and   tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;

		$resul_deb3=$this->dsaux[0][0];
		$resul_cre3=$this->dsaux[0][1];

		if($resul_deb3==0 and  $resul_cre3==0){
			$this->debitosaldo =0;
			$this->creditosaldo =0;
		}else{
			if($resul_deb3>$resul_cre3)
			{
				$this->debitosaldo =$resul_deb3-$resul_cre3;
				$this->creditosaldo =0;
			}
			if($resul_cre3>$resul_deb3)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =$resul_cre3-$resul_deb3;
			}
		}
	}
}

else{

	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !=''){


		 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and   tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9) and   tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and   tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9) and   tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;

		$resul_deb3=$this->dsaux[0][0];
		$resul_cre3=$this->dsaux[0][1];

		if($resul_deb3==0 and  $resul_cre3==0){
			$this->debitosaldo =0;
			$this->creditosaldo =0;
		}else{
			if($resul_deb3>$resul_cre3){
				$this->debitosaldo =$resul_deb3-$resul_cre3;
				$this->creditosaldo =0;
			}
			if($resul_cre3>$resul_deb3){
				$this->debitosaldo =0;
				$this->creditosaldo =$resul_cre3-$resul_deb3;
			}
		}

	}

}


if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
{

	 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;

	if($this->sc_temp_glo_complemento !=1)
	{	
		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' 		and tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
	}
	else
	{
		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where  
		 SUBSTRING(cuenta,3, 9) ='$this->cuenta' and tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
	}

	$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
	$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];

	if($resul_deb3==0 and  $resul_cre3==0)
	{
		$this->debitosaldo =0;
		$this->creditosaldo =0;
	}
	else{
		if($resul_deb3>$resul_cre3)
		{
			$this->debitosaldo =$resul_deb3-$resul_cre3;
			$this->creditosaldo =0;
		}
		if($resul_cre3>$resul_deb3)
		{
			$this->debitosaldo =0;
			$this->creditosaldo =$resul_cre3-$resul_deb3;
		}
	}

}
if (isset($this->sc_temp_insqlf)) {$_SESSION['insqlf'] = $this->sc_temp_insqlf;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_balance_prueba_1']['contr_erro'] = 'off';
}
}

?>

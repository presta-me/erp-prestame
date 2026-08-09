<?php

class grid_balance_prueba_xls
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Xls_dados;
   var $Xls_workbook;
   var $Xls_col;
   var $Xls_row;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();
   var $Arquivo;
   var $Tit_doc;
   //---- 
   function __construct()
   {
   }

   //---- 
   function monta_xls()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida']) {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xls_f);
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
      else { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $this->Xls_row = 1;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
      { 
          set_include_path(get_include_path() . PATH_SEPARATOR . $this->Ini->path_third . '/phpexcel/');
          require_once $this->Ini->path_third . '/phpexcel/PHPExcel.php';
          require_once $this->Ini->path_third . '/phpexcel/PHPExcel/IOFactory.php';
          require_once $this->Ini->path_third . '/phpexcel/PHPExcel/Cell/AdvancedValueBinder.php';
      } 
      $orig_form_dt = strtoupper($_SESSION['scriptcase']['reg_conf']['date_format']);
      $this->SC_date_conf_region = "";
      for ($i = 0; $i < 8; $i++)
      {
          if ($i > 0 && substr($orig_form_dt, $i, 1) != substr($this->SC_date_conf_region, -1, 1)) {
              $this->SC_date_conf_region .= $_SESSION['scriptcase']['reg_conf']['date_sep'];
          }
          $this->SC_date_conf_region .= substr($orig_form_dt, $i, 1);
      }
      $this->Xls_col    = 0;
      $this->nm_data    = new nm_data("es");
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
      { 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arquivo   .= "_grid_balance_prueba";
          $this->Arquivo   .= ".xls";
          $this->Tit_doc    = "grid_balance_prueba.xls";
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() );;
          $this->Xls_dados = new PHPExcel();
          $this->Xls_dados->setActiveSheetIndex(0);
          $this->Nm_ActiveSheet = $this->Xls_dados->getActiveSheet();
          if ($_SESSION['scriptcase']['reg_conf']['css_dir'] == "RTL")
          {
              $this->Nm_ActiveSheet->setRightToLeft(true);
          }
      }
   }

   //----- 
   function grava_arquivo()
   {
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_balance_prueba']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cuenta_comp'])) ? $this->New_label['cuenta_comp'] : "Cuenta Comp"; 
          if ($Cada_col == "cuenta_comp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['cuenta'])) ? $this->New_label['cuenta'] : "Cuenta"; 
          if ($Cada_col == "cuenta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['descripcion'])) ? $this->New_label['descripcion'] : "Descripcion"; 
          if ($Cada_col == "descripcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['debitosaldo'])) ? $this->New_label['debitosaldo'] : "Debitosaldo"; 
          if ($Cada_col == "debitosaldo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['creditosaldo'])) ? $this->New_label['creditosaldo'] : "Creditosaldo"; 
          if ($Cada_col == "creditosaldo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['debito2'])) ? $this->New_label['debito2'] : "Debito 2"; 
          if ($Cada_col == "debito2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['credito2'])) ? $this->New_label['credito2'] : "Credito 2"; 
          if ($Cada_col == "credito2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['debito3'])) ? $this->New_label['debito3'] : "Debito 3"; 
          if ($Cada_col == "debito3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['credito3'])) ? $this->New_label['credito3'] : "Credito 3"; 
          if ($Cada_col == "credito3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida_label'])
      { 
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'on';
     $_SESSION['scriptcase']['grid_balance_prueba']['contr_erro']='off';


$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT cuenta_comp, cuenta, descripcion, debitosaldo, creditosaldo, debito2, credito2, debito3, credito3 from (SELECT concat(p.cuenta_cmp,' ',p.cuenta) as cuenta_comp, 	p.cuenta,     p.descripcion,          @vardeb := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta) debitosaldo,                               @varcre := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento < '2018-02-28' and cuenta = p.cuenta)              creditosaldo,  	@vardebmov := (select (CASE WHEN (COALESCE(sum(debito),0)) > (COALESCE(sum(credito),0)) THEN (COALESCE(sum(debito),0)) - (COALESCE(sum(credito),0))             WHEN (COALESCE(sum(debito),0)) < (COALESCE(sum(credito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              debito2 ,                   @varcremov := (select (CASE WHEN (COALESCE(sum(credito),0)) > (COALESCE(sum(debito),0)) THEN (COALESCE(sum(credito),0)) - (COALESCE(sum(debito),0))             WHEN (COALESCE(sum(credito),0)) < (COALESCE(sum(debito),0)) THEN 0             ELSE 0 END)  from asientos where tipo_puc=1 and anulacion != 1 and fecha_asiento BETWEEN '2018-02-28' AND '2018-03-31' and cuenta = p.cuenta)              credito2,                  abs((select if(p.naturaleza=1,((@vardeb-@varcre) + (@vardebmov- @varcremov)),0))) debito3,                  abs((select if(p.naturaleza=2,((@varcre-@vardeb) +  (@varcremov-@vardebmov)),0))) credito3                           FROM     puc p ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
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
         $this->debitosaldo = $rs->fields[3] ;  
         $this->creditosaldo = $rs->fields[4] ;  
         $this->debito2 = $rs->fields[5] ;  
         $this->credito2 = $rs->fields[6] ;  
         $this->debito3 = $rs->fields[7] ;  
         $this->credito3 = $rs->fields[8] ;  
   $_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->cuenta_comp = $rs->fields[0] ;  
         $this->cuenta = $rs->fields[1] ;  
         $this->descripcion = $rs->fields[2] ;  
         $this->debitosaldo = $rs->fields[3] ;  
         $this->creditosaldo = $rs->fields[4] ;  
         $this->debito2 = $rs->fields[5] ;  
         $this->credito2 = $rs->fields[6] ;  
         $this->debito3 = $rs->fields[7] ;  
         $this->credito3 = $rs->fields[8] ;  
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'on';
     $_SESSION['scriptcase']['grid_balance_prueba']['contr_erro']='off';


$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
                { 
                    $NM_func_exp = "NM_sub_cons_" . $Cada_col;
                    $this->$NM_func_exp();
                } 
                else 
                { 
                    $NM_func_exp = "NM_export_" . $Cada_col;
                    $this->$NM_func_exp();
                } 
            } 
         } 
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['embutida'])
      { 
          $objWriter = new PHPExcel_Writer_Excel5($this->Xls_dados);
          $objWriter->save($this->Xls_f);
      } 
      else 
      { 
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
      } 
      $rs->Close();
   }
   //----- cuenta_comp
   function NM_export_cuenta_comp()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->cuenta_comp = html_entity_decode($this->cuenta_comp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta_comp = strip_tags($this->cuenta_comp);
         if (!NM_is_utf8($this->cuenta_comp))
         {
             $this->cuenta_comp = sc_convert_encoding($this->cuenta_comp, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->cuenta_comp, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- cuenta
   function NM_export_cuenta()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->cuenta = html_entity_decode($this->cuenta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta = strip_tags($this->cuenta);
         if (!NM_is_utf8($this->cuenta))
         {
             $this->cuenta = sc_convert_encoding($this->cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->cuenta, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- descripcion
   function NM_export_descripcion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->descripcion = html_entity_decode($this->descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->descripcion = strip_tags($this->descripcion);
         if (!NM_is_utf8($this->descripcion))
         {
             $this->descripcion = sc_convert_encoding($this->descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->descripcion, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- debitosaldo
   function NM_export_debitosaldo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->debitosaldo = html_entity_decode($this->debitosaldo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debitosaldo = strip_tags($this->debitosaldo);
         if (!NM_is_utf8($this->debitosaldo))
         {
             $this->debitosaldo = sc_convert_encoding($this->debitosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->debitosaldo, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- creditosaldo
   function NM_export_creditosaldo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->creditosaldo = html_entity_decode($this->creditosaldo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->creditosaldo = strip_tags($this->creditosaldo);
         if (!NM_is_utf8($this->creditosaldo))
         {
             $this->creditosaldo = sc_convert_encoding($this->creditosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->creditosaldo, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- debito2
   function NM_export_debito2()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->debito2 = html_entity_decode($this->debito2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debito2 = strip_tags($this->debito2);
         if (!NM_is_utf8($this->debito2))
         {
             $this->debito2 = sc_convert_encoding($this->debito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->debito2, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- credito2
   function NM_export_credito2()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->credito2 = html_entity_decode($this->credito2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->credito2 = strip_tags($this->credito2);
         if (!NM_is_utf8($this->credito2))
         {
             $this->credito2 = sc_convert_encoding($this->credito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->credito2, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- debito3
   function NM_export_debito3()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->debito3 = html_entity_decode($this->debito3, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debito3 = strip_tags($this->debito3);
         if (!NM_is_utf8($this->debito3))
         {
             $this->debito3 = sc_convert_encoding($this->debito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->debito3, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- credito3
   function NM_export_credito3()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->credito3 = html_entity_decode($this->credito3, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->credito3 = strip_tags($this->credito3);
         if (!NM_is_utf8($this->credito3))
         {
             $this->credito3 = sc_convert_encoding($this->credito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->credito3, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- cuenta_comp
   function NM_sub_cons_cuenta_comp()
   {
         $this->cuenta_comp = html_entity_decode($this->cuenta_comp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta_comp = strip_tags($this->cuenta_comp);
         if (!NM_is_utf8($this->cuenta_comp))
         {
             $this->cuenta_comp = sc_convert_encoding($this->cuenta_comp, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cuenta_comp;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- cuenta
   function NM_sub_cons_cuenta()
   {
         $this->cuenta = html_entity_decode($this->cuenta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cuenta = strip_tags($this->cuenta);
         if (!NM_is_utf8($this->cuenta))
         {
             $this->cuenta = sc_convert_encoding($this->cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cuenta;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- descripcion
   function NM_sub_cons_descripcion()
   {
         $this->descripcion = html_entity_decode($this->descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->descripcion = strip_tags($this->descripcion);
         if (!NM_is_utf8($this->descripcion))
         {
             $this->descripcion = sc_convert_encoding($this->descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->descripcion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- debitosaldo
   function NM_sub_cons_debitosaldo()
   {
         $this->debitosaldo = html_entity_decode($this->debitosaldo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debitosaldo = strip_tags($this->debitosaldo);
         if (!NM_is_utf8($this->debitosaldo))
         {
             $this->debitosaldo = sc_convert_encoding($this->debitosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->debitosaldo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- creditosaldo
   function NM_sub_cons_creditosaldo()
   {
         $this->creditosaldo = html_entity_decode($this->creditosaldo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->creditosaldo = strip_tags($this->creditosaldo);
         if (!NM_is_utf8($this->creditosaldo))
         {
             $this->creditosaldo = sc_convert_encoding($this->creditosaldo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->creditosaldo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- debito2
   function NM_sub_cons_debito2()
   {
         $this->debito2 = html_entity_decode($this->debito2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debito2 = strip_tags($this->debito2);
         if (!NM_is_utf8($this->debito2))
         {
             $this->debito2 = sc_convert_encoding($this->debito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->debito2;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- credito2
   function NM_sub_cons_credito2()
   {
         $this->credito2 = html_entity_decode($this->credito2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->credito2 = strip_tags($this->credito2);
         if (!NM_is_utf8($this->credito2))
         {
             $this->credito2 = sc_convert_encoding($this->credito2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->credito2;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- debito3
   function NM_sub_cons_debito3()
   {
         $this->debito3 = html_entity_decode($this->debito3, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->debito3 = strip_tags($this->debito3);
         if (!NM_is_utf8($this->debito3))
         {
             $this->debito3 = sc_convert_encoding($this->debito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->debito3;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- credito3
   function NM_sub_cons_credito3()
   {
         $this->credito3 = html_entity_decode($this->credito3, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->credito3 = strip_tags($this->credito3);
         if (!NM_is_utf8($this->credito3))
         {
             $this->credito3 = sc_convert_encoding($this->credito3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->credito3;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }

   function calc_cell($col)
   {
       $arr_alfa = array("","A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
       $val_ret = "";
       $result = $col + 1;
       while ($result > 26)
       {
           $cel      = $result % 26;
           $result   = $result / 26;
           if ($cel == 0)
           {
               $cel    = 26;
               $result--;
           }
           $val_ret = $arr_alfa[$cel] . $val_ret;
       }
       $val_ret = $arr_alfa[$result] . $val_ret;
       return $val_ret;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_balance_prueba'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>BALANCE DE PRUEBA <?php echo $_SESSION['titulo'] ?> :: Excel</TITLE>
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
   <td class="scExportTitle" style="height: 25px">XLS</td>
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
<form name="Fdown" method="get" action="grid_balance_prueba_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_balance_prueba"> 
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
function movimiento_aux()
{
$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'on';
     



$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'off';
}
function saldos_aux()
{
$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'on';
     




$_SESSION['scriptcase']['grid_balance_prueba']['contr_erro'] = 'off';
}
}

?>

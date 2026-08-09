<?php

class grid_indicadores_inventario_1_xls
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['opcao'] = "";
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
      { 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arquivo   .= "_grid_indicadores_inventario_1";
          $this->Arquivo   .= ".xls";
          $this->Tit_doc    = "grid_indicadores_inventario_1.xls";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['sede'])) ? $this->New_label['sede'] : "Sede"; 
          if ($Cada_col == "sede" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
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
          $SC_Label = (isset($this->New_label['neto_ene'])) ? $this->New_label['neto_ene'] : "Neto"; 
          if ($Cada_col == "neto_ene" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_ene'])) ? $this->New_label['porc_ene'] : "%"; 
          if ($Cada_col == "porc_ene" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_feb'])) ? $this->New_label['neto_feb'] : "Neto"; 
          if ($Cada_col == "neto_feb" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_feb'])) ? $this->New_label['porc_feb'] : "%"; 
          if ($Cada_col == "porc_feb" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['mar'])) ? $this->New_label['mar'] : "Neto"; 
          if ($Cada_col == "mar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_mar'])) ? $this->New_label['porc_mar'] : "%"; 
          if ($Cada_col == "porc_mar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_abr'])) ? $this->New_label['neto_abr'] : "Neto"; 
          if ($Cada_col == "neto_abr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_abr'])) ? $this->New_label['porc_abr'] : "%"; 
          if ($Cada_col == "porc_abr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_may'])) ? $this->New_label['neto_may'] : "Neto"; 
          if ($Cada_col == "neto_may" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_may'])) ? $this->New_label['porc_may'] : "%"; 
          if ($Cada_col == "porc_may" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_jun'])) ? $this->New_label['neto_jun'] : "Neto"; 
          if ($Cada_col == "neto_jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_jun'])) ? $this->New_label['porc_jun'] : "%"; 
          if ($Cada_col == "porc_jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_jul'])) ? $this->New_label['neto_jul'] : "Neto"; 
          if ($Cada_col == "neto_jul" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_jul'])) ? $this->New_label['porc_jul'] : "%"; 
          if ($Cada_col == "porc_jul" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_ago'])) ? $this->New_label['neto_ago'] : "Neto"; 
          if ($Cada_col == "neto_ago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_ago'])) ? $this->New_label['porc_ago'] : "%"; 
          if ($Cada_col == "porc_ago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_sep'])) ? $this->New_label['neto_sep'] : "Neto"; 
          if ($Cada_col == "neto_sep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_sep'])) ? $this->New_label['porc_sep'] : "%"; 
          if ($Cada_col == "porc_sep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_oct'])) ? $this->New_label['neto_oct'] : "Neto"; 
          if ($Cada_col == "neto_oct" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_oct'])) ? $this->New_label['porc_oct'] : "%"; 
          if ($Cada_col == "porc_oct" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_nov'])) ? $this->New_label['neto_nov'] : "Neto"; 
          if ($Cada_col == "neto_nov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_nov'])) ? $this->New_label['porc_nov'] : "%"; 
          if ($Cada_col == "porc_nov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto_dic'])) ? $this->New_label['neto_dic'] : "Neto"; 
          if ($Cada_col == "neto_dic" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['porc_dic'])) ? $this->New_label['porc_dic'] : "%"; 
          if ($Cada_col == "porc_dic" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['valor_meta'])) ? $this->New_label['valor_meta'] : "Valor Meta"; 
          if ($Cada_col == "valor_meta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['neto'])) ? $this->New_label['neto'] : "Neto"; 
          if ($Cada_col == "neto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida_label'])
      { 
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->sede = $Busca_temp['sede']; 
          $tmp_pos = strpos($this->sede, "##@@");
          if ($tmp_pos !== false && !is_array($this->sede))
          {
              $this->sede = substr($this->sede, 0, $tmp_pos);
          }
          $this->periodo = $Busca_temp['periodo']; 
          $tmp_pos = strpos($this->periodo, "##@@");
          if ($tmp_pos !== false && !is_array($this->periodo))
          {
              $this->periodo = substr($this->periodo, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT sede, neto_ene, neto_feb, mar, neto_abr, neto_may, neto_jun, neto_jul, neto_ago, neto_sep, neto_oct, neto_nov, neto_dic, valor_meta, neto from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->sede = $rs->fields[0] ;  
         $this->neto_ene = $rs->fields[1] ;  
         $this->neto_feb = $rs->fields[2] ;  
         $this->mar = $rs->fields[3] ;  
         $this->neto_abr = $rs->fields[4] ;  
         $this->neto_may = $rs->fields[5] ;  
         $this->neto_jun = $rs->fields[6] ;  
         $this->neto_jul = $rs->fields[7] ;  
         $this->neto_ago = $rs->fields[8] ;  
         $this->neto_sep = $rs->fields[9] ;  
         $this->neto_oct = $rs->fields[10] ;  
         $this->neto_nov = $rs->fields[11] ;  
         $this->neto_dic = $rs->fields[12] ;  
         $this->valor_meta = $rs->fields[13] ;  
         $this->neto = $rs->fields[14] ;  
         //----- lookup - sede
         $this->look_sede = $this->sede; 
         $this->Lookup->lookup_sede($this->look_sede, $this->sede) ; 
         $this->look_sede = ($this->look_sede == "&nbsp;") ? "" : $this->look_sede; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_indicadores_inventario_1']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_indicadores_inventario_1']['contr_erro']='off';
$sum=$this->neto_ene +$this->neto_feb +$neto_mar +$this->neto_abr +$this->neto_may +$this->neto_jun +$this->neto_jul +$this->neto_ago +$this->neto_sep +$this->neto_oct +$this->neto_nov +$this->neto_dic ;

$acumulado_ventas =$sum;

$this->porc_ene =($this->neto_ene *100)/$this->valor_meta ;
$this->porc_feb =($this->neto_feb *100)/$this->valor_meta ;
$this->porc_mar =($this->mar *100)/$this->valor_meta ;
$this->porc_abr =($this->neto_abr *100)/$this->valor_meta ;
$this->porc_may =($this->neto_may *100)/$this->valor_meta ;
$this->porc_jun =($this->neto_jun *100)/$this->valor_meta ;
$this->porc_jul =($this->neto_jul *100)/$this->valor_meta ;
$this->porc_ago =($this->neto_ago *100)/$this->valor_meta ;
$this->porc_sep =($this->neto_sep *100)/$this->valor_meta ;
$this->porc_oct =($this->neto_oct *100)/$this->valor_meta ;
$this->porc_nov =($this->neto_nov *100)/$this->valor_meta ;
$this->porc_dic =($this->neto_dic *100)/$this->valor_meta ;

$meta_cumplida =($sum*100)/$this->valor_meta ;

if ($this->neto_ene <$this->valor_meta ){
	
$this->NM_field_style["neto_ene"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ene"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ene"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ene"] = "background-color:#81f7be;";

}

if ($this->neto_feb <$this->valor_meta ){
	
$this->NM_field_style["neto_feb"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_feb"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_feb"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_feb"] = "background-color:#81f7be;";

}

if ($this->mar <$this->valor_meta ){
	
$this->NM_field_style["mar"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_mar"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["mar"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_mar"] = "background-color:#81f7be;";

}

if ($this->neto_abr <$this->valor_meta ){
	
$this->NM_field_style["neto_abr"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_abr"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_abr"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_abr"] = "background-color:#81f7be;";

}

if ($this->neto_may <$this->valor_meta ){
	
$this->NM_field_style["neto_may"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_may"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_may"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_may"] = "background-color:#81f7be;";

}

if ($this->neto_jun <$this->valor_meta ){
	
$this->NM_field_style["neto_jun"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jun"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jun"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jun"] = "background-color:#81f7be;";

}

if ($this->neto_jul <$this->valor_meta ){
	
$this->NM_field_style["neto_jul"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jul"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jul"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jul"] = "background-color:#81f7be;";

}

if ($this->neto_ago <$this->valor_meta ){
	
$this->NM_field_style["neto_ago"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ago"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ago"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ago"] = "background-color:#81f7be;";

}

if ($this->neto_sep <$this->valor_meta ){
	
$this->NM_field_style["neto_sep"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_sep"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_sep"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_sep"] = "background-color:#81f7be;";

}

if ($this->neto_oct <$this->valor_meta ){
	
$this->NM_field_style["neto_oct"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_oct"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_oct"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_oct"] = "background-color:#81f7be;";
	

}
if ($this->neto_nov <$this->valor_meta ){
	
$this->NM_field_style["neto_nov"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_nov"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_nov"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_nov"] = "background-color:#81f7be;";

}

if ($this->neto_dic <$this->valor_meta ){
	
$this->NM_field_style["neto_dic"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_dic"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_dic"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_dic"] = "background-color:#81f7be;";

}

if ($acumulado_ventas <$this->valor_meta ){
	
$this->NM_field_style["acumulado_ventas"] = "background-color:#f5a9a9;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["acumulado_ventas"] = "background-color:#81f7be;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#81f7be;";

}
$_SESSION['scriptcase']['grid_indicadores_inventario_1']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['embutida'])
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
   //----- sede
   function NM_export_sede()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->look_sede = html_entity_decode($this->look_sede, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_sede = strip_tags($this->look_sede);
         if (!NM_is_utf8($this->look_sede))
         {
             $this->look_sede = sc_convert_encoding($this->look_sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_sede, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- neto_ene
   function NM_export_neto_ene()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_ene))
         {
             $this->neto_ene = sc_convert_encoding($this->neto_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_ene))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_ene);
         $this->Xls_col++;
   }
   //----- porc_ene
   function NM_export_porc_ene()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_ene))
         {
             $this->porc_ene = sc_convert_encoding($this->porc_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_ene))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_ene);
         $this->Xls_col++;
   }
   //----- neto_feb
   function NM_export_neto_feb()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_feb))
         {
             $this->neto_feb = sc_convert_encoding($this->neto_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_feb))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_feb);
         $this->Xls_col++;
   }
   //----- porc_feb
   function NM_export_porc_feb()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_feb))
         {
             $this->porc_feb = sc_convert_encoding($this->porc_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_feb))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_feb);
         $this->Xls_col++;
   }
   //----- mar
   function NM_export_mar()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->mar))
         {
             $this->mar = sc_convert_encoding($this->mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->mar))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->mar);
         $this->Xls_col++;
   }
   //----- porc_mar
   function NM_export_porc_mar()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_mar))
         {
             $this->porc_mar = sc_convert_encoding($this->porc_mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_mar))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_mar);
         $this->Xls_col++;
   }
   //----- neto_abr
   function NM_export_neto_abr()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_abr))
         {
             $this->neto_abr = sc_convert_encoding($this->neto_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_abr))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_abr);
         $this->Xls_col++;
   }
   //----- porc_abr
   function NM_export_porc_abr()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_abr))
         {
             $this->porc_abr = sc_convert_encoding($this->porc_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_abr))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_abr);
         $this->Xls_col++;
   }
   //----- neto_may
   function NM_export_neto_may()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_may))
         {
             $this->neto_may = sc_convert_encoding($this->neto_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_may))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_may);
         $this->Xls_col++;
   }
   //----- porc_may
   function NM_export_porc_may()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_may))
         {
             $this->porc_may = sc_convert_encoding($this->porc_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_may))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_may);
         $this->Xls_col++;
   }
   //----- neto_jun
   function NM_export_neto_jun()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_jun))
         {
             $this->neto_jun = sc_convert_encoding($this->neto_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_jun))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_jun);
         $this->Xls_col++;
   }
   //----- porc_jun
   function NM_export_porc_jun()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_jun))
         {
             $this->porc_jun = sc_convert_encoding($this->porc_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_jun))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_jun);
         $this->Xls_col++;
   }
   //----- neto_jul
   function NM_export_neto_jul()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_jul))
         {
             $this->neto_jul = sc_convert_encoding($this->neto_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_jul))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_jul);
         $this->Xls_col++;
   }
   //----- porc_jul
   function NM_export_porc_jul()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_jul))
         {
             $this->porc_jul = sc_convert_encoding($this->porc_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_jul))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_jul);
         $this->Xls_col++;
   }
   //----- neto_ago
   function NM_export_neto_ago()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_ago))
         {
             $this->neto_ago = sc_convert_encoding($this->neto_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_ago))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_ago);
         $this->Xls_col++;
   }
   //----- porc_ago
   function NM_export_porc_ago()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_ago))
         {
             $this->porc_ago = sc_convert_encoding($this->porc_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_ago))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_ago);
         $this->Xls_col++;
   }
   //----- neto_sep
   function NM_export_neto_sep()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_sep))
         {
             $this->neto_sep = sc_convert_encoding($this->neto_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_sep))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_sep);
         $this->Xls_col++;
   }
   //----- porc_sep
   function NM_export_porc_sep()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_sep))
         {
             $this->porc_sep = sc_convert_encoding($this->porc_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_sep))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_sep);
         $this->Xls_col++;
   }
   //----- neto_oct
   function NM_export_neto_oct()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_oct))
         {
             $this->neto_oct = sc_convert_encoding($this->neto_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_oct))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_oct);
         $this->Xls_col++;
   }
   //----- porc_oct
   function NM_export_porc_oct()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_oct))
         {
             $this->porc_oct = sc_convert_encoding($this->porc_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_oct))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_oct);
         $this->Xls_col++;
   }
   //----- neto_nov
   function NM_export_neto_nov()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_nov))
         {
             $this->neto_nov = sc_convert_encoding($this->neto_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_nov))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_nov);
         $this->Xls_col++;
   }
   //----- porc_nov
   function NM_export_porc_nov()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_nov))
         {
             $this->porc_nov = sc_convert_encoding($this->porc_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_nov))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_nov);
         $this->Xls_col++;
   }
   //----- neto_dic
   function NM_export_neto_dic()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto_dic))
         {
             $this->neto_dic = sc_convert_encoding($this->neto_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto_dic))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto_dic);
         $this->Xls_col++;
   }
   //----- porc_dic
   function NM_export_porc_dic()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->porc_dic))
         {
             $this->porc_dic = sc_convert_encoding($this->porc_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->porc_dic))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,###.##');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->porc_dic);
         $this->Xls_col++;
   }
   //----- valor_meta
   function NM_export_valor_meta()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->valor_meta))
         {
             $this->valor_meta = sc_convert_encoding($this->valor_meta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->valor_meta))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->valor_meta);
         $this->Xls_col++;
   }
   //----- neto
   function NM_export_neto()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->neto))
         {
             $this->neto = sc_convert_encoding($this->neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->neto))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->neto);
         $this->Xls_col++;
   }
   //----- sede
   function NM_sub_cons_sede()
   {
         $this->look_sede = html_entity_decode($this->look_sede, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_sede = strip_tags($this->look_sede);
         if (!NM_is_utf8($this->look_sede))
         {
             $this->look_sede = sc_convert_encoding($this->look_sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_sede;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- neto_ene
   function NM_sub_cons_neto_ene()
   {
         if (!NM_is_utf8($this->neto_ene))
         {
             $this->neto_ene = sc_convert_encoding($this->neto_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_ene;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_ene
   function NM_sub_cons_porc_ene()
   {
         if (!NM_is_utf8($this->porc_ene))
         {
             $this->porc_ene = sc_convert_encoding($this->porc_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_ene;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_feb
   function NM_sub_cons_neto_feb()
   {
         if (!NM_is_utf8($this->neto_feb))
         {
             $this->neto_feb = sc_convert_encoding($this->neto_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_feb;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_feb
   function NM_sub_cons_porc_feb()
   {
         if (!NM_is_utf8($this->porc_feb))
         {
             $this->porc_feb = sc_convert_encoding($this->porc_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_feb;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- mar
   function NM_sub_cons_mar()
   {
         if (!NM_is_utf8($this->mar))
         {
             $this->mar = sc_convert_encoding($this->mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->mar;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_mar
   function NM_sub_cons_porc_mar()
   {
         if (!NM_is_utf8($this->porc_mar))
         {
             $this->porc_mar = sc_convert_encoding($this->porc_mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_mar;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_abr
   function NM_sub_cons_neto_abr()
   {
         if (!NM_is_utf8($this->neto_abr))
         {
             $this->neto_abr = sc_convert_encoding($this->neto_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_abr;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_abr
   function NM_sub_cons_porc_abr()
   {
         if (!NM_is_utf8($this->porc_abr))
         {
             $this->porc_abr = sc_convert_encoding($this->porc_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_abr;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_may
   function NM_sub_cons_neto_may()
   {
         if (!NM_is_utf8($this->neto_may))
         {
             $this->neto_may = sc_convert_encoding($this->neto_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_may;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_may
   function NM_sub_cons_porc_may()
   {
         if (!NM_is_utf8($this->porc_may))
         {
             $this->porc_may = sc_convert_encoding($this->porc_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_may;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_jun
   function NM_sub_cons_neto_jun()
   {
         if (!NM_is_utf8($this->neto_jun))
         {
             $this->neto_jun = sc_convert_encoding($this->neto_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_jun;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_jun
   function NM_sub_cons_porc_jun()
   {
         if (!NM_is_utf8($this->porc_jun))
         {
             $this->porc_jun = sc_convert_encoding($this->porc_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_jun;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_jul
   function NM_sub_cons_neto_jul()
   {
         if (!NM_is_utf8($this->neto_jul))
         {
             $this->neto_jul = sc_convert_encoding($this->neto_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_jul;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_jul
   function NM_sub_cons_porc_jul()
   {
         if (!NM_is_utf8($this->porc_jul))
         {
             $this->porc_jul = sc_convert_encoding($this->porc_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_jul;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_ago
   function NM_sub_cons_neto_ago()
   {
         if (!NM_is_utf8($this->neto_ago))
         {
             $this->neto_ago = sc_convert_encoding($this->neto_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_ago;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_ago
   function NM_sub_cons_porc_ago()
   {
         if (!NM_is_utf8($this->porc_ago))
         {
             $this->porc_ago = sc_convert_encoding($this->porc_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_ago;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_sep
   function NM_sub_cons_neto_sep()
   {
         if (!NM_is_utf8($this->neto_sep))
         {
             $this->neto_sep = sc_convert_encoding($this->neto_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_sep;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_sep
   function NM_sub_cons_porc_sep()
   {
         if (!NM_is_utf8($this->porc_sep))
         {
             $this->porc_sep = sc_convert_encoding($this->porc_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_sep;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_oct
   function NM_sub_cons_neto_oct()
   {
         if (!NM_is_utf8($this->neto_oct))
         {
             $this->neto_oct = sc_convert_encoding($this->neto_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_oct;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_oct
   function NM_sub_cons_porc_oct()
   {
         if (!NM_is_utf8($this->porc_oct))
         {
             $this->porc_oct = sc_convert_encoding($this->porc_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_oct;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_nov
   function NM_sub_cons_neto_nov()
   {
         if (!NM_is_utf8($this->neto_nov))
         {
             $this->neto_nov = sc_convert_encoding($this->neto_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_nov;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_nov
   function NM_sub_cons_porc_nov()
   {
         if (!NM_is_utf8($this->porc_nov))
         {
             $this->porc_nov = sc_convert_encoding($this->porc_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_nov;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- neto_dic
   function NM_sub_cons_neto_dic()
   {
         if (!NM_is_utf8($this->neto_dic))
         {
             $this->neto_dic = sc_convert_encoding($this->neto_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto_dic;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- porc_dic
   function NM_sub_cons_porc_dic()
   {
         if (!NM_is_utf8($this->porc_dic))
         {
             $this->porc_dic = sc_convert_encoding($this->porc_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->porc_dic;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,###.##";
         $this->Xls_col++;
   }
   //----- valor_meta
   function NM_sub_cons_valor_meta()
   {
         if (!NM_is_utf8($this->valor_meta))
         {
             $this->valor_meta = sc_convert_encoding($this->valor_meta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->valor_meta;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- neto
   function NM_sub_cons_neto()
   {
         if (!NM_is_utf8($this->neto))
         {
             $this->neto = sc_convert_encoding($this->neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->neto;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> -  :: Excel</TITLE>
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
<form name="Fdown" method="get" action="grid_indicadores_inventario_1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_indicadores_inventario_1"> 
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

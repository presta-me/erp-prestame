<?php

class formato_investigacion_xls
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $this->Xls_row = 1;
      $this->New_Xls_row = 1;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
      { 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arquivo   .= "_formato_investigacion";
          $this->Arquivo   .= ".xls";
          $this->Tit_doc    = "formato_investigacion.xls";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->NM_cmp_hidden['planaccion'] = "off";
      $this->NM_cmp_hidden['equipo'] = "off";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['accidentes_fecha_investigacion'])) ? $this->New_label['accidentes_fecha_investigacion'] : "Fecha Investigación"; 
          if ($Cada_col == "accidentes_fecha_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_investigador'])) ? $this->New_label['accidentes_investigador'] : "Equipo Investigador"; 
          if ($Cada_col == "accidentes_investigador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_muni_investigacion'])) ? $this->New_label['accidentes_muni_investigacion'] : "Municipio"; 
          if ($Cada_col == "accidentes_muni_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_depto_investigacion'])) ? $this->New_label['accidentes_depto_investigacion'] : "Departamento"; 
          if ($Cada_col == "accidentes_depto_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_id_trabajador'])) ? $this->New_label['accidentes_id_trabajador'] : "Nombre"; 
          if ($Cada_col == "accidentes_id_trabajador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['empleados_fecha_ing'])) ? $this->New_label['empleados_fecha_ing'] : "Fecha de Ingreso"; 
          if ($Cada_col == "empleados_fecha_ing" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['empleados_cargo'])) ? $this->New_label['empleados_cargo'] : "Cargo"; 
          if ($Cada_col == "empleados_cargo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['empleados_tipocont'])) ? $this->New_label['empleados_tipocont'] : "Tipo de Contrato"; 
          if ($Cada_col == "empleados_tipocont" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['empleados_id_empleado'])) ? $this->New_label['empleados_id_empleado'] : "No. Documento"; 
          if ($Cada_col == "empleados_id_empleado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_fecha_accidente'])) ? $this->New_label['accidentes_fecha_accidente'] : "Fecha Accidente"; 
          if ($Cada_col == "accidentes_fecha_accidente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_hora_accidente'])) ? $this->New_label['accidentes_hora_accidente'] : "Hora Accidente"; 
          if ($Cada_col == "accidentes_hora_accidente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_ciudad'])) ? $this->New_label['accidentes_ciudad'] : "Municipio"; 
          if ($Cada_col == "accidentes_ciudad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_depto'])) ? $this->New_label['accidentes_depto'] : "Departamento"; 
          if ($Cada_col == "accidentes_depto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_factor_riesgo'])) ? $this->New_label['accidentes_factor_riesgo'] : "Factor de Riesgo"; 
          if ($Cada_col == "accidentes_factor_riesgo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_descripcion'])) ? $this->New_label['accidentes_descripcion'] : "Descripcion del Accidente (FURAT)"; 
          if ($Cada_col == "accidentes_descripcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_descripcion_test'])) ? $this->New_label['accidentes_descripcion_test'] : "Descripcion de los Testigos"; 
          if ($Cada_col == "accidentes_descripcion_test" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_observaciones'])) ? $this->New_label['accidentes_observaciones'] : "Observaciones del Equipo Investigador"; 
          if ($Cada_col == "accidentes_observaciones" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_condicion_insegura'])) ? $this->New_label['accidentes_condicion_insegura'] : "Condicion Insegura"; 
          if ($Cada_col == "accidentes_condicion_insegura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_actos_inseguros'])) ? $this->New_label['accidentes_actos_inseguros'] : "Actos Inseguros"; 
          if ($Cada_col == "accidentes_actos_inseguros" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_factores_trabajo'])) ? $this->New_label['accidentes_factores_trabajo'] : "Factores del Trabajo"; 
          if ($Cada_col == "accidentes_factores_trabajo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['accidentes_factores_personales'])) ? $this->New_label['accidentes_factores_personales'] : "Factores Personales"; 
          if ($Cada_col == "accidentes_factores_personales" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
          $SC_Label = (isset($this->New_label['planaccion'])) ? $this->New_label['planaccion'] : ""; 
          if ($Cada_col == "planaccion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->arr_span['planaccion'] = $this->count_span;
              $this->Emb_label_cols_planaccion = 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida'] = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida_label'] = true;
              $GLOBALS["script_case_init"] = $this->Ini->sc_page;
              $GLOBALS["nmgp_parms"] = "nmgp_opcao?#?xls?@?";
              if (method_exists($this->grid_plan_accion, "controle"))
              {
                  $this->grid_plan_accion->controle();
                  if (isset($_SESSION['scriptcase']['export_return']))
                  {
                     foreach ($_SESSION['scriptcase']['export_return']['label'] as $col => $dados)
                     {
                         if (isset($dados['col_span_i'])) {
                             $this->Emb_label_cols_planaccion += $dados['col_span_i'];
                         }
                         elseif (isset($dados['col_span_f'])) {
                             $this->Emb_label_cols_planaccion += $dados['col_span_f'];
                         }
                         else {
                             $this->Emb_label_cols_planaccion++;
                         }
                     }
                  }
                  $this->count_span += $this->Emb_label_cols_planaccion;
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida'] = false;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida_label'] = false;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['col_span_f'] = $this->Emb_label_cols_planaccion;
                  $this->Xls_col++;
              }
              else
              { 
                  $this->Xls_col += $this->Emb_label_cols_planaccion;
              } 
          }
          $SC_Label = (isset($this->New_label['equipo'])) ? $this->New_label['equipo'] : ""; 
          if ($Cada_col == "equipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->arr_span['equipo'] = $this->count_span;
              $this->Emb_label_cols_equipo = 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida'] = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida_label'] = true;
              $GLOBALS["script_case_init"] = $this->Ini->sc_page;
              $GLOBALS["nmgp_parms"] = "nmgp_opcao?#?xls?@?";
              if (method_exists($this->grid_equipo_investigador, "controle"))
              {
                  $this->grid_equipo_investigador->controle();
                  if (isset($_SESSION['scriptcase']['export_return']))
                  {
                     foreach ($_SESSION['scriptcase']['export_return']['label'] as $col => $dados)
                     {
                         if (isset($dados['col_span_i'])) {
                             $this->Emb_label_cols_equipo += $dados['col_span_i'];
                         }
                         elseif (isset($dados['col_span_f'])) {
                             $this->Emb_label_cols_equipo += $dados['col_span_f'];
                         }
                         else {
                             $this->Emb_label_cols_equipo++;
                         }
                     }
                  }
                  $this->count_span += $this->Emb_label_cols_equipo;
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida'] = false;
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida_label'] = false;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['col_span_f'] = $this->Emb_label_cols_equipo;
                  $this->Xls_col++;
              }
              else
              { 
                  $this->Xls_col += $this->Emb_label_cols_equipo;
              } 
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida_label'])
      { 
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->accidentes_id_accidente = $Busca_temp['accidentes_id_accidente']; 
          $tmp_pos = strpos($this->accidentes_id_accidente, "##@@");
          if ($tmp_pos !== false && !is_array($this->accidentes_id_accidente))
          {
              $this->accidentes_id_accidente = substr($this->accidentes_id_accidente, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->Sub_Consultas[] = "planaccion";
      $this->Sub_Consultas[] = "equipo";
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),accidentes.fecha_investigacion,102), '.', '-') + ' ' + convert(char(8),accidentes.fecha_investigacion,20) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, str_replace (convert(char(10),empleados.Fecha_ing,102), '.', '-') + ' ' + convert(char(8),empleados.Fecha_ing,20) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, str_replace (convert(char(10),accidentes.fecha_accidente,102), '.', '-') + ' ' + convert(char(8),accidentes.fecha_accidente,20) as accidentes_fecha_accidente, str_replace (convert(char(10),accidentes.hora_accidente,102), '.', '-') + ' ' + convert(char(8),accidentes.hora_accidente,20) as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),accidentes.fecha_investigacion,121) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, convert(char(23),empleados.Fecha_ing,121) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, convert(char(23),accidentes.fecha_accidente,121) as accidentes_fecha_accidente, convert(char(23),accidentes.hora_accidente,121) as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(accidentes.fecha_investigacion, YEAR TO DAY) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, EXTEND(empleados.Fecha_ing, YEAR TO DAY) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, EXTEND(accidentes.fecha_accidente, YEAR TO DAY) as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $this->New_Xls_row = $this->Xls_row;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Xls_col = 0;
         if ($this->New_Xls_row > $this->Xls_row) {
             $this->Xls_row = $this->New_Xls_row;
         }
         $this->Xls_row++;
         $this->accidentes_fecha_investigacion = $rs->fields[0] ;  
         $this->accidentes_investigador = $rs->fields[1] ;  
         $this->accidentes_muni_investigacion = $rs->fields[2] ;  
         $this->accidentes_muni_investigacion = (string)$this->accidentes_muni_investigacion;
         $this->accidentes_depto_investigacion = $rs->fields[3] ;  
         $this->accidentes_depto_investigacion = (string)$this->accidentes_depto_investigacion;
         $this->accidentes_id_trabajador = $rs->fields[4] ;  
         $this->accidentes_id_trabajador = (string)$this->accidentes_id_trabajador;
         $this->empleados_fecha_ing = $rs->fields[5] ;  
         $this->empleados_cargo = $rs->fields[6] ;  
         $this->empleados_cargo = (string)$this->empleados_cargo;
         $this->empleados_tipocont = $rs->fields[7] ;  
         $this->empleados_tipocont = (string)$this->empleados_tipocont;
         $this->empleados_id_empleado = $rs->fields[8] ;  
         $this->accidentes_fecha_accidente = $rs->fields[9] ;  
         $this->accidentes_hora_accidente = $rs->fields[10] ;  
         $this->accidentes_ciudad = $rs->fields[11] ;  
         $this->accidentes_ciudad = (string)$this->accidentes_ciudad;
         $this->accidentes_depto = $rs->fields[12] ;  
         $this->accidentes_depto = (string)$this->accidentes_depto;
         $this->accidentes_factor_riesgo = $rs->fields[13] ;  
         $this->accidentes_factor_riesgo = (string)$this->accidentes_factor_riesgo;
         $this->accidentes_descripcion = $rs->fields[14] ;  
         $this->accidentes_descripcion_test = $rs->fields[15] ;  
         $this->accidentes_observaciones = $rs->fields[16] ;  
         $this->accidentes_condicion_insegura = $rs->fields[17] ;  
         $this->accidentes_condicion_insegura = (string)$this->accidentes_condicion_insegura;
         $this->accidentes_actos_inseguros = $rs->fields[18] ;  
         $this->accidentes_actos_inseguros = (string)$this->accidentes_actos_inseguros;
         $this->accidentes_factores_trabajo = $rs->fields[19] ;  
         $this->accidentes_factores_trabajo = (string)$this->accidentes_factores_trabajo;
         $this->accidentes_factores_personales = $rs->fields[20] ;  
         $this->accidentes_factores_personales = (string)$this->accidentes_factores_personales;
         $this->accidentes_id_accidente = $rs->fields[21] ;  
         $this->accidentes_id_accidente = (string)$this->accidentes_id_accidente;
         $this->Orig_accidentes_fecha_investigacion = $this->accidentes_fecha_investigacion;
         $this->Orig_accidentes_investigador = $this->accidentes_investigador;
         $this->Orig_accidentes_muni_investigacion = $this->accidentes_muni_investigacion;
         $this->Orig_accidentes_depto_investigacion = $this->accidentes_depto_investigacion;
         $this->Orig_accidentes_id_trabajador = $this->accidentes_id_trabajador;
         $this->Orig_empleados_fecha_ing = $this->empleados_fecha_ing;
         $this->Orig_empleados_cargo = $this->empleados_cargo;
         $this->Orig_empleados_tipocont = $this->empleados_tipocont;
         $this->Orig_empleados_id_empleado = $this->empleados_id_empleado;
         $this->Orig_accidentes_fecha_accidente = $this->accidentes_fecha_accidente;
         $this->Orig_accidentes_hora_accidente = $this->accidentes_hora_accidente;
         $this->Orig_accidentes_ciudad = $this->accidentes_ciudad;
         $this->Orig_accidentes_depto = $this->accidentes_depto;
         $this->Orig_accidentes_factor_riesgo = $this->accidentes_factor_riesgo;
         $this->Orig_accidentes_descripcion = $this->accidentes_descripcion;
         $this->Orig_accidentes_descripcion_test = $this->accidentes_descripcion_test;
         $this->Orig_accidentes_observaciones = $this->accidentes_observaciones;
         $this->Orig_accidentes_condicion_insegura = $this->accidentes_condicion_insegura;
         $this->Orig_accidentes_actos_inseguros = $this->accidentes_actos_inseguros;
         $this->Orig_accidentes_factores_trabajo = $this->accidentes_factores_trabajo;
         $this->Orig_accidentes_factores_personales = $this->accidentes_factores_personales;
         $this->Orig_accidentes_id_accidente = $this->accidentes_id_accidente;
         //----- lookup - accidentes_muni_investigacion
         $this->look_accidentes_muni_investigacion = $this->accidentes_muni_investigacion; 
         $this->Lookup->lookup_accidentes_muni_investigacion($this->look_accidentes_muni_investigacion, $this->accidentes_muni_investigacion) ; 
         $this->look_accidentes_muni_investigacion = ($this->look_accidentes_muni_investigacion == "&nbsp;") ? "" : $this->look_accidentes_muni_investigacion; 
         //----- lookup - accidentes_depto_investigacion
         $this->look_accidentes_depto_investigacion = $this->accidentes_depto_investigacion; 
         $this->Lookup->lookup_accidentes_depto_investigacion($this->look_accidentes_depto_investigacion, $this->accidentes_depto_investigacion) ; 
         $this->look_accidentes_depto_investigacion = ($this->look_accidentes_depto_investigacion == "&nbsp;") ? "" : $this->look_accidentes_depto_investigacion; 
         //----- lookup - accidentes_id_trabajador
         $this->look_accidentes_id_trabajador = $this->accidentes_id_trabajador; 
         $this->Lookup->lookup_accidentes_id_trabajador($this->look_accidentes_id_trabajador, $this->accidentes_id_trabajador) ; 
         $this->look_accidentes_id_trabajador = ($this->look_accidentes_id_trabajador == "&nbsp;") ? "" : $this->look_accidentes_id_trabajador; 
         //----- lookup - empleados_cargo
         $this->look_empleados_cargo = $this->empleados_cargo; 
         $this->Lookup->lookup_empleados_cargo($this->look_empleados_cargo, $this->empleados_cargo) ; 
         $this->look_empleados_cargo = ($this->look_empleados_cargo == "&nbsp;") ? "" : $this->look_empleados_cargo; 
         //----- lookup - empleados_tipocont
         $this->look_empleados_tipocont = $this->empleados_tipocont; 
         $this->Lookup->lookup_empleados_tipocont($this->look_empleados_tipocont) ; 
         $this->look_empleados_tipocont = ($this->look_empleados_tipocont == "&nbsp;") ? "" : $this->look_empleados_tipocont; 
         //----- lookup - accidentes_ciudad
         $this->look_accidentes_ciudad = $this->accidentes_ciudad; 
         $this->Lookup->lookup_accidentes_ciudad($this->look_accidentes_ciudad, $this->accidentes_ciudad) ; 
         $this->look_accidentes_ciudad = ($this->look_accidentes_ciudad == "&nbsp;") ? "" : $this->look_accidentes_ciudad; 
         //----- lookup - accidentes_depto
         $this->look_accidentes_depto = $this->accidentes_depto; 
         $this->Lookup->lookup_accidentes_depto($this->look_accidentes_depto, $this->accidentes_depto) ; 
         $this->look_accidentes_depto = ($this->look_accidentes_depto == "&nbsp;") ? "" : $this->look_accidentes_depto; 
         //----- lookup - accidentes_factor_riesgo
         $this->look_accidentes_factor_riesgo = $this->accidentes_factor_riesgo; 
         $this->Lookup->lookup_accidentes_factor_riesgo($this->look_accidentes_factor_riesgo, $this->accidentes_factor_riesgo) ; 
         $this->look_accidentes_factor_riesgo = ($this->look_accidentes_factor_riesgo == "&nbsp;") ? "" : $this->look_accidentes_factor_riesgo; 
         //----- lookup - accidentes_condicion_insegura
         $this->look_accidentes_condicion_insegura = $this->accidentes_condicion_insegura; 
         $this->Lookup->lookup_accidentes_condicion_insegura($this->look_accidentes_condicion_insegura, $this->accidentes_condicion_insegura) ; 
         $this->look_accidentes_condicion_insegura = ($this->look_accidentes_condicion_insegura == "&nbsp;") ? "" : $this->look_accidentes_condicion_insegura; 
         //----- lookup - accidentes_actos_inseguros
         $this->look_accidentes_actos_inseguros = $this->accidentes_actos_inseguros; 
         $this->Lookup->lookup_accidentes_actos_inseguros($this->look_accidentes_actos_inseguros, $this->accidentes_actos_inseguros) ; 
         $this->look_accidentes_actos_inseguros = ($this->look_accidentes_actos_inseguros == "&nbsp;") ? "" : $this->look_accidentes_actos_inseguros; 
         //----- lookup - accidentes_factores_trabajo
         $this->look_accidentes_factores_trabajo = $this->accidentes_factores_trabajo; 
         $this->Lookup->lookup_accidentes_factores_trabajo($this->look_accidentes_factores_trabajo, $this->accidentes_factores_trabajo) ; 
         $this->look_accidentes_factores_trabajo = ($this->look_accidentes_factores_trabajo == "&nbsp;") ? "" : $this->look_accidentes_factores_trabajo; 
         //----- lookup - accidentes_factores_personales
         $this->look_accidentes_factores_personales = $this->accidentes_factores_personales; 
         $this->Lookup->lookup_accidentes_factores_personales($this->look_accidentes_factores_personales, $this->accidentes_factores_personales) ; 
         $this->look_accidentes_factores_personales = ($this->look_accidentes_factores_personales == "&nbsp;") ? "" : $this->look_accidentes_factores_personales; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['field_order'] as $Cada_col)
         { 
            if ((!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off") && !in_array($Cada_col, $this->Sub_Consultas))
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['embutida'])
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
   //----- accidentes_fecha_investigacion
   function NM_export_accidentes_fecha_investigacion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->accidentes_fecha_investigacion = substr($this->accidentes_fecha_investigacion, 0, 10);
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         if (empty($this->accidentes_fecha_investigacion) || $this->accidentes_fecha_investigacion == "0000-00-00")
         {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_fecha_investigacion, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         else
         {
             $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->accidentes_fecha_investigacion);
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode($this->SC_date_conf_region);
         }
         $this->Xls_col++;
   }
   //----- accidentes_investigador
   function NM_export_accidentes_investigador()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->accidentes_investigador))
         {
             $this->accidentes_investigador = sc_convert_encoding($this->accidentes_investigador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->accidentes_investigador))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->accidentes_investigador);
         $this->Xls_col++;
   }
   //----- accidentes_muni_investigacion
   function NM_export_accidentes_muni_investigacion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_muni_investigacion))
         {
             $this->look_accidentes_muni_investigacion = sc_convert_encoding($this->look_accidentes_muni_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_muni_investigacion))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_muni_investigacion);
         $this->Xls_col++;
   }
   //----- accidentes_depto_investigacion
   function NM_export_accidentes_depto_investigacion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_depto_investigacion))
         {
             $this->look_accidentes_depto_investigacion = sc_convert_encoding($this->look_accidentes_depto_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_depto_investigacion))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_depto_investigacion);
         $this->Xls_col++;
   }
   //----- accidentes_id_trabajador
   function NM_export_accidentes_id_trabajador()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_id_trabajador))
         {
             $this->look_accidentes_id_trabajador = sc_convert_encoding($this->look_accidentes_id_trabajador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_id_trabajador))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_id_trabajador);
         $this->Xls_col++;
   }
   //----- empleados_fecha_ing
   function NM_export_empleados_fecha_ing()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->empleados_fecha_ing = substr($this->empleados_fecha_ing, 0, 10);
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         if (empty($this->empleados_fecha_ing) || $this->empleados_fecha_ing == "0000-00-00")
         {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->empleados_fecha_ing, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         else
         {
             $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->empleados_fecha_ing);
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode($this->SC_date_conf_region);
         }
         $this->Xls_col++;
   }
   //----- empleados_cargo
   function NM_export_empleados_cargo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_empleados_cargo))
         {
             $this->look_empleados_cargo = sc_convert_encoding($this->look_empleados_cargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_empleados_cargo))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_empleados_cargo);
         $this->Xls_col++;
   }
   //----- empleados_tipocont
   function NM_export_empleados_tipocont()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_empleados_tipocont))
         {
             $this->look_empleados_tipocont = sc_convert_encoding($this->look_empleados_tipocont, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_empleados_tipocont))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_empleados_tipocont);
         $this->Xls_col++;
   }
   //----- empleados_id_empleado
   function NM_export_empleados_id_empleado()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->empleados_id_empleado = html_entity_decode($this->empleados_id_empleado, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->empleados_id_empleado = strip_tags($this->empleados_id_empleado);
         if (!NM_is_utf8($this->empleados_id_empleado))
         {
             $this->empleados_id_empleado = sc_convert_encoding($this->empleados_id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->empleados_id_empleado, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- accidentes_fecha_accidente
   function NM_export_accidentes_fecha_accidente()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->accidentes_fecha_accidente = substr($this->accidentes_fecha_accidente, 0, 10);
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         if (empty($this->accidentes_fecha_accidente) || $this->accidentes_fecha_accidente == "0000-00-00")
         {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_fecha_accidente, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         else
         {
             $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->accidentes_fecha_accidente);
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode($this->SC_date_conf_region);
         }
         $this->Xls_col++;
   }
   //----- accidentes_hora_accidente
   function NM_export_accidentes_hora_accidente()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
      if (!empty($this->accidentes_hora_accidente))
      {
         $conteudo_x =  $this->accidentes_hora_accidente;
         nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->accidentes_hora_accidente, "HH:II:SS  ");
             $this->accidentes_hora_accidente = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
         } 
      }
         if (!NM_is_utf8($this->accidentes_hora_accidente))
         {
             $this->accidentes_hora_accidente = sc_convert_encoding($this->accidentes_hora_accidente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_hora_accidente, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- accidentes_ciudad
   function NM_export_accidentes_ciudad()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_ciudad))
         {
             $this->look_accidentes_ciudad = sc_convert_encoding($this->look_accidentes_ciudad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_ciudad))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_ciudad);
         $this->Xls_col++;
   }
   //----- accidentes_depto
   function NM_export_accidentes_depto()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_depto))
         {
             $this->look_accidentes_depto = sc_convert_encoding($this->look_accidentes_depto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_depto))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_depto);
         $this->Xls_col++;
   }
   //----- accidentes_factor_riesgo
   function NM_export_accidentes_factor_riesgo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_factor_riesgo))
         {
             $this->look_accidentes_factor_riesgo = sc_convert_encoding($this->look_accidentes_factor_riesgo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_factor_riesgo))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_factor_riesgo);
         $this->Xls_col++;
   }
   //----- accidentes_descripcion
   function NM_export_accidentes_descripcion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->accidentes_descripcion = html_entity_decode($this->accidentes_descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion = strip_tags($this->accidentes_descripcion);
         if (!NM_is_utf8($this->accidentes_descripcion))
         {
             $this->accidentes_descripcion = sc_convert_encoding($this->accidentes_descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_descripcion, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- accidentes_descripcion_test
   function NM_export_accidentes_descripcion_test()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->accidentes_descripcion_test = html_entity_decode($this->accidentes_descripcion_test, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion_test = strip_tags($this->accidentes_descripcion_test);
         if (!NM_is_utf8($this->accidentes_descripcion_test))
         {
             $this->accidentes_descripcion_test = sc_convert_encoding($this->accidentes_descripcion_test, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_descripcion_test, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- accidentes_observaciones
   function NM_export_accidentes_observaciones()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->accidentes_observaciones = html_entity_decode($this->accidentes_observaciones, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_observaciones = strip_tags($this->accidentes_observaciones);
         if (!NM_is_utf8($this->accidentes_observaciones))
         {
             $this->accidentes_observaciones = sc_convert_encoding($this->accidentes_observaciones, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->accidentes_observaciones, PHPExcel_Cell_DataType::TYPE_STRING);
         $this->Xls_col++;
   }
   //----- accidentes_condicion_insegura
   function NM_export_accidentes_condicion_insegura()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_condicion_insegura))
         {
             $this->look_accidentes_condicion_insegura = sc_convert_encoding($this->look_accidentes_condicion_insegura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_condicion_insegura))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_condicion_insegura);
         $this->Xls_col++;
   }
   //----- accidentes_actos_inseguros
   function NM_export_accidentes_actos_inseguros()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_actos_inseguros))
         {
             $this->look_accidentes_actos_inseguros = sc_convert_encoding($this->look_accidentes_actos_inseguros, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_actos_inseguros))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_actos_inseguros);
         $this->Xls_col++;
   }
   //----- accidentes_factores_trabajo
   function NM_export_accidentes_factores_trabajo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_factores_trabajo))
         {
             $this->look_accidentes_factores_trabajo = sc_convert_encoding($this->look_accidentes_factores_trabajo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_factores_trabajo))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_factores_trabajo);
         $this->Xls_col++;
   }
   //----- accidentes_factores_personales
   function NM_export_accidentes_factores_personales()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_accidentes_factores_personales))
         {
             $this->look_accidentes_factores_personales = sc_convert_encoding($this->look_accidentes_factores_personales, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         if (is_numeric($this->look_accidentes_factores_personales))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('###0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_accidentes_factores_personales);
         $this->Xls_col++;
   }
   //----- accidentes_fecha_investigacion
   function NM_sub_cons_accidentes_fecha_investigacion()
   {
         $this->accidentes_fecha_investigacion = substr($this->accidentes_fecha_investigacion, 0, 10);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_fecha_investigacion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "data";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = $this->SC_date_conf_region;
         $this->Xls_col++;
   }
   //----- accidentes_investigador
   function NM_sub_cons_accidentes_investigador()
   {
         if (!NM_is_utf8($this->accidentes_investigador))
         {
             $this->accidentes_investigador = sc_convert_encoding($this->accidentes_investigador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_investigador;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_muni_investigacion
   function NM_sub_cons_accidentes_muni_investigacion()
   {
         if (!NM_is_utf8($this->look_accidentes_muni_investigacion))
         {
             $this->look_accidentes_muni_investigacion = sc_convert_encoding($this->look_accidentes_muni_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_muni_investigacion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_depto_investigacion
   function NM_sub_cons_accidentes_depto_investigacion()
   {
         if (!NM_is_utf8($this->look_accidentes_depto_investigacion))
         {
             $this->look_accidentes_depto_investigacion = sc_convert_encoding($this->look_accidentes_depto_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_depto_investigacion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_id_trabajador
   function NM_sub_cons_accidentes_id_trabajador()
   {
         if (!NM_is_utf8($this->look_accidentes_id_trabajador))
         {
             $this->look_accidentes_id_trabajador = sc_convert_encoding($this->look_accidentes_id_trabajador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_id_trabajador;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- empleados_fecha_ing
   function NM_sub_cons_empleados_fecha_ing()
   {
         $this->empleados_fecha_ing = substr($this->empleados_fecha_ing, 0, 10);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->empleados_fecha_ing;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "data";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = $this->SC_date_conf_region;
         $this->Xls_col++;
   }
   //----- empleados_cargo
   function NM_sub_cons_empleados_cargo()
   {
         if (!NM_is_utf8($this->look_empleados_cargo))
         {
             $this->look_empleados_cargo = sc_convert_encoding($this->look_empleados_cargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_empleados_cargo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- empleados_tipocont
   function NM_sub_cons_empleados_tipocont()
   {
         if (!NM_is_utf8($this->look_empleados_tipocont))
         {
             $this->look_empleados_tipocont = sc_convert_encoding($this->look_empleados_tipocont, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_empleados_tipocont;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- empleados_id_empleado
   function NM_sub_cons_empleados_id_empleado()
   {
         $this->empleados_id_empleado = html_entity_decode($this->empleados_id_empleado, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->empleados_id_empleado = strip_tags($this->empleados_id_empleado);
         if (!NM_is_utf8($this->empleados_id_empleado))
         {
             $this->empleados_id_empleado = sc_convert_encoding($this->empleados_id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->empleados_id_empleado;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- accidentes_fecha_accidente
   function NM_sub_cons_accidentes_fecha_accidente()
   {
         $this->accidentes_fecha_accidente = substr($this->accidentes_fecha_accidente, 0, 10);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_fecha_accidente;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "data";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = $this->SC_date_conf_region;
         $this->Xls_col++;
   }
   //----- accidentes_hora_accidente
   function NM_sub_cons_accidentes_hora_accidente()
   {
      if (!empty($this->accidentes_hora_accidente))
      {
         $conteudo_x =  $this->accidentes_hora_accidente;
         nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->accidentes_hora_accidente, "HH:II:SS  ");
             $this->accidentes_hora_accidente = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
         } 
      }
         if (!NM_is_utf8($this->accidentes_hora_accidente))
         {
             $this->accidentes_hora_accidente = sc_convert_encoding($this->accidentes_hora_accidente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_hora_accidente;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- accidentes_ciudad
   function NM_sub_cons_accidentes_ciudad()
   {
         if (!NM_is_utf8($this->look_accidentes_ciudad))
         {
             $this->look_accidentes_ciudad = sc_convert_encoding($this->look_accidentes_ciudad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_ciudad;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_depto
   function NM_sub_cons_accidentes_depto()
   {
         if (!NM_is_utf8($this->look_accidentes_depto))
         {
             $this->look_accidentes_depto = sc_convert_encoding($this->look_accidentes_depto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_depto;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_factor_riesgo
   function NM_sub_cons_accidentes_factor_riesgo()
   {
         if (!NM_is_utf8($this->look_accidentes_factor_riesgo))
         {
             $this->look_accidentes_factor_riesgo = sc_convert_encoding($this->look_accidentes_factor_riesgo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_factor_riesgo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_descripcion
   function NM_sub_cons_accidentes_descripcion()
   {
         $this->accidentes_descripcion = html_entity_decode($this->accidentes_descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion = strip_tags($this->accidentes_descripcion);
         if (!NM_is_utf8($this->accidentes_descripcion))
         {
             $this->accidentes_descripcion = sc_convert_encoding($this->accidentes_descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_descripcion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- accidentes_descripcion_test
   function NM_sub_cons_accidentes_descripcion_test()
   {
         $this->accidentes_descripcion_test = html_entity_decode($this->accidentes_descripcion_test, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion_test = strip_tags($this->accidentes_descripcion_test);
         if (!NM_is_utf8($this->accidentes_descripcion_test))
         {
             $this->accidentes_descripcion_test = sc_convert_encoding($this->accidentes_descripcion_test, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_descripcion_test;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- accidentes_observaciones
   function NM_sub_cons_accidentes_observaciones()
   {
         $this->accidentes_observaciones = html_entity_decode($this->accidentes_observaciones, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_observaciones = strip_tags($this->accidentes_observaciones);
         if (!NM_is_utf8($this->accidentes_observaciones))
         {
             $this->accidentes_observaciones = sc_convert_encoding($this->accidentes_observaciones, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->accidentes_observaciones;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- accidentes_condicion_insegura
   function NM_sub_cons_accidentes_condicion_insegura()
   {
         if (!NM_is_utf8($this->look_accidentes_condicion_insegura))
         {
             $this->look_accidentes_condicion_insegura = sc_convert_encoding($this->look_accidentes_condicion_insegura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_condicion_insegura;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_actos_inseguros
   function NM_sub_cons_accidentes_actos_inseguros()
   {
         if (!NM_is_utf8($this->look_accidentes_actos_inseguros))
         {
             $this->look_accidentes_actos_inseguros = sc_convert_encoding($this->look_accidentes_actos_inseguros, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_actos_inseguros;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_factores_trabajo
   function NM_sub_cons_accidentes_factores_trabajo()
   {
         if (!NM_is_utf8($this->look_accidentes_factores_trabajo))
         {
             $this->look_accidentes_factores_trabajo = sc_convert_encoding($this->look_accidentes_factores_trabajo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_factores_trabajo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- accidentes_factores_personales
   function NM_sub_cons_accidentes_factores_personales()
   {
         if (!NM_is_utf8($this->look_accidentes_factores_personales))
         {
             $this->look_accidentes_factores_personales = sc_convert_encoding($this->look_accidentes_factores_personales, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_accidentes_factores_personales;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "###0";
         $this->Xls_col++;
   }
   //----- planaccion
   function NM_sub_cons_planaccion()
   {
         $this->Rows_sub_planaccion = array();
         $GLOBALS["script_case_init"] = $this->Ini->sc_page;
         $GLOBALS["nmgp_parms"] = "nmgp_opcao?#?xls?@?var_accidente?#?" . str_replace("'", "@aspass@", $this->Orig_accidentes_id_accidente) . "?@?";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida'] = true;
         if (method_exists($this->grid_plan_accion, "controle"))
         {
             $this->grid_plan_accion->controle();
             if (isset($_SESSION['scriptcase']['export_return']))
             {
                 $this->row_sub = 1;
                 foreach ($_SESSION['scriptcase']['export_return']['label'] as $icol => $dados)
                 {
                     $this->arr_export['lines'][$this->Xls_row][$this->Xls_col] = $dados;
                     $this->Xls_col++;
                 }
                 $this->row_sub++;
                 if (isset($_SESSION['scriptcase']['export_return']['lines']))
                 {
                     $xls_col_base = $this->Xls_col;
                     foreach ($_SESSION['scriptcase']['export_return']['lines'] as $line => $cols)
                     {
                         $this->Xls_col = $xls_col_base;
                         $prim_col = true;
                         foreach ($cols as $icol => $dados)
                         {
                             $this->Rows_sub_planaccion[$this->row_sub][$icol] = $dados;
                             if ($prim_col && $this->row_sub > 1)
                             {
                                 if (isset($this->Rows_sub_planaccion[$this->row_sub][$icol]['col_span_i']))
                                 {
                                    $this->Rows_sub_planaccion[$this->row_sub][$icol]['col_span_i'] += $this->arr_span['planaccion'];
                                 }
                                 else
                                 {
                                    $this->Rows_sub_planaccion[$this->row_sub][$icol]['col_span_i'] = $this->arr_span['planaccion'];
                                 }
                                $prim_col = false;
                             }
                             $this->Xls_col++;
                         }
                         $this->row_sub++;
                     }
                 }
             }
             else
             {
                 $this->Xls_col++;
             }
         }
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_accion']['embutida'] = false;
         $this->Xls_col++;
   }
   //----- equipo
   function NM_sub_cons_equipo()
   {
         $this->Rows_sub_equipo = array();
         $GLOBALS["script_case_init"] = $this->Ini->sc_page;
         $GLOBALS["nmgp_parms"] = "nmgp_opcao?#?xls?@?var_accidente?#?" . str_replace("'", "@aspass@", $this->Orig_accidentes_id_accidente) . "?@?";
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida'] = true;
         if (method_exists($this->grid_equipo_investigador, "controle"))
         {
             $this->grid_equipo_investigador->controle();
             if (isset($_SESSION['scriptcase']['export_return']))
             {
                 $this->row_sub = 1;
                 foreach ($_SESSION['scriptcase']['export_return']['label'] as $icol => $dados)
                 {
                     $this->arr_export['lines'][$this->Xls_row][$this->Xls_col] = $dados;
                     $this->Xls_col++;
                 }
                 $this->row_sub++;
                 if (isset($_SESSION['scriptcase']['export_return']['lines']))
                 {
                     $xls_col_base = $this->Xls_col;
                     foreach ($_SESSION['scriptcase']['export_return']['lines'] as $line => $cols)
                     {
                         $this->Xls_col = $xls_col_base;
                         $prim_col = true;
                         foreach ($cols as $icol => $dados)
                         {
                             $this->Rows_sub_equipo[$this->row_sub][$icol] = $dados;
                             if ($prim_col && $this->row_sub > 1)
                             {
                                 if (isset($this->Rows_sub_equipo[$this->row_sub][$icol]['col_span_i']))
                                 {
                                    $this->Rows_sub_equipo[$this->row_sub][$icol]['col_span_i'] += $this->arr_span['equipo'];
                                 }
                                 else
                                 {
                                    $this->Rows_sub_equipo[$this->row_sub][$icol]['col_span_i'] = $this->arr_span['equipo'];
                                 }
                                $prim_col = false;
                             }
                             $this->Xls_col++;
                         }
                         $this->row_sub++;
                     }
                 }
             }
             else
             {
                 $this->Xls_col++;
             }
         }
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_equipo_investigador']['embutida'] = false;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>FORMATO DE INVESTIGACION DE AT :: Excel</TITLE>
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
<form name="Fdown" method="get" action="formato_investigacion_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="formato_investigacion"> 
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
function enlaces_head(){
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'off';
}
}

?>

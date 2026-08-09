<?php
   include_once('formato_investigacion_session.php');
   session_start();
   if (!function_exists("NM_is_utf8"))
   {
       include_once("../_lib/lib/php/nm_utf8.php");
   }
    $Ord_Cmp = new formato_investigacion_Ord_cmp(); 
    $Ord_Cmp->Ord_cmp_init();
   
class formato_investigacion_Ord_cmp
{
function Ord_cmp_init()
{
  global $sc_init, $path_img, $path_btn, $tab_ger_campos, $tab_def_campos, $tab_converte, $tab_labels, $embbed, $tbar_pos, $_POST, $_GET;
   if (isset($_POST['script_case_init']))
   {
       $sc_init    = filter_input(INPUT_POST, 'script_case_init', FILTER_SANITIZE_NUMBER_INT);
       $path_img   = filter_input(INPUT_POST, 'path_img', FILTER_SANITIZE_STRING);
       $path_btn   = filter_input(INPUT_POST, 'path_btn', FILTER_SANITIZE_STRING);
       $use_alias  = (isset($_POST['use_alias']))  ? filter_input(INPUT_POST, 'use_alias', FILTER_SANITIZE_STRING)  : "S";
       $fsel_ok    = filter_input(INPUT_POST, 'fsel_ok', FILTER_SANITIZE_STRING);
       $campos_sel = filter_input(INPUT_POST, 'campos_sel', FILTER_SANITIZE_STRING);
       $sel_regra  = filter_input(INPUT_POST, 'sel_regra', FILTER_SANITIZE_STRING);
       $embbed     = isset($_POST['embbed_groupby']) && 'Y' == $_POST['embbed_groupby'];
       $tbar_pos   = filter_input(INPUT_POST, 'toolbar_pos', FILTER_SANITIZE_SPECIAL_CHARS);
   }
   elseif (isset($_GET['script_case_init']))
   {
       $sc_init    = filter_input(INPUT_GET, 'script_case_init', FILTER_SANITIZE_NUMBER_INT);
       $path_img   = filter_input(INPUT_GET, 'path_img', FILTER_SANITIZE_STRING);
       $path_btn   = filter_input(INPUT_GET, 'path_btn', FILTER_SANITIZE_STRING);
       $use_alias  = (isset($_GET['use_alias']))  ? filter_input(INPUT_GET, 'use_alias', FILTER_SANITIZE_STRING)  : "S";
       $fsel_ok    = filter_input(INPUT_GET, 'fsel_ok', FILTER_SANITIZE_STRING);
       $campos_sel = filter_input(INPUT_GET, 'campos_sel', FILTER_SANITIZE_STRING);
       $sel_regra  = filter_input(INPUT_GET, 'sel_regra', FILTER_SANITIZE_STRING);
       $embbed     = isset($_GET['embbed_groupby']) && 'Y' == $_GET['embbed_groupby'];
       $tbar_pos   = filter_input(INPUT_GET, 'toolbar_pos', FILTER_SANITIZE_SPECIAL_CHARS);
   }
   $STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
   $NM_arq_lang = "../_lib/lang/" . $STR_lang . ".lang.php";
   $this->Nm_lang = array();
   if (is_file($NM_arq_lang))
   {
       include_once($NM_arq_lang);
   }
   
   $tab_ger_campos = array();
   $tab_def_campos = array();
   $tab_labels     = array();
   $tab_ger_campos['accidentes_fecha_investigacion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_fecha_investigacion'] = "accidentes_fecha_investigacion";
       $tab_converte["accidentes_fecha_investigacion"]   = "accidentes_fecha_investigacion";
   }
   else
   {
       $tab_def_campos['accidentes_fecha_investigacion'] = "accidentes.fecha_investigacion";
       $tab_converte["accidentes.fecha_investigacion"]   = "accidentes_fecha_investigacion";
   }
   $tab_labels["accidentes_fecha_investigacion"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_fecha_investigacion"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_fecha_investigacion"] : "Fecha Investigación";
   $tab_ger_campos['accidentes_investigador'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_investigador'] = "accidentes_investigador";
       $tab_converte["accidentes_investigador"]   = "accidentes_investigador";
   }
   else
   {
       $tab_def_campos['accidentes_investigador'] = "accidentes.investigador";
       $tab_converte["accidentes.investigador"]   = "accidentes_investigador";
   }
   $tab_labels["accidentes_investigador"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_investigador"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_investigador"] : "Equipo Investigador";
   $tab_ger_campos['accidentes_muni_investigacion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_muni_investigacion'] = "accidentes_muni_investigacion";
       $tab_converte["accidentes_muni_investigacion"]   = "accidentes_muni_investigacion";
   }
   else
   {
       $tab_def_campos['accidentes_muni_investigacion'] = "accidentes.muni_investigacion";
       $tab_converte["accidentes.muni_investigacion"]   = "accidentes_muni_investigacion";
   }
   $tab_labels["accidentes_muni_investigacion"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_muni_investigacion"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_muni_investigacion"] : "Municipio";
   $tab_ger_campos['accidentes_depto_investigacion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_depto_investigacion'] = "accidentes_depto_investigacion";
       $tab_converte["accidentes_depto_investigacion"]   = "accidentes_depto_investigacion";
   }
   else
   {
       $tab_def_campos['accidentes_depto_investigacion'] = "accidentes.depto_investigacion";
       $tab_converte["accidentes.depto_investigacion"]   = "accidentes_depto_investigacion";
   }
   $tab_labels["accidentes_depto_investigacion"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_depto_investigacion"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_depto_investigacion"] : "Departamento";
   $tab_ger_campos['accidentes_id_trabajador'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_id_trabajador'] = "accidentes_id_trabajador";
       $tab_converte["accidentes_id_trabajador"]   = "accidentes_id_trabajador";
   }
   else
   {
       $tab_def_campos['accidentes_id_trabajador'] = "accidentes.id_trabajador";
       $tab_converte["accidentes.id_trabajador"]   = "accidentes_id_trabajador";
   }
   $tab_labels["accidentes_id_trabajador"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_id_trabajador"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_id_trabajador"] : "Nombre";
   $tab_ger_campos['empleados_fecha_ing'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['empleados_fecha_ing'] = "empleados_fecha_ing";
       $tab_converte["empleados_fecha_ing"]   = "empleados_fecha_ing";
   }
   else
   {
       $tab_def_campos['empleados_fecha_ing'] = "empleados.Fecha_ing";
       $tab_converte["empleados.Fecha_ing"]   = "empleados_fecha_ing";
   }
   $tab_labels["empleados_fecha_ing"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_fecha_ing"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_fecha_ing"] : "Fecha de Ingreso";
   $tab_ger_campos['empleados_cargo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['empleados_cargo'] = "empleados_cargo";
       $tab_converte["empleados_cargo"]   = "empleados_cargo";
   }
   else
   {
       $tab_def_campos['empleados_cargo'] = "empleados.cargo";
       $tab_converte["empleados.cargo"]   = "empleados_cargo";
   }
   $tab_labels["empleados_cargo"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_cargo"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_cargo"] : "Cargo";
   $tab_ger_campos['empleados_tipocont'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['empleados_tipocont'] = "empleados_tipocont";
       $tab_converte["empleados_tipocont"]   = "empleados_tipocont";
   }
   else
   {
       $tab_def_campos['empleados_tipocont'] = "empleados.tipocont";
       $tab_converte["empleados.tipocont"]   = "empleados_tipocont";
   }
   $tab_labels["empleados_tipocont"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_tipocont"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_tipocont"] : "Tipo de Contrato";
   $tab_ger_campos['empleados_id_empleado'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['empleados_id_empleado'] = "empleados_id_empleado";
       $tab_converte["empleados_id_empleado"]   = "empleados_id_empleado";
   }
   else
   {
       $tab_def_campos['empleados_id_empleado'] = "empleados.id_empleado";
       $tab_converte["empleados.id_empleado"]   = "empleados_id_empleado";
   }
   $tab_labels["empleados_id_empleado"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_id_empleado"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["empleados_id_empleado"] : "No. Documento";
   $tab_ger_campos['accidentes_fecha_accidente'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_fecha_accidente'] = "accidentes_fecha_accidente";
       $tab_converte["accidentes_fecha_accidente"]   = "accidentes_fecha_accidente";
   }
   else
   {
       $tab_def_campos['accidentes_fecha_accidente'] = "accidentes.fecha_accidente";
       $tab_converte["accidentes.fecha_accidente"]   = "accidentes_fecha_accidente";
   }
   $tab_labels["accidentes_fecha_accidente"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_fecha_accidente"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_fecha_accidente"] : "Fecha Accidente";
   $tab_ger_campos['accidentes_hora_accidente'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_hora_accidente'] = "accidentes_hora_accidente";
       $tab_converte["accidentes_hora_accidente"]   = "accidentes_hora_accidente";
   }
   else
   {
       $tab_def_campos['accidentes_hora_accidente'] = "accidentes.hora_accidente";
       $tab_converte["accidentes.hora_accidente"]   = "accidentes_hora_accidente";
   }
   $tab_labels["accidentes_hora_accidente"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_hora_accidente"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_hora_accidente"] : "Hora Accidente";
   $tab_ger_campos['accidentes_ciudad'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_ciudad'] = "accidentes_ciudad";
       $tab_converte["accidentes_ciudad"]   = "accidentes_ciudad";
   }
   else
   {
       $tab_def_campos['accidentes_ciudad'] = "accidentes.ciudad";
       $tab_converte["accidentes.ciudad"]   = "accidentes_ciudad";
   }
   $tab_labels["accidentes_ciudad"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_ciudad"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_ciudad"] : "Municipio";
   $tab_ger_campos['accidentes_depto'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_depto'] = "accidentes_depto";
       $tab_converte["accidentes_depto"]   = "accidentes_depto";
   }
   else
   {
       $tab_def_campos['accidentes_depto'] = "accidentes.depto";
       $tab_converte["accidentes.depto"]   = "accidentes_depto";
   }
   $tab_labels["accidentes_depto"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_depto"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_depto"] : "Departamento";
   $tab_ger_campos['accidentes_factor_riesgo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_factor_riesgo'] = "accidentes_factor_riesgo";
       $tab_converte["accidentes_factor_riesgo"]   = "accidentes_factor_riesgo";
   }
   else
   {
       $tab_def_campos['accidentes_factor_riesgo'] = "accidentes.factor_riesgo";
       $tab_converte["accidentes.factor_riesgo"]   = "accidentes_factor_riesgo";
   }
   $tab_labels["accidentes_factor_riesgo"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factor_riesgo"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factor_riesgo"] : "Factor de Riesgo";
   $tab_ger_campos['accidentes_descripcion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_descripcion'] = "accidentes_descripcion";
       $tab_converte["accidentes_descripcion"]   = "accidentes_descripcion";
   }
   else
   {
       $tab_def_campos['accidentes_descripcion'] = "accidentes.descripcion";
       $tab_converte["accidentes.descripcion"]   = "accidentes_descripcion";
   }
   $tab_labels["accidentes_descripcion"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_descripcion"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_descripcion"] : "Descripcion del Accidente (FURAT)";
   $tab_ger_campos['accidentes_descripcion_test'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_descripcion_test'] = "accidentes_descripcion_test";
       $tab_converte["accidentes_descripcion_test"]   = "accidentes_descripcion_test";
   }
   else
   {
       $tab_def_campos['accidentes_descripcion_test'] = "accidentes.descripcion_test";
       $tab_converte["accidentes.descripcion_test"]   = "accidentes_descripcion_test";
   }
   $tab_labels["accidentes_descripcion_test"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_descripcion_test"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_descripcion_test"] : "Descripcion de los Testigos";
   $tab_ger_campos['accidentes_observaciones'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_observaciones'] = "accidentes_observaciones";
       $tab_converte["accidentes_observaciones"]   = "accidentes_observaciones";
   }
   else
   {
       $tab_def_campos['accidentes_observaciones'] = "accidentes.observaciones";
       $tab_converte["accidentes.observaciones"]   = "accidentes_observaciones";
   }
   $tab_labels["accidentes_observaciones"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_observaciones"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_observaciones"] : "Observaciones del Equipo Investigador";
   $tab_ger_campos['accidentes_condicion_insegura'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_condicion_insegura'] = "accidentes_condicion_insegura";
       $tab_converte["accidentes_condicion_insegura"]   = "accidentes_condicion_insegura";
   }
   else
   {
       $tab_def_campos['accidentes_condicion_insegura'] = "accidentes.condicion_insegura";
       $tab_converte["accidentes.condicion_insegura"]   = "accidentes_condicion_insegura";
   }
   $tab_labels["accidentes_condicion_insegura"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_condicion_insegura"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_condicion_insegura"] : "Condicion Insegura";
   $tab_ger_campos['accidentes_actos_inseguros'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_actos_inseguros'] = "accidentes_actos_inseguros";
       $tab_converte["accidentes_actos_inseguros"]   = "accidentes_actos_inseguros";
   }
   else
   {
       $tab_def_campos['accidentes_actos_inseguros'] = "accidentes.actos_inseguros";
       $tab_converte["accidentes.actos_inseguros"]   = "accidentes_actos_inseguros";
   }
   $tab_labels["accidentes_actos_inseguros"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_actos_inseguros"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_actos_inseguros"] : "Actos Inseguros";
   $tab_ger_campos['accidentes_factores_trabajo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_factores_trabajo'] = "accidentes_factores_trabajo";
       $tab_converte["accidentes_factores_trabajo"]   = "accidentes_factores_trabajo";
   }
   else
   {
       $tab_def_campos['accidentes_factores_trabajo'] = "accidentes.factores_trabajo";
       $tab_converte["accidentes.factores_trabajo"]   = "accidentes_factores_trabajo";
   }
   $tab_labels["accidentes_factores_trabajo"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factores_trabajo"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factores_trabajo"] : "Factores del Trabajo";
   $tab_ger_campos['accidentes_factores_personales'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidentes_factores_personales'] = "accidentes_factores_personales";
       $tab_converte["accidentes_factores_personales"]   = "accidentes_factores_personales";
   }
   else
   {
       $tab_def_campos['accidentes_factores_personales'] = "accidentes.factores_personales";
       $tab_converte["accidentes.factores_personales"]   = "accidentes_factores_personales";
   }
   $tab_labels["accidentes_factores_personales"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factores_personales"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["accidentes_factores_personales"] : "Factores Personales";
   $tab_ger_campos['planaccion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['planaccion'] = "planaccion";
       $tab_converte["planaccion"]   = "planaccion";
   }
   else
   {
       $tab_def_campos['planaccion'] = "";
       $tab_converte[""]   = "planaccion";
   }
   $tab_labels["planaccion"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["planaccion"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["planaccion"] : "";
   $tab_ger_campos['equipo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['equipo'] = "equipo";
       $tab_converte["equipo"]   = "equipo";
   }
   else
   {
       $tab_def_campos['equipo'] = "";
       $tab_converte[""]   = "equipo";
   }
   $tab_labels["equipo"]   = (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["equipo"])) ? $_SESSION['sc_session'][$sc_init]['formato_investigacion']['labels']["equipo"] : "";
   $tab_ger_campos['planaccion'] = "none";
   $tab_ger_campos['equipo'] = "none";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['formato_investigacion']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['formato_investigacion']['field_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['formato_investigacion']['field_display'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$sc_init]['formato_investigacion']['php_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$sc_init]['formato_investigacion']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (!isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select']))
   {
       $_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select'] = array();
   }
   
   if ($fsel_ok == "cmp")
   {
       $this->Sel_processa_out_sel($campos_sel);
   }
   else
   {
       if ($embbed)
       {
           ob_start();
           $this->Sel_processa_form();
           $Temp = ob_get_clean();
           echo NM_charset_to_utf8($Temp);
       }
       else
       {
           $this->Sel_processa_form();
       }
   }
   exit;
   
}
function Sel_processa_out_sel($campos_sel)
{
   global $tab_ger_campos, $sc_init, $tab_def_campos, $tab_converte, $embbed;
   $arr_temp = array();
   $campos_sel = explode("@?@", $campos_sel);
   $_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select'] = array();
   $_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_grid']   = "";
   $_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_cmp']    = "";
   foreach ($campos_sel as $campo_sort)
   {
       $ordem = (substr($campo_sort, 0, 1) == "+") ? "asc" : "desc";
       $campo = substr($campo_sort, 1);
       if (isset($tab_converte[$campo]))
       {
           $_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select'][$campo] = $ordem;
       }
   }
?>
    <script language="javascript"> 
<?php
   if (!$embbed)
   {
?>
      self.parent.tb_remove(); 
      parent.nm_gp_submit_ajax('inicio', ''); 
<?php
   }
   else
   {
?>
      nm_gp_submit_ajax('inicio', ''); 
<?php
   }
?>
   </script>
<?php
}
   
function Sel_processa_form()
{
  global $sc_init, $path_img, $path_btn, $tab_ger_campos, $tab_def_campos, $tab_converte, $tab_labels, $embbed, $tbar_pos;
   $size = 10;
   $_SESSION['scriptcase']['charset']  = (isset($this->Nm_lang['Nm_charset']) && !empty($this->Nm_lang['Nm_charset'])) ? $this->Nm_lang['Nm_charset'] : "UTF-8";
   foreach ($this->Nm_lang as $ind => $dados)
   {
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($ind))
      {
          $ind = sc_convert_encoding($ind, $_SESSION['scriptcase']['charset'], "UTF-8");
          $this->Nm_lang[$ind] = $dados;
      }
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
      {
          $this->Nm_lang[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
   }
   $str_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
   include("../_lib/css/" . $str_schema_all . "_grid.php");
   $Str_btn_grid = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
   include("../_lib/buttons/" . $Str_btn_grid);
   if (!function_exists("nmButtonOutput"))
   {
       include_once("../_lib/lib/php/nm_gp_config_btn.php");
   }
   if (!$embbed)
   {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>FORMATO DE INVESTIGACION DE AT</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_dir'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_div'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_div_dir'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $_SESSION['scriptcase']['css_btn_popup'] ?>" /> 
</HEAD>
<BODY class="scGridPage" style="margin: 0px; overflow-x: hidden">
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/jquery/js/jquery.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/jquery/js/jquery-ui.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/jquery_plugin/touch_punch/jquery.ui.touch-punch.min.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/tigra_color_picker/picker.js"></script>
<?php
   }
?>
<script language="javascript"> 
<?php
if ($embbed)
{
?>
  function scSubmitOrderCampos(sPos, sType) {
    $("#id_fsel_ok_sel_ord").val(sType);
    if(sType == 'cmp')
    {
       scPackSelectedOrd();
    }
   return new Promise(function(resolve, reject) {$.ajax({
    type: "POST",
    url: "formato_investigacion_order_campos.php",
    data: {
     script_case_init: $("#id_script_case_init_sel_ord").val(),
     script_case_session: $("#id_script_case_session_sel_ord").val(),
     path_img: $("#id_path_img_sel_ord").val(),
     path_btn: $("#id_path_btn_sel_ord").val(),
     campos_sel: $("#id_campos_sel_sel_ord").val(),
     sel_regra: $("#id_sel_regra_sel_ord").val(),
     fsel_ok: $("#id_fsel_ok_sel_ord").val(),
     embbed_groupby: 'Y'
    }
   }).done(function(data) {
    scBtnOrderCamposHide(sPos);
    $("#sc_id_order_campos_placeholder_" + sPos).find("td").html("");
    var execString = data.toString().replace(/(\<.*?\>)/g, '');
    eval(execString).then(function(){resolve()});
   });});
  }
<?php
}
?>
 // Submeter o formularior
 //-------------------------------------
 function submit_form_Fsel_ord()
 {
     scPackSelectedOrd();
      document.Fsel_ord.submit();
 }
 function scPackSelectedOrd() {
  var fieldList, fieldName, i, selectedFields = new Array;
 fieldList = $("#sc_id_fldord_selected").sortable("toArray");
 for (i = 0; i < fieldList.length; i++) {
  fieldName  = fieldList[i].substr(14);
  selectedFields.push($("#sc_id_class_" + fieldName).val() + fieldName);
 }
 $("#id_campos_sel_sel_ord").val( selectedFields.join("@?@") );
 }
 </script>
<FORM name="Fsel_ord" method="POST">
  <INPUT type="hidden" name="script_case_init"    id="id_script_case_init_sel_ord"    value="<?php echo NM_encode_input($sc_init); ?>"> 
  <INPUT type="hidden" name="script_case_session" id="id_script_case_session_sel_ord" value="<?php echo NM_encode_input(session_id()); ?>"> 
  <INPUT type="hidden" name="path_img"            id="id_path_img_sel_ord"            value="<?php echo NM_encode_input($path_img); ?>"> 
  <INPUT type="hidden" name="path_btn"            id="id_path_btn_sel_ord"            value="<?php echo NM_encode_input($path_btn); ?>"> 
  <INPUT type="hidden" name="fsel_ok"             id="id_fsel_ok_sel_ord"             value=""> 
<?php
if ($embbed)
{
    echo "<div class='scAppDivMoldura'>";
    echo "<table id=\"main_table\" style=\"width: 100%\" cellspacing=0 cellpadding=0>";
}
elseif ($_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'")
{
    echo "<table id=\"main_table\" style=\"position: relative; top: 20px; right: 20px\">";
}
else
{
    echo "<table id=\"main_table\" style=\"position: relative; top: 20px; left: 20px\">";
}
?>
<?php
if (!$embbed)
{
?>
<tr>
<td>
<div class="scGridBorder">
<table width='100%' cellspacing=0 cellpadding=0>
<?php
}
?>
 <tr>
  <td class="<?php echo ($embbed)? 'scAppDivHeader scAppDivHeaderText':'scGridLabelVert'; ?>">
   <?php echo $this->Nm_lang['lang_btns_sort_hint']; ?>
  </td>
 </tr>
 <tr>
  <td class="<?php echo ($embbed)? 'scAppDivContent css_scAppDivContentText':'scGridTabelaTd'; ?>">
   <table class="<?php echo ($embbed)? '':'scGridTabela'; ?>" style="border-width: 0; border-collapse: collapse; width:100%;" cellspacing=0 cellpadding=0>
    <tr class="<?php echo ($embbed)? '':'scGridFieldOddVert'; ?>">
     <td style="vertical-align: top">
     <table>
   <tr><td style="vertical-align: top">
 <script language="javascript" type="text/javascript">
  $(function() {
   $(".sc_ui_litem").mouseover(function() {
    $(this).css("cursor", "all-scroll");
   });
   $("#sc_id_fldord_available").sortable({
    connectWith: ".sc_ui_fldord_selected",
    placeholder: "scAppDivSelectFieldsPlaceholder",
    remove: function(event, ui) {
     var fieldName = $(ui.item[0]).find("select").attr("id");
     $("#" + fieldName).show();
     $('#f_sel_sub').css('display', 'inline-block');
    }
   }).disableSelection();
   $("#sc_id_fldord_selected").sortable({
    connectWith: ".sc_ui_fldord_available",
    placeholder: "scAppDivSelectFieldsPlaceholder",
    remove: function(event, ui) {
     var fieldName = $(ui.item[0]).find("select").attr("id");
     $("#" + fieldName).hide();
     $('#f_sel_sub').css('display', 'inline-block');
    }
   });
   scUpdateListHeight();
  });
  function scUpdateListHeight() {
   $("#sc_id_fldord_available").css("min-height", "<?php echo sizeof($tab_ger_campos) * 26 ?>px");
   $("#sc_id_fldord_selected").css("min-height", "<?php echo sizeof($tab_ger_campos) * 26 ?>px");
  }
 </script>
 <style type="text/css">
  .sc_ui_sortable_ord {
   list-style-type: none;
   margin: 0;
   min-width: 225px;
  }
  .sc_ui_sortable_ord li {
   margin: 0 3px 3px 3px;
   padding: 1px 3px 1px 15px;
   min-height: 18px;
  }
  .sc_ui_sortable_ord li span {
   position: absolute;
   margin-left: -1.3em;
  }
 </style>
    <ul class="sc_ui_sort_groupby sc_ui_sortable_ord sc_ui_fldord_available scAppDivSelectFields" id="sc_id_fldord_available">
<?php
   foreach ($tab_ger_campos as $NM_cada_field => $NM_cada_opc)
   {
       if ($NM_cada_opc != "none")
       {
           if (!isset($_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select'][$tab_def_campos[$NM_cada_field]]))
           {
?>
     <li class="sc_ui_litem scAppDivSelectFieldsEnabled" id="sc_id_itemord_<?php echo NM_encode_input($tab_def_campos[$NM_cada_field]); ?>">
      <?php echo $tab_labels[$NM_cada_field]; ?>
      <select id="sc_id_class_<?php echo NM_encode_input($tab_def_campos[$NM_cada_field]); ?>" class="scAppDivToolbarInput" style="display: none">
       <option value="+">Asc</option>
       <option value="-">Desc</option>
      </select><br/>
     </li>
<?php
           }
       }
   }
?>
    </ul>
   </td>
   <td style="vertical-align: top">
    <ul class="sc_ui_sort_groupby sc_ui_sortable_ord sc_ui_fldord_selected scAppDivSelectFields" id="sc_id_fldord_selected">
<?php
   foreach ($_SESSION['sc_session'][$sc_init]['formato_investigacion']['ordem_select'] as $NM_cada_field => $NM_cada_opc)
   {
       if (isset($tab_converte[$NM_cada_field]))
       {
           $sAscSelected  = " selected";
           $sDescSelected = "";
           if ($NM_cada_opc == "desc")
           {
               $sAscSelected  = "";
               $sDescSelected = " selected";
           }
?>
     <li class="sc_ui_litem scAppDivSelectFieldsEnabled" id="sc_id_itemord_<?php echo $NM_cada_field; ?>">
      <?php echo $tab_labels[$tab_converte[$NM_cada_field]]; ?>
      <select id="sc_id_class_<?php echo NM_encode_input($tab_def_campos[ $tab_converte[$NM_cada_field] ]); ?>" class="scAppDivToolbarInput" onchange="$('#f_sel_sub').css('display', 'inline-block');">
       <option value="+"<?php echo $sAscSelected; ?>>Asc</option>
       <option value="-"<?php echo $sDescSelected; ?>>Desc</option>
      </select>
     </li>
<?php
       }
   }
?>
    </ul>
    <input type="hidden" name="campos_sel" id="id_campos_sel_sel_ord" value="">
   </td>
   </tr>
   </table>
   </td>
   </tr>
   </table>
  </td>
 </tr>
   <tr><td class="<?php echo ($embbed)? 'scAppDivToolbar':'scGridToolbar'; ?>">
<?php
   if (!$embbed)
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bok", "document.Fsel_ord.fsel_ok.value='cmp';submit_form_Fsel_ord()", "document.Fsel_ord.fsel_ok.value='cmp';submit_form_Fsel_ord()", "f_sel_sub", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bapply", "scSubmitOrderCampos('" . NM_encode_input($tbar_pos) . "', 'cmp')", "scSubmitOrderCampos('" . NM_encode_input($tbar_pos) . "', 'cmp')", "f_sel_sub", "", "", "display: none;", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
  &nbsp;&nbsp;&nbsp;
<?php
   if (!$embbed)
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bsair", "self.parent.tb_remove()", "self.parent.tb_remove()", "Bsair", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnOrderCamposHide('" . NM_encode_input($tbar_pos) . "')", "scBtnOrderCamposHide('" . NM_encode_input($tbar_pos) . "')", "Bsair", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
?>
<?php
   }
?>
   </td>
   </tr>
<?php
if (!$embbed)
{
?>
</table>
</div>
</td>
</tr>
<?php
}
?>
</table>
<?php
if ($embbed)
{
?>
    </div>
<?php
}
?>
</FORM>
<script language="javascript"> 
var bFixed = false;
function ajusta_window_Fsel_ord()
{
<?php
   if ($embbed)
   {
?>
  return false;
<?php
   }
?>
  var mt = $(document.getElementById("main_table"));
  if (0 == mt.width() || 0 == mt.height())
  {
    setTimeout("ajusta_window_Fsel_ord()", 50);
    return;
  }
  else if(!bFixed)
  {
    var oOrig = $(document.Fsel_ord.sel_orig),
        oDest = $(document.Fsel_ord.sel_dest),
        mHeight = Math.max(oOrig.height(), oDest.height()),
        mWidth = Math.max(oOrig.width() + 5, oDest.width() + 5);
    oOrig.height(mHeight);
    oOrig.width(mWidth);
    oDest.height(mHeight);
    oDest.width(mWidth + 15);
    bFixed = true;
    if (navigator.userAgent.indexOf("Chrome/") > 0)
    {
      strMaxHeight = Math.min(($(window.parent).height()-80), mt.height());
      self.parent.tb_resize(strMaxHeight + 40, mt.width() + 40);
      setTimeout("ajusta_window_Fsel_ord()", 50);
      return;
    }
  }
  strMaxHeight = Math.min(($(window.parent).height()-80), mt.height());
  self.parent.tb_resize(strMaxHeight + 40, mt.width() + 40);
}
$( document ).ready(function() {
  ajusta_window_Fsel_ord();
});
</script>
<script>
    ajusta_window_Fsel_ord();
</script>
</BODY>
</HTML>
<?php
}
}

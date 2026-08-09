<?php
   include_once('grid_indicadores_inventario_1_session.php');
   session_start();
   if (!function_exists("NM_is_utf8"))
   {
       include_once("../_lib/lib/php/nm_utf8.php");
   }
    $Ord_Cmp = new grid_indicadores_inventario_1_Ord_cmp(); 
    $Ord_Cmp->Ord_cmp_init();
   
class grid_indicadores_inventario_1_Ord_cmp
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
   $tab_ger_campos['sede'] = "on";
   $tab_def_campos['sede'] = "sede";
   $tab_converte["sede"]   = "sede";
   $tab_labels["sede"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["sede"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["sede"] : "Sede";
   $tab_ger_campos['neto_ene'] = "on";
   $tab_def_campos['neto_ene'] = "neto_ene";
   $tab_converte["neto_ene"]   = "neto_ene";
   $tab_labels["neto_ene"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_ene"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_ene"] : "Neto";
   $tab_ger_campos['porc_ene'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_ene'] = "porc_ene";
       $tab_converte["porc_ene"]   = "porc_ene";
   }
   else
   {
       $tab_def_campos['porc_ene'] = "";
       $tab_converte[""]   = "porc_ene";
   }
   $tab_labels["porc_ene"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_ene"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_ene"] : "%";
   $tab_ger_campos['neto_feb'] = "on";
   $tab_def_campos['neto_feb'] = "neto_feb";
   $tab_converte["neto_feb"]   = "neto_feb";
   $tab_labels["neto_feb"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_feb"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_feb"] : "Neto";
   $tab_ger_campos['porc_feb'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_feb'] = "porc_feb";
       $tab_converte["porc_feb"]   = "porc_feb";
   }
   else
   {
       $tab_def_campos['porc_feb'] = "";
       $tab_converte[""]   = "porc_feb";
   }
   $tab_labels["porc_feb"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_feb"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_feb"] : "%";
   $tab_ger_campos['mar'] = "on";
   $tab_def_campos['mar'] = "mar";
   $tab_converte["mar"]   = "mar";
   $tab_labels["mar"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["mar"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["mar"] : "Neto";
   $tab_ger_campos['porc_mar'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_mar'] = "porc_mar";
       $tab_converte["porc_mar"]   = "porc_mar";
   }
   else
   {
       $tab_def_campos['porc_mar'] = "";
       $tab_converte[""]   = "porc_mar";
   }
   $tab_labels["porc_mar"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_mar"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_mar"] : "%";
   $tab_ger_campos['neto_abr'] = "on";
   $tab_def_campos['neto_abr'] = "neto_abr";
   $tab_converte["neto_abr"]   = "neto_abr";
   $tab_labels["neto_abr"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_abr"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_abr"] : "Neto";
   $tab_ger_campos['porc_abr'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_abr'] = "porc_abr";
       $tab_converte["porc_abr"]   = "porc_abr";
   }
   else
   {
       $tab_def_campos['porc_abr'] = "";
       $tab_converte[""]   = "porc_abr";
   }
   $tab_labels["porc_abr"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_abr"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_abr"] : "%";
   $tab_ger_campos['neto_may'] = "on";
   $tab_def_campos['neto_may'] = "neto_may";
   $tab_converte["neto_may"]   = "neto_may";
   $tab_labels["neto_may"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_may"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_may"] : "Neto";
   $tab_ger_campos['porc_may'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_may'] = "porc_may";
       $tab_converte["porc_may"]   = "porc_may";
   }
   else
   {
       $tab_def_campos['porc_may'] = "";
       $tab_converte[""]   = "porc_may";
   }
   $tab_labels["porc_may"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_may"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_may"] : "%";
   $tab_ger_campos['neto_jun'] = "on";
   $tab_def_campos['neto_jun'] = "neto_jun";
   $tab_converte["neto_jun"]   = "neto_jun";
   $tab_labels["neto_jun"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_jun"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_jun"] : "Neto";
   $tab_ger_campos['porc_jun'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_jun'] = "porc_jun";
       $tab_converte["porc_jun"]   = "porc_jun";
   }
   else
   {
       $tab_def_campos['porc_jun'] = "";
       $tab_converte[""]   = "porc_jun";
   }
   $tab_labels["porc_jun"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_jun"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_jun"] : "%";
   $tab_ger_campos['neto_jul'] = "on";
   $tab_def_campos['neto_jul'] = "neto_jul";
   $tab_converte["neto_jul"]   = "neto_jul";
   $tab_labels["neto_jul"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_jul"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_jul"] : "Neto";
   $tab_ger_campos['porc_jul'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_jul'] = "porc_jul";
       $tab_converte["porc_jul"]   = "porc_jul";
   }
   else
   {
       $tab_def_campos['porc_jul'] = "";
       $tab_converte[""]   = "porc_jul";
   }
   $tab_labels["porc_jul"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_jul"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_jul"] : "%";
   $tab_ger_campos['neto_ago'] = "on";
   $tab_def_campos['neto_ago'] = "neto_ago";
   $tab_converte["neto_ago"]   = "neto_ago";
   $tab_labels["neto_ago"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_ago"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_ago"] : "Neto";
   $tab_ger_campos['porc_ago'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_ago'] = "porc_ago";
       $tab_converte["porc_ago"]   = "porc_ago";
   }
   else
   {
       $tab_def_campos['porc_ago'] = "";
       $tab_converte[""]   = "porc_ago";
   }
   $tab_labels["porc_ago"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_ago"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_ago"] : "%";
   $tab_ger_campos['neto_sep'] = "on";
   $tab_def_campos['neto_sep'] = "neto_sep";
   $tab_converte["neto_sep"]   = "neto_sep";
   $tab_labels["neto_sep"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_sep"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_sep"] : "Neto";
   $tab_ger_campos['porc_sep'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_sep'] = "porc_sep";
       $tab_converte["porc_sep"]   = "porc_sep";
   }
   else
   {
       $tab_def_campos['porc_sep'] = "";
       $tab_converte[""]   = "porc_sep";
   }
   $tab_labels["porc_sep"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_sep"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_sep"] : "%";
   $tab_ger_campos['neto_oct'] = "on";
   $tab_def_campos['neto_oct'] = "neto_oct";
   $tab_converte["neto_oct"]   = "neto_oct";
   $tab_labels["neto_oct"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_oct"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_oct"] : "Neto";
   $tab_ger_campos['porc_oct'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_oct'] = "porc_oct";
       $tab_converte["porc_oct"]   = "porc_oct";
   }
   else
   {
       $tab_def_campos['porc_oct'] = "";
       $tab_converte[""]   = "porc_oct";
   }
   $tab_labels["porc_oct"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_oct"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_oct"] : "%";
   $tab_ger_campos['neto_nov'] = "on";
   $tab_def_campos['neto_nov'] = "neto_nov";
   $tab_converte["neto_nov"]   = "neto_nov";
   $tab_labels["neto_nov"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_nov"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_nov"] : "Neto";
   $tab_ger_campos['porc_nov'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_nov'] = "porc_nov";
       $tab_converte["porc_nov"]   = "porc_nov";
   }
   else
   {
       $tab_def_campos['porc_nov'] = "";
       $tab_converte[""]   = "porc_nov";
   }
   $tab_labels["porc_nov"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_nov"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_nov"] : "%";
   $tab_ger_campos['neto_dic'] = "on";
   $tab_def_campos['neto_dic'] = "neto_dic";
   $tab_converte["neto_dic"]   = "neto_dic";
   $tab_labels["neto_dic"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_dic"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto_dic"] : "Neto";
   $tab_ger_campos['porc_dic'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['porc_dic'] = "porc_dic";
       $tab_converte["porc_dic"]   = "porc_dic";
   }
   else
   {
       $tab_def_campos['porc_dic'] = "";
       $tab_converte[""]   = "porc_dic";
   }
   $tab_labels["porc_dic"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_dic"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["porc_dic"] : "%";
   $tab_ger_campos['valor_meta'] = "on";
   $tab_def_campos['valor_meta'] = "valor_meta";
   $tab_converte["valor_meta"]   = "valor_meta";
   $tab_labels["valor_meta"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["valor_meta"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["valor_meta"] : "Valor Meta";
   $tab_ger_campos['neto'] = "on";
   $tab_def_campos['neto'] = "neto";
   $tab_converte["neto"]   = "neto";
   $tab_labels["neto"]   = (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto"])) ? $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['labels']["neto"] : "Neto";
   $tab_ger_campos['porc_ene'] = "none";
   $tab_ger_campos['porc_feb'] = "none";
   $tab_ger_campos['porc_mar'] = "none";
   $tab_ger_campos['porc_abr'] = "none";
   $tab_ger_campos['porc_may'] = "none";
   $tab_ger_campos['porc_jun'] = "none";
   $tab_ger_campos['porc_jul'] = "none";
   $tab_ger_campos['porc_ago'] = "none";
   $tab_ger_campos['porc_sep'] = "none";
   $tab_ger_campos['porc_oct'] = "none";
   $tab_ger_campos['porc_nov'] = "none";
   $tab_ger_campos['porc_dic'] = "none";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_indicadores_inventario_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['php_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (!isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select']))
   {
       $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select'] = array();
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
   $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select'] = array();
   $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_grid']   = "";
   $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_cmp']    = "";
   foreach ($campos_sel as $campo_sort)
   {
       $ordem = (substr($campo_sort, 0, 1) == "+") ? "asc" : "desc";
       $campo = substr($campo_sort, 1);
       if (isset($tab_converte[$campo]))
       {
           $_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select'][$campo] = $ordem;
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
 <TITLE><?php echo $this->Nm_lang['lang_othr_grid_titl'] ?> - </TITLE>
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
    url: "grid_indicadores_inventario_1_order_campos.php",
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
           if (!isset($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select'][$tab_def_campos[$NM_cada_field]]))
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
   foreach ($_SESSION['sc_session'][$sc_init]['grid_indicadores_inventario_1']['ordem_select'] as $NM_cada_field => $NM_cada_opc)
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

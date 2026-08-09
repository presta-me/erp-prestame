<?php
   include_once('gs_grid_paciente_slide_session.php');
   session_start();
   $_SESSION['scriptcase']['gs_grid_paciente_slide']['glo_nm_path_imag_temp']  = "";
   //check tmp
   if(empty($_SESSION['scriptcase']['gs_grid_paciente_slide']['glo_nm_path_imag_temp']))
   {
       $str_path_apl_url = $_SERVER['PHP_SELF'];
       $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
       $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
       $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
       /*check tmp*/$_SESSION['scriptcase']['gs_grid_paciente_slide']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   if (!isset($_SESSION['sc_session']))
   {
       $NM_dir_atual = getcwd();
       if (empty($NM_dir_atual))
       {
           $str_path_sys  = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
           $str_path_sys  = str_replace("\\", '/', $str_path_sys);
       }
       else
       {
           $sc_nm_arquivo = explode("/", $_SERVER['PHP_SELF']);
           $str_path_sys  = str_replace("\\", "/", getcwd()) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
       }
       $str_path_web    = $_SERVER['PHP_SELF'];
       $str_path_web    = str_replace("\\", '/', $str_path_web);
       $str_path_web    = str_replace('//', '/', $str_path_web);
       $root            = substr($str_path_sys, 0, -1 * strlen($str_path_web));
       if (is_file($root . $_SESSION['scriptcase']['gs_grid_paciente_slide']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"))
       {
?>
           <script language="javascript">
            nm_move();
           </script>
<?php
           exit;
       }
   }
   if (!function_exists("NM_is_utf8"))
   {
       include_once("../_lib/lib/php/nm_utf8.php");
   }
   $Ord_Cmp = new gs_grid_paciente_slide_Ord_cmp(); 
   $Ord_Cmp->Ord_cmp_init();
   
class gs_grid_paciente_slide_Ord_cmp
{
function Ord_cmp_init()
{
  global $sc_init, $path_img, $path_btn, $use_alias, $tab_ger_campos, $tab_def_campos, $tab_def_seq, $tab_labels, $embbed, $tbar_pos, $_POST, $_GET;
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
   if (!isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select_orig']))
   {
       $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select_orig'] = array();
   }
   $this->restore = isset($_POST['restore']) ? true : false;
   if ($this->restore && !class_exists('Services_JSON')) {
       include_once("gs_grid_paciente_slide_json.php");
   }
   $this->Arr_result = array();
   
   $tab_ger_campos = array();
   $tab_def_campos = array();
   $tab_labels     = array();
   $tab_ger_campos['tipo_identi'] = "on";
   $tab_def_campos['tipo_identi'] = "tipo_identi";
   $tab_labels["tipo_identi"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tipo_identi"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tipo_identi"] : "Tipo Identificación";
   $tab_ger_campos['identificacion'] = "on";
   $tab_def_campos['identificacion'] = "identificacion";
   $tab_labels["identificacion"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["identificacion"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["identificacion"] : "Identificación";
   $tab_ger_campos['razon_social'] = "on";
   $tab_def_campos['razon_social'] = "razon_social";
   $tab_labels["razon_social"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["razon_social"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["razon_social"] : "Nombre del Paciente";
   $tab_ger_campos['direccion'] = "on";
   $tab_def_campos['direccion'] = "direccion";
   $tab_labels["direccion"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["direccion"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["direccion"] : "Dirección";
   $tab_ger_campos['departamento'] = "on";
   $tab_def_campos['departamento'] = "departamento";
   $tab_labels["departamento"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["departamento"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["departamento"] : "Departamento";
   $tab_ger_campos['municipio'] = "on";
   $tab_def_campos['municipio'] = "municipio";
   $tab_labels["municipio"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["municipio"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["municipio"] : "Municipio";
   $tab_ger_campos['telefono'] = "on";
   $tab_def_campos['telefono'] = "telefono";
   $tab_labels["telefono"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["telefono"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["telefono"] : "Teléfono";
   $tab_ger_campos['mail'] = "on";
   $tab_def_campos['mail'] = "mail";
   $tab_labels["mail"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["mail"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["mail"] : "Mail";
   $tab_ger_campos['sexo'] = "on";
   $tab_def_campos['sexo'] = "sexo";
   $tab_labels["sexo"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["sexo"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["sexo"] : "Sexo";
   $tab_ger_campos['fecha_nacimiento'] = "on";
   $tab_def_campos['fecha_nacimiento'] = "fecha_nacimiento";
   $tab_labels["fecha_nacimiento"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["fecha_nacimiento"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["fecha_nacimiento"] : "Fecha Nacimiento";
   $tab_ger_campos['estado_civil'] = "on";
   $tab_def_campos['estado_civil'] = "estado_civil";
   $tab_labels["estado_civil"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["estado_civil"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["estado_civil"] : "Estado Civil";
   $tab_ger_campos['pais'] = "on";
   $tab_def_campos['pais'] = "pais";
   $tab_labels["pais"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["pais"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["pais"] : "País";
   $tab_ger_campos['grupo_sanguineo_gs'] = "on";
   $tab_def_campos['grupo_sanguineo_gs'] = "grupo_sanguineo_gs";
   $tab_labels["grupo_sanguineo_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["grupo_sanguineo_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["grupo_sanguineo_gs"] : "Grupo Sanguineo";
   $tab_ger_campos['tipo_usuario_gs'] = "on";
   $tab_def_campos['tipo_usuario_gs'] = "tipo_usuario_gs";
   $tab_labels["tipo_usuario_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tipo_usuario_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tipo_usuario_gs"] : "Tipo Usuario";
   $tab_ger_campos['nivel_estudio_gs'] = "on";
   $tab_def_campos['nivel_estudio_gs'] = "nivel_estudio_gs";
   $tab_labels["nivel_estudio_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["nivel_estudio_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["nivel_estudio_gs"] : "Nivel Estudios";
   $tab_ger_campos['ocupacion_gs'] = "on";
   $tab_def_campos['ocupacion_gs'] = "ocupacion_gs";
   $tab_labels["ocupacion_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["ocupacion_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["ocupacion_gs"] : "Ocupación";
   $tab_ger_campos['eps_gs'] = "on";
   $tab_def_campos['eps_gs'] = "eps_gs";
   $tab_labels["eps_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["eps_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["eps_gs"] : "EPS";
   $tab_ger_campos['fondo_pensiones_gs'] = "on";
   $tab_def_campos['fondo_pensiones_gs'] = "fondo_pensiones_gs";
   $tab_labels["fondo_pensiones_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["fondo_pensiones_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["fondo_pensiones_gs"] : "Fondo Pensiones";
   $tab_ger_campos['arl_gs'] = "on";
   $tab_def_campos['arl_gs'] = "arl_gs";
   $tab_labels["arl_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["arl_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["arl_gs"] : "ARL";
   $tab_ger_campos['pais_nacimiento_gs'] = "on";
   $tab_def_campos['pais_nacimiento_gs'] = "pais_nacimiento_gs";
   $tab_labels["pais_nacimiento_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["pais_nacimiento_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["pais_nacimiento_gs"] : "PaÍs Nacimiento";
   $tab_ger_campos['dep_nacimiento_gs'] = "on";
   $tab_def_campos['dep_nacimiento_gs'] = "dep_nacimiento_gs";
   $tab_labels["dep_nacimiento_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["dep_nacimiento_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["dep_nacimiento_gs"] : "Dep Nacimiento";
   $tab_ger_campos['mun_nacimiento_gs'] = "on";
   $tab_def_campos['mun_nacimiento_gs'] = "mun_nacimiento_gs";
   $tab_labels["mun_nacimiento_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["mun_nacimiento_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["mun_nacimiento_gs"] : "Mun Nacimiento";
   $tab_ger_campos['contactoemergencia_gs'] = "on";
   $tab_def_campos['contactoemergencia_gs'] = "contactoemergencia_gs";
   $tab_labels["contactoemergencia_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["contactoemergencia_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["contactoemergencia_gs"] : "Contacto Emergencia";
   $tab_ger_campos['tel_contacto_gs'] = "on";
   $tab_def_campos['tel_contacto_gs'] = "tel_contacto_gs";
   $tab_labels["tel_contacto_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tel_contacto_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["tel_contacto_gs"] : "Tel Contacto";
   $tab_ger_campos['foto_gs'] = "on";
   $tab_def_campos['foto_gs'] = "foto_gs";
   $tab_labels["foto_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["foto_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['labels']["foto_gs"] : "Foto";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_paciente_slide']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_paciente_slide']['field_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_paciente_slide']['field_display'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['php_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (!isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select']))
   {
       $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'] = array();
   }
   
   if ($fsel_ok == "cmp" && !$this->restore)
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
           if ($this->restore)
           {
               ob_start();
           }
           $this->Sel_processa_form();
       }
   }
   exit;
   
}
function Sel_processa_out_sel($campos_sel)
{
   global $tab_ger_campos, $sc_init, $tab_def_campos, $embbed;
   $arr_temp = array();
   $campos_sel = explode("@?@", $campos_sel);
   $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'] = array();
   $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_grid']   = "";
   $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_cmp']    = "";
   foreach ($campos_sel as $campo_sort)
   {
       $ordem = (substr($campo_sort, 0, 1) == "+") ? "asc" : "desc";
       $campo = substr($campo_sort, 1);
       if (isset($tab_def_campos[$campo]))
       {
           $Ordem_tem_quebra = false;
           if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_quebra']))
           {
               foreach($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_quebra'] as $campo_quebra => $resto) 
               {
                   foreach($resto as $sqldef => $ordem_ant) 
                   {
                       if ($sqldef == $tab_def_campos[$campo]) 
                       { 
                           $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_quebra'][$campo][$sqldef] = $ordem;
                           $Ordem_tem_quebra = true;
                       }   
                   }   
               }   
           }   
           if (!$Ordem_tem_quebra)
           {
               $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'][$tab_def_campos[$campo]] = $ordem;
           }   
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
  global $sc_init, $path_img, $path_btn, $use_alias, $tab_ger_campos, $tab_def_campos, $tab_labels, $embbed, $tbar_pos;
   $size = 10;
   $_SESSION['scriptcase']['charset']  = "UTF-8";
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
   $str_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8_fondo_modal/sc8_fondo_modal";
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
 <TITLE>Información del Paciente</TITLE>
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
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_dir'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_div'] ?>" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $_SESSION['scriptcase']['css_popup_div_dir'] ?>" /> 
 <?php
 if(isset($_SESSION['scriptcase']['str_google_fonts']) && !empty($_SESSION['scriptcase']['str_google_fonts']))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $_SESSION['scriptcase']['str_google_fonts'] ?>" />
 <?php
 }
 ?>
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $_SESSION['scriptcase']['css_btn_popup'] ?>" /> 
</HEAD>
<BODY class="scGridPage" style="margin: 0px; overflow-x: hidden">
<script language="javascript" type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/jquery/js/jquery-ui.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/jquery_plugin/touch_punch/jquery.ui.touch-punch.min.js"></script>
<script language="javascript" type="text/javascript" src="<?php echo $_SESSION['sc_session']['path_third'] ?>/tigra_color_picker/picker.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_SESSION['sc_session']['path_third'] ?>/font-awesome/css/all.min.css" />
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
    url: "gs_grid_paciente_slide_order_campos.php",
    data: {
     script_case_init: $("#id_script_case_init_sel_ord").val(),
     path_img: $("#id_path_img_sel_ord").val(),
     path_btn: $("#id_path_btn_sel_ord").val(),
     use_alias: $("#id_use_alias").val(),
     campos_sel: $("#id_campos_sel_sel_ord").val(),
     sel_regra: $("#id_sel_regra_sel_ord").val(),
     fsel_ok: $("#id_fsel_ok_sel_ord").val(),
     embbed_groupby: 'Y'
    }
   }).done(function(data) {
    scBtnOrderCamposHide(sPos);
    buttonunselectedOF();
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
      buttonunselectedOF();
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
  <INPUT type="hidden" name="path_img"            id="id_path_img_sel_ord"            value="<?php echo NM_encode_input($path_img); ?>"> 
  <INPUT type="hidden" name="path_btn"            id="id_path_btn_sel_ord"            value="<?php echo NM_encode_input($path_btn); ?>"> 
  <INPUT type="hidden" name="use_alias"           id="id_use_alias"                   value="<?php echo NM_encode_input($use_alias); ?>"> 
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
     display_btn_restore_ord();
    },
    change: function( event, ui ) {
     $('#f_sel_sub').css('display', 'inline-block');
      display_btn_restore_ord();
    },
    receive: function( event, ui ) {
     $('#f_sel_sub').css('display', 'inline-block');
     display_btn_restore_ord();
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
   if ($this->restore) {
        ob_end_clean();
        ob_start();
   }
   $arr_order = ($this->restore) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select_orig'] : $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'];
   foreach ($tab_ger_campos as $NM_cada_field => $NM_cada_opc)
   {
       if ($NM_cada_opc != "none")
       {
           if (!isset($arr_order[$tab_def_campos[$NM_cada_field]]))
           {
?>
     <li class="sc_ui_litem scAppDivSelectFieldsEnabled" id="sc_id_itemord_<?php echo NM_encode_input($NM_cada_field); ?>">
      <?php echo $tab_labels[$NM_cada_field]; ?>
      <select id="sc_id_class_<?php echo NM_encode_input($NM_cada_field); ?>" class="scAppDivToolbarInput" style="display: none" onchange="display_btn_restore_ord();">
       <option value="+">Asc</option>
       <option value="-">Desc</option>
      </select><br/>
     </li>
<?php
           }
       }
   }
   if ($this->restore) {
       $this->Arr_result['fldord_available'] = NM_charset_to_utf8(ob_get_clean());
   }
?>
    </ul>
   </td>
   <td style="vertical-align: top">
    <ul class="sc_ui_sort_groupby sc_ui_sortable_ord sc_ui_fldord_selected scAppDivSelectFields" id="sc_id_fldord_selected">
<?php
   if ($this->restore) {
       ob_end_clean();
       ob_start();
   }
   $arr_order = ($this->restore) ? $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select_orig'] : $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'];
   foreach ($tab_ger_campos as $NM_cada_field => $NM_cada_opc)
   {
       if ($NM_cada_opc != "none")
       {
           if (isset($arr_order[$tab_def_campos[$NM_cada_field]]))
           {
               $sAscSelected  = " selected";
               $sDescSelected = "";
               if ($arr_order[$tab_def_campos[$NM_cada_field]] == "desc")
               {
                   $sAscSelected  = "";
                   $sDescSelected = " selected";
               }
?>
     <li class="sc_ui_litem scAppDivSelectFieldsEnabled" id="sc_id_itemord_<?php echo $NM_cada_field; ?>">
      <?php echo $tab_labels[$NM_cada_field]; ?>
      <select id="sc_id_class_<?php echo NM_encode_input($NM_cada_field); ?>" class="scAppDivToolbarInput" onchange="$('#f_sel_sub').css('display', 'inline-block');display_btn_restore_ord();">
       <option value="+"<?php echo $sAscSelected; ?>>Asc</option>
       <option value="-"<?php echo $sDescSelected; ?>>Desc</option>
      </select>
     </li>
<?php
          }
       }
   }
   if ($this->restore) {
       $this->Arr_result['fldord_selected'] = NM_charset_to_utf8(ob_get_clean());
       $oJson = new Services_JSON();
       echo $oJson->encode($this->Arr_result);
       exit;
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
  $disp_rest = "none";
  if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select']) && $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select'] != $_SESSION['sc_session'][$sc_init]['gs_grid_paciente_slide']['ordem_select_orig']) {
      $disp_rest = "";
  }
   if (!$embbed)
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bok_appdiv", "document.Fsel_ord.fsel_ok.value='cmp';proc_btn_ord('f_sel_sub','submit_form_Fsel_ord()')", "document.Fsel_ord.fsel_ok.value='cmp';proc_btn_ord('f_sel_sub','submit_form_Fsel_ord()')", "f_sel_sub", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bapply_appdiv", "proc_btn_ord('f_sel_sub','scSubmitOrderCampos(\\'" . NM_encode_input($tbar_pos) . "\\', \\'cmp\\')')", "proc_btn_ord('f_sel_sub','scSubmitOrderCampos(\\'" . NM_encode_input($tbar_pos) . "\\', \\'cmp\\')')", "f_sel_sub", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
?>
  &nbsp;&nbsp;&nbsp;
<?php
   if (!$embbed)
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "brestore_appdiv", "proc_btn_ord('Brestore_ord','restore_ord()')", "proc_btn_ord('Brestore_ord','restore_ord()')", "Brestore_ord", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "brestore_appdiv", "proc_btn_ord('Brestore_ord','restore_ord()')", "proc_btn_ord('Brestore_ord','restore_ord()')", "Brestore_ord", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
?>
  &nbsp;&nbsp;&nbsp;
<?php
   if (!$embbed)
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bsair_appdiv", "self.parent.tb_remove(); buttonunselectedOF();", "self.parent.tb_remove(); buttonunselectedOF();", "Bsair_ord", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
?>
<?php
   }
   else
   {
?>
   <?php echo nmButtonOutput($this->arr_buttons, "bcancelar_appdiv", "scBtnOrderCamposHide('" . NM_encode_input($tbar_pos) . "'); buttonunselectedOF();", "scBtnOrderCamposHide('" . NM_encode_input($tbar_pos) . "'); buttonunselectedOF();", "Bsair_ord", "", "", "", "absmiddle", "", "0px", $path_btn, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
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
function buttonDisable_ord(buttonId) {
    $("#" + buttonId).prop("disabled", true).addClass("disabled");
}
function buttonEnable_ord(buttonId) {
    $("#" + buttonId).prop("disabled", false).removeClass("disabled");
}
function restore_ord() {
    $.ajax({
        type: 'POST',
        url: "gs_grid_paciente_slide_order_campos.php",
        data: {
           script_case_init: $("#id_script_case_init_sel_ord").val(),
           restore: 'ok',
        }
    })
    .done(function(retcombos) {
       eval("Combos = " + retcombos);
       $("#sc_id_fldord_available").html(Combos["fldord_available"]);
       $("#sc_id_fldord_selected").html(Combos["fldord_selected"]);
       buttonDisable_ord("Brestore_ord");
       buttonEnable_ord("f_sel_sub");
       $('#f_sel_sub').css('display', 'inline-block');
    });
}
function buttonSelectedOF() {
   $("#ordcmp_top").addClass("selected");
   $("#ordcmp_bottom").addClass("selected");
}
function buttonunselectedOF() {
   $("#ordcmp_top").removeClass("selected");
   $("#ordcmp_bottom").removeClass("selected");
}
function display_btn_restore_ord() {
    buttonEnable_ord("Brestore_ord");
    buttonEnable_ord("f_sel_sub");
}
function proc_btn_ord(btn, proc) {
    if ($("#" + btn).prop("disabled") == true) {
        return;
    }
    eval (proc);
}
$( document ).ready(function() {
   buttonDisable_ord("f_sel_sub");
   buttonSelectedOF();
<?php
   if ($disp_rest == "none") {
?>
   buttonDisable_ord("Brestore_ord");
<?php
   }
?>
});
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

<?php
   include_once('gs_grid_reporte_cs_omni_session.php');
   session_start();
   $_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp']  = "";
   //check tmp
   if(empty($_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp']))
   {
       $str_path_apl_url = $_SERVER['PHP_SELF'];
       $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
       $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
       $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
       /*check tmp*/$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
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
       if (is_file($root . $_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"))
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
   $Ord_Cmp = new gs_grid_reporte_cs_omni_Ord_cmp(); 
   $Ord_Cmp->Ord_cmp_init();
   
class gs_grid_reporte_cs_omni_Ord_cmp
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
   if (!isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select_orig']))
   {
       $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select_orig'] = array();
   }
   $this->restore = isset($_POST['restore']) ? true : false;
   if ($this->restore && !class_exists('Services_JSON')) {
       include_once("gs_grid_reporte_cs_omni_json.php");
   }
   $this->Arr_result = array();
   
   $tab_ger_campos = array();
   $tab_def_campos = array();
   $tab_labels     = array();
   $tab_ger_campos['nombre_sucursal_empre'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['nombre_sucursal_empre'] = "nombre_sucursal_empre";
   }
   else
   {
       $tab_def_campos['nombre_sucursal_empre'] = "";
   }
   $tab_labels["nombre_sucursal_empre"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["nombre_sucursal_empre"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["nombre_sucursal_empre"] : "NOMBRE_SUCURSAL_EMPRESA";
   $tab_ger_campos['gs_consulta_lab_empresa'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_consulta_lab_empresa'] = "gs_consulta_lab_empresa";
   }
   else
   {
       $tab_def_campos['gs_consulta_lab_empresa'] = "gs_consulta.lab_empresa";
   }
   $tab_labels["gs_consulta_lab_empresa"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_empresa"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_empresa"] : "NOMBRE_ENTIDAD";
   $tab_ger_campos['gs_consulta_fecha'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_consulta_fecha'] = "gs_consulta_fecha";
   }
   else
   {
       $tab_def_campos['gs_consulta_fecha'] = "gs_consulta.fecha";
   }
   $tab_labels["gs_consulta_fecha"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_fecha"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_fecha"] : "FECHAREALIZACIONEXAMEN";
   $tab_ger_campos['empresa_certificado'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['empresa_certificado'] = "empresa_certificado";
   }
   else
   {
       $tab_def_campos['empresa_certificado'] = "";
   }
   $tab_labels["empresa_certificado"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["empresa_certificado"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["empresa_certificado"] : "EMPRESA_CERTIFICADO";
   $tab_ger_campos['clientes_identificacion'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_identificacion'] = "clientes_identificacion";
   }
   else
   {
       $tab_def_campos['clientes_identificacion'] = "clientes.identificacion";
   }
   $tab_labels["clientes_identificacion"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_identificacion"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_identificacion"] : "ID_TRABAJADOR";
   $tab_ger_campos['clientes_razon_social'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_razon_social'] = "clientes_razon_social";
   }
   else
   {
       $tab_def_campos['clientes_razon_social'] = "clientes.razon_social";
   }
   $tab_labels["clientes_razon_social"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_razon_social"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_razon_social"] : "NOMBRE_TRABAJADOR";
   $tab_ger_campos['clientes_sexo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_sexo'] = "clientes_sexo";
   }
   else
   {
       $tab_def_campos['clientes_sexo'] = "clientes.sexo";
   }
   $tab_labels["clientes_sexo"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_sexo"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_sexo"] : "GENERO";
   $tab_ger_campos['estrato'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['estrato'] = "estrato";
   }
   else
   {
       $tab_def_campos['estrato'] = "";
   }
   $tab_labels["estrato"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["estrato"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["estrato"] : "ESTRATO";
   $tab_ger_campos['edad'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['edad'] = "edad";
   }
   else
   {
       $tab_def_campos['edad'] = "";
   }
   $tab_labels["edad"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["edad"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["edad"] : "EDAD";
   $tab_ger_campos['clientes_nivel_estudio_gs'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_nivel_estudio_gs'] = "clientes_nivel_estudio_gs";
   }
   else
   {
       $tab_def_campos['clientes_nivel_estudio_gs'] = "clientes.nivel_estudio_gs";
   }
   $tab_labels["clientes_nivel_estudio_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_nivel_estudio_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_nivel_estudio_gs"] : "ESCOLARIDAD";
   $tab_ger_campos['clientes_estado_civil'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_estado_civil'] = "clientes_estado_civil";
   }
   else
   {
       $tab_def_campos['clientes_estado_civil'] = "clientes.estado_civil";
   }
   $tab_labels["clientes_estado_civil"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_estado_civil"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_estado_civil"] : "ESTADO_CIVIL";
   $tab_ger_campos['clientes_grupo_sanguineo_gs'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_grupo_sanguineo_gs'] = "clientes_grupo_sanguineo_gs";
   }
   else
   {
       $tab_def_campos['clientes_grupo_sanguineo_gs'] = "clientes.grupo_sanguineo_gs";
   }
   $tab_labels["clientes_grupo_sanguineo_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_grupo_sanguineo_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_grupo_sanguineo_gs"] : "GRUPO_SANGUINEO";
   $tab_ger_campos['clientes_eps_gs'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_eps_gs'] = "clientes_eps_gs";
   }
   else
   {
       $tab_def_campos['clientes_eps_gs'] = "clientes.eps_gs";
   }
   $tab_labels["clientes_eps_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_eps_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_eps_gs"] : "ENTIDAD_SALUD";
   $tab_ger_campos['clientes_fondo_pensiones_gs'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['clientes_fondo_pensiones_gs'] = "clientes_fondo_pensiones_gs";
   }
   else
   {
       $tab_def_campos['clientes_fondo_pensiones_gs'] = "clientes.fondo_pensiones_gs";
   }
   $tab_labels["clientes_fondo_pensiones_gs"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_fondo_pensiones_gs"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["clientes_fondo_pensiones_gs"] : "ENTIDAD_PENSION";
   $tab_ger_campos['gs_consulta_lab_cargo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_consulta_lab_cargo'] = "gs_consulta_lab_cargo";
   }
   else
   {
       $tab_def_campos['gs_consulta_lab_cargo'] = "gs_consulta.lab_cargo";
   }
   $tab_labels["gs_consulta_lab_cargo"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_cargo"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_cargo"] : "CARGO";
   $tab_ger_campos['gs_consulta_lab_tipo_consulta'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_consulta_lab_tipo_consulta'] = "gs_consulta_lab_tipo_consulta";
   }
   else
   {
       $tab_def_campos['gs_consulta_lab_tipo_consulta'] = "gs_consulta.lab_tipo_consulta";
   }
   $tab_labels["gs_consulta_lab_tipo_consulta"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_tipo_consulta"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_lab_tipo_consulta"] : "TIPO_EXAMEN_REALIZADO";
   $tab_ger_campos['tipo_concepto_medico'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['tipo_concepto_medico'] = "tipo_concepto_medico";
   }
   else
   {
       $tab_def_campos['tipo_concepto_medico'] = "";
   }
   $tab_labels["tipo_concepto_medico"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tipo_concepto_medico"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tipo_concepto_medico"] : "TIPO_CONCEPTO_MEDICO";
   $tab_ger_campos['biologicos_actual'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['biologicos_actual'] = "biologicos_actual";
   }
   else
   {
       $tab_def_campos['biologicos_actual'] = "";
   }
   $tab_labels["biologicos_actual"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["biologicos_actual"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["biologicos_actual"] : "BIOLOGICOS_ACTUAL";
   $tab_ger_campos['fisicos_actual'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['fisicos_actual'] = "fisicos_actual";
   }
   else
   {
       $tab_def_campos['fisicos_actual'] = "";
   }
   $tab_labels["fisicos_actual"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["fisicos_actual"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["fisicos_actual"] : "FISICOS_actual";
   $tab_ger_campos['quimicos_actual'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['quimicos_actual'] = "quimicos_actual";
   }
   else
   {
       $tab_def_campos['quimicos_actual'] = "";
   }
   $tab_labels["quimicos_actual"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["quimicos_actual"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["quimicos_actual"] : "QUIMICOS_actual";
   $tab_ger_campos['biomecanicos_actual'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['biomecanicos_actual'] = "biomecanicos_actual";
   }
   else
   {
       $tab_def_campos['biomecanicos_actual'] = "";
   }
   $tab_labels["biomecanicos_actual"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["biomecanicos_actual"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["biomecanicos_actual"] : "BIOMECANICOS_actual";
   $tab_ger_campos['psicosociales_actual'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['psicosociales_actual'] = "psicosociales_actual";
   }
   else
   {
       $tab_def_campos['psicosociales_actual'] = "";
   }
   $tab_labels["psicosociales_actual"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["psicosociales_actual"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["psicosociales_actual"] : "PSICOSOCIALES_actual";
   $tab_ger_campos['condiciones_seguridad_a'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['condiciones_seguridad_a'] = "condiciones_seguridad_a";
   }
   else
   {
       $tab_def_campos['condiciones_seguridad_a'] = "";
   }
   $tab_labels["condiciones_seguridad_a"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["condiciones_seguridad_a"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["condiciones_seguridad_a"] : "CONDICIONES_SEGURIDAD_actual";
   $tab_ger_campos['fenomenos_naturales_a'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['fenomenos_naturales_a'] = "fenomenos_naturales_a";
   }
   else
   {
       $tab_def_campos['fenomenos_naturales_a'] = "";
   }
   $tab_labels["fenomenos_naturales_a"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["fenomenos_naturales_a"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["fenomenos_naturales_a"] : "FENOMENOS_NATURALES_actual";
   $tab_ger_campos['enfermedad_laboral'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['enfermedad_laboral'] = "enfermedad_laboral";
   }
   else
   {
       $tab_def_campos['enfermedad_laboral'] = "";
   }
   $tab_labels["enfermedad_laboral"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["enfermedad_laboral"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["enfermedad_laboral"] : "ENFERMEDAD_LABORAL";
   $tab_ger_campos['accidente_trabajo'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['accidente_trabajo'] = "accidente_trabajo";
   }
   else
   {
       $tab_def_campos['accidente_trabajo'] = "";
   }
   $tab_labels["accidente_trabajo"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["accidente_trabajo"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["accidente_trabajo"] : "ACCIDENTE_TRABAJO";
   $tab_ger_campos['tipo_fumador'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['tipo_fumador'] = "tipo_fumador";
   }
   else
   {
       $tab_def_campos['tipo_fumador'] = "";
   }
   $tab_labels["tipo_fumador"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tipo_fumador"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tipo_fumador"] : "TIPO_FUMADOR";
   $tab_ger_campos['tiempo_bebedor'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['tiempo_bebedor'] = "tiempo_bebedor";
   }
   else
   {
       $tab_def_campos['tiempo_bebedor'] = "";
   }
   $tab_labels["tiempo_bebedor"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tiempo_bebedor"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["tiempo_bebedor"] : "TIEMPO_BEBEDOR";
   $tab_ger_campos['deporte'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['deporte'] = "deporte";
   }
   else
   {
       $tab_def_campos['deporte'] = "";
   }
   $tab_labels["deporte"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["deporte"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["deporte"] : "DEPORTE";
   $tab_ger_campos['peso_ef'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['peso_ef'] = "peso_ef";
   }
   else
   {
       $tab_def_campos['peso_ef'] = "";
   }
   $tab_labels["peso_ef"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["peso_ef"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["peso_ef"] : "PESO";
   $tab_ger_campos['talla_ef'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['talla_ef'] = "talla_ef";
   }
   else
   {
       $tab_def_campos['talla_ef'] = "";
   }
   $tab_labels["talla_ef"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["talla_ef"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["talla_ef"] : "TALLA";
   $tab_ger_campos['imc_ef'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['imc_ef'] = "imc_ef";
   }
   else
   {
       $tab_def_campos['imc_ef'] = "";
   }
   $tab_labels["imc_ef"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["imc_ef"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["imc_ef"] : "IMC";
   $tab_ger_campos['imc_rango'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['imc_rango'] = "imc_rango";
   }
   else
   {
       $tab_def_campos['imc_rango'] = "";
   }
   $tab_labels["imc_rango"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["imc_rango"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["imc_rango"] : "IMC_RANGO";
   $tab_ger_campos['vision_lejana_oi'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_lejana_oi'] = "vision_lejana_oi";
   }
   else
   {
       $tab_def_campos['vision_lejana_oi'] = "";
   }
   $tab_labels["vision_lejana_oi"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_oi"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_oi"] : "VISION_LEJANA_OI";
   $tab_ger_campos['vision_cercana_oi'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_cercana_oi'] = "vision_cercana_oi";
   }
   else
   {
       $tab_def_campos['vision_cercana_oi'] = "";
   }
   $tab_labels["vision_cercana_oi"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_oi"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_oi"] : "VISION_CERCANA_OI";
   $tab_ger_campos['vision_lejana_od'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_lejana_od'] = "vision_lejana_od";
   }
   else
   {
       $tab_def_campos['vision_lejana_od'] = "";
   }
   $tab_labels["vision_lejana_od"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_od"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_od"] : "VISION_LEJANA_OD";
   $tab_ger_campos['vision_cercana_od'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_cercana_od'] = "vision_cercana_od";
   }
   else
   {
       $tab_def_campos['vision_cercana_od'] = "";
   }
   $tab_labels["vision_cercana_od"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_od"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_od"] : "VISION_CERCANA_OD";
   $tab_ger_campos['vision_lejana_ao'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_lejana_ao'] = "vision_lejana_ao";
   }
   else
   {
       $tab_def_campos['vision_lejana_ao'] = "";
   }
   $tab_labels["vision_lejana_ao"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_ao"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_lejana_ao"] : "VISION_LEJANA_AO";
   $tab_ger_campos['vision_cercana_ao'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['vision_cercana_ao'] = "vision_cercana_ao";
   }
   else
   {
       $tab_def_campos['vision_cercana_ao'] = "";
   }
   $tab_labels["vision_cercana_ao"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_ao"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["vision_cercana_ao"] : "VISION_CERCANA_AO";
   $tab_ger_campos['diagnosticos'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['diagnosticos'] = "diagnosticos";
   }
   else
   {
       $tab_def_campos['diagnosticos'] = "";
   }
   $tab_labels["diagnosticos"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["diagnosticos"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["diagnosticos"] : "EF_DIAGNOSTICO";
   $tab_ger_campos['audiometria_cie10'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['audiometria_cie10'] = "audiometria_cie10";
   }
   else
   {
       $tab_def_campos['audiometria_cie10'] = "";
   }
   $tab_labels["audiometria_cie10"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["audiometria_cie10"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["audiometria_cie10"] : "AUDIOMETRIA_CIE10";
   $tab_ger_campos['optometria_diagnostico'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['optometria_diagnostico'] = "optometria_diagnostico";
   }
   else
   {
       $tab_def_campos['optometria_diagnostico'] = "";
   }
   $tab_labels["optometria_diagnostico"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria_diagnostico"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria_diagnostico"] : "OPTOMETRIA_DIAGNOSTICO";
   $tab_ger_campos['interpretacion_visiometria'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['interpretacion_visiometria'] = "interpretacion_visiometria";
   }
   else
   {
       $tab_def_campos['interpretacion_visiometria'] = "";
   }
   $tab_labels["interpretacion_visiometria"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["interpretacion_visiometria"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["interpretacion_visiometria"] : "INTERPRETACION_VISIOMETRIA";
   $tab_ger_campos['espirometria'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['espirometria'] = "espirometria";
   }
   else
   {
       $tab_def_campos['espirometria'] = "";
   }
   $tab_labels["espirometria"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["espirometria"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["espirometria"] : "INTERPRETACION_ESPIROMETRIA";
   $tab_ger_campos['visiometria'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['visiometria'] = "visiometria";
   }
   else
   {
       $tab_def_campos['visiometria'] = "";
   }
   $tab_labels["visiometria"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["visiometria"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["visiometria"] : "Visiometria Ojo Derecho";
   $tab_ger_campos['visiometria_iz'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['visiometria_iz'] = "visiometria_iz";
   }
   else
   {
       $tab_def_campos['visiometria_iz'] = "";
   }
   $tab_labels["visiometria_iz"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["visiometria_iz"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["visiometria_iz"] : "Visiometria Ojo Izquierdo";
   $tab_ger_campos['optometria'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['optometria'] = "optometria";
   }
   else
   {
       $tab_def_campos['optometria'] = "";
   }
   $tab_labels["optometria"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria"] : "Optometría Ojo Derecho";
   $tab_ger_campos['optometria_iz'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['optometria_iz'] = "optometria_iz";
   }
   else
   {
       $tab_def_campos['optometria_iz'] = "";
   }
   $tab_labels["optometria_iz"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria_iz"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["optometria_iz"] : "optometría Ojo Izquierdo";
   $tab_ger_campos['gs_consulta_estado'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_consulta_estado'] = "gs_consulta_estado";
   }
   else
   {
       $tab_def_campos['gs_consulta_estado'] = "gs_consulta.estado";
   }
   $tab_labels["gs_consulta_estado"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_estado"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_consulta_estado"] : "Estado";
   $tab_ger_campos['gs_agenda_category'] = "on";
   if ($use_alias == "S")
   {
       $tab_def_campos['gs_agenda_category'] = "gs_agenda_category";
   }
   else
   {
       $tab_def_campos['gs_agenda_category'] = "gs_agenda.category";
   }
   $tab_labels["gs_agenda_category"]   = (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_agenda_category"])) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['labels']["gs_agenda_category"] : "Category";
   $tab_ger_campos['nombre_sucursal_empre'] = "none";
   $tab_ger_campos['empresa_certificado'] = "none";
   $tab_ger_campos['estrato'] = "none";
   $tab_ger_campos['edad'] = "none";
   $tab_ger_campos['tipo_concepto_medico'] = "none";
   $tab_ger_campos['biologicos_actual'] = "none";
   $tab_ger_campos['fisicos_actual'] = "none";
   $tab_ger_campos['quimicos_actual'] = "none";
   $tab_ger_campos['biomecanicos_actual'] = "none";
   $tab_ger_campos['psicosociales_actual'] = "none";
   $tab_ger_campos['condiciones_seguridad_a'] = "none";
   $tab_ger_campos['fenomenos_naturales_a'] = "none";
   $tab_ger_campos['enfermedad_laboral'] = "none";
   $tab_ger_campos['accidente_trabajo'] = "none";
   $tab_ger_campos['tipo_fumador'] = "none";
   $tab_ger_campos['tiempo_bebedor'] = "none";
   $tab_ger_campos['deporte'] = "none";
   $tab_ger_campos['peso_ef'] = "none";
   $tab_ger_campos['talla_ef'] = "none";
   $tab_ger_campos['imc_ef'] = "none";
   $tab_ger_campos['imc_rango'] = "none";
   $tab_ger_campos['vision_lejana_oi'] = "none";
   $tab_ger_campos['vision_cercana_oi'] = "none";
   $tab_ger_campos['vision_lejana_od'] = "none";
   $tab_ger_campos['vision_cercana_od'] = "none";
   $tab_ger_campos['vision_lejana_ao'] = "none";
   $tab_ger_campos['vision_cercana_ao'] = "none";
   $tab_ger_campos['diagnosticos'] = "none";
   $tab_ger_campos['audiometria_cie10'] = "none";
   $tab_ger_campos['optometria_diagnostico'] = "none";
   $tab_ger_campos['interpretacion_visiometria'] = "none";
   $tab_ger_campos['espirometria'] = "none";
   $tab_ger_campos['visiometria'] = "none";
   $tab_ger_campos['visiometria_iz'] = "none";
   $tab_ger_campos['optometria'] = "none";
   $tab_ger_campos['optometria_iz'] = "none";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['php_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           if ($NM_cada_opc == "off")
           {
              $tab_ger_campos[$NM_cada_field] = "none";
           }
       }
   }
   if (!isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select']))
   {
       $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'] = array();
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
   $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'] = array();
   $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_grid']   = "";
   $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_cmp']    = "";
   foreach ($campos_sel as $campo_sort)
   {
       $ordem = (substr($campo_sort, 0, 1) == "+") ? "asc" : "desc";
       $campo = substr($campo_sort, 1);
       if (isset($tab_def_campos[$campo]))
       {
           $Ordem_tem_quebra = false;
           if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_quebra']))
           {
               foreach($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_quebra'] as $campo_quebra => $resto) 
               {
                   foreach($resto as $sqldef => $ordem_ant) 
                   {
                       if ($sqldef == $tab_def_campos[$campo]) 
                       { 
                           $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_quebra'][$campo][$sqldef] = $ordem;
                           $Ordem_tem_quebra = true;
                       }   
                   }   
               }   
           }   
           if (!$Ordem_tem_quebra)
           {
               $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'][$tab_def_campos[$campo]] = $ordem;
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
 <TITLE><?php echo $this->Nm_lang['lang_othr_grid_title'] ?> </TITLE>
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
    url: "gs_grid_reporte_cs_omni_order_campos.php",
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
   $arr_order = ($this->restore) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select_orig'] : $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'];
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
   $arr_order = ($this->restore) ? $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select_orig'] : $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'];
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
  if (isset($_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select']) && $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select'] != $_SESSION['sc_session'][$sc_init]['gs_grid_reporte_cs_omni']['ordem_select_orig']) {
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
        url: "gs_grid_reporte_cs_omni_order_campos.php",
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

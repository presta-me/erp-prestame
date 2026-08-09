<?php
include_once('treemenu_session.php');
@ini_set('session.cookie_httponly', 1);
@ini_set('session.use_only_cookies', 1);
@ini_set('session.cookie_secure', 0);
session_start();
if (!function_exists("sc_check_mobile"))
{
    include_once("../_lib/lib/php/nm_check_mobile.php");
}
$_SESSION['scriptcase']['device_mobile'] = sc_check_mobile();
if (!isset($_SESSION['scriptcase']['display_mobile']))
{
    $_SESSION['scriptcase']['display_mobile'] = true;
}
if ($_SESSION['scriptcase']['device_mobile'])
{
    if ($_SESSION['scriptcase']['display_mobile'] && isset($_POST['_sc_force_mobile']) && 'out' == $_POST['_sc_force_mobile'])
    {
        $_SESSION['scriptcase']['display_mobile'] = false;
    }
    elseif (!$_SESSION['scriptcase']['display_mobile'] && isset($_POST['_sc_force_mobile']) && 'in' == $_POST['_sc_force_mobile'])
    {
        $_SESSION['scriptcase']['display_mobile'] = true;
    }
}
$_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']      = "";
$_SESSION['scriptcase']['treemenu']['glo_nm_perfil']         = "conn_mysql";
$_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp'] = "";
$_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo']      = "";
//check publication with the prod
$str_path_apl_url  = $_SERVER['PHP_SELF'];
$str_path_apl_url  = str_replace("\\", '/', $str_path_apl_url);
$str_path_apl_url  = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
$str_path_apl_url  = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
//check prod
if(empty($_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']))
{
   /*check prod*/$_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
}
//check tmp
if(empty($_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp']))
{
   /*check tmp*/$_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
}
//end check publication with the prod

ob_start();


class treemenu_class
{
  var $Db;

 function sc_Include($path, $tp, $name)
 {
     if ((empty($tp) && empty($name)) || ($tp == "F" && !function_exists($name)) || ($tp == "C" && !class_exists($name)))
     {
         include_once($path);
     }
 } // sc_Include

 function treemenu_menu()
 {
    global $treemenu_menuData;
    if (isset($_POST["nmgp_idioma"]))  
    { 
        $Temp_lang = explode(";" , $_POST["nmgp_idioma"]);  
        if (isset($Temp_lang[0]) && !empty($Temp_lang[0]))  
         { 
             $_SESSION['scriptcase']['str_lang'] = $Temp_lang[0];
        } 
        if (isset($Temp_lang[1]) && !empty($Temp_lang[1])) 
        { 
             $_SESSION['scriptcase']['str_conf_reg'] = $Temp_lang[1];
        } 
    } 
  
    if (isset($_POST["nmgp_schema"]))  
    { 
        $_SESSION['scriptcase']['str_schema_all'] = $_POST["nmgp_schema"] . "/" . $_POST["nmgp_schema"];
    } 
   
$nm_versao_sc  = "" ; 
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
if (isset($_POST) && !empty($_POST))
{
    foreach ($_POST as $nmgp_var => $nmgp_val)
    {
        if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
        {
            $nmgp_var = substr($nmgp_var, 11);
            $nmgp_val = $_SESSION[$nmgp_val];
        }
        if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
        {
            $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
            $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
        }
        $$nmgp_var = $nmgp_val;
    }
}
if (isset($_GET) && !empty($_GET))
{
    foreach ($_GET as $nmgp_var => $nmgp_val)
    {
        if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
        {
            $nmgp_var = substr($nmgp_var, 11);
            $nmgp_val = $_SESSION[$nmgp_val];
        }
        if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
        {
            $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
            $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
        }
        $$nmgp_var = $nmgp_val;
    }
}
$nm_url_saida = "";
if (isset($nmgp_url_saida))
{
    $nm_url_saida = $nmgp_url_saida;
    if (isset($script_case_init))
    {
        $nm_url_saida .= "?script_case_init=" . $script_case_init;
    }
}
if (isset($_POST["nmgp_idioma"]) || isset($_POST["nmgp_schema"]))  
{ 
    $nm_url_saida = $_SESSION['scriptcase']['sc_saida_treemenu'];
}
elseif (!empty($nm_url_saida))
{
    $_SESSION['scriptcase']['sc_url_saida'][$script_case_init]  = $nm_url_saida;
    $_SESSION['scriptcase']['sc_saida_treemenu'] = $nm_url_saida;
}
else
{
    $_SESSION['scriptcase']['sc_saida_treemenu'] = (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : "javascript:window.close()";
}
$Campos_Mens_erro = "";
$sc_site_ssl   = (isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) == 'on') ? true : false;
$NM_dir_atual = getcwd();
if (empty($NM_dir_atual))
{
    $str_path_sys          = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
    $str_path_sys          = str_replace("\\", '/', $str_path_sys);
}
else
{
    $sc_nm_arquivo         = explode("/", $_SERVER['PHP_SELF']);
    $str_path_sys          = str_replace("\\", "/", getcwd()) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
}
      //check publication with the prod
      $str_path_apl_url = $_SERVER['PHP_SELF'];
      $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
      $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
      $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
      $str_path_apl_dir = substr($str_path_sys, 0, strrpos($str_path_sys, "/"));
      $str_path_apl_dir = substr($str_path_apl_dir, 0, strrpos($str_path_apl_dir, "/")+1);
//check prod
if(empty($_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']))
{
        /*check prod*/$_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
}
$this->sc_charset['UTF-8'] = 'utf-8';
$this->sc_charset['ISO-2022-JP'] = 'iso-2022-jp';
$this->sc_charset['ISO-2022-KR'] = 'iso-2022-kr';
$this->sc_charset['ISO-8859-1'] = 'iso-8859-1';
$this->sc_charset['ISO-8859-2'] = 'iso-8859-2';
$this->sc_charset['ISO-8859-3'] = 'iso-8859-3';
$this->sc_charset['ISO-8859-4'] = 'iso-8859-4';
$this->sc_charset['ISO-8859-5'] = 'iso-8859-5';
$this->sc_charset['ISO-8859-6'] = 'iso-8859-6';
$this->sc_charset['ISO-8859-7'] = 'iso-8859-7';
$this->sc_charset['ISO-8859-8'] = 'iso-8859-8';
$this->sc_charset['ISO-8859-8-I'] = 'iso-8859-8-i';
$this->sc_charset['ISO-8859-9'] = 'iso-8859-9';
$this->sc_charset['ISO-8859-10'] = 'iso-8859-10';
$this->sc_charset['ISO-8859-13'] = 'iso-8859-13';
$this->sc_charset['ISO-8859-14'] = 'iso-8859-14';
$this->sc_charset['ISO-8859-15'] = 'iso-8859-15';
$this->sc_charset['WINDOWS-1250'] = 'windows-1250';
$this->sc_charset['WINDOWS-1251'] = 'windows-1251';
$this->sc_charset['WINDOWS-1252'] = 'windows-1252';
$this->sc_charset['TIS-620'] = 'tis-620';
$this->sc_charset['WINDOWS-1253'] = 'windows-1253';
$this->sc_charset['WINDOWS-1254'] = 'windows-1254';
$this->sc_charset['WINDOWS-1255'] = 'windows-1255';
$this->sc_charset['WINDOWS-1256'] = 'windows-1256';
$this->sc_charset['WINDOWS-1257'] = 'windows-1257';
$this->sc_charset['KOI8-R'] = 'koi8-r';
$this->sc_charset['BIG-5'] = 'big5';
$this->sc_charset['EUC-CN'] = 'EUC-CN';
$this->sc_charset['GB18030'] = 'GB18030';
$this->sc_charset['GB2312'] = 'gb2312';
$this->sc_charset['EUC-JP'] = 'euc-jp';
$this->sc_charset['SJIS'] = 'shift-jis';
$this->sc_charset['EUC-KR'] = 'euc-kr';
$_SESSION['scriptcase']['charset_entities']['UTF-8'] = 'UTF-8';
$_SESSION['scriptcase']['charset_entities']['ISO-8859-1'] = 'ISO-8859-1';
$_SESSION['scriptcase']['charset_entities']['ISO-8859-5'] = 'ISO-8859-5';
$_SESSION['scriptcase']['charset_entities']['ISO-8859-15'] = 'ISO-8859-15';
$_SESSION['scriptcase']['charset_entities']['WINDOWS-1251'] = 'cp1251';
$_SESSION['scriptcase']['charset_entities']['WINDOWS-1252'] = 'cp1252';
$_SESSION['scriptcase']['charset_entities']['BIG-5'] = 'BIG5';
$_SESSION['scriptcase']['charset_entities']['EUC-CN'] = 'GB2312';
$_SESSION['scriptcase']['charset_entities']['GB2312'] = 'GB2312';
$_SESSION['scriptcase']['charset_entities']['SJIS'] = 'Shift_JIS';
$_SESSION['scriptcase']['charset_entities']['EUC-JP'] = 'EUC-JP';
$_SESSION['scriptcase']['charset_entities']['KOI8-R'] = 'KOI8-R';
$str_path_web   = $_SERVER['PHP_SELF'];
$str_path_web   = str_replace("\\", '/', $str_path_web);
$str_path_web   = str_replace('//', '/', $str_path_web);
$str_root       = substr($str_path_sys, 0, -1 * strlen($str_path_web));
$path_link      = substr($str_path_web, 0, strrpos($str_path_web, '/'));
$path_link      = substr($path_link, 0, strrpos($path_link, '/')) . '/';
$path_btn       = $str_root . $path_link . "_lib/buttons/";
$path_imag_cab  = $path_link . "_lib/img";
$this->path_botoes    = '../_lib/img';
$this->path_imag_apl  = $str_root . $path_link . "_lib/img";
$path_help      = $path_link . "_lib/webhelp/";
$path_libs      = $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] . "/lib/php";
$path_third     = $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] . "/third";
$url_third      = $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] . "/third";
$path_adodb     = $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'] . "/third/adodb";
$path_apls      = $str_root . substr($path_link, 0, strrpos($path_link, '/'));
$path_img_old   = $str_root . $path_link . "treemenu/img";
$this->path_css = $str_root . $path_link . "_lib/css/";
$path_lib_php   = $str_root . $path_link . "_lib/lib/php";
$_SESSION['scriptcase']['dir_temp'] = $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp'];
$menu_largura   = '290';
$menu_mobile_hide          = 'S';
$menu_mobile_inicial_state = 'aberto';
$menu_mobile_hide_onclick  = 'N';
$menutree_mobile_float     = 'S';
$menu_mobile_hide_icon     = 'N';
$mobile_menu_mobile_hide          = 'S';
$mobile_menu_mobile_inicial_state = 'escondido';
$mobile_menu_mobile_hide_onclick  = 'N';
$mobile_menutree_mobile_float     = 'S';
$mobile_menu_mobile_hide_icon     = 'N';
$this->sc_Include($path_libs . "/nm_ini_perfil.php", "F", "perfil_lib");
if(function_exists('set_php_timezone')) set_php_timezone('treemenu');
if (isset($_SESSION['scriptcase']['user_logout']))
{
    foreach ($_SESSION['scriptcase']['user_logout'] as $ind => $parms)
    {
        if (isset($_SESSION[$parms['V']]) && $_SESSION[$parms['V']] == $parms['U'])
        {
            unset($_SESSION['scriptcase']['user_logout'][$ind]);
            $nm_apl_dest = $parms['R'];
            $dir = explode("/", $nm_apl_dest);
            if (count($dir) == 1)
            {
                $nm_apl_dest = str_replace(".php", "", $nm_apl_dest);
                $nm_apl_dest = $path_link . SC_dir_app_name($nm_apl_dest) . "/";
            }
?>
            <html>
            <body>
            <form name="FRedirect" method="POST" action="<?php echo $nm_apl_dest; ?>" target="<?php echo $parms['T']; ?>">
            </form>
            <script>
             document.FRedirect.submit();
            </script>
            </body>
            </html>
<?php
            exit;
        }
    }
}
if (!defined("SC_ERROR_HANDLER"))
{
    define("SC_ERROR_HANDLER", 1);
    include_once(dirname(__FILE__) . "/treemenu_erro.php");
}
include_once(dirname(__FILE__) . "/treemenu_erro.class.php"); 
$this->Erro = new treemenu_erro();
$str_path = substr($_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'], 0, strrpos($_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'], '/') + 1);
if (!is_file($str_root . $str_path . 'devel/class/xmlparser/nmXmlparserIniSys.class.php'))
{
    unset($_SESSION['scriptcase']['nm_sc_retorno']);
    unset($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']);
}
/* Path definitions */
$treemenu_menuData          = array();
$treemenu_menuData['path']  = array();
$treemenu_menuData['url']   = array();
$NM_dir_atual = getcwd();
if (empty($NM_dir_atual))
{
    $treemenu_menuData['path']['sys'] = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
    $treemenu_menuData['path']['sys'] = str_replace("\\", '/', $str_path_sys);
    $treemenu_menuData['path']['sys'] = str_replace('//', '/', $str_path_sys);
}
else
{
    $sc_nm_arquivo                                   = explode("/", $_SERVER['PHP_SELF']);
    $treemenu_menuData['path']['sys'] = str_replace("\\", "/", str_replace("\\\\", "\\", getcwd())) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
}
$treemenu_menuData['url']['web']   = $_SERVER['PHP_SELF'];
$treemenu_menuData['url']['web']   = str_replace("\\", '/', $treemenu_menuData['url']['web']);
$treemenu_menuData['path']['root'] = substr($treemenu_menuData['path']['sys'],  0, -1 * strlen($treemenu_menuData['url']['web']));
$treemenu_menuData['path']['app']  = substr($treemenu_menuData['path']['sys'],  0, strrpos($treemenu_menuData['path']['sys'],  '/'));
$treemenu_menuData['path']['link'] = substr($treemenu_menuData['path']['app'],  0, strrpos($treemenu_menuData['path']['app'],  '/'));
$treemenu_menuData['path']['link'] = substr($treemenu_menuData['path']['link'], 0, strrpos($treemenu_menuData['path']['link'], '/')) . '/';
$treemenu_menuData['path']['app'] .= '/';
$treemenu_menuData['url']['app']   = substr($treemenu_menuData['url']['web'],  0, strrpos($treemenu_menuData['url']['web'],  '/'));
$treemenu_menuData['url']['link']  = substr($treemenu_menuData['url']['app'],  0, strrpos($treemenu_menuData['url']['app'],  '/'));
if ($_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] == "S")
{
    $treemenu_menuData['url']['link']  = substr($treemenu_menuData['url']['link'], 0, strrpos($treemenu_menuData['url']['link'], '/'));
}
$treemenu_menuData['url']['link']  .= '/';
$treemenu_menuData['url']['app']   .= '/';

$_SESSION['scriptcase']['treemenu']['sc_apl_link'] = $treemenu_menuData['url']['link'];

/* Menu items */
$nm_img_fun_menu = ""; 
if (!isset($_SESSION['scriptcase']['str_lang']) || empty($_SESSION['scriptcase']['str_lang']))
{
    $_SESSION['scriptcase']['str_lang'] = "es";
}
if (!isset($_SESSION['scriptcase']['str_conf_reg']) || empty($_SESSION['scriptcase']['str_conf_reg']))
{
    $_SESSION['scriptcase']['str_conf_reg'] = "es_co";
}
$this->str_lang        = $_SESSION['scriptcase']['str_lang'];
$this->str_conf_reg    = $_SESSION['scriptcase']['str_conf_reg'];
if (isset($_SESSION['scriptcase']['treemenu']['session_timeout']['lang'])) {
    $this->str_lang = $_SESSION['scriptcase']['treemenu']['session_timeout']['lang'];
}
elseif (!isset($_SESSION['scriptcase']['treemenu']['actual_lang']) || $_SESSION['scriptcase']['treemenu']['actual_lang'] != $this->str_lang) {
    $_SESSION['scriptcase']['treemenu']['actual_lang'] = $this->str_lang;
    setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
}
if (!function_exists("NM_is_utf8"))
 {
   include_once("../_lib/lib/php/nm_utf8.php");
}
if (!function_exists("SC_dir_app_ini"))
{
    include_once("../_lib/lib/php/nm_ctrl_app_name.php");
}
SC_dir_app_ini('gestion_erp');
$this->str_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
if ($_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] == "S")
{
    $path_apls     = substr($path_apls, 0, strrpos($path_apls, '/'));
}
$path_apls     .= "/";
include("../_lib/lang/". $this->str_lang .".lang.php");
include("../_lib/css/" . $this->str_schema_all . "_menutab.php");
include("../_lib/css/" . $this->str_schema_all . "_menuT.php");
include("../_lib/lang/config_region.php");
include("../_lib/lang/lang_config_region.php");
$this->sc_Include($path_lib_php . "/nm_functions.php", "", "") ; 
$this->sc_Include($path_lib_php . "/nm_api.php", "", "") ; 
$this->sc_Include($path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
$this->nm_data = new nm_data("es");
if(isset($this->Ini->Nm_lang))
{
    $Nm_lang = $this->Ini->Nm_lang;
}
else
{
    $Nm_lang = $this->Nm_lang;
}
$Str_btn_menu = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
$Str_btn_css  = trim($str_button) . "/" . trim($str_button) . ".css";
include($path_btn . $Str_btn_menu);
if (!function_exists("nmButtonOutput"))
{
   include_once("../_lib/lib/php/nm_gp_config_btn.php");
}
$this->css_menutab_active_close_icon    = trim($css_menutab_active_close_icon);
$this->css_menutab_inactive_close_icon  = trim($css_menutab_inactive_close_icon);
$this->breadcrumbline_separator  = trim($breadcrumbline_separator);
asort($this->Nm_lang_conf_region);
$this->tab_grupo[0] = "gestion_erp/";
if ($_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] != "S")
{
    $this->tab_grupo[0] = "";
}

    $_SESSION['scriptcase']['menu_atual'] = "treemenu";
    $_SESSION['scriptcase']['menu_apls']['treemenu'] = array();
    if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
    {
        foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
        {
            if (isset($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']) && $_SESSION['scriptcase']['treemenu']['glo_nm_conexao'] == $NM_con_orig)
            {
/*NM*/          $_SESSION['scriptcase']['treemenu']['glo_nm_conexao'] = $NM_con_dest;
            }
            if (isset($_SESSION['scriptcase']['treemenu']['glo_nm_perfil']) && $_SESSION['scriptcase']['treemenu']['glo_nm_perfil'] == $NM_con_orig)
            {
/*NM*/          $_SESSION['scriptcase']['treemenu']['glo_nm_perfil'] = $NM_con_dest;
            }
            if (isset($_SESSION['scriptcase']['treemenu']['glo_con_' . $NM_con_orig]))
            {
                $_SESSION['scriptcase']['treemenu']['glo_con_' . $NM_con_orig] = $NM_con_dest;
            }
        }
    }
$_SESSION['scriptcase']['charset'] = "UTF-8";
ini_set('default_charset', $_SESSION['scriptcase']['charset']);
$_SESSION['scriptcase']['charset_html']  = (isset($this->sc_charset[$_SESSION['scriptcase']['charset']])) ? $this->sc_charset[$_SESSION['scriptcase']['charset']] : $_SESSION['scriptcase']['charset'];
foreach ($this->Nm_conf_reg[$this->str_conf_reg] as $ind => $dados)
{
    if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
    {
        $this->Nm_conf_reg[$this->str_conf_reg][$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
    }
}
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
if (isset($this->Nm_lang['lang_errm_dbcn_conn']))
{
    $_SESSION['scriptcase']['db_conn_error'] = $this->Nm_lang['lang_errm_dbcn_conn'];
}
$this->regionalDefault();
if (isset($_SESSION['scriptcase']['treemenu']['session_timeout']['redir'])) {
    $SS_cod_html  = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 3.2 Final//EN">
';
    $SS_cod_html .= "<HTML>\r\n";
    $SS_cod_html .= " <HEAD>\r\n";
    $SS_cod_html .= "  <TITLE></TITLE>\r\n";
    $SS_cod_html .= "   <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\"/>\r\n";
    if ($_SESSION['scriptcase']['proc_mobile']) {
        $SS_cod_html .= "   <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0\"/>\r\n";
    }
    $SS_cod_html .= "   <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\"/>\r\n";
    $SS_cod_html .= "    <META http-equiv=\"Pragma\" content=\"no-cache\"/>\r\n";
    if ($_SESSION['scriptcase']['treemenu']['session_timeout']['redir_tp'] == "R") {
        $SS_cod_html .= "  </HEAD>\r\n";
        $SS_cod_html .= "   <body>\r\n";
    }
    else {
        $SS_cod_html .= "    <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n";
        $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_menuT.css\"/>\r\n";
        $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_menuT" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\"/>\r\n";
        $SS_cod_html .= "  </HEAD>\r\n";
        $SS_cod_html .= "   <body class=\"scMenuHPage\">\r\n";
        $SS_cod_html .= "    <table align=\"center\"><tr><td style=\"padding: 0\"><div>\r\n";
        $SS_cod_html .= "    <table class=\"scMenuHTable\" width='100%' cellspacing=0 cellpadding=0><tr class=\"scMenuHHeader\"><td class=\"scMenuHHeaderFont\" style=\"padding: 15px 30px; text-align: center\">\r\n";
        $SS_cod_html .= $this->Nm_lang['lang_errm_expired_session'] . "\r\n";
        $SS_cod_html .= "     <form name=\"Fsession_redir\" method=\"post\"\r\n";
        $SS_cod_html .= "           target=\"_self\">\r\n";
        $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['treemenu']['session_timeout']['redir'] . "');\">\r\n";
        $SS_cod_html .= "     </form>\r\n";
        $SS_cod_html .= "    </td></tr></table>\r\n";
        $SS_cod_html .= "    </div></td></tr></table>\r\n";
    }
    $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
    if ($_SESSION['scriptcase']['treemenu']['session_timeout']['redir_tp'] == "R") {
        $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['treemenu']['session_timeout']['redir'] . "');\r\n";
    }
    $SS_cod_html .= "      function sc_session_redir(url_redir)\r\n";
    $SS_cod_html .= "      {\r\n";
    $SS_cod_html .= "         if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')\r\n";
    $SS_cod_html .= "         {\r\n";
    $SS_cod_html .= "            window.parent.sc_session_redir(url_redir);\r\n";
    $SS_cod_html .= "         }\r\n";
    $SS_cod_html .= "         else\r\n";
    $SS_cod_html .= "         {\r\n";
    $SS_cod_html .= "             if (window.opener && typeof window.opener.sc_session_redir === 'function')\r\n";
    $SS_cod_html .= "             {\r\n";
    $SS_cod_html .= "                 window.close();\r\n";
    $SS_cod_html .= "                 window.opener.sc_session_redir(url_redir);\r\n";
    $SS_cod_html .= "             }\r\n";
    $SS_cod_html .= "             else\r\n";
    $SS_cod_html .= "             {\r\n";
    $SS_cod_html .= "                 window.location = url_redir;\r\n";
    $SS_cod_html .= "             }\r\n";
    $SS_cod_html .= "         }\r\n";
    $SS_cod_html .= "      }\r\n";
    $SS_cod_html .= "    </script>\r\n";
    $SS_cod_html .= " </body>\r\n";
    $SS_cod_html .= "</HTML>\r\n";
    unset($_SESSION['scriptcase']['treemenu']['session_timeout']);
    unset($_SESSION['sc_session']);
}
if (isset($SS_cod_html))
{
    echo $SS_cod_html;
    exit;
}
$this->str_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
$_SESSION['scriptcase']['erro']['str_schema'] = $this->str_schema_all . "_error.css";
$_SESSION['scriptcase']['erro']['str_schema_dir'] = $this->str_schema_all . "_error" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
$_SESSION['scriptcase']['erro']['str_lang']   = $this->str_lang;
if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['treemenu']['session_timeout']['redir']))
{
    unset($_SESSION['sc_session']['SC_parm_violation']);
    echo "<html>";
    echo "<body>";
    echo "<table align=\"center\" width=\"50%\" border=1 height=\"50px\">";
    echo "<tr>";
    echo "   <td align=\"center\">";
    echo "       <b><font size=4>" . $this->Nm_lang['lang_errm_ajax_data'] . "</font>";
    echo "   </b></td>";
    echo " </tr>";
    echo "</table>";
    echo "</body>";
    echo "</html>";
    exit;
}
if (is_dir($path_img_old))
{
    $Res_dir_img = @opendir($path_img_old);
    if ($Res_dir_img)
    {
        while (FALSE !== ($Str_arquivo = @readdir($Res_dir_img))) 
        {
           $Str_arquivo = "/" . $Str_arquivo;
           if (@is_file($path_img_old . $Str_arquivo) && '.' != $Str_arquivo && '..' != $path_img_old . $Str_arquivo)
           {
               @unlink($path_img_old . $Str_arquivo);
           }
        }
    }
    @closedir($Res_dir_img);
    rmdir($path_img_old);
}
//
if (!empty($_GET))
{
    foreach ($_GET as $nmgp_var => $nmgp_val)
    {
        if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
        {
            $nmgp_var = substr($nmgp_var, 11);
            $nmgp_val = $_SESSION[$nmgp_val];
        }
        if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
        {
            $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
            $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
        }
         $$nmgp_var = $nmgp_val;
    }
}
if (!empty($_POST))
{
    foreach ($_POST as $nmgp_var => $nmgp_val)
    {
        if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
        {
            $nmgp_var = substr($nmgp_var, 11);
            $nmgp_val = $_SESSION[$nmgp_val];
        }
        if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
        {
            $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
            $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
        }
         $$nmgp_var = $nmgp_val;
    }
}
if (isset($script_case_init))
{
    $_SESSION['sc_session'][1]['treemenu']['init'] = $script_case_init;
}
elseif (!isset($_SESSION['sc_session'][1]['treemenu']['init']))
{
    $_SESSION['sc_session'][1]['treemenu']['init'] = "";
}
$script_case_init = $_SESSION['sc_session'][1]['treemenu']['init'];
if (isset($nmgp_parms) && !empty($nmgp_parms)) 
{ 
    $nmgp_parms = NM_decode_input($nmgp_parms);
    $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
    $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
    $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
    $todo  = explode("?@?", $todox);
    $ix = 0;
    while (!empty($todo[$ix]))
    {
       $cadapar = explode("?#?", $todo[$ix]);
       if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
       {
           $cadapar[0] = substr($cadapar[0], 11);
           $cadapar[1] = $_SESSION[$cadapar[1]];
       }
       if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
       $$cadapar[0] = $cadapar[1];
       $_SESSION[$cadapar[0]] = $cadapar[1];
       $ix++;
     }
} 
$this->sc_Include($path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
include_once($path_adodb . "/adodb.inc.php"); 
$this->sc_Include($path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
 if(function_exists('set_php_timezone')) set_php_timezone('treemenu'); 
perfil_lib($path_libs);
if (!isset($_SESSION['sc_session'][1]['SC_Check_Perfil']))
{
    if(function_exists("nm_check_perfil_exists")) nm_check_perfil_exists($path_libs, $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']);
    $_SESSION['sc_session'][1]['SC_Check_Perfil'] = true;
}
$nm_falta_var    = ""; 
$nm_falta_var_db = ""; 
if (isset($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']))
{
    db_conect_devel($_SESSION['scriptcase']['treemenu']['glo_nm_conexao'], $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'], 'gestion_erp', 2); 
}
if (isset($_SESSION['scriptcase']['treemenu']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['treemenu']['glo_nm_perfil']))
{
   $_SESSION['scriptcase']['glo_perfil'] = $_SESSION['scriptcase']['treemenu']['glo_nm_perfil'];
}
if (isset($_SESSION['scriptcase']['glo_perfil']) && !empty($_SESSION['scriptcase']['glo_perfil']))
{
    $_SESSION['scriptcase']['glo_senha_protect'] = "";
    carrega_perfil($_SESSION['scriptcase']['glo_perfil'], $path_libs, "S");
    if (empty($_SESSION['scriptcase']['glo_senha_protect']))
    {
        $nm_falta_var .= "Perfil=" . $_SESSION['scriptcase']['glo_perfil'] . "; ";
    }
}
if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
{
    $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
    if (strlen($SC_temp) == 2)
    {
       $_SESSION['scriptcase']['treemenu']['SC_sep_date']  = substr($SC_temp, 0, 1); 
       $_SESSION['scriptcase']['treemenu']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
   }
   else
    {
       $_SESSION['scriptcase']['treemenu']['SC_sep_date']  = $SC_temp; 
       $_SESSION['scriptcase']['treemenu']['SC_sep_date1'] = $SC_temp; 
   }
}
if (!isset($_SESSION['scriptcase']['glo_tpbanco']))
{
    $nm_falta_var_db .= "glo_tpbanco; ";
}
else
{
    $nm_tpbanco = $_SESSION['scriptcase']['glo_tpbanco']; 
}
if (!isset($_SESSION['scriptcase']['glo_servidor']))
{
    $nm_falta_var_db .= "glo_servidor; ";
}
else
{
    $nm_servidor = $_SESSION['scriptcase']['glo_servidor']; 
}
if (!isset($_SESSION['scriptcase']['glo_banco']))
{
    $nm_falta_var_db .= "glo_banco; ";
}
else
{
    $nm_banco = $_SESSION['scriptcase']['glo_banco']; 
}
if (!isset($_SESSION['scriptcase']['glo_usuario']))
{
    $nm_falta_var_db .= "glo_usuario; ";
}
else
{
    $nm_usuario = $_SESSION['scriptcase']['glo_usuario']; 
}
if (!isset($_SESSION['scriptcase']['glo_senha']))
{
    $nm_falta_var_db .= "glo_senha; ";
}
else
{
    $nm_senha = $_SESSION['scriptcase']['glo_senha']; 
}
$nm_con_db2 = array();
$nm_database_encoding = "";
if (isset($_SESSION['scriptcase']['glo_database_encoding']))
{
    $nm_database_encoding = $_SESSION['scriptcase']['glo_database_encoding']; 
}
$nm_arr_db_extra_args = array();
if (isset($_SESSION['scriptcase']['glo_use_ssl']))
{
    $nm_arr_db_extra_args['use_ssl'] = $_SESSION['scriptcase']['glo_use_ssl']; 
}
if (isset($_SESSION['scriptcase']['glo_mysql_ssl_key']))
{
    $nm_arr_db_extra_args['mysql_ssl_key'] = $_SESSION['scriptcase']['glo_mysql_ssl_key']; 
}
if (isset($_SESSION['scriptcase']['glo_mysql_ssl_cert']))
{
    $nm_arr_db_extra_args['mysql_ssl_cert'] = $_SESSION['scriptcase']['glo_mysql_ssl_cert']; 
}
if (isset($_SESSION['scriptcase']['glo_mysql_ssl_capath']))
{
    $nm_arr_db_extra_args['mysql_ssl_capath'] = $_SESSION['scriptcase']['glo_mysql_ssl_capath']; 
}
if (isset($_SESSION['scriptcase']['glo_mysql_ssl_ca']))
{
    $nm_arr_db_extra_args['mysql_ssl_ca'] = $_SESSION['scriptcase']['glo_mysql_ssl_ca']; 
}
if (isset($_SESSION['scriptcase']['glo_mysql_ssl_cipher']))
{
    $nm_arr_db_extra_args['mysql_ssl_cipher'] = $_SESSION['scriptcase']['glo_mysql_ssl_cipher']; 
}
if (isset($_SESSION['scriptcase']['glo_db2_autocommit']))
{
    $nm_con_db2['db2_autocommit'] = $_SESSION['scriptcase']['glo_db2_autocommit']; 
}
if (isset($_SESSION['scriptcase']['glo_db2_i5_lib']))
{
    $nm_con_db2['db2_i5_lib'] = $_SESSION['scriptcase']['glo_db2_i5_lib']; 
}
if (isset($_SESSION['scriptcase']['glo_db2_i5_naming']))
{
    $nm_con_db2['db2_i5_naming'] = $_SESSION['scriptcase']['glo_db2_i5_naming']; 
}
if (isset($_SESSION['scriptcase']['glo_db2_i5_commit']))
{
    $nm_con_db2['db2_i5_commit'] = $_SESSION['scriptcase']['glo_db2_i5_commit']; 
}
if (isset($_SESSION['scriptcase']['glo_db2_i5_query_optimize']))
{
    $nm_con_db2['db2_i5_query_optimize'] = $_SESSION['scriptcase']['glo_db2_i5_query_optimize']; 
}
if (isset($_SESSION['scriptcase']['oracle_type']))
{
    $nm_arr_db_extra_args['oracle_type'] = $_SESSION['scriptcase']['oracle_type']; 
}
$nm_con_persistente = "";
$nm_con_use_schema  = "";
if (isset($_SESSION['scriptcase']['glo_use_persistent']))
{
    $nm_con_persistente = $_SESSION['scriptcase']['glo_use_persistent']; 
}
if (isset($_SESSION['scriptcase']['glo_use_schema']))
{
    $nm_con_use_schema = $_SESSION['scriptcase']['glo_use_schema']; 
}
if (!empty($nm_falta_var) || !empty($nm_falta_var_db))
{
    if (empty($nm_falta_var_db))
    {
        echo "<table width=\"80%\"  border=\"1\" height=\"117\">";
        echo "<tr>";
        echo "   <td class=\"css_menu_sel\">";
        echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_glob'] . "</font>";
        echo "  " . $nm_falta_var;
        echo "   </b></td>";
        echo " </tr>";
        echo "</table>";
    }
    else
    {
        echo "<table width=\"80%\"  border=\"1\" height=\"117\">";
        echo "<tr>";
        echo "   <td class=\"css_menu_sel\">";
        echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_dbcn_data'] . "</font>";
        echo "   </b></td>";
        echo " </tr>";
        echo "</table>";
    }
    if (isset($_SESSION['scriptcase']['nm_ret_exec']) && '' != $_SESSION['scriptcase']['nm_ret_exec'])
    { 
        if (isset($_SESSION['sc_session'][1]['treemenu']['sc_outra_jan']) && $_SESSION['sc_session'][1]['treemenu']['sc_outra_jan'])
        {
            echo "<a href='javascript:window.close()'><img border='0' src='" . $path_imag_cab . "/scriptcase__NM__exit.gif' title='" . $this->Nm_lang['lang_btns_menu_rtrn_hint'] . "' align=absmiddle></a> \n" ; 
        } 
        else 
        { 
            echo "<a href='" . $_SESSION['scriptcase']['nm_ret_exec'] . "><img border='0' src='" . $path_imag_cab . "/scriptcase__NM__exit.gif' title='" . $this->Nm_lang['lang_btns_menu_rtrn_hint'] . "' align=absmiddle></a> \n" ; 
        } 
    } 
    exit ;
} 
if (isset($_SESSION['scriptcase']['glo_db_master_usr']) && !empty($_SESSION['scriptcase']['glo_db_master_usr']))
{
    $nm_usuario = $_SESSION['scriptcase']['glo_db_master_usr']; 
}
if (isset($_SESSION['scriptcase']['glo_db_master_pass']) && !empty($_SESSION['scriptcase']['glo_db_master_pass']))
{
    $nm_senha = $_SESSION['scriptcase']['glo_db_master_pass']; 
}
if (isset($_SESSION['scriptcase']['glo_db_master_cript']) && !empty($_SESSION['scriptcase']['glo_db_master_cript']))
{
    $_SESSION['scriptcase']['glo_senha_protect'] = $_SESSION['scriptcase']['glo_db_master_cript']; 
}
$sc_tem_trans_banco = false;
$this->nm_bases_access    = array("access", "ado_access", "ace_access");
$this->nm_bases_db2       = array("db2", "db2_odbc", "odbc_db2", "odbc_db2v6", "pdo_db2_odbc", "pdo_ibm");
$this->nm_bases_ibase     = array("ibase", "firebird", "pdo_firebird", "borland_ibase");
$this->nm_bases_informix  = array("informix", "informix72", "pdo_informix");
$this->nm_bases_mssql     = array("mssql", "ado_mssql", "adooledb_mssql", "odbc_mssql", "mssqlnative", "pdo_sqlsrv", "pdo_dblib", "azure_mssql", "azure_ado_mssql", "azure_adooledb_mssql", "azure_odbc_mssql", "azure_mssqlnative", "azure_pdo_sqlsrv", "azure_pdo_dblib", "googlecloud_mssql", "googlecloud_ado_mssql", "googlecloud_adooledb_mssql", "googlecloud_odbc_mssql", "googlecloud_mssqlnative", "googlecloud_pdo_sqlsrv", "googlecloud_pdo_dblib", "amazonrds_mssql", "amazonrds_ado_mssql", "amazonrds_adooledb_mssql", "amazonrds_odbc_mssql", "amazonrds_mssqlnative", "amazonrds_pdo_sqlsrv", "amazonrds_pdo_dblib");
$this->nm_bases_mysql     = array("mysql", "mysqlt", "mysqli", "maxsql", "pdo_mysql", "azure_mysql", "azure_mysqlt", "azure_mysqli", "azure_maxsql", "azure_pdo_mysql", "googlecloud_mysql", "googlecloud_mysqlt", "googlecloud_mysqli", "googlecloud_maxsql", "googlecloud_pdo_mysql", "amazonrds_mysql", "amazonrds_mysqlt", "amazonrds_mysqli", "amazonrds_maxsql", "amazonrds_pdo_mysql");
$this->nm_bases_postgres  = array("postgres", "postgres64", "postgres7", "pdo_pgsql", "azure_postgres", "azure_postgres64", "azure_postgres7", "azure_pdo_pgsql", "googlecloud_postgres", "googlecloud_postgres64", "googlecloud_postgres7", "googlecloud_pdo_pgsql", "amazonrds_postgres", "amazonrds_postgres64", "amazonrds_postgres7", "amazonrds_pdo_pgsql");
$this->nm_bases_oracle    = array("oci8", "oci805", "oci8po", "odbc_oracle", "oracle", "pdo_oracle", "oraclecloud_oci8", "oraclecloud_oci805", "oraclecloud_oci8po", "oraclecloud_odbc_oracle", "oraclecloud_oracle", "oraclecloud_pdo_oracle", "amazonrds_oci8", "amazonrds_oci805", "amazonrds_oci8po", "amazonrds_odbc_oracle", "amazonrds_oracle", "amazonrds_pdo_oracle");
$this->nm_bases_sqlite    = array("sqlite", "sqlite3", "pdosqlite");
$this->nm_bases_sybase    = array("sybase", "pdo_sybase_odbc", "pdo_sybase_dblib");
$this->nm_bases_vfp       = array("vfp");
$this->nm_bases_odbc      = array("odbc");
$this->nm_bases_progress  = array("pdo_progress_odbc", "progress");
$_SESSION['scriptcase']['sc_num_page'] = 1;
$_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcBwDQFGD1vOD5F7DMvsVcBOHEX7DoF7HQBqZ1B/HIrwHQX7HgBYHENiDuFaHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWFaHIF7HQBqZSBqHANOHQFUDMvCHArsDWr/HMJwHQXGDuFaD1vOVWJeDMrYVcXKHEF/VoBiHQFYZkFGHANOHQBqDMvCHErCHEXCHMJsHQXGDQFUHIrwHuBODMNODkB/H5XCHMF7DcBwH9B/HIrwV5JeDMBYDkBsH5FYHMBqHQJeH9FUDSBYHQJeHgrwVcBUDur/HIJsHQFYZkBiHIBeHQX7HgBeHEJqDuJeHMFaHQXGDuBqDSzGVWJeHgrwVcB/DWB3VEX7HQFYZkFGHArYHuFUHgNOHENiDWF/DoJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBOHQBqZSBqZ1rYHQFaHgNKHEJqDuJeHIBOHQXGDuFaZ1N7HuB/DMNODkBsDWFaHIFUHQFYZ1BOHANOHuB/DMvCHErCH5FYHMJeHQXGDQFUHANOHQFaHgrwVcB/DWB3VoFGDcBwH9B/HIrwV5JeDMBYDkBsH5FYHIF7HQJeH9BiDSrwHuraHgvOVcB/HEF/HIBiHQFYZ1BOHAN7HQNUHgveZSJqHEXCHIraHQXGDQFUDSzGVWJeDMrYDkBsH5FqHMF7HQFYZ1BODSNOHQJsHgNKHErCDWr/HMJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBqHQBqVINUHIBeHuFGDMveDkXKDWB3DoJeHQXGDQFUHANOHQJsDMzGDkBsDur/HINUHQFYZkBiHAvCZMBOHgNKZSJ3H5X/ZuB/HQXGDuFaZ1N7HuBODMvOZSJqH5B3VEraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwV5JeHgvsVcFCH5XCDoX7DcNwH9BqD1NaZMJwHgvCZSJqDWF/DoJeD9XsZSX7HIrwV5BOHgvsVcBOV5X/VoFaHQBsZSB/DSrYV5FGDMzGHEJGH5X/DoB/HQNmH9X7HABYVWJsDMBYVcBODWFaDoFUDcJUZkFUZ1BeZMBqHgBYHAFKV5FaZuBqD9NmZSFGHIrwV5BOHuNODkBOV5X7VENUHQFYH9FaD1rwD5rqDErKVkXeHEFqDoBOD9NmDQJsD1BeV5FUHuzGDkBOH5XKVoraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwD5BOHuNODkFCH5FqVENUDcNwH9FaD1rKV5FaDErKVkXeDWX7DoBOD9NwDQJwD1BeV5BqHgrKVcFCDWJeVErqDcJUZ1FaHAN7HQJwDEBODkFeH5FYVoFGHQJKDQFaHIBeHuXGHgvOVIB/H5B7VEF7HQBiZ1F7D1NaZMXGHgBOZSJGDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcFiV5X7VENUD9XOZSB/HArYV5FaDEBOHEXeDWFqVoBiD9NmDuBOZ1N7V5JeHuvmVcrsDWXCHMBiD9BsVIraD1rwV5X7HgBeHErCH5FGDoBqHQBiDuBqHArYHQJeDMvOV9BUDWXKVoF7HQBsZkBiHAzGD5BOHgNKHArCDWr/HMJwDcBiDQFaD1BeHuFaHuNOZSrCH5FqDoXGHQJmZ1X7HArKD5FaDENOHArsDWr/HIB/HQXGDuFaHAvCV5BOHgvOV9FeDuFqVoJwHQJmZ1F7Z1vmD5rqDEBOHArCDWF/VoB/D9NwDQB/Z1rwV5X7HuzGVIBOV5X7DoJsD9XGZSB/HArYHQJwDEBODkFeH5FYVoFGHQJKDQBqHAvmV5JeDMvOZSNiH5XKVoF7HQNmZ1BiHAzGZMB/HgBeHEFiV5B3DoF7D9XsDuFaHAveV5JeDMvODkB/H5XCVorqHQNwZSFaDSrYHQFGDENOHErsDWB3ZuJeD9NmDQFaHABYHQJwHgrKVcB/DWFYHMJeHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJwD9XsDQJsHABYD5FaHgvsVcBOV5F/DoNUD9XOZSB/Z1BOD5raHgBOHEFiDWFqVoX7DcBwZSX7HArYD5JsHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgBYHAFKV5B3DoBO";
 $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['treemenu']['glo_nm_conexao']))
{ 
   $this->Db = db_conect_devel($_SESSION['scriptcase']['treemenu']['glo_nm_conexao'], $str_root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod'], 'gestion_erp'); 
} 
else 
{ 
   $this->Db = db_conect($nm_tpbanco, $nm_servidor, $nm_usuario, $nm_senha, $nm_banco, $glo_senha_protect, "S", $nm_con_persistente, $nm_con_db2, $nm_database_encoding, $nm_arr_db_extra_args); 
} 
$this->nm_tpbanco = $nm_tpbanco; 
if (in_array(strtolower($nm_tpbanco), $this->nm_bases_ibase) && function_exists('ibase_timefmt'))
{
    ibase_timefmt('%Y-%m-%d %H:%M:%S');
} 
if (in_array(strtolower($nm_tpbanco), $this->nm_bases_sybase))
{
   $this->Db->fetchMode = ADODB_FETCH_BOTH;
   $this->Db->Execute("set dateformat ymd");
} 
if (in_array(strtolower($nm_tpbanco), $this->nm_bases_db2))
{
   $this->Db->fetchMode = ADODB_FETCH_NUM;
} 
if (in_array(strtolower($nm_tpbanco), $this->nm_bases_mssql))
{
   $this->Db->Execute("set dateformat ymd");
} 
if (in_array(strtolower($nm_tpbanco), $this->nm_bases_oracle))
{
   $this->Db->Execute("alter session set nls_date_format         = 'yyyy-mm-dd hh24:mi:ss'");
   $this->Db->Execute("alter session set nls_timestamp_format    = 'yyyy-mm-dd hh24:mi:ss'");
   $this->Db->Execute("alter session set nls_timestamp_tz_format = 'yyyy-mm-dd hh24:mi:ss'");
   $this->Db->Execute("alter session set nls_time_format         = 'hh24:mi:ss'");
   $this->Db->Execute("alter session set nls_time_tz_format      = 'hh24:mi:ss'");
   $this->Db->Execute("alter session set nls_numeric_characters  = '.,'");
   $_SESSION['sc_session'][$this->Ini->sc_page]['treemenu']['decimal_db'] = ".";
} 
//
      $_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['module'])) {$_SESSION['module'] = "";}
if (!isset($this->sc_temp_module)) {$this->sc_temp_module = (isset($_SESSION['module'])) ? $_SESSION['module'] : "";}
if (!isset($_SESSION['sqlcc'])) {$_SESSION['sqlcc'] = "";}
if (!isset($this->sc_temp_sqlcc)) {$this->sc_temp_sqlcc = (isset($_SESSION['sqlcc'])) ? $_SESSION['sqlcc'] : "";}
if (!isset($_SESSION['centro'])) {$_SESSION['centro'] = "";}
if (!isset($this->sc_temp_centro)) {$this->sc_temp_centro = (isset($_SESSION['centro'])) ? $_SESSION['centro'] : "";}
if (!isset($_SESSION['linea'])) {$_SESSION['linea'] = "";}
if (!isset($this->sc_temp_linea)) {$this->sc_temp_linea = (isset($_SESSION['linea'])) ? $_SESSION['linea'] : "";}
if (!isset($_SESSION['styl'])) {$_SESSION['styl'] = "";}
if (!isset($this->sc_temp_styl)) {$this->sc_temp_styl = (isset($_SESSION['styl'])) ? $_SESSION['styl'] : "";}
if (!isset($_SESSION['moduls'])) {$_SESSION['moduls'] = "";}
if (!isset($this->sc_temp_moduls)) {$this->sc_temp_moduls = (isset($_SESSION['moduls'])) ? $_SESSION['moduls'] : "";}
if (!isset($_SESSION['headers'])) {$_SESSION['headers'] = "";}
if (!isset($this->sc_temp_headers)) {$this->sc_temp_headers = (isset($_SESSION['headers'])) ? $_SESSION['headers'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['g_subcentro'])) {$_SESSION['g_subcentro'] = "";}
if (!isset($this->sc_temp_g_subcentro)) {$this->sc_temp_g_subcentro = (isset($_SESSION['g_subcentro'])) ? $_SESSION['g_subcentro'] : "";}
if (!isset($_SESSION['usr_name'])) {$_SESSION['usr_name'] = "";}
if (!isset($this->sc_temp_usr_name)) {$this->sc_temp_usr_name = (isset($_SESSION['usr_name'])) ? $_SESSION['usr_name'] : "";}
if (!isset($_SESSION['usr_subcentrocostos'])) {$_SESSION['usr_subcentrocostos'] = "";}
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  $this->sc_temp_g_subcentro='';

?>

<!-- THE MODAL INIT -->
<?php $usuario_encuesta = $this->get_user_encuesta(); ?>
<?php if (!$usuario_encuesta['ok'] && $this->sc_temp_usr_login != 'admin'): ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">

			</div>
			<div class="modal-body">
				<div class="content-title" >
					<h3 class="title" ><b>T-ONE OUTLET</b></h3>
				</div>

				<img class="image" src="https://res.cloudinary.com/dves1ayow/image/upload/v1712700908/Screenshot_1-removebg-preview_pglw9z.png" alt="Imagen de ejemplo">
				<p class="text-content">
					<span class="highlight">TerApps</span> se esfuerza por ofrecerte las mejores <span class="highlight">ofertas</span> y <span class="highlight">promociones exclusivas</span> de los establecimientos que utilizan <span class="highlight2">T-ONE</span>. <br><br> ¿Deseas recibir ofertas y descuentos especiales de productos directamente en tu WhatsApp?
				</p>

				<div class="content-input" >
					<img class="logoWhatsApp" src="https://res.cloudinary.com/dves1ayow/image/upload/v1712701373/pngwing.com_uoeza7.png" alt="Imagen de ejemplo">
					<div>
					<input id="numero_celular" class="input-phone" type="number" placeholder="Numero de WhatsApp" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" title="Por favor, introduzca un número de teléfono válido de 10 dígitos" /> 
					<p class="error" id="error-numero-celular" ></p>
					</div>
				</div>

				<div class="content-btns" >
					<button class="btn-not " id="btn-not" >No Gracias</button>
					<button class="btn-accept" id="btn-accept" >Recibir promociones</button>
				</div>

			</div>

			<p><br> <span style="font-size:13px" class="highlight">¡Gracias por tu opinión!</span></p>

		</div>
	</div>
</div>
<style>
	
	.modal {
		display: block; 
		position: fixed; 
		z-index: 9999; 
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto; 
		background-color: rgba(0, 0, 0, 0.5); 
		text-align: center;
	}

	.modal-content {
		position: absolute; 
		top: 50%; 
		left: 50%;
		transform: translate(-50%, -50%);
		background-color: #fefefe;
		margin: auto;
		padding: 20px;
		border: 1px solid #888;
		width: 80%; 
		max-width: 650px;
	}
	.btn-not{
		padding:10px 20px;
		background-color:transparent;
		color:gray;
		font-size:16;
		border:none;
		outline:none;
		margin-right:10px;
		text-decoration:underline;
		cursor:pointer
	}
	.content-title{
		background-color:#ee4d2d;
		background-color:#365fa4;
		padding:10px;
		border-bottom-left-radius: 10px;
		border-bottom-right-radius: 10px;
		position:absolute;
		top:0px;
		width:30%;
		left:32%
	}
	.btn-accept{
		padding:10px 20px;
		background-color:#365fa4;
		color:white;
		font-size:16;
		border:none;
		outline:none;
		cursor:pointer
	}
	.error{
		display:none;
		text-align:initial;
		color:red;
		margin-top:-5px;
		font-size:13px
	}
	.content-btns{
		padding:20px 0px
	}
	.title {
		font-size:16;
		color:white
	}
	.image {
		width:320px;
		height:auto;
		padding:30px 0px ;
		padding-top: 60px
	}
	.highlight{
		font-weight: 600;
		color:#365fa4
	}
	.highlight2{
		font-weight: bold;
		color:#365fa4
	}
	.logoWhatsApp{
		width:25px;
		height:25px;
		padding:15px 5px
	}
	.content-input{
		display:flex;
		align-items:start;
		justify-content:center;
	}
	.text-content{
		font-size:19px;
		padding-bottom:20px;
		line-height: 1.5;
	}
	.input-phone{
		padding:10px;
		border-width:1px;
		outline:none;
		margin:10px 0px;
		border-color:#365fa4;
	}
	.radio{
		margin-bottom:10px
	}

	
	.close {
		color: #aaa;
		float: right;
		font-size: 17px;
		font-weight: bold;
		border:none;
		position:absolute;
		right:-50px;
		top:-50px;
		padding:15px;
		width: 40px;
		height: 40px;
	}

	.close:hover,
	.close:focus {
		color: black;
		text-decoration: none;
		cursor: pointer;
	}

	@media screen and (max-width: 768px) {
		.modal-content {
			width: 90%;
		}
		.image {
			width:180px;
			height:auto;
			padding:30px 0px ;
			padding-top: 60px
		}
	}

	@media screen and (max-width: 576px) {
		.content-title {
			width: 50%;
			left: 25%;
		}
		.text-content {
			font-size: 16px;
		}
	}
</style>
<?php $usuario_info = $this->get_usuario_info(); ?>
<script>

	document.addEventListener("DOMContentLoaded", function() {

		var inputNumeroCelular = document.getElementById('numero_celular');

		inputNumeroCelular.addEventListener('keypress', function(event) {
			var charCode = event.charCode;
			if (!(charCode >= 48 && charCode <= 57) && 
				!(charCode == 32 || charCode == 40 || charCode == 41 || charCode == 43 || charCode == 45)) { 
				event.preventDefault();
			}
		});

		var modal = document.getElementById('exampleModal');

		var btnNot = document.getElementsByClassName('btn-not')[0];
		btnNot.addEventListener('click', function() {
			var numero_celular = document.getElementById('numero_celular').value;

			const SERVER = "../blank_encuesta_service/index.php";

			fetch(SERVER, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					type: "INSERT",
					usuario: "<?php echo $this->sc_temp_usr_login; ?>",
					empresa: "<?php echo $usuario_info['empresa']; ?>",
					recibe_notificacion: "0",
					numero_celular : numero_celular
				})
			})
				.then(response => response.json())
				.then(data => {
				var modal = document.getElementById('exampleModal');
				modal.style.display = 'none';
			})
				.catch(error => console.error(error));


		});

		var btnAccept = document.getElementsByClassName('btn-accept')[0];
		btnAccept.addEventListener('click', function() {
			var numero_celular = document.getElementById('numero_celular').value;
			if (numero_celular.trim() === '') {
				var inputNumeroCelular = document.getElementById('numero_celular');
				inputNumeroCelular.style.borderColor = 'red';
				
				var errorElement = document.getElementById('error-numero-celular');
				errorElement.style.display = 'block';
				errorElement.textContent = '¡Teléfono Requerido!';
				
				return;
			}

			if (numero_celular.trim().length !== 10) {
				var inputNumeroCelular = document.getElementById('numero_celular');
				inputNumeroCelular.style.borderColor = 'red';
				
				var errorElement = document.getElementById('error-numero-celular');
				errorElement.style.display = 'block';
				errorElement.textContent = '¡Ingrese un numero de teléfono valido!';
				
				return;
			}

			const SERVER = "../blank_encuesta_service/index.php";

			fetch(SERVER, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					type: "INSERT",
					usuario: "<?php echo $this->sc_temp_usr_login; ?>",
					empresa: "<?php echo $usuario_info['empresa']; ?>",
					recibe_notificacion: "1",
					numero_celular : numero_celular
				})
			})
				.then(response => response.json())
				.then(data => {
				var modal = document.getElementById('exampleModal');
				modal.style.display = 'none';
			})
				.catch(error => console.error(error));

		});

	});
</script>
<?php endif; ?>

<!-- THE MODAL END -->

<style>
	.woot-widget-bubble {
		height: 40px !important;
		width: 40px !important;
		bottom: 55px !important;
	}

	.woot-widget-bubble.woot-elements--right {
		right: 0px !important;
	}

	.woot-widget-bubble svg {
		margin: 8px !important;
	}

	#woot-widget-bubble-icon {
		width: 18px !important;
	}

	.woot--close::before, .woot--close::after {
		top: 9px !important;
		left: 20px !important;
	}
</style>

<?php $usuario_info = $this->get_usuario_info(); ?>
<!-- CHATWOOT -->
<?php 
	 
      $nm_select = "SELECT tone_chat FROM erp_principal.settings LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_chat_status = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_chat_status[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_chat_status = false;
          $this->ds_chat_status_erro = $this->Db->ErrorMsg();
      } 
; 
	$response_chat = ($this->ds_chat_status[0][0] == 1) ? true : false;
?>

<?php if($response_chat): ?>
<script>
	(function(d,t) {
		var BASE_URL="https://chatwoot.terapps.net";
		var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
		g.src=BASE_URL+"/packs/js/sdk.js";
		g.defer = true;
		g.async = true;
		s.parentNode.insertBefore(g,s);
		g.onload=function(){
			window.chatwootSDK.run({
				websiteToken: 'qmNszKcmc38rSD3df3Ur1wPX',
				baseUrl: BASE_URL
			})
		}
	})(document,"script");

	window.addEventListener("chatwoot:ready", function () {
		window.$chatwoot.setUser("<?php echo $usuario_info['usuario']; ?>", {
			email: "<?php echo $usuario_info['correo']; ?>",
			name: "<?php echo $usuario_info['nombre'] . " " . $usuario_info['apellido']; ?>",
			company_name: "<?php echo $usuario_info['empresa']; ?>",
		});
		document.querySelector("button.woot-widget-bubble.woot-elements--right").title = "Chat de soporte"
	});
</script>
<?php endif; ?>
<!-- CHATWOOT -->

<!-- LOADER START -->
<style>
	* {
		margin: 0;
	}
	@font-face {
		font-family: 'Quam';
		src: url(<?php echo sc_url_library('prj', 'font-quam', 'Quam-font-family/Quam-Black.otf'); ?>);   
	}
	.parent {
		background-color: white; 
		width: 100%;
		height: 100vh;
		display: flex;
		justify-content: center;
		overflow-x: hidden;
		overflow-y: hidden;
		position: absolute;
		z-index: 99999;
	}
	

	.child {
		align-self: center;
	}
	.logo p span{
		font-family: 'Quam', sans-serif !important;
		font-size: 8em !important;
	}
	.logo p span.c-1 {
		color: #001c53;
		font-weight: bold !important;
	}
	.logo p span.c-2 {
		color: #3097d3;
		font-weight: bold !important;
	}
	.loader,
	.loader:before,
	.loader:after {
		border-radius: 50%;
		width: 2.5em;
		height: 2.5em;
		-webkit-animation-fill-mode: both;
		animation-fill-mode: both;
		-webkit-animation: load7 1.8s infinite ease-in-out;
		animation: load7 1.8s infinite ease-in-out;
	}
	.loader {
		color: #365fa4;
		font-size: 10px;
		margin: 0px auto 80px auto;
		position: relative;
		text-indent: -9999em;
		-webkit-transform: translateZ(0);
		-ms-transform: translateZ(0);
		transform: translateZ(0);
		-webkit-animation-delay: -0.16s;
		animation-delay: -0.16s;
	}
	.loader:before,
	.loader:after {
		content: '';
		position: absolute;
		top: 0;
	}
	.loader:before {
		left: -3.5em;
		-webkit-animation-delay: -0.32s;
		animation-delay: -0.32s;
	}
	.loader:after {
		left: 3.5em;
	}
	.hide1 {
		display: none;
		opacity: 0;
		transition: all 0.8s linear;
	}
	@-webkit-keyframes load7 {
		0%,
		80%,
		100% {
			box-shadow: 0 2.5em 0 -1.3em;
		}
		40% {
			box-shadow: 0 2.5em 0 0;
		}
	}
	@keyframes load7 {
		0%,
		80%,
		100% {
			box-shadow: 0 2.5em 0 -1.3em;
		}
		40% {
			box-shadow: 0 2.5em 0 0;
		}
	}
	@media screen and (min-device-width:320px) and (max-device-width:480px) {
		.logo {
			font-size: .6rem !important;
		}
	}
</style>
<div class="parent" id="loader">
	<style>
		body {
			overflow: hidden;
		}
	</style>
	<div class="child">
		<div class="logo">
			<p>
				<span class="c-1">Ter</span><span class="c-2">App</span><span class="c-1">s</span>
			</p>
		</div>
		<div class="loader">Cargando...</div>
	</div>
</div>
<script>
	document.body.onload = function(){
		var loader = document.getElementById('loader');
		setTimeout(function() {
			loader.classList.add('hide1');
		}, 500);
	}
</script>



<script type="text/javascript" src="../_lib/pnotify.custom.min.js"></script>
<link href="../_lib/pnotify.custom.min.css" media="all" rel="stylesheet" type="text/css" />

<style>
	.badge-info {
		background-color: #659be0 !important;
	}
	.badge1 {
		display: inline-block;
		min-width: 10px;
		padding: 3px 7px;
		font-size: 12px;
		font-weight: 700;
		line-height: 1;
		color: #fff;
		text-align: center;
		white-space: nowrap;
		vertical-align: middle;
		background-color: #777;
		border-radius: 10px;
	}
</style>
<?php

$_SESSION['scriptcase']['treemenu']['contr_erro']='off';


$this->sc_temp_headers = '<a id="salir_full" class="jstree-anchor  scMenuTItem" href="#" onclick="" title="Salir"><i class="jstree-icon jstree-themeicon"></i><i class="fa fa-2x fa-power-off" style="color:white" aria-hidden="true"></i></a>';

$this->sc_temp_moduls='INICIO';
$this->sc_temp_styl ='<i class="fa fa-chevron-down" aria-hidden="true"></i>';

ini_set('session.gc_maxlifetime','7200'); 

 
      $nm_select = "select nomcomercial razon from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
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

if(!empty($this->ds )){
	$this->sc_temp_linea = $this->ds[0][0].", ";
}else{
	$this->sc_temp_linea = "";
}

 
      $nm_select = "select razonsocial from centrocostos where codigoempresa=$this->sc_temp_usr_centrocostos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
;

$this->sc_temp_centro=(!empty($this->dsc[0][0])) ? $this->dsc[0][0].", " : "";


if(!empty ($this->sc_temp_sqlcc)){
	 
      $nm_select = "select nombre from empresa_subcentrocosto where id=$this->sc_temp_usr_subcentrocostos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dssc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssc = false;
          $this->dssc_erro = $this->Db->ErrorMsg();
      } 
;
	$this->sc_temp_g_subcentro=$this->dssc[0][0];
}else{
	 
      $nm_select = "SELECT (select nombre from empresa_subcentrocosto where id=Ccost) FROM empleados WHERE id_t=$this->sc_temp_usr_name"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_centr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centr = false;
          $this->ds_centr_erro = $this->Db->ErrorMsg();
      } 
;
	$this->sc_temp_g_subcentro=$this->ds_centr[0][0];
}

?>
<script type="text/javascript">
	var numPeticionesAnul = 0;

	function notifica_anula(){
		$.ajax({
			type: "POST",
			url: "../notifica_jason/",
			asinc: true,
			dataType: "json",
			cache: false,
			success: function(res){

				numPeticionesAnul = res.peticiones;

				$('#ul-noti li:not(:first)').remove();

				if(numPeticionesAnul != 0){
					$("#notiCount").removeClass("hidden");
					$("#notiCount").removeAttr('data-badge');
					$("#notiCount").attr('data-badge', numPeticionesAnul);

					$(".text-counter").empty();
					$(".text-counter").append(numPeticionesAnul);

					var msgs = res.mensajes;

					$.each(msgs, function (i, item) {
						$("#ul-noti").append('<li><i class="fa fa-exclamation-circle blue"></i> <span>'+item[0].substring(0, 35)+'...</span> (<strong>'+item[1]+'</strong>)</li>');
					});

				} else {
					$("#notiCount").addClass("hidden");

					$(".text-counter").empty();
					$(".text-counter").append(0);
				}

				if (res.estado != 0) {

					PNotify.desktop.permission();
					(new PNotify({
						title: 'Solicitud de Autorización',
						text: res.titulo,
						desktop: {
							desktop: true,
							icon: '../_lib/logoone128.png'
						}
					}))
				}
			}
		});
	}
	notifica_anula();
	interdev = setInterval("notifica_anula()", 30000);

</script>

<?php

$json_accesos_directos = $this->get_accesos_directos();

?>


<script>

	$(document).ready(function(){

		const accesos_directos = <?php echo $json_accesos_directos; ?>;

		const uniqueAD = [];
		const unique = accesos_directos.filter(element => {
			const isDuplicate = uniqueAD.includes(element.link);
			if (!isDuplicate) {
				uniqueAD.push(element.link);
				return true;
			}
			return false;
		});

		let items = '';
		unique.forEach(acceso => {
			let parametros = "openDirect('"+acceso.id+"', '"+acceso.titulo+"', '"+acceso.link+"')";
			items = '<li onclick="'+parametros+'">' + acceso.titulo + '</li>';
			$("#items").append($(items));

		});




		$('.app-launcher2').hide();

		$(".button").click(function(event){
			event.stopPropagation();
			$(".app-launcher").toggle();
			$('.app-launcher2').hide();
			$('.app-launcher3').hide();
		});

		$(document).click(function() {
			$('.app-launcher').hide();
		});

		$('.app-launcher').click(function(event){
			event.stopPropagation();
		});

		
		$(".button2").click(function(event){
			event.stopPropagation();
			$(".app-launcher2").toggle();
			$('.app-launcher').hide();
			$('.app-launcher3').hide();
		});

		$(document).click(function() {
			$('.app-launcher2').hide();
		});

		$('.app-launcher2').click(function(event){
			event.stopPropagation();
		});
		

		
		$(".button3").click(function(event) {
			event.stopPropagation();
			$('.app-launcher3').toggle();
			$('.app-launcher2').hide();
			$('.app-launcher').hide();

		});

		$(document).click(function() {
			$('.app-launcher3').hide();

		});

		$('.app-launcher3').click(function(event){
			event.stopPropagation();
		});




		function valid_mod(){	
			var Modu = '<?php echo $this->sc_temp_module; ?>';
			var Modu1= Modu.split(";");
			Modu1.forEach(function(num){
				$("#mod"+num).removeClass('hide'); 
			});
			$('.hide').remove(); 
		}

		function redir(num){
			swal({
				title: "¿Va a salir del modulo actual?",
				text: "Por favor guarde su trabajo antes de salir, porque se le puede perder.",
				type: "warning",
				showCancelButton: true,
				confirmButtonClass: "btn-danger",
				confirmButtonText: "OK"
			}).then(function () {
				window.parent.location.href='../treemenu/index.php?dat='+num;
			});

		}

		valid_mod();

	});

	function openDirect (id, titulo, link) {
		let tabs = document.getElementById('links_abas');
		tabs.style.removeProperty('display');

		let tabsHabilitar = document.getElementById('id_links_abas');
		tabsHabilitar.style.removeProperty('display');


		let url = "../"+link+"/"+link+".php";
		javascript:window.parent.createIframe("ds_"+id, titulo, titulo, "", "", url, "");
		document.querySelector(".app-launcher3").style.display="none";
	}


</script>



<?php
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_subcentrocostos)) {$_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
if (isset($this->sc_temp_usr_name)) {$_SESSION['usr_name'] = $this->sc_temp_usr_name;}
if (isset($this->sc_temp_g_subcentro)) {$_SESSION['g_subcentro'] = $this->sc_temp_g_subcentro;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_headers)) {$_SESSION['headers'] = $this->sc_temp_headers;}
if (isset($this->sc_temp_moduls)) {$_SESSION['moduls'] = $this->sc_temp_moduls;}
if (isset($this->sc_temp_styl)) {$_SESSION['styl'] = $this->sc_temp_styl;}
if (isset($this->sc_temp_linea)) {$_SESSION['linea'] = $this->sc_temp_linea;}
if (isset($this->sc_temp_centro)) {$_SESSION['centro'] = $this->sc_temp_centro;}
if (isset($this->sc_temp_sqlcc)) {$_SESSION['sqlcc'] = $this->sc_temp_sqlcc;}
if (isset($this->sc_temp_module)) {$_SESSION['module'] = $this->sc_temp_module;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
$this->NM_gera_log_insert("Scriptcase", "access");
if ((isset($nmgp_outra_jan) && $nmgp_outra_jan == "true") || (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'treemenu'))
{
    $_SESSION['sc_session'][1]['treemenu']['sc_outra_jan'] = true;
     unset($_SESSION['scriptcase']['sc_outra_jan']);
    $_SESSION['scriptcase']['sc_saida_treemenu'] = "javascript:window.close()";
}

/* Menu configuration variables */
$treemenu_menuData['iframe'] = TRUE;

$treemenu_menuData['height'] = '100%';
if (!isset($_SESSION['scriptcase']['sc_apl_seg']))
{
    $_SESSION['scriptcase']['sc_apl_seg'] = array();
}
$sc_teste_seg = file($path_apls . $this->tab_grupo[0] . SC_dir_app_name("Menu_modulos_v4") . "/Menu_modulos_v4_ini.txt");
if ((!isset($sc_teste_seg[3]) || trim($sc_teste_seg[3]) == "NAO") || (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N")) 
{
    if (!isset($_SESSION['scriptcase']['sc_apl_seg']['Menu_modulos_v4']))
    {
        $_SESSION['scriptcase']['sc_apl_seg']['Menu_modulos_v4'] = "on";
    }
}
if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
{ 
    $_SESSION['scriptcase']['sc_apl_seg']['Menu_modulos_v4'] = "on";
} 
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['moduls'])) {$_SESSION['moduls'] = "";}
if (!isset($this->sc_temp_moduls)) {$this->sc_temp_moduls = (isset($_SESSION['moduls'])) ? $_SESSION['moduls'] : "";}
if (!isset($_SESSION['module'])) {$_SESSION['module'] = "";}
if (!isset($this->sc_temp_module)) {$this->sc_temp_module = (isset($_SESSION['module'])) ? $_SESSION['module'] : "";}
if (!isset($_SESSION['db'])) {$_SESSION['db'] = "";}
if (!isset($this->sc_temp_db)) {$this->sc_temp_db = (isset($_SESSION['db'])) ? $_SESSION['db'] : "";}
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
if (!isset($_SESSION['razon_empresa'])) {$_SESSION['razon_empresa'] = "";}
if (!isset($this->sc_temp_razon_empresa)) {$this->sc_temp_razon_empresa = (isset($_SESSION['razon_empresa'])) ? $_SESSION['razon_empresa'] : "";}
if (!isset($_SESSION['new_mod_emp'])) {$_SESSION['new_mod_emp'] = "";}
if (!isset($this->sc_temp_new_mod_emp)) {$this->sc_temp_new_mod_emp = (isset($_SESSION['new_mod_emp'])) ? $_SESSION['new_mod_emp'] : "";}
if (!isset($_SESSION['modulo'])) {$_SESSION['modulo'] = "";}
if (!isset($this->sc_temp_modulo)) {$this->sc_temp_modulo = (isset($_SESSION['modulo'])) ? $_SESSION['modulo'] : "";}
if (!isset($_SESSION['general_sala'])) {$_SESSION['general_sala'] = "";}
if (!isset($this->sc_temp_general_sala)) {$this->sc_temp_general_sala = (isset($_SESSION['general_sala'])) ? $_SESSION['general_sala'] : "";}
if (!isset($_SESSION['info_socket'])) {$_SESSION['info_socket'] = "";}
if (!isset($this->sc_temp_info_socket)) {$this->sc_temp_info_socket = (isset($_SESSION['info_socket'])) ? $_SESSION['info_socket'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  ?>
<!-- START T-POPUP -->

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<?php 


?>

<!-- END T-POPUP -->
<?php

$_SESSION['scriptcase']['treemenu']['contr_erro']='off';
$moduloexpres= strpos($this->sc_temp_new_mod_emp,'9');
if($moduloexpres === false){
	$bandera_cont=0;
}else{
	$bandera_cont=1;
}


 
      $nm_select = "select razonsocial from centrocostos where codigoempresa = $this->sc_temp_usr_centrocostos"; 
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

$this->sc_temp_razon_empresa = $this->ds[0][0];

 
      $nm_select = "SELECT Cargo FROM empleados WHERE id_t = (SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cargo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cargo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cargo = false;
          $this->ds_cargo_erro = $this->Db->ErrorMsg();
      } 
;

$cargo = (!empty($this->ds_cargo )) ? $this->ds_cargo[0][0] : null;

$str_id = $this->sc_temp_nit_emp.$this->sc_temp_usr_empresa;
$general_sala = $this->sc_temp_nit_emp."?".$this->sc_temp_usr_empresa."?";

$info_socket = json_encode(
	array(
		"matriz"	=> $this->sc_temp_nit_emp, 
		"linea"		=> $this->sc_temp_usr_empresa, 
		"cc"		=> $this->sc_temp_usr_centrocostos, 
		"user"		=> $this->sc_temp_usr_login, 
		"cargo"		=> $cargo, 
		"db"		=> $this->sc_temp_db 
	)
);

 if (isset($info_socket)) {$this->sc_temp_info_socket = $info_socket;}
;
 if (isset($general_sala)) {$this->sc_temp_general_sala = $general_sala;}
;

$this->sc_verify_logged();

unset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]);
if (!isset($_SESSION['scriptcase']['sc_def_menu']))
{
    $_SESSION['scriptcase']['sc_def_menu'] = array();
}
if (!isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"] = array();
}
$modulo = $_GET['dat'];
 if (isset($modulo)) {$this->sc_temp_modulo = $modulo;}
;
$dat_mod = explode(";", $this->sc_temp_module);
$esp = " ";	
if(empty($modulo)){
	if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['label']          = " Inicio";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['link']           = "treemenu";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon']           = "sys__NM__ico__NM__home1.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']         = "_parent";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['name']           = "treemenu";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color_disabled']= "";
    $Temp_url = "treemenu";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['sc_init'] = $this->Gera_sc_init('treemenu');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('treemenu');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['label']          = " Utilidades";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon']           = "sys__NM__ico__NM__tools_icon.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['label']          = " Documentos Electrónicos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['link']           = "blank_reporte_dian";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['name']           = "blank_reporte_dian";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color_disabled']= "";
    $Temp_url = "blank_reporte_dian";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['sc_init'] = $this->Gera_sc_init('blank_reporte_dian');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_reporte_dian');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['label']          = " Anulación de documentos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['link']           = "tabs_anulacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['name']           = "tabs_anulacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color_disabled']= "";
    $Temp_url = "tabs_anulacion";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['sc_init'] = $this->Gera_sc_init('tabs_anulacion');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_anulacion');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['label']          = " Autorización de cupos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['link']           = "tabs_autorizaciones";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['name']           = "tabs_autorizaciones";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color_disabled']= "";
    $Temp_url = "tabs_autorizaciones";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['sc_init'] = $this->Gera_sc_init('tabs_autorizaciones');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_autorizaciones');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['label']          = " Subir archivos planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['link']           = "control_arch_planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['name']           = "control_arch_planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color_disabled']= "";
    $Temp_url = "control_arch_planos";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['sc_init'] = $this->Gera_sc_init('control_arch_planos');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('control_arch_planos');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['label']          = " Calendario citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['link']           = "tabs_cal_programar_citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['name']           = "tabs_cal_programar_citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color_disabled']= "";
    $Temp_url = "tabs_cal_programar_citas";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['sc_init'] = $this->Gera_sc_init('tabs_cal_programar_citas');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_cal_programar_citas');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['label']          = " Reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['link']           = "blank_tabs_reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['name']           = "blank_tabs_reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color_disabled']= "";
    $Temp_url = "blank_tabs_reportes";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['sc_init'] = $this->Gera_sc_init('blank_tabs_reportes');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_tabs_reportes');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['label']          = " Agenda";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['link']           = "calendar_calendar";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['name']           = "calendar_calendar";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color_disabled']= "";
    $Temp_url = "calendar_calendar";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['sc_init'] = $this->Gera_sc_init('calendar_calendar');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('calendar_calendar');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['label']          = " Terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['link']           = "grid_terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['name']           = "grid_terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color_disabled']= "";
    $Temp_url = "grid_terceros";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['sc_init'] = $this->Gera_sc_init('grid_terceros');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_terceros');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['url'] = $Temp_url;
}
if($bandera_cont==0){
		if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['label']          = " Resolución factura / Impuestos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['link']           = "tabs_contabilidad_express";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['name']           = "tabs_contabilidad_express";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color_disabled']= "";
    $Temp_url = "tabs_contabilidad_express";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['sc_init'] = $this->Gera_sc_init('tabs_contabilidad_express');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_contabilidad_express');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['url'] = $Temp_url;
}
}

	if ($this->tiene_WS()) {
		if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['label']          = " Mis domicilios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['link']           = "tabs_domiciliarios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['name']           = "tabs_domiciliarios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color_disabled']= "";
    $Temp_url = "tabs_domiciliarios";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['sc_init'] = $this->Gera_sc_init('tabs_domiciliarios');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_domiciliarios');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['url'] = $Temp_url;
}
}
	if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['label']          = " Licencia";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['link']           = "blank_acerca_de_contrato";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['name']           = "blank_acerca_de_contrato";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color_disabled']= "";
    $Temp_url = "blank_acerca_de_contrato";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['sc_init'] = $this->Gera_sc_init('blank_acerca_de_contrato');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_acerca_de_contrato');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['label']          = " Configuracion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon']           = "sys__NM__ico__NM__config.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['label']          = " Empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['link']           = "form_empresa_matriz_NEW";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['name']           = "form_empresa_matriz_NEW";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color_disabled']= "";
    $Temp_url = "form_empresa_matriz_NEW";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['sc_init'] = $this->Gera_sc_init('form_empresa_matriz_NEW');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_empresa_matriz_NEW');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['label']          = " Línea de negocios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['link']           = "grid_empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['name']           = "grid_empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color_disabled']= "";
    $Temp_url = "grid_empresa";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['sc_init'] = $this->Gera_sc_init('grid_empresa');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_empresa');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['label']          = " Sedes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['link']           = "grid_centrocostos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['name']           = "grid_centrocostos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color_disabled']= "";
    $Temp_url = "grid_centrocostos";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['sc_init'] = $this->Gera_sc_init('grid_centrocostos');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_centrocostos');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['label']          = " Facturación electrónica";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['link']           = "form_config_facturacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['name']           = "form_config_facturacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color_disabled']= "";
    $Temp_url = "form_config_facturacion";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['sc_init'] = $this->Gera_sc_init('form_config_facturacion');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_config_facturacion');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['label']          = " Cuenta de correo";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['link']           = "tabs_config_envio_auto_emails";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['name']           = "tabs_config_envio_auto_emails";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color_disabled']= "";
    $Temp_url = "tabs_config_envio_auto_emails";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['sc_init'] = $this->Gera_sc_init('tabs_config_envio_auto_emails');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_config_envio_auto_emails');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['label']          = " Zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['link']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['name']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_disabled']= "";
    $Temp_url = "form_sede_zonas";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['sc_init'] = $this->Gera_sc_init('form_sede_zonas');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_sede_zonas');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['url'] = $Temp_url;
}
if($this->tiene_WS()){
		if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['label']          = " Webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['link']           = "grid_config_webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['name']           = "grid_config_webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color_disabled']= "";
    $Temp_url = "grid_config_webservices";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['sc_init'] = $this->Gera_sc_init('grid_config_webservices');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_config_webservices');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['url'] = $Temp_url;
}
}
	if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['label']          = " Zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['link']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['name']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_disabled']= "";
    $Temp_url = "form_sede_zonas";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['sc_init'] = $this->Gera_sc_init('form_sede_zonas');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_sede_zonas');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['label']          = "" . $this->Nm_lang['lang_menu_security'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon']           = "sys__NM__ico__NM__candado2.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['label']          = "" . $this->Nm_lang['lang_list_users'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['link']           = "app_grid_sec_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['name']           = "app_grid_sec_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color_disabled']= "";
    $Temp_url = "app_grid_sec_users";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['sc_init'] = $this->Gera_sc_init('app_grid_sec_users');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_grid_sec_users');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['label']          = "" . $this->Nm_lang['lang_list_groups'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['link']           = "app_grid_sec_groups";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['name']           = "app_grid_sec_groups";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color_disabled']= "";
    $Temp_url = "app_grid_sec_groups";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['sc_init'] = $this->Gera_sc_init('app_grid_sec_groups');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_grid_sec_groups');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['label']          = "" . $this->Nm_lang['lang_list_apps_x_groups'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['link']           = "app_search_sec_groups_full";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['name']           = "app_search_sec_groups_full";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color_disabled']= "";
    $Temp_url = "app_search_sec_groups_full";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['sc_init'] = $this->Gera_sc_init('app_search_sec_groups_full');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_search_sec_groups_full');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['label']          = "" . $this->Nm_lang['lang_logged_users'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['link']           = "app_logged_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['name']           = "app_logged_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color_disabled']= "";
    $Temp_url = "app_logged_users";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['sc_init'] = $this->Gera_sc_init('app_logged_users');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_logged_users');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['label']          = "" . $this->Nm_lang['lang_change_pswd'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['link']           = "app_change_pswd";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['name']           = "app_change_pswd";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color_disabled']= "";
    $Temp_url = "app_change_pswd";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['sc_init'] = $this->Gera_sc_init('app_change_pswd');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_change_pswd');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['url'] = $Temp_url;
}
}else{

	 
      $nm_select = "SELECT descripcion FROM menu_cards WHERE modulo_id = ".$modulo; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_menu_card = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_menu_card[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_menu_card = false;
          $this->ds_menu_card_erro = $this->Db->ErrorMsg();
      } 
;


	$modulo_header = $this->ds_menu_card[0][0];

	foreach($dat_mod as $arr_mod){
		if($arr_mod == $modulo ){

			if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['label']          = " Inicio";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['link']           = "treemenu";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon']           = "sys__NM__ico__NM__home1.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']         = "_parent";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['name']           = "treemenu";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['icon_color_disabled']= "";
    $Temp_url = "treemenu";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['sc_init'] = $this->Gera_sc_init('treemenu');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('treemenu');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_900"]['url'] = $Temp_url;
}
$nm_select = "SELECT id, descripcion, link, id_ord, id_sup, icono, COALESCE((SELECT priv_access FROM sec_groups_apps 
		   WHERE app_name = link  AND group_id IN (SELECT group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login')),'N') FROM 
		   menu_dinamico WHERE id_sup=".$modulo; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_data = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->my_data[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_data = false;
          $this->my_data_erro = $this->Db->ErrorMsg();
      } 
;

			if ($this->my_data  === false){
				echo "Access error. Message=". $this->my_data_erro  ;
			}elseif (empty($this->my_data )){
				echo "Select command didn't return data";
			}else{  
				foreach($this->my_data  as $arr_menu){

					if($arr_menu[3] == 0){

						$id_item = 'item_'.$arr_menu[0];
						$id_parent ='';

					}else{

						$id_item = 'item_'.$arr_menu[0];
						$id_parent = 'item_'.$arr_menu[3];
					}
					if(($arr_menu[6] == 'N') and ($arr_menu[2] != null) and ($arr_menu[2] != ' ')){
						$er = '';
					}else{
						if($arr_menu[2] == null or $arr_menu[2] == ' '){
							 
      $nm_select = "SELECT count(a.id) FROM menu_dinamico as a WHERE a.id_sup=$modulo and a.id_ord=$arr_menu[0] 
							and COALESCE((SELECT priv_access FROM sec_groups_apps WHERE app_name = a.link AND group_id IN (SELECT 
							group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login')),'N') = 'Y'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->daoo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->daoo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->daoo = false;
          $this->daoo_erro = $this->Db->ErrorMsg();
      } 
;

							if($this->daoo[0][0] > 0 and  $arr_menu[2] != ' '){
								if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['pai']            = $id_parent;
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['label']          = $esp . $arr_menu[1];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['link']           = $arr_menu[2];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon']           = $arr_menu[5];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['name']           = $arr_menu[2];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_disabled']= "";
    $Temp_url = $arr_menu[2];
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['sc_init'] = $this->Gera_sc_init($arr_menu[2]);
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init($arr_menu[2]);
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['url'] = $Temp_url;
}
}else{
								if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['pai']            = $id_parent;
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['label']          = $esp . $arr_menu[1];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon']           = $arr_menu[5];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['url'] = $Temp_url;
}
}
						}else{
							if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['pai']            = $id_parent;
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['label']          = $esp . $arr_menu[1];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['link']           = $arr_menu[2];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon']           = $arr_menu[5];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['name']           = $arr_menu[2];
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['icon_color_disabled']= "";
    $Temp_url = $arr_menu[2];
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['sc_init'] = $this->Gera_sc_init($arr_menu[2]);
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init($arr_menu[2]);
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"][$id_item]['url'] = $Temp_url;
}
}
					}
				}	
			}

			if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['label']          = " Utilidades";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon']           = "sys__NM__ico__NM__tools_icon.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_901"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['label']          = " Documentos Electrónicos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['link']           = "blank_reporte_dian";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['name']           = "blank_reporte_dian";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['icon_color_disabled']= "";
    $Temp_url = "blank_reporte_dian";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['sc_init'] = $this->Gera_sc_init('blank_reporte_dian');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_reporte_dian');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_902"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['label']          = " Anulación de documentos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['link']           = "tabs_anulacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['name']           = "tabs_anulacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['icon_color_disabled']= "";
    $Temp_url = "tabs_anulacion";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['sc_init'] = $this->Gera_sc_init('tabs_anulacion');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_anulacion');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_922"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['label']          = " Autorización de cupos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['link']           = "tabs_autorizaciones";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['name']           = "tabs_autorizaciones";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['icon_color_disabled']= "";
    $Temp_url = "tabs_autorizaciones";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['sc_init'] = $this->Gera_sc_init('tabs_autorizaciones');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_autorizaciones');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_924"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['label']          = " Subir archivos planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['link']           = "control_arch_planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['name']           = "control_arch_planos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['icon_color_disabled']= "";
    $Temp_url = "control_arch_planos";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['sc_init'] = $this->Gera_sc_init('control_arch_planos');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('control_arch_planos');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_923"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['label']          = " Calendario citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['link']           = "tabs_cal_programar_citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['name']           = "tabs_cal_programar_citas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['icon_color_disabled']= "";
    $Temp_url = "tabs_cal_programar_citas";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['sc_init'] = $this->Gera_sc_init('tabs_cal_programar_citas');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_cal_programar_citas');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_931"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['label']          = " Reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['link']           = "blank_tabs_reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['name']           = "blank_tabs_reportes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['icon_color_disabled']= "";
    $Temp_url = "blank_tabs_reportes";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['sc_init'] = $this->Gera_sc_init('blank_tabs_reportes');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_tabs_reportes');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_903"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['label']          = " Agenda";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['link']           = "calendar_calendar";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['name']           = "calendar_calendar";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['icon_color_disabled']= "";
    $Temp_url = "calendar_calendar";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['sc_init'] = $this->Gera_sc_init('calendar_calendar');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('calendar_calendar');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_904"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['label']          = " Terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['link']           = "grid_terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['name']           = "grid_terceros";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['icon_color_disabled']= "";
    $Temp_url = "grid_terceros";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['sc_init'] = $this->Gera_sc_init('grid_terceros');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_terceros');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_905"]['url'] = $Temp_url;
}
if($bandera_cont==0){
				if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['label']          = " Resolución factura / Impuestos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['link']           = "tabs_contabilidad_express";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['name']           = "tabs_contabilidad_express";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['icon_color_disabled']= "";
    $Temp_url = "tabs_contabilidad_express";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['sc_init'] = $this->Gera_sc_init('tabs_contabilidad_express');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_contabilidad_express');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_921"]['url'] = $Temp_url;
}
}
			if ($this->tiene_WS()) {
				if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['label']          = " Mis domicilios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['link']           = "tabs_domiciliarios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['name']           = "tabs_domiciliarios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['icon_color_disabled']= "";
    $Temp_url = "tabs_domiciliarios";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['sc_init'] = $this->Gera_sc_init('tabs_domiciliarios');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_domiciliarios');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_940"]['url'] = $Temp_url;
}
}
			if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['pai']            = "item_901";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['label']          = " Licencia";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['link']           = "blank_acerca_de_contrato";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['name']           = "blank_acerca_de_contrato";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['icon_color_disabled']= "";
    $Temp_url = "blank_acerca_de_contrato";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['sc_init'] = $this->Gera_sc_init('blank_acerca_de_contrato');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('blank_acerca_de_contrato');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_941"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['label']          = " Configuracion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon']           = "sys__NM__ico__NM__config.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_906"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['label']          = " Empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['link']           = "form_empresa_matriz_NEW";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['name']           = "form_empresa_matriz_NEW";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['icon_color_disabled']= "";
    $Temp_url = "form_empresa_matriz_NEW";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['sc_init'] = $this->Gera_sc_init('form_empresa_matriz_NEW');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_empresa_matriz_NEW');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_907"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['label']          = " Línea de negocios";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['link']           = "grid_empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['name']           = "grid_empresa";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['icon_color_disabled']= "";
    $Temp_url = "grid_empresa";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['sc_init'] = $this->Gera_sc_init('grid_empresa');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_empresa');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_908"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['label']          = " Sedes";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['link']           = "grid_centrocostos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['name']           = "grid_centrocostos";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['icon_color_disabled']= "";
    $Temp_url = "grid_centrocostos";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['sc_init'] = $this->Gera_sc_init('grid_centrocostos');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_centrocostos');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_920"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['label']          = " Facturación electrónica";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['link']           = "form_config_facturacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['name']           = "form_config_facturacion";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['icon_color_disabled']= "";
    $Temp_url = "form_config_facturacion";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['sc_init'] = $this->Gera_sc_init('form_config_facturacion');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_config_facturacion');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_925"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['label']          = " Cuenta de correo";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['link']           = "tabs_config_envio_auto_emails";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['name']           = "tabs_config_envio_auto_emails";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['icon_color_disabled']= "";
    $Temp_url = "tabs_config_envio_auto_emails";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['sc_init'] = $this->Gera_sc_init('tabs_config_envio_auto_emails');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('tabs_config_envio_auto_emails');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_918"]['url'] = $Temp_url;
}
if ($this->tiene_WS()) {
				if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['label']          = " Webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['link']           = "grid_config_webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['name']           = "grid_config_webservices";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['icon_color_disabled']= "";
    $Temp_url = "grid_config_webservices";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['sc_init'] = $this->Gera_sc_init('grid_config_webservices');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('grid_config_webservices');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_930"]['url'] = $Temp_url;
}
}
			if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['pai']            = "item_906";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['label']          = " Zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['link']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['name']           = "form_sede_zonas";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['icon_color_disabled']= "";
    $Temp_url = "form_sede_zonas";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['sc_init'] = $this->Gera_sc_init('form_sede_zonas');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('form_sede_zonas');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_919"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['pai']            = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['label']          = "" . $this->Nm_lang['lang_menu_security'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['link']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon']           = "sys__NM__ico__NM__candado2.png";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['name']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['icon_color_disabled']= "";
    $Temp_url = "";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['sc_init'] = $this->Gera_sc_init('');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_909"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['label']          = "" . $this->Nm_lang['lang_list_users'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['link']           = "app_grid_sec_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['name']           = "app_grid_sec_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['icon_color_disabled']= "";
    $Temp_url = "app_grid_sec_users";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['sc_init'] = $this->Gera_sc_init('app_grid_sec_users');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_grid_sec_users');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_910"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['label']          = "" . $this->Nm_lang['lang_list_groups'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['link']           = "app_grid_sec_groups";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['name']           = "app_grid_sec_groups";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['icon_color_disabled']= "";
    $Temp_url = "app_grid_sec_groups";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['sc_init'] = $this->Gera_sc_init('app_grid_sec_groups');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_grid_sec_groups');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_912"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['label']          = "" . $this->Nm_lang['lang_list_apps_x_groups'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['link']           = "app_search_sec_groups_full";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['name']           = "app_search_sec_groups_full";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['icon_color_disabled']= "";
    $Temp_url = "app_search_sec_groups_full";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['sc_init'] = $this->Gera_sc_init('app_search_sec_groups_full');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_search_sec_groups_full');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_913"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['label']          = "" . $this->Nm_lang['lang_logged_users'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['link']           = "app_logged_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['name']           = "app_logged_users";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['icon_color_disabled']= "";
    $Temp_url = "app_logged_users";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['sc_init'] = $this->Gera_sc_init('app_logged_users');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_logged_users');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_915"]['url'] = $Temp_url;
}
if (isset($_SESSION['scriptcase']['sc_def_menu']["treemenu"]))
{
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]                   = array();
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['pai']            = "item_909";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['label']          = "" . $this->Nm_lang['lang_change_pswd'] . "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['link']           = "app_change_pswd";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['parm']           = "nm_run_menu*scin1*scout";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['hint']           = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']         = "_self";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['name']           = "app_change_pswd";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['display']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['display_position']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_fa']         = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color']      = "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color_hover']= "";
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['icon_color_disabled']= "";
    $Temp_url = "app_change_pswd";
    if ('http://' == substr($Temp_url, 0, 7) || 'https://' == substr($Temp_url, 0, 8) || '../' == substr($Temp_url, 0, 3) || '/' == substr($Temp_url, 0, 1))
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['lnk_url'] = true;
    }
    else
    {
        $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['lnk_url'] = false;
        if (!empty($Temp_url))
        {
            $Temp_url = SC_dir_app_name($Temp_url) . "/";
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_blank')
            {
                $Temp_url .= "?nmgp_outra_jan=true&nm_apl_menu=" . "treemenu";
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_self')
            {
                $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['sc_init'] = $this->Gera_sc_init('app_change_pswd');
                $Temp_url .= "?nm_run_menu=1&nm_apl_menu=" . "treemenu" . "&script_case_init=" . $this->Gera_sc_init('app_change_pswd');
            }
            if (strtolower($_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['target']) == '_parent')
            {
                $Temp_url .= "?nm_run_menu=1&script_case_init=" . $_SESSION['sc_session'][1]["treemenu"]['init'];
            }
        }
    }
    $_SESSION['scriptcase']['sc_def_menu']["treemenu"]["item_916"]['url'] = $Temp_url;
}
}
	}
}


?>


<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">

<style>
	.scMenuTHeaderFont {
		color: #ffffff !important;
	}

	i.jstree-icon.jstree-themeicon{
		background-size: 24px 24px !important;
	}

	*:not(i){

		font-family: 'Inter', sans-serif !important;
		-webkit-user-select: none;
		-moz-user-select: none;
		-khtml-user-select: none;
		-ms-user-select:none;
		-webkit-user-grag: none !important;
		-moz-user-grag: none !important;
		-khtml-user-grag: none !important;
		-ms-user-grag:none !important;
	}

	#css3menut {
		width: 290px !important;
	}


	li[role=treeitem]{
		background: #34495E !important;
		box-shadow: inset 0 0 2px gray;
	}

	.jstree-container-ul jstree-no-dots jstree-wholerow-ul{
		width:215px;
	}
	
	.scMenuTHeader {			
		background-color: #254377 !important; 
	}
	
	.scMenuTTable{
		background: #365fa4 !important; 
	}
	.jstree-wholerow-ul .jstree-wholerow{
		background-color: #365fa4 !important; 
	}
	
	li[role=treeitem] li[role=treeitem] > .jstree-wholerow {
		background: #5c93ef !important;
	}
	
	li[role=treeitem]  .jstree-anchor, li[role=treeitem]  .scMenuTItem, li[role=treeitem] .scMenuTItems{
		color: white !important;
		font-size: 15px;
	}
	
	.ui-layout-resizer {
		background: #365fa4;
	}
	.ui-layout-toggler {
		background: #254377;
	}

	.jstree-children .jstree-wholerow-hovered {
		background-color: #254377 !important;
		border-left: 4px solid #FFF; 
	}
	li.jstree-node ul.jstree-children li.jstree-node div:hover { 
		border-bottom: 1px solid rgb(213, 164, 58);
	}
	.scMenuTSubItems {
		font-weight: normal !important;
		padding: 0px 10px 0px 10px;
		color:#333 !important;
	}

	.jstree-default .jstree-anchor{
		padding:11px;
	}

	

	.jstree-default .jstree-wholerow {
		height:30px !important;
		padding:23px;
	}

	.jstree-default > .jstree-no-dots .jstree-open > .jstree-ocl{
		margin-top: 11.8px;
	}
	.jstree-default > .jstree-no-dots .jstree-closed > .jstree-ocl{
		margin-top: 11.8px;
	}

	.ui-layout-pane-north{
		top: 67px !important;
		height: auto !important;
		position: static !important;
	}	

	.ui-layout-pane-center{
		overflow: hidden !important;
		top: 67px !important;
		height: auto !important;
	}

	.ui-layout-pane-west{
		top: 67px !important;
		height: auto !important;
	}

	.ui-layout-resizer-north{
		top: 67px !important;
	}

	.ui-layout-resizer-west{
		top: 67px !important;
	}

	.ui-layout-container{
		height: 100% !important;
		width: 100% !important;
	}

	div.scTabLine{
		width: 100% !important;
	}

	@media screen and (min-device-width:320px) and (max-device-width:480px) {
		#lin1_col1 {
			font-size: 0.8em !important;
		}
		#lin2_col1 {
			display:none;
		}
	}

	.jstree-wholerow {
		background-color: #fff !important;
	}
	li[role=*"treeitem"] .jstree-wholerow:hover{
		background-color: black !important;
	}
	
	.chat-button {
		position: fixed;
		bottom: 20px;
		right: 20px;
		background-color: #2F855A;
		color: white;
		border: none;
		border-radius: 50%;
		width: 50px;
		height: 50px;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
		cursor: pointer;
		display: flex;
		justify-content: center;
		align-items: center;
		font-size: 24px;
		z-index: 999;
	}

	.chat-button:hover {
		background-color: #276749;
	}

</style>


<!-- START: WACHAPP BUTTON -->
<style>
	.chat-button {
		position: fixed;
		bottom: 55px;
		right: 0px;
		background-color: #2F855A;
		color: white;
		border: none;
		border-radius: 50%;
		width: 40px;
		height: 40px;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
		cursor: pointer;
		display: flex;
		justify-content: center;
		align-items: center;
		font-size: 24px;
		z-index: 999;
	}

	.chat-button:hover {
		background-color: #276749;
	}
</style>
<?php
	$userInfo = $this->get_usuario_info();
	$fullnombre = !empty($userInfo['nombre']) ? $userInfo['nombre'] . " " . $userInfo['apellido'] : 'Usuario';
	$mensajeWachapp = "👋 Hola soy *" . $fullnombre . "* de la empresa *" . $userInfo['empresa'] . "*, necesito soporte de T-ONE.";


?>
<button class="chat-button" title="Chat de soporte"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" aria-hidden="true" focusable="false" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></button>
<script>
	document.querySelector('.chat-button').addEventListener('click', function() {
		var url = 'https://api.whatsapp.com/send?phone=573246738616&text=' + '<?php echo $mensajeWachapp; ?>';
		console.log(url);
		window.open(url, '_blank');
		
	});
</script>
<!-- END: WACHAPP BUTTON -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>

<script>
	$(document).ready(function () {

		document.querySelector("a#salir_full.jstree-anchor.scMenuTItem").onclick = function () {
			Swal.fire({
				title: '¿Está seguro de cerrar la sesión?',				  
				type: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Si, salir',
				cancelButtonText: 'Cancelar'
			}).then((result) => {
				if (result.value) {
					<?php
					$this->eliminar_bloqueados($this->sc_temp_usr_login);
					?>
					window.parent.location.href='../app_Login/';
				}
			});
		};

		document.querySelector("#j1_1 a.scMenuTItem").onclick = function () {
			Swal.fire({
				title: '¿Desea salir del modulo actual?',
				text: 'Guarde su trabajo antes de salir, puede perder los procesos no guardados.',
				type: 'info',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Si, salir del modulo',
				cancelButtonText: 'Cancelar'
			}).then((result) => {
				if (result.value) {
					window.parent.location.href='../treemenu/';
				}
			});
		};

	}); 
</script>

<script>
	<?php
		$count_rechazadas = $this->get_documentos_rechazados()
	?>
	
	<?php if($count_rechazadas > 0): ?>
	Swal.fire({
		type: 'error',
		title: '¡Tiene Documentos Electrónicos rechazados!',
		html: 'Total <strong>(<?php echo $count_rechazadas; ?>)</strong> documentos',
		footer: 'Reviselos en el reporte DOCUMENTOS ELECTRÓNICOS',
		toast: true,
		position: 'top-right',
		showConfirmButton: false,
		showCloseButton: true,
		timer: 900000,
	});
	<?php endif; ?>
</script>

<?php

$this->sc_temp_moduls= (!empty($modulo_header)) ? "Modulo $modulo_header" : "INICIO";
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_info_socket)) {$_SESSION['info_socket'] = $this->sc_temp_info_socket;}
if (isset($this->sc_temp_general_sala)) {$_SESSION['general_sala'] = $this->sc_temp_general_sala;}
if (isset($this->sc_temp_modulo)) {$_SESSION['modulo'] = $this->sc_temp_modulo;}
if (isset($this->sc_temp_new_mod_emp)) {$_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
if (isset($this->sc_temp_razon_empresa)) {$_SESSION['razon_empresa'] = $this->sc_temp_razon_empresa;}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_db)) {$_SESSION['db'] = $this->sc_temp_db;}
if (isset($this->sc_temp_module)) {$_SESSION['module'] = $this->sc_temp_module;}
if (isset($this->sc_temp_moduls)) {$_SESSION['moduls'] = $this->sc_temp_moduls;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
if ($this->Db)
{
    $this->Db->Close(); 
}

$sOutputBuffer = ob_get_contents();
ob_end_clean();

/* JS files */
header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 3.2 Final//EN">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?> style="height: 100%">
<head>
 <title><?php echo $_SESSION['emp_matriz'] ?></title>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <?php
 if ($_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
 {
  ?>
   <meta name='viewport' content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' />
  <?php
 }
 ?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <?php 
 if(isset($str_google_fonts) && !empty($str_google_fonts)) 
 { 
     ?> 
     <link rel="stylesheet" type="text/css" href="<?php echo $str_google_fonts ?>" /> 
     <?php 
 } 
 ?> 
 <link rel="stylesheet" type="text/css" href="<?php echo $url_third; ?>/jquery_plugin/vakata-jstree/themes/default/style.min.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_menutab.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_menutab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_menuT.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_menuT<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $Str_btn_css ?>" /> 
 <link rel="stylesheet" href="<?php echo $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']; ?>/third/font-awesome/css/all.min.css" type="text/css" media="screen" />
<script  type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></script>
<script  type="text/javascript" src="<?php echo $url_third; ?>/jquery/js/jquery-ui.js"></script>
<script  type="text/javascript" src="<?php echo $url_third; ?>/jquery_plugin/vakata-jstree/jstree.min.js"></script>
<script  type="text/javascript" src="<?php echo $url_third; ?>/jquery_plugin/layout/jquery.layout.js"></script>
<script  type="text/javascript" src="<?php echo $url_third; ?>/jquery_plugin/contextmenu/jquery.contextmenu.js"></script>
 <link rel="stylesheet" type="text/css" href="<?php echo $url_third; ?>/jquery_plugin/contextmenu/contextmenu.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_contextmenu.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_contextmenu<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']; ?>/third/sweetalert/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="<?php echo $_SESSION['scriptcase']['treemenu']['glo_nm_path_prod']; ?>/third/sweetalert/polyfill.min.js"></script>
<link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->str_schema_all ?>_sweetalert.css" />
<script type="text/javascript" src="treemenu_message.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
<script type="text/javascript">
$(function() {
<?php
if (count($this->nm_mens_alert)) {
   if (isset($this->Ini->nm_mens_alert) && !empty($this->Ini->nm_mens_alert))
   {
       if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
       {
           $this->nm_mens_alert   = array_merge($this->Ini->nm_mens_alert, $this->nm_mens_alert);
           $this->nm_params_alert = array_merge($this->Ini->nm_params_alert, $this->nm_params_alert);
       }
       else
       {
           $this->nm_mens_alert   = $this->Ini->nm_mens_alert;
           $this->nm_params_alert = $this->Ini->nm_params_alert;
       }
   }
   if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
   {
       foreach ($this->nm_mens_alert as $i_alert => $mensagem)
       {
           $alertParams = array();
           if (isset($this->nm_params_alert[$i_alert]))
           {
               foreach ($this->nm_params_alert[$i_alert] as $paramName => $paramValue)
               {
                   if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
                   {
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
                   elseif ('background' == $paramName)
                   {
                       $image_param = $paramValue;
                       preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $paramValue, $matches, PREG_PATTERN_ORDER);
                       if (isset($matches[3])) {
                           foreach ($matches[3] as $match) {
                               if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                                   $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                               }
                           }
                       }
                       $paramValue = $image_param;
                       $alertParams[$paramName] = NM_charset_to_utf8($paramValue);
                   }
               }
           }
           $jsonParams = json_encode($alertParams);
?>
       scJs_alert('<?php echo $mensagem ?>', <?php echo $jsonParams ?>);
<?php
       }
   }
}
?>
});
</script>
<style>
   .scTabText {
   }</style>
<script type="text/javascript">
var is_menu_vertical = false;
 function sc_session_redir(url_redir)
 {
     if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
     {
         window.parent.sc_session_redir(url_redir);
     }
     else
     {
         if (window.opener && typeof window.opener.sc_session_redir === 'function')
         {
             window.close();
             window.opener.sc_session_redir(url_redir);
         }
         else
         {
             window.location = url_redir;
         }
     }
 }
</script>
</head>
<body style="height: 100%" scroll="no" class='scMenuTPage'>
<?php
$str_bmenu = nmButtonOutput($this->arr_buttons, "bmenu", "showMenu();", "showMenu();", "bmenu", "", "" . $this->Nm_lang['lang_btns_menu'] . "", "position:absolute; top:4px; left:2px;z-index:9999;", "absmiddle", "", "0px", $this->path_botoes, "", "" . $this->Nm_lang['lang_btns_menu_hint'] . "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
if($_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
{
    $menu_mobile_hide          = $mobile_menu_mobile_hide;
    $menu_mobile_inicial_state = $mobile_menu_mobile_inicial_state;
    $menu_mobile_hide_onclick  = $mobile_menu_mobile_hide_onclick;
    $menutree_mobile_float     = $mobile_menutree_mobile_float;
    $menu_mobile_hide_icon     = $mobile_menu_mobile_hide_icon;
    $menu_largura              = '250';
}
$str_menu_display = 'false';
$str_menu_display_float = false;
if($menu_mobile_hide == 'S')
{
    if($menu_mobile_inicial_state =='escondido')
    {
            $str_menu_display='true';
            $str_btn_display="show";
    }
    else
    {
            $str_menu_display='false';
            $str_btn_display="hide";
    }
    if($menu_mobile_hide_icon != 'S')
    {
        $str_btn_display="show";
    }
?>
<script>
    $( document ).ready(function() {
        <?php if($_SESSION['scriptcase']['display_mobile'] === true) { ?>
        $('#menu-container').width('250px');
        $('#div_contrl_abas').css('-webkit-overflow-scrolling','touch');
        $('.ui-layout-center').css('-webkit-overflow-scrolling','touch');
        $('#div_contrl_abas').css('overflow','auto');
        $('.ui-layout-center').css('overflow','auto');
        <?php } ?>
        $('#bmenu').<?php echo $str_btn_display; ?>();
        <?php
        if($menu_mobile_hide_icon != 'S')
        {
            ?>
            $('#css3menut').css('margin-top', $('#bmenu').outerHeight());

            <?php
        }
        ?>
        $('#bmenu').css('left', '0px');
        $('#bmenu').css('top', $('.scMenuTHeader').height());
    });
    function showMenu()
    {
      <?php
      if($menu_mobile_hide_icon == 'S')
      {
      ?>
                $('#bmenu').hide();
      <?php
      }
      ?>
            myLayout.toggle('west');
  setTimeout(function(){ scToggleOverflow(); }, 300);
    }
    function HideMenu()
    {
      <?php
      if($menu_mobile_hide_icon == 'S')
      {
      ?>
                $('#bmenu').show();
      <?php
      }
      ?>
            myLayout.toggle('west');
  setTimeout(function(){ scToggleOverflow(); }, 300);
    }
</script>
<?php
echo $str_bmenu;
}
?>
<?php 
        $NM_scr_iframe = (isset($_POST['hid_scr_iframe'])) ? $_POST['hid_scr_iframe'] : "";   
?> 

        <script  type="text/javascript">
                        var myLayout; // a var is required because this page utilizes: myLayout.allowOverflow() method
                        $(document).ready(function () {
                                myLayout = $('body').layout({
                                west__size: 290
                                        ,west__showOverflowOnHover : false
                                        ,west__showOverflowOnHover: false
                                        ,west__initClosed          : <?php echo $str_menu_display; ?>
                                        ,east__showOverflowOnHover: false
                                        ,east__initClosed          : <?php echo $str_menu_display; ?>
                                        ,north__slidable          : false
                                        ,north__resizable         : false
                                        ,north__closable          : false
                                        ,north__spacing_open      : 0
                                        ,north__spacing_closed    : 0
                                        ,south__slidable          : false
                                        ,south__resizable         : false
                                        ,south__closable          : false
                                        ,south__spacing_open      : 0
                                        ,south__spacing_closed    : 0
                                
                                });
                                $('#css3menut').jstree({
                                        
                                        'plugins' : [ 'wholerow']
                                  }).on("select_node.jstree",function(e, data) {
                                      str_link   = '';
                                      str_target = '';
                                      if(data.instance.is_leaf(data.node))
                                      {
                                        str_link   = data.node.a_attr.href;
                                        str_target = data.node.a_attr.target;
                                      }
                                      else
                                      {
                                        data.instance.toggle_node(data.node);
                                        str_link   = $('#' + data.node.id + ' > a > span > a').attr('href');
                                        str_target = $('#' + data.node.id + ' > a > span > a').attr('target');
                                      }

                                      //test link type
                                      if(str_link != '' && str_target != '')
                                      {
                                          if(str_link.substring(0, 11) == 'javascript:')
                                          {
                                            eval(str_link.substring(11));
                                          }
                                          else if(str_link != '#')
                                          {
                                            if(str_target == '_parent')
                                            {
                                                            str_target = '_self';
                                            }
                                            window.open(str_link, str_target);
                                          }
                                      }
                                });
                                $('#css3menut').jstree().close_all();
                         });
                </script>
<script type="text/javascript">
var numl = 0;
var toBeHidden = 0;
function NM_show_menu()
{
   return true;
}
function NM_hide_menu()
{
   return true;
}
</script>

<style type="text/css">

        .ui-layout-pane { /* all 'panes' */
                        border: 0px solid #BBB;
                        padding: 0px;
                        overflow: auto;
        }
        .ui-layout-resizer { /* all 'resizer-bars' */
                        background: #DDD;
        }

        .ui-layout-toggler { /* all 'toggler-buttons' */
                        background: #AAA;
        }
        </style>
<?php

 $nm_var_lab[0] = "";
if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($nm_var_lab[0]))
{
    $nm_var_lab[0] = sc_convert_encoding($nm_var_lab[0], $_SESSION['scriptcase']['charset'], "UTF-8");
}
 $nm_var_hint[0] = "";
if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($nm_var_hint[0]))
{
    $nm_var_hint[0] = sc_convert_encoding($nm_var_hint[0], $_SESSION['scriptcase']['charset'], "UTF-8");
}

$saida_apl = $_SESSION['scriptcase']['sc_saida_treemenu'];
$treemenu_menuData['data'] = array();
$nextLevelToBeWrite = false;
$str_disabled = "N";
$str_link = "#";
$str_icon = "";
$icon_aba = "";
$icon_aba_inactive = "";
$treemenu_menuData['data'][] = array(
    'label'    => "" . $nm_var_lab[0] . "",
    'level'    => "0",
    'link'     => $str_link,
    'hint'     => "" . $nm_var_hint[0] . "",
    'id'       => "item_1",
    'icon'     => $str_icon,
    'icon_aba' => $icon_aba,
    'icon_aba_inactive' => $icon_aba_inactive,
    'target'   => " item-target=\"" . $this->treemenu_target('_self') . "\"",
    'sc_id'    => "item_1",
    'disabled' => $str_disabled,
    'display'  => "text_img",
    'display_position'    => "text_right",
    'icon_fa'  => "fas fa-cog",
    'icon_fa_aba'  => "",
    'icon_fa_aba_inactive'  => "",
    'icon_color'  => "",
    'icon_color_hover'  => "",
    'icon_color_disabled'  => "",
);

if (isset($_SESSION['scriptcase']['sc_def_menu']['treemenu']))
{
    $arr_menu_usu = $this->nm_arr_menu_recursiv($_SESSION['scriptcase']['sc_def_menu']['treemenu']);
    $this->nm_gera_menus($str_menu_usu, $arr_menu_usu, 1, 'treemenu');
    $treemenu_menuData['data'] = $str_menu_usu;
}
if (is_file("treemenu_help.txt"))
{
    $Arq_WebHelp = file("treemenu_help.txt"); 
    if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
    {
        $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
        $Tmp = explode(";", $Arq_WebHelp[0]); 
        foreach ($Tmp as $Cada_help)
        {
            $Tmp1 = explode(":", $Cada_help); 
            if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "menu" && is_file($str_root . $path_help . $Tmp1[1]))
            {
                $str_disabled = "N";
                $str_link = "" . $path_help . $Tmp1[1] . "";
                $str_icon = "";
                $icon_aba = "";
                $icon_aba_inactive = "";
                $treemenu_menuData['data'][] = array(
                    'label'    => "" . $this->Nm_lang['lang_btns_help_hint'] . "",
                    'level'    => "0",
                    'link'     => $str_link,
                    'hint'     => "" . $this->Nm_lang['lang_btns_help_hint'] . "",
                    'id'       => "item_Help",
                    'icon'     => $str_icon,
                    'icon_aba' => $icon_aba,
                    'icon_aba_inactive' => $icon_aba_inactive,
                    'target'   => "" . $this->treemenu_target('_blank') . "",
                    'sc_id'    => "item_Help",
                    'disabled' => $str_disabled,
                    'display'  => "text",
                    'display_position'    => "",
                    'icon_fa'  => "",
                    'icon_fa_aba'  => "",
                    'icon_fa_aba_inactive'  => "",
                    'icon_color'  => "",
                    'icon_color_hover'  => "",
                    'icon_color_disabled'  => "",
                );
            }
        }
    }
}

if (isset($_SESSION['scriptcase']['sc_menu_del']['treemenu']) && !empty($_SESSION['scriptcase']['sc_menu_del']['treemenu']))
{
    $nivel = 0;
    $exclui_menu = false;
    foreach ($treemenu_menuData['data'] as $i_menu => $cada_menu)
    {
       if (in_array($cada_menu['id'], $_SESSION['scriptcase']['sc_menu_del']['treemenu']))
       {
          $nivel = $cada_menu['level'];
          $exclui_menu = true;
          unset($treemenu_menuData['data'][$i_menu]);
       }
       elseif ( empty($cada_menu) || ($exclui_menu && $nivel < $cada_menu['level']))
       {
          unset($treemenu_menuData['data'][$i_menu]);
       }
       else
       {
          $exclui_menu = false;
       }
    }
    $Temp_menu = array();
    foreach ($treemenu_menuData['data'] as $i_menu => $cada_menu)
    {
        $Temp_menu[] = $cada_menu;
    }
    $treemenu_menuData['data'] = $Temp_menu;
}

if (isset($_SESSION['scriptcase']['sc_menu_disable']['treemenu']) && !empty($_SESSION['scriptcase']['sc_menu_disable']['treemenu']))
{
    $disable_menu = false;
    foreach ($treemenu_menuData['data'] as $i_menu => $cada_menu)
    {
       if (in_array($cada_menu['id'], $_SESSION['scriptcase']['sc_menu_disable']['treemenu']))
       {
          $nivel = $cada_menu['level'];
          $disable_menu = true;
          $treemenu_menuData['data'][$i_menu]['disabled'] = 'Y';
       }
       elseif (!empty($cada_menu) && $disable_menu && $nivel < $cada_menu['level'])
       { 
          $treemenu_menuData['data'][$i_menu]['disabled'] = 'Y';
       }
       elseif (!empty($cada_menu))
       {
          $disable_menu = false;
       }
    }
}

$_SESSION['scriptcase']['sc_tab_meses']['int'] = array(
                                  $this->Nm_lang['lang_mnth_janu'],
                                  $this->Nm_lang['lang_mnth_febr'],
                                  $this->Nm_lang['lang_mnth_marc'],
                                  $this->Nm_lang['lang_mnth_apri'],
                                  $this->Nm_lang['lang_mnth_mayy'],
                                  $this->Nm_lang['lang_mnth_june'],
                                  $this->Nm_lang['lang_mnth_july'],
                                  $this->Nm_lang['lang_mnth_augu'],
                                  $this->Nm_lang['lang_mnth_sept'],
                                  $this->Nm_lang['lang_mnth_octo'],
                                  $this->Nm_lang['lang_mnth_nove'],
                                  $this->Nm_lang['lang_mnth_dece']);
$_SESSION['scriptcase']['sc_tab_meses']['abr'] = array(
                                  $this->Nm_lang['lang_shrt_mnth_janu'],
                                  $this->Nm_lang['lang_shrt_mnth_febr'],
                                  $this->Nm_lang['lang_shrt_mnth_marc'],
                                  $this->Nm_lang['lang_shrt_mnth_apri'],
                                  $this->Nm_lang['lang_shrt_mnth_mayy'],
                                  $this->Nm_lang['lang_shrt_mnth_june'],
                                  $this->Nm_lang['lang_shrt_mnth_july'],
                                  $this->Nm_lang['lang_shrt_mnth_augu'],
                                  $this->Nm_lang['lang_shrt_mnth_sept'],
                                  $this->Nm_lang['lang_shrt_mnth_octo'],
                                  $this->Nm_lang['lang_shrt_mnth_nove'],
                                  $this->Nm_lang['lang_shrt_mnth_dece']);
$_SESSION['scriptcase']['sc_tab_dias']['int'] = array(
                                  $this->Nm_lang['lang_days_sund'],
                                  $this->Nm_lang['lang_days_mond'],
                                  $this->Nm_lang['lang_days_tued'],
                                  $this->Nm_lang['lang_days_wend'],
                                  $this->Nm_lang['lang_days_thud'],
                                  $this->Nm_lang['lang_days_frid'],
                                  $this->Nm_lang['lang_days_satd']);
$_SESSION['scriptcase']['sc_tab_dias']['abr'] = array(
                                  $this->Nm_lang['lang_shrt_days_sund'],
                                  $this->Nm_lang['lang_shrt_days_mond'],
                                  $this->Nm_lang['lang_shrt_days_tued'],
                                  $this->Nm_lang['lang_shrt_days_wend'],
                                  $this->Nm_lang['lang_shrt_days_thud'],
                                  $this->Nm_lang['lang_shrt_days_frid'],
                                  $this->Nm_lang['lang_shrt_days_satd']);
$Str_date = strtolower($_SESSION['scriptcase']['reg_conf']['date_format']);
$Lim   = strlen($Str_date);
$Ult   = "";
$Arr_D = array();
for ($I = 0; $I < $Lim; $I++)
{
    $Char = substr($Str_date, $I, 1);
    if ($Char != $Ult)
    {
        $Arr_D[] = $Char;
    }
    $Ult = $Char;
}
$Prim = true;
$Str  = "";
foreach ($Arr_D as $Cada_d)
{
    $Str .= (!$Prim) ? $_SESSION['scriptcase']['reg_conf']['date_sep'] : "";
    $Str .= $Cada_d;
    $Prim = false;
}
$Str = str_replace("a", "Y", $Str);
$Str = str_replace("y", "Y", $Str);
$nm_data_fixa = date($Str); 
?>
<div class="ui-layout-north">
<?php
if ('' != $sOutputBuffer)
{
    echo $sOutputBuffer;
}
?>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" 
      rel="stylesheet" 
      integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" 
      crossorigin="anonymous">

<style>
@media only screen and (min-width:750px){  
#lin1_col1 { font-size:22px; width:500px; color: #FFFFFF; }
#lin1_col2 { font-family:Arial, Helvetica, sans-serif; font-size:12px; text-align:right; color: #FFFFFF;  }
#lin2_col1 { font-family:Arial, Helvetica, sans-serif; font-weight:bold; font-size:15px; }
#lin2_col2 { font-family:Arial, Helvetica, sans-serif; font-size:12px; text-align:right; color: #FFFFFF;  }
#content{
            margin : auto;
            margin-right: 240px;
            width : 83%;
        }

        #content img{
            width : 200px;
            border : 0px;
            margin-top: 18px;
        }

        #logo{
            margin-top : 15px !important;
        }

        #settings{
            float:right;
        }

        #name{
            text-align : left;
            margin :30px 10px;
            font-weight: bold;
            position: absolute;
            min-width: 120px;
            max-width: 150px;
            font-size: 14px;
        }

        #me img{
            float:left;
            border:0px;
            width:36px;
            height:36px;
            border-radius:50px;
            display:block;
            border : 3px solid #ECF0F1;
            -o-transition: .6s;
            -ms-transition: .6s;
            -moz-transition: .6s;
            -webkit-transition: .6s;
            transition: .6s;
        }

        #me img : HOVER{
            cursor:pointer;
            border:3px solid #00B16A;
            border-radius: 50px;
            -o-transition: .6s;
            -ms-transition: .6s;
            -moz-transition: .6s;
            -webkit-transition: .6s;
            transition: .6s;
        }


        #profile{
            min-width: 160px;
            margin-top: 63px;
            padding: 1px;
            list-style: outside none none;
            font-size:  15px;
            text-align: left;
            background-color: #FFFFFF;
            border: 1px solid #CDCDCD;
            border-radius : 3px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
            position: absolute;
            display:none;
        }

        #profile li{
            padding: 5px 10px;
        }

        #profile li : HOVER{
            background-color : #34495E;
            color : #FFFFFF;
            cursor:pointer;
            -o-transition: .3s;
            -ms-transition: .3s;
            -moz-transition: .3s;
            -webkit-transition: .3s;
            transition: .3s;
        }

        #profile li : hover a span{
            color : #FFFFFF ! important;
        }
        a{
            color : #333333;
            text-decoration: none;
        }
    
} 
    
/*mobile*/  
@media screen and (min-device-width:320px) and (max-device-width:480px) {
     #lin1_col1 {
        font-size: 16px !important;
    }

    #lin2_col1 {
        font-size: 9px !important;
    }
}
@media only screen and (max-width: 600px) {
  .launcher, 
  .launcher2, 
  .launcher3, 
  .menu-drop {
    display: none;
  }
  
  .launcher2 {
    right: 135px !important;
  }
}
  
.launcher {
  position: absolute;
  z-index: 100;
  right: 135px;
  top: 4%;
  color: white;
}

.app-launcher {
   position: absolute;
   right: -399%;
   top: 150%;
}
.app-launcher::before {
  content: '';
  border-left: 10px solid transparent;
  border-right: 10px solid transparent;
  border-bottom: 10px solid white;
  position: absolute;
  top: -9px;
  left: 53%;
  margin-left: -5px;
  z-index: 1;
}
.apps {
  position: relative;
  border: 1px solid #ccc;
  border-color: rgba(0,0,0,.2);
  box-shadow: 0 2px 10px rgba(0,0,0,.2);
  -webkit-transition: height .2s ease-in-out;
  transition: height .2s ease-in-out;
  max-height: 548px;
  overflow-y: auto;
  overflow-x: hidden;
  width: 320px;
  height: auto;
}
.launcher .button {
    cursor: pointer;
    width: 32px;
    margin: 0 auto;
} 
  
i.fa.fa-th.fa-2x {
    font-size: 26px;
}
.hide { display: none; }
.apps ul {
  background: #fff;
  margin: 0;
  padding: 28px;
  width: 264px;
  overflow: hidden;
  list-style: none;
}
.apps ul li {
  float: left;
  height: 64px;
  width: 88px;
  color: black;
  padding: 18px 0;
  text-align: center;
  font-size: 12px;
}
.apps ul li a{
  text-decoration: none;
  color: black;
}
.apps ul li a img{
  width: 76%;
}
.apps.overflow .more {
  border-bottom: 1px solid #ebebeb;
  left: 28px;
  width: 264px;
  height: 0;
  cursor: default;
  height: 0;
  outline: none;
}
::-webkit-scrollbar-thumb {
 background-clip: padding-box;
 background-color: rgba(0,0,0,.3);
 border: 5px solid transparent;
 border-radius: 10px;
 min-height: 20px;
 min-width: 20px;
 height: 5px;
 width: 5px;
}
::-webkit-scrollbar {
 height: 15px;
 width: 15px;
 background: white;
}
::-webkit-scrollbar-button {
 height: 0;
 width: 0;
}

  
/*===========================================*/
  
.launcher2, .launcher3 {
  position: absolute;
  z-index: 100;
  right: 185px;
  top: 3.5%;
  color: white;
}
.launcher3 {
  right: 222px !important;
}

.app-launcher2, .app-launcher3 {
   position: absolute;
   right: -415%;
   top: 150%;
}
.app-launcher3 {
   top: 135% !important;
   right: -322% !important;
}
  
.app-launcher2::before, .app-launcher3::before {
  content: '';
  border-left: 10px solid transparent;
  border-right: 10px solid transparent;
  border-bottom: 10px solid white;
  position: absolute;
  top: -9px;
  left: 53%;
  margin-left: -5px;
  z-index: 1;
}
  
.apps2, .apps3 {
  position: relative;
  border: 1px solid #ccc;
  border-color: rgba(0,0,0,.2);
  box-shadow: 0 2px 10px rgba(0,0,0,.2);
  -webkit-transition: height .2s ease-in-out;
  transition: height .2s ease-in-out;
  max-height: 548px;
  overflow-y: auto;
  overflow-x: hidden;
  width: 320px;
  height: auto;
}
  .apps3 {
  width: auto !important;
  }
  
.launcher2 .button2, .launcher3 .button3 {
    cursor: pointer;
    width: 32px;
    margin: 0 auto;
}
  
.apps2 ul, .apps3 ul {
  background: #fff;
  margin: 0;
  padding: 28px;
  width: 264px;
  overflow: hidden;
  list-style: none;
}
.apps3 ul {
  width: 227px !important;
  padding: 20px !important;
}
  
.apps2 ul li, .apps3 ul li {
  cursor: pointer;
  color: black;
  padding: 10px 0;
  text-align: left;
  font-size: 13px;
  border-bottom: 1px solid #00000014;
}
.apps3 ul li {
  padding: 5px !important;
}
  
.apps2 ul li a, .apps3 ul li a {
  text-decoration: none;
  color: black;
}

/*===========================================*/
  .apps2 ul li a span, .apps3 ul li a span {
    vertical-align: middle !important;
  }
  
  .blue {
    color: #339af0;
    vertical-align: middle;
    margin-right: 5px;
    font-size: 20px;
  }

  .text-counter {
    font-weight: bold;
  }
/*===========================================*/
  
/*Test badge*/
.badge1 {
  position:relative;
}
.badge1 {
    display: inline-block;
    min-width: 10px;
    padding: 3px 7px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    background-color: #ffeb3b00 !important;
    border-radius: 10px;
}
.badge1[data-badge]:after {
    content:attr(data-badge);
    position:absolute;
    top: 13px; 
    right:-2px;
    font-size: 1em;
    font-weight: bold;
    background:red;
    color:white;
    width:18px;height:18px;
    text-align:center;
    line-height:18px;
    border-radius:50%;
    box-shadow:0 0 1px #333;
}
.badge1.hidden:after {
  display: none;
}
  
.belln {
  position: absolute;
  z-index: 100;
  right: 179px;
  top: 3.5%;
  color: white;
}
  
  
.apps3 li:hover {
  color: #365fa4;
  background-color: #e6f3ffa3;
  
  
}
  
#bmenu {
  z-index: 9 !important;
}

</style>
<table width="100%" height="70px" class="scMenuTHeader">
    <tr>
        <td width="1%"></td>
        <td width="4%" class="scMenuTHeaderFont"><?php echo "<img src='../_lib/img/sys__NM__ico__NM__logo one2.png' width='50' height='50'>" ?></td>
        <td width="30%" class="scMenuTHeaderFont"><span id="lin1_col1"><?php echo "" . $_SESSION['emp_matriz'] . "" ?></span><br /><span id="lin2_col1"><?php echo "" . $_SESSION['linea'] . " " . $_SESSION['g_subcentro'] . "" ?></span></td>
        <td width="30%" align="center" class="scMenuTHeaderFont"><span id="lin1_col3"><?php echo "" . $_SESSION['moduls'] . "" ?></span><br /><span id="lin2_col3"><?php echo "<i class='fa fa-chevron-down' aria-hidden='true'></i>" ?></span></td>
        <td width="24%" align="right" class="scMenuTHeaderFont">
          <!-- -->
        </td>
        <td width="18%" align="right" class="scMenuTHeaderFont"><span  id="lin1_col2"><?php echo "Salir" ?></span><br /><span id="lin2_col2"><?php echo "" . $_SESSION['usr_login'] . "" ?></span></td>
        <td width="3%"><?php echo "" . $_SESSION['headers'] . "" ?></td>
    </tr>
</table>

<!-- ACCESOS DIRECTOS -->
 <div class="launcher3">
    <div class="button3">
        <p title="Accesos directos">
            <i class="fa fa-plus-square fa-2x"></i>
        </p>
    </div>
    <div class="app-launcher3" style="display: none;">
        <div class="apps3">
            <ul id="items">
             <div style="padding: 10px 5px;text-align: center;font-size: 18px;margin-top: -20px;color: black;">
                    Accesos directos
             </div>
                      
              <!--  <li onclick="openDirect()"> 
                  Parametros-Catalogos
                </li> -->
            </ul>
        </div>
    </div>
</div> 
<!-- END - ACCESOS DIRECTOS -->


<div class="launcher2">
  <div class="button2">     
    <p class="badge1" id="notiCount" title="Solicitudes pendientes" data-badge="2">
        <i class="fa fa-bell fa-2x"></i>
    </p>
  </div>
  <div class="app-launcher2" style="display: none;">
    <div class="apps2">
      <ul id="ul-noti" class="first-set">
        <li class="mdl-list__item" style="text-align: center; font-size: 18px">
          Tiene <span class="text-counter">2</span> solicitudes pendientes
        </li>
      <li><i class="fa fa-exclamation-circle blue"></i> <span>Solicitud de Anulación Ingreso Caja...</span> (<strong>2</strong>)</li></ul>
    </div>
  </div>
</div>

<div class="launcher">
  <div class="button" title="ver módulos"> <i class="fa fa-th fa-2x"></i> </div>
  <div class="app-launcher" style="display: none;">
    <div class="apps">
      <ul class="first-set">
      
        <li class="hide" id="mod1">
          <a href="#" onclick="linkToMod(1)">
            <img src="../_lib/img/MODULO-01.png">
            <span id="ms1">RRHH</span>
          </a>
        </li>
        <li class="hide" id="mod2">
          <a href="#" onclick="linkToMod(2)">
            <img src="../_lib/img/MODULO-02.png">
            <span id="ms2">Restaurante</span>
          </a>
        </li>
        <li class="hide" id="mod3">
          <a href="#" onclick="linkToMod(3)">
            <img src="../_lib/img/MODULO-03.png">
            <span id="ms3">Flota</span>
          </a>
        </li>
         <li class="hide" id="mod4">
          <a href="#" onclick="linkToMod(4)">
            <img src="../_lib/img/MODULO-04.png">
            <span id="ms4">CRM</span>
          </a>
        </li>
        <li class="hide" id="mod5">
          <a href="#" onclick="linkToMod(5)">
            <img src="../_lib/img/MODULO-05.png">
            <span id="ms5">Almacén</span>
          </a>
        </li>
        <li class="hide" id="mod6">
          <a href="#" onclick="linkToMod(6)">
            <img src="../_lib/img/MODULO-06.png">
            <span id="ms6">SG-SST</span>
          </a>
        </li>
        <li class="hide" id="mod7">
          <a href="#" onclick="linkToMod(7)">
            <img src="../_lib/img/MODULO-07.png">
            <span id="ms7">Gestión Documental</span>
          </a>
        </li>
        <li class="hide" id="mod8">
          <a href="#" onclick="linkToMod(8)">
            <img src="../_lib/img/MODULO-08.png">
            <span id="ms8">Financiero</span>
          </a>
        </li>
        <li class="hide" id="mod9">
          <a href="#" onclick="linkToMod(9)">
            <img src="../_lib/img/MODULO-09.png">
            <span id="ms9">Contabilidad</span>
          </a>
        </li>
        <li class="hide" id="mod10">
          <a href="#" onclick="linkToMod(10)">
            <img src="../_lib/img/MODULO-10.png">
            <span id="ms10">Inmobiliaria y Adm. de PH</span>
          </a>
        </li>
        <li class="hide" id="mod11">
          <a href="#" onclick="linkToMod(11)">
            <img src="../_lib/img/MODULO-11.png">
            <span id="ms11">Activos Fijos</span>
          </a>
        </li>
        <li class="hide" id="mod12">
          <a href="#" onclick="linkToMod(12)">
            <img src="../_lib/img/MODULO-12.png">
            <span id="ms12">Gestión Salud</span>
          </a>
        </li>
        <li class="hide" id="mod13">
          <a href="#" onclick="linkToMod(13)">
            <img src="../_lib/img/MODULO-13.png">
            <span id="ms13">Mensajería Masiva</span>
          </a>
        </li>
        <li class="hide" id="mod312">
          <a href="#" onclick="linkToMod(312)">
            <img src="../_lib/img/MODULO-14.png">
            <span id="ms312">Producción</span>
          </a>
        </li>
        <li class="hide" id="mod324">
          <a href="#" onclick="linkToMod(324)">
            <img src="../_lib/img/MODULO-15.png">
            <span id="ms324">Activos Fijos</span>
          </a>
        </li>
        <li class="hide" id="mod334">
          <a href="#" onclick="linkToMod(334)">
            <img src="../_lib/img/MODULO-16.png">
            <span id="ms334">Hotel</span>
          </a>
        </li>
        <li class="hide" id="mod387">
          <a href="#" onclick="linkToMod(387)">
            <img src="../_lib/img/MODULO-17.png">
            <span id="ms387">Gestión Salud</span>
          </a>
        </li>
        
      </ul>
    </div>
  </div>
</div>

<script>

  function linkToMod (num) {
    
    var modulo = $("#ms"+num).text();
    
    Swal.fire({
      title: "¿Desea ingresar a este módulo?",
      text: "Saldrá del modulo actual. Guarde su progreso antes de salir, puede perder los procesos no guardados.",
      type: "question",
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Si, ingresar a ' + truncate(modulo),
      cancelButtonText: 'Cancelar'
    }).then(function (result) {
      if (result.value) {
        window.parent.location.href = '../treemenu/index.php?dat=' + num;
      }
    });
  }
  
  function truncate(string){
    if (string.length > 12)
      return string.substring(0,12)+'..';
    else
      return string;
  };
</script>




</div>
<?php
    $link_default = "";
    if (isset($_SESSION['scriptcase']['sc_apl_seg']['Menu_modulos_v4']) && $_SESSION['scriptcase']['sc_apl_seg']['Menu_modulos_v4'] == "on") 
    { 
    $_SESSION['scriptcase']['treemenu']['apl_inicial'] = "";
    $link_default = " onclick=\"openMenuItem('iframe_treemenu');\" item-href=\"treemenu_form_php.php?sc_item_menu=treemenu&sc_apl_menu=Menu_modulos_v4&sc_apl_link=" . urlencode($treemenu_menuData['url']['link']) . "&sc_usa_grupo=" . $_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] . "\"  item-target=\"treemenu_iframe\"";
    } 
    else
    { 
        $_SESSION['scriptcase']['treemenu']['apl_inicial'] = ($NM_scr_iframe != "") ? $NM_scr_iframe : "treemenu_pag_ini.php";
    } 
    $_SESSION['scriptcase']['treemenu']['path_link'] = $path_link;
?>
<div class="ui-layout-west">
<table id="main_menutree_table" cellspacing=0 cellpadding=0 class="scMenuTTable" style="height: 100%; width: 100%">
    <tr class="scMenuTTable">
        <td class="scMenuTTableM" valign="top">
                <table cellpadding=0 cellspacing=0>
                    <tr>
                       <td>
                      <?php
                      echo $this->treemenu_escreveMenu($treemenu_menuData['data']);
                      ?>
                            </td>
                    </tr>
                </table>
        </td>
      </tr>
    </table>
</div>
<div class="ui-layout-center">
  <table cellspacing=0 cellpadding=0 style="height: 100%; width: 100%" cellpadding=0 cellspacing=0>
    <tr>
      
        <td id="links_abas" style="display: none;">
          <div id="id_links_abas" style="display: none;" class='scTabLine'>
            <div class='scTabScroll left' style='float:left;display:none;' onmousedown='scTabScroll("left");' onmouseup='scTabScroll("stop");' onmouseout='scTabScroll("stop");'></div>
            <div class='scTabScroll right' style='float:right;display:none;'onmousedown='scTabScroll("right");' onmouseup='scTabScroll("stop");' onmouseout='scTabScroll("stop");'></div>
            <div id='div_contrl_abas' class='scTabCtrl' style='overflow:hidden;white-space: nowrap;'>
              <ul id='contrl_abas' style='margin:0px; padding:0px;'></ul>
            </div>
          </div>
        </td>
        </tr><tr>
        <td id="Iframe_control" style="border: 0px; height: 100%; width:100%; vertical-align:top;text-align:center;padding: 0px">
        <iframe name="treemenu_iframe" id="iframe_treemenu" frameborder="0" class="scMenuIframe" style="width: 100%; height: 100%;" src="<?php echo $_SESSION['scriptcase']['treemenu']['apl_inicial']?>"<?php echo $link_default ?>></iframe>
<?php
 foreach ($treemenu_menuData['data'] as $ind => $dados_menu)
 {
     if ($dados_menu['link'] != "#")
     {
         echo "      <iframe id=\"iframe_" . $dados_menu['id'] . "\" name= \"treemenu_" . $dados_menu['id'] . "_iframe\" frameborder=\"0\" class=\"scMenuIframe\" style=\"display: none;width: 100%; height: 100%;\" src=\"\"></iframe>
";
     }
 }
?>
        </td>
      </tr>
    </table>
</div>
<script type="text/javascript">
        $( document ).ready(function() {
            $.contextMenu({
                selector:'#contrl_abas > li',
                leftButton: true,
                callback: function(key, options)
                {
                        switch(key)
                        {
                            case 'close':
                                contextMenuCloseTab($(this).attr('id'));
                            break;

                            case 'closeall':
                                contextMenuCloseAllTabs();
                            break;

                            case 'closeothers':
                                contextMenuCloseOthersTabs($(this).attr('id'));
                            break;

                            case 'closeright':
                                contextMenuCloseRight($(this).attr('id'));
                            break;

                            case 'closeleft':
                                contextMenuCloseLeft($(this).attr('id'));
                            break;
                        }
                    },
                items: {
                        "close": {name: '<?php echo str_replace("'", "\'", $this->Nm_lang['lang_othr_contextmenu_close']); ?>'},
                        "closeall": {name: '<?php echo str_replace("'", "\'", $this->Nm_lang['lang_othr_contextmenu_closeall']); ?>'},
                        "closeothers" : {name: '<?php echo str_replace("'", "\'", $this->Nm_lang['lang_othr_contextmenu_closeothers']); ?>'},
                        "closeright" : {name: '<?php echo str_replace("'", "\'", $this->Nm_lang['lang_othr_contextmenu_closeright']); ?>'},
                        "closeleft" : {name: '<?php echo str_replace("'", "\'", $this->Nm_lang['lang_othr_contextmenu_closeleft']); ?>'},
                    }
            });
        });

        function contextMenuCloseAllTabs()
        {
            $( "#contrl_abas li" ).each(function( index ) {
                contextMenuCloseTab($( this ).attr('id'));
            });
        }

        function contextMenuCloseTab(str_id)
        {
            if(str_id.indexOf('aba_td_') >= 0)
            {
                str_id = str_id.substr(7);
            }
            del_aba_td( str_id );
        }

        function contextMenuCloseRight(str_id)
        {
            bol_start_del = false;
            $( "#contrl_abas li" ).each(function( index ) {

                if(bol_start_del)
                {
                    contextMenuCloseTab($( this ).attr('id'));
                }

                if(str_id == $( this ).attr('id'))
                {
                    bol_start_del = true;
                }
            });
        }


        function contextMenuCloseLeft(str_id)
        {
            $( "#contrl_abas li" ).each(function( index ) {

                if(str_id == $( this ).attr('id'))
                {
                     return false;
                }
                else
                {
                    contextMenuCloseTab($( this ).attr('id'));
                }
            });
        }

        function contextMenuCloseOthersTabs(str_id)
        {
            $( "#contrl_abas li" ).each(function( index ) {
                if(str_id != $( this ).attr('id'))
                {
                    contextMenuCloseTab($( this ).attr('id'));
                }
            });
        }
 function nm_out_menu(link)
 {
    if (link == 'javascript:window.close()')
    {
        window.close();
    }
    else
    {
        window.location = (link);
    }
 }

function expandMenu()
{
    myLayout.toggle('west');

    $('#id_expand').hide();
    $('#id_collapse').show();
}
function focusFrame()
{
    setTimeout( function () {
        $('iframe').not(':hidden')[0].contentWindow.focus();
    }, 500);
}

function collapseMenu()
{
    myLayout.toggle('west');

    $('#id_expand').show();
    $('#id_collapse').hide();
}
Iframe_atual = "treemenu_iframe";
function writeFastMenu(arr_link)
{
    var link_ok = "";
    for (i = 0; i < arr_link.length; i++) 
    {
        if (link_ok != "")
        {
            link_ok += "<img src='<?php echo $path_imag_cab . "/" . $this->breadcrumbline_separator; ?>'>";
        }
        link_ok += arr_link[i].replace(/#NMIframe#/g, Iframe_atual);
    }
    document.getElementById('links_apls_itens').innerHTML = link_ok;
    document.getElementById('links_apls').style.display = '';
}
function clearFastMenu()
{
    document.getElementById('links_apls_itens').innerHTML = '';
    document.getElementById('links_apls').style.display = 'none';
}
Tab_iframes         = new Array();
Tab_labels          = new Array();
Tab_hints           = new Array();
Tab_icons           = new Array();
Tab_icons_inactive  = new Array();
Tab_abas            = new Array();
Tab_refresh         = new Array();
Tab_icon_fa         = new Array();
Tab_icon_fa_inactive= new Array();
Tab_display         = new Array();
Tab_display_position= new Array();
Tab_links          = new Array();
var scScrollInterval = divOverflow = false;
Aba_atual    = "";
<?php
 $seq = 0;
echo "Tab_iframes[" . $seq . "] = \"treemenu\";\r\n";
echo "Tab_labels['treemenu'] = \"\";\r\n";
echo "Tab_hints['treemenu'] = \"\";\r\n";
echo "Tab_abas['treemenu']   = \"none\";\r\n";
echo "Tab_refresh['treemenu']   = \"\";\r\n";
echo "Tab_icons['treemenu'] = \"\";\r\n";
echo "Tab_icons_inactive['treemenu'] = \"\";\r\n";
echo "Tab_icon_fa['treemenu']   = \"\";\r\n";
echo "Tab_icon_fa_inactive['treemenu']   = \"\";\r\n";
echo "Tab_display['treemenu']   = \"\";\r\n";
echo "Tab_display_position['treemenu']   = \"\";\r\n";
echo "Tab_links['treemenu']   = \"\";\r\n";
         $seq++;
 if(isset($treemenu_menuData['data']) && !empty($treemenu_menuData['data']))
 {
   foreach ($treemenu_menuData['data'] as $ind => $dados_menu)
   {
     if ($dados_menu['link'] != "#")
     {
         if(empty($dados_menu['hint']))
         {
             $dados_menu['hint'] = $dados_menu['label'];
         }
         echo "Tab_iframes[" . $seq . "] = \"" . $dados_menu['id'] . "\";\r\n";
         echo "Tab_labels['" . $dados_menu['id'] . "'] = \"" . str_replace('"', '\"', $dados_menu['label']) . "\";\r\n";
         echo "Tab_hints['" . $dados_menu['id'] . "'] = \"" . strip_tags(str_replace('"', '\"', $dados_menu['hint'])) . "\";\r\n";
         echo "Tab_abas['" . $dados_menu['id'] . "']   = \"none\";\r\n";
         echo "Tab_refresh['" . $dados_menu['id'] . "']   = \"\";\r\n";
         echo "Tab_icons['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_aba'] . "\";\r\n";
         echo "Tab_icons_inactive['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_aba_inactive'] . "\";\r\n";
         echo "Tab_icon_fa['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_fa'] . "\";\r\n";
         echo "Tab_icon_fa_inactive['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_fa'] . "\";\r\n";
         echo "Tab_display['" . $dados_menu['id'] . "'] = \"" . $dados_menu['display'] . "\";\r\n";
         echo "Tab_display_position['" . $dados_menu['id'] . "'] = \"" . $dados_menu['display_position'] . "\";\r\n";
         echo "Tab_links['" . $dados_menu['id'] . "']   = \"\";\r\n";
         $seq++;
     }
   }
 }
 if(isset($treemenu_menuData['data_vertical']) && !empty($treemenu_menuData['data_vertical']))
 {
   foreach ($treemenu_menuData['data_vertical'] as $ind => $dados_menu)
   {
     if ($dados_menu['link'] != "#")
     {
         if(empty($dados_menu['hint']))
         {
             $dados_menu['hint'] = $dados_menu['label'];
         }
         echo "Tab_iframes[" . $seq . "] = \"" . $dados_menu['id'] . "\";\r\n";
         echo "Tab_labels['" . $dados_menu['id'] . "'] = \"" . str_replace('"', '\"', $dados_menu['label']) . "\";\r\n";
         echo "Tab_hints['" . $dados_menu['id'] . "'] = \"" . str_replace('"', '\"', $dados_menu['hint']) . "\";\r\n";
         echo "Tab_abas['" . $dados_menu['id'] . "']   = \"none\";\r\n";
         echo "Tab_refresh['" . $dados_menu['id'] . "']   = \"\";\r\n";
         echo "Tab_icons['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_aba'] . "\";\r\n";
         echo "Tab_icons_inactive['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_aba_inactive'] . "\";\r\n";
         echo "Tab_icon_fa['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_fa'] . "\";\r\n";
         echo "Tab_icon_fa_inactive['" . $dados_menu['id'] . "'] = \"" . $dados_menu['icon_fa'] . "\";\r\n";
         echo "Tab_display['" . $dados_menu['id'] . "'] = \"" . $dados_menu['display'] . "\";\r\n";
         echo "Tab_display_position['" . $dados_menu['id'] . "'] = \"" . $dados_menu['display_position'] . "\";\r\n";
         echo "Tab_links['" . $dados_menu['id'] . "']   = \"\";\r\n";
         $seq++;
     }
   }
 }
?>
Qtd_apls = <?php echo $seq ?>;
function createIframe(str_id, str_label, str_hint, str_img_on, str_img_off, str_link, tp_apl)
{
    apl_exist = false;
    Tab_icons[str_id] = str_img_on;
    Tab_icons_inactive[str_id] = str_img_off;
    Tab_refresh[str_id] = "";
    for (i = 0; i < Qtd_apls; i++)
    {
        if (Tab_iframes[i] == str_id) {
            apl_exist = true;
        }
    }
    if (apl_exist)
    {
        if (Tab_abas[str_id] != 'show') {
            createAba(str_id);
        }
        var iframe = document.getElementById('iframe_' + str_id);
        iframe.src = str_link;
        mudaIframe(str_id);
        return;
    }
    var iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.id = 'iframe_' + str_id;
    iframe.name = 'treemenu_' + str_id + '_iframe';
    iframe.src = str_link;
    $('#Iframe_control').append(iframe);
    $('#iframe_' + str_id).addClass( 'scMenuIframe');
    Tab_iframes[Qtd_apls] = str_id;
    Tab_labels[str_id] = str_label;
    Tab_hints[str_id] = str_hint;
    Tab_abas[str_id]   = 'none';
    Tab_links[str_id]   = '';
    Qtd_apls++;
    createAba(str_id);
    mudaIframe(str_id);
}
function createAba(str_id)
{
    var tmp = "";
    var html_icon = "";
        html_icon = "<div style='display:inline-block;'>";
        str_icon = Tab_icons[str_id];
        if(str_icon=='')
        {
            str_icon = '';
        }
        if(str_icon != '')
        {
            html_icon += "<img id='aba_td_" + str_id + "_icon_active' src='<?php echo $this->path_botoes; ?>/"+ str_icon +"' align='absmiddle' class='scTabIcon'>";
        }
        str_icon = Tab_icons_inactive[str_id];
        if(str_icon=='')
        {
            str_icon = '';
        }
        if(str_icon != '')
        {
            html_icon += "<img id='aba_td_" + str_id + "_icon_inactive' src='<?php echo $this->path_botoes; ?>/"+ str_icon +"' align='absmiddle' class='scTabIcon' style='display:none;'>";
        }
        html_icon += "</div>";
    if(Tab_display[ str_id ] == 'text_fontawesomeicon' || Tab_display[ str_id ] == 'only_fontawesomeicon')
    {
        html_icon = "<i id='aba_td_" + str_id + "_icon_active' class='"+ Tab_icon_fa[str_id] +"' style='vertical-align:middle;padding: 0px 4px; display:none;'></i>";
        html_icon += "<i id='aba_td_" + str_id + "_icon_inactive' class='"+ Tab_icon_fa_inactive[str_id] +"' style='vertical-align:middle;padding: 0px 4px;'></i>";
    }
    tmp  = "<li onclick=\"mudaIframe('" + str_id + "');\" id='aba_td_" + str_id + "' style='cursor:pointer' class='lslide scTabActive' title=\"" + Tab_hints[str_id] + "\">";
    if(Tab_display_position[ str_id ] != 'img_right')
    {
        tmp += html_icon;
    }
    var home_style="";
    if(str_id === 'treemenu'){ home_style=";padding-left:4px;min-height:14px;"; }
    tmp += "<div id='aba_td_txt_" + str_id + "' style='display:inline-block;cursor:pointer"+home_style+"' class='scTabText' >";
    tmp += Tab_labels[str_id];
    if(Tab_display_position[ str_id ] == 'img_right')
    {
        tmp += html_icon;
    }
    tmp += "</div>";
    tmp += "<div id='aba_td_3_" + str_id + "' style='display:none;'>...</div>";
    tmp += "<div style='display:inline-block;'>";
    tmp += "    <img id='aba_td_img_" + str_id + "' src='<?php echo $this->path_botoes . "/" . $this->css_menutab_active_close_icon; ?>' onclick=\"event.stopPropagation(); del_aba_td('" + str_id + "'); \" align='absmiddle' class='scTabCloseIcon' style='cursor:pointer; z-index:9999;'>";
    tmp += "</div>";
    tmp += "</li>";
    $('#contrl_abas').append(tmp);
    Tab_abas[str_id] = 'show';
}
function mudaIframe(str_id)
{
    $('#iframe_treemenu').hide();
    if (str_id == "")
    {
        $('#iframe_treemenu').show();
        $('#iframe_' + Aba_atual).prop('src', '');
        $('#links_abas').hide();
        $('#id_links_abas').hide();
    }
    else
    {
        $('#aba_td_' + Aba_atual).removeClass( 'scTabActive' );
        $('#aba_td_' + Aba_atual).addClass( 'scTabInactive' );
        $('#aba_td_' + Aba_atual+'_icon_active').hide();
        $('#aba_td_' + Aba_atual+'_icon_inactive').show();
        $('#aba_td_img_' + Aba_atual).prop( 'src', '<?php echo $this->path_botoes . "/" . $this->css_menutab_inactive_close_icon; ?>' );
    }
    for (i = 0; i < Tab_iframes.length; i++) 
    {
        if (Tab_iframes[i] == str_id) 
        {
            $('#iframe_' + Tab_iframes[i]).show();
            Aba_atual    = str_id;
            $('#aba_td_' + Aba_atual).removeClass( 'scTabInactive' );
            $('#aba_td_' + Aba_atual).addClass( 'scTabActive' );
            $('#aba_td_' + Aba_atual+'_icon_active').show();
            $('#aba_td_' + Aba_atual+'_icon_inactive').hide();
            $('#aba_td_img_' + Aba_atual).prop( 'src', '<?php echo $this->path_botoes . "/" . $this->css_menutab_active_close_icon; ?>' );
            if (Tab_iframes[i] != 'treemenu') 
            {
                Iframe_atual = "treemenu_" + Tab_iframes[i] + '_iframe';
            }
            $('#iframe_' + Tab_iframes[i]).contents().find('body').css('width', '');
            $('#iframe_' + Tab_iframes[i])[0].contentWindow.focus();
        } else {
            $('#iframe_' + Tab_iframes[i]).hide();
        }
    }
    if (Tab_refresh[str_id] == 'S' && typeof document.getElementById('iframe_' + str_id).contentWindow.nm_move === 'function')
    {
        Tab_refresh[str_id] = '';
        document.getElementById('iframe_' + str_id).contentWindow.nm_move('igual');
    }
}
function del_aba_td(str_id)
{
    $('#aba_td_' + str_id).remove();
    Tab_abas[str_id] = 'none';
    $('#iframe_' + str_id).prop('src', '');
    if (Aba_atual == str_id)
    {
        str_id = "";
        for (i = 0; i < Tab_iframes.length; i++) 
        {
            if (Tab_abas[Tab_iframes[i]] == 'show' && Tab_refresh[Tab_iframes[i]] == 'S')
            {
                str_id = Tab_iframes[i];
            }
        }
        if (str_id == "")
        {
            for (i = 0; i < Tab_iframes.length; i++) 
            {
                if (Tab_abas[Tab_iframes[i]] == 'show')
                {
                    str_id = Tab_iframes[i];
                }
            }
        }
        if (str_id == "")
        {
            str_id = "treemenu";
        }
        mudaIframe(str_id);
    }
  scToggleOverflow();
}
$( document ).ready(function() { scToggleOverflow() });
function scToggleOverflow() {
  var width_offset = 0;
  if (is_menu_vertical === true) { width_offset = 2; } 
  if(width_offset == 0 && $('.scMenuTTable').length)
  {
      if($('.scMenuTTable').length > 2)
      {
          width_offset = $('.scMenuTTable').eq(1).parent()[0].offsetWidth + 2;
      }
      else
      {
          width_offset = $('.scMenuTTable').parent()[0].offsetWidth + 2;
      }
  }
  if( ($( window ).width() - width_offset) < 1)
  {
      width_offset = 0;
  }
  var hasOverflow, scrollElement;
  scrollElement = $('#div_contrl_abas')[0];
  if (scrollElement.offsetHeight < scrollElement.scrollHeight || scrollElement.offsetWidth < scrollElement.scrollWidth) {
      hasOverflow = true;
  } else {
      hasOverflow = false;
  }
  if (divOverflow === hasOverflow){ return false; }
  if (hasOverflow === true) {
      $('.scTabScroll').show();
      $('#div_contrl_abas').toggleClass('div-overflow');
  } else {
      $('.scTabScroll').hide();
      $('#div_contrl_abas').toggleClass('div-overflow');
  }
  divOverflow = hasOverflow;
}
function scTabScroll(axis) {
  if (axis == 'stop') {
      clearInterval(scScrollInterval);
      return;
  }
  if (axis == 'left') {
      scScrollInterval = setInterval("$('#div_contrl_abas').scrollLeft($('#div_contrl_abas').scrollLeft() - 3)", 2);
  } else {
      scScrollInterval = setInterval("$('#div_contrl_abas').scrollLeft($('#div_contrl_abas').scrollLeft() + 3)", 2);
  }
}
        function checkSubMenuPosition(str_id)
        {
            submenu = $('#' + str_id + '.menu__link').next('ul');
            if(submenu.length)
            {
                if(submenu.offset().left + submenu.outerWidth() > $('#main_menu_table').width())
                {
                    submenu.css('margin-left', ( $('#main_menu_table').width() - submenu.offset().left - submenu.outerWidth() - 10 ));
                }
           }
        }function openMenuItem(str_id)
{
  str_target_sv = "";
  if (str_id != "iframe_treemenu")
  {
      str_target_sv = str_id + "_iframe";
      str_id        = str_id.replace("treemenu_","");
  }
  if($('#' + str_id).parent().length)
  {
      if(!$('#' + str_id).parent().hasClass('menu__item--active'))
      {
        $('#' + str_id).closest('ul').find('li').removeClass('menu__item--active');
      }
       $('#' + str_id).parent().toggleClass('menu__item--active');
  }
  str_link   = $('#' + str_id).attr('item-href');
  str_target = $('#' + str_id).attr('item-target');
  if (typeof str_link !== typeof undefined && str_link !== false) {
    str_id = str_id.replace('iframe_treemenu', 'treemenu');
    if (str_target == "treemenu_iframe" && str_link != '' && str_link != '#' && str_link != 'javascript:')
    {
        str_target = (str_target_sv != "") ? str_target_sv : str_target;
        mudaIframe(str_id);
        if (str_id != "treemenu")
        {
            $('#links_abas').css('display','');
            $('#id_links_abas').css('display','');
        }
        if (str_id != "treemenu" && Tab_abas[str_id] != 'show')
        {
            createAba(str_id);
      scToggleOverflow();
        }
    }
    //test link type
    if (str_link != '' && str_link != '#' && str_link != 'javascript:')
    {
        if (str_link.substring(0, 11) == 'javascript:')
        {
            eval(str_link.substring(11));
        }
        else if (str_link != '#' && str_target != '_parent')
        {
            window.open(str_link, str_target);
        }
        else if (str_link != '#' && str_target == '_parent')
        {
            document.location = str_link;
        }
        <?php
        if ($menu_mobile_hide == 'S' && $menu_mobile_hide_onclick == 'S')
        {
        ?>
            HideMenu();
        <?php
        }
        ?>
    }
    if(str_target != '_blank' && $('#iframe_treemenu').length)
        $('#iframe_treemenu')[0].contentWindow.focus();
  }
}
<?php
if (isset($link_default) && !empty($link_default))
{
    echo "   document.getElementById('iframe_treemenu').click();\r\n";
}
?>
</script>
</body>
</html>
<?php
}
/* Target control */
function treemenu_escreveMenu($arr_menu)
{
    $aMenuItemList = array();
    foreach ($arr_menu as $ind => $resto)
    {
        $aMenuItemList[] = $resto;
    }
?>
<div id="css3menut">
    <ul>
        <?php
            for ($i = 0; $i < sizeof($aMenuItemList); $i++) {
            ?>
            
            <?php
                if ('' != $aMenuItemList[$i]['icon'] && file_exists($this->path_imag_apl . "/" . $aMenuItemList[$i]['icon'])) {
                    $iconHtml = 'data-jstree=\'{ "icon" : "../_lib/img/'. $aMenuItemList[$i]['icon'] .'" }\'';
                }
                else {
                    $iconHtml = '';
                }
                $sDisabledClass = '';
                if ('Y' == $aMenuItemList[$i]['disabled']) {
                    $aMenuItemList[$i]['link']   = '#';
                    $aMenuItemList[$i]['target'] = '';
                    $sDisabledClass               = 0 == $aMenuItemList[$i]['level'] ? ' scMenuTItemDisabled' : ' scMenuTSubItemDisabled';
                }
                $li_style = '';
                if($aMenuItemList[$i]['display'] == 'only_img')
                {
                    $aMenuItemList[$i]['label'] = '';
                }
                elseif($aMenuItemList[$i]['display'] == 'text_img' || empty($aMenuItemList[$i]['display']))
                {
                }
                elseif($aMenuItemList[$i]['display'] == 'only_fontawesomeicon')
                {
                    $iconHtml = 'data-jstree=\'{ "icon" : "'. $sDisabledClass. ' ' .$aMenuItemList[$i]['id'] .' icon_fa '. $aMenuItemList[$i]['icon_fa'] .' scMenuTItemsFont" }\'';
                    $li_style = 'background-image:none !important';
                    $aMenuItemList[$i]['label'] = "";
                }
                elseif($aMenuItemList[$i]['display'] == 'text_fontawesomeicon')
                {
                    $iconHtml = 'data-jstree=\'{ "icon" : "'. $sDisabledClass. ' ' .$aMenuItemList[$i]['id'] .' icon_fa '. $aMenuItemList[$i]['icon_fa'] .' scMenuTItemsFont" }\'';
                    $li_style = 'background-image:none !important';
                }
                else
                {
                    $iconHtml = '';
                }
                if ($aMenuItemList[$i + 1] && $aMenuItemList[$i]['level'] < $aMenuItemList[$i + 1]['level']) {
                  if ($aMenuItemList[$i]['link'] == '#')
                  {
                  ?>
                     <li <?php echo $iconHtml; ?> style="<?php echo $li_style; ?>"><span class="scMenuTItems<?php echo $sDisabledClass; ?>"><?php echo $aMenuItemList[$i]['label']; ?></span><ul>
                  <?php
                  }
                  else
                  {
                    $focusFrame = 'focusFrame();';
                    if(strpos($aMenuItemList[$i]['target'], '_blank') !== false)
                    {
                      $focusFrame = '';
                    }
                  ?>
                     <li <?php echo $iconHtml; ?> style="<?php echo $li_style; ?>"><span class="scMenuTItems scMenuTItem"><a href="javascript:" onclick="openMenuItem('treemenu_<?php echo $aMenuItemList[$i]['id']; ?>'); <?php echo $focusFrame; ?>" item-href="<?php echo $aMenuItemList[$i]['link']; ?>" id="<?php echo $aMenuItemList[$i]['id']; ?>" title="<?php echo $aMenuItemList[$i]['hint']; ?>"<?php echo $aMenuItemList[$i]['target']; ?> class="scMenuTItem"><?php echo $aMenuItemList[$i]['label']; ?></a></span><ul>
                  <?php
                  }
                }
                else
                {
                  if ($aMenuItemList[$i]['link'] == '#')
                  {
                    ?>
                    <li <?php echo $iconHtml; ?> class="scMenuTItems<?php echo $sDisabledClass; ?>" style="<?php echo $li_style; ?>"><a href='#' target=''><?php echo $aMenuItemList[$i]['label']; ?></a>
                    <?php
                  }
                  else
                  {
                    $focusFrame = 'focusFrame();';
                    if(strpos($aMenuItemList[$i]['target'], '_blank') !== false)
                    {
                      $focusFrame = '';
                    }
                    ?>
                    <li <?php echo $iconHtml; ?> class="scMenuTItems scMenuTItem" style="<?php echo $li_style; ?>"><a href="javascript:" onclick="openMenuItem('treemenu_<?php echo $aMenuItemList[$i]['id']; ?>'); <?php echo $focusFrame; ?>" item-href="<?php echo $aMenuItemList[$i]['link']; ?>" id="<?php echo $aMenuItemList[$i]['id']; ?>" title="<?php echo $aMenuItemList[$i]['hint']; ?>"<?php echo $aMenuItemList[$i]['target']; ?> class="scMenuTItem"><?php echo $aMenuItemList[$i]['label']; ?></a>
                    <?php
                  }
                }
                if ($aMenuItemList[$i + 1] && $aMenuItemList[$i]['level'] == $aMenuItemList[$i + 1]['level']) {
                ?>
                    </li>
                <?php
                }
                elseif ($aMenuItemList[$i + 1] && $aMenuItemList[$i]['level'] > $aMenuItemList[$i + 1]['level']) {
                ?>
                    </li><?php echo str_repeat('</ul></li>', $aMenuItemList[$i]['level'] - $aMenuItemList[$i + 1]['level']); ?>
                <?php
                }
                elseif (!$aMenuItemList[$i + 1] && $aMenuItemList[$i]['level'] > 0) {
                ?>
                    </li><?php echo str_repeat('</ul></li>', $aMenuItemList[$i]['level']); ?>
                <?php
                }
                elseif (!$aMenuItemList[$i + 1] && $aMenuItemList[$i]['level'] == 0) {
                ?>
                    </li>
                <?php
                }
            }
        ?>
    </ul>
</div>
<?php
}
/* Target control */
   function treemenu_target($str_target)
   {
       global $treemenu_menuData;
       if ('_blank' == $str_target)
       {
           return '_blank';
       }
       elseif ('_parent' == $str_target)
       {
           return '_parent';
       }
       elseif ($treemenu_menuData['iframe'])
       {
           return 'treemenu_iframe';
       }
       else
       {
           return $str_target;
       }
   }

   function nm_prot_aspas($str_item)
   {
       return str_replace('"', '\"', $str_item);
   }

   function nm_gera_menus(&$str_line_ret, $arr_menu_usu, $int_level, $nome_aplicacao)
   {
       global $treemenu_menuData; 
       $str_marg = str_repeat('&nbsp;', 2);
       $str_marg = '';
       foreach ($arr_menu_usu as $arr_item)
       {
           $str_line   = array();
           $str_line['label']    = $this->nm_prot_aspas($arr_item['label']);
           $str_line['level']    = $int_level - 1;
           $str_line['link']     = "";
           $nome_apl = $arr_item['link'];
           $pos = strrpos($nome_apl, "/");
           if ($pos !== false)
           {
               $nome_apl = substr($nome_apl, $pos + 1);
           }
           if ('' != $arr_item['link'])
           {
               if ($arr_item['target'] == '_parent')
               {
                    $str_line['link'] = "javascript:parent.nm_out_menu('treemenu_form_php.php?sc_item_menu=" . $arr_item['id'] . "&sc_apl_menu=" . $nome_apl . "&sc_apl_link=" . urlencode($treemenu_menuData['url']['link']) . "&sc_usa_grupo=" . $_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] . "')";  
               }
               else
               {
                    $str_line['link'] = "treemenu_form_php.php?sc_item_menu=" . $arr_item['id'] . "&sc_apl_menu=" . $nome_apl . "&sc_apl_link=" . urlencode($treemenu_menuData['url']['link']) . "&sc_usa_grupo=" . $_SESSION['scriptcase']['treemenu']['glo_nm_usa_grupo'] . ""; 
               }
           }
           elseif ($arr_item['target'] == '_parent')
           {
               $str_line['link'] = "javascript:parent.nm_out_menu('" . $_SESSION['scriptcase']['sc_saida_treemenu'] . "')"; 
           }
           $str_line['hint']     = ('' != $arr_item['hint']) ? $this->nm_prot_aspas($arr_item['hint']) : '';
           $str_line['id']       = $arr_item['id'];
           $str_line['icon']     = ('' != $arr_item['icon_on']) ? $arr_item['icon_on'] : '';
           $str_line['icon_aba'] = (isset($arr_item['icon_aba']) && !empty($arr_item['icon_aba'])) ? $arr_item['icon_aba'] : '';
           $str_line['icon_aba_inactive'] = (isset($arr_item['icon_aba_inactive']) && !empty($arr_item['icon_aba_inactive'])) ? $arr_item['icon_aba_inactive'] : '';
           $str_line['display'] = (isset($arr_item['display']) && !empty($arr_item['display'])) ? $arr_item['display'] : 'text_img';
           $str_line['display_position'] = (isset($arr_item['display_position']) && !empty($arr_item['display_position'])) ? $arr_item['display_position'] : 'text_right';
           $str_line['icon_fa'] = (isset($arr_item['icon_fa']) && !empty($arr_item['icon_fa'])) ? $arr_item['icon_fa'] : '';
           $str_line['icon_fa_aba'] = (isset($arr_item['icon_fa_aba']) && !empty($arr_item['icon_fa_aba'])) ? $arr_item['icon_fa_aba'] : '';
           $str_line['icon_fa_aba_inactive'] = (isset($arr_item['icon_fa_aba_inactive']) && !empty($arr_item['icon_fa_aba_inactive'])) ? $arr_item['icon_fa_aba_inactive'] : '';
           $str_line['icon_color'] = (isset($arr_item['icon_color']) && !empty($arr_item['icon_color'])) ? $arr_item['icon_color'] : '';
           $str_line['icon_color_hover'] = (isset($arr_item['icon_color_hover']) && !empty($arr_item['icon_color_hover'])) ? $arr_item['icon_color_hover'] : '';
           $str_line['icon_color_disabled'] = (isset($arr_item['icon_color_disabled']) && !empty($arr_item['icon_color_disabled'])) ? $arr_item['icon_color_disabled'] : '';
           if ('' == $arr_item['link'] && $arr_item['target'] == '_parent')
           {
               $str_line['target'] = '_parent';
           }
           else
           {
                $str_line['target'] = ('' != $arr_item['target'] && '' != $arr_item['link']) ?  $this->treemenu_target( $arr_item['target']) : "_self"; 
           }
           $str_line['target']   = ' item-target="' . $str_line['target']  . '" ';
           $str_line['sc_id']    = $arr_item['id'];
           $str_line['disabled'] = "N";
           $str_line_ret[] = $str_line;
           if (!empty($arr_item['menu_itens']))
           {
               $this->nm_gera_menus($str_line_ret, $arr_item['menu_itens'], $int_level + 1, $nome_aplicacao);
           }
       }
   }

   function nm_arr_menu_recursiv($arr, $id_pai = '')
   {
         $arr_return = array();
         foreach ($arr as $id_menu => $arr_menu)
         {
             if ($id_pai == $arr_menu['pai']) 
             {
                 $arr_return[] = array('label'      => $arr_menu['label'],
                                        'link'       => $arr_menu['link'],
                                        'target'     => $arr_menu['target'],
                                        'icon_on'    => $arr_menu['icon'],
                                        'icon_aba'   => $arr_menu['icon_aba'],
                                        'icon_aba_inactive'   => $arr_menu['icon_aba_inactive'],
                                        'hint'       => $arr_menu['hint'],
                                        'id'         => $id_menu,
                                        'menu_itens' => $this->nm_arr_menu_recursiv($arr, $id_menu),
                                        'display'    => $arr_menu['display'],
                                        'display_position'   => $arr_menu['display_position'],
                                        'icon_fa'    => $arr_menu['icon_fa'],
                                        'icon_fa_aba'    => $arr_menu['icon_fa_aba'],
                                        'icon_fa_aba_inactive'    => $arr_menu['icon_fa_aba_inactive'],
                                        'icon_color'    => $arr_menu['icon_color'],
                                        'icon_color_hover'    => $arr_menu['icon_color_hover'],
                                        'icon_color_disabled'    => $arr_menu['icon_color_disabled'],
                              );
             }
         }
         return $arr_return;
   }
   function Gera_sc_init($apl_menu)
   {
        $_SESSION['scriptcase']['treemenu']['sc_init'][$apl_menu] = rand(2, 10000);
        $_SESSION['sc_session'][$_SESSION['scriptcase']['treemenu']['sc_init'][$apl_menu]] = array();
        return  $_SESSION['scriptcase']['treemenu']['sc_init'][$apl_menu];
   }
function eliminar_bloqueados($usr_bloqueo)
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
$sql_delete = "DELETE FROM registros_bloqueados 
               WHERE usuario = '$usr_bloqueo'";

     $nm_select = $sql_delete; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function get_accesos_directos()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
$queryw = "
	SELECT 
		aad.id, 
		aad.titulo, 
		aad.link, 
		aad.modulo_id
	FROM 
		erp_principal.apps_accesos_directos aad
	WHERE
		FIND_IN_SET(
			aad.modulo_id, 
			(SELECT REPLACE(e.modules, ';', ',') FROM erp_principal.empresas e WHERE e.NIT = '".$this->sc_temp_nit_emp."')
		) OR 
		aad.modulo_id = 0
	ORDER BY aad.modulo_id, aad.titulo
";
 
      $nm_select = $queryw; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_directos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_directos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_directos = false;
          $this->ds_directos_erro = $this->Db->ErrorMsg();
      } 
;

$accesos_directos = [];

if (!empty($this->ds_directos )) {
	foreach ($this->ds_directos  as $accesos) {
		
		$query2a = "
			SELECT 
				sga.priv_access 
			FROM 
				sec_groups_apps sga 
			WHERE 
				sga.group_id = (SELECT sug.group_id FROM sec_users_groups sug WHERE sug.login = '".$this->sc_temp_usr_login."') AND 
				sga.app_name = '".$accesos[2]."'
		";
		 
      $nm_select = $query2a; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_permisos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_permisos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_permisos = false;
          $this->ds_permisos_erro = $this->Db->ErrorMsg();
      } 
;
		
		if (!empty($this->ds_permisos ) && $this->ds_permisos[0][0] == 'Y') {
			$accesos_directos[] = [
				"id" 		=> $accesos[0],
				"titulo" 	=> $accesos[1],
				"link" 		=> $accesos[2]
			];
		}
	}
}

return json_encode($accesos_directos, JSON_UNESCAPED_UNICODE);
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function get_documentos_rechazados()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
 
      $nm_select = "SELECT group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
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
                        $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
;

$is_admin = false;

if(!empty ($this->dsv )) {
	if($this->dsv[0][0] == 1) {
		$is_admin = true;
	}
}

$qry = !$is_admin ? " AND fc.centrocost = $this->sc_temp_usr_centrocostos" : "";
$qry1 = !$is_admin ? " AND toc.ofsolicita = $this->sc_temp_usr_centrocostos" : "";

$consulta = "
	SELECT 
		(SELECT 
			count(fd.id)
		FROM 
			factura_dian fd 
			JOIN factura_caja fc ON fc.doc_factura = if(fd.tipo = 1, fd.factura, fd.pos)
		WHERE
			fd.fecha >= SUBDATE(CURDATE(), 10) AND fd.tipo IN(2,3) AND fd.estado = 1 $qry)
	   +
	 	(SELECT 
			count(fd.id)
		FROM 
			factura_dian fd 
			JOIN factura_caja fc ON fc.id_t = fd.fta
		WHERE
			fd.fecha >= SUBDATE(CURDATE(), 10) AND fd.tipo = 1 AND fd.estado = 1 $qry)
	  +
	   (SELECT 
			count(fd.id)
		FROM 
			factura_dian fd 
			JOIN _tmp_orden_compra toc ON toc.id = fd.fta
		WHERE
			fd.fecha >= SUBDATE(CURDATE(), 10) AND fd.tipo = 1 AND fd.estado = 1 $qry1)
	 +
	  (SELECT 
		count(fd.id)
 	  FROM 
		factura_dian fd 
		JOIN _tmp_orden_compra toc ON toc.id = fd.fta
	  WHERE  
		fd.fecha >= SUBDATE(CURDATE(), 10) AND toc.doc_equivalente = 1 AND toc.state = 1 AND toc.nomina = 0 AND fd.estado = 1) AS cantidad
";

 
      $nm_select = $consulta; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rechazados = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_rechazados[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rechazados = false;
          $this->ds_rechazados_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($this->ds_rechazados ) ? $this->ds_rechazados[0][0] : 0;
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function get_user_encuesta()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_sybase))
      { 
          $nm_select = "select * from erp_principal.encuesta as c where c.usuario='".$this->sc_temp_usr_login."' "; 
      }
      elseif (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_mssql))
      { 
          $nm_select = "select * from erp_principal.encuesta as c where c.usuario='".$this->sc_temp_usr_login."' "; 
      }
      else
      { 
          $nm_select = "select * from erp_principal.encuesta as c where c.usuario='".$this->sc_temp_usr_login."' "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_data = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_data[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_data = false;
          $this->ds_data_erro = $this->Db->ErrorMsg();
      } 
;

$ok = false ;

if (!empty($this->ds_data )) {
	$ok                  = true ;
}

return [ 'ok' => $ok ];
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function get_usuario_info()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
 
      $nm_select = "
	SELECT 
		login, 
		email,
		IF(su.int_ext = 0,
			(SELECT TRIM(e.primer_nombre) FROM empleados e WHERE e.id_t = su.name),
			(SELECT TRIM(t.primer_nombre) FROM terceros t WHERE t.id = su.nom_ext)) as nombre,
		IF(su.int_ext = 0,
			(SELECT TRIM(e.primer_apellido) FROM empleados e WHERE e.id_t = su.name),
			(SELECT TRIM(t.primer_apellido) FROM terceros t WHERE t.id = su.nom_ext)) as apellido,
		(SELECT CONCAT(nit, \" - \", razonsocial) FROM empresa_matriz em LIMIT 1) as empre
	FROM 
		sec_users su
	WHERE
		login = '".$this->sc_temp_usr_login."'
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_usuario_info = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_usuario_info[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_usuario_info = false;
          $this->ds_usuario_info_erro = $this->Db->ErrorMsg();
      } 
;

$usuario = $this->sc_temp_usr_login;
$usuario_correo = "sincorreo@correo.com";
$usuario_nombre = "N/A";
$usuario_apellido = "N/A";
$empresa_razonsocial = "N/A";

if (!empty($this->ds_usuario_info )) {
	$split = explode(" - ", $this->ds_usuario_info[0][4]);
	
	$empresa_nit = $split[0];
	$empresa_nombre = $split[1];
	
	$usuario = $empresa_nit . "_" . $this->ds_usuario_info[0][0];
	$usuario_correo = $this->ds_usuario_info[0][1];
	$usuario_nombre = $this->ds_usuario_info[0][2];
	$usuario_apellido = $this->ds_usuario_info[0][3];
	
	$empresa_razonsocial = $this->ds_usuario_info[0][4];
}

return [
	'usuario' 	=> $usuario,
	'correo' 	=> $usuario_correo,
	'nombre'	=> $usuario_nombre,
	'apellido'	=> $usuario_apellido,
	'empresa'	=> $empresa_razonsocial,
];
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function logout_timer()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
?>
<script>
	var tiempo = new Number();
	tiempo = 60;
	
	function iniciarLogout () {
		if ((tiempo - 1) >= 0) {
			var min = parseInt(tiempo/60);
			var seg = tiempo % 60;
			
			if (min < 10) {
				min = '0' + min;
				min = min.substr(0, 2);
			}
			
			if (seg <= 9) {
				seg = "0" + seg;
			}
			
			hora = min + ":" + seg;
			
			$("#time_logout").html(hora);
			
			setTimeout('iniciarLogout()', 1000);
			
			tiempo--;
			
			console.log(tiempo);
			
			$(document).mousemove(function (event) {
				tiempo = 60;
			});
		} else {
			
			console.log("REDIRECT TO LOGIN");
			
		}
	}
	
	iniciarLogout();
</script>
<?php


$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function multi_to_single_array($arr)
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  




$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function tiene_WS()
{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT id FROM config_webservices LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ws_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ws_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ws_config = false;
          $this->ds_ws_config_erro = $this->Db->ErrorMsg();
      } 
;

return !empty($this->ds_ws_config ) ? true : false;
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged($user, $ip = '')
	{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
		$str_sql = "SELECT date_login, ip FROM sec_logged WHERE login = '". $user ."' AND sc_session <> '_SC_FAIL_SC_'";

		 
      $nm_select = $str_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->data = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data = false;
          $this->data_erro = $this->Db->ErrorMsg();
      } 
;

		if($this->data  === FALSE || !isset($this->data->fields[0]))
		{
            $ip = ($ip == '') ? $_SERVER['REMOTE_ADDR'] : $ip;
			$this->sc_logged_in($user, $ip);
			return true;
		}
		else
		{
            if (isset($_SESSION['scriptcase']['sc_apl_conf']['app_logged']))
{
unset($_SESSION['scriptcase']['sc_apl_conf']['app_logged']);
}
;
            $_SESSION['scriptcase']['sc_apl_seg']['app_logged'] = "on";;
			 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($_SESSION['scriptcase']['sc_apl_menu_link'] . $this->tab_grupo[0] . "" . SC_dir_app_name('app_logged') . "/", "treemenu_form_php.php", "user?#?" . NM_encode_input($user) . "?@?","_self", 440, 630);
 };
			return false;
		}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_verify_logged()
	{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
  
		$str_sql = "SELECT count(*) FROM sec_logged WHERE login = '". $this->sc_temp_logged_user . "' AND date_login = '". $this->sc_temp_logged_date_login ."' AND sc_session <> '_SC_FAIL_SC_'";
		 
      $nm_select = $str_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs_logged = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs_logged = false;
          $this->rs_logged_erro = $this->Db->ErrorMsg();
      } 
;
		if($this->rs_logged[0][0] != 1)
		{
			 if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
 if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($_SESSION['scriptcase']['sc_apl_menu_link'] . $this->tab_grupo[0] . "" . SC_dir_app_name('app_Login') . "/", "treemenu_form_php.php", "","_parent", 440, 630);
 };
		}
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged_in($user, $ip = '')
	{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
if (!isset($_SESSION['sesionn'])) {$_SESSION['sesionn'] = "";}
if (!isset($this->sc_temp_sesionn)) {$this->sc_temp_sesionn = (isset($_SESSION['sesionn'])) ? $_SESSION['sesionn'] : "";}
  
        $ip = ($ip == '') ? $_SERVER['REMOTE_ADDR'] : $ip;
		$this->sc_temp_logged_user = $user;
		$this->sc_temp_logged_date_login = microtime(true);
		
		$sesionn = session_id();

        $str_sql = "DELETE FROM sec_logged WHERE login = '". $user . "' AND sc_session = '_SC_FAIL_SC_' AND ip = '".$ip."'";
        
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

    	$str_sql = "INSERT INTO sec_logged(login, date_login, sc_session, ip) VALUES ('". $user ."', '". $this->sc_temp_logged_date_login ."', '". $sesionn ."', '". $ip ."')";
	    
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
		 if (isset($sesionn)) {$this->sc_temp_sesionn = $sesionn;}
;
if (isset($this->sc_temp_sesionn)) {$_SESSION['sesionn'] = $this->sc_temp_sesionn;}
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged_entra($user, $module, $ip = '')
	{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
if (!isset($_SESSION['sesionn'])) {$_SESSION['sesionn'] = "";}
if (!isset($this->sc_temp_sesionn)) {$this->sc_temp_sesionn = (isset($_SESSION['sesionn'])) ? $_SESSION['sesionn'] : "";}
if (!isset($_SESSION['module'])) {$_SESSION['module'] = "";}
if (!isset($this->sc_temp_module)) {$this->sc_temp_module = (isset($_SESSION['module'])) ? $_SESSION['module'] : "";}
  
		 if (isset($module)) {$this->sc_temp_module = $module;}
;
		$sesionn = session_id();
		
        $ip = ($ip == '') ? $_SERVER['REMOTE_ADDR'] : $ip;
		$this->sc_temp_logged_user = $user;
		$this->sc_temp_logged_date_login = microtime(true);

        $str_sql = "DELETE FROM sec_logged WHERE login = '". $user . "' AND sc_session = '_SC_FAIL_SC_' AND ip = '".$ip."'";
        
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

    	$str_sql = "INSERT INTO sec_logged(login, date_login, sc_session, ip) VALUES ('". $user ."', '". $this->sc_temp_logged_date_login ."', '". $sesionn ."', '". $ip ."')";
	    
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
		
		 if (isset($sesionn)) {$this->sc_temp_sesionn = $sesionn;}
;
if (isset($this->sc_temp_module)) {$_SESSION['module'] = $this->sc_temp_module;}
if (isset($this->sc_temp_sesionn)) {$_SESSION['sesionn'] = $this->sc_temp_sesionn;}
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged_in_fail($user, $ip = '')
    {
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
        $ip = ($ip == '') ? $_SERVER['REMOTE_ADDR'] : $ip;
        $str_sql = "INSERT INTO sec_logged(login, date_login, sc_session, ip) VALUES ('" . $user . "', '" . microtime(true) . "', '_SC_FAIL_SC_', '" . $ip . "')";
        
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
        return true;
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged_is_blocked($ip = '')
    {
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
  
        $ip = ($ip == '') ? $_SERVER['REMOTE_ADDR'] : $ip;
        $minutes_ago = strtotime("-20 minutes");
        $str_select = "SELECT count(*) FROM sec_logged WHERE sc_session = '_SC_BLOCKED_SC_' AND ip = '".$ip."' AND date_login > '". $minutes_ago ."'";
         
      $nm_select = $str_select; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs_logged = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs_logged = false;
          $this->rs_logged_erro = $this->Db->ErrorMsg();
      } 
;
        if($this->rs_logged  !== FALSE && $this->rs_logged[0][0] == 1)
        {
            $message = $this->Nm_lang['lang_user_blocked'];
                $message = sprintf($message, 10);
                
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $message;
;
                return true;
        }

        $str_select = "SELECT count(*) FROM sec_logged WHERE sc_session = '_SC_FAIL_SC_' AND ip = '".$ip."' AND date_login > '". $minutes_ago ."'";
         
      $nm_select = $str_select; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs_logged = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs_logged = false;
          $this->rs_logged_erro = $this->Db->ErrorMsg();
      } 
;

        if($this->rs_logged  !== FALSE && $this->rs_logged[0][0] == 10)
        {
            $str_sql = "INSERT INTO sec_logged(login, date_login, sc_session, ip) VALUES ('blocked', '". microtime(true) ."', '_SC_BLOCKED_SC_', '". $ip ."')";
            
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
            $message = $this->Nm_lang['lang_user_blocked'];
                $message = sprintf($message, 10);
                
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $message;
;
                return true;
        }
        return false;
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_logged_out($user, $date_login = '')
	{
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['module'])) {$_SESSION['module'] = "";}
if (!isset($this->sc_temp_module)) {$this->sc_temp_module = (isset($_SESSION['module'])) ? $_SESSION['module'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
  
		$date_login = ($date_login == '' ? "" : " AND date_login = '". $date_login ."'");

		$str_sql = "SELECT sc_session FROM sec_logged WHERE login = '". $user ."' ". $date_login . " AND sc_session <> '_SC_FAIL_SC_'";
		 
      $nm_select = $str_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->data = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->data[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data = false;
          $this->data_erro = $this->Db->ErrorMsg();
      } 
;
		if(isset($this->data[0][0]) && !empty($this->data[0][0]))
        {
			$session_bkp = $_SESSION;
			$sessionid = session_id();
			session_write_close();

			session_id($this->data[0][0]);
			session_start();
			$_SESSION['logged_user'] = 'logout';
			session_write_close();

			session_id($sessionid);
			session_start();
			$_SESSION = $session_bkp;
		}


		$str_sql = "DELETE FROM sec_logged WHERE login = '". $user . "' " . $date_login;
		
     $nm_select = $str_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             echo $this->Nm_lang['lang_errm_dber'] . ": " . $this->Db->ErrorMsg();
             echo "<br>APL: treemenu";
             echo "<br>Line: " . __LINE__;
             if ($sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
		 unset($_SESSION['logged_date_login']);
 unset($this->sc_temp_logged_date_login);
 unset($_SESSION['logged_user']);
 unset($this->sc_temp_logged_user);
;
		 unset($_SESSION['module']);
 unset($this->sc_temp_module);
;
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_module)) {$_SESSION['module'] = $this->sc_temp_module;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function sc_looged_check_logout()
    {
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_email'])) {$_SESSION['usr_email'] = "";}
if (!isset($this->sc_temp_usr_email)) {$this->sc_temp_usr_email = (isset($_SESSION['usr_email'])) ? $_SESSION['usr_email'] : "";}
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
        if(isset($this->sc_temp_logged_user) && ($this->sc_temp_logged_user == 'logout' || empty($this->sc_temp_logged_user)))
        {
             unset($_SESSION['usr_login']);
 unset($this->sc_temp_usr_login);
 unset($_SESSION['logged_user']);
 unset($this->sc_temp_logged_user);
 unset($_SESSION['logged_date_login']);
 unset($this->sc_temp_logged_date_login);
 unset($_SESSION['usr_email']);
 unset($this->sc_temp_usr_email);
;
        }
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
if (isset($this->sc_temp_usr_email)) {$_SESSION['usr_email'] = $this->sc_temp_usr_email;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
function is_user_admin() {
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	 
      $nm_select = "SELECT group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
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
                        $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->dsv )) {
		if($this->dsv[0][0] == 1) {
			return true;
		}
	}

	return false;
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['treemenu']['contr_erro'] = 'off';
}
   function nmgp_redireciona_form($nm_apl_dest, $nm_apl_retorno, $nm_apl_parms, $nm_target="", $alt_modal=0, $larg_modal=0)
   {
      global  $treemenu_menuData;
      if (is_array($nm_apl_parms))
      {
          $tmp_parms = "";
          foreach ($nm_apl_parms as $par => $val)
          {
              $par = trim($par);
              $val = trim($val);
              $tmp_parms .= str_replace(".", "_", $par) . "?#?";
              if (substr($val, 0, 1) == "$")
              {
                  $tmp_parms .= $$val;
              }
              elseif (substr($val, 0, 1) == "{")
              {
                  $val        = substr($val, 1, -1);
                  $tmp_parms .= $this->$val;
              }
              elseif (substr($val, 0, 1) == "[")
              {
                  $tmp_parms .= $_SESSION['sc_session'][1]['treemenu'][substr($val, 1, -1)];
              }
              else
              {
                  $tmp_parms .= $val;
              }
              $tmp_parms .= "?@?";
          }
          $nm_apl_parms = $tmp_parms;
      }
      $nm_apl_retorno = $_SERVER['PHP_SELF'];
      $nm_apl_retorno = str_replace("\\", '/', $nm_apl_retorno);
      $nm_apl_retorno = str_replace('//', '/', $nm_apl_retorno);
      $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
      if (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../" || strtolower(substr($nm_apl_dest, 0, 1)) == "/")
      {
          echo "<SCRIPT type=\"text/javascript\">";
          if (strtolower($nm_target) == "_blank")
          {
              echo "window.open ('" . $nm_apl_dest . "');";
          }
          else
          {
              echo "window.location='" . $nm_apl_dest . "';";
          }
          echo "</SCRIPT>";
          exit;
      }
      $dir = explode("/", $nm_apl_dest);
      if (count($dir) == 1)
      {
          $nm_apl_dest = str_replace(".php", "", $nm_apl_dest);
          $nm_apl_dest = $treemenu_menuData['url']['link'] . $this->tab_grupo[0] . $nm_apl_dest . "/" . $nm_apl_dest . ".php";
      }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 3.2 Final//EN">

      <HTML>
      <HEAD>
       <META http-equiv="Content-Type" content="text/html; charset=UTF-8" />
       <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
       <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
       <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
       <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
       <META http-equiv="Pragma" content="no-cache"/>
       <?php
       if ($_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
       {
               ?>
               <meta name='viewport' content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' />
               <?php
       }
       ?>
      </HEAD>
      <BODY>
      <form name="Fredir" method="post" 
                            target="_self"> 
        <input type="hidden" name="nmgp_parms" value="<?php echo NM_encode_input($nm_apl_parms) ?>"/>
<?php
   if ($nm_target == "_blank")
   {
?>
         <input type="hidden" name="nmgp_outra_jan" value="true"/> 
<?php
   }
   else
   {
?>
        <input type="hidden" name="nmgp_url_saida" value="<?php echo NM_encode_input($nm_apl_retorno) ?>">
        <input type="hidden" name="script_case_init" value="1"/> 
<?php
   }
?>
      </form> 
      <SCRIPT type="text/javascript">
          window.onload = function(){
             submit_Fredir();
          };
          function submit_Fredir()
          {
              document.Fredir.target = "<?php echo $nm_target_form ?>"; 
              document.Fredir.action = "<?php echo $nm_apl_dest ?>";
              document.Fredir.submit();
          }
      </SCRIPT>
      </BODY>
      </HTML>
<?php
     if ($nm_target != "_blank")
     {
         exit;
     }
   }
   function regionalDefault()
   {
       $_SESSION['scriptcase']['reg_conf']['date_format']   = (isset($this->Nm_conf_reg[$this->str_conf_reg]['data_format']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['data_format'] : "ddmmyyyy";
       $_SESSION['scriptcase']['reg_conf']['date_sep']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['data_sep']))                 ?  $this->Nm_conf_reg[$this->str_conf_reg]['data_sep'] : "/";
       $_SESSION['scriptcase']['reg_conf']['date_week_ini'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['prim_dia_sema']))            ?  $this->Nm_conf_reg[$this->str_conf_reg]['prim_dia_sema'] : "SU";
       $_SESSION['scriptcase']['reg_conf']['time_format']   = (isset($this->Nm_conf_reg[$this->str_conf_reg]['hora_format']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['hora_format'] : "hhiiss";
       $_SESSION['scriptcase']['reg_conf']['time_sep']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['hora_sep']))                 ?  $this->Nm_conf_reg[$this->str_conf_reg]['hora_sep'] : ":";
       $_SESSION['scriptcase']['reg_conf']['time_pos_ampm'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['hora_pos_ampm']))            ?  $this->Nm_conf_reg[$this->str_conf_reg]['hora_pos_ampm'] : "right_without_space";
       $_SESSION['scriptcase']['reg_conf']['time_simb_am']  = (isset($this->Nm_conf_reg[$this->str_conf_reg]['hora_simbolo_am']))          ?  $this->Nm_conf_reg[$this->str_conf_reg]['hora_simbolo_am'] : "am";
       $_SESSION['scriptcase']['reg_conf']['time_simb_pm']  = (isset($this->Nm_conf_reg[$this->str_conf_reg]['hora_simbolo_pm']))          ?  $this->Nm_conf_reg[$this->str_conf_reg]['hora_simbolo_pm'] : "pm";
       $_SESSION['scriptcase']['reg_conf']['simb_neg']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_sinal_neg']))            ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_sinal_neg'] : "-";
       $_SESSION['scriptcase']['reg_conf']['grup_num']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_sep_agr']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_sep_agr'] : ".";
       $_SESSION['scriptcase']['reg_conf']['dec_num']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_sep_dec']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_sep_dec'] : ",";
       $_SESSION['scriptcase']['reg_conf']['neg_num']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_format_num_neg']))       ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_format_num_neg'] : 2;
       $_SESSION['scriptcase']['reg_conf']['monet_simb']    = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_simbolo']))        ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_simbolo'] : "$";
       $_SESSION['scriptcase']['reg_conf']['monet_f_pos']   = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_format_num_pos'])) ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_format_num_pos'] : 3;
       $_SESSION['scriptcase']['reg_conf']['monet_f_neg']   = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_format_num_neg'])) ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_format_num_neg'] : 13;
       $_SESSION['scriptcase']['reg_conf']['grup_val']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_sep_agr']))        ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_sep_agr'] : ".";
       $_SESSION['scriptcase']['reg_conf']['dec_val']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_sep_dec']))        ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_sep_dec'] : ",";
       $_SESSION['scriptcase']['reg_conf']['html_dir']      = (isset($this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl']))              ?  " DIR='" . $this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl'] . "'" : "";
       $_SESSION['scriptcase']['reg_conf']['css_dir']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl'] : "LTR";
       $_SESSION['scriptcase']['reg_conf']['html_dir_only'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl']))              ?  $this->Nm_conf_reg[$this->str_conf_reg]['ger_ltr_rtl'] : "";
       $_SESSION['scriptcase']['reg_conf']['num_group_digit']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit']))       ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit'] : "1";
       $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'])) ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'] : "1";
   }
//
   function NM_gera_log_insert($orig="Scriptcase", $evento="", $texto="")
   {
       $delim  = "'";
       $delim1 = "'";
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_access))
       {
           $delim  = "#";
           $delim1 = "#";
       }
       if (isset($_SESSION['scriptcase']['treemenu']['SC_sep_date']) && !empty($_SESSION['scriptcase']['treemenu']['SC_sep_date']))
       {
           $delim  = $_SESSION['scriptcase']['treemenu']['SC_sep_date'];
           $delim1 = $_SESSION['scriptcase']['treemenu']['SC_sep_date1'];
       }
       $dt  = $delim . date('Y-m-d H:i:s') . $delim1;
       $usr = isset($_SESSION['usr_login']) ? $_SESSION['usr_login'] : "";
       if (strtolower($_SESSION['scriptcase']['glo_tpbanco']) == 'pdo_sqlsrv' || strtolower($_SESSION['scriptcase']['glo_tpbanco']) == 'pdo_dblib')
       { 
           $dt  = $delim . date('Ymd H:i:s') . $delim1;
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_access))
       { 
           $dt  = $delim . date('Y-m-d H:i:s') . $delim1;
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_informix))
       { 
           $dt  = "EXTEND(" . $dt . ", YEAR TO FRACTION)";
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_access))
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'treemenu', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'treemenu', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'treemenu', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
       }
   }

}
if (isset($_POST['nmgp_start'])) {$nmgp_start = $_POST['nmgp_start'];} 
if (isset($_GET['nmgp_start']))  {$nmgp_start = $_GET['nmgp_start'];} 
$Sem_Session = (!isset($_SESSION['sc_session'])) ? true : false;
$_SESSION['scriptcase']['sem_session'] = false;
if (!isset($_SERVER['HTTP_REFERER']) || (!isset($nmgp_parms) && !isset($script_case_init) && !isset($nmgp_start) ))
{
    $Sem_Session = false;
}
$NM_dir_atual = getcwd();
if (empty($NM_dir_atual)) {
    $str_path_sys  = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
    $str_path_sys  = str_replace("\\", '/', $str_path_sys);
}
else {
    $sc_nm_arquivo = explode("/", $_SERVER['PHP_SELF']);
    $str_path_sys  = str_replace("\\", "/", getcwd()) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
}
$str_path_web    = $_SERVER['PHP_SELF'];
$str_path_web    = str_replace("\\", '/', $str_path_web);
$str_path_web    = str_replace('//', '/', $str_path_web);
$path_aplicacao  = substr($str_path_web, 0, strrpos($str_path_web, '/'));
$path_aplicacao  = substr($path_aplicacao, 0, strrpos($path_aplicacao, '/'));
$root            = substr($str_path_sys, 0, -1 * strlen($str_path_web));
if ($Sem_Session && (!isset($nmgp_start) || $nmgp_start != "SC")) {
    if (isset($_COOKIE['sc_apl_default_gestion_erp'])) {
        $apl_def = explode(",", $_COOKIE['sc_apl_default_gestion_erp']);
    }
    elseif (is_file($root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
        $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['treemenu']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
    }
    if (isset($apl_def)) {
        if ($apl_def[0] != "treemenu") {
            $_SESSION['scriptcase']['sem_session'] = true;
            if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                $_SESSION['scriptcase']['treemenu']['session_timeout']['redir'] = $apl_def[0];
            }
            else {
                $_SESSION['scriptcase']['treemenu']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
            }
            $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
            $_SESSION['scriptcase']['treemenu']['session_timeout']['redir_tp'] = $Redir_tp;
        }
        if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
            $_SESSION['scriptcase']['treemenu']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
        }
    }
}
if ((isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "force_lang") || (isset($_GET['nmgp_opcao']) && $_GET['nmgp_opcao'] == "force_lang"))
{
    if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "force_lang")
    {
        $nmgp_opcao  = $_POST['nmgp_opcao'];
        $nmgp_idioma = $_POST['nmgp_idioma'];
    }
    else
    {
        $nmgp_opcao  = $_GET['nmgp_opcao'];
        $nmgp_idioma = $_GET['nmgp_idioma'];
    }
    $Temp_lang = explode(";" , $nmgp_idioma);
    if (isset($Temp_lang[0]) && !empty($Temp_lang[0]))
    {
        $_SESSION['scriptcase']['str_lang'] = $Temp_lang[0];
    }
    if (isset($Temp_lang[1]) && !empty($Temp_lang[1]))
    {
        $_SESSION['scriptcase']['str_conf_reg'] = $Temp_lang[1];
    }
}
$contr_treemenu = new treemenu_class;
$contr_treemenu->treemenu_menu();

?>

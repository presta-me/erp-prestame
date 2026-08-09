<?php
//
    include_once('tabs_contabilidad_session.php');
    @ini_set('session.cookie_httponly', 1);
    @ini_set('session.use_only_cookies', 1);
    @ini_set('session.cookie_secure', 0);
    session_start();
    $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_perfil']         = "conn_mysql";
    $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod']      = "";
    $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'] = "";
    //check publication with the prod
    $str_path_apl_url = $_SERVER['PHP_SELF'];
    $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
    $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
    $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
    //check prod
    if(empty($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //end check publication with the prod
class tabs_contabilidad
{
  var $nm_data;
  var $sc_page;
  var $str_lang;
  var $str_conf_reg;
  var $str_schema_all;
  var $form_parametrizacion_contabilidad;
  var $grid_resoluciones;
  var $grid_puc;
  var $form_fuentes_contables;
  var $grid_tipo_retenciones;
  var $grid_tabla_iva;
  var $grid_tabla_otros_impuestos;
  var $grid_tipo_cuentas;
  var $grid_tipo_formulario_maestro;
  var $grid_ajuste_inventario;
  var $grid_tabla_notas_deb_cre;
  var $grid_concepto_dscto_ingreso;
  var $form_rh_nota_contabilidad;
//
  function sc_Include($path, $tp, $name)
  {
      if ((empty($tp) && empty($name)) || ($tp == "F" && !function_exists($name)) || ($tp == "C" && !class_exists($name)))
      {
          include_once($path);
      }
  } // sc_Include
//
  function controle()
  {
     global 
             
            $path_libs, $path_lib_php, $path_imag_cab, $script_case_init,
            $nmgp_num_aba, $nm_saida, $nm_apl_dependente;
//
     $this->sc_page = $script_case_init;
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
     $_SESSION['scriptcase']['sc_num_page'] = $script_case_init;
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "form_parametrizacion_contabilidad";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_resoluciones";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_puc";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "form_fuentes_contables";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tipo_retenciones";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tabla_iva";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tabla_otros_impuestos";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tipo_cuentas";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tipo_formulario_maestro";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_ajuste_inventario";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_tabla_notas_deb_cre";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "grid_concepto_dscto_ingreso";
     $_SESSION['scriptcase']['sc_aba_iframe']['tabs_contabilidad'][] = "form_rh_nota_contabilidad";
//
      $NM_dir_atual = getcwd();
      if (empty($NM_dir_atual))
      {
         $str_path_sys    = (isset($_SERVER['SCRIPT_FILENAME'])) ? $_SERVER['SCRIPT_FILENAME'] : $_SERVER['ORIG_PATH_TRANSLATED'];
         $str_path_sys    = str_replace("\\", '/', $str_path_sys);
      }
      else
      {
         $sc_nm_arquivo   = explode("/", $_SERVER['PHP_SELF']);
         $str_path_sys    = str_replace("\\", "/", getcwd()) . "/" . $sc_nm_arquivo[count($sc_nm_arquivo)-1];
      }
     $str_path_web    = $_SERVER['PHP_SELF'];
     $str_path_web    = str_replace("\\", '/', $str_path_web);
     $str_path_web    = str_replace('//', '/', $str_path_web);
     $root            = substr($str_path_sys, 0, -1 * strlen($str_path_web));
     $path_aplicacao  = substr($str_path_sys, 0, strrpos($str_path_sys, '/'));
     $path_embutida   = substr($path_aplicacao, 0, strrpos($path_aplicacao, '/') + 1);
     $path_aplicacao .= '/';
     $path_link       = substr($str_path_web, 0, strrpos($str_path_web, '/'));
     $path_link       = substr($path_link, 0, strrpos($path_link, '/')) . '/';
     $dir_raiz = strrpos($_SERVER['PHP_SELF'],"/") ;  
     $dir_raiz = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
     $path_imag_temp  = $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'];
     $path_img_global = $path_link . "_lib/img/";
     $path_botoes     = $path_link . "_lib/img";
     $path_icones     = $path_link . "_lib/img/";
     $path_img_modelo = $path_link . "_lib/img/";
     $path_imag_cab   = $path_link . "_lib/img/";
     $path_css        = $root . $path_link . "_lib/css/";
     $path_lib_php    = $root . $path_link . "_lib/lib/php";
     $path_help       = $path_link . "_lib/webhelp/";
     $path_imagens    = $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . "/imagens/";
     $path_libs       = $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . "/lib/php/";
     $path_third      = $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . "/third/";
     $_SESSION['scriptcase']['dir_temp'] = $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'];
     $path_adodb      = $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . "/third/adodb";
      if (!function_exists("sc_check_mobile"))
      {
          include_once("../_lib/lib/php/nm_check_mobile.php");
      }
      $_SESSION['scriptcase']['proc_mobile'] = sc_check_mobile();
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
     if (isset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['lang'])) {
         $this->str_lang = $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['lang'];
     }
     elseif (!isset($_SESSION['scriptcase']['tabs_contabilidad']['actual_lang']) || $_SESSION['scriptcase']['tabs_contabilidad']['actual_lang'] != $this->str_lang) {
         $_SESSION['scriptcase']['tabs_contabilidad']['actual_lang'] = $this->str_lang;
         setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
     }
     $this->str_schema_all    = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "Sc9_Rhino/Sc9_Rhino";
     $this->path_lang = "../_lib/lang/";
     include($this->path_lang . $this->str_lang . ".lang.php");
     include($this->path_lang . "config_region.php");
     include("../_lib/css/" . $this->str_schema_all . "_tab.php");
     $_SESSION['scriptcase']['charset'] = (isset($this->Nm_lang['Nm_charset']) && !empty($this->Nm_lang['Nm_charset'])) ? $this->Nm_lang['Nm_charset'] : "UTF-8";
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
     if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir']))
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
     include("../_lib/css/" . $this->str_schema_all . "_grid.php");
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
     $_SESSION['scriptcase']['reg_conf']['num_group_digit']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit']))       ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit'] : "1";
     $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'])) ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'] : "1";
     include("../_lib/buttons/" . trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php");
     $Str_btn_css = trim($str_button) . "/" . trim($str_button) . ".css";
     $this->sc_Include($path_lib_php . "/nm_gp_config_btn.php", "F", "nmButtonOutput"); 
     if (isset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir'])) {
         $SS_cod_html  = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">';
         $SS_cod_html .= "<HTML>\r\n";
         $SS_cod_html .= " <HEAD>\r\n";
         $SS_cod_html .= "  <TITLE></TITLE>\r\n";
         $SS_cod_html .= "   <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\"/>\r\n";
         if ($_SESSION['scriptcase']['proc_mobile']) {
             $SS_cod_html .= "   <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0\"/>\r\n";
         }
         $SS_cod_html .= "   <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\"/>\r\n";
         $SS_cod_html .= "    <META http-equiv=\"Pragma\" content=\"no-cache\"/>\r\n";
         if ($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir_tp'] == "R") {
             $SS_cod_html .= "  </HEAD>\r\n";
             $SS_cod_html .= "   <body>\r\n";
         }
         else {
             $SS_cod_html .= "    <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n";
             $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_aba.css\"/>\r\n";
             $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_aba" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\"/>\r\n";
             $SS_cod_html .= "  </HEAD>\r\n";
             $SS_cod_html .= "   <body class=\"scTabTable\">\r\n";
             $SS_cod_html .= "    <table align=\"center\"><tr><td style=\"padding: 0\"><div>\r\n";
             $SS_cod_html .= "    <table class=\"scTabTable\" width='100%' cellspacing=0 cellpadding=0><tr class=\"scTabHeader\"><td class=\"scTabHeaderFont\" style=\"padding: 15px 30px; text-align: center\">\r\n";
             $SS_cod_html .= $this->Nm_lang['lang_errm_expired_session'] . "\r\n";
             $SS_cod_html .= "     <form name=\"Fsession_redir\" method=\"post\"\r\n";
             $SS_cod_html .= "           target=\"_self\">\r\n";
             $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir'] . "');\">\r\n";
             $SS_cod_html .= "     </form>\r\n";
             $SS_cod_html .= "    </td></tr></table>\r\n";
             $SS_cod_html .= "    </div></td></tr></table>\r\n";
         }
         $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
         if ($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir_tp'] == "R") {
             $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir'] . "');\r\n";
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
         unset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']);
         unset($_SESSION['sc_session']);
     }
     if (isset($SS_cod_html))
     {
         echo $SS_cod_html;
         exit;
     }
     $_SESSION['scriptcase']['contr_link_emb'] = $dir_raiz . "tabs_contabilidad.php" ; 
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['tabs_contabilidad']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['tabs_contabilidad'];
          }
          elseif (isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']]))
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']] as $init => $resto)
              {
                  if ($this->sc_page == $init)
                  {
                      $this->sc_init_menu = $init;
                      break;
                  }
              }
          }
          if ($this->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['tabs_contabilidad']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['tabs_contabilidad']['link'] = $path_link . "" . SC_dir_app_name('tabs_contabilidad') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['tabs_contabilidad']['label'] = "CONTABILIDAD";
              $this->Change_Menu = true;
         }
         elseif ($this->sc_page == $this->sc_init_menu)
         {
             $achou = false;
             foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
             {
                 if ($apl == "tabs_contabilidad")
                 {
                     $achou = true;
                 }
                 elseif ($achou)
                 {
                     unset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu][$apl]);
                     $this->Change_Menu = true;
                 }
             }
         }
     }
     if ($_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['initialize'])
     {
         include_once($path_adodb . "/adodb.inc.php"); 
         $this->sc_Include($path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
         $this->sc_Include($path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
         if(function_exists('set_php_timezone')) set_php_timezone('tabs_contabilidad'); 
         include_once($path_aplicacao . "tabs_contabilidad_erro.class.php"); 
         $this->Erro = new tabs_contabilidad_erro();
         $_SESSION['scriptcase']['erro']['str_schema'] = $this->str_schema_all . "_error.css";
         $_SESSION['scriptcase']['erro']['str_schema_dir'] = $this->str_schema_all . "_error" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . " .css";
         $_SESSION['scriptcase']['erro']['str_lang']   = $this->str_lang;
         if (!defined("SC_ERROR_HANDLER"))
         {
             define("SC_ERROR_HANDLER", 1);
             include_once(dirname(__FILE__) . "/tabs_contabilidad_erro.php");
         }
         perfil_lib($path_libs);
         if (!isset($_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil']))
         {
             if (function_exists("nm_check_perfil_exists")) nm_check_perfil_exists($path_libs, $path_prod);
             $_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil'] = true;
          }
          $nm_falta_var_db = "";
          if (isset($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao']))
          {
              db_conect_devel($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao'], $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'], 'gestion_erp', 2); 
          }
          if (isset($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_perfil']))
          {
             $_SESSION['scriptcase']['glo_perfil'] = $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_perfil'];
          }
          if (isset($_SESSION['scriptcase']['glo_perfil']) && !empty($_SESSION['scriptcase']['glo_perfil']))
          {
              $_SESSION['scriptcase']['glo_senha_protect'] = "";
              carrega_perfil($_SESSION['scriptcase']['glo_perfil'], $path_libs, "");
              if (empty($_SESSION['scriptcase']['glo_senha_protect']))
              {
                  $nm_falta_var_db .= "Perfil=" . $_SESSION['scriptcase']['glo_perfil'] . "; ";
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
          $date_delim  = "'"; 
          $date_delim1 = "'"; 
          if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
          {
              $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
              if (strlen($SC_temp) == 2)
              {
                  $date_delim  = substr($SC_temp, 0, 1); 
                  $date_delim1 = substr($SC_temp, 1, 1); 
              }
              else
              {
                 $date_delim  = $SC_temp; 
                 $date_delim1 = $SC_temp; 
              }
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
          if (!empty($nm_falta_var_db))
          {
              echo "<table width=\"80%\"  border=\"1\" height=\"117\">";
              echo "<tr>";
              echo "   <td class=\"css_menu_sel\">";
              echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_dbcn_data'] . "</font>";
              echo "   </b></td>";
              echo " </tr>";
              echo "</table>";
              if (isset($_SESSION['scriptcase']['nm_ret_exec']) && '' != $_SESSION['scriptcase']['nm_ret_exec'])
              { 
                  if (isset($_SESSION['sc_session'][1]['tabs_contabilidad']['sc_outra_jan']) && $_SESSION['sc_session'][1]['tabs_contabilidad']['sc_outra_jan'])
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
          $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
          if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao']))
          { 
             $this->Db = db_conect_devel($_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_conexao'], $root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'], 'gestion_erp'); 
          } 
          else 
          { 
             $this->Db = db_conect($nm_tpbanco, $nm_servidor, $nm_usuario, $nm_senha, $nm_banco, $glo_senha_protect, "S", $nm_con_persistente, $nm_con_db2, $nm_database_encoding, $nm_arr_db_extra_args); 
          } 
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
             $_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['decimal_db'] = "."; 
          } 
          $orig   = "Scriptcase";
          $evento = "access";
          $texto  = "";
          $dt     = $date_delim . date('Y-m-d H:i:s') . $date_delim1;
          $usr = isset($_SESSION['usr_login']) ? $_SESSION['usr_login'] : "";
          if (strtolower($nm_tpbanco) == 'pdo_sqlsrv' || strtolower($nm_tpbanco) == 'pdo_dblib')
          { 
              $dt  = $date_delim . date('Ymd H:i:s') . $date_delim1;
          } 
          if (in_array(strtolower($nm_tpbanco), $this->nm_bases_access))
          { 
              $dt  = "#" . date('Y-m-d H:i:s') . "#";
          } 
          if (in_array(strtolower($nm_tpbanco), $this->nm_bases_informix))
          { 
              $dt  = "EXTEND(" . $dt . ", YEAR TO FRACTION)";
          } 
         if (in_array(strtolower($nm_tpbanco), $this->nm_bases_access))
         { 
             $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'tabs_contabilidad', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
         } 
          elseif (in_array(strtolower($nm_tpbanco), $this->nm_bases_sqlite))
          { 
              $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'tabs_contabilidad', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
          } 
          else
          { 
              $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'tabs_contabilidad', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
          } 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
          $rlog = $this->Db->Execute($comando); 
          if ($rlog === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
          }
          $this->Db->close();
     }
     $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQXsZSFUHANKV5JeHgrwVcBUDuX7DoNUD9XOZ1B/HArYZMBqHgBYHEJGH5X/DoJeHQJKDQJsZ1vCV5FGHuNOV9FeDWB3VoF7HQBiZkBiDSNOHQraHgBOHENiH5FGDoJeHQFYDuBOZ1BYHuraDMrYZSNiH5XCVoBiDcNmVIraZ1rYHQraDMvCVkJqH5F/HMFaHQFYDQBOZ1BYHuXGHgvOVcFeDuX7HIJsDcFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNmDuBqDSN7HuBqDMBYVcXKH5B3VEX7DcFYZ1FUZ1vOZMBOHgBeZSJ3DWX7HIJeHQNwZ9JeZ1zGVWBqDMrYVIB/DWFYHIBiHQBqZ1FUZ1rYHQBiDMvCHENiDWF/HMJsDcBiZ9JeD1BeD5rqHuvmVcBOH5B7VoBqHQXOZ1BiDSNOHuBODMvCHArsDWFqHIJeDcXGZ9JeZ1BYHQBODMvmV9FeDuX7HMFUHQXGZkFUZ1rYHQBqHgrKVkJqH5F/HIFGHQNmZ9JeZ1BYHQrqDMBOVcXKDWFYHIBiHQNmVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSN7HQJwDMNOVcB/HEFYVoBiHQXGZ1FUZ1rYHuFGHgBODkB/H5FYDoJsHQXsZ9rqZ1BYHuBqDMrYZSNiDuX7HMXGDcFYVIJwZ1rYD5JwHgBeHArsH5F/HIX7HQFYDQBOD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSvmZMBOHgNOVkJqHEB3ZuBOHQBiZ9JeZ1BYHQrqDMzGVIBsHEX7HMBOHQXOVIraZ1vOD5XGHgNKDkB/DuFaHIFGHQXODuBOZ1BYHQBOHgvOVcBUH5B7VENUHQNwZkFUD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuzGVcFKDWFaVENUD9JmZ1X7Z1BeHQX7HgBYDkFeV5FaHMJsD9NwH9X7Z1rwD5XGHuzGVIBODWFaDoXGDcBwZ1FGHANOV5JeDEBOHEFiDWFqDoXGHQXGZSBiZ1N7D5JwHuBYVcFeV5FYVoB/D9JmH9B/D1zGD5FaDEvsDkXKHEB7DoB/D9NmZSFGHIrwVWXGHuzGVIBOV5X7VoraD9BiZ1FUZ1BeD5JeDMBYZSJGDWr/VoXGD9NwDQJwD1veV5FGHgvsVcFCH5FqDoraHQFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuvmVcFKV5X7VoFGD9BiZ1X7Z1BeZMB/DMzGHEJGDWr/DoraD9NwDQJwHAveV5BqHuzGDkBODWFYVoX7D9BiZSB/HArYD5XGHgBeHEFiV5B3DoF7D9XsDuFaHANKVWXGDMrYVcXKDur/HMX7HQFYZ1FaHAzGZMFaHgNOVkXeV5XKZuJeHQNwDQX7DSrwD5JeHuNOVIBOHEF/VENUHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoB/D9NmDQJsHArYV5X7HuzGDkB/V5X7VoBqD9BsH9B/Z1NOZMB/DMBYHEXeDWr/VoXGD9XsDQJsDSBYD5JsHgvsVcBOH5B3DoJsD9XOZ1F7HIveD5BqHgBeHEFiV5B3DoF7D9XsDuFaHAveHuraDMvOV9BUDWXKVoF7HQBiZ1BiHAzGD5BOHgveHArCH5FGDoBqHQBiDuBqHABYHurqDMBOVcB/Dur/HMXGHQJmZ1F7Z1vmD5rqDEBOHArCDWF/ZuJeDcXGZ9F7HABYD5NUHuNOV9FeDWF/HMX7D9XGZkFGD1zGD5BqHgveHEFiHEFqVoBOHQJKDQJsZ1vCV5FGHuNOV9FeDWXCDoraD9XOZ1X7Z1BeD5F7DErKVkXeV5FaVoBiD9FYH9X7HABYHuFaHuNOZSrCH5FqDoXGHQJmZ1BiHAvCD5BqHgveDkXKH5X/DoBOHQBiDuBqHAvOV5BqDMvmVcFKV5BmVoBqD9BsZkFGHArKZMB/DEBOHArCDWFGZuFaD9JKDQJsD1NKVWJeHuNODkBsDuFqVEX7D9JmZ1BiHAzGD5JeDMvCHErCDWF/VoBiDcJUZSX7Z1BYHuFaDMvmVcBODuFqDoraD9JmZSB/HABYV5FUDMzGHEBUDWr/DoB/DcJUDQFaD1veD5JwHuNOVcFKDuX7VoB/DcJUZ1F7Z1BeHQJwDEBODkFeH5FYVoFGHQJKDQBqDSzGD5NUDMvOVcXeV5r/VEB/";
     if (is_dir($path_aplicacao . 'img'))
     {
         $Res_dir_img = @opendir($path_aplicacao . 'img');
         if ($Res_dir_img)
         {
             while (FALSE !== ($Str_arquivo = @readdir($Res_dir_img))) 
             {
                if (@is_file($path_aplicacao . 'img/' . $Str_arquivo) && '.' != $Str_arquivo && '..' != $path_aplicacao . 'img/' . $Str_arquivo)
                {
                    @unlink($path_aplicacao . 'img/' . $Str_arquivo);
                }
             }
         }
         @closedir($Res_dir_img);
         rmdir($path_aplicacao . 'img');
     }
     $this->sc_Include($path_libs. "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
     $this->sc_Include($path_libs. "/nm_trata_saida.php", "C", "nm_trata_saida") ; 
     $nm_saida = new nm_trata_saida();
     $nmsc_falta_var = "";
     if (!empty($nmsc_falta_var)) 
     {
         echo "<html>";
         echo "<table width=\"80%\" border=\"0\" height=\"117\" cellpadding=0 cellspacing=0>";
         echo "<tr>";
         echo "   <td bgcolor=\"\">";
         echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_glob'] . "</font>";
         echo "  " . $nmsc_falta_var;
         echo "   </b></td>";
         echo " </tr>";
         echo "<tr>";
         echo '<td align="middle"><A HREF="javascript:document.FSAI.submit()">' . $this->Nm_lang['lang_btns_exit_appl_hint'] . '</A></TD>';
         echo " </tr>";
         echo "</table>";
         echo "<form name='FSAI' method='post'"; 
         echo "    action='tabs_contabilidad_fim.php'"; 
         echo "    target='_self'>"; 
         echo "    <input type='hidden' name='saida_aba' value='" . NM_encode_input($_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['aba_saida']) . "'/>";
         echo "    <input type='hidden' name='script_case_init' value='" . NM_encode_input($this->sc_page) . "'/>"; 
         echo "</form>"; 
         echo "</html>";
         exit ;
     }
//  
     if (isset($_SESSION['scriptcase']['sc_apl_conf']['tabs_contabilidad']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['tabs_contabilidad']['exit'] != '')
     {
         $_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['aba_saida'] = $_SESSION['scriptcase']['sc_apl_conf']['tabs_contabilidad']['exit'];
     }
     header("X-XSS-Protection: 1; mode=block");
  
$nm_saida->saida("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\"\r\n");
$nm_saida->saida("            \"http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd\">\r\n");
     $nm_saida->saida("  <HTML" . $_SESSION['scriptcase']['reg_conf']['html_dir'] . ">\r\n");
     $nm_saida->saida("  <HEAD>\r\n");
     $nm_saida->saida("   <TITLE>CONTABILIDAD</TITLE>\r\n");
     $nm_saida->saida("   <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\" />\r\n");
     if ($_SESSION['scriptcase']['proc_mobile'])
     {
          $nm_saida->saida("   <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0\" />\r\n");
     }
     $nm_saida->saida("   <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\" />\r\n");
     $nm_saida->saida("   <META http-equiv=\"Last-Modified\" content=\"" . gmdate('D, d M Y H:i:s') . " GMT\" />\r\n");
     $nm_saida->saida("   <META http-equiv=\"Cache-Control\" content=\"no-store, no-cache, must-revalidate\" />\r\n");
     $nm_saida->saida("   <META http-equiv=\"Cache-Control\" content=\"post-check=0, pre-check=0\" />\r\n");
     $nm_saida->saida("   <META http-equiv=\"Pragma\" content=\"no-cache\" />\r\n");
     $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_sweetalert.css\" />\r\n");
     $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery-3.6.0.min.js\"></script>\r\n");
     $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . '/third/sweetalert/sweetalert2.all.min.js' . "\"></script>\r\n");
     $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_prod'] . '/third/sweetalert/polyfill.min.js' . "\"></script>\r\n");
     $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/frameControl.js\"></script>\r\n");
$nm_saida->saida("   <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n");
     $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_tab.css\" /> \r\n");
     $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_tab" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" /> \r\n");
      if(isset($str_google_fonts) && !empty($str_google_fonts)) 
      { 
     $nm_saida->saida("            <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $str_google_fonts . "\" /> \r\n");
      } 
     $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/buttons/" . $Str_btn_css . "\" /> \r\n");
     $nm_saida->saida("  </HEAD>\r\n");
     $nm_saida->saida("  <BODY class=\"scTabPage\">\r\n");
     $nm_saida->saida("   <style type=\"text/css\">\r\n");
     $nm_saida->saida("    .ttip {border:1px solid black;font-size:12px;layer-background-color:lightyellow;background-color:lightyellow;color:black;}\r\n");
     $nm_saida->saida("   </style>\r\n");
     $nm_saida->saida("   <div id=\"tooltip\" style=\"position:absolute;visibility:hidden;border:1px solid black;font-size:12px;layer-background-color:lightyellow;background-color:lightyellow;padding:1px;color:black;\"></div>\r\n");
     $nm_saida->saida("   <TABLE class=\"scTabTable\" cellpadding=0 cellspacing=0 ALIGN=\"center\" WIDTH=\"100%\">\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("     <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("   <TABLE style=\"border-collapse: collapse; width: 100%\" cellpadding=0 cellspacing=0><TR><TD VALIGN=\"top\" width='10' nowrap align=\"left\">\r\n");
     $nm_saida->saida("   <ul class='scTabLine'  style='white-space:normal;'>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "1" || empty($nmgp_num_aba)) 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel1\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba1()\" TARGET=\"_self\">PASO 1 - CATALOGO Y COMPLEMENTARIOS</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "2") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel2\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba2()\" TARGET=\"_self\">PASO 2 - RESOLUCIONES DIAN</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "3") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel3\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba3()\" TARGET=\"_self\">PASO 3 - CATALOGO DE CUENTAS</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "4") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel4\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba4()\" TARGET=\"_self\">PASO 4 - FUENTES CONTABLES</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "5") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel5\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba5()\" TARGET=\"_self\">PASO 5 - TABLA RETENCIONES</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "6") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel6\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba6()\" TARGET=\"_self\">PASO 6 - CONCEPTOS IVA</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "7") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel7\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba7()\" TARGET=\"_self\">PASO 7 - OTROS IMPUESTOS</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "8") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel8\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba8()\" TARGET=\"_self\">PASO 8 - PARAMETROS CONTABLES</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "9") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel9\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba9()\" TARGET=\"_self\">PASO 9 - FORMULARIOS Y PREFIJOS</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "10") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel10\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba10()\" TARGET=\"_self\">PASO 10 - AJUSTE INVENTARIO</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "11") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel11\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba11()\" TARGET=\"_self\">PASO 11 - CONCEPTOS  N. DEBITO /  N.CREDIT</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "12") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel12\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba12()\" TARGET=\"_self\">PASO 12 - CONCEPTOS DE DESCUENTOS</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
     $cor_celula  = "scTabInactive";
     if ($nmgp_num_aba == "13") 
     {
         $cor_celula  = "scTabActive";
         $imagem_fun = "";
     }
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel13\">\r\n");
     $nm_saida->saida("           <A HREF=\"javascript:nm_gp_aba13()\" TARGET=\"_self\">PASO 13 - NOTA ELIMINACION NOMINA</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
//
     $cor_celula  = "scTabInactive";
//
         $cor_celula  = "scTabInactive";
     if (is_file("tabs_contabilidad_help.txt"))
     {
        $Arq_WebHelp = file("tabs_contabilidad_help.txt"); 
        if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
        {
            $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
            $Tmp = explode(";", $Arq_WebHelp[0]); 
            foreach ($Tmp as $Cada_help)
            {
                $Tmp1 = explode(":", $Cada_help); 
                if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "aba" && is_file($root . $path_help . $Tmp1[1]))
                {
     $nm_saida->saida("         <li class=\"" . $cor_celula . "\" ID=\"cel14\">\r\n");
                    $nm_saida->saida("          <A ID=\"cel_help\" HREF=\"javascript:nm_help('" . $path_help . $Tmp1[1] . "')\" >" . $this->Nm_lang['lang_btns_help_hint'] . "</A>\r\n");
     $nm_saida->saida("         </li>\r\n");
                }
            }
        }
     }
     $nm_saida->saida("   </ul>\r\n");
     $nm_saida->saida("     </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("   </TABLE>\r\n");
     $nm_saida->saida("   <TABLE BORDER=\"0\" CELLSPACING=\"0\"  WIDTH=\"100%\" class=\"scTabTableApls\" style=\"padding: 0 1px 0 0;\" align=\"center\">\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_form_parametrizacion_contabilidad_1\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_form_parametrizacion_contabilidad_1\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_resoluciones_2\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_resoluciones_2\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_puc_3\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_puc_3\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_form_fuentes_contables_4\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_form_fuentes_contables_4\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tipo_retenciones_5\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tipo_retenciones_5\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tabla_iva_6\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tabla_iva_6\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tabla_otros_impuestos_7\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tabla_otros_impuestos_7\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tipo_cuentas_8\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tipo_cuentas_8\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tipo_formulario_maestro_9\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tipo_formulario_maestro_9\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_ajuste_inventario_10\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_ajuste_inventario_10\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_tabla_notas_deb_cre_11\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_tabla_notas_deb_cre_11\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_grid_concepto_dscto_ingreso_12\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_grid_concepto_dscto_ingreso_12\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("    <TR>\r\n");
     $nm_saida->saida("      <TD style=\"padding: 0px\">\r\n");
     $nm_saida->saida("         <iframe id=\"nmsc_iframe_form_rh_nota_contabilidad_13\" frameborder=\"0\" align=\"center\" valign=\"top\" name=\"nm_iframe_aba_form_rh_nota_contabilidad_13\" height=\"600px\" width=\"100%\" scrolling=\"auto\"></iframe>\r\n");
     $nm_saida->saida("      </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     $nm_saida->saida("   </TABLE>\r\n");
     $nm_saida->saida("     </TD>\r\n");
     $nm_saida->saida("    </TR>\r\n");
     if (!$_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['iframe_menu'])
     {
         $nm_saida->saida("    <TR>\r\n");
         $Saida = $_SESSION['sc_session'][$this->sc_page]['tabs_contabilidad']['aba_saida'];
         if ($nm_apl_dependente)
         {
             $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "nm_gp_submit2('$Saida')", "nm_gp_submit2('$Saida')", "sc_b_sair", "", "", "", "absmiddle", "", "0px", $path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
         }
         else
         {
             $Cod_Btn = nmButtonOutput($this->arr_buttons, "bsair", "nm_gp_submit2('$Saida')", "nm_gp_submit2('$Saida')", "sc_b_sair", "", "", "", "absmiddle", "", "0px", $path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
         }
         $nm_saida->saida("        <TD align=\"left\">" . $Cod_Btn . "</TD> \r\n");
         $nm_saida->saida("    </TR>\r\n");
     }
         $nm_saida->saida("    </TABLE>\r\n");
     $nm_saida->saida("   <form name=\"F1\" method=\"post\" \r\n");
     $nm_saida->saida("                     action=\"./\" \r\n");
     $nm_saida->saida("                     target=\"_self\"> \r\n");
     $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_num_aba\" value=\"1\"/>\r\n");
     $nm_saida->saida("   </form> \r\n");
     $nm_saida->saida("   <form name=\"F2\" method=\"post\" \r\n");
     $nm_saida->saida("                     target=\"_self\"> \r\n");
     $nm_saida->saida("    <input type=\"hidden\" name=\"saida_aba\" value=\"\"/>\r\n");
     $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->sc_page) . "\"/> \r\n");
     $nm_saida->saida("   </form> \r\n");
     $nm_saida->saida("   <form name=\"Faba\" method=\"post\" \r\n");
     $nm_saida->saida("                       action=\"\" \r\n");
     $nm_saida->saida("                       target=\"\"> \r\n");
     $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_parms\" value=\"\"/>\r\n");
     $nm_saida->saida("   </form> \r\n");
     $nm_saida->saida("   <script language=\"javascript\">\r\n");
     $nm_saida->saida("   function sc_session_redir(url_redir)\r\n");
     $nm_saida->saida("   {\r\n");
     $nm_saida->saida("       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')\r\n");
     $nm_saida->saida("       {\r\n");
     $nm_saida->saida("           window.parent.sc_session_redir(url_redir);\r\n");
     $nm_saida->saida("       }\r\n");
     $nm_saida->saida("       else\r\n");
     $nm_saida->saida("       {\r\n");
     $nm_saida->saida("           if (window.opener && typeof window.opener.sc_session_redir === 'function')\r\n");
     $nm_saida->saida("           {\r\n");
     $nm_saida->saida("               window.close();\r\n");
     $nm_saida->saida("               window.opener.sc_session_redir(url_redir);\r\n");
     $nm_saida->saida("           }\r\n");
     $nm_saida->saida("           else\r\n");
     $nm_saida->saida("           {\r\n");
     $nm_saida->saida("               window.location = url_redir;\r\n");
     $nm_saida->saida("           }\r\n");
     $nm_saida->saida("       }\r\n");
     $nm_saida->saida("   }\r\n");
     $nm_saida->saida("   function nm_gp_submit(aba) \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.F1.nmgp_num_aba.value = aba;\r\n");
     $nm_saida->saida("      document.F1.submit() ;\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_submit2(apl_saida) \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.F2.saida_aba.value = apl_saida  ;\r\n");
     $nm_saida->saida("      document.F2.action = \"tabs_contabilidad_fim.php\";\r\n");
     $nm_saida->saida("      document.F2.submit() ;\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_help(Page)\r\n");
     $nm_saida->saida("   {\r\n");
     $nm_saida->saida("      window.open(Page, '" . addslashes($this->Nm_lang['lang_btns_help_hint']) . "', 'resizable');\r\n");
     $nm_saida->saida("   }\r\n");
     $nm_saida->saida("   var sc_cel_ativa = 1;\r\n");
     $nm_saida->saida("   var nm_form_parametrizacion_contabilidad_1 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_resoluciones_2 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_puc_3 = 'no';\r\n");
     $nm_saida->saida("   var nm_form_fuentes_contables_4 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tipo_retenciones_5 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tabla_iva_6 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tabla_otros_impuestos_7 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tipo_cuentas_8 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tipo_formulario_maestro_9 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_ajuste_inventario_10 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_tabla_notas_deb_cre_11 = 'no';\r\n");
     $nm_saida->saida("   var nm_grid_concepto_dscto_ingreso_12 = 'no';\r\n");
     $nm_saida->saida("   var nm_form_rh_nota_contabilidad_13 = 'no';\r\n");
     $nm_saida->saida("   function nm_gp_aba1() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 1;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_form_parametrizacion_contabilidad_1 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_form_parametrizacion_contabilidad_1\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('form_parametrizacion_contabilidad') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_form_parametrizacion_contabilidad_1 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba2() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 2;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      tst_clear_iframe = document.getElementById(\"nmsc_iframe_grid_resoluciones_2\"); \r\n");
     $nm_saida->saida("      if (tst_clear_iframe.contentWindow && tst_clear_iframe.contentWindow.document && tst_clear_iframe.contentWindow.document.body)\r\n");
     $nm_saida->saida("      {\r\n");
     $nm_saida->saida("          tst_clear_iframe.contentWindow.document.body.innerHTML = \"\";\r\n");
     $nm_saida->saida("      }\r\n");
     $nm_saida->saida("      document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("      document.Faba.target   = \"nm_iframe_aba_grid_resoluciones_2\"; \r\n");
     $nm_saida->saida("      document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_resoluciones') . "/\";\r\n");
     $nm_saida->saida("      document.Faba.submit() ;\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'block'; \r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba3() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 3;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_puc_3 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_puc_3\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_puc') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_puc_3 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba4() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 4;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      tst_clear_iframe = document.getElementById(\"nmsc_iframe_form_fuentes_contables_4\"); \r\n");
     $nm_saida->saida("      if (tst_clear_iframe.contentWindow && tst_clear_iframe.contentWindow.document && tst_clear_iframe.contentWindow.document.body)\r\n");
     $nm_saida->saida("      {\r\n");
     $nm_saida->saida("          tst_clear_iframe.contentWindow.document.body.innerHTML = \"\";\r\n");
     $nm_saida->saida("      }\r\n");
     $nm_saida->saida("      document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("      document.Faba.target   = \"nm_iframe_aba_form_fuentes_contables_4\"; \r\n");
     $nm_saida->saida("      document.Faba.action   = \"" . $path_link  . SC_dir_app_name('form_fuentes_contables') . "/\";\r\n");
     $nm_saida->saida("      document.Faba.submit() ;\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'block'; \r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba5() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 5;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_tipo_retenciones_5 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_tipo_retenciones_5\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tipo_retenciones') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_tipo_retenciones_5 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba6() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 6;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_tabla_iva_6 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_tabla_iva_6\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tabla_iva') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_tabla_iva_6 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba7() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 7;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_tabla_otros_impuestos_7 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_tabla_otros_impuestos_7\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tabla_otros_impuestos') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_tabla_otros_impuestos_7 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba8() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 8;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      tst_clear_iframe = document.getElementById(\"nmsc_iframe_grid_tipo_cuentas_8\"); \r\n");
     $nm_saida->saida("      if (tst_clear_iframe.contentWindow && tst_clear_iframe.contentWindow.document && tst_clear_iframe.contentWindow.document.body)\r\n");
     $nm_saida->saida("      {\r\n");
     $nm_saida->saida("          tst_clear_iframe.contentWindow.document.body.innerHTML = \"\";\r\n");
     $nm_saida->saida("      }\r\n");
     $nm_saida->saida("      document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("      document.Faba.target   = \"nm_iframe_aba_grid_tipo_cuentas_8\"; \r\n");
     $nm_saida->saida("      document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tipo_cuentas') . "/\";\r\n");
     $nm_saida->saida("      document.Faba.submit() ;\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'block'; \r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba9() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 9;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_tipo_formulario_maestro_9 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_tipo_formulario_maestro_9\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tipo_formulario_maestro') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_tipo_formulario_maestro_9 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba10() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 10;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_ajuste_inventario_10 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_ajuste_inventario_10\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_ajuste_inventario') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_ajuste_inventario_10 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba11() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 11;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_tabla_notas_deb_cre_11 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_tabla_notas_deb_cre_11\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_tabla_notas_deb_cre') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_tabla_notas_deb_cre_11 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba12() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 12;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_grid_concepto_dscto_ingreso_12 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_grid_concepto_dscto_ingreso_12\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('grid_concepto_dscto_ingreso') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_grid_concepto_dscto_ingreso_12 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     $nm_saida->saida("   function nm_gp_aba13() \r\n");
     $nm_saida->saida("   { \r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabInactive';\r\n");
     $nm_saida->saida("      sc_cel_ativa = 13;\r\n");
     $nm_saida->saida("      document.getElementById('cel'+sc_cel_ativa).className = 'scTabActive';\r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_parametrizacion_contabilidad_1').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_resoluciones_2').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_puc_3').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_fuentes_contables_4').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_retenciones_5').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_iva_6').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_otros_impuestos_7').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_cuentas_8').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tipo_formulario_maestro_9').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_ajuste_inventario_10').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_tabla_notas_deb_cre_11').style.display = 'none'; \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_grid_concepto_dscto_ingreso_12').style.display = 'none'; \r\n");
     $nm_saida->saida("      if (nm_form_rh_nota_contabilidad_13 == 'no') \r\n");
     $nm_saida->saida("      { \r\n");
     $nm_saida->saida("          document.Faba.nmgp_parms.value = \"under_dashboard*scin1*scout\"; \r\n");
     $nm_saida->saida("          document.Faba.target   = \"nm_iframe_aba_form_rh_nota_contabilidad_13\"; \r\n");
     $nm_saida->saida("          document.Faba.action   = \"" . $path_link  . SC_dir_app_name('form_rh_nota_contabilidad') . "/\";\r\n");
     $nm_saida->saida("          document.Faba.submit() ;\r\n");
     $nm_saida->saida("      } \r\n");
     $nm_saida->saida("      document.getElementById('nmsc_iframe_form_rh_nota_contabilidad_13').style.display = 'block'; \r\n");
     $nm_saida->saida("      nm_form_rh_nota_contabilidad_13 = 'yes';\r\n");
     $nm_saida->saida("   } \r\n");
     if ($nmgp_num_aba == "1" || empty($nmgp_num_aba)) 
     { 
         $nm_saida->saida("   nm_gp_aba1(); \r\n");
     } 
     $nm_saida->saida("   </script>\r\n");
     if ($this->Change_Menu)
     {
         $apl_menu  = $_SESSION['scriptcase']['menu_atual'];
         $Arr_rastro = array();
         if (isset($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) && count($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) > 1)
         {
             foreach ($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu] as $menu => $apls)
             {
                $Arr_rastro[] = "'<a href=\"" . $apls['link'] . "?script_case_init=" . $this->sc_init_menu . "\" target=\"#NMIframe#\">" . $apls['label'] . "</a>'";
             }
             $ult_apl = count($Arr_rastro) - 1;
             unset($Arr_rastro[$ult_apl]);
             $rastro = implode(",", $Arr_rastro);
?>
  <script type="text/javascript">
     link_atual = new Array (<?php echo $rastro ?>);
     parent.writeFastMenu(link_atual);
  </script>
<?php
         }
         else
         {
?>
  <script type="text/javascript">
     parent.clearFastMenu();
  </script>
<?php
         }
     }
     $nm_saida->saida("   </body>\r\n");
     $nm_saida->saida("   </HTML>\r\n");
  }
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
$Sc_lig_md5 = false;
$Sem_Session = (!isset($_SESSION['sc_session'])) ? true : false;
$_SESSION['scriptcase']['sem_session'] = false;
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
             if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
             {
                 $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                 $Sc_lig_md5 = true;
             }
             else
             {
                 $_SESSION['sc_session']['SC_parm_violation'] = true;
             }
         }
         $$nmgp_var = $nmgp_val;
    }
}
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
             if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
             {
                 $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                 $Sc_lig_md5 = true;
             }
             else
             {
                 $_SESSION['sc_session']['SC_parm_violation'] = true;
             }
         }
         $$nmgp_var = $nmgp_val;
    }
}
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
    elseif (is_file($root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
        $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['tabs_contabilidad']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
    }
    if (isset($apl_def)) {
        if ($apl_def[0] != "tabs_contabilidad") {
            $_SESSION['scriptcase']['sem_session'] = true;
            if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir'] = $apl_def[0];
            }
            else {
                $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
            }
            $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
            $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir_tp'] = $Redir_tp;
        }
        if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
            $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
        }
    }
}
if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
{
    $_SESSION['sc_session']['SC_parm_violation'] = true;
}
if (isset($nmgp_parms) && $nmgp_parms == "SC_null")
{
    $nmgp_parms = "";
}
if (isset($nmgp_parms))
{
    $nmgp_parms = str_replace("@aspass@", "'", $nmgp_parms);
    $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
    $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
    $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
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
           if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
           $Tmp_par   = $cadapar[0];;
           $$Tmp_par = $cadapar[1];
       }
    }
}
if (empty($script_case_init))
{
    $script_case_init = rand(2, 10000);
}
if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'tabs_contabilidad')
{
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['sc_outra_jan'] = true;
     unset($_SESSION['scriptcase']['sc_outra_jan']);
}
if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
{
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['sc_outra_jan'] = true;
}
$salva_iframe = false;
if (isset($_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu']))
{
    $salva_iframe = $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu'];
    unset($_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu']);
}
if (isset($nm_run_menu) && $nm_run_menu == 1)
{
    if (isset($_SESSION['scriptcase']['sc_aba_iframe']) && isset($_SESSION['scriptcase']['sc_apl_menu_atual']))
    {
        foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
        {
            if ($aba == $_SESSION['scriptcase']['sc_apl_menu_atual'])
            {
                unset($_SESSION['scriptcase']['sc_aba_iframe'][$aba]);
                break;
            }
        }
    }
    $_SESSION['scriptcase']['sc_apl_menu_atual'] = "tabs_contabilidad";
    $achou = false;
    if (isset($_SESSION['sc_session'][$script_case_init]))
    {
        foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
        {
            if ($nome_apl == 'tabs_contabilidad' || $achou)
            {
                if ($achou)
                {
                    unset($_SESSION['sc_session'][$script_case_init][$nome_apl]);
                }
                $achou = true;
            }
        }
        if (!$achou && isset($nm_apl_menu))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == $nm_apl_menu || $achou)
                {
                    $achou = true;
                    if ($nome_apl != $nm_apl_menu)
                    {
                        unset($_SESSION['sc_session'][$script_case_init][$nome_apl]);
                    }
                }
            }
        }
    }
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu'] = true;
}
else
{
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu'] = $salva_iframe;
}

   if (!isset($_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('tabs_contabilidad' == $sReferer || 'tabs_contabilidad_' == substr($sReferer, 0, 18))
       {
           $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['initialize'] = true;
       }
   }

$nm_apl_dependente = false;
if (isset($_POST["nmgp_num_aba"])) 
{
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['num_aba'] = $nmgp_num_aba;
}
if (isset($nmgp_url_saida) && !empty($nmgp_url_saida)) 
{ 
    $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['aba_saida'] = $nmgp_url_saida ; 
    $nm_apl_dependente = true;
} 
if (!function_exists("sc_check_mobile"))
{
    include_once("../_lib/lib/php/nm_check_mobile.php");
}
$_SESSION['scriptcase']['proc_mobile'] = sc_check_mobile();
$STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
if (isset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['lang'])) {
    $STR_lang = $_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['lang'];
}
     $STR_schema_all = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "Sc9_Rhino/Sc9_Rhino";
$NM_arq_lang = "../_lib/lang/" . $STR_lang . ".lang.php";
$Nm_lang = array();
if (is_file($NM_arq_lang))
{
    $Lixo = file($NM_arq_lang);
    foreach ($Lixo as $Cada_lin) 
    {
        if (strpos($Cada_lin, "array()") === false && (trim($Cada_lin) != "<?php")  && (trim($Cada_lin) != "?" . ">"))
        {
            eval (str_replace("\$this->", "\$", $Cada_lin));
        }
    }
}
$_SESSION['scriptcase']['charset'] = (isset($Nm_lang['Nm_charset']) && !empty($Nm_lang['Nm_charset'])) ? $Nm_lang['Nm_charset'] : "UTF-8";
ini_set('default_charset', $_SESSION['scriptcase']['charset']);
foreach ($Nm_lang as $ind => $dados)
{
   if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
   {
       $Nm_lang[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
   }
}
if (!isset($nmgp_url_saida) || empty($nmgp_url_saida))
{
    $nmgp_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
    $nmgp_url_saida = str_replace("_fim.php", ".php", $nmgp_url_saida);
}
$_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['aba_saida'] = $nmgp_url_saida;
if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
{ 
   $_SESSION['scriptcase']['sc_apl_seg']['tabs_contabilidad'] = "on";
} 
if (!isset($_SESSION['scriptcase']['tabs_contabilidad']['session_timeout']['redir']) && (!isset($_SESSION['scriptcase']['sc_apl_seg']['tabs_contabilidad']) || $_SESSION['scriptcase']['sc_apl_seg']['tabs_contabilidad'] != "on"))
{ 
    $NM_Mens_Erro = $Nm_lang['lang_errm_unth_user'];
    $nm_botao_ok = ($_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['iframe_menu']) ? false : true;
    if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
    {
        foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
        {
            if (in_array("tabs_contabilidad", $apls_aba))
            {
                $nm_botao_ok = false;
                 break;
            }
        }
    }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
    <HTML>
     <HEAD>
      <TITLE>CONTABILIDAD</TITLE>
      <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
      <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>      <META http-equiv="Pragma" content="no-cache"/>
      <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
      <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_tab.css" /> 
      <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
      <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_grid.css" /> 
      <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $STR_schema_all ?>_grid<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
     </HEAD>
     <body class="scTabPage">
      <table align="center" class="scGridBorder" cellpadding=0 cellspacing=0><tr><td style="padding: 0">
      <table style="width: 100%" class="scGridTabela" cellpadding=0 cellspacing=0><tr class="scGridFieldOdd"><td class="scGridFieldOddFont" style="padding: 15px 30px; text-align: center">
       <?php echo $NM_Mens_Erro ?>
<?php
     if ($nm_botao_ok)
    {
?>
      <br />
      <form name="Fseg" method="post" 
                          action="tabs_contabilidad_fim.php" 
                          target="_self"> 
       <input type="hidden" name="saida_aba" value="<?php echo $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['aba_saida']; ?>"> 
       <input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($script_case_init) ?>"/> 
       <input type="submit" name="sc_sai_seg" value="OK"> 
      </form> 
<?php
     }
?>
      </td></tr></table>
      </td></tr></table>
<?php
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']))
    {
?>
<br /><br /><br />
<table align="center" class="scGridBorder" style="width: 450px" cellpadding=0 cellspacing=0><tr><td style="padding: 0">
 <table style="width: 100%" class="scGridTabela" cellpadding=0 cellspacing=0>
  <tr class="scGridFieldOdd">
   <td class="scGridFieldOddFont" style="padding: 15px 30px">
    <?php echo $Nm_lang['lang_errm_unth_hwto']; ?>
   </td>
  </tr>
 </table>
</td></tr></table>
<?php
    }
?>
     </body>
    </HTML>
<?php
    exit;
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
$_POST = array();
$_GET  = array();
$nmgp_num_aba = (isset($_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['num_aba'])) ? $_SESSION['sc_session'][$script_case_init]['tabs_contabilidad']['num_aba'] : 1;
$tabs_contabilidad_contr = new tabs_contabilidad();
$tabs_contabilidad_contr->controle();
?>

<?php
   include_once('ventas_por_articulo_nuevo_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_doc']        = "";
    //check publication with the prod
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
    $str_path_apl_url = $_SERVER['PHP_SELF'];
    $str_path_apl_url = str_replace("\\", '/', $str_path_apl_url);
    $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/"));
    $str_path_apl_url = substr($str_path_apl_url, 0, strrpos($str_path_apl_url, "/")+1);
    $str_path_apl_dir = substr($str_path_sys, 0, strrpos($str_path_sys, "/"));
    $str_path_apl_dir = substr($str_path_apl_dir, 0, strrpos($str_path_apl_dir, "/")+1);
    //check prod
    if(empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class ventas_por_articulo_nuevo_ini
{
   var $nm_cod_apl;
   var $nm_nome_apl;
   var $nm_seguranca;
   var $nm_grupo;
   var $nm_autor;
   var $nm_versao_sc;
   var $nm_tp_lic_sc;
   var $nm_dt_criacao;
   var $nm_hr_criacao;
   var $nm_autor_alt;
   var $nm_dt_ult_alt;
   var $nm_hr_ult_alt;
   var $nm_timestamp;
   var $nm_app_version;
   var $cor_link_dados;
   var $root;
   var $server;
   var $java_protocol;
   var $server_pdf;
   var $Arr_result;
   var $sc_protocolo;
   var $path_prod;
   var $path_link;
   var $path_aplicacao;
   var $path_embutida;
   var $path_botoes;
   var $path_img_global;
   var $path_img_modelo;
   var $path_icones;
   var $path_imagens;
   var $path_imag_cab;
   var $path_imag_temp;
   var $path_libs;
   var $path_doc;
   var $str_lang;
   var $str_conf_reg;
   var $str_schema_all;
   var $Str_btn_grid;
   var $str_google_fonts;
   var $path_cep;
   var $path_secure;
   var $path_js;
   var $path_help;
   var $path_adodb;
   var $path_grafico;
   var $path_atual;
   var $Gd_missing;
   var $sc_site_ssl;
   var $nm_falta_var;
   var $nm_falta_var_db;
   var $nm_tpbanco;
   var $nm_servidor;
   var $nm_usuario;
   var $nm_senha;
   var $nm_database_encoding;
   var $nm_arr_db_extra_args = array();
   var $nm_con_db2 = array();
   var $nm_con_persistente;
   var $nm_con_use_schema;
   var $nm_tabela;
   var $nm_ger_css_emb;
   var $sc_tem_trans_banco;
   var $nm_bases_all;
   var $nm_bases_access;
   var $nm_bases_db2;
   var $nm_bases_ibase;
   var $nm_bases_informix;
   var $nm_bases_mssql;
   var $nm_bases_mysql;
   var $nm_bases_postgres;
   var $nm_bases_oracle;
   var $nm_bases_sqlite;
   var $nm_bases_sybase;
   var $nm_bases_vfp;
   var $nm_bases_odbc;
   var $nm_bases_progress;
   var $sc_page;
   var $sc_lig_md5 = array();
   var $sc_lig_target = array();
   var $sc_export_ajax = false;
   var $sc_export_ajax_img = false;
   var $force_db_utf8 = true;
//
   function init($Tp_init = "")
   {
       global
             $nm_url_saida, $nm_apl_dependente, $script_case_init, $nmgp_opcao;

      if (!function_exists("sc_check_mobile"))
      {
          include_once("../_lib/lib/php/nm_check_mobile.php");
      }
          include_once("../_lib/lib/php/fix.php");
      $_SESSION['scriptcase']['proc_mobile'] = sc_check_mobile();
      @ini_set('magic_quotes_runtime', 0);
      $this->sc_page = $script_case_init;
      $_SESSION['scriptcase']['sc_num_page'] = $script_case_init;
      $_SESSION['scriptcase']['sc_cnt_sql']  = 0;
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
      $_SESSION['scriptcase']['trial_version'] = 'N';
      $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "ventas_por_articulo_nuevo"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20220721"; 
      $this->nm_hr_criacao   = "101613"; 
      $this->nm_autor_alt    = "ccastillo"; 
      $this->nm_dt_ult_alt   = "20250717"; 
      $this->nm_hr_ult_alt   = "175904"; 
      $this->Apl_paginacao   = "PARCIAL"; 
      $temp_bug_list         = explode(" ", microtime()); 
      list($NM_usec, $NM_sec) = $temp_bug_list; 
      $this->nm_timestamp    = (float) $NM_sec; 
      $this->nm_app_version  = "1.1.0";
// 
// 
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
      $this->sc_site_ssl     = $this->appIsSsl();
      $this->sc_protocolo    = $this->sc_site_ssl ? 'https://' : 'http://';
      $this->sc_protocolo    = "";
      $this->path_prod       = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['save_session']['data'] = '';
      } 
      $this->str_schema_all    = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
      $_SESSION['scriptcase']['erro']['str_schema'] = $this->str_schema_all . "_error.css";
      $_SESSION['scriptcase']['erro']['str_lang']   = $this->str_lang;
      $this->server          = (!isset($_SERVER['HTTP_HOST'])) ? $_SERVER['SERVER_NAME'] : $_SERVER['HTTP_HOST'];
      if (!isset($_SERVER['HTTP_HOST']) && isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] != 80 && !$this->sc_site_ssl )
      {
          $this->server         .= ":" . $_SERVER['SERVER_PORT'];
      }
      $this->java_protocol   = ($this->sc_site_ssl) ? 'https://' : 'http://';
      $this->server_pdf      = $this->java_protocol . $this->server;
      $this->server          = "";
      $str_path_web          = $_SERVER['PHP_SELF'];
      $str_path_web          = str_replace("\\", '/', $str_path_web);
      $str_path_web          = str_replace('//', '/', $str_path_web);
      $this->root            = substr($str_path_sys, 0, -1 * strlen($str_path_web));
      $this->path_aplicacao  = substr($str_path_sys, 0, strrpos($str_path_sys, '/'));
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/ventas_por_articulo_nuevo';
      $this->path_embutida   = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/') + 1);
      $this->path_aplicacao .= '/';
      $this->path_link       = substr($str_path_web, 0, strrpos($str_path_web, '/'));
      $this->path_link       = substr($this->path_link, 0, strrpos($this->path_link, '/')) . '/';
      $this->path_botoes     = $this->path_link . "_lib/img";
      $this->path_img_global = $this->path_link . "_lib/img";
      $this->path_img_modelo = $this->path_link . "_lib/img";
      $this->path_icones     = $this->path_link . "_lib/img";
      $this->path_imag_cab   = $this->path_link . "_lib/img";
      $this->path_help       = $this->path_link . "_lib/webhelp/";
      $this->path_font       = $this->root . $this->path_link . "_lib/font/";
      $this->path_btn        = $this->root . $this->path_link . "_lib/buttons/";
      $this->path_css        = $this->root . $this->path_link . "_lib/css/";
      $this->path_lib_php    = $this->root . $this->path_link . "_lib/lib/php";
      $this->path_lib_js     = $this->root . $this->path_link . "_lib/lib/js";
      $pos_path = strrpos($this->path_prod, "/");
      $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
      $this->path_lang       = "../_lib/lang/";
      $this->path_lang_js    = "../_lib/js/";
      $this->path_chart_theme = $this->root . $this->path_link . "_lib/chart/";
      $this->path_cep        = $this->path_prod . "/cep";
      $this->path_cor        = $this->path_prod . "/cor";
      $this->path_js         = $this->path_prod . "/lib/js";
      $this->path_libs       = $this->root . $this->path_prod . "/lib/php";
      $this->path_third      = $this->root . $this->path_prod . "/third";
      $this->path_secure     = $this->root . $this->path_prod . "/secure";
      $this->path_adodb      = $this->root . $this->path_prod . "/third/adodb";
      $_SESSION['scriptcase']['dir_temp'] = $this->root . $this->path_imag_temp;
      $this->Cmp_Sql_Time     = array();
      if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['actual_lang']) || $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      if (!isset($_SESSION['scriptcase']['fusioncharts_new']))
      {
          $_SESSION['scriptcase']['fusioncharts_new'] = @is_dir($this->path_third . '/oem_fs');
      }
      if (!isset($_SESSION['scriptcase']['phantomjs_charts']))
      {
          $_SESSION['scriptcase']['phantomjs_charts'] = @is_dir($this->path_third . '/phantomjs');
      }
      if (isset($_SESSION['scriptcase']['phantomjs_charts']))
      {
          $aTmpOS = $this->getRunningOS();
          $_SESSION['scriptcase']['phantomjs_charts'] = @is_dir($this->path_third . '/phantomjs/' . $aTmpOS['os']);
      }
      if (!class_exists('Services_JSON'))
      {
          include_once("ventas_por_articulo_nuevo_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['ancor_save'] = $_POST['ancor_save'];
          $oJson = new Services_JSON();
          if ($_SESSION['scriptcase']['sem_session']) {
              unset($_SESSION['sc_session']);
          }
          exit;
      }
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
                      $nm_apl_dest = $this->path_link . SC_dir_app_name($nm_apl_dest) . "/";
                  }
                  if (isset($_POST['nmgp_opcao']) && ($_POST['nmgp_opcao'] == "ajax_event" || $_POST['nmgp_opcao'] == "ajax_navigate"))
                  {
                      $this->Arr_result = array();
                      $this->Arr_result['redirInfo']['action']              = $nm_apl_dest;
                      $this->Arr_result['redirInfo']['target']              = $parms['T'];
                      $this->Arr_result['redirInfo']['metodo']              = "post";
                      $this->Arr_result['redirInfo']['script_case_init']    = $this->sc_page;
                      $oJson = new Services_JSON();
                      echo $oJson->encode($this->Arr_result);
                      exit;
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
      global $under_dashboard, $dashboard_app, $own_widget, $parent_widget, $compact_mode, $remove_margin, $remove_border;
      if (!isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["ventas_por_articulo_nuevo"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["ventas_por_articulo_nuevo"] as $sTmpTargetLink => $sTmpTargetWidget)
              {
                  if (isset($this->sc_lig_target[$sTmpTargetLink]))
                  {
                      $this->sc_lig_target[$sTmpTargetLink] = $sTmpTargetWidget;
                  }
              }
          }
      }
      if ($Tp_init == "Path_sub")
      {
          return;
      }
      $str_path = substr($this->path_prod, 0, strrpos($this->path_prod, '/') + 1);
      if (!is_file($this->root . $str_path . 'devel/class/xmlparser/nmXmlparserIniSys.class.php'))
      {
          unset($_SESSION['scriptcase']['nm_sc_retorno']);
          unset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']);
      }
      include($this->path_lang . $this->str_lang . ".lang.php");
      include($this->path_lang . "config_region.php");
      include($this->path_lang . "lang_config_region.php");
      asort($this->Nm_lang_conf_region);
      $_SESSION['scriptcase']['charset']  = "UTF-8";
      ini_set('default_charset', $_SESSION['scriptcase']['charset']);
      $_SESSION['scriptcase']['charset_html']  = (isset($this->sc_charset[$_SESSION['scriptcase']['charset']])) ? $this->sc_charset[$_SESSION['scriptcase']['charset']] : $_SESSION['scriptcase']['charset'];
      if (!function_exists("mb_convert_encoding"))
      {
          echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_xtmb'] . "</font></div>";exit;
      } 
      elseif (!function_exists("sc_convert_encoding"))
      {
          echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_xtsc'] . "</font></div>";exit;
      } 
      foreach ($this->Nm_lang_conf_region as $ind => $dados)
      {
         if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
         {
             $this->Nm_lang_conf_region[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
         }
      }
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
      $_SESSION['sc_session']['SC_download_violation'] = $this->Nm_lang['lang_errm_fnfd'];
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir']))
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
      if (isset($this->Nm_lang['lang_errm_dbcn_conn']))
      {
          $_SESSION['scriptcase']['db_conn_error'] = $this->Nm_lang['lang_errm_dbcn_conn'];
      }
      $PHP_ver = str_replace(".", "", phpversion()); 
      if (substr($PHP_ver, 0, 3) < 434)
      {
          echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_phpv'] . "</font></div>";exit;
      } 
      if (file_exists($this->path_libs . "/ver.dat"))
      {
          $SC_ver = file($this->path_libs . "/ver.dat"); 
          $SC_ver = str_replace(".", "", $SC_ver[0]); 
          if (substr($SC_ver, 0, 5) < 40015)
          {
              echo "<div><font size=6>" . $this->Nm_lang['lang_othr_prod_incp'] . "</font></div>";exit;
          } 
      } 
      $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['path_doc'] = $this->path_doc; 
      $_SESSION['scriptcase']['nm_path_prod'] = $this->root . $this->path_prod . "/"; 
      if (empty($this->path_imag_cab))
      {
          $this->path_imag_cab = $this->path_img_global;
      }
      if (!is_dir($this->root . $this->path_prod))
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:Arial, sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list:hover { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list_disabled { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; filter: alpha(opacity=45); opacity:0.45; cursor:default;  }";
          echo ".scButton_default_list_selected { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; cursor:pointer; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_default_list:active { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_small { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:hover { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:active { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_disabled { font-family:Arial, sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:default;  }";
          echo ".scButton_small_selected { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_sweetalertok_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertok_list:hover { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertok { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok:hover { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#2b77c0; border-style:solid; border-radius:4.25px; background-color:#2b77c0; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok:active { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#266aab; border-style:solid; border-radius:4.25px; background-color:#266aab; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok_disabled { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=44); opacity:0.44; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok_selected { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#266aab; border-style:solid; border-radius:4.25px; background-color:#266aab; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#aaa; border-style:solid; border-radius:4.25px; background-color:#aaa; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel:hover { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#999; border-style:solid; border-radius:4.25px; background-color:#999; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel:active { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_disabled { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#aaa; border-style:solid; border-radius:4.25px; background-color:#aaa; box-shadow:none; filter: alpha(opacity=44); opacity:0.44; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_selected { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#7a7a7a; border-style:solid; border-radius:4.25px; background-color:#7a7a7a; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertcancel_list:hover { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sc_image {  }";
          echo ".scButton_sc_image:hover {  }";
          echo ".scButton_sc_image:active {  }";
          echo ".scButton_sc_image_disabled {  }";
          echo ".scLink_default { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-size: 12px; color: #595959;  }";
          echo "</style>";
          echo "<table width=\"80%\" border=\"1\" height=\"117\">";
          echo "<tr>";
          echo "   <td bgcolor=\"\">";
          echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_cmlb_nfnd'] . "</font>";
          echo "  " . $this->root . $this->path_prod;
          echo "   </b></td>";
          echo " </tr>";
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan'])) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
               $btn_value = "" . $this->Ini->Nm_lang['lang_btns_back'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_value))
               {
                   $btn_value = sc_convert_encoding($btn_value, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
               $btn_hint = "" . $this->Ini->Nm_lang['lang_btns_back_hint'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_hint))
               {
                   $btn_hint = sc_convert_encoding($btn_hint, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
?>
                   <input type="button" id="sai" onClick="window.location='<?php echo $_SESSION['scriptcase']['nm_sc_retorno'] ?>'; return false" class="scButton_default" value="<?php echo $btn_value ?>" title="<?php echo $btn_hint ?>" style="vertical-align: middle;">

<?php
              } 
              else 
              { 
               $btn_value = "" . $this->Ini->Nm_lang['lang_btns_exit'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_value))
               {
                   $btn_value = sc_convert_encoding($btn_value, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
               $btn_hint = "" . $this->Ini->Nm_lang['lang_btns_exit_hint'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_hint))
               {
                   $btn_hint = sc_convert_encoding($btn_hint, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
?>
                   <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $btn_value ?>" title="<?php echo $btn_hint ?>" style="vertical-align: middle;">

<?php
              } 
          } 
          exit ;
      }

      $this->nm_ger_css_emb = true;
      $this->path_atual     = getcwd();
      $opsys = strtolower(php_uname());

// 
      include_once($this->path_aplicacao . "ventas_por_articulo_nuevo_erro.class.php"); 
      $this->Erro = new ventas_por_articulo_nuevo_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('ventas_por_articulo_nuevo'); 
// 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_fix.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->nm_data = new nm_data("es");
      include("../_lib/css/" . $this->str_schema_all . "_grid.php");
      $this->Tree_img_col    = trim($str_tree_col);
      $this->Tree_img_exp    = trim($str_tree_exp);
      $_SESSION['scriptcase']['nmamd'] = array();
      perfil_lib($this->path_libs);
      if (!isset($_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil']))
      {
          if(function_exists("nm_check_perfil_exists")) nm_check_perfil_exists($this->path_libs, $this->path_prod);
          $_SESSION['sc_session'][$this->sc_page]['SC_Check_Perfil'] = true;
      }
      if (function_exists("nm_check_pdf_server")) $this->server_pdf = nm_check_pdf_server($this->path_libs, $this->server_pdf);
      if (!isset($_SESSION['scriptcase']['sc_num_img']))
      { 
          $_SESSION['scriptcase']['sc_num_img'] = 1;
      } 
      $this->str_google_fonts= isset($str_google_fonts)?$str_google_fonts:'';
      $this->regionalDefault();
      $this->Str_btn_grid    = trim($str_button) . "/" . trim($str_button) . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".php";
      $this->Str_btn_css     = trim($str_button) . "/" . trim($str_button) . ".css";
      include($this->path_btn . $this->Str_btn_grid);
      $_SESSION['scriptcase']['erro']['str_schema_dir'] = $this->str_schema_all . "_error" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
      $this->sc_tem_trans_banco = false;
      if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "  </HEAD>\r\n";
              $SS_cod_html .= "   <body>\r\n";
          }
          else {
              $SS_cod_html .= "    <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n";
              $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_grid.css\"/>\r\n";
              $SS_cod_html .= "    <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\"/>\r\n";
              $SS_cod_html .= "  </HEAD>\r\n";
              $SS_cod_html .= "   <body class=\"scGridPage\">\r\n";
              $SS_cod_html .= "    <table align=\"center\"><tr><td style=\"padding: 0\"><div class=\"scGridBorder\">\r\n";
              $SS_cod_html .= "    <table class=\"scGridTabela\" width='100%' cellspacing=0 cellpadding=0><tr class=\"scGridFieldOdd\"><td class=\"scGridFieldOddFont\" style=\"padding: 15px 30px; text-align: center\">\r\n";
              $SS_cod_html .= $this->Nm_lang['lang_errm_expired_session'] . "\r\n";
              $SS_cod_html .= "     <form name=\"Fsession_redir\" method=\"post\"\r\n";
              $SS_cod_html .= "           target=\"_self\">\r\n";
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']);
          unset($_SESSION['sc_session']);
      }
      if (isset($SS_cod_html) && isset($_GET['nmgp_opcao']) && (substr($_GET['nmgp_opcao'], 0, 14) == "ajax_aut_comp_" || substr($_GET['nmgp_opcao'], 0, 13) == "ajax_autocomp"))
      {
          unset($_SESSION['sc_session']);
          $oJson = new Services_JSON();
          echo $oJson->encode("ss_time_out");
          exit;
      }
      elseif (isset($SS_cod_html) && ((isset($_POST['nmgp_opcao']) && substr($_POST['nmgp_opcao'], 0, 5) == "ajax_") || (isset($_GET['nmgp_opcao']) && substr($_GET['nmgp_opcao'], 0, 5) == "ajax_")))
      {
          unset($_SESSION['sc_session']);
          $this->Arr_result = array();
          $this->Arr_result['ss_time_out'] = true;
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      $this->nm_bases_access     = array("access", "ado_access", "ace_access");
      $this->nm_bases_db2        = array("db2", "db2_odbc", "odbc_db2", "odbc_db2v6", "pdo_db2_odbc", "pdo_ibm");
      $this->nm_bases_ibase      = array("ibase", "firebird", "pdo_firebird", "borland_ibase");
      $this->nm_bases_informix   = array("informix", "informix72", "pdo_informix");
      $this->nm_bases_mssql      = array("mssql", "ado_mssql", "adooledb_mssql", "odbc_mssql", "mssqlnative", "pdo_sqlsrv", "pdo_dblib", "azure_mssql", "azure_ado_mssql", "azure_adooledb_mssql", "azure_odbc_mssql", "azure_mssqlnative", "azure_pdo_sqlsrv", "azure_pdo_dblib", "googlecloud_mssql", "googlecloud_ado_mssql", "googlecloud_adooledb_mssql", "googlecloud_odbc_mssql", "googlecloud_mssqlnative", "googlecloud_pdo_sqlsrv", "googlecloud_pdo_dblib", "amazonrds_mssql", "amazonrds_ado_mssql", "amazonrds_adooledb_mssql", "amazonrds_odbc_mssql", "amazonrds_mssqlnative", "amazonrds_pdo_sqlsrv", "amazonrds_pdo_dblib");
      $this->nm_bases_mysql      = array("mysql", "mysqlt", "mysqli", "maxsql", "pdo_mysql", "azure_mysql", "azure_mysqlt", "azure_mysqli", "azure_maxsql", "azure_pdo_mysql", "googlecloud_mysql", "googlecloud_mysqlt", "googlecloud_mysqli", "googlecloud_maxsql", "googlecloud_pdo_mysql", "amazonrds_mysql", "amazonrds_mysqlt", "amazonrds_mysqli", "amazonrds_maxsql", "amazonrds_pdo_mysql");
      $this->nm_bases_postgres   = array("postgres", "postgres64", "postgres7", "pdo_pgsql", "azure_postgres", "azure_postgres64", "azure_postgres7", "azure_pdo_pgsql", "googlecloud_postgres", "googlecloud_postgres64", "googlecloud_postgres7", "googlecloud_pdo_pgsql", "amazonrds_postgres", "amazonrds_postgres64", "amazonrds_postgres7", "amazonrds_pdo_pgsql");
      $this->nm_bases_oracle     = array("oci8", "oci805", "oci8po", "odbc_oracle", "oracle", "pdo_oracle", "oraclecloud_oci8", "oraclecloud_oci805", "oraclecloud_oci8po", "oraclecloud_odbc_oracle", "oraclecloud_oracle", "oraclecloud_pdo_oracle", "amazonrds_oci8", "amazonrds_oci805", "amazonrds_oci8po", "amazonrds_odbc_oracle", "amazonrds_oracle", "amazonrds_pdo_oracle");
      $this->sqlite_version      = "old";
      $this->nm_bases_sqlite     = array("sqlite", "sqlite3", "pdosqlite");
      $this->nm_bases_sybase     = array("sybase", "pdo_sybase_odbc", "pdo_sybase_dblib");
      $this->nm_bases_vfp        = array("vfp");
      $this->nm_bases_odbc       = array("odbc");
      $this->nm_bases_progress     = array("pdo_progress_odbc", "progress");
      $this->nm_bases_all        = array_merge($this->nm_bases_access, $this->nm_bases_db2, $this->nm_bases_ibase, $this->nm_bases_informix, $this->nm_bases_mssql, $this->nm_bases_mysql, $this->nm_bases_postgres, $this->nm_bases_oracle, $this->nm_bases_sqlite, $this->nm_bases_sybase, $this->nm_bases_vfp, $this->nm_bases_odbc, $this->nm_bases_progress);
      $this->nm_font_ttf = array("ar", "ja", "pl", "ru", "sk", "thai", "zh_cn", "zh_hk", "cz", "el", "ko", "mk");
      $this->nm_ttf_arab = array("ar");
      $this->nm_ttf_jap  = array("ja");
      $this->nm_ttf_rus  = array("pl", "ru", "sk", "cz", "el", "mk");
      $this->nm_ttf_thai = array("thai");
      $this->nm_ttf_chi  = array("zh_cn", "zh_hk", "ko");
      $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQBiDQFGHIrwD5BqDMzGVcXKH5XCVoB/HQXGZSBqHAN7ZMXGDMBYHArCDWF/VoBiDcJUZSX7Z1BYHuFaDMvOV9FeV5X/VEBiHQBsZSBqD1rKHQFaHgveVkJqDWFGVoFGHQXsDuBqHAvCVWJsHgvOVIB/HEBmDoXGHQBsZSBOHANOHuFUHgrKVkJqDWBmVoFGDcXGZSFUHIrKHuFUHgrwVcXKDuFGVoBqD9BsZ1F7DSrYD5rqDMrYZSJ3V5B7ZuJsDcBiDuFaHIBeHQNUDMvsVcXKH5B3DoXGHQNwH9BqD1rwHQJsDMveHErCHEB3VoFGHQJeDuBqHAN7HuJwDMBOVcBUDurGDoXGHQBsZ1BOD1rKHuJwHgNOHENiHEB3DoF7D9XsDQJsDSBYV5FGHgNKDkBsDurGVEBiHQBiZ1BOD1zGZMFaDMveHENiDWB3VoFGHQNmH9BiHArYHuFUDMvmVcB/DWXKDoXGDcFYZSBqDSNOHuFUHgBeZSJ3V5B3VoFGHQFYH9FUHAveHuJwDMBOVcBUH5B7VoBqD9BsZ1F7DSrYD5rqDMrYZSJ3HEB7ZuJsHQNwZSBiHABYHuBqHgvOVIB/DWB3DoXGHQXGZSBqHIBOD5JeDMveVkJ3DuXKVoFGDcBiDuBqHAvCVWXGDMvmDkB/DuFGDoXGDcNmZSBqHAzGZMB/HgBeVkJqDWBmDoF7D9XsDQJsDSBYV5FGHgNKDkBsHEX/VEBiHQNwH9BOHAN7D5JwHgNKDkXKDWrGVoFGHQFYH9BiDSN7HQJwDMzGVcFeHEBmDoXGHQNmVINUHIBOZMBOHgBeDkB/H5FGVoFGHQNmH9FUHIvsV5BqDMrYVcBUH5XKVoBqD9BsZ1F7DSrYD5rqDMrYZSJGH5FYDoF7DcXOZSFGHAveV5FUHuBYVcFKDur/VoJwHQJmVIJsDSvmD5FaHgNOHEBUDWr/DoB/DcBwZSFGHANOV5FUHuNOV9FiDWXCHMFaD9JmZ1B/HIrwV5FaDErKDkBsV5FaHMJeDcBwDQFGD1veHQXGHgvsVcBOHEX7DoraHQFYH9FaHAvmZMJeHgvCZSJGDuFaZuBqD9NmZSFGHANOV5JwHuNODkFCH5B3VoraD9XOH9B/D1rwD5XGDEBeHEJGDWF/ZuFaDcJeZSX7HArYV5BqHgrKV9FiV5FGVoBqD9BsZ1F7DSrYD5rqDMrYZSJGH5FYDoF7DcXOZSX7HIrKV5JwHuzGDkFCH5XCVoJwD9BiZ1F7HArYD5XGDMBYHEJGDWF/DoBOD9NwZSFGD1BeD5JwHuzGVIFCDWF/DoraD9XOZSBqHArKV5FUDMrYZSXeV5FqHIJsDcBiZ9XGHAveD5BODMBOVcFeHEFYHMJeD9BiZSB/Z1NOHQNUDEBeVkJGDWXCHMX7DcBiDuFaD1veHuFaHuNOZSrCH5FqDoXGHQJmZ1FUZ1BeZMBqDMzGHEXeV5XCZuFaDcJeDQFGD1BeV5raHuzGVcFKV5X7VoX7DcNwH9B/HABYD5XGDEvsHEFiHEFqDoF7D9NmDQX7HIBeV5JwHgrYDkBOV5F/VEraDcJUZ1FaHANOD5FaHgvCVkJGDWF/VoJeD9NwDQFaHAveD5NUHgNKDkBOV5FYHMBiHQJmZ1F7Z1vmD5rqDEBOHArCDWBmZuB/HQNwZSBiHABYD5B/DMBYDkBsV5FGVEFGHQBqZ1FGDSvOZMFaDErKDkXKDuXKVoFGHQNmZSFUDSN7HuF7DMvmVcFKV5BmVoBqD9BsZkFGHArKV5FaDErKHENiV5FaDorqD9NwH9X7Z1rwD5NUHuBOVIBODWFYHMBiD9BsVIraD1rwV5X7HgBeHErsDWrGDoBOHQBiZ9XGD1vOV5JeDMrYZSJqDWXKVEX7HQJmZ1F7Z1vmD5rqDEBOHArCDWF/VoFGHQNwH9BiHArYHuNUDMBOVIBsDur/HMJwHQXGH9BqZ1NOHuBqHgrKVkJ3DWF/VoBiDcJUZSX7Z1BYHuFaDMvmVcBODuFqDoraD9JmZSB/HABYV5FUDMzGHEBUDWr/DoB/DcJUDQFaD1veD5JwHuNOVcFKDuX7VoB/DcJUZ1F7Z1BeHQJwDEBODkFeH5FYVoFGHQJKDQBqDSzGD5NUDMvOVcXeV5r/VEB/";
      $this->prep_conect();
      $this->conectDB();
      if (!in_array(strtolower($this->nm_tpbanco), $this->nm_bases_all))
      {
          echo "<tr>";
          echo "   <td bgcolor=\"\">";
          echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_dbcn_nspt'] . "</font>";
          echo "  " . $perfil_trab;
          echo "   </b></td>";
          echo " </tr>";
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan'])) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
                  echo "<a href='" . $_SESSION['scriptcase']['nm_sc_retorno'] . "' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_scriptcase8_WhiteSmoke_bvoltar.gif' title='" . $this->Nm_lang['lang_btns_rtrn_scrp_hint'] . "' align=absmiddle></a> \n" ; 
              } 
              else 
              { 
                  echo "<a href='$nm_url_saida' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_scriptcase8_WhiteSmoke_bsair.gif' title='" . $this->Nm_lang['lang_btns_exit_appl_hint'] . "' align=absmiddle></a> \n" ; 
              } 
          } 
          exit ;
      } 
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = ""; 
      }
   }

   function getRunningOS()
   {
       $aOSInfo = array();

       if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
       {
           $aOSInfo['os'] = 'win';
       }
       elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
       {
           $aOSInfo['os'] = 'linux-i386';
           if(strpos(strtolower(php_uname()), 'x86_64') !== FALSE) 
            {
               $aOSInfo['os'] = 'linux-amd64';
            }
       }
       elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
       {
           $aOSInfo['os'] = 'macos';
       }

       return $aOSInfo;
   }

   function prep_conect()
   {
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']) && $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil']) && $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']))
      {
          if (!isset($_GET['nmgp_opcao']) || ('pdf' != $_GET['nmgp_opcao'] && 'pdf_res' != $_GET['nmgp_opcao'])) {
              ob_start();
          } else {
              @ini_set('zlib.output_compression',0);
              $bufferSize = @ini_get('output_buffering');
              if ('' != $bufferSize) {
                  $bufferSize = min($bufferSize * 10, 65536);
                  echo str_repeat('&nbsp;', $bufferSize);
              }
              
          }
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_perfil'];
      }
      elseif (isset($_SESSION['scriptcase']['glo_perfil']) && !empty($_SESSION['scriptcase']['glo_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['glo_perfil'];
      }
      if (!empty($perfil_trab))
      {
          $_SESSION['scriptcase']['glo_senha_protect'] = "";
          carrega_perfil($perfil_trab, $this->path_libs, "S", $this->path_conf);
          if (empty($_SESSION['scriptcase']['glo_senha_protect']))
          {
              $nm_crit_perfil = true;
          }
      }
      else
      {
          $perfil_trab = $con_devel;
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['embutida_init']) 
      {
          if (!isset($_SESSION['fecc'])) 
          {
              $this->nm_falta_var .= "fecc; ";
          }
          if (!isset($_SESSION['fecc1'])) 
          {
              $this->nm_falta_var .= "fecc1; ";
          }
          if (!isset($_SESSION['condd'])) 
          {
              $this->nm_falta_var .= "condd; ";
          }
          if (!isset($_SESSION['centt'])) 
          {
              $this->nm_falta_var .= "centt; ";
          }
          if (!isset($_SESSION['lista_de_precios'])) 
          {
              $this->nm_falta_var .= "lista_de_precios; ";
          }
          if (!isset($_SESSION['categoria'])) 
          {
              $this->nm_falta_var .= "categoria; ";
          }
          if (!isset($_SESSION['grup'])) 
          {
              $this->nm_falta_var .= "grup; ";
          }
          if (!isset($_SESSION['marc'])) 
          {
              $this->nm_falta_var .= "marc; ";
          }
          if (!isset($_SESSION['arti'])) 
          {
              $this->nm_falta_var .= "arti; ";
          }
          if (!isset($_SESSION['vendedor'])) 
          {
              $this->nm_falta_var .= "vendedor; ";
          }
          if (!isset($_SESSION['agrupar'])) 
          {
              $this->nm_falta_var .= "agrupar; ";
          }
          if (!isset($_SESSION['linea_n'])) 
          {
              $this->nm_falta_var .= "linea_n; ";
          }
      }
// 
      if (!isset($_SESSION['scriptcase']['glo_tpbanco']))
      {
          if (!$nm_crit_perfil)
          {
              $this->nm_falta_var_db .= "glo_tpbanco; ";
          }
      }
      else
      {
          $this->nm_tpbanco = $_SESSION['scriptcase']['glo_tpbanco']; 
      }
      if (!isset($_SESSION['scriptcase']['glo_servidor']))
      {
          if (!$nm_crit_perfil)
          {
              $this->nm_falta_var_db .= "glo_servidor; ";
          }
      }
      else
      {
          $this->nm_servidor = $_SESSION['scriptcase']['glo_servidor']; 
      }
      if (!isset($_SESSION['scriptcase']['glo_banco']))
      {
          if (!$nm_crit_perfil)
          {
              $this->nm_falta_var_db .= "glo_banco; ";
          }
      }
      else
      {
          $this->nm_banco = $_SESSION['scriptcase']['glo_banco']; 
      }
      if (!isset($_SESSION['scriptcase']['glo_usuario']))
      {
          if (!$nm_crit_perfil)
          {
              $this->nm_falta_var_db .= "glo_usuario; ";
          }
      }
      else
      {
          $this->nm_usuario = $_SESSION['scriptcase']['glo_usuario']; 
      }
      if (!isset($_SESSION['scriptcase']['glo_senha']))
      {
          if (!$nm_crit_perfil)
          {
              $this->nm_falta_var_db .= "glo_senha; ";
          }
      }
      else
      {
          $this->nm_senha = $_SESSION['scriptcase']['glo_senha']; 
      }
      if (isset($_SESSION['scriptcase']['glo_database_encoding']))
      {
          $this->nm_database_encoding = $_SESSION['scriptcase']['glo_database_encoding']; 
      }
      $this->nm_arr_db_extra_args = array(); 
      if (isset($_SESSION['scriptcase']['glo_use_ssl']))
      {
          $this->nm_arr_db_extra_args['use_ssl'] = $_SESSION['scriptcase']['glo_use_ssl']; 
      }
      if (isset($_SESSION['scriptcase']['glo_mysql_ssl_key']))
      {
          $this->nm_arr_db_extra_args['mysql_ssl_key'] = $_SESSION['scriptcase']['glo_mysql_ssl_key']; 
      }
      if (isset($_SESSION['scriptcase']['glo_mysql_ssl_cert']))
      {
          $this->nm_arr_db_extra_args['mysql_ssl_cert'] = $_SESSION['scriptcase']['glo_mysql_ssl_cert']; 
      }
      if (isset($_SESSION['scriptcase']['glo_mysql_ssl_capath']))
      {
          $this->nm_arr_db_extra_args['mysql_ssl_capath'] = $_SESSION['scriptcase']['glo_mysql_ssl_capath']; 
      }
      if (isset($_SESSION['scriptcase']['glo_mysql_ssl_ca']))
      {
          $this->nm_arr_db_extra_args['mysql_ssl_ca'] = $_SESSION['scriptcase']['glo_mysql_ssl_ca']; 
      }
      if (isset($_SESSION['scriptcase']['glo_mysql_ssl_cipher']))
      {
          $this->nm_arr_db_extra_args['mysql_ssl_cipher'] = $_SESSION['scriptcase']['glo_mysql_ssl_cipher']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db2_autocommit']))
      {
          $this->nm_con_db2['db2_autocommit'] = $_SESSION['scriptcase']['glo_db2_autocommit']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db2_i5_lib']))
      {
          $this->nm_con_db2['db2_i5_lib'] = $_SESSION['scriptcase']['glo_db2_i5_lib']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db2_i5_naming']))
      {
          $this->nm_con_db2['db2_i5_naming'] = $_SESSION['scriptcase']['glo_db2_i5_naming']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db2_i5_commit']))
      {
          $this->nm_con_db2['db2_i5_commit'] = $_SESSION['scriptcase']['glo_db2_i5_commit']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db2_i5_query_optimize']))
      {
          $this->nm_con_db2['db2_i5_query_optimize'] = $_SESSION['scriptcase']['glo_db2_i5_query_optimize']; 
      }
      if (isset($_SESSION['scriptcase']['oracle_type']))
      {
          $this->nm_arr_db_extra_args['oracle_type'] = $_SESSION['scriptcase']['oracle_type']; 
      }
      if (isset($_SESSION['scriptcase']['glo_use_persistent']))
      {
          $this->nm_con_persistente = $_SESSION['scriptcase']['glo_use_persistent']; 
      }
      if (isset($_SESSION['scriptcase']['glo_use_schema']))
      {
          $this->nm_con_use_schema = $_SESSION['scriptcase']['glo_use_schema']; 
      }
      $this->date_delim  = "'";
      $this->date_delim1 = "'";
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_sybase))
      {
          $this->date_delim  = "";
          $this->date_delim1 = "";
      }
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_access))
      {
          $this->date_delim  = "#";
          $this->date_delim1 = "#";
      }
      if (isset($_SESSION['scriptcase']['glo_decimal_db']) && !empty($_SESSION['scriptcase']['glo_decimal_db']))
      {
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date1'];
      }
// 
      if (!empty($this->nm_falta_var) || !empty($this->nm_falta_var_db) || $nm_crit_perfil)
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:Arial, sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list:hover { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_default_list_disabled { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; filter: alpha(opacity=45); opacity:0.45; cursor:default;  }";
          echo ".scButton_default_list_selected { background-color:#ffffff; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858; padding:6px 52px 6px 15px; cursor:pointer; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_default_list:active { background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer; font-family:Arial, sans-serif; font-size:13px; text-decoration:none; color:#3C4858;  }";
          echo ".scButton_small { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:hover { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small:active { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_small_disabled { font-family:Arial, sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:default;  }";
          echo ".scButton_small_selected { font-family:Arial, sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; padding:3px 13px; cursor:pointer;  }";
          echo ".scButton_sweetalertok_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertok_list:hover { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertok { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok:hover { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#2b77c0; border-style:solid; border-radius:4.25px; background-color:#2b77c0; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok:active { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#266aab; border-style:solid; border-radius:4.25px; background-color:#266aab; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok_disabled { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=44); opacity:0.44; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertok_selected { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#266aab; border-style:solid; border-radius:4.25px; background-color:#266aab; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#aaa; border-style:solid; border-radius:4.25px; background-color:#aaa; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel:hover { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#999; border-style:solid; border-radius:4.25px; background-color:#999; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel:active { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#3085d6; border-style:solid; border-radius:4.25px; background-color:#3085d6; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_disabled { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#aaa; border-style:solid; border-radius:4.25px; background-color:#aaa; box-shadow:none; filter: alpha(opacity=44); opacity:0.44; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_selected { font-family:Arial, sans-serif; color:#fff; font-size:17px; font-weight:normal; text-decoration:none; border-width:0px; border-color:#7a7a7a; border-style:solid; border-radius:4.25px; background-color:#7a7a7a; box-shadow:none; filter: alpha(opacity=100); opacity:1; padding:9px 12px; cursor:pointer; transition:all 0.2s;  }";
          echo ".scButton_sweetalertcancel_list { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sweetalertcancel_list:hover { filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_sc_image {  }";
          echo ".scButton_sc_image:hover {  }";
          echo ".scButton_sc_image:active {  }";
          echo ".scButton_sc_image_disabled {  }";
          echo ".scLink_default { text-decoration: underline; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-size: 12px; color: #595959;  }";
          echo "</style>";
          echo "<table width=\"80%\" border=\"1\" height=\"117\">";
          if (empty($this->nm_falta_var_db))
          {
              if (!empty($this->nm_falta_var))
              {
                  echo "<tr>";
                  echo "   <td bgcolor=\"\">";
                  echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_glob'] . "</font>";
                  echo "  " . $this->nm_falta_var;
                  echo "   </b></td>";
                  echo " </tr>";
              }
              if ($nm_crit_perfil)
              {
                  echo "<tr>";
                  echo "   <td bgcolor=\"\">";
                  echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_dbcn_nfnd'] . "</font>";
                  echo "  " . $perfil_trab;
                  echo "   </b></td>";
                  echo " </tr>";
              }
          }
          else
          {
              echo "<tr>";
              echo "   <td bgcolor=\"\">";
              echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_dbcn_data'] . "</font></b>";
              echo "   </td>";
              echo " </tr>";
          }
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan'])) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
               $btn_value = "" . $this->Ini->Nm_lang['lang_btns_back'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_value))
               {
                   $btn_value = sc_convert_encoding($btn_value, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
               $btn_hint = "" . $this->Ini->Nm_lang['lang_btns_back_hint'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_hint))
               {
                   $btn_hint = sc_convert_encoding($btn_hint, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
?>
                   <input type="button" id="sai" onClick="window.location='<?php echo $_SESSION['scriptcase']['nm_sc_retorno'] ?>'; return false" class="scButton_default" value="<?php echo $btn_value ?>" title="<?php echo $btn_hint ?>" style="vertical-align: middle;">

<?php
              } 
              else 
              { 
               $btn_value = "" . $this->Ini->Nm_lang['lang_btns_exit'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_value))
               {
                   $btn_value = sc_convert_encoding($btn_value, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
               $btn_hint = "" . $this->Ini->Nm_lang['lang_btns_exit_hint'] . "";
               if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($btn_hint))
               {
                   $btn_hint = sc_convert_encoding($btn_hint, $_SESSION['scriptcase']['charset'], "UTF-8");
               }
?>
                   <input type="button" id="sai" onClick="window.location='<?php echo $nm_url_saida ?>'; return false" class="scButton_default" value="<?php echo $btn_value ?>" title="<?php echo $btn_hint ?>" style="vertical-align: middle;">

<?php
              } 
          } 
          exit ;
      }
      if (isset($_SESSION['scriptcase']['glo_db_master_usr']) && !empty($_SESSION['scriptcase']['glo_db_master_usr']))
      {
          $this->nm_usuario = $_SESSION['scriptcase']['glo_db_master_usr']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db_master_pass']) && !empty($_SESSION['scriptcase']['glo_db_master_pass']))
      {
          $this->nm_senha = $_SESSION['scriptcase']['glo_db_master_pass']; 
      }
      if (isset($_SESSION['scriptcase']['glo_db_master_cript']) && !empty($_SESSION['scriptcase']['glo_db_master_cript']))
      {
          $_SESSION['scriptcase']['glo_senha_protect'] = $_SESSION['scriptcase']['glo_db_master_cript']; 
      }
   }
   function conectDB()
   {
      global $glo_senha_protect;
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['embutida'])
      {
          if (substr($_POST['nmgp_opcao'], 0, 5) == "ajax_")
          {
              ob_start();
          } 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_ibase))
      {
          if (function_exists('ibase_timefmt'))
          {
              ibase_timefmt('%Y-%m-%d %H:%M:%S');
          } 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
          $this->Ibase_version = "old";
          if ($ibase_version = $this->Db->Execute("SELECT RDB\$GET_CONTEXT('SYSTEM','ENGINE_VERSION') AS \"Version\" FROM RDB\$DATABASE"))
          {
              if (isset($ibase_version->fields[0]) && substr($ibase_version->fields[0], 0, 1) > 2) {$this->Ibase_version = "new";}
          }
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_sybase))
      {
          $this->Db->fetchMode = ADODB_FETCH_BOTH;
          $this->Db->Execute("set dateformat ymd");
          $this->Db->Execute("set quoted_identifier ON");
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_db2))
      {
          $this->Db->fetchMode = ADODB_FETCH_NUM;
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_mssql))
      {
          $this->Db->Execute("set dateformat ymd");
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_oracle))
      {
          $this->Db->Execute("alter session set nls_date_format         = 'yyyy-mm-dd hh24:mi:ss'");
          $this->Db->Execute("alter session set nls_timestamp_format    = 'yyyy-mm-dd hh24:mi:ss'");
          $this->Db->Execute("alter session set nls_timestamp_tz_format = 'yyyy-mm-dd hh24:mi:ss'");
          $this->Db->Execute("alter session set nls_time_format         = 'hh24:mi:ss'");
          $this->Db->Execute("alter session set nls_time_tz_format      = 'hh24:mi:ss'");
          $this->Db->Execute("alter session set nls_numeric_characters  = '.,'");
          $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['embutida'])
      {
          if (substr($_POST['nmgp_opcao'], 0, 5) == "ajax_")
          {
              ob_end_clean();
          } 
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
       $_SESSION['scriptcase']['reg_conf']['num_group_digit']       = (isset($this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit']))       ?  $this->Nm_conf_reg[$this->str_conf_reg]['num_group_digit'] : "1";
       $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'] = (isset($this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'])) ?  $this->Nm_conf_reg[$this->str_conf_reg]['unid_mont_group_digit'] : "1";
   }
// 
   function sc_Include($path, $tp, $name)
   {
       if ((empty($tp) && empty($name)) || ($tp == "F" && !function_exists($name)) || ($tp == "C" && !class_exists($name)))
       {
           include_once($path);
       }
   } // sc_Include
   function sc_Sql_Protect($var, $tp, $conex="")
   {
       if (empty($conex) || $conex == "conn_mysql")
       {
           $TP_banco = $_SESSION['scriptcase']['glo_tpbanco'];
       }
       else
       {
           eval ("\$TP_banco = \$this->nm_con_" . $conex . "['tpbanco'];");
       }
       if ($tp == "date")
       {
           $delim  = "'";
           $delim1 = "'";
           if (in_array(strtolower($TP_banco), $this->nm_bases_access))
           {
               $delim  = "#";
               $delim1 = "#";
           }
           if (isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_sep_date1'];
           }
           return $delim . $var . $delim1;
       }
       else
       {
           return $var;
       }
   } // sc_Sql_Protect
   function sc_Date_Protect($val_dt)
   {
       $dd = substr($val_dt, 8, 2);
       $mm = substr($val_dt, 5, 2);
       $yy = substr($val_dt, 0, 4);
       $hh = (strlen($val_dt) > 10) ? substr($val_dt, 10) : "";
       if ($mm > 12) {
           $mm = 12;
       }
       $dd_max = 31;
       if ($mm == '04' || $mm == '06' || $mm == '09' || $mm == 11) {
           $dd_max = 30;
       }
       if ($mm == '02') {
           $dd_max = ($yy % 4 == 0) ? 29 : 28;
       }
       if ($dd > $dd_max) {
           $dd = $dd_max;
       }
       return $yy . "-" . $mm . "-" . $dd . $hh;
   }
	function appIsSsl() {
		if (isset($_SERVER['HTTPS'])) {
			if ('on' == strtolower($_SERVER['HTTPS'])) {
				return true;
			}
			if ('1' == $_SERVER['HTTPS']) {
				return true;
			}
		}

		if (isset($_SERVER['REQUEST_SCHEME'])) {
			if ('https' == $_SERVER['REQUEST_SCHEME']) {
				return true;
			}
		}

		if (isset($_SERVER['SERVER_PORT'])) {
			if ('443' == $_SERVER['SERVER_PORT']) {
				return true;
			}
		}

		return false;
	}
   function Get_Gb_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['ventas_por_articulo_nuevo']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
   }

   function GB_date_format($val, $format, $prefix, $conf_region="S", $mask="")
   {
           return $val;
   }
   function Get_arg_groupby($val, $format)
   {
       return $val; 
   }
   function Get_format_dimension($ind_ini, $ind_qb, $campo, $rs, $conf_region="S", $mask="")
   {
       $retorno    = array();
       $format     = $this->Get_Gb_date_format($ind_qb, $campo);
       $Prefix_dat = $this->Get_Gb_prefix_date_format($ind_qb, $campo);
       if (empty($format) || $rs->fields[$ind_ini] == "")
       {
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $rs->fields[$ind_ini];
           return $retorno;
       }
       if ($format == 'YYYYMMDDHHIISS')
       {
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($rs->fields[$ind_ini], $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYMMDDHHII')
       {
           $this->Ajust_fields($ind_ini, $rs, "1,2,3,4");
           $temp            = $rs->fields[$ind_ini] . "-" . $rs->fields[$ind_ini + 1] . "-" . $rs->fields[$ind_ini + 2] . " " . $rs->fields[$ind_ini + 3] . ":" . $rs->fields[$ind_ini + 4];
           $retorno['orig'] = $temp;
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYMMDDHH')
       {
           $this->Ajust_fields($ind_ini, $rs, "1,2,3");
           $temp            = $rs->fields[$ind_ini] . "-" . $rs->fields[$ind_ini + 1] . "-" . $rs->fields[$ind_ini + 2] . " " . $rs->fields[$ind_ini + 3];
           $retorno['orig'] = $temp;
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYMMDD2')
       {
           $this->Ajust_fields($ind_ini, $rs, "1,2");
           $temp            = $rs->fields[$ind_ini] . "-" . $rs->fields[$ind_ini + 1] . "-" . $rs->fields[$ind_ini + 2];
           $retorno['orig'] = $temp;
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYMM')
       {
           $this->Ajust_fields($ind_ini, $rs, "1");
           $temp            = $rs->fields[$ind_ini] . "-" . $rs->fields[$ind_ini + 1];
           $retorno['orig'] = $temp;
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYY')
       {
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($rs->fields[$ind_ini], $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'BIMONTHLY' || $format == 'QUARTER' || $format == 'FOURMONTHS' || $format == 'SEMIANNUAL' || $format == 'WEEK')
       {
           $temp            = (substr($rs->fields[$ind_ini], 0, 1) == 0) ? substr($rs->fields[$ind_ini], 1) : $rs->fields[$ind_ini];
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $Prefix_dat . $temp;
           return $retorno;
       }
       if ($format == 'DAYNAME'|| $format == 'YYYYDAYNAME')
       {
           if ($format == 'DAYNAME')
           {
               $retorno['orig'] = $rs->fields[$ind_ini];
               $ano             = "";
               $daynum          = $rs->fields[$ind_ini];
           }
           else
           {
               $retorno['orig'] = $rs->fields[$ind_ini] . $rs->fields[$ind_ini + 1];
               $ano             = " " . $rs->fields[$ind_ini];
               $daynum          = $rs->fields[$ind_ini + 1];
           }
           if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_access) || in_array(strtolower($this->nm_tpbanco), $this->nm_bases_oracle) || in_array(strtolower($this->nm_tpbanco), $this->nm_bases_mssql) || in_array(strtolower($this->nm_tpbanco), $this->nm_bases_db2) || in_array(strtolower($this->nm_tpbanco), $this->nm_bases_progress))
           {
               $daynum--;
           }
           if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_mysql))
           {
               $daynum = ($daynum == 6) ? 0 : $daynum + 1;
           }
           if ($daynum == 0) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_sund'] . $ano;
           }
           if ($daynum == 1) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_mond'] . $ano;
           }
           if ($daynum == 2) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_tued'] . $ano;
           }
           if ($daynum == 3) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_wend'] . $ano;
           }
           if ($daynum == 4) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_thud'] . $ano;
           }
           if ($daynum == 5) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_frid'] . $ano;
           }
           if ($daynum == 6) {
               $retorno['fmt'] = $Prefix_dat . $this->Nm_lang['lang_days_satd'] . $ano;
           }
           return $retorno;
       }
       if ($format == 'HH')
       {
           $this->Ajust_fields($ind_ini, $rs, "0");
           $temp            = "0000-00-00 " . $rs->fields[$ind_ini];
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'DD')
       {
           $this->Ajust_fields($ind_ini, $rs, "0");
           $temp            = "0000-00-" . $rs->fields[$ind_ini];
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'MM')
       {
           $this->Ajust_fields($ind_ini, $rs, "0");
           $temp            = "0000-" . $rs->fields[$ind_ini];
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYY')
       {
           $temp            = $rs->fields[$ind_ini];
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYHH')
       {
           $this->Ajust_fields($ind_ini, $rs, "1");
           $temp            = $rs->fields[$ind_ini] . "-00-00 " . $rs->fields[$ind_ini + 1];
           $retorno['orig'] = $rs->fields[$ind_ini] . $rs->fields[$ind_ini + 1];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       if ($format == 'YYYYDD')
       {
           $this->Ajust_fields($ind_ini, $rs, "1");
           $temp            = $rs->fields[$ind_ini] . "-00-" . $rs->fields[$ind_ini + 1];
           $retorno['orig'] = $rs->fields[$ind_ini] . $rs->fields[$ind_ini + 1];
           $retorno['fmt']  = $this->GB_date_format($temp, $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       elseif ($format == 'YYYYWEEK' || $format == 'YYYYBIMONTHLY' || $format == 'YYYYQUARTER' || $format == 'YYYYFOURMONTHS' || $format == 'YYYYSEMIANNUAL')
       {
           $temp            = (substr($rs->fields[$ind_ini + 1], 0, 1) == 0) ? substr($rs->fields[$ind_ini + 1], 1) : $rs->fields[$ind_ini + 1];
           $retorno['orig'] = $rs->fields[$ind_ini] . $rs->fields[$ind_ini + 1];
           $retorno['fmt']  = $Prefix_dat . $temp . " " . $rs->fields[$ind_ini];
           return $retorno;
       }
       if ($format == 'YYYYHH' || $format == 'YYYYDD')
       {
           $this->Ajust_fields($ind_ini, $rs, "1");
           $retorno['orig'] = $rs->fields[$ind_ini] . $rs->fields[$ind_ini + 1];
           $retorno['fmt']  = $rs->fields[$ind_ini] . $_SESSION['scriptcase']['reg_conf']['date_sep'] . $rs->fields[$ind_ini + 1];
           return $retorno;
       }
       elseif ($format == 'HHIISS')
       {
           $this->Ajust_fields($ind_ini, $rs, "0,1,2");
           $retorno['orig'] = $rs->fields[$ind_ini] . ":" . $rs->fields[$ind_ini + 1] . ":" . $rs->fields[$ind_ini + 2];
           $retorno['fmt']  = $this->GB_date_format("0000-00-00 " . $retorno['orig'], $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       elseif ($format == 'HHII')
       {
           $this->Ajust_fields($ind_ini, $rs, "0,1");
           $retorno['orig'] = $rs->fields[$ind_ini] . ":" . $rs->fields[$ind_ini + 1];
           $retorno['fmt']  = $this->GB_date_format("0000-00-00 " . $retorno['orig'], $format, $Prefix_dat, $conf_region, $mask);
           return $retorno;
       }
       else
       {
           $retorno['orig'] = $rs->fields[$ind_ini];
           $retorno['fmt']  = $rs->fields[$ind_ini];
           return $retorno;
       }
   }
   function Ajust_fields($ind_ini, &$rs, $parts)
   {
       $prep = explode(",", $parts);
       foreach ($prep as $ind)
       {
           $ind_ok = $ind_ini + $ind;
           $rs->fields[$ind_ok] = (int) $rs->fields[$ind_ok];
           if (strlen($rs->fields[$ind_ok]) == 1)
           {
               $rs->fields[$ind_ok] = "0" . $rs->fields[$ind_ok];
           }
       }
   }
   function Get_date_order_groupby($sql_def, $order, $format="", $order_old="")
   {
       $order      = " " . trim($order);
       $order_old .= (!empty($order_old)) ? ", " : "";
       return $order_old . $sql_def . $order;
   }
}
//===============================================================================
//
class ventas_por_articulo_nuevo_apl
{
   var $Ini;
   var $Erro;
   var $Db;
   var $Lookup;
   var $nm_location;
//
//----- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini = $this->Ini;
      $this->$modulo->Db = $this->Db;
      $this->$modulo->Erro = $this->Erro;
   }
//
//----- 
   function controle()
   {
      global $nm_saida, $nm_url_saida, $script_case_init, $glo_senha_protect;

      $this->Ini = new ventas_por_articulo_nuevo_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_por_articulo_nuevo']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['ventas_por_articulo_nuevo']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['ventas_por_articulo_nuevo']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['ventas_por_articulo_nuevo'];
          }
          elseif (isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']]))
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']] as $init => $resto)
              {
                  if ($this->Ini->sc_page == $init)
                  {
                      $this->sc_init_menu = $init;
                      break;
                  }
              }
          }
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['ventas_por_articulo_nuevo']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['ventas_por_articulo_nuevo']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('ventas_por_articulo_nuevo') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['ventas_por_articulo_nuevo']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "ventas_por_articulo_nuevo")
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
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['ventas_por_articulo_nuevo']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['ventas_por_articulo_nuevo']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['ventas_por_articulo_nuevo']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      $this->nm_data = new nm_data("es");
      $_SESSION['scriptcase']['sc_tab_meses']['int'] = array(
                                  $this->Ini->Nm_lang['lang_mnth_janu'],
                                  $this->Ini->Nm_lang['lang_mnth_febr'],
                                  $this->Ini->Nm_lang['lang_mnth_marc'],
                                  $this->Ini->Nm_lang['lang_mnth_apri'],
                                  $this->Ini->Nm_lang['lang_mnth_mayy'],
                                  $this->Ini->Nm_lang['lang_mnth_june'],
                                  $this->Ini->Nm_lang['lang_mnth_july'],
                                  $this->Ini->Nm_lang['lang_mnth_augu'],
                                  $this->Ini->Nm_lang['lang_mnth_sept'],
                                  $this->Ini->Nm_lang['lang_mnth_octo'],
                                  $this->Ini->Nm_lang['lang_mnth_nove'],
                                  $this->Ini->Nm_lang['lang_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_meses']['abr'] = array(
                                  $this->Ini->Nm_lang['lang_shrt_mnth_janu'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_febr'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_marc'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_apri'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_mayy'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_june'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_july'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_augu'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_sept'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_octo'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_nove'],
                                  $this->Ini->Nm_lang['lang_shrt_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_dias']['int'] = array(
                                  $this->Ini->Nm_lang['lang_days_sund'],
                                  $this->Ini->Nm_lang['lang_days_mond'],
                                  $this->Ini->Nm_lang['lang_days_tued'],
                                  $this->Ini->Nm_lang['lang_days_wend'],
                                  $this->Ini->Nm_lang['lang_days_thud'],
                                  $this->Ini->Nm_lang['lang_days_frid'],
                                  $this->Ini->Nm_lang['lang_days_satd']);
      $_SESSION['scriptcase']['sc_tab_dias']['abr'] = array(
                                  $this->Ini->Nm_lang['lang_shrt_days_sund'],
                                  $this->Ini->Nm_lang['lang_shrt_days_mond'],
                                  $this->Ini->Nm_lang['lang_shrt_days_tued'],
                                  $this->Ini->Nm_lang['lang_shrt_days_wend'],
                                  $this->Ini->Nm_lang['lang_shrt_days_thud'],
                                  $this->Ini->Nm_lang['lang_shrt_days_frid'],
                                  $this->Ini->Nm_lang['lang_shrt_days_satd']);
      $this->Db = $this->Ini->Db; 
      include_once($this->Ini->path_aplicacao . "ventas_por_articulo_nuevo_erro.class.php"); 
      $this->Erro      = new ventas_por_articulo_nuevo_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['contr_erro'] = 'on';
if (!isset($_SESSION['agrupar'])) {$_SESSION['agrupar'] = "";}
if (!isset($this->sc_temp_agrupar)) {$this->sc_temp_agrupar = (isset($_SESSION['agrupar'])) ? $_SESSION['agrupar'] : "";}
if (!isset($_SESSION['vendedor'])) {$_SESSION['vendedor'] = "";}
if (!isset($this->sc_temp_vendedor)) {$this->sc_temp_vendedor = (isset($_SESSION['vendedor'])) ? $_SESSION['vendedor'] : "";}
if (!isset($_SESSION['arti'])) {$_SESSION['arti'] = "";}
if (!isset($this->sc_temp_arti)) {$this->sc_temp_arti = (isset($_SESSION['arti'])) ? $_SESSION['arti'] : "";}
if (!isset($_SESSION['marc'])) {$_SESSION['marc'] = "";}
if (!isset($this->sc_temp_marc)) {$this->sc_temp_marc = (isset($_SESSION['marc'])) ? $_SESSION['marc'] : "";}
if (!isset($_SESSION['grup'])) {$_SESSION['grup'] = "";}
if (!isset($this->sc_temp_grup)) {$this->sc_temp_grup = (isset($_SESSION['grup'])) ? $_SESSION['grup'] : "";}
if (!isset($_SESSION['categoria'])) {$_SESSION['categoria'] = "";}
if (!isset($this->sc_temp_categoria)) {$this->sc_temp_categoria = (isset($_SESSION['categoria'])) ? $_SESSION['categoria'] : "";}
if (!isset($_SESSION['linea_n'])) {$_SESSION['linea_n'] = "";}
if (!isset($this->sc_temp_linea_n)) {$this->sc_temp_linea_n = (isset($_SESSION['linea_n'])) ? $_SESSION['linea_n'] : "";}
if (!isset($_SESSION['lista_de_precios'])) {$_SESSION['lista_de_precios'] = "";}
if (!isset($this->sc_temp_lista_de_precios)) {$this->sc_temp_lista_de_precios = (isset($_SESSION['lista_de_precios'])) ? $_SESSION['lista_de_precios'] : "";}
if (!isset($_SESSION['centt'])) {$_SESSION['centt'] = "";}
if (!isset($this->sc_temp_centt)) {$this->sc_temp_centt = (isset($_SESSION['centt'])) ? $_SESSION['centt'] : "";}
if (!isset($_SESSION['condd'])) {$_SESSION['condd'] = "";}
if (!isset($this->sc_temp_condd)) {$this->sc_temp_condd = (isset($_SESSION['condd'])) ? $_SESSION['condd'] : "";}
if (!isset($_SESSION['fecc1'])) {$_SESSION['fecc1'] = "";}
if (!isset($this->sc_temp_fecc1)) {$this->sc_temp_fecc1 = (isset($_SESSION['fecc1'])) ? $_SESSION['fecc1'] : "";}
if (!isset($_SESSION['fecc'])) {$_SESSION['fecc'] = "";}
if (!isset($this->sc_temp_fecc)) {$this->sc_temp_fecc = (isset($_SESSION['fecc'])) ? $_SESSION['fecc'] : "";}
 ini_set('memory_limit', '2G');
ini_set('max_execution_time', '0');
$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['contr_erro']='off';

$fec_i=$this->sc_temp_fecc;
$fec_f=$this->sc_temp_fecc1;
$conds=$this->sc_temp_condd;
$ccent = $this->sc_temp_centt;
$listadeprecios = $this->sc_temp_lista_de_precios;
$linea_n = $this->sc_temp_linea_n;

$categoria = $this->sc_temp_categoria;

$grupp = $this->sc_temp_grup;


$marc = $this->sc_temp_marc;
$artt = $this->sc_temp_arti;
$vendedor = $this->sc_temp_vendedor;
$agrupacion = $this->sc_temp_agrupar;

$ocultarGrupo = '';
$ocultarData1 = true;
$ocultarSubGrupo = '';
$ocultarData2 = true;
$ocultarMarca = '';
$ocultarData3 = true;

$textLeft = 'left !important;';
$textRight = 'left !important;';
$cont= 0;
$exportColumnas = '0,1,2,3,4,5,6';
$ban1 = 0;
$ban2 = 0;
$ban3 = 0;
$ban4 = 0;


if(!empty($agrupacion)) {
	$ocultarData1 = false;
	$ocultarData2 = false;
	$ocultarData3 = false;
	$ocultarGrupo     = 'style= "display:none"';
	$ocultarSubGrupo  = 'style= "display:none"';
	$ocultarMarca     = 'style= "display:none"';


	if(strpos($agrupacion, "1") !== false){
		$ocultarGrupo= '';
		$ocultarData1 =true;
		$cont = $cont+1;
		$ban1 = 1;
	}

	if(strpos($agrupacion, "2") !== false){
		$ocultarSubGrupo= '';
		$ocultarData2 = true;
		$cont = $cont+1;
		$ban2 = 1;
	} 

	if(strpos($agrupacion, "3") !== false){
		$ocultarMarca= '';
		$ocultarData3 = true;
		$cont = $cont+1;
		$ban3 = 1;
	}




	if($cont == 1) {
		$textRight = 'right !important;';
		$textLeft = 'right !important;';

		if($ban1 == 1) {
			$exportColumnas = '0,4,5,6,7';
		}

		if($ban2 == 1) {
			$exportColumnas = '1,4,5,6,7';
		}

		if($ban3 == 1) {
			$exportColumnas = '2,4,5,6,7';
		}

		if($ban4 == 1){
			$exportColumnas = '3,4,5,6,7';
		}

	} else if( $cont == 2) {

		$textRight = 'right !important;';
		$textLeft = 'left !important;';

		if($ban1 == 1 and $ban2 == 1) {
			$exportColumnas = '0,1,4,5,6,7';
		}


		if($ban1 == 1 and $ban3 == 1) {
			$exportColumnas = '0,2,4,5,6,7';
		}

		if($ban3 == 1 and $ban2 == 1) {
			$exportColumnas = '1,2,4,5,6,7';
		}


	} else {
		$textRight = 'right !important;';
		$textLeft = 'right !important;';
		$exportColumnas = '0,1,2,3,4,5,6,7';
	}
}


$fechas = '';
$articulo = '';
$centro_costo = '';
$subgrupos = '';
$marcas = '';

 
      $nm_select = "SELECT razonsocial FROM empresa_matriz LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_empresa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_empresa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_empresa = false;
          $this->ds_empresa_erro = $this->Db->ErrorMsg();
      } 
;

$empresa = !empty($this->ds_empresa ) ? $this->ds_empresa[0][0] : 'NOMBRE EMPRESA';

if($conds==1){
	$sqll = " >= '$fec_i' AND m.fecha_fact <  ('$fec_i' + INTERVAL 1 DAY)";
	$sqllb = " >= '$fec_i' AND b.fecha <  ('$fec_i' + INTERVAL 1 DAY)";

	$fechas = date('d/m/Y', strtotime($fec_i));
}else{
	$sqll = " >= '$fec_i' AND m.fecha_fact < ('$fec_f' + INTERVAL 1 DAY)";
	$sqllb = " >= '$fec_i' AND b.fecha < ('$fec_f' + INTERVAL 1 DAY)";

	$fechas = date('d/m/Y', strtotime($fec_i)) . " - " . date('d/m/Y', strtotime($fec_f));
}


if ($artt>0) {
	$sqllQ = " AND d.articulo = $artt ";
	$sqllQ1 = " AND v.articulo = $artt ";

	 
      $nm_select = "SELECT nombre FROM articulo WHERE idarticulo = $artt"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;
	$articulo = !empty($this->ds_articulo ) ? 'Artículo:' . $this->ds_articulo[0][0] : '';


} else {
	$sqllQ = " ";
	$sqllQ1 = " ";
}

$sqll1 = "";
$sqll2 = "";
$sql3 = "";

$sqlfil = "";

if($ccent>0){
	$sqll1 .= " AND d.centroc = $ccent ";
	$sqll2 .= " AND b.centro_costo = $ccent ";
	$sql3 .= " AND x.centro_costo = $ccent";

	 
      $nm_select = "SELECT razonsocial FROM centrocostos WHERE codigoempresa = $ccent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centrocosto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_centrocosto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centrocosto = false;
          $this->ds_centrocosto_erro = $this->Db->ErrorMsg();
      } 
;
	$centro_costo = !empty($this->ds_centrocosto ) ? 'Centro de costo: ' . $this->ds_centrocosto[0][0] : '';
}

$aux = "";
$aux2 = "";

if($linea_n > 0){
	 
      $nm_select = "SELECT CONCAT(' IN (',GROUP_CONCAT(codigoempresa),')') FROM centrocostos WHERE idmatriz=$linea_n"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->centroc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->centroc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->centroc = false;
          $this->centroc_erro = $this->Db->ErrorMsg();
      } 
;
	$aux = (!empty($this->centroc )) ? " and m.centrocost ".$this->centroc[0][0] : " and m.centrocost = 0";
	$aux2 = (!empty($this->centroc )) ? " and b.centro_costo ".$this->centroc[0][0] : " and b.centro_costo = 0";
}


if ($vendedor) {
	$sqll1 .= " AND m.usu_ventas = '$vendedor' ";
	$sqll2 .= " AND (SELECT fc.usu_ventas FROM factura_caja fc WHERE fc.id_t = b.factura) = '$vendedor' ";

}

if($categoria != "''"){
	$sqlfil .= " AND grupo IN ($categoria) ";
}


if($grupp != "''"){
	$sqlfil .= " AND subgrupo in ($grupp) ";
}


if ($marc != "''"){
	$sqlfil .= " AND marca IN ($marc) ";
}



$col_table = 4;
if($ccent > 0 && $artt > 0){
	$cond_agrupar = 'r.cc';
} 
if($ccent > 0 && $artt == 0 ){
	$cond_agrupar = 'r.cc, r.articulo';
}

if($ccent == 0 && $artt == 0){
	$cond_agrupar = 'r.articulo';
}

if($ccent == 0 && $artt > 0){
	$sql3 .= " AND x.centro_costo = r.cc";
	$col_table = 5;
	$cond_agrupar = 'r.cc, r.articulo';
}

$sql_art_id = "";
if(!empty($sqlfil)){
	$sql_art_id = "SELECT GROUP_CONCAT(idarticulo) FROM articulo WHERE 1 $sqlfil";

} else {
	$sql_art_id =  "SELECT GROUP_CONCAT(idarticulo) FROM articulo WHERE idarticulo = 0";
}


$qry_lista_precio = "";

$join_lista_precio_dev = "";
$qry_lista_precio_dev = "";
if ($listadeprecios) {
	$qry_lista_precio = " AND JSON_UNQUOTE(m.datos_adicionales->'$.lista_de_precio') = " . $listadeprecios;

	$join_lista_precio_dev = "JOIN factura_caja fc ON fc.id_t = b.factura";
	$qry_lista_precio_dev = "AND JSON_UNQUOTE(fc.datos_adicionales->'$.lista_de_precio') = " . $listadeprecios;
}



 
      $nm_select = $sql_art_id; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_filt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_filt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_filt = false;
          $this->ds_filt_erro = $this->Db->ErrorMsg();
      } 
;
$artfil1 = (!empty($this->ds_filt ) and !empty($this->ds_filt[0][0])) ?  " d.articulo IN (".$this->ds_filt[0][0].") AND " : '';
$artfil2 = (!empty($this->ds_filt ) and !empty($this->ds_filt[0][0])) ?  " v.articulo IN (".$this->ds_filt[0][0].") AND " : '';


     $nm_select = "SET lc_time_names = 'es_MX'"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;

$this->meses = "
	SELECT
        MONTH(m.fecha_fact),
       	MONTHNAME(m.fecha_fact)
    FROM 
		factura_caja m
    WHERE 
		(m.fecha_fact) $sqll $qry_lista_precio
    GROUP BY 
		MONTH(m.fecha_fact)
";

 
      $nm_select = $this->meses; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->meses = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->meses[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->meses = false;
          $this->meses_erro = $this->Db->ErrorMsg();
      } 
;


$contar=count($this->meses );

$cadena=',';
if (!empty($this->meses ) && $contar > 0) {
	for ($i = 0; $i < $contar; $i++) {
		$mes = $this->meses[$i][0];
		$nom = trim($this->meses[$i][1]);
		$cadena .= "SUM(CASE WHEN fec = $mes THEN (ROUND(r.vendidas,2)) - (ROUND(r.devueltas,2))  ELSE 0 end ) 'cant $nom',";
		$cadena .= "SUM(CASE WHEN fec = $mes THEN (ROUND(r.ventas,2)) - (ROUND(r.descuento,2)) - (ROUND(r.devolucion,2))  ELSE 0 END ) 'neto $nom',";
	}	
}

$cadena = rtrim($cadena, ',');

$sql_datos_table = "
	SELECT 
		(SELECT razonsocial FROM centrocostos WHERE codigoempresa =  r.cc ),
		(SELECT referencia_anter FROM articulo WHERE idarticulo=r.articulo),
		(SELECT nombre FROM articulo WHERE idarticulo=r.articulo),
		(SELECT COALESCE((SELECT m.marca FROM marcas m WHERE m.id_marcas=a.marca),'') FROM articulo a WHERE a.idarticulo=r.articulo) AS marc,
		(
			SELECT 
				SUM(x.cantidad) 
			FROM exist_cc_consolidado x 
			WHERE x.articulo = r.articulo $sql3
		) AS cant_consolidada,
		r.articulo
		$cadena
	FROM 
		(SELECT 
			d.articulo, 
			MONTH(m.fecha_fact) as fec,
			SUM(d.cant*d.cant_aux) as vendidas,
 			SUM((d.precio_venta)*d.cant) as ventas,
			SUM(d.cant*d.dscto_siniva_venta) as descuento,
			(0) as devueltas, 
			(0) as devolucion,
 			m.centrocost as cc,
			COALESCE(d.cant_aux,1) AS cant_au
 		FROM 
			factura_detalle_caja d JOIN factura_caja m ON((d.id_factura = m.id_t))
 		WHERE 
			$artfil1 m.estado !=2 $sqll1 $aux AND m.fecha_fact $sqll $sqllQ $qry_lista_precio
  		GROUP BY 
			d.articulo, m.centrocost, (m.fecha_fact) 

  		UNION ALL 

  		SELECT 
			v.articulo, 
  			MONTH(b.fecha) as fec,
 			(0) as vendidas,
 			(0) as ventas,
 			(0) as descuento, 
 			SUM(v.cant*v.cant_aux) as devueltas, 
 			SUM((v.precio_venta-v.dsctosiniva)*v.cant) as devolucion ,
 			b.centro_costo AS cc,
			COALESCE(v.cant_aux,1) AS cant_au
 		FROM 
			devolucion_venta_detalle v JOIN devolucion_venta b on((v.id_devolucion = b.id_t)) $join_lista_precio_dev
 		WHERE 
			$artfil2 b.estado=2 $sqll2 $aux2 and b.fecha $sqllb $sqllQ1 $qry_lista_precio_dev
  		GROUP BY 
  			b.centro_costo, v.articulo,month(b.fecha)) AS r 
	GROUP BY $cond_agrupar";

 
      $nm_select = $sql_datos_table; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;






?> 

<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<title>Reporte ventas por artículos</title>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link 
			  rel="stylesheet" 
			  type="text/css" 
			  href="https://cdn.datatables.net/v/dt/jq-3.3.1/jszip-2.5.0/dt-1.10.18/b-1.5.4/b-colvis-1.5.4/b-flash-1.5.4/b-html5-1.5.4/b-print-1.5.4/cr-1.5.0/fh-3.1.4/r-2.2.2/datatables.min.css"/>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
		<script 
				type="text/javascript"
				src="https://cdn.datatables.net/v/dt/jq-3.3.1/jszip-2.5.0/dt-1.10.18/b-1.5.4/b-colvis-1.5.4/b-flash-1.5.4/b-html5-1.5.4/b-print-1.5.4/cr-1.5.0/fh-3.1.4/r-2.2.2/datatables.min.js"></script>

		<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
		<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

		<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>


		<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/css/bootstrap4-toggle.min.css" rel="stylesheet">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

		<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.5.0/js/bootstrap4-toggle.min.js"></script>

		<link rel="stylesheet" href="https://unpkg.com/tippy.js@5/dist/backdrop.css" />


		<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'spinner_loader', 'css/spinner_loader.css'); ?>" />
		<script src="<?php echo sc_url_library('prj', 'spinner_loader', 'js/spinner_loader.js'); ?>"></script>

		<style type="text/css">
			* {
				font-family:'Play', sans-serif !important;
			}
			.titulo {
				margin-bottom: 15px;
				padding: 10px;
				border-bottom: 2px solid black;
			}
			.titulo h1 {
				font-family:'Play', sans-serif !important;
				font-size: 18px;
				text-align: center;
				font-weight: bold;
			}
			.tg  {
				border-collapse:collapse; border-spacing:0;
			}
			.tg td{
				font-family:'Play', sans-serif !important;
				font-size:13px;
				padding:10px 5px;
				border-style:solid;
				border-width:1px 0 0 0;
				overflow:hidden;
				word-break:normal;
				border-color:black;
			}
			.tg th{
				font-family:'Play', sans-serif !important;
				font-size:13px;
				font-weight:normal;
				padding:10px 5px;
				border-style:solid;
				border-width:0 0 1px 0;
				overflow:hidden;
				word-break:normal;
				border-color:#d0d0d0;
			}
			.tg .tg-lghr{
				border-color:#d0d0d0;
				text-align:center
			}
			.tg .tg-pj2w{
				background-color:#339ef5;
				color:#ffffff;
				border-color:#d0d0d0;
				text-align: center;
			}
			@media screen and (max-width: 767px) { 
				.tg {width: auto !important;}
				.tg col {width: auto !important;}
				.tg-wrap {overflow-x: auto;-webkit-overflow-scrolling: touch;}
			}
			.btnExport {
				background-color: #F5F5F5 !important;
				font-size: 11px !important;
				border: 1px solid #D8D8D8 !important;
				border-radius: 3px !important;
				height: 28px !important;
				vertical-align: middle !important;
				display: inline-block !important;
				text-shadow: 0px 1px 0px #FFF !important;
				color: #222 !important;
			}
			.btn-back {
				box-sizing: border-box;
				margin-right: 0.333em;
				margin-bottom: 0.333em;
				padding: 0.5em 1em;
				border: 1px solid #999;
				border-radius: 2px;
				cursor: pointer;
				font-size: 0.8em;
				font-weight: 500;
				color: black;
				white-space: nowrap;
				overflow: hidden;
				background-color: #e9e9e9;
				background-image: -webkit-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -moz-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -ms-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: -o-linear-gradient(top, #fff 0%, #e9e9e9 100%);
				background-image: linear-gradient(to bottom, #fff 0%, #e9e9e9 100%);
				filter: progid:DXImageTransform.Microsoft.gradient(GradientType=0,StartColorStr='white', EndColorStr='#e9e9e9');
				-webkit-user-select: none;
				-moz-user-select: none;
				-ms-user-select: none;
				user-select: none;
				text-decoration: none;
				outline: none;
			}
			.float-right { 
				float: right !important;
			}

			.text-left {text-align: left !important;}
			.text-right {text-align: right !important;}
			.text-center {text-align: center !important;}
			.text-bold {font-weight: bold !important;}

			#page-loader .loading-text {
				width: 10% !important;
				top: calc(64% - 3px) !important;
				left: calc(48% - 39px) !important;	
			}
			.btn-switch {
				margin-right: 5px;
				top: -2px;
				float: right !important;
			}

			#tableT2 td:nth-child(1) {
				text-align: left !important;
				padding-left: 30px;
			}
			#tableT2 td:nth-child(2) {
				text-align: <?php echo $textLeft ;?>;
				padding-left: 30px;
			}
			#tableT2 td:nth-child(3) {
				text-align: <?php echo $textRight ;?>;
				padding-left: 30px;
			}

			#tableT2 td:nth-child(4) {
				text-align: <?php echo $textRight ;?>;
				padding-left: 30px;
			}

			#tableT2 td:nth-child(5) {
				text-align: right !important;
				padding-left: 30px;
			}

			#tableT2 td:nth-child(6) {
				text-align: right !important;
				padding-left: 30px;
			}
			#tableT2 td:nth-child(7) {
				text-align: right !important;
				padding-left: 30px;
			}

			#tableT2 td:nth-child(8) {
				text-align: right !important;
				padding-left: 30px;
			}

			.title-cell {
				font-weight: bold;
				color: black;
			}

			.tippy-cell {
				color: black;
			}


		</style>
	</head>
	<body>
		<div id="page-loader">
			<span class="preloader-interior"></span>
			<div class="loading-text">Cargando ...<br>Por favor espere</div>
		</div>
		<div class="titulo">
			<h1>
				INFORME DE VENTAS POR ARTICULOS
				<small>
					<a href="../control_ventas_x_articulo" class="btn-back float-right">Volver</a>
				</small>
				<?php if(!empty($this->sc_temp_agrupar)): ?>
				<small>
					<input id="toggle-event" type="checkbox" checked data-toggle="toggle" data-size="sm" data-on="Resumen" data-off="Detalles">
				</small>
				<?php endif; ?>
			</h1>
			<h2 class="text-center">
				<small>Fecha: <?php echo $fechas; ?></small>
				<small><?php echo $centro_costo; ?></small><br>
				<small><?php echo $articulo; ?></small><br>
			</h2>
		</div>

		<div class="tg-wrap" id="tabla2">
			<table id="tableT2" class="tg display" style="width:100%">
				<thead>
					<tr>
						<th class="tg-pj2w text-left" <?php echo $ocultarGrupo; ?> >CATEGORIA</th>
						<th class="tg-pj2w text-left" <?php echo $ocultarSubGrupo; ?> >SUBCATEGORIA</th>
						<th class="tg-pj2w text-left" <?php echo $ocultarMarca; ?>>MARCA</th>
						<!-- 						< ?php echo $cadena_title_sede; ?> -->
						<th class='tg-pj2w text-left'>SEDE</th>
						<th class='tg-pj2w text-right sum'>CANTIDAD</th>
						<th class="tg-pj2w text-right sum">VENTAS</th>
						<th class="tg-pj2w text-right sum">DESCUENTO</th>
						<th class="tg-pj2w text-right sum">DEVOLUCION</th>
						<th class="tg-pj2w text-right sum">TOTAL</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<th class="tg-pj2w text-left" <?php echo $ocultarGrupo; ?>></th>
						<th class="tg-pj2w text-left" <?php echo $ocultarSubGrupo; ?>></th>
						<th class="tg-pj2w text-left" <?php echo $ocultarMarca; ?>></th>
						<!-- 						< ?php echo $cadena_footer_sede; ?> -->
						<th class='tg-pj2w text-left'></th>
						<th class='tg-pj2w text-right'>0</th>
						<th class="tg-pj2w text-right">0</th>
						<th class="tg-pj2w text-right">0</th>
						<th class="tg-pj2w text-right">0</th>
						<th class="tg-pj2w text-right">0</th>
					</tr>
				</tfoot> 
			</table>
		</div>


		<!--Start Tooltip-->
		<div class="tg-wrap" id="tabla1">
			<table id="tableT" class="tg display" style="width:100%">
				<thead>
					<tr>
						<th class="tg-pj2w" colspan="<?php echo $col_table ; ?>">RESUMEN VENTAS POR ARTÍCULOS</th>
						<?php if(!empty($this->meses )): ?>
						<?php foreach($this->meses  as $mes): ?>
						<th class="tg-pj2w" colspan="2"><?php echo strtoupper($mes[1]); ?></th>
						<?php endforeach; ?>
						<?php endif; ?>
						<th class="tg-pj2w" colspan="2">TOTAL</th>
					</tr>
					<tr>
						<!-- SI NO SE ESCOJE SEDE NI EL ARTICULO MOSTRAMOS LA COLUMNA SEDE -->
						<?php if($ccent == 0 && $artt > 0): ?>
						<th class="tg-pj2w text-left">Sede</th>
						<?php endif; ?>
						<th class="tg-pj2w text-left">Ref.</th>
						<th class="tg-pj2w text-left">Artículos</th>

						<th class="tg-pj2w text-right">Cant. actual</th>

						<th class="tg-pj2w text-left">Marca</th>
						<?php if(!empty($this->meses )): ?>
						<?php foreach($this->meses  as $mes): ?>
						<th class="tg-pj2w text-right sum2">Cant. <?php echo strtoupper(ucfirst(substr($mes[1], 0, 3))); ?></th>
						<th class="tg-pj2w text-right sum">Neto</th>
						<?php endforeach; ?>
						<?php endif; ?>
						<th class="tg-pj2w text-right sum2">Cantidad</th>
						<th class="tg-pj2w text-right sum">Neto</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($this->datos )): ?>
					<?php foreach($this->datos  as $item): ?>
					<?php
$item_total_cant = 0;
$item_total_neto = 0;
					?>
					<tr>
						<?php if($ccent == 0 && $artt > 0): ?>
						<td><?php echo $item[0]; ?></td>
						<?php endif; ?>
						<td><?php echo $item[1]; ?></td>
						<td><?php echo $item[2]; ?></td>


						<!--start tooltip-->
						<?php if($item[4] > 0): ?>
						<td class="text-right">
							<button class="ajax-tippy" data-id="<?php echo $item[5]; ?>" style="cursor: pointer; background: none; border: none; color: #007bff; text-decoration: underline;">
								<?php echo number_format($item[4], 2, '.', ','); ?>
							</button>
						</td>
						<?php else: ?>
						<td class="text-right"><?php echo number_format($item[4], 2, '.', ','); ?></td>
						<?php endif; ?>


						<!--end tooltip-->



						<td><?php echo $item[3]; ?></td>
						<!-- 						< ?php for($i = 5; $i < count($item); $i++): ?> -->
						<?php for($i = 6; $i < count($item); $i++): ?>
						<?php
$item_total_neto += $i % 2 == 0 ? $item[$i] : 0;
$item_total_cant += $i % 2 != 0 ? $item[$i] : 0;
						?>
						<td class="text-right"><?php echo number_format($item[$i], 2,'.', ','); ?></td>
						<?php endfor; ?>
						<!-- 						<td class="text-right">< ?php echo number_format($item_total_cant, 2, '.', ','); ?></td> 
<td class="text-right">< ?php echo number_format($item_total_neto, 2, '.', ','); ?></td> -->
						<td class="text-right"><?php echo number_format($item_total_cant, 2, '.', ','); ?></td> 
						<td class="text-right"><?php echo number_format($item_total_neto, 2, '.', ','); ?></td>
					</tr>
					<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
				<tfoot>
					<tr class="total tg-pj2w">
						<th class="text-left" style="font-size: 14px;" colspan="<?php echo $col_table ;?>">TOTALES: </th>
						<?php if(!empty($this->meses )): ?>
						<?php foreach($this->meses  as $mes): ?>
						<th class="text-right" style="font-size: 15px;">0</th>
						<th class="text-right" style="font-size: 15px;">0</th>
						<?php endforeach; ?>
						<?php endif; ?>
						<th class="text-right" style="font-size: 15px;">0</th>
						<th class="text-right" style="font-size: 15px;">0</th>
					</tr>
				</tfoot>
			</table>
		</div>
		<!--End Tooltip-->

		<script>
			$(document).ready(function() {

				$('#tabla2').hide();
				$(".toggle.btn.btn-primary.btn-sm").addClass("btn-switch");


				function renderDetalle(detalles) {
					var detalleHtml = '<div class="tg-wrap">';

					detalleHtml += '<table class="tg display">';
					detalleHtml += '<thead>';

					detalleHtml += '<tr>';
					detalleHtml += '<th class="text-center title-cell" colspan="2">CANTIDADES X SEDES</th>';
					detalleHtml += '</tr>';

					detalleHtml += '<tr>';
					detalleHtml += '<th class="tg-pj2w text-left">SEDE</th>';
					detalleHtml += '<th class="tg-pj2w text-right">CANT</th>';
					detalleHtml += '</tr>';
					detalleHtml += '</thead>';
					detalleHtml += '<tbody>';

					var totalCant = 0;

					detalles.forEach(element => {
						detalleHtml += '<tr>';
						detalleHtml += '<td class="tippy-cell text-left">'+element.sede+'</td>';
						detalleHtml += '<td class="tippy-cell text-right">'+formatNumber1(parseFloat(element.cantidad))+'</td>';
						detalleHtml += '</tr>';

						totalCant += parseFloat(element.cantidad);

					});

					detalleHtml += '</tbody>';

					detalleHtml += '<tfoot>';				
					detalleHtml += '<tr>';
					detalleHtml += '<th class="tg-pj2w text-left">TOTAL</th>';
					detalleHtml += '<th class="tg-pj2w text-right">'+formatNumber1(totalCant)+'</th>';					
					detalleHtml += '</tr>';						
					detalleHtml += '</tfoot>';					
					detalleHtml += '</table>';
					detalleHtml += '</div>';

					return detalleHtml;
				}

				var tabla1 = $('#tableT').DataTable( {
					"paging":   false,
					fixedHeader: true,
					dom: 'Bfrtip',
					columnDefs: [
						{
							targets: 1,
							className: 'noVis'
						}
					],
					"language": {
						"url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
					},
					buttons: [
						{
							text: 'Columnas visibles',
							extend: 'colvis',
							columns: ':not(.noVis)',
							className: 'btnExport'
						},
						{ 
							extend: 'copyHtml5',
							text: 'Copiar al portapapeles',
							footer: true, 
							className: 'btnExport' 
						},
						{ 
							extend: 'excelHtml5',
							title: '<?php echo $empresa; ?> - INFORME DE VENTAS POR ARTICULOS',
							messageTop: '<?php echo 'Fecha: ' . $fechas .' '. $centro_costo . ' ' . $articulo ; ?>',
							footer: true, 
							className: 'btnExport'
						},
						{ 
							extend: 'csvHtml5', 
							title: 'reporte_venta_x_articulos',
							footer: true, 
							className: 'btnExport' 
						},
						{ 
							extend: 'pdfHtml5', 
							title: '<?php echo $empresa; ?> - INFORME DE VENTAS POR ARTICULOS',
							messageTop: '<?php echo 'Fecha: ' . $fechas .' '. $centro_costo . ' ' . $articulo; ?>',
							footer: true, 
							orientation: 'landscape', 
							pageSize: 'LEGAL', 
							className: 'btnExport' 
						},
						{
							extend: 'print',
							text: 'Imprimir',
							autoPrint: false,
							footer: true, 
							className: 'btnExport' 
						}
					],
					"footerCallback": function ( row, data, start, end, display ) {
						var api = this.api(), data;

						var intVal = function ( i ) {
							return typeof i === 'string' ?
								i.replace(/[\$,]/g, '')*1 :
							typeof i === 'number' ?
								i : 0;
						};


						api.columns('.sum', { page: 'current'}).every( function () {
							var sum = this
							.data()
							.reduce( function (a, b) {
								return intVal(a) + intVal(b);
							}, 0 );

							this.footer().innerHTML = formatNumber.new(sum, "$");
						} );

						api.columns('.sum2', { page: 'current'}).every( function () {
							var sum = this
							.data()
							.reduce( function (a, b) {
								return intVal(a) + intVal(b);
							}, 0 );

							this.footer().innerHTML = formatNumber.new(sum, "");
						} );
					}


				} );

				$('.ajax-tippy').each(function () {
					const el = this; 
					const $el = $(this); 

					tippy(el, {
						content: 'Cargando...',
						allowHTML: true,
						interactive: true,
						placement: 'right',
						onShow(instance) {
							const articuloId = $el.data('id');

							fetch('../Ventas_x_Articulo_new_service/index.php', {
								method: 'POST',
								headers: {
									'Content-Type': 'application/json'
								},
								body: JSON.stringify({
									type: 'OBTENER_CANT_VTA_SEDE',
									idarticulo: articuloId
								})
							})
								.then(res => {
								if (!res.ok) throw new Error('Error en la respuesta del servidor');
								return res.json();
							})
								.then(response => {
								instance.setContent(renderDetalle(response));
							})
								.catch(error => {
								instance.setContent(`❌ Error: $$error_message `);
								console.error(error);
							});
						}
					});	



				});

				let agrupacion = "<?php echo $agrupacion; ?>";

				var table2 = $('#tableT2').DataTable( {
					"serverSide" : true,
					"processing" : true,
					"ajax": {
						"type": "POST",
						"url": "../Ventas_x_Articulo_new_service/index.php",
						"data": {
							fecha:     "<?php echo $fec_i; ?>",
							fechaFin:  "<?php echo $fec_f; ?>",
							vendedor:  "<?php echo $vendedor; ?>",
							centro:    "<?php echo $ccent; ?>",
							grupo:     "<?php echo $grupp; ?>",
							categoria: "<?php echo $categoria; ?>",
							marca:     "<?php echo $marc; ?>",
							articulo:  "<?php echo $artt; ?>",
							cond:      "<?php echo $conds; ?>",
							agrupar:   "<?php echo $agrupacion; ?>",
							linea_n: "<?php echo $linea_n; ?>",

						}

					},
					"info": true,
					"fixedHeader": true,
					"dom": 'Bfrtip',
					"columnDefs": [
						{
							targets: 1,
							className: 'noVis', 
						}

					],
					"language": {
						"url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json",
						buttons: {
							pageLength: {
								_: "Ver %d filas",
								'-1': "Ver todo"
							}
						}
					},
					"lengthMenu": [[50, 100, 200, 500, 1000, 2000, 3000], [50, 100, 200, 500, 1000, 2000, 3000]],
					"pageLength": 500,
					"columns": [

						{ data: 'grupo',  visible: '<?php echo $ocultarData1; ?>'},
						{ data: 'subgrupo',  visible: '<?php echo $ocultarData2; ?>'},
						{ data: 'marca',  visible: '<?php echo  $ocultarData3; ?>'},
						{ data: 'sede', searchable:false, orderable:false, visible: (agrupacion == 4) },
						{ data: 'cantidad', searchable:false, orderable:false},
						{ data: 'ventas', searchable: false },
						{ data: 'descuento', searchable: false },
						{ data: 'devolucion', searchable: false },
						{ data: 'total', searchable: false},
					],

					"columnDefs": [
						{
							"render": $.fn.dataTable.render.number(',', '.', 2),
							"targets": [4,5,6,7,8]
						}     		
					],
					"buttons": [
						{
							extend: 'pageLength',
							className: 'btnExport'
						},
						{ 
							extend: 'copyHtml5',
							text: 'Copiar al portapapeles',
							footer: true, 
							className: 'btnExport' 
						},
						{ 
							extend: 'excelHtml5',
							exportOptions: {
								columns: [<?php echo $exportColumnas; ?>],
							},
							title: 'cotizaciones',
							footer: true, 
							className: 'btnExport',
							autoFilter: true
						},
						{ 
							extend: 'csvHtml5', 
							title: 'cotizaciones',
							footer: true, 
							className: 'btnExport'
						},
						{ 
							extend: 'pdfHtml5', 
							title: 'cotizaciones',
							footer: true, 
							orientation: 'landscape', 
							pageSize: 'LEGAL', 
							className: 'btnExport'
						},
						{
							extend: 'print',
							text: 'Imprimir',
							autoPrint: false,
							footer: true, 
							className: 'btnExport' 
						}
					],


					"footerCallback": function ( row, data, start, end, display ) {
						var api = this.api(), data;

						api.columns('.sum', { page: 'current'}).every( function () {
							var sum = this
							.data()
							.reduce( function (a, b) {
								return unformatNumber(a) + unformatNumber(b);
							}, 0 );

							this.footer().innerHTML = formatNumber1(sum);
						});
					},
				});

				$('#toggle-event').change(function() {
					if ($(this).prop('checked')) {
						tabla1.fixedHeader.enable();
						table2.fixedHeader.disable();

						$('#tabla1').css("display","block");
						$('#tabla2').css("display","none");

					} else {
						tabla1.fixedHeader.disable();
						table2.fixedHeader.enable();

						$('#tabla1').css("display","none");
						$('#tabla2').css("display","block");

					}
				});

			} );


			function formatNumber1(i) {
				return i.toFixed(2).replace(',', '.').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');
			}

			function unformatNumber (i) {
				return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0;
			}



			var formatNumber = {
				separador: ",",
				sepDecimal: '.',
				simbol: '', 

				formatear: function (num) {
					num = parseFloat(num).toFixed(2);
					num += '';

					var splitStr = num.split('.');
					var splitLeft = splitStr[0];
					var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
					var regx = /(\d+)(\d{3})/;

					while (regx.test(splitLeft)) {
						splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
					}

					return this.simbol + splitLeft + splitRight;
				},

				new: function(num, simbol) {
					this.simbol = simbol || '';
					return this.formatear(num);
				}
			}

		</script>
	</body>
	<script src="https://unpkg.com/popper.js@1"></script>
	<script src="https://unpkg.com/tippy.js@5"></script>
</html>

<?php
if (isset($this->sc_temp_fecc)) {$_SESSION['fecc'] = $this->sc_temp_fecc;}
if (isset($this->sc_temp_fecc1)) {$_SESSION['fecc1'] = $this->sc_temp_fecc1;}
if (isset($this->sc_temp_condd)) {$_SESSION['condd'] = $this->sc_temp_condd;}
if (isset($this->sc_temp_centt)) {$_SESSION['centt'] = $this->sc_temp_centt;}
if (isset($this->sc_temp_lista_de_precios)) {$_SESSION['lista_de_precios'] = $this->sc_temp_lista_de_precios;}
if (isset($this->sc_temp_linea_n)) {$_SESSION['linea_n'] = $this->sc_temp_linea_n;}
if (isset($this->sc_temp_categoria)) {$_SESSION['categoria'] = $this->sc_temp_categoria;}
if (isset($this->sc_temp_grup)) {$_SESSION['grup'] = $this->sc_temp_grup;}
if (isset($this->sc_temp_marc)) {$_SESSION['marc'] = $this->sc_temp_marc;}
if (isset($this->sc_temp_arti)) {$_SESSION['arti'] = $this->sc_temp_arti;}
if (isset($this->sc_temp_vendedor)) {$_SESSION['vendedor'] = $this->sc_temp_vendedor;}
if (isset($this->sc_temp_agrupar)) {$_SESSION['agrupar'] = $this->sc_temp_agrupar;}
$_SESSION['scriptcase']['ventas_por_articulo_nuevo']['contr_erro'] = 'off'; 
//--- 
       $this->Db->Close(); 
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
       if (isset($this->redir_modal) && !empty($this->redir_modal))
       {
?>
        <script type="text/javascript">
          var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
          var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
          var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
        </script>
                <script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></script>
                <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
                <script type="text/javascript"><?php echo $this->redir_modal ?></script>
<?php
       } 
       exit;
   } 
   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
} 
// 
//======= =========================
   if (!function_exists("NM_is_utf8"))
   {
       include_once("../_lib/lib/php/nm_utf8.php");
   }
   if (!function_exists("SC_dir_app_ini"))
   {
       include_once("../_lib/lib/php/nm_ctrl_app_name.php");
   }
   SC_dir_app_ini('gestion_erp');
   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['contr_erro'] = 'off';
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
            nm_limpa_str_ventas_por_articulo_nuevo($nmgp_val);
            $nmgp_val = NM_decode_input($nmgp_val);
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
            nm_limpa_str_ventas_por_articulo_nuevo($nmgp_val);
            $nmgp_val = NM_decode_input($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "ventas_por_articulo_nuevo") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['ventas_por_articulo_nuevo']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["fecc"])) 
   {
       $_SESSION["fecc"] = $_POST["fecc"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc"]);
   }
   if (isset($_GET["fecc"])) 
   {
       $_SESSION["fecc"] = $_GET["fecc"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc"]);
   }
   if (!isset($_SESSION["fecc"])) 
   {
       $_SESSION["fecc"] = "";
   }
   if (isset($_POST["fecc1"])) 
   {
       $_SESSION["fecc1"] = $_POST["fecc1"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc1"]);
   }
   if (isset($_GET["fecc1"])) 
   {
       $_SESSION["fecc1"] = $_GET["fecc1"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc1"]);
   }
   if (!isset($_SESSION["fecc1"])) 
   {
       $_SESSION["fecc1"] = "";
   }
   if (isset($_POST["condd"])) 
   {
       $_SESSION["condd"] = $_POST["condd"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["condd"]);
   }
   if (isset($_GET["condd"])) 
   {
       $_SESSION["condd"] = $_GET["condd"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["condd"]);
   }
   if (!isset($_SESSION["condd"])) 
   {
       $_SESSION["condd"] = "";
   }
   if (isset($_POST["centt"])) 
   {
       $_SESSION["centt"] = $_POST["centt"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["centt"]);
   }
   if (isset($_GET["centt"])) 
   {
       $_SESSION["centt"] = $_GET["centt"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["centt"]);
   }
   if (!isset($_SESSION["centt"])) 
   {
       $_SESSION["centt"] = "";
   }
   if (isset($_POST["lista_de_precios"])) 
   {
       $_SESSION["lista_de_precios"] = $_POST["lista_de_precios"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["lista_de_precios"]);
   }
   if (isset($_GET["lista_de_precios"])) 
   {
       $_SESSION["lista_de_precios"] = $_GET["lista_de_precios"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["lista_de_precios"]);
   }
   if (!isset($_SESSION["lista_de_precios"])) 
   {
       $_SESSION["lista_de_precios"] = "";
   }
   if (isset($_POST["categoria"])) 
   {
       $_SESSION["categoria"] = $_POST["categoria"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["categoria"]);
   }
   if (isset($_GET["categoria"])) 
   {
       $_SESSION["categoria"] = $_GET["categoria"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["categoria"]);
   }
   if (!isset($_SESSION["categoria"])) 
   {
       $_SESSION["categoria"] = "";
   }
   if (isset($_POST["grup"])) 
   {
       $_SESSION["grup"] = $_POST["grup"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["grup"]);
   }
   if (isset($_GET["grup"])) 
   {
       $_SESSION["grup"] = $_GET["grup"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["grup"]);
   }
   if (!isset($_SESSION["grup"])) 
   {
       $_SESSION["grup"] = "";
   }
   if (isset($_POST["marc"])) 
   {
       $_SESSION["marc"] = $_POST["marc"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["marc"]);
   }
   if (isset($_GET["marc"])) 
   {
       $_SESSION["marc"] = $_GET["marc"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["marc"]);
   }
   if (!isset($_SESSION["marc"])) 
   {
       $_SESSION["marc"] = "";
   }
   if (isset($_POST["arti"])) 
   {
       $_SESSION["arti"] = $_POST["arti"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["arti"]);
   }
   if (isset($_GET["arti"])) 
   {
       $_SESSION["arti"] = $_GET["arti"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["arti"]);
   }
   if (!isset($_SESSION["arti"])) 
   {
       $_SESSION["arti"] = "";
   }
   if (isset($_POST["vendedor"])) 
   {
       $_SESSION["vendedor"] = $_POST["vendedor"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["vendedor"]);
   }
   if (isset($_GET["vendedor"])) 
   {
       $_SESSION["vendedor"] = $_GET["vendedor"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["vendedor"]);
   }
   if (!isset($_SESSION["vendedor"])) 
   {
       $_SESSION["vendedor"] = "";
   }
   if (isset($_POST["agrupar"])) 
   {
       $_SESSION["agrupar"] = $_POST["agrupar"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["agrupar"]);
   }
   if (isset($_GET["agrupar"])) 
   {
       $_SESSION["agrupar"] = $_GET["agrupar"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["agrupar"]);
   }
   if (!isset($_SESSION["agrupar"])) 
   {
       $_SESSION["agrupar"] = "";
   }
   if (isset($_POST["linea_n"])) 
   {
       $_SESSION["linea_n"] = $_POST["linea_n"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["linea_n"]);
   }
   if (isset($_GET["linea_n"])) 
   {
       $_SESSION["linea_n"] = $_GET["linea_n"];
       nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["linea_n"]);
   }
   if (!isset($_SESSION["linea_n"])) 
   {
       $_SESSION["linea_n"] = "";
   }
   if (!empty($glo_perfil))  
   { 
      $_SESSION['scriptcase']['glo_perfil'] = $glo_perfil;
   }   
   if (isset($glo_servidor)) 
   {
       $_SESSION['scriptcase']['glo_servidor'] = $glo_servidor;
   }
   if (isset($glo_banco)) 
   {
       $_SESSION['scriptcase']['glo_banco'] = $glo_banco;
   }
   if (isset($glo_tpbanco)) 
   {
       $_SESSION['scriptcase']['glo_tpbanco'] = $glo_tpbanco;
   }
   if (isset($glo_usuario)) 
   {
       $_SESSION['scriptcase']['glo_usuario'] = $glo_usuario;
   }
   if (isset($glo_senha)) 
   {
       $_SESSION['scriptcase']['glo_senha'] = $glo_senha;
   }
   if (isset($glo_senha_protect)) 
   {
       $_SESSION['scriptcase']['glo_senha_protect'] = $glo_senha_protect;
   }
   if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
   {
       $script_case_init = "";
   }
   if (!isset($script_case_init) || empty($script_case_init))
   {
       $script_case_init = rand(2, 10000);
   }
   $salva_iframe = false;
   if (isset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "ventas_por_articulo_nuevo";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'ventas_por_articulo_nuevo' || $achou)
                {
                    unset($_SESSION['sc_session'][$script_case_init][$nome_apl]);
                    if (!empty($_SESSION['sc_session'][$script_case_init][$nome_apl]))
                    {
                        $achou = true;
                    }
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
        $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('ventas_por_articulo_nuevo' == $sReferer || 'ventas_por_articulo_nuevo_' == substr($sReferer, 0, 26))
       {
           $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'ventas_por_articulo_nuevo')
   {
       $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['ventas_por_articulo_nuevo']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/ventas_por_articulo_nuevo_erro.php");
   }
   if (!empty($nmgp_parms)) 
   { 
       $nmgp_parms = str_replace("@aspass@", "'", $nmgp_parms);
       $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
       $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
       $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
       $todo  = explode("?@?", $todox);
       $ix = 0;
       while (!empty($todo[$ix]))
       {
            $cadapar = explode("?#?", $todo[$ix]);
            if (1 < sizeof($cadapar))
            {
                if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                {
                    $cadapar[0] = substr($cadapar[0], 11);
                    $cadapar[1] = $_SESSION[$cadapar[1]];
                }
                nm_limpa_str_ventas_por_articulo_nuevo($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($fecc)) 
       {
           $_SESSION['fecc'] = $fecc;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc"]);
       }
       if (isset($fecc1)) 
       {
           $_SESSION['fecc1'] = $fecc1;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["fecc1"]);
       }
       if (isset($condd)) 
       {
           $_SESSION['condd'] = $condd;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["condd"]);
       }
       if (isset($centt)) 
       {
           $_SESSION['centt'] = $centt;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["centt"]);
       }
       if (isset($lista_de_precios)) 
       {
           $_SESSION['lista_de_precios'] = $lista_de_precios;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["lista_de_precios"]);
       }
       if (isset($categoria)) 
       {
           $_SESSION['categoria'] = $categoria;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["categoria"]);
       }
       if (isset($grup)) 
       {
           $_SESSION['grup'] = $grup;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["grup"]);
       }
       if (isset($marc)) 
       {
           $_SESSION['marc'] = $marc;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["marc"]);
       }
       if (isset($arti)) 
       {
           $_SESSION['arti'] = $arti;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["arti"]);
       }
       if (isset($vendedor)) 
       {
           $_SESSION['vendedor'] = $vendedor;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["vendedor"]);
       }
       if (isset($agrupar)) 
       {
           $_SESSION['agrupar'] = $agrupar;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["agrupar"]);
       }
       if (isset($linea_n)) 
       {
           $_SESSION['linea_n'] = $linea_n;
           nm_limpa_str_ventas_por_articulo_nuevo($_SESSION["linea_n"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_ventas_por_articulo_nuevo = new ventas_por_articulo_nuevo_apl();
   $contr_ventas_por_articulo_nuevo->controle();
//
   function nm_limpa_str_ventas_por_articulo_nuevo(&$str)
   {
       if (get_magic_quotes_gpc())
       {
           if (is_array($str))
           {
               foreach ($str as $x => $cada_str)
               {
                   $str[$x] = stripslashes($str[$x]);
               }
           }
           else
           {
               $str = stripslashes($str);
           }
       }
   }
?>

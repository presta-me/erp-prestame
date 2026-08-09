<?php
   include_once('blank_reporte_dian_service_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_reporte_dian_service_ini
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
   var $force_db_utf8 = false;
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
      $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_reporte_dian_service"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "ccastillo"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20230724"; 
      $this->nm_hr_criacao   = "121224"; 
      $this->nm_autor_alt    = "ccastillo"; 
      $this->nm_dt_ult_alt   = "20240611"; 
      $this->nm_hr_ult_alt   = "151123"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['blank_reporte_dian_service']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_reporte_dian_service']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_reporte_dian_service']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_reporte_dian_service';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_reporte_dian_service']['actual_lang']) || $_SESSION['scriptcase']['blank_reporte_dian_service']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_reporte_dian_service']['actual_lang'] = $this->str_lang;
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
          include_once("blank_reporte_dian_service_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_reporte_dian_service"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_reporte_dian_service"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']);
      }
      include($this->path_lang . $this->str_lang . ".lang.php");
      include($this->path_lang . "config_region.php");
      include($this->path_lang . "lang_config_region.php");
      asort($this->Nm_lang_conf_region);
      $_SESSION['scriptcase']['charset']  = (isset($this->Nm_lang['Nm_charset']) && !empty($this->Nm_lang['Nm_charset'])) ? $this->Nm_lang['Nm_charset'] : "UTF-8";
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_reporte_dian_service_erro.class.php"); 
      $this->Erro = new blank_reporte_dian_service_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_reporte_dian_service'); 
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
      if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcBiH9X7D1BeHQBOHgrYDkBOV5FGVorqD9BiH9FaD1rKHuBqHgveZSJqDWBmZuB/D9JKDQBOZ1BYVWBOHuNODkBsDWXCDoJsDcBwH9B/Z1rYHQJwHgveHArCV5B7ZuJsHQXsH9BiD1veHuJwDMvOVIB/DWXKDoXGHQBsZkBiHAvmZMB/DMveVkJqHEB3VoFGHQXsH9FUHAN7HQNUDMzGVIB/DWB3DoXGDcFYH9BOHIveHQNUDMvCHENiDuXKDoF7D9XsDQJsDSBYV5FGHgNKDkBsV5X/VEBiDcNmZkFGHIrwHuFUHgBYHENiH5BmVoFGHQXOZSBiD1BeHuB/HgvOVcFeHEBmDoXGHQBqZkBiHANOHQFaHgNOHErsDurmVoFGHQXsDQFUD1veHQFaDMBOVcXKHEBmVoBqD9BsZ1F7DSrYD5rqDMrYZSJ3DurmZuJsHQNmDQFUD1vOVWJwHgvOVcXKDWBmDoXGHQBiZSBqHABYHQNUHgBeHEJqDWFGVoFGDcXGH9BiDSN7HQNUDMvmDkBsV5BmDoXGHQXGZSBOHArKHQFaHgNOHErsH5X/DoF7D9XsDQJsDSBYV5FGHgNKDkBsHEX/VEBiHQXOH9BqHArYHQJeDMveVkJqDWBmVoFGHQFYH9BiHINaV5BqHgvOVIBsDuFGDoXGDcNmZkBiHAvmZMBOHgBeZSJqDuXKVoFGDcBiH9BiHAvOVWJsDMvmVIB/DWB3VoBqD9BsZ1F7DSrYD5rqDMrYZSJ3HEB7ZuJsHQXOZSFUHANOV5FaDMrYZSNiDWrmDoXGHQXGZSBqDSNOHuFaHgrKHErCHEB3VoFGHQBiZ9XGHINaVWXGDMvmZSJqH5XKDoXGHQBiZSBOHINKD5JeHgNKHErsH5FGDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9FaHArKD5NUDEvsHEFiDuJeDoFUHQJKZ9F7DSvCV5JwDMBOVcrsDWJeVoraDcJUH9FaHAN7D5NUDEBOHAFKDWF/HINUD9JKDQX7HIBeD5JwHuzGZSJ3V5X7HIX7DcJUZ1FaD1rKHuBODMBYHEXeHEFaVoB/HQXGZSFGHAvCVWBqDMrwDkFCDuX7VEF7D9BiH9FaHAN7D5FaDEBOZSJGH5BmDoB/D9NwZSX7D1BeV5BOHuvmVcFCDWXCVENUDcBqH9B/HABYD5JeDMzGHAFKV5XKDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9B/HIveD5FaDErKZSJGH5F/DoFUD9NmDQJsHABYV5BOHgvsVcFCDWXCVorqD9XOH9FaD1rwV5FaDErKVkJGDWXCVoB/D9NwH9BiHAveD5NUHgNKDkBOV5FYHMBiHQJmZ1FaHAvmZMXGHgNOHENiDWB3ZuBOHQXGDQX7Z1BYV5JeDMzGZSJqHEFYHMFaHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoB/DcJeH9X7HIBeV5FUHuNOVIBOHEX7VoJwD9XOZSB/HArYD5BqDEBOZSJGDWr/ZuFaDcBwDQFUZ1rwD5JsHuvmVcBODWFaDoJsDcNwH9FaD1rwV5FaDErKVkJGDWXCVoXGDcJeZSX7D1vOD5NUHuzGVcFKDur/VorqHQJmZ1F7Z1vmD5rqDEBOHArCDWF/HIJsD9XsZ9JeD1BeD5F7DMvmVcBUHEX/DoXGHQJmZSBOHAN7V5FaDMvCVkJ3H5BmZuBqD9NmDQFGD1BeHuFaHuNOZSrCH5FqDoXGHQJmZ1F7HArYD5BqDMNKZSXeDWr/DoJeD9XsZSX7Z1N7VWFaHgrKV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgveDkXKDWBmDoJeHQXODQBqHANKVWJeDMvOV9BUDWFaHMBiD9BsVIraD1rwV5X7HgBeHEBUH5F/ZuFaDcJeZ9F7HIrKV5JwHgvsVIBOHEX7HIJsD9BsZSBqDSBeHQF7HgBeHEFiV5B3DoF7D9XsDuFaHAveHuB/HuNOVcFKDWFYDoBiDcBqZ1B/Z1NOV5B/DErKVkXeV5XKDoNUHQXsDQJsHABYD5rqHgrKDkBODWFaDoNUD9BsH9BqHArKV5FUDMrYZSXeV5FqHIJsHQJeDuBOZ1vCV5Je";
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['embutida_init']) 
      {
          if (!isset($_SESSION['nit_emp'])) 
          {
              $this->nm_falta_var .= "nit_emp; ";
          }
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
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
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_reporte_dian_service']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_reporte_dian_service_apl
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

      $this->Ini = new blank_reporte_dian_service_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_reporte_dian_service']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_reporte_dian_service']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_reporte_dian_service']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_reporte_dian_service'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_reporte_dian_service']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_reporte_dian_service']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_reporte_dian_service') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_reporte_dian_service']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_reporte_dian_service")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_reporte_dian_service']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_reporte_dian_service']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_reporte_dian_service']['exit'];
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
      include_once($this->Ini->path_aplicacao . "blank_reporte_dian_service_erro.class.php"); 
      $this->Erro      = new blank_reporte_dian_service_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  $dataRequest = json_decode(file_get_contents("php://input"), true);

$type = !empty($dataRequest['type']) ? $dataRequest['type'] : "";

switch ($type) {
	case 'REENVIO_DOC_ELECTRONICOS_RECHAZADOS':
		echo $this->queue_jobs_documentos_rechazados($dataRequest["parm"]);
		break;
	case 'OBTENER_LISTA_DOCUMENTOS_CONSUMIDOS':
		echo $this->get_list_documents_consumed($dataRequest["fecha_search"]);
		break;

	default:

		$busqueda_text = isset($_POST["search"]["value"]) ? $_POST["search"]["value"] : '';

		$id_tipo = isset($_POST['value_tipo']) ? $_POST['value_tipo'] : 0;
		$id_estado = isset($_POST['value_estado']) ? $_POST['value_estado'] : 'seleccione';

		$SELECCION =  isset($_POST['seleccion']) ? $_POST['seleccion'] : '';
		$fecha_EI =  isset($_POST['fechaEI']) ? $_POST['fechaEI'] : '';
		$fecha_inicial = isset($_POST['fechaInicio']) ? $_POST['fechaInicio'] : '';
		$fecha_final = isset($_POST['fechaFinal']) ? $_POST['fechaFinal'] : '';

		$sql_fechas = "";


		if($SELECCION === 'entre'){
			$sql_fechas = " AND fd.fecha BETWEEN '$fecha_inicial 00:00:00' AND '$fecha_final 23:59:59'";
		} else if($SELECCION === 'exactamente_igual') {
			$fecha1 = $fecha_EI;
			$fecha2 = $fecha1;
			$sql_fechas = " AND fd.fecha BETWEEN '$fecha1 00:00:00' AND '$fecha2 23:59:59'";
		}


		$sql = "";
		if(!empty($id_tipo)) {
			$sql .= " AND fd.tipo = $id_tipo ";
		}

		if($id_estado !== 'seleccione') {

			if($id_estado === '3') {
				$sql .= " AND IF(fd.estado = 1 AND fd.fecha < DATE_SUB(CURDATE(), INTERVAL 10 DAY), 3, 0) = $id_estado ";
			} else if($id_estado === '1') {
				$sql .= " AND fd.estado = $id_estado AND IF(fd.estado = 1 AND fd.fecha < DATE_SUB(CURDATE(), INTERVAL 10 DAY), 3, 0) = 0 ";

			} else {
				$sql .= " AND fd.estado = $id_estado";
			}
		}

		$columns_src = [];
		$index_start = isset($_POST["start"]) ? $_POST["start"] : 0;
		$num_rows    = isset($_POST["length"]) ? $_POST["length"] : 0;

		$limit = ($num_rows != -1) ? "LIMIT $index_start,$num_rows" : "";

		$indexes_col = [
			"nom_cliente_proveedor"		=> "IF(fd.tipo NOT IN (5, 6), 
										(SELECT CONCAT(c.identificacion, ' - ', c.razon_social) FROM clientes c WHERE c.id_cliente = fd.client),
										(SELECT CONCAT(p.identificacion, ' - ', p.razon_social) FROM proveedores p WHERE p.idproveedores = fd.client)
									)",
			"factura"					=> "fd.factura",
			"pos"						=> "fd.pos"

		];

		$columns = isset($_POST["columns"]) ? $_POST["columns"] : []; 

		if(!empty($columns)){
			foreach($columns as $colu){
				if($colu["searchable"] == "true" && $colu["data"] != ""){
					$index_name = $colu["data"];
					$nom_index_db = $indexes_col[$index_name];
					array_push($columns_src,$nom_index_db." LIKE '%$busqueda_text%'");
				}
			}
		}


		if($busqueda_text != ""){
			$str_search = " AND (".implode(" OR ",$columns_src).")";
		}else{
			$str_search = "";
		}

		$query_data = "
			SELECT 
				fd.fecha,
				fd.factura,
				fd.tipo,
				fd.mensaje,
				fd.estado,
				fd.pos,
				fd.hash,
				fd.id,
				IF(fd.tipo = 1, fd.estado, 3) AS revisar,
				IF(fd.tipo NOT IN (5, 6), 
					(SELECT CONCAT(identificacion,' - ',razon_social) FROM clientes WHERE id_cliente = fd.client),
					(SELECT CONCAT(identificacion,' - ',razon_social) FROM proveedores WHERE idproveedores = fd.client)
				),
				IF(fd.tipo NOT IN (5, 6), 
					(SELECT mail FROM clientes WHERE id_cliente = fd.client),
					(SELECT COALESCE(TRIM(correo_contacto), '') FROM proveedores WHERE idproveedores = fd.client)
				),
				IF(estado = 1 AND fd.fecha < DATE_SUB(CURDATE(), INTERVAL 10 DAY), 3, 0),
				fd.cufe_cude,
				fd.fta,
				IF((SELECT nc.serial FROM notas_credito nc WHERE nc.estado IN (2, 3) AND nc.id_factura = fd.fta AND fd.tipo IN(1, 14) LIMIT 1) != '', 1, 0) as factura_anulada,
				IF((SELECT n.serial FROM notacredito n WHERE n.estado = 2 AND n.documento_factura = fd.fta AND fd.tipo IN(5, 15) LIMIT 1) != '', 1, 0) as documento_soporte_anulado
			  FROM
				factura_dian fd
			  WHERE 1 $sql_fechas $sql $str_search
				ORDER BY fd.id DESC
			  $limit
		";

		 
      $nm_select = $query_data; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_data = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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


		$sql_count = "
			SELECT 
				COUNT(*)
			FROM
				factura_dian fd
			WHERE 1 $sql_fechas $sql $str_search
		";

		 
      $nm_select = $sql_count; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_data_count = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_data_count[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_data_count = false;
          $this->ds_data_count_erro = $this->Db->ErrorMsg();
      } 
;

		$recordsTotal = !empty($this->ds_data_count ) ? $this->ds_data_count[0][0] : 0;
		
		 
      $nm_select = "SELECT COUNT(*) FROM factura_dian fd WHERE fd.estado = 1 AND IF(fd.estado = 1 AND fd.fecha < DATE_SUB(CURDATE(), INTERVAL 10 DAY), 3, 0) = 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_validated_rechazados = array();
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
                        $this->ds_validated_rechazados[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_validated_rechazados = false;
          $this->ds_validated_rechazados_erro = $this->Db->ErrorMsg();
      } 
;
		
		$count_documents_electronics_rejected = !empty($this->ds_validated_rechazados ) ? $this->ds_validated_rechazados[0][0] : 0;

		$array_format = [];
		if (!empty($this->ds_data )) {
			$datip = '';
			$estadoaux = [];
			foreach($this->ds_data  as $data) {

				$datip  = ($data[2] == 1) ? 'FACTURA' : '';
				$datip  = ($data[2] == 2) ? 'NOTA CREDITO' : $datip;
				$datip  = ($data[2] == 3) ? 'NOTA DEBITO' : $datip;
				$datip  = ($data[2] == 4) ? 'CONTINGENCIA' : $datip;
				$datip  = ($data[2] == 5) ? 'DOCUMENTO SOPORTE' : $datip;
				$datip  = ($data[2] == 6) ? 'NOTA DOCUMENTO SOPORTE' : $datip;
				$datip  = ($data[2] == 14) ? 'DOCUMENTO EQUIVALENTE POS' : $datip;
				$datip  = ($data[2] == 15) ? 'NOTA CREDITO POS' : $datip;
				$datip  = ($data[2] == 16) ? 'NOTA DEBITO POS' : $datip;

				$estadoaux = ($data[11] == '3') ? $data[4] = '3' : $data[4]; 

				$datip2 = ($data[2] == '1' or $data[2] == '4') ? 'invoice' : '';
				$datip2 = ($data[2] == '2') ? 'credit-note': $datip2;
				$datip2 = ($data[2] == '3') ? 'debit-note' : $datip2;
				$datip2 = ($data[2] == '5') ? 'electronic-support-document': $datip2;
				$datip2 = ($data[2] == '6') ? 'support-document-adjustment': $datip2;

				$urdoc  = "https://api.dataico.com/direct/serve-file?document-id=$data[6]&##-type=$datip2&document-type=$datip2";

				$mensaje = ($data[3] !== null) ? $data[3] : '';
				$uuid = ($data[6] !== null) ? $data[6] : '';
				$cufe_cude = ($data[12] !== null) ? $data[12] : '';

				$array_format [] = [
					'id'					 	  => $data[7],	
					'fecha'					 	  => $data[0],
					'factura'			 	 	  => $data[1],
					'tipo'				 	 	  => $datip,
					'mensaje'			 	 	  => $mensaje,
					'estado'			     	  => $estadoaux,
					'pos'				 	 	  => $data[5],
					'hash'				 	 	  => $uuid,
					'revisar'			 	 	  => $data[8],
					'nom_cliente_proveedor'	 	  => $data[9],
					'correo_cliente_proveedor'	  => $data[10],
					'estado_date_factura'		  => $data[11],
					'cufe_cude'					  => $cufe_cude,
					'id_fta'					  => $data[13],
					'tipoo'						  => $data[2],
					"tipo_down"  				  => (!strpos($data[6],'-')) ? 1 : 2,
					'url_doc'					  => $urdoc,
					'factura_anulada'			  => $data[14],
					'documento_soporte_anulado'	  => $data[15],

				];
			}

		}

		$JSON = [
			"draw"            => isset ( $_POST['draw'] ) ? intval( $_POST['draw'] ) : 0,
			"recordsTotal"    => intval( $recordsTotal ),
			"recordsFiltered" => intval( $recordsTotal ),
			"count_rejected"  => intval( $count_documents_electronics_rejected),
			"data"            => $array_format,
		];

		echo json_encode($JSON, JSON_UNESCAPED_UNICODE);



}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off'; 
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
function get_list_documents_consumed($fecha_busqueda='')
{
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
if(!empty($fecha_busqueda)) {
	$start_date = date('Y-m-01', strtotime($fecha_busqueda));
	$end_date = date('Y-m-t', strtotime($fecha_busqueda));
} else {
	$date_now = date('Y-m-d');
	$start_date = date('Y-m-01', strtotime($date_now));
	$end_date = date('Y-m-t', strtotime($date_now));
}


$datos_array = [
	'type_environment_id' =>  1,
	'start_date' => $start_date,
	'end_date' => $end_date 
];

$json_data = json_encode($datos_array);

$api_Dian = $this->get_datos_api();

$tokenPass = $api_Dian["token"];


$curl = curl_init();

curl_setopt_array($curl, array(
	CURLOPT_URL => "https://tti.apifacturacionelectronica.com/api/documents",
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 30,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	CURLOPT_POSTFIELDS => $json_data,
	CURLOPT_HTTPHEADER => array(
		'Accept: application/json',
		'Content-Type: application/json',
		'X-CSRF-TOKEN: ',
		'Authorization: Bearer ' . $tokenPass
	),
));

$response = json_decode(curl_exec($curl), true);
$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);


$data_response = [
	"total"         => isset($response["total"]) ? $response["total"] : 0,
	"details"		=> isset($response["details"]) ? $response["details"] : [],
	"status"		=> $cod_curl_doc,
	"date_range"	=> isset($response["date_range"]) ? $response["date_range"] : ''
];

return json_encode($data_response, JSON_UNESCAPED_UNICODE);



$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function queue_jobs_documentos_rechazados($param)
{
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
if($param == 1){

	 
      $nm_select = "SELECT llave2 FROM erp_principal.empresas WHERE NIT = '$this->sc_temp_nit_emp'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa_dbname = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa_dbname[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa_dbname = false;
          $ds_empresa_dbname_erro = $this->Db->ErrorMsg();
      } 
;

	$db_nombre = $ds_empresa_dbname[0][0];

	 
      $nm_select = "
		SELECT 
			* 
		FROM erp_principal.queue_jobs q 
		WHERE q.empresa = '$db_nombre' AND q.deleted_at IS NULL
		AND q.tipo = 'REENVIO_DOC_ELECTRONICOS_RECHAZADOS'
		LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_dupl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_dupl = false;
          $ds_dupl_erro = $this->Db->ErrorMsg();
      } 
;

	$is_dupl = !empty($ds_dupl ) ? true : false;

	if($is_dupl){

		return json_encode([
			"ok"		=> false,
			"message"	=> 'Ya existe una tarea de reenvio activa',
		], JSON_UNESCAPED_UNICODE);
	}


	$insert_table  = 'erp_principal.queue_jobs';

	$insert_fields = array(
		'empresa' 	=> "'".$db_nombre."'",
		'usuario' 	=> "'".$this->sc_temp_usr_login."'",
		'tipo' 	=> "'REENVIO_DOC_ELECTRONICOS_RECHAZADOS'",
	);

	$insert_sql = 'INSERT INTO ' . $insert_table
		. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';

	
     $nm_select = $insert_sql; 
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

	return json_encode([
		"ok"		=> true,
		"message"	=> 'Los documentos serán reenviados en segundo plano',
		"data_send"	=> $param
	], JSON_UNESCAPED_UNICODE);

} else {

	return json_encode([
		"ok"		=> false,
		"message"	=> 'Error inesperado',
	], JSON_UNESCAPED_UNICODE);

}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function get_datos_api() {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			tokenEmp, 
			tokenPass, 
			prefijo, 
			ambiente, 
			nomina 
		FROM 
			config_facturacion 
		WHERE 
			emproser = 3 
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dat_fel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dat_fel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dat_fel = false;
          $dat_fel_erro = $this->Db->ErrorMsg();
      } 
;

	return [
		"path" => $dat_fel[0][0], 
		"token" => $dat_fel[0][1], 
		"con_prefijo" => $dat_fel[0][2],
		"ambiente" => $dat_fel[0][3], 
		"amb_nomina" => $dat_fel[0][4],
	];
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	$array_observaciones = explode("\n", trim($string_observaciones) . " \n.");

	$map_observaciones = array_map(function ($item) {
		$texto = trim($item);
		if (!empty($texto)) return ["text" => $texto];
	}, $array_observaciones);

	$filter_observaciones = array_filter($map_observaciones, function ($value) {
		return !empty($value);
	});

	$observaciones = array_values($filter_observaciones);

	return $observaciones;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$tipo_venta_x = 0;
	$factura_doc_x = '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$prefijox = $obj_resolucion_x["prefijo"];
	$es_pos_electronico = $obj_resolucion_x["es_pos_electronico"];
	
	if ($es_pos_electronico) {
		$EF["resolution"] = [
			"prefix" 			=> $obj_resolucion_x["prefijo"],
			"resolution" 		=> $obj_resolucion_x["numero"],
			"resolution_date" 	=> $obj_resolucion_x["fecha_exp"],
			"from" 				=> $obj_resolucion_x["conse_inicial"],
			"to" 				=> $obj_resolucion_x["conse_final"],
			"date_from" 		=> $obj_resolucion_x["fecha_exp"],
			"date_to" 			=> $obj_resolucion_x["fecha_ven"],
		];
	}

	 
      $nm_select = "
		SELECT 
			TRIM(f.observacion),
			f.retefuente,
			f.reteica,
			f.reteiva,
			(SELECT tc.total_concepto FROM tipo_cuenta tc WHERE tc.id_t = f.tipo_cuenta),
			f.id_sucursal,
			f.tipo_cuenta,
			f.cliente,
			f.otros_dscto_excento,
			date(f.fecha_fact),
			f.tipo_venta,
			date(f.fecha_vence),
			f.doc_factura,
			f.datos_adicionales,
			f.id_ptv,
			f.subtotal
		FROM 
			factura_caja f 
		WHERE 
			f.id_t = $id_factura_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0] ." ". $pie_de_pagina;
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_doc_x 	= $data[9];
		$tipo_venta_x 	= $data[10];
		$fecha_ven_x 	= $data[11];
		$factura_doc_x 	= $data[12];
		$datos_aux 		= json_decode($data[13],true);
		$fact_idptv 	= $data[14];
		$fact_subttal 	= $data[15];
		
		if ($es_pos_electronico) {
			 
      $nm_select = "
				SELECT 
					p.sigla AS box_plate,
					(SELECT cc.razonsocial FROM centrocostos cc WHERE cc.codigoempresa = p.centro_costo) AS location_box,
					IF(p.cajero = 0, 'VENDEDOR 01', (SELECT CONCAT(e.primer_nombre, ' ', e.primer_apellido) FROM empleados e WHERE e.id_t = p.cajero)) AS cashier
				FROM 
					ptv p 
				WHERE 
					p.id_ptv = $fact_idptv
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cajdatos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cajdatos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cajdatos = false;
          $ds_cajdatos_erro = $this->Db->ErrorMsg();
      } 
;
			
			$EF["software_manufacturer"] = [
				"names_and_surnames" => "TERAPPS TECNOLOGIA INFORMATICA SAS",
				"business_name" => "TERAPPS TECNOLOGIA INFORMATICA SAS",
				"software_name" => "T-ONE ERP"
			];

			
			$EF["point_sale"] = [
				"box_plate" 	=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][0] : "N/A",
				"location_box" 	=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][1] : "N/A",
				"cashier" 		=> !empty($ds_cajdatos ) ? $ds_cajdatos[0][2] : "N/A",
				"type_box" 		=> "POS",
				"sale_code" 	=> $factura_doc_x,
				"subtotal" 		=> $fact_subttal,
			];
		}
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((if(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase) + (cd.dscto_apli / cd.porbase), 2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.porbase,
			(ROUND((cd.dscto_apli / cd.porbase), 2)) dsto,
			(ROUND(((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase), 2)) vlr_dsto,
			IF(cd.gratis = 0, (ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100)), ivaobs) ivax,
			cd.apliva,
			COALESCE((SELECT nemonico FROM medidas WHERE id = unidad), 'UNI'),
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo = cd.articulo LIMIT 1),
			(ROUND((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.porbase), 2)),
			IF(cd.gratis = 3, ivaobs, 0) regalo
		FROM 
			factura_detalle_caja cd 
			left join factura_caja f ON (f.id_t=cd.id_factura)
		WHERE cd.id_factura = $id_factura_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_items )){

		$orderDetails = $ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x			= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];

			
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 	+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			


			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){
				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($concept_x == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje 
				FROM (
					SELECT t.base, (GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje, SUM((SELECT SUM((preciofinal/porbase)) 
					FROM factura_detalle_caja where id_factura=$id_factura_new AND grupo_art=gr.idgrupo)) as BT
					FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo_vta) 
					WHERE gr.idgrupo IN (select grupo_art from factura_detalle_caja where id_factura=$id_factura_new group by grupo_art) 
					GROUP BY gr.retegrupo_vta) r 
				WHERE r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;


				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;


			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "SELECT if($ica_sucur_x > 0, (SELECT ciudad FROM clientes_sucursales WHERE idt = $ica_sucur_x limit 1), municipio)
			FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_surica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_surica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_surica = false;
          $ds_surica_erro = $this->Db->ErrorMsg();
      } 
;

			$id_reteica=$ds_surica[0][0];

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where sw_reteica = 1 and municipio=$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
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
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($ds_retica )){
				$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
				$prx_rete = $ds_retica[0][0];
			}else{
				 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
				tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
				$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
				$prx_rete = $ds_retica[0][0]*10;
			}

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){
			$EF["withholding_tax_totals"] = $retenciones2;
		}	

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);


		 
      $nm_select = "
			SELECT
			   SUM(IF(cd.gratis = 0, ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100), cd.ivaobs) * cd.cant) AS ivax,
			   SUM(ROUND(((if(cd.gratis = 3, 0, cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant),
			   SUM(cd.incobs),
			   SUM(cd.otrobs),
			   SUM(IF(cd.gratis = 3, cd.ivaobs, 0)) regalo,
			   SUM(
			   		IF(
						(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 
						cd.cant, 
						IF((SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 0, (ROUND(((if(cd.gratis = 3,cd.pre_real,cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant)) 
					)
				)
			FROM
			   factura_caja f
			   JOIN factura_detalle_caja cd ON cd.id_factura = f.id_t
			WHERE 
				f.id_t = $id_factura_new
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_monetary_totals = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_monetary_totals[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_monetary_totals = false;
          $ds_monetary_totals_erro = $this->Db->ErrorMsg();
      } 
;

		$total_iva = 0;
		$total_inc = 0;
		$total_otros_impuestos = 0;
		$total_regalo = 0;

		$line_extension_amount = 0;
		$tax_exclusive_amount = 0;
		$tax_inclusive_amount = 0;
		$payable_amount = 0;

		if (!empty($ds_monetary_totals )) {
			$total_iva = $ds_monetary_totals[0][0];
			$total_inc = $ds_monetary_totals[0][2];
			$total_otros_impuestos = $ds_monetary_totals[0][3];
			$total_regalo = $ds_monetary_totals[0][4];

			$line_extension_amount = $ds_monetary_totals[0][1];	
			$tax_exclusive_amount = $ds_monetary_totals[0][5]; 		
			$tax_inclusive_amount = $total_iva + $line_extension_amount + $total_inc + $total_otros_impuestos;	


			$payable_amount = $tax_inclusive_amount - $otrdsto2_x;
		}



		$EF["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($line_extension_amount), 
			"tax_exclusive_amount" 	  => strval($tax_exclusive_amount), 
			"tax_inclusive_amount" 	  => strval($tax_inclusive_amount), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" 		  => strval($payable_amount) 
		];

		

		if(!empty($datos_aux["orden_pedido"])){
			$EF["order_reference"] = [
				"id"   		=> $datos_aux["orden_pedido"], 
				"issue_date"=> isset($datos_aux["fecha_orden"]) ? $datos_aux["fecha_orden"] : ''
			];
		}

		$EF["invoice_lines"] 	= $m_items;
		$EF["number"] 			= str_replace($prefijox,'',$factura_doc_x);
		
		$EF["sync"] 			= true;
		$EF["pdf"] 				= false;
		
		if ($es_pos_electronico) {
			$EF["type_document_id"] = 14;
		} else {
			$EF["type_document_id"] = 1;
			$EF["resolution_id"] 	= $id_cloudx;
		}

		$mensajj = '';

		 
      $nm_select = "
			SELECT 
				COALESCE(obligaciones,''),
				COALESCE(mail,''),
				COALESCE(direccion,''),
				LENGTH(identificacion),
				COALESCE(tributos,'ZY'),
				digito_verifica,
				identificacion,
				municipio,
				FIND_IN_SET(tipo_identi,'8,10,11'), 
				plazo
			FROM 
				clientes 
			WHERE 
				id_cliente = $cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		if($tipo_venta_x == 2){
			$EF["due_date"] = $fecha_ven_x;
			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 2,
				"payment_method_id" => 30,
				"payment_due_date" 	=> $fecha_ven_x, 
				"duration_measure" 	=> $clival[0][9] 
			]];
		}else{
			 
      $nm_select = "SELECT 
			CASE
				WHEN m.tipo_medio = 6 THEN '31'
				WHEN m.tipo_medio = 4 THEN '48'
				WHEN m.tipo_medio = 2 THEN '49'
				ELSE '10'
			END
			FROM factura_detalle_pago p join medios_pago m on (m.id_medio=p.medio_pago)
			WHERE p.id_factura=$id_factura_new LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pago = false;
          $ds_pago_erro = $this->Db->ErrorMsg();
      } 
;

			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 1,
				"payment_method_id" => $ds_pago[0][0]
			]];
		}

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				COALESCE(tributos, 'ZZ'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
			id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';
			
			$client_nam = str_replace("'", "", $datacli[1]);

			$EF["customer"] = [
				"identification_number" => $datacli[0],
				"name" 					=> $client_nam,
				"phone"				 	=> $tlf,
				"address" 				=> str_replace("'", "", $datacli[4]),
				"email"	 				=> $datacli[5],
				/*"merchant_registration" => "",*/
				/*"tax_detail_id" => "",*/
				"type_document_identification_id" => $this->type_identifity($datacli[6]),
				"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, /*1-> juridica, 2-> natural*/
				"type_liability_id" 	=> $datacli[10],
				"country_id" 			=> getCountry($datacli[11])["id"] ?? 46,
				"municipality_id" 		=> getMunicipality($datacli[3])["id"] ?? 429,
				"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2, /*1-> responsable, 2->no responsable iva*/
				"tax_detail_id"			=> ($datacli[8] == '48') ? 1 : 5, 
			];
			
			if ($es_pos_electronico) {
				$EF["buyer_benefit"] = [
					"code"	=> $datacli[0],
					"names_and_surnames" => $client_nam,
					"points" => 0,
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, 1, $doc_aux);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, $EF["type_document_id"], $doc_aux); 

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function obtener_tributos($tributo) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	switch($tributo) {
		case "01":
			return 1;
		case "04":
			return 2;
		case "ZA":
			return 4;
		case "ZZ":
			return 5;
		default:
			return 5;
	}

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$dd_pp = 0;
	$factura_doc_x='';
	
	$respara_prefi = "NTCP";
	$respara_from = 1;
	$respara_to = 10000;
	
	$condici_parmefact = empty($es_pos_electox) ? "and id_cloud>0" : "and es_pos_electronico = 1";

	 
      $nm_select = "
		SELECT 
			TRIM(d.observacion),
			d.retefuente,
			d.reteica,
			d.reteiva,
			(select total_concepto from tipo_cuenta where id_t=d.tipocuenta),
			d.id_sucursal,
			d.tipocuenta,
			d.cliente,
			d.otros_dscto_excento,
			date(f.fecha_fact),
			date(d.fecha),
			f.tipo_venta,
			(select factura from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			(select cufe_cude from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			coalesce((select id_factp from factura_parametros where idcentrocosto in (0,d.centro_costo) AND movimiento=3 $condici_parmefact order by idcentrocosto desc limit 1),0),
			d.tipo_devolucion_venta,
			d.descuento_pronto,
			d.factura,
			f.valor_neto
		FROM 
			devolucion_venta d 
			JOIN factura_caja f ON d.factura = f.id_t 
		WHERE 
			d.id_t = $id_dev_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_fact 	= $data[9];
		$fecha_doc_x 	= $data[10];
		$tipo_venta_x 	= $data[11];
		$doc_factura 	= $data[12];
		$cufe 			= $data[13];
		$tipodev 		= $data[15];
		$dd_pp 			= $data[16];
		$id_factura		= $data[17];
		$vlr_neto_fta	= $data[18];

		 
      $nm_select = "Select sum(d.valor) from devolucion_venta d where d.factura=$id_factura and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $v_saldo = array();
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
                        $v_saldo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $v_saldo = false;
          $v_saldo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($v_saldo )){
			if($vlr_neto_fta < $v_saldo[0][0]){
				return 'La devolucion sobrepasa el valor de la factura';
			}
		}

		if($data[14] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}
		
		if (empty($es_pos_electox)) {
			$v_cufe = $this->estado_documento($cufe,2);
			
			if($v_cufe > 0 & $tipo_operacion_x == 13){
				return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
			}
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[14]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[14].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
		
		$respara_prefi = $obj_resolucion_x["prefijo"];
		$respara_from = $obj_resolucion_x["conse_inicial"];
		$respara_to = $obj_resolucion_x["conse_final"];
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor) + (cd.dscto_apli/cd.basepor),2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.basepor,
			(ROUND((cd.dscto_apli/cd.basepor),2)) dsto,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)) vlr_dsto,
			if(cd.gratis = 0,(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)*(cd.utiva/100)),cd.ivaobs) ivax,
			cd.utiva,
			cd.unidad,
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			(ROUND((cd.pre_real/cd.basepor),2)),
			if(cd.gratis = 3,cd.ivaobs, 0) regalo
		FROM 
			devolucion_venta_detalle cd 
			left join devolucion_venta f ON (f.id_t=cd.id_devolucion)
		WHERE cd.id_devolucion = $id_dev_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_items )){

		$orderDetails = $ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x 		= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];


			/********************************************/
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 		+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){

				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($dd_pp > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($dd_pp),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($tot_aux), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		
		$ncrcorrection_concept_id = ($tipodev != 4) ? '1' : '2';
		$ncrcorrection_concept_id = empty($es_pos_electox) ? $ncrcorrection_concept_id : 17;
		
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $ncrcorrection_concept_id
		];

		if ($tipo_operacion_x == 13) {
			$EF["billing_reference"] = [
				"number" 		=> strval($doc_factura),
				"uuid" 			=> strval($cufe),	
				"issue_date" 	=> strval($fecha_fact) 
			];
		}
		
		if ($tipo_operacion_x == 14) {
			$start_date = date('Y-m-01', strtotime($fecha_fact));
			$end_date = date('Y-m-t', strtotime($fecha_fact));
			
			$EF["invoice_period"] = [
				"start_date" => $start_date,
				"end_date"	=> $end_date
			];
		}

		$EF["number"] = $consecutivo;
		
		$EF["type_document_id"] = empty($es_pos_electox) ? 5 : 15;
		$EF["sync"] = true;
		
		if (empty($es_pos_electox)) {
			$EF["resolution_id"] = $id_cloudx;
		} else {
			$EF["resolution"] = [
				"prefix" => $respara_prefi,
				"from" => $respara_from,
				"to" => $respara_to,
			];
		}
		
		$EF["type_operation_id"] = empty($es_pos_electox) ? $tipo_operacion_x : 33;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$mensajj = '';

		 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
		length(identificacion),coalesce(tributos,'ZY'),
		digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
		FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				COALESCE(direccion, ''),
				COALESCE(TRIM(mail), ''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				CONCAT(IF(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				IF(regimen = 1, '48', '49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				IF(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf = (filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/
		
		$tipoxxDoc = empty($es_pos_electox) ? 2 : 15;

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, $tipoxxDoc, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$consecutivo = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	d.cliente,
	date(f.fecha_fact),
	date(d.fecha),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	coalesce((select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=4 order by idcentrocosto desc limit 1),0),
	CASE
		WHEN d.concepto_fel = '1' THEN '7'
		WHEN d.concepto_fel = '2' THEN '8'
		WHEN d.concepto_fel = '3' THEN '9'
		ELSE '10'
	END
	from ndebito_fact_cliente d join factura_caja f on (d.fact=f.id_t) where d.id=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($clival )){

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from ndebito_detalle d where d.idmaestro=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $detalles = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $detalles = false;
          $detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($detalles )){

		$orderDetails = $detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dats = false;
          $dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $dats[0][1];
			$prx_iva		= ($dats[0][3]);
			$prx_otro 		= ($dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 		+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["requested_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["debit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $tipodev
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),
			"issue_date" 	=> strval($fecha_fact) 
		];

		$EF["number"] = $consecutivo;
		$EF["type_document_id"] = 6;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$consecutivo = '';
	$fecha_fact = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	f.cliente,
	date(d.fecha),
	date(f.fecha_fact),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=3 order by idcentrocosto desc limit 1),
	d.concepto_dian,
	f.valor_neto,
	d.valor
	from notas_credito d join factura_caja f on (d.id_factura=f.id_t) where d.idnota=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datos = false;
          $datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datos )){
		$data = $datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];
		$vlr_neto_fta 	= $data[8];
		$vlr_note		= $data[9];


		if($vlr_neto_fta < $vlr_note){
			return 'La Nota sobrepasa el valor de la factura';
		}

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_aux = false;
          $ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $ds_aux[0][0];
		$consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $clival = false;
          $clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($clival )){

		if(($clival[0][1]) == '' or (filter_var($clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($clival[0][3] < 5 or $clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($clival[0][5] == '' or $clival[0][5] != $this->digito_verificacionx($clival[0][6])) and $clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from notas_credito_detalle d where d.idmaestro=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $detalles = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $detalles = false;
          $detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($detalles )){

		$orderDetails = $detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dats = false;
          $dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $dats[0][1];
			$prx_iva		= ($dats[0][3]);
			$prx_otro 		= ($dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 	+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => ($tipodev != 4) ? '1' : '2'
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact)
		];

		$EF["number"] = str_replace($prefijox,'',$factura_doc_x);
		$EF["type_document_id"] = 5;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			select 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($ds_cliente )){
			$datacli= $ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];	
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);

		return '';
	}else{
		return 'error al generar nota credito';	
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x 	= 0;
	$sub_aux 	= 0;
	$total_x 	= 0;
	$msgx 	= '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT cuenta,imp_consumo,sobretasa,retefuente,reteiva,reteica,iva,fecha_facturap,fecha_limite, 
	(otros_dscto_excento + otros_dscto_gravado), TRIM(SUBSTRING(serial, locate('>',serial) + 1, LENGTH(serial))) AS serial_x
	FROM _tmp_orden_compra  WHERE id=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maest = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maest = false;
          $ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_maest )){
		$mae_causa  = $ds_maest[0];
		$cliente_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x   = $mae_causa[7];
		$fecha_ven_x   = $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$factura_doc_x = $mae_causa[10];
		$conse = str_replace($prefijox,'',$factura_doc_x);

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, TRIM(a.nombre), d.recibida,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo), d.valor, d.dscto, d.imp_consumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.valor-(d.dscto/d.recibida)), a.codigo_bar
		FROM _tmp_detalle_orden_compra d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.idcausacion=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_items = false;
          $ds_items_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
			TRIM(identificacion), 
			coalesce(TRIM(correo_contacto),''),
			(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
			(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
			if(regimen=1,'48','49'),
			(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
			(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
			coalesce(direccion,''),
			SUBSTRING(TRIM(razon_social),1,100),
			concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
			termino_pago

		FROM proveedores WHERE idproveedores=$provee"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cta = array();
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
                        $ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cta = false;
          $ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($ds_cta )) ? $ds_cta[0][0] : 1;
		$termino_pago = 0;

		if(!empty($ds_cliente )){

			$datacli= $ds_cliente[0];
			$termino_pago = !empty($datacli[10]) ? $datacli[10] : 1;

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1,
				"country_id"            => 46,
				"municipality_id"       => getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
			];
		}

		$orderDetails = $ds_items ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$grts           = 0;
			$art_id         = $detail[0];
			$nombre_x       = $detail[2];       
			$ref_x          = $detail[1];
			$cantidad_x     = $detail[3];
			$bols_x         = $detail[4];
			$product_price  = $detail[5];
			$dscto_x        = $detail[6];
			$tot_imp_bol    = $detail[7];
			$tot_imp_tas    = $detail[8];
			$prx_iva        = $detail[9];
			$vlr_iva_x      = $detail[10];
			$tipo_art_x     = $detail[11];
			$price_dsto     = $detail[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $detail[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			$itemm["invoice_period"] = [
				"start_date" => $fecha_doc_x,
				"form_generation_transmission_id" => 2
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((recibida*valor)-dscto) FROM _tmp_detalle_orden_compra where idcausacion=$idcausa AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from _tmp_detalle_orden_compra where idcausacion=$idcausa group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
			$prx_rete = $ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}  

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x) 
		];

		$Ecompra["invoice_lines"] 	 = $m_items;
		$Ecompra["number"]           = $conse;
		$Ecompra["type_document_id"] = 12; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		$Ecompra["due_date"] = $fecha_ven_x;
		$Ecompra["payment_forms"] = [[
			"payment_form_id"   => 2,
			"payment_method_id" => 30,
			"payment_due_date"  => $fecha_ven_x, 
			"duration_measure"  => $termino_pago 
		]];

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');

		return '';
	}else{
		return 'error al generar documento soporte';
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;

	$obj_resolucion_x = $this->get_resolucion_x($idresulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT n.tipo_cuenta,n.imp_consumo,n.sobretasa,n.retefuente,n.reteiva,n.reteica,n.iva,n.fechanotaprovee,n.fechanotaprovee,
	(n.otros_dscto_excento + n.otros_dscto_gravado) as otr,
	(select f.factura from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as doc_comp,
	(select f.cufe_cude from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as cufe,
	(select t.fecha_facturap from _tmp_orden_compra t where t.id = n.documento_factura limit 1) as fec_comp,
	n.serial FROM notacredito n WHERE n.idt=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_maest = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_maest = false;
          $ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($ds_maest )){
		$mae_causa  = $ds_maest[0];
		$prov_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x= $mae_causa[7];
		$fecha_ven_x= $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$doc_factura= $mae_causa[10];
		$cufe 		= $mae_causa[11];
		$fecha_fact = $mae_causa[12];
		$factura_doc_x = $mae_causa[13];

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, (TRIM(a.nombre)) as nom, d.cant,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo) as grp, d.vruni, (d.descuento*d.cant), d.impoconsumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.vruni-d.descuento), a.codigo_bar
		FROM notacredito_detalle d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.notacreditoid=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle = false;
          $ds_detalle_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
		TRIM(identificacion), 
		coalesce(TRIM(correo_contacto),''),
		(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
		(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
		if(regimen=1,'48','49'),
		(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
		(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
		coalesce(direccion,''),
		SUBSTRING(TRIM(razon_social),1,100),
		concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
		termino_pago
		FROM proveedores WHERE idproveedores=$prov_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_provee = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_provee[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_provee = false;
          $ds_provee_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cta = array();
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
                        $ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cta = false;
          $ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($ds_cta )) ? $ds_cta[0][0] : 1;

		if(!empty($ds_provee )){

			$datacli= $ds_provee[0];

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1, 
				"country_id"            => 46,
				"municipality_id"       => getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2 
			];
		}

		$detalle = $ds_detalle ;
		$m_items = [];
		$retenciones2 = [];

		foreach($detalle as $vlr){

			$grts           = 0;
			$art_id         = $vlr[0];
			$nombre_x       = $vlr[2];        
			$ref_x          = $vlr[1];
			$cantidad_x     = $vlr[3];
			$bols_x         = $vlr[4];
			$product_price  = $vlr[5];
			$dscto_x        = $vlr[6];
			$tot_imp_bol    = $vlr[7];
			$tot_imp_tas    = $vlr[8];
			$prx_iva        = $vlr[9];
			$vlr_iva_x      = $vlr[10];
			$tipo_art_x     = $vlr[11];
			$price_dsto     = $vlr[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $vlr[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((d.vruni*d.cant)-d.descuento) FROM notacredito_detalle where notacreditoid=$id_nota AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from notacredito_detalle where notacreditoid=$id_nota group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retencion = false;
          $ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret = false;
          $dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($dsret[0][0]/100))); 
				$prx_rete = $dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsret1 = false;
          $dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($dsret1[0][0]/100))); 
			$prx_rete = $dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retica = false;
          $ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($ds_retica[0][0]/100))); 
			$prx_rete = $ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}   

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x)
		];

		$Ecompra["discrepancy_response"] = [
			"correction_concept_id" => 15
		];
		$Ecompra["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact) 
		];

		$Ecompra["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$Ecompra["credit_note_lines"]= $m_items;
		$Ecompra["number"]           = str_replace($prefijox,'',$factura_doc_x);
		$Ecompra["type_document_id"] = 13; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);

		return '';
	}else{
		return 'error al generar nota de ajuste';	
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$datax["environment"] = ["type_environment_id" => $ambiente];

	switch($tipox){
		case 1:
			$tipo_doc = 'invoice/';
			break;
		case 2:
			$tipo_doc = 'credit-note/';
			break;
		case 3:
			$tipo_doc = 'debit-note/';
			break;
		case 4:
			$tipo_doc = 'document-support';
			$tipox = 5;
			break;
		case 5:
			$tipo_doc = 'note-document-support';
			$tipox = 6;
			break;
		
		case 14:
			$tipo_doc = 'pos/';
			
			$pos_env_config = getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 15:
			$tipo_doc = 'pos/credit-note/';
			
			$pos_env_config = getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 16:
			$tipo_doc = 'pos/debit-note/';
			
			$pos_env_config = getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
	}
	
	$datos = json_encode($datax,JSON_UNESCAPED_UNICODE);
	
	 
      $nm_select = "SELECT docs_elect_segundo_plano FROM empresa_matriz LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empponer_en_cola = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empponer_en_cola[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empponer_en_cola = false;
          $ds_empponer_en_cola_erro = $this->Db->ErrorMsg();
      } 
;
	$poner_en_cola = !empty($ds_empponer_en_cola ) ? $ds_empponer_en_cola[0][0] : 0;
	
	if ($poner_en_cola) {
		
		$insert_table  = 'factura_dian';
		$insert_fields = [
			'tipo' 		=> "'" . $tipox . "'",
			'factura' 	=> "'" . $factura_x . "'",
			'cod_dian' 	=> "'200'",
			'datos' 	=> "'" . $datos . "'",
			'estado' 	=> "'0'",
			'fta' 		=> "'" . $new_id . "'",
			'client' 	=> "'" . $cliente_idx . "'",
			'pos' 		=> "'" . $doc_aux . "'",
		];
		$insert_sql = 'INSERT INTO ' . $insert_table
			. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
			. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';
		
     $nm_select = $insert_sql; 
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
		
		 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsfacdia_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsfacdia_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsfacdia_id = false;
          $dsfacdia_id_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_dian_id = !empty($dsfacdia_id ) ? $dsfacdia_id[0][0] : 0;
		
		if ($factura_dian_id) {
			 
      $nm_select = "SELECT llave2 FROM erp_principal.empresas WHERE NIT = '$this->sc_temp_nit_emp'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_empresa_dbnamee = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_empresa_dbnamee[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_empresa_dbnamee = false;
          $ds_empresa_dbnamee_erro = $this->Db->ErrorMsg();
      } 
;
			$cola_db_empresa_name = !empty($ds_empresa_dbnamee ) ? $ds_empresa_dbnamee[0][0] : "";
			
			$q_arr_payload = ["factura_dian_id" => $factura_dian_id];
			$q_json_payload = json_encode($q_arr_payload, JSON_UNESCAPED_UNICODE);
			
			$insert_table  = 'erp_principal.queues';
			$insert_fields = [
				'empresa' 	=> "'" . $cola_db_empresa_name . "'",
				'usuario' 	=> "'" . $this->sc_temp_usr_login . "'",
				'payload' 	=> "'" . $q_json_payload . "'",
				'tipo' 	=> "'ENVIAR_FACTURA_SOENAC'",
			];
			$insert_sql = 'INSERT INTO ' . $insert_table
				. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
				. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';
			
     $nm_select = $insert_sql; 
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
			
		}

		return 200;
	}

	$curl_x = curl_init();

	curl_setopt_array($curl_x, array(
		CURLOPT_URL => $path_url.'/ubl2.1/' . $tipo_doc,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 30,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $datos,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl_x),true);
	$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
	curl_close($curl_x);

	$response["xml_base64_bytes"] = '';
	$response["application_response_base64_bytes"] = '';
	$response["attached_document_base64_bytes"] = '';
	$response["pdf_base64_bytes"] = '';
	$response["zip_base64_bytes"] = '';
	$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
	$tcude = str_replace("'","",$tcude);

	if (substr($cod_curl_doc, 0, 1) === "2") {

		if (!empty($response["is_valid"])) {
			
			$cufee 	= $response["uuid"]; 
			$qrr   	= $response["qr_data"]; 

			if (
				($tipox <= 6 || in_array($tipox, [14, 15, 16])) && 
				isset($response["payload"]["customer"])
			) {
				$emails = $response["payload"]["customer"];
				$this->envio_correo($cufee, $emails["email"], $tipox, $new_id, $response); 
			}

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cufe_cude,cod_dian,qr,datos,mensaje,estado,fta,client,pos)              VALUES ('$tipox','$factura_x','$cufee','$cod_curl_doc','$qrr','$datos','',2,$new_id,$cliente_idx,'$doc_aux')"; 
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

			return $cod_curl_doc;
		} else {
			$msgg = '';
			if (!empty($response['mail_sending_message']) || !empty($response['errors_messages'])) {
				if (is_array($response['errors_messages'])) {
					foreach($response['errors_messages'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else { 
					$msgg .= empty($msgg) ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE)  : $msgg;
				}

				if (is_array($response['mail_sending_message'])) {
					foreach ($response['mail_sending_message'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else {
					$msgg .= empty($msgg) ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
				}
			}

			if (isset($response['status_message'])) {
				$msgg .= $response['status_message'];
			}

			$msgg = addslashes($msgg);

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)              	VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

			return $cod_curl_doc;
		}
	}

	if (substr($cod_curl_doc, 0, 1) === "4") {

		$msgg = '';

		if (isset($response['errors'])) {
			if (is_array($response['errors'])) {
				foreach($response['errors'] as $value){
					$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;
				}
			}
		}

		if (isset($response['message'])) {
			$msgg .= $response['message'];
		}

		$msgg = addslashes($msgg);

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	}

	if (substr($cod_curl_doc, 0, 1) === "5") {

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	} else {
		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	}
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];
	$tipo_doc = '';

	 
      $nm_select = "SELECT tipo, cufe_cude, datos, client FROM factura_dian WHERE id=$id_doc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datosx = array();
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
                        $datosx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datosx = false;
          $datosx_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($datosx )){
		$datax = $datosx[0];

		if(!$this->estado_documento($datax[1], 1)){
			$datos = json_decode($datax[2],true);

			if($datax[0] < 5){
				 
      $nm_select = "select TRIM(identificacion), SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
				FROM clientes WHERE id_cliente=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


				if(!empty($ds_cliente )){
					$datacli= $ds_cliente[0];

					$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name" 					=> $datacli[1],
						"phone"				 	=> $tlf,
						"address" 				=> $datacli[4],
						"email"	 				=> $datacli[5],
						"type_document_identification_id" => $this->type_identifity($datacli[6]),
						"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
						"type_liability_id" 	=> $datacli[10],
						"country_id" 			=> getCountry($datacli[11])["id"] ?? 46,
						"municipality_id" 		=> getMunicipality($datacli[3])["id"] ?? 429,
						"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
					];
				}
			}else{

				 
      $nm_select = "SELECT 
				TRIM(identificacion), 
				coalesce(TRIM(correo_contacto),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
				(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
				if(regimen=1,'48','49'),
				(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
				coalesce(direccion,''),
				SUBSTRING(TRIM(razon_social),1,100),
				concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,''))
				FROM proveedores WHERE idproveedores=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cliente = false;
          $ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

				if(!empty($ds_cliente )){

					$datacli= $ds_cliente[0];
					$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name"                  => $datacli[8],
						"phone"                 => $tlf,
						"address"               => $datacli[7],
						"email"                 => $datacli[1],
						"type_document_identification_id" => $this->type_identifity('31'),
						"type_organization_id"  => 1,
						"country_id"            => 46,
						"municipality_id"       => getMunicipality($datacli[6])["id"] ?? 429,
						"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
					];
				}
			}

			$datos = json_encode($datos,JSON_UNESCAPED_UNICODE); 


			switch($datax[0]){
				case 1:
					$tipo_doc = 'invoice/';
					break;
				case 2:
					$tipo_doc = 'credit-note/';
					break;
				case 3:
					$tipo_doc = 'debit-note/';
					break;
				case 5:
					$tipo_doc = 'document-support';
					break;
				case 6:
					$tipo_doc = 'note-document-support';
					break;
					
				case 14:
					$tipo_doc = 'pos/';
					break;
				case 15:
					$tipo_doc = 'pos/credit-note/';
					break;
				case 16:
					$tipo_doc = 'pos/debit-note/';
					break;
			}

			$curl_x = curl_init();

			curl_setopt_array($curl_x, array(
				CURLOPT_URL => $path_url.'/ubl2.1/'.$tipo_doc,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 120,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $datos,
				CURLOPT_HTTPHEADER => array(
					'Accept: application/json',
					'Content-Type: application/json',
					'X-CSRF-TOKEN: ',
					'Authorization: Bearer '.$token
				),
			));

			$response = json_decode(curl_exec($curl_x),true);
			$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
			curl_close($curl_x);

			$response["xml_base64_bytes"] = '';
			$response["application_response_base64_bytes"] = '';
			$response["attached_document_base64_bytes"] = '';
			$response["pdf_base64_bytes"] = '';
			$response["zip_base64_bytes"] = '';
			$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
			$tcude = str_replace("'","",$tcude);

			if (substr($cod_curl_doc, 0, 1) === "2") {
				
				if(!empty($response["is_valid"])){
					
					$cufee 	= $response["uuid"]; 
					$qrr   	= $response["qr_data"]; 

					if (
						($datax[0] <= 6 || in_array($tipox, [14, 15, 16])) && 
						isset($response["payload"]["customer"])
					) {
						$emails = $response["payload"]["customer"];
						$this->envio_correo($cufee,$emails["email"]);
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='', mensaje='', cufe_cude='$cufee', qr='$qrr', estado=2 WHERE id=$id_doc"; 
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
					return 1;
				}else{

					$msgg='';
					if(!empty($response['mail_sending_message']) or !empty($response['errors_messages'])){
						if(is_array($response['errors_messages'])){
							foreach($response['errors_messages'] as $value){$msgg .=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE) : $msgg;
						}

						if(is_array($response['mail_sending_message'])){
							foreach($response['mail_sending_message'] as $value){$msgg.=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
						}
					}
					if(isset($response['status_message'])){
						$msgg .= $response['status_message'];
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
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
					return 0;
				}
			}

			if (substr($cod_curl_doc, 0, 1) === "4" || substr($cod_curl_doc, 0, 1) === "5") {

				$msgg='';
				if(isset($response['errors'])){
					if(is_array($response['errors'])){
						foreach($response['errors'] as $value){$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;}
					}
				}
				if(isset($response['message'])){
					$msgg .= $response['message'];
				}

				
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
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

			}

			return 0;
		}
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	/*
		'resolution' 		=> $num_resolucion,
		'resolution_date' 	=> $fec_ini,
		'date_from'  		=> $fec_ini,
		'date_to'  			=> $fec_fin
	*/

	$data2 = array(
		'type_document_id' 	=> $tipo_doc_x,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	if($cod_curl_doc == 200){
		$this->sincronizar_resolucion();
	}

	return $cod_curl_doc;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$data2 = array(
		'type_document_id' 	=> $tipo_docx,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution/'.$id_api,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'X-CSRF-TOKEN: ',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	return $cod_curl_doc;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolutions',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response as $value){

		switch($value['type_document_id']){
			case 1:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (5,6,99)"; 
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
				break;
			case 5:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (3)"; 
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
				break;
			case 6:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (4)"; 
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
				break;
			case 12:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (8)"; 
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
				break;
			case 13:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (10)"; 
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
				break;
		}
	}
	return 1;
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/environment',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS =>'{"type_environment_id": '.$ambiente.'}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response["resolutions"] as $value){
		if ($value["prefix"] != "SETP" && $value["resolution"] != "18760000001") {
			$tipo_doc 	= $value["type_document_id"];
			$prefijo_x 	= $value["prefix"];
			$num_resoln = $value["resolution"]; 
			$fec_ini 	= $value["resolution_date"];
			$desde 		= $value["from"];  	
			$hasta 		= $value["to"];  		
			$fec_ini 	= $value["date_from"];  
			$fec_fi 	= $value["date_to"];
			$id_clx		= $value['id'];
			$id_key		= $value['technical_key'];

			$consecutivo = $desde - 1;

			$text_rsl = "RESOLUCION DIAN #".$num_resoln." DEL $fec_ini RANGO DEL $prefijo_x $desde AL $prefijo_x $hasta";
			if($fec_ini != '0001-01-01'){
				switch($value['type_document_id']){
					case 1:
						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (5,6,99)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '99', '$consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx',TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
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

						break;
					case 12:

						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (8)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '8', '$consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx', TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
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
						break;
				}
			}
		}
	}

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, convert(char(23),fecha_vence,121) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      else
      { 
          $nm_select = "
		SELECT  
			CASE
				WHEN movimiento = 3 THEN '5'
				WHEN movimiento = 4 THEN '6'
				ELSE '13'
			END,
			prefijo,
			valor_inicial,
			valor_final,
			if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()),'-01-01'),fecha_exp),
			fecha_vence
		FROM 
			factura_parametros 
		WHERE 
			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) 
			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)
	"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $data_rsl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $data_rsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $data_rsl = false;
          $data_rsl_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($data_rsl )) {
		foreach($data_rsl  as $aux_vlr) {
			$this->crear_resolucion($aux_vlr[0], $aux_vlr[1], $aux_vlr[2], $aux_vlr[3], '', $aux_vlr[4], $aux_vlr[5]);
		}
	} else {
		$this->sincronizar_resolucion();
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$tipo_a = ($tipo_aux == 2) ? 'events' : 'document';

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/'.$tipo_a.'/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;
	if($tipo_aux == 2){
		if(!empty($response['is_valid']) && is_array($response['events'])) {
			foreach($response['events'] as $value){
				if($value['response_code'] == '033'){
					$tipo_evento = 2;
					break;
				}
			}
			return $tipo_evento;
		}else if(isset($response['status_code'])){
			return ($response['status_code'] == '66') ? 1 : 0; 
		}else{
			return 1;
		}
	}
	if($tipo_aux == 1){
		if (isset($response['is_valid'])) {

			if (isset($response['class']) && $response['class'] == 'Payroll') {
				return $response; 
			}

			return ($response['is_valid'] == true) ? 1 : 0; 

		}else{
			return 0;
		}
	}

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://tti.apifacturacionelectronica.com/api/ubl2.1/status/events/'.$cufex,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": 1
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer KhAL4k66xgk1YNPmHmObQpC8mBzSnXoS6u15A4jlRV0brGuEnU2tsL8EfJcKFXjGkGl5NbDryibNwKfw'
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;

	if(!empty($response['is_valid']) && is_array($response['events'])){
		foreach($response['events'] as $value){
			if($value['response_code'] == '033'){
				$tipo_evento = 2;
				break;
			}
		}
		return $tipo_evento;
	}else if(isset($response['status_code'])){
		return ($response['status_code'] == '66') ? 1 : 0; 
	}else{
		return 1;
	}

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/document/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	if($cod_curl_doc == 200){
		if($tipo_aux == 'pdf'){
			return $response['pdf_base64_bytes']; 
		}else{
			return $response['xml_base64_bytes']; 
		}
	}
	return '';

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			fc.datos_adicionales 
		FROM 
			factura_caja fc 
		WHERE 
			fc.id_t = '".$factura_id."' AND
			fc.datos_adicionales LIKE '%file_name%'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_factura_caja_adicionales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_factura_caja_adicionales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_factura_caja_adicionales = false;
          $ds_factura_caja_adicionales_erro = $this->Db->ErrorMsg();
      } 
;

	if (empty($ds_factura_caja_adicionales ) && empty($ds_factura_caja_adicionales[0][0])) return [];

	$adicionales = json_decode($ds_factura_caja_adicionales[0][0], true);

	return !empty($adicionales['archivos']) ? $adicionales['archivos'] : [];
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	$anexos = [];
	$arr_archivos_adjuntos = $this->obtener_factura_adjuntos($factura_documento_id);

	if (empty($arr_archivos_adjuntos)) {
		return $anexos;
	}

	$zip_obj = new ZipArchive();
	$zipFilePath = '../_lib/tmp/archivos_adjuntos.zip';

	if ($zip_obj->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) {
				$zip_obj->addFile($file["path"], basename($file["path"]));
			}
		}

		$zip_obj->close();

		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) unlink($file["path"]);
		}
	}

	if (file_exists($zipFilePath)) {
		$zipFileBase64 = base64_encode(file_get_contents($zipFilePath));

		$anexos = [
			"name" => "archivos_adjuntos.zip",
			"base64_bytes" => $zipFileBase64,
		];

		unlink($zipFilePath);
	}

	return $anexos;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	switch ($documento_tipo) {
		case 1:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM 
					factura_caja fc 
					JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE 
					fc.id_t = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_fta_factura_caja = array();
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
                        $ds_fta_factura_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_fta_factura_caja = false;
          $ds_fta_factura_caja_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($ds_fta_factura_caja ) ? $ds_fta_factura_caja[0][0] : 0;

		case 2:

			$nota_directa = 0;

			 
      $nm_select = "SELECT fd.nota_directa FROM factura_dian fd WHERE fd.tipo = '$documento_tipo' AND 
					fd.fta = '$documento_id';
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nota_credito_directa = array();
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
                        $ds_nota_credito_directa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nota_credito_directa = false;
          $ds_nota_credito_directa_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty($ds_nota_credito_directa )){
				$nota_directa = $ds_nota_credito_directa[0][0];
			}

			if($nota_directa == 0){
				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						devolucion_venta dv
					JOIN centrocostos cc ON cc.codigoempresa = dv.centro_costo
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE dv.id_t = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_devol = array();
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
                        $ds_devol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_devol = false;
          $ds_devol_erro = $this->Db->ErrorMsg();
      } 
;
				return !empty($ds_devol ) ? $ds_devol[0][0] : 0;

			} else {

				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						notas_credito nc
					JOIN centrocostos cc ON cc.codigoempresa = nc.sede
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE nc.idnota = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_not_credito_dir = array();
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
                        $ds_not_credito_dir[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_not_credito_dir = false;
          $ds_not_credito_dir_erro = $this->Db->ErrorMsg();
      } 
;

				return !empty($ds_not_credito_dir ) ? $ds_not_credito_dir[0][0] : 0;

			}


		case 3:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM ndebito_fact_cliente ndfc
				JOIN empresa_subcentrocosto esub ON esub.id = ndfc.subcentro
				JOIN centrocostos cc ON cc.codigoempresa = esub.id_sede
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE ndfc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ndebito_client = array();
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
                        $ds_ndebito_client[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ndebito_client = false;
          $ds_ndebito_client_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($ds_ndebito_client ) ? $ds_ndebito_client[0][0] : 0;

		case 5:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM _tmp_orden_compra toc 
				JOIN centrocostos cc ON cc.codigoempresa = toc.ccostos
				JOIN empresa e ON e.codigoempresa = cc.codigoempresa
				WHERE toc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_docsoporte = array();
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
                        $ds_docsoporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_docsoporte = false;
          $ds_docsoporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($ds_docsoporte ) ? $ds_docsoporte[0][0] : 0;

		case 6:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM notacredito nc 
				JOIN centrocostos cc ON cc.codigoempresa = nc.centrocosto
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE nc.idt = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nota_doc_soporte = array();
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
                        $ds_nota_doc_soporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nota_doc_soporte = false;
          $ds_nota_doc_soporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($ds_nota_doc_soporte ) ? $ds_nota_doc_soporte[0][0] : 0;
	}
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	$x_document_base64 = '';

	$usa_pdf_proveedor = $this->usar_pdf_proveedor($documento_id, $documento_tipo);

	if ($usa_pdf_proveedor == 0) {
		return $x_document_base64;
	}

	if (!empty($documento_id) && !empty($documento_tipo)) {
		$ruta_pdf_s = "";
		switch ($documento_tipo) {

			case 1:
				$ruta_pdf_s = generar_pdf_factura_server($documento_id, $respuesta);
				break;
			case 2:
				$ruta_pdf_s = generar_pdf_nota_credito_server($documento_id, $respuesta);
				break;
			case 3:
				$ruta_pdf_s = generar_pdf_nota_debito_server($documento_id, $respuesta);
				break;
			case 5:
				$ruta_pdf_s = generar_pdf_doc_soporte_server($documento_id, $respuesta);
				break;
			case 6:
				$ruta_pdf_s	= generar_pdf_nota_doc_soporte_server($documento_id, $respuesta);
				break;

		}

		if(!empty($ruta_pdf_s)) {

			$x_document_base64 = convertir_factura_base64($ruta_pdf_s);


			unlink($ruta_pdf_s);
		}
	}

	return $x_document_base64;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  


	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	if($correo != ''){
		$emails = [];

		if ($documento_tipo == 1 && !empty($documento_id)) {
			$anexos_comprmidos = $this->comprimir_adjuntos($documento_id);

			if (!empty($anexos_comprmidos)) {
				$emails["annexes"] = $anexos_comprmidos;
			}
		}

		$pdf_base64 = $this->generar_pdf_base64($documento_id, $documento_tipo, $respuesta);

		if (!empty($pdf_base64)) {
			$emails["pdf_base64_bytes"] = $pdf_base64;
		}


		$curlx = curl_init();

		$correo = trim($correo);

		$emails["to"] = [["email" => $correo]];
		$emails["page_link"] = "https://terapps.net";

		$datax = json_encode($emails,JSON_UNESCAPED_UNICODE);

		curl_setopt_array($curlx, array(
			CURLOPT_URL => $path_url.'/ubl2.1/mail/send/'.$cufe,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 120,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>$datax,
			CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'Authorization: Bearer '.$token
			),
		));

		$response = json_decode(curl_exec($curlx),true);
		$cod_curl_x  = curl_getinfo($curlx, CURLINFO_HTTP_CODE);
		curl_close($curlx);

		if($cod_curl_x == 200){
			return 1; 
		}

	}else{
		return 0;
	}


$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	switch($num){
		case "11":
			return 1;
			break; 
		case "12":
			return 2;
			break; 
		case "13":
			return 3;
			break; 
		case "21":   
			return 4;
			break; 
		case "22":
			return 5;
			break; 
		case "31":
			return 6; 
			break;
		case "41":
			return 7;
			break; 
		case "42":
			return 8;
			break; 
		case "50":
			return 9;
			break; 
		case "91":
			return 11;
			break;
		case "47":
			return 24;
			break;
	}

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	switch($text){
		case "09":
			return 9;  
			/*AIU*/
			break;
		case "10":
			return 10;
			/*Estandar*/
			break;
		case "11":
			return 11;
			/*Mandatos*/
			break;
		case "12":
			return 12;
			/*Transporte*/
			break;
		case "20":
			return 13;
			/*Nota Crédito que referencia una factura electrónica.*/
			break;
		case "22":
			return 14;
			/*Nota Crédito sin referencia a facturas.*/
			break;
		case "30":
			return 16;
			/*Nota Débito que referencia una factura electrónica.*/
			break;
		case "32":
			return 17;
			/*Nota Débito sin referencia a facturas.*/
			break;
		case "13":
			return 25;
			/*Cambiario*/
			break;
		case "20-POS":
			return 27;
			/*Día Sin IVA*/
			break;
		case "DS10": 
			return 28;
			/*Residente*/
			break;
		case "DS11":
			return 29;
			/*No Residente*/
			break;
	}

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  	
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart = false;
          $ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($ds_ivart ))	{
		$resultt["porcc"] = ($ds_ivart[0][0]/100);
		$resultt["diner"] = $ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $ds_ivart[0][2];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  	

	 
      $nm_select = "SELECT a.inc_porcentaje, a.inc_valor, 0 as p, a.sobretasa, 
	if(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, 1 , 0),
	if(FIND_IN_SET('4',replace(g.impuestos_compra,';',',')) > 0, 1 , 0) 
	FROM articulo a join grupo g ON (g.idgrupo=a.grupo)
	WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $imp_x = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $imp_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $imp_x = false;
          $imp_x_erro = $this->Db->ErrorMsg();
      } 
;

	$ret_imp = $imp_x[0][4];
	$ret_sob = $imp_x[0][5];

	$datoxx = [];
	if(!empty ($imp_x )){
		$datoxx["porcc"] 	= ($imp_x[0][0]/100)*$ret_imp;
		$datoxx["diner"] 	= $imp_x[0][1]*$ret_imp;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= $imp_x[0][3]*$ret_sob;
	}else{
		$datoxx["porcc"] 	= 0;
		$datoxx["diner"] 	= 0;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= 0;
	}

	return $datoxx;
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  
	$long = strlen($nit)-1;
	$digitos = str_split($nit);
	$numerador =0;
	$divisor = 11;
	$primo[0]=3;
	$primo[1]=7;
	$primo[2]=13;
	$primo[3]=17;
	$primo[4]=19;
	$primo[5]=23;
	$primo[6]=29;
	$primo[7]=37;
	$primo[8]=41;
	$primo[9]=43;
	$primo[10]=47;
	$primo[11]=53;
	$primo[12]=59;
	$primo[13]=67;
	$primo[14]=71;


	for ($t=$long;$t>=0;$t--)
	{
		$indi = $long-$t;
		$numerador = $numerador + ($digitos[$t]*$primo[$indi]);
	}

	$residuo = $numerador % $divisor;

	if ($residuo == 0)
	{
		$digitover = 0;
	}
	else
	{
		if ($residuo == 1)
		{
			$digitover = 1;
		}
		else
		{
			$digitover = ($divisor - $residuo);
		}
	}

	return $digitover;

$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_resolid = false;
          $ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($ds_resolid )){

		$conse_actual = $ds_resolid[0][5];
		$conse_fin = $ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_ven_xce = $ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_ven_xce) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["fecha_exp"] = $ds_resolid[0][16];
		$result_res["fecha_ven"] = $fecha_ven_xce;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $ds_resolid[0][6];
		$result_res["conse_final"] = $ds_resolid[0][7];
		$result_res["prefijo"] = $ds_resolid[0][2];
		$result_res["centro_costo"] = $ds_resolid[0][1];
		$result_res["observacion"] = $ds_resolid[0][9];
		$result_res["resolucion"] = $ds_resolid[0][3]." de ".$ds_resolid[0][2]." ".$ds_resolid[0][6]." a ".$ds_resolid[0][2]." ".$ds_resolid[0][7];
		$result_res["electronica"] = $ds_resolid[0][12];
		$result_res["numero"] = $ds_resolid[0][13];
		$result_res["id_cloud"] = $ds_resolid[0][19];
		$result_res["es_pos_electronico"] = $ds_resolid[0][20];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'on';
  

	$status = false;

	 
      $nm_select = "SELECT factura FROM factura_dian WHERE id=$factura_dian_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_verificar = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_verificar[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_verificar = false;
          $ds_verificar_erro = $this->Db->ErrorMsg();
      } 
;

	$value_fact = !empty($ds_verificar ) ? $ds_verificar[0][0] : '';

	if(empty($value_fact)){
		return $status;
	}

	$datos_api = $this->get_datos_api();
	$path_url  = $datos_api["path"];
	$token     = $datos_api["token"];
	$ambiente  = $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/logs/'.$value_fact,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		)
	));

	$response = json_decode(curl_exec($curl), true);

	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);


	if(!empty($response[0]["is_valid"])){

		if($cod_curl_doc == 200) {

			$status = true;
			$cufe_cude = $response[0]["uuid"];
			$qr = $response[0]["qr_data"];
			$tipocufe = '';
			$mensaje = '';
			$estado = 2;

			$update_table  = 'factura_dian';
			$update_where  = "id = '". $factura_dian_id ."'";
			$update_fields = [
				"cufe_cude = '". $cufe_cude ."'",
				"qr = '". $qr ."'",
				"tipocufe = '". $tipocufe ."'",
				"mensaje = '". $mensaje ."'",
				"estado = '". $estado ."'"
			];

			$update_sql = 'UPDATE ' . $update_table
				. ' SET '   . implode(', ', $update_fields)
				. ' WHERE ' . $update_where;
			
     $nm_select = $update_sql; 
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

		}

	}

	return $status;
$_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_reporte_dian_service']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_reporte_dian_service($nmgp_val);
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
            nm_limpa_str_blank_reporte_dian_service($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_reporte_dian_service']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_reporte_dian_service") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_reporte_dian_service']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_POST["nit_emp"];
       nm_limpa_str_blank_reporte_dian_service($_SESSION["nit_emp"]);
   }
   if (isset($_GET["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = $_GET["nit_emp"];
       nm_limpa_str_blank_reporte_dian_service($_SESSION["nit_emp"]);
   }
   if (!isset($_SESSION["nit_emp"])) 
   {
       $_SESSION["nit_emp"] = "";
   }
   if (isset($_POST["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_POST["usr_login"];
       nm_limpa_str_blank_reporte_dian_service($_SESSION["usr_login"]);
   }
   if (isset($_GET["usr_login"])) 
   {
       $_SESSION["usr_login"] = $_GET["usr_login"];
       nm_limpa_str_blank_reporte_dian_service($_SESSION["usr_login"]);
   }
   if (!isset($_SESSION["usr_login"])) 
   {
       $_SESSION["usr_login"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_reporte_dian_service";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_reporte_dian_service' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_reporte_dian_service' == $sReferer || 'blank_reporte_dian_service_' == substr($sReferer, 0, 27))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_reporte_dian_service')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_reporte_dian_service']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_reporte_dian_service_erro.php");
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
                nm_limpa_str_blank_reporte_dian_service($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($nit_emp)) 
       {
           $_SESSION['nit_emp'] = $nit_emp;
           nm_limpa_str_blank_reporte_dian_service($_SESSION["nit_emp"]);
       }
       if (isset($usr_login)) 
       {
           $_SESSION['usr_login'] = $usr_login;
           nm_limpa_str_blank_reporte_dian_service($_SESSION["usr_login"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_reporte_dian_service = new blank_reporte_dian_service_apl();
   $contr_blank_reporte_dian_service->controle();
//
   function nm_limpa_str_blank_reporte_dian_service(&$str)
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

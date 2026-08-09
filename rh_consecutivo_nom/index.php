<?php
   include_once('rh_consecutivo_nom_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class rh_consecutivo_nom_ini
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
      $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "rh_consecutivo_nom"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "camilocorrea"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20210917"; 
      $this->nm_hr_criacao   = "183156"; 
      $this->nm_autor_alt    = "alejodelgado"; 
      $this->nm_dt_ult_alt   = ""; 
      $this->nm_hr_ult_alt   = ""; 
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
      $this->path_prod       = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_doc'];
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
      if (!isset($_SESSION['scriptcase']['rh_consecutivo_nom']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['rh_consecutivo_nom']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['rh_consecutivo_nom']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/rh_consecutivo_nom';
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
      $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['rh_consecutivo_nom']['actual_lang']) || $_SESSION['scriptcase']['rh_consecutivo_nom']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['rh_consecutivo_nom']['actual_lang'] = $this->str_lang;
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
          include_once("rh_consecutivo_nom_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["rh_consecutivo_nom"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["rh_consecutivo_nom"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['path_doc'] = $this->path_doc; 
      $_SESSION['scriptcase']['nm_path_prod'] = $this->root . $this->path_prod . "/"; 
      if (empty($this->path_imag_cab))
      {
          $this->path_imag_cab = $this->path_img_global;
      }
      if (!is_dir($this->root . $this->path_prod))
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:'Play', sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=40); opacity:0.4; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:hover { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:active { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_disabled { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=45); opacity:0.45; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_selected { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_image { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:hover { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:active { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image_disabled { font-family:'Play', sans-serif; filter: alpha(opacity=40); opacity:0.4;  }";
          echo ".scButton_image_selected { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scLink_default { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo "</style>";
          echo "<table width=\"80%\" border=\"1\" height=\"117\">";
          echo "<tr>";
          echo "   <td bgcolor=\"\">";
          echo "       <b><font size=\"4\">" . $this->Nm_lang['lang_errm_cmlb_nfnd'] . "</font>";
          echo "  " . $this->root . $this->path_prod;
          echo "   </b></td>";
          echo " </tr>";
          echo "</table>";
          if (!$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "rh_consecutivo_nom_erro.class.php"); 
      $this->Erro = new rh_consecutivo_nom_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('rh_consecutivo_nom'); 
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
      if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQFYDQFGD1veVWBODMrYZSJqDWXCVEX7HQJmZ1BOHANOZMJeDMzGVkJ3HEXCHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWFaHIF7HQBqZSBqHANOHQFUDMvCHArsDWr/HMJwHQXGDuFaD1vOVWJeDMrYVcXKHEF/VoBiHQFYZkFGHANOHQBqDMvCHErCHEXCHMJsHQXGDQFUHIrwHuBODMNODkB/H5XCHMF7DcBwH9B/HIrwV5JeDMBYDkBsH5FYHMBqHQJeH9FUDSBYHQJeHgrwVcBUDur/HIJsHQFYZkBiHIBeHQX7HgBeHEJqDuJeHMFaHQXGDuBqDSzGVWJeHgrwVcB/DWB3VEX7HQFYZkFGHArYHuFUHgNOHENiDWF/DoJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBOHQBqZSBqZ1rYHQFaHgNKHEJqDuJeHIBOHQXGDuFaZ1N7HuB/DMNODkBsDWFaHIFUHQFYZ1BOHANOHuB/DMvCHErCH5FYHMJeHQXGDQFUHANOHQFaHgrwVcB/DWB3VoFGDcBwH9B/HIrwV5JeDMBYDkBsH5FYHIF7HQJeH9BiDSrwHuraHgvOVcB/HEF/HIBiHQFYZ1BOHAN7HQNUHgveZSJqHEXCHIraHQXGDQFUDSzGVWJeDMrYDkBsH5FqHMF7HQFYZ1BODSNOHQJsHgNKHErCDWr/HMJsDcJUZSX7HIBeD5BqHgvsZSJ3H5FqHMBqHQBqVINUHIBeHuFGDMveDkXKDWB3DoJeHQXGDQFUHANOHQJsDMzGDkBsDur/HINUHQFYZkBiHAvCZMBOHgNKZSJ3H5X/ZuB/HQXGDuFaZ1N7HuBODMvOZSJqH5B3VEraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwV5JeHgvsVcFCH5XCDoX7DcNwH9BqD1NaZMJwHgvCZSJqDWF/DoJeD9XsZSX7HIrwV5BOHgvsVcBOV5X/VoFaHQBsZSB/DSrYV5FGDMzGHEJGH5X/DoB/HQNmH9X7HABYVWJsDMBYVcBODWFaDoFUDcJUZkFUZ1BeZMBqHgBYHAFKV5FaZuBqD9NmZSFGHIrwV5BOHuNODkBOV5X7VENUHQFYH9FaD1rwD5rqDErKVkXeHEFqDoBOD9NmDQJsD1BeV5FUHuzGDkBOH5XKVoraDcBwH9B/HIrwV5JeDMBYDkBsH5FYDoXGDcJeZSFUZ1rwD5BOHuNODkFCH5FqVENUDcNwH9FaD1rKV5FaDErKVkXeDWX7DoBOD9NwDQJwD1BeV5BqHgrKVcFCDWJeVErqDcJUZ1FaHAN7HQJwDEBODkFeH5FYVoFGHQJKDQFaD1BeV5BODMNOVcBUDuX7HMX7HQXGZSBOHArKHQFGHgBeZSJGH5X/ZuJeHQXOZ9XGHANOHQJsDMvmVcFKV5BmVoBqD9BsZkFGHAvsD5FaDErKVkXeDuJeDoFUDcJeZSX7Z1rwD5NUHuzGDkBODWFYVoBqD9BiZ1FaD1rKV5JeDEvsVkXeV5FaDoFUD9XsH9X7Z1rwD5F7DMrwVIFCDWXCDoX7D9XOZ1FGHArKV5FUDMrYZSXeV5FqHIJsHQJKDQJsZ1vCV5FGHuNOV9FeDWXCHIF7D9BiZSBOZ1BeHuX7HgvsDkB/DurmVoFGHQJeDQJsZ1rwV5JeHgrwV9FeDWXCDoJsDcBwH9B/Z1rYHQJwDMzGHEJGDWF/DoFUDcJeH9FGHANOV5JwHuNOVIFCHEF/DoraHQJmZ1F7Z1vmD5rqDEBOHArCDWBmDoJeHQBiDQBqHAvmV5XGDMvOV9BUDWB3VoX7HQNmZkFGHArKV5FUDMrYZSXeV5FqHIJsDcXGDQJsDSN7D5B/HuBYZSJqDWB3DoXGD9JmVINUHANOZMXGDMzGHEJGDWXCHMBiHQJeDQFaHAveD5NUHgNKDkBOV5FYHMBiHQJmZ1B/HIrwV5FaDEBeVkXeDWX7VoBiDcBwDQJwHANOV5JwHgNKVcFeH5XCDoraD9BsZ1F7HIBeD5NUDMzGHEFiV5FaHIJsD9XsZ9JeD1BeD5F7DMvmVcBUHEX/DoJsHQNmZ1XGZ1veZMNU";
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
          if (!$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan'])) 
          { 
              if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno'])) 
              { 
                  echo "<a href='" . $_SESSION['scriptcase']['nm_sc_retorno'] . "' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_WhiteSmoke2_bvoltar.gif' title='" . $this->Nm_lang['lang_btns_rtrn_scrp_hint'] . "' align=absmiddle></a> \n" ; 
              } 
              else 
              { 
                  echo "<a href='$nm_url_saida' target='_self'><img border='0' src='" . $this->path_botoes . "/nm_WhiteSmoke2_bsair.gif' title='" . $this->Nm_lang['lang_btns_exit_appl_hint'] . "' align=absmiddle></a> \n" ; 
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
              if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']) && $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil']) && $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['embutida_init']) 
      {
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
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date1'];
      }
// 
      if (!empty($this->nm_falta_var) || !empty($this->nm_falta_var_db) || $nm_crit_perfil)
      {
          echo "<style type=\"text/css\">";
          echo ".scButton_default { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:hover { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default:active { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#888887; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_disabled { font-family:'Play', sans-serif; color:#999999; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=40); opacity:0.4; line-height:18px; height:18px; padding:5px 10px; cursor:default;  }";
          echo ".scButton_default_selected { font-family:'Play', sans-serif; color:#222; font-size:11px; font-weight:normal; text-shadow:0px 1px 0px #FFF; text-decoration:none; border-width:1px; border-color:#D8D8D8; border-style:solid; border-radius:3px; background-color:#F5F5F5; filter: alpha(opacity=100); opacity:1; line-height:18px; height:18px; padding:5px 10px; cursor:pointer;  }";
          echo ".scButton_default_list { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:hover { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list:active { font-family:'Play', sans-serif; color:#3C4858; font-size:13px; text-decoration:none; background-color:#EFF2F7; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_disabled { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=45); opacity:0.45; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_default_list_selected { color:#3C4858; font-family:'Play', sans-serif; font-size:13px; text-decoration:none; background-color:#ffffff; filter: alpha(opacity=100); opacity:1; padding:6px 52px 6px 15px; cursor:pointer;  }";
          echo ".scButton_image { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:hover { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image:active { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scButton_image_disabled { font-family:'Play', sans-serif; filter: alpha(opacity=40); opacity:0.4;  }";
          echo ".scButton_image_selected { font-family:'Play', sans-serif; filter: alpha(opacity=100); opacity:1;  }";
          echo ".scLink_default { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #0000AA;  }";
          echo ".scLink_default:visited { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:active { text-decoration: underline; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
          echo ".scLink_default:hover { text-decoration: none; font-family: 'Play', sans-serif; font-size: 12px; color: #595959;  }";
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
          if (!$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_sep_date1'];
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['rh_consecutivo_nom']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class rh_consecutivo_nom_apl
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

      $this->Ini = new rh_consecutivo_nom_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['rh_consecutivo_nom']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['rh_consecutivo_nom']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['rh_consecutivo_nom']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['rh_consecutivo_nom'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['rh_consecutivo_nom']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['rh_consecutivo_nom']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('rh_consecutivo_nom') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['rh_consecutivo_nom']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "rh_consecutivo_nom")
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['rh_consecutivo_nom']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['rh_consecutivo_nom']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['rh_consecutivo_nom']['exit'];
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
      include_once($this->Ini->path_aplicacao . "rh_consecutivo_nom_erro.class.php"); 
      $this->Erro      = new rh_consecutivo_nom_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  $dataRequest = json_decode(file_get_contents("php://input"), true);

switch ($dataRequest["tipo"]) {
	case 'GET_NOMINAS_MENSUALES':
		echo $this->get_nominas_mensuales($dataRequest);
	break;
		
	case 'GET_DETALLE_NOMINAS_MENSUALES':
		echo $this->get_detalle_nominas_mensuales($dataRequest);
	break;
	
	case 'GET_DETALLE_NOMINAS_PAGO':
		echo $this->get_detalle_nominas_pagos($dataRequest);
	break;
		
	case 'SEND_NOMINAS':
		echo $this->send_nominas($dataRequest);
	break;
}
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off'; 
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
function deduccion($iden_prenomina, $tipo_api)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT 
	sum(v.valor) AS amount,     
	(SELECT nombre FROM rh_novedades WHERE idnovedades = v.id_novedad) AS description,
	(v.porcentaje) AS percentage,
	(0) AS private_sanction,
	(0) AS public_sanction,
	(SELECT if($tipo_api = 1,descripcion,nov_factory) from rh_novedades_dian where id =(SELECT con_dian FROM rh_novedades
	WHERE idnovedades = v.id_novedad)) AS coded,
	(SELECT con_dian FROM rh_novedades WHERE idnovedades = v.id_novedad) as idnovdian
FROM rh_prenomina_detalle AS v
WHERE v.idmaestro in ($iden_prenomina) and v.bandera =2
group by v.id_novedad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsem = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsem = false;
          $dsem_erro = $this->Db->ErrorMsg();
      } 
;


$deductions = [];
if(!empty($dsem )){
	
	$otrasded = [];
	$otrd = [];
	
	foreach($dsem  as $vlr){
		
		if($tipo_api == 1){
		
			if($vlr[6] >= 34 and $vlr[6]<=38){
				$deduction = [
					"amount"            => round($vlr[0],2),
					"percentage"        => round($vlr[2],2),
					"code"              => $vlr[5]
				];
			}

			if($vlr[6] >= 39 and $vlr[6]<=49){
				$deduction = [
					"amount"            => round($vlr[0],2),
					"code"              => $vlr[5]
				];
			}

			if($vlr[6] == 50){
				$deduction = [
					"private-sanction"  => $vlr[3],
					"public-sanction"   => $vlr[4],
					"code"              => $vlr[5]
				];
			}

			if($vlr[6] >= 51 and $vlr[6]<=52){
				$deduction = [
					"amount"            => round($vlr[0],2),
					"description"       => $vlr[1],
					"code"              => $vlr[5]
				];
			}
			array_push($deductions, $deduction); 
		}else{
		
			$deduc = ['afc','cooperativa','deuda','educacion','embargoFiscal','pensionVoluntaria','planComplementarios',
					  'reintegro','retencionFuente'];

			if(in_array($vlr[5],$deduc)){
				$deductions[$vlr[5]] = number_format($vlr[0],2,'.','');
			}

			if($vlr[5] == 'anticipos'){
				$deductions[$vlr[5]] = [['montoanticipo' => number_format($vlr[0],2,'.','')]];
			}

			if($vlr[5] == 'fondosPensiones' or $vlr[5] == 'salud'  or $vlr[5] == 'sindicatos'){
				$deductions[$vlr[5]] = [[ 
					'deduccion' => number_format($vlr[0],2,'.',''),
					'porcentaje' => number_format($vlr[2],2,'.','')
				]];
			}

			if($vlr[5] == 'fondosSP' or $vlr[5] == 'fondosSP-SUB'){
				if($vlr[5] == 'fondosSP-SUB'){
					array_push($otrd,[
						'deduccionSub' => number_format($vlr[0],2,'.',''),
						'porcentajeSub' => number_format($vlr[2],2,'.','')
					]);
				}else{
					array_push($otrd,[
						'deduccionSP' => number_format($vlr[0],2,'.',''),		  
						'porcentaje' => number_format($vlr[2],2,'.','')
					]);
				}
			}

			if($vlr[5] == 'otrasDeducciones' ){
				array_push($otrasded, ['montootraDeduccion' => number_format($vlr[0],2,'.','')]);
			}
			
			if($vlr[5] == 'pagosTerceros'){
				$deductions[$vlr[5]] = [[ 
					'montopagotercero' => number_format($vlr[0],2,'.','')
				]];
				
			}

			if($vlr[5] == 'libranzas'){
				$deductions[$vlr[5]] = [[ 
					'descripcion' => strval($vlr[1]),
					'montoanticipo' => number_format($vlr[0],2,'.','')
				]];
			
			}
			
			if($vlr[5] == 'sancion'){
				$deductions[$vlr[5]] = [[ 
					'sancionPublic' => number_format($vlr[4],2,'.',''),
					'sancionPriv' => number_format($vlr[3],2,'.','')			
				]];
			}
		}
		
	}
	
	if(count($otrasded) > 0){						   
		$deductions['otrasDeducciones'] = $otrasded;
	}
		
	if(count($otrd) > 0){						   
		$deductions['fondosSP'] = $otrd;
	}
}

return $deductions;
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function devengado($iden_prenomina, $tipo_api)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  

 
      $nm_select = "SELECT 
	(v.porcentaje) AS percentage,
	(SELECT n.inca_tipo FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS medical_leave_type,
	(SELECT n.fecha_fin FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS final_date,
	(SELECT n.fecha_inicio FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS initial_date,
	sum(v.cant_horas) AS hours,
	(SELECT n.hora_fin FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS final_time,
	(SELECT n.hora_inicio FROM rh_novedadnom AS n  WHERE n.id_novedadnom= v.id_novnom) AS initial_time,
	0  AS estraordinaty_compensation,
	0 AS ordinary_compensation,
	sum(v.cant_dias) AS days,
	if(v.const_sal=1,SUM(v.valor),0) AS amount,
	if(v.const_sal=2,SUM(v.valor),0) AS amount_ns,
	(SELECT if($tipo_api = 1,descripcion,nov_factory) from rh_novedades_dian where id =(SELECT con_dian FROM rh_novedades
	WHERE idnovedades = v.id_novedad)) AS coded,
	sum(0) AS cesantias_interest,
	(SELECT nombre FROM rh_novedades WHERE idnovedades = v.id_novedad) AS description,
	(SELECT con_dian FROM rh_novedades WHERE idnovedades = v.id_novedad) as idnovdian,
	(SELECT rf.factor FROM rh_novedades rn join rh_parafiscales rf on (rn.factor__multiplicador=rf.id_para) 
	WHERE idnovedades = v.id_novedad) as prx
FROM rh_prenomina_detalle AS v
WHERE v.idmaestro in ($iden_prenomina) and v.bandera =1  
group by v.id_novedad
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsem = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsem = false;
          $dsem_erro = $this->Db->ErrorMsg();
      } 
;





$accruals = [];
if(!empty($dsem )){
	
	$otrd = [];
	$otrh = [];
	$otrl = [];
	$otrv = [];

	foreach($dsem  as $vlr){
		
		if($tipo_api == 1){
			if($vlr[15] == 2 OR ($vlr[15] >=7 AND $vlr[15]<=15)){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => round(($vlr[10]),2)
				];
			}
			if($vlr[15] == 1 OR ($vlr[15] >=3 AND $vlr[15]<=6 )){
				$accrual = [
					"code"                       => $vlr[12]	
				];
				if($vlr[10] > 0){
					$accrual["amount"] = round(($vlr[10]),2);
				}else{
					$accrual["amount-ns"] = round(($vlr[11]),2);
				}
				                    
					                 
			}
			if($vlr[15] >=18 AND $vlr[15]<=24){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => round(($vlr[10]),2),
					"hours"                      => (int)$vlr[4]
				];
			}
			if($vlr[15] ==25 || $vlr[15]==26 || $vlr[15] ==29 || $vlr[15]==30){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => ($vlr[10] > 0) ?  round(($vlr[10]),2) : round(($vlr[11]),2) ,
					"days"                       => (int)$vlr[9]
				];
			}

			
			if($vlr[15] ==27 || $vlr[15]==28){
				$accrual = [
					"code"                       => $vlr[12],
					"days"                       => (int)$vlr[9]
				];
			}
			if($vlr[15] ==53){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => round(($vlr[10]),2),
					"days"                       => (int)$vlr[9]
				];
			}
			
			if($vlr[15] ==17){
				$accrual = [
					"code"                       => $vlr[12],
					"days"                       => (int)$vlr[9]
				];
				if($vlr[10] > 0){
					$accrual["amount"] = round(($vlr[10]),2);
				}else{
					$accrual["amount-ns"] = round(($vlr[11]),2);
				}
			}

			if($vlr[15] ==31 ){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => round(($vlr[10]),2),
					"percentage"                 => round(($vlr[0]),2)
				];
			}

			if($vlr[15] ==32 ){
				$accrual = [
					"code"                       => $vlr[12],
					"extraordinary-compensation" => (int)$vlr[7],
					"ordinary-compensation"      => (int)$vlr[8]
				];
			}

			if($vlr[15] ==33 ){
				switch($vlr[1]){
					case 1:
						$tipo_incapacidad='COMUN';
						break;
					case 2:
						$tipo_incapacidad='LABORAL';
						break;
					case 3:
						$tipo_incapacidad='PROFESIONAL';
						break;
				}

				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => round(($vlr[10]),2),
					"days"                       => (int)$vlr[9],
					"medical-leave-type"         => $tipo_incapacidad
				];
			}

			if($vlr[15] ==16 ){
				$accrual = [
					"code"                       => $vlr[12],
					"amount"                     => ($vlr[10] > 0) ? round(($vlr[10]),2) : '',
					"amount-ns"                  => round(($vlr[11]),2),
					"description"                => $vlr[14]  
				];
			}
			
			array_push($accruals, $accrual); 
		}else{
		
			$deven = ['apoyoSost','bonifRetiro','dotacion','indemnizacion','reintegro','teletrabajo'];

			if(in_array($vlr[12],$deven)){
				$accruals[$vlr[12]] = number_format($vlr[10],2,'.','');
			}

			if($vlr[12] == 'anticipos'){
				$accruals[$vlr[12]] = [[ 
					'montoanticipo' => number_format($vlr[10],2,'.','')
				]];
			}
			
			if($vlr[12] == 'pagosTerceros'){
				$accruals[$vlr[12]] = [[ 
					'montopagotercero' => number_format($vlr[10],2,'.','')
				]];
			}
			
			if($vlr[12] == 'auxilios'){
				if($vlr[10] > 0){
					$accruals[$vlr[12]] = [[ 
						'auxilioS'   => number_format($vlr[10],2,'.','')
					]];
				}else{
					$accruals[$vlr[12]] = [[ 
						'auxilioNS'  => number_format($vlr[11],2,'.','')
					]];
				}
			}
			
			if($vlr[12] == 'basico'){
				$accruals[$vlr[12]] = [[ 
					'diasTrabajados' 	=> strval((int)$vlr[9]),
					'sueldoTrabajado' 	=> number_format($vlr[10],2,'.','')
				]];
				
			}
			
			if($vlr[12] == 'primas'){
				if($vlr[10] > 0){
					$accruals[$vlr[12]] = [[ 
						'cantidad' 	=> strval((int)$vlr[9]),
						'pago' 		=> number_format($vlr[10],2,'.','')
					]];
				}else{
					$accruals[$vlr[12]] = [[ 
						'cantidad' 	=> strval((int)$vlr[9]),
						'pagoNS' 	=> number_format($vlr[11],2,'.','')
					]];
				}
			}
			
			if($vlr[12] == 'huelgasLegales'){
				$accruals[$vlr[12]] = [[ 
					'cantidad' 	=> strval((int)$vlr[9])
				]];	
			}
			
			if($vlr[12] == 'bonificaciones'){
				if($vlr[10] > 0){
					$accruals[$vlr[12]] = [[ 
						'bonificacionS'   => number_format($vlr[10],2,'.','')
					]];
				}else{
					$accruals[$vlr[12]] = [[ 	
						'bonificacionNS'  => number_format($vlr[11],2,'.','')
					]];
				}
			}
			
			if($vlr[12] == 'otrosConceptos'){
				if($vlr[10] > 0){
					$accruals[$vlr[12]] = [[ 
						'conceptoS'   			=> number_format($vlr[10],2,'.',''),
						'descripcionConcepto'  	=> strval($vlr[14]) 
					]];	
				}else{
					$accruals[$vlr[12]] = [[ 
						'conceptoNS'  			=> number_format($vlr[11],2,'.',''),
						'descripcionConcepto'  	=> strval($vlr[14]) 
					]];	
				}
			}
			
			if($vlr[12] == 'compensaciones'){
				$accruals[$vlr[12]] = [[ 
					'compensacionE'  => strval(round($vlr[7],2)),
					'compensacionO'  => strval(round($vlr[8],2))
				]];
			}
			
			if($vlr[12] == 'comisiones'){
				$accruals[$vlr[12]] = [[ 
					'montocomision' => number_format($vlr[10],2,'.','')
				]];	
			}
			
			if($vlr[12] == 'cesantias'){
				$accruals[$vlr[12]] = [[ 
					'pago'  		=> number_format($vlr[10],2,'.',''),
					'pagoIntereses' => strval(round($vlr[13],2)),
					'porcentaje'  	=> strval((int)$vlr[0])
				]];
			}
			
			if($vlr[15] == 2){
				$accruals['transporte'] = [[ 
					'auxilioTransporte' => number_format($vlr[10],2,'.','')
				]];
			}			
			
			if($vlr[12] == 'bonoEPCTVs'){
				if($vlr[15] == 5){
					if($vlr[10] > 0){
						$accruals[$vlr[12]] = [[ 
							'pagoS'   => number_format($vlr[10],2,'.','')
						]];	
					}else{
						array_push($otrd,[
							'pagoNS'  => number_format($vlr[11],2,'.','')
						]);
					}
				}else{
					if($vlr[10] > 0){
						array_push($otrd,[
							'pagoAlimentacionS'   => number_format($vlr[10],2,'.','')
						]);	
					}else{
						array_push($otrd,[ 
							'pagoAlimentacionNS'  => number_format($vlr[11],2,'.','')
						]);	
					}
				}
			}
			
			if($vlr[15] >=18 AND $vlr[15]<=24){
				$asb = strval(intval(str_replace("horasExtras-","",$vlr[12])) - 1);
				array_push($otrh,[
					'cantidad' => strval($vlr[4]),
				  	'pago' => number_format($vlr[10],2,'.',''),
				  	'tipoHorasExtra' => strval($asb), 
				  	'porcentaje' => strval($vlr[16])
				 ]);	
			}
			
			if($vlr[15] >=25 AND $vlr[15]<=27){
				$otrl[$vlr[12]] = [[ 
					'cantidad'  => strval($vlr[9]),
					'pago'  	=> number_format($vlr[10],2,'.','')
				]];
			}
			
			if($vlr[15] >=29 AND $vlr[15]<=30){
				$otrv[$vlr[12]] = [[ 
					'cantidad'  => strval($vlr[9]),
					'pago'  	=> ($vlr[10] > 0) ? number_format($vlr[10],2,'.','') : number_format($vlr[11],2,'.','')
				]];
			}
			
			if($vlr[12] == 'incapacidades'){
				switch($vlr[1]){
					case 1:
						$tipo_incapacidad='COMUN';
						break;
					case 2:
						$tipo_incapacidad='LABORAL';
						break;
					case 3:
						$tipo_incapacidad='PROFESIONAL';
						break;
				}
				$accruals[$vlr[12]] = [[ 
					'cantidad'	=> strval($vlr[9]),
					'pago'  	=> number_format($vlr[10],2,'.',''),
					'tipo' 		=> strval($vlr[1])
				]];
			}
		}
		
		if(count($otrd) > 0){						   
			$accruals['bonoEPCTVs'] = $otrd;
		}

		if(count($otrh) > 0){						   
			$accruals['horasExtras'] = $otrh;
		}
		
		if(count($otrl) > 0){						   
			$accruals['licencias'] = $otrl;
		}
		
		if(count($otrv) > 0){						   
			$accruals['vacaciones'] = $otrv;
		}
		
		

	}
	
}

return $accruals;
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function employee($iden_empleado, $metodo_pago, $tip_api)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  


# validar proveedor tecnoologico
 
      $nm_select = "
SELECT 
	v.segundo_nombre,
	v.segundo_apellido,   
	v.primer_nombre,
	v.primer_apellido,
	v.mail,
	(SELECT c.nombre FROM rh_tipo_trabajador as c WHERE c.idtipo = v.tipo_tra_minsalud),
	v.direccion,
	(SELECT SUBSTR(cod_dane_mun, 3, 3) FROM municipio WHERE idmunicipios=v.municipio) as MUN, 
	(SELECT codigo_dane FROM departamento WHERE iddepartamento=v.departamento) as DEP,
	v.tipocont,
	v.id_empleado,
	(SELECT if($tip_api=1,t.cod3,t.cod) FROM tipo_identifica t WHERE t.idtipo_identifica=v.identificatipo), 
	(SELECT actividad FROM rh_act_decreto_2090_2003 WHERE id = v.act_decreto_2090),
	(SELECT descripcion FROM rh_subtipo_min_salud WHERE id=	v.subtipo_minsalud),
	v.Fecha_ing,
	(SELECT descripcion FROM rh_termino_contrato WHERE	id_term = v.termino_contrato),
	v.termino_contrato,
	(SELECT c.cod_dian FROM rh_tipo_trabajador as c WHERE c.idtipo = v.tipo_tra_minsalud),
	v.salario
FROM empleados as v 
WHERE v.id_t=$iden_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsem = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsem = false;
          $dsem_erro = $this->Db->ErrorMsg();
      } 
;

$employee =[];
$employee2 =[];

if(!empty($dsem )){
	
	foreach($dsem  as $vlr){
		$diraux = ["line" => $vlr[6], "city" => $vlr[7], "department" => $vlr[8]];
		
		if($tip_api == 1){
			$employee = [

				"second-last-name"  => $vlr[1], 
				"first-name"        => $vlr[2], 
				"last-name"         => $vlr[3], 
				"worker-type"       => $vlr[5], 
				"address"           => $diraux,
				"integral-salary"   => ($vlr[9] = 2) ? true : false, 
				"identification"    => $vlr[10], 
				"identification-type" => $vlr[11],
				"payment-means"     => "CHEQUE_BANCARIO",
				"high-risk"         => ($vlr[12] != "NO_APLICA") ? true : false,
				"sub-code"          => $vlr[13],
				"start-date"        => date("d/m/Y", strtotime($vlr[14])), 
				"contract-type"     => $vlr[15],
				"account-type-kw"   => ""
			]; 
			
			if($vlr[0] != ""){$employee["other-names"] 	= $vlr[0];}
			if($vlr[4] != ""){$employee["email"] 		= $vlr[4];}
			
		}else{
		
			$employee2 = [
			  "altoRiesgoPension" => ($vlr[12] != "NO_APLICA") ? "1" : "0",
			  "codigoTrabajador" => "E".$iden_empleado,
			  "email" => $vlr[4],
			  "lugarTrabajoDepartamentoEstado" => $vlr[8],
			  "lugarTrabajoDireccion" => $vlr[6],
			  "lugarTrabajoMunicipioCiudad" => $vlr[8].$vlr[7],
			  "lugarTrabajoPais" => "CO",
			  "numeroDocumento" => $vlr[10],
			  "otrosNombres" => $vlr[0],
			  "primerApellido" => $vlr[3],
			  "primerNombre" => $vlr[2],
			  "salarioIntegral" => ($vlr[9] == 2) ? "1" : "0",
			  "segundoApellido" => $vlr[1],
			  "subTipoTrabajador" => ($vlr[13] == "NO_APLICA") ? "00" : "01",
			  "sueldo" => number_format($vlr[18],2,'.',''),
			  "tipoContrato" => $vlr[16],
			  "tipoIdentificacion" => $vlr[11],
			  "tipoTrabajador" => $vlr[17]
			];
		}		
	}
}



return ($tip_api == 1) ? $employee : $employee2;
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function get_detalle_nominas_mensuales($data)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  
$nomina_id = isset($data["nomina_id"]) ? $data["nomina_id"] : 0;

$query_detalle_nomina = "
	SELECT 
      id_t,
		(SELECT 
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) 
			FROM empleados e 
			WHERE e.id_t = pm.empleado) as empleado,
			COALESCE(pm.sueldo_actual,0) as salario,
			ROUND(((pm.total_pagado + pm.pago_prima + pm.pago_cesantias) - (pm.total_descontado)), 2) AS devengado,
			(pm.total_descontado)*-1 AS deducciones,
			pm.fecha_final AS fecha,
			pm.empleado,
			(SELECT concat(finicial,'-', ffinal) FROM rh_pagos WHERE id_pago=pm.idpago) AS periodo
		FROM 
		rh_prenomina_maestro pm
	WHERE  
	id_t IN ($nomina_id)
";

 
      $nm_select = $query_detalle_nomina; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle_nomina = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_detalle_nomina[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle_nomina = false;
          $ds_detalle_nomina_erro = $this->Db->ErrorMsg();
      } 
;

$nomina_detalle = [];

if (!empty($ds_detalle_nomina )) {
	foreach($ds_detalle_nomina  as $value) {
		$nomina_detalle[] = [
			'id_t' 				=> $value[0],
			'empleado' 			=> $value[1],
			'salario' 			=> "$".number_format($value[2], 2, '.', ',') ,
			'devengado' 		=> "$".number_format($value[3], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value[4], 2, '.', ',') ,
			'fecha' 			=> $value[5],
			'id_empleado'       => $value[6],
			'periodo'           => $value[7],
			'total'         	=> "$".number_format(($value[3] - ($value[4]*-1)), 2, '.', ','),
		];

	}
}

return json_encode(['detalle_nomina' => $nomina_detalle], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function get_detalle_nominas_pagos($data)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  
$id_t = isset($data["id_t"]) ? $data["id_t"] : 0;
$empleado_id = isset($data["empleado_id"]) ? $data["empleado_id"] : 0;

$query_detalle_nomina_pago = "

	SELECT 
		n.nombre, 
		if(bandera=1,valor,0) AS devengado, 
		if(bandera=2,(valor*-1),0) AS deducciones, 
		idmaestro, (SELECT CONCAT(primer_nombre,'', primer_apellido) 
		FROM 
		empleados WHERE id_t = $empleado_id) as empleado 
	FROM 
		rh_prenomina_detalle r 
	JOIN 
		rh_novedades n ON n.idnovedades= r.id_novedad 
	WHERE 
		r.idmaestro = $id_t 
	ORDER BY 
		 r.bandera,n.idnovedades
";

 
      $nm_select = $query_detalle_nomina_pago; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_detalle_nomina_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_detalle_nomina_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_detalle_nomina_pago = false;
          $ds_detalle_nomina_pago_erro = $this->Db->ErrorMsg();
      } 
;

$nomina_detalle_pago = [];

$total_deducciones = 0;
$total_pagos = 0;


if (!empty($ds_detalle_nomina_pago )) {
	foreach($ds_detalle_nomina_pago  as $value) {
		$nomina_detalle_pago[] = [
			'novedad' 		    => $value[0],
			'devengado' 		=> "$".number_format($value[1], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value[2], 2, '.', ',') ,
			'idmaestro' 		=> $value[3],
			'empleado' 		    => $value[4],
	
			];
		
		if ($value[2] < 0) {
			$total_deducciones += $value[2];
		}
		
		if ($value[1] > 0) {
			$total_pagos += $value[1];
		}
	}
	
}

return json_encode(['detalle_nomina_pago' => $nomina_detalle_pago,'total_deducciones' => number_format($total_deducciones, 2, '.', ','), 'total_pagos' => number_format($total_pagos, 2, '.', ','),], JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function get_nominas_mensuales($data)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  
$year = isset($data["year"]) ? $data["year"] : 0;
$month = isset($data["month"]) ? $data["month"] : 0;

$query_nomina = "
	SELECT 
        GROUP_CONCAT(id_t),
		(SELECT 
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) 
			FROM empleados e 
			WHERE e.id_t = pm.empleado) as empleado,
		COALESCE(pm.sueldo_actual,0) as salario,
		ROUND((SUM(pm.total_pagado + pm.pago_prima + pm.pago_cesantias) - SUM(pm.total_descontado)), 2) AS devengado,
		SUM(pm.total_descontado)*-1  AS descuento,
		pm.fecha_final AS fecha,
		pm.empleado,
		if(estado_nel = 0,'NO ENVIADA',if(estado_nel =1,'RECHAZADA','ACEPTADA'))
	FROM 
		rh_prenomina_maestro pm
	WHERE  
		pm.idpago IN (SELECT id_pago FROM rh_pagos p WHERE YEAR(p.ffinal) = '$year' AND MONTH(p.ffinal) = '$month' AND p.liquidado = 'TRUE')
	GROUP BY pm.empleado
";

$query_count_no_transmitidas = "
	SELECT COUNT(*) 
	FROM
    (SELECT 
        GROUP_CONCAT(id_t),
		(SELECT 
			CONCAT_WS(' ', e.id_empleado, ' - ', e.primer_nombre, e.segundo_nombre, e.primer_apellido, e.segundo_apellido) 
			FROM empleados e 
			WHERE e.id_t = pm.empleado) as empleado,
			COALESCE(pm.sueldo_actual,0) as salario,
			ROUND((SUM(pm.total_pagado + pm.pago_prima + pm.pago_cesantias) - SUM(pm.total_descontado)), 2) AS devengado,
			SUM(pm.total_descontado)*-1  AS descuento,
			pm.fecha_final AS fecha,
			pm.empleado as idempleado
	FROM 
		rh_prenomina_maestro pm
	WHERE  
		pm.idpago IN (SELECT id_pago FROM rh_pagos p WHERE YEAR(p.ffinal) = '$year' AND MONTH(p.ffinal) = '$month' AND p.liquidado = 'TRUE')
	GROUP BY pm.empleado) as a
";

 
      $nm_select = $query_nomina; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_nomina = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_nomina[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_nomina = false;
          $ds_nomina_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = $query_count_no_transmitidas; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_count_no_transmitidas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_count_no_transmitidas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_count_no_transmitidas = false;
          $ds_count_no_transmitidas_erro = $this->Db->ErrorMsg();
      } 
;

$data = [];
$totalDevengado = 0;
$totalDeducciones = 0;
$total_total = 0;
$aceptadas = 0;
$no_enviadas = 0;
$rechazadas = 0;

$noTransmitidas = !empty($ds_count_no_transmitidas ) ? $ds_count_no_transmitidas[0][0] : 0;

if (!empty($ds_nomina )) {
	foreach($ds_nomina  as $value) {
		$data[] = [
			'nomina_id' 		=> $value[0],
			'empleado' 			=> $value[1],
			'salario' 			=> "$".number_format($value[2], 2, '.', ',') ,
			'devengado' 		=> "$".number_format($value[3], 2, '.', ',') ,
			'deducciones' 		=> "$".number_format($value[4], 2, '.', ',') ,
			'fecha' 			=> 	$value[5],
			'total'         	=> 	"$".number_format(($value[3] - ($value[4]*-1)), 2, '.', ','),
			'estado_nel'        =>   $value[7],
		];
		
		
		$totalDevengado += $value[3];
		$totalDeducciones += $value[4];
		$total_total += ($value[3] - ($value[4]*-1));
		$no_enviadas = $value[7] == 0 ? $no_enviadas + 1 : 0;
		$aceptadas = $value[7] == 2 ? $aceptadas + 1 : 0;
		$rechazadas = $value[7] == 1 ? $rechazadas + 1 : 0;

	}
}

$JSON = [
	"data"            	=> $data,
	'totalDevengado'   	=> number_format($totalDevengado, 2, '.', ','),
	'totalDeducciones'  => number_format($totalDeducciones, 2, '.', ','),
	'total'   	        => number_format($total_total, 2, '.', ','),
	'noTransmitidas'    => $noTransmitidas,
	'aceptadas'         => $aceptadas,
	'rechazadas'        => $rechazadas,
	'no_enviadas'       => $no_enviadas,
];

echo json_encode($JSON,JSON_UNESCAPED_UNICODE);
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function send_nominas($data)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  
$id_pre_nomina = $data["nominas"];

 
      $nm_select = "
SELECT 
	(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
	(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu
FROM 
	empresa_matriz
WHERE 1
limit 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dirxml = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dirxml[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dirxml = false;
          $dirxml_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "
	SELECT 
		GROUP_CONCAT(c.idpago),
		c.total_pagado as  pagado,
		c.total_descontado as descontado,
		((c.total_pagado + c.pago_prima + c.pago_cesantias) - c.total_descontado) neto,
		c.empleado,
		GROUP_CONCAT(c.id_t),
		(SELECT p.nombre FROM rh_metodo_pago p WHERE p.id=c.metodo_pago),
		(SELECT v.salario FROM empleados as v WHERE v.id_t=empleado),
		(sum(c.total_pagado)+sum(c.total_descontado)),
		sum(c.total_descontado),
		sum(c.total_pagado),
		(select e.Fecha_ing from empleados e where e.id_t=c.empleado)
	FROM 
		rh_prenomina_maestro AS c
	WHERE
		c.id_t IN ($id_pre_nomina)
		
	group by  c.empleado, YEAR(c.fecha_final), MONTH(c.fecha_final)  
	order by c.empleado 
	limit 1

"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dev = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dev[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dev = false;
          $dev_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "Select tokenEmp,tokenPass,ambiente,emproser from config_facturacion where 1 order by id 
desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datfel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datfel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datfel = false;
          $datfel_erro = $this->Db->ErrorMsg();
      } 
;
$tokk     = (!empty($datfel )) ? $datfel[0][0] : '';
$tokkpa   = (!empty($datfel )) ? $datfel[0][1] : '';
$ambiente = (!empty($datfel )) ? $datfel[0][2] : '';
$empser   = (!empty($datfel )) ? $datfel[0][3] : 2;

$fecha_act 	= date("d-m-Y");
$tipo_api 	= 2;
$url_ext = 'payroll-entries';
$tipo_doc = 2;

 
      $nm_select = "SELECT 
CASE
	WHEN  $tipo_doc = 3 THEN consecutivo_elim
	WHEN  $tipo_doc = 2 THEN consecutivo_reem
	ELSE  consectivo_nom
END, 
CASE
	WHEN  $tipo_doc = 3 THEN pre_nom_eliminar
	WHEN  $tipo_doc = 2 THEN pre_nom_reemplazo
	ELSE  prefijo_sopote_nom
END
FROM rh_config WHERE 1 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dxt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dxt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dxt = false;
          $dxt_erro = $this->Db->ErrorMsg();
      } 
;

$cosns = $dxt[0][0];
$prefix = $dxt[0][1];
if(!empty ($dev )){

	foreach($dev  as $vlr){
		
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),min(finicial),102), '.', '-') + ' ' + convert(char(8),min(finicial),20), str_replace (convert(char(10),max(ffinal),102), '.', '-') + ' ' + convert(char(8),max(ffinal),20) as sc_alias_0 FROM rh_pagos  			WHERE id_pago IN ($vlr[0])"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),min(finicial),121), convert(char(23),max(ffinal),121) as sc_alias_0 FROM rh_pagos  			WHERE id_pago IN ($vlr[0])"; 
      }
      else
      { 
          $nm_select = "
			SELECT min(finicial), max(ffinal) 
			FROM rh_pagos 
			WHERE id_pago IN ($vlr[0]) 
		"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dse = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dse = false;
          $dse_erro = $this->Db->ErrorMsg();
      } 
;

		$f_inicio = $dse[0][0];
		$f_fin 	  = $dse[0][1];
		$idprex = $vlr[5];
		$idpax 	= $vlr[0];
		
		if($tipo_api == 1){
			
			if($tipo_doc != 3){
				$ENomina = [
					"env"                     => "PRUEBAS",
					"prefix"                  => strval($prefix),
					"number"                  => (int)$cosns, 
					"periodicity"			  => "MENSUAL",
					"initial-settlement-date" => date("d/m/Y", strtotime($f_inicio)),
					"final-settlement-date"   => date("d/m/Y", strtotime($f_fin)),
					"payment-date"			  => date("d/m/Y", strtotime($f_fin)),
					"salary"				  => $vlr[7],
					"issue-date"              => date("d/m/Y", strtotime($fecha_act)),
					"notes"					  => [["text" => "Nomina"]]
				];
			}else{
				
				$ENomina = [
					"env"           => "PRUEBAS",
					"prefix"        => strval($prefix),
					"number"        => (int)$cosns, 
					"issue-date"    => date("d/m/Y", strtotime($fecha_act)),
					"notes"			=> [["text" => "Nomina"]]
				];
				
			}

			$ENomina["software"] = [
				"pin" => "4123412", 
				"dian-id" => "d0e88268-a4ab-447d-918c-19c1c248b5c3",
				"test-set-id" => "a2f39093-ef50-4465-bbe7-1ae7bd7cf5fd"
			];
			
			if($tipo_doc == 2 or $tipo_doc == 3){
				 
      $nm_select = "SELECT cune, consecutivo, date(fecha) FROM rh_nomina_dian WHERE idprenomina='$idprex' 
				and estado=2 order by id desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dtx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dtx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dtx = false;
          $dtx_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($dtx )){
					$pfix = preg_replace('/[^aA-zZ]+/', '',$dtx[0][1]);
      				$consex = intval(preg_replace('/[^0-9]+/', '',$dtx[0][1]), 10);
					$notax 	= ($tipo_doc == 2) ? "replacement-for" : "entry";
					$ENomina[$notax] = [
						"cune" 			=> $dtx[0][0], 
						"prefix" 		=> $pfix,
						"number" 		=> $consex,
						"issue-date" 	=> date("d/m/Y", strtotime($dtx[0][2]))
					];
					$url_ext = ($tipo_doc == 2) ? 'payroll-replacements' : 'payroll-deletions';
				}
			}
			
			if($tipo_doc != 3){
				$ENomina["employee"] 	= $this->employee($vlr[4],$vlr[6],1);
				$ENomina["deductions"] 	= $this->deduccion($vlr[5],1);
				$ENomina["accruals"] 	= $this->devengado($vlr[5],1);	
			}
			
			$url2 = "https://api.dataico.com/direct/payroll-api/$url_ext";
			$ch   = curl_init($url2);
			$payload = json_encode($ENomina);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER,array("Content-Type:application/json","auth-token:778d6a375c1a4ca2c5f5faeaecbc65b0"));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$result = curl_exec($ch);
			$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);
			
		}else{
			
			$ENomina = [
				"tokenEnterprise"	=> "7587ecf94e7b473087288576159471b2a09e1664",
				"tokenPassword"		=> "e66831a4b275441d9941b281bd71dd44bc673813",
				"idSoftware" 		=> "21991",
				"nitEmpleador" 		=> "6894638",
				"objNomina" => [
				"consecutivoDocumentoNom" => $prefix.$cosns,
				"deducciones"			  => ($tipo_doc != 3) ? $this->deduccion($vlr[5],2) : null,
				"devengados" 			  => ($tipo_doc != 3) ? $this->devengado($vlr[5],2) : null,
				"trabajador" 			  => ($tipo_doc != 3) ? $this->employee($vlr[4],$vlr[6],2) : null,
				"fechaEmisionNom" 		  => date("Y-m-d H:i:s", strtotime($fecha_act)),
				"lugarGeneracionXML" => [
					"departamentoEstado"=> $dirxml[0][0],
					"idioma" 			=> "es",
					"municipioCiudad"	=> $dirxml[0][1],
					"pais" 				=> "CO"
				],
				"pagos" => [[
					 "fechasPagos" => [[
						"fechapagonomina"	=> date("Y-m-d", strtotime($f_fin))
					 ]],
					 "metodoDePago"	=> "1",
					 "medioPago"	=> "ZZZ"
				]],
				"periodoNomina" => "5",
				"periodos" => [[
					"fechaIngreso" 				=> date("Y-m-d", strtotime($vlr[11])),
					"fechaLiquidacionInicio" 	=> date("Y-m-d", strtotime($f_inicio)),
					"fechaLiquidacionFin" 		=> date("Y-m-d", strtotime($f_fin)),
					"tiempoLaborado" => strval($this->time_laborado(date("Y-m-d", strtotime($vlr[11])),date("Y-m-d", strtotime($f_fin))))
				]],
				"rangoNumeracionNom" 	=> $prefix.'-1',
				"redondeo" 				=> "0.00",
				"tipoDocumentoNom" 		=> "102",
				"tipoMonedaNom" 		=> "COP",
				"totalComprobante" 		=> ($tipo_doc != 3) ? number_format($vlr[8],2,'.','') : "0.00",
				"totalDeducciones" 		=> ($tipo_doc != 3) ? number_format($vlr[9],2,'.','') : "0.00",
				"totalDevengados" 		=> ($tipo_doc != 3) ? number_format($vlr[10],2,'.','') : "0.00"
				]
			];
			
			if($tipo_doc == 2 or $tipo_doc == 3){
				 
      $nm_select = "SELECT cune, consecutivo, date(fecha) FROM rh_nomina_dian WHERE idprenomina='$idprex' 
				and estado=2 order by id desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dtx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dtx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dtx = false;
          $dtx_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($dtx )){
					$pfix = $dtx[0][1];
					$ENomina["objNomina"]["documentosReferenciadosNom"] = [[
						"cunePred" 		=> $dtx[0][0], 
						"numeroPred" 	=> $pfix,		
						"fechaGenPred" 	=> date("Y-m-d", strtotime($dtx[0][2]))
					]];
					$ENomina["objNomina"]["tipoDocumentoNom"] = "103";
					$ENomina["objNomina"]["tipoNota"] = ($tipo_doc == 2) ? "1" : "2";
				}
			}
		
			$url2 = "http://demo-nomina-rest.thefactoryhka.com.co/Enviar";
			$ch   = curl_init($url2);
			$payload = json_encode($ENomina);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER,array("Content-Type:application/json"));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$result = curl_exec($ch);
			$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);
		
		}
		$datax = json_encode($ENomina,JSON_UNESCAPED_UNICODE);
		
		var_dump($datax);
		var_dump($result);
		
		$result = json_decode($result,true);
		
		if($tipo_api == 1){
			if(!empty($result) and ($codcurl == 200 or $codcurl == 201)){
				$result["pdf"] 			= '';
				$result["response_xml"] = '';
				$result["request_xml"] 	= '';

				$codx 	= $result["number"];
				$cune 	= $result["cune"]; 
				$qr 	= $result["qrcode"];
				$state  = $result["dian_status"] == "DIAN_ACEPTADO" ? 2 : 1;

				$msgx='';
				if(is_array($result["dian_messages"])){
				  foreach($result["dian_messages"] as $value){ $msgx .= $value.PHP_EOL;}
				}else{
				  $msgx = (!empty($result["dian_messages"])) ? $result["dian_messages"] : "";
				}

				$result = json_encode($result,JSON_UNESCAPED_UNICODE);

				
     $nm_select = "INSERT INTO rh_nomina_dian(idprenomina,idpago,datos_json,cune,tipo,respuesta_json, 				respuesta_dian,estado,consecutivo,qr)  				VALUES ('$idprex','$idpax','$datax','$cune',1,'$result','$msgx',$state,'$codx','$qr')"; 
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

				$cosns++;
				
     $nm_select = "UPDATE rh_config SET consectivo_nom=$cosns WHERE 1"; 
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
				
     $nm_select = "UPDATE rh_prenomina_maestro SET estado_nel=$state WHERE id_t IN ($id_pre_nomina)"; 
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
			}else{
				$result = json_encode($result,JSON_UNESCAPED_UNICODE);

				
     $nm_select = "INSERT INTO rh_nomina_dian(idprenomina,idpago,datos_json,tipo,respuesta_json, 				estado,consecutivo) VALUES ('$idprex','$idpax','$datax',1,'$result',1,'$cosns')"; 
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
		}else{
			if(!empty($result) and $codcurl == 200){
				$coddian = $result["codigo"];
				$result["xml"] = "";
				if($coddian == 200 or $coddian == 201 or $coddian == 202){

					$codx 	= $result["consecutivoDocumento"];
					$cune 	= $result["cune"]; 
					$qr 	= $result["qr"];
					$state  = $result["esvalidoDIAN"] == true ? 2 : 1;

					$msgx='';
					if(is_array($result["reglasRechazoDIAN"])){
					  foreach($result["reglasRechazoDIAN"] as $value){ $msgx .= $value.PHP_EOL;}
					}else{
					  $msgx = (!empty($result["mensaje"])) ? $result["mensaje"] : "";
					}

					$result = json_encode($result,JSON_UNESCAPED_UNICODE);

					
     $nm_select = "INSERT INTO rh_nomina_dian(idprenomina,idpago,datos_json,cune,tipo,respuesta_json, 					respuesta_dian,estado,consecutivo,qr)  					VALUES ('$idprex','$idpax','$datax','$cune',1,'$result','$msgx',$state,'$codx','$qr')"; 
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
					
					$cosns++;
					
     $nm_select = "UPDATE rh_config SET consectivo_nom=$cosns WHERE 1"; 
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
				}else{
					$result = json_encode($result,JSON_UNESCAPED_UNICODE);

					
     $nm_select = "INSERT INTO rh_nomina_dian(idprenomina,idpago,datos_json,tipo,respuesta_json, 					estado,consecutivo) VALUES ('$idprex','$idpax','$datax',1,'$result',1,'$cosns')"; 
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
		}
	}
}

return "" ;
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
}
function time_laborado($fechainicial, $fechafinal)
{
$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'on';
  


$firstDate  = new DateTime($fechainicial);
$secondDate = new DateTime($fechafinal);
$intvl = $firstDate->diff($secondDate);

$rstl = ($intvl->y * 360) + ($intvl->m * 30) + $intvl->d + 1; 

return $rstl;


$_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['rh_consecutivo_nom']['contr_erro'] = 'off';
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
            nm_limpa_str_rh_consecutivo_nom($nmgp_val);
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
            nm_limpa_str_rh_consecutivo_nom($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['rh_consecutivo_nom']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "rh_consecutivo_nom") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['rh_consecutivo_nom']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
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
   if (isset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "rh_consecutivo_nom";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'rh_consecutivo_nom' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('rh_consecutivo_nom' == $sReferer || 'rh_consecutivo_nom_' == substr($sReferer, 0, 19))
       {
           $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'rh_consecutivo_nom')
   {
       $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['rh_consecutivo_nom']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/rh_consecutivo_nom_erro.php");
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
                nm_limpa_str_rh_consecutivo_nom($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_rh_consecutivo_nom = new rh_consecutivo_nom_apl();
   $contr_rh_consecutivo_nom->controle();
//
   function nm_limpa_str_rh_consecutivo_nom(&$str)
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

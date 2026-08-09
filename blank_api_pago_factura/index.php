<?php
   include_once('blank_api_pago_factura_session.php');
   @ini_set('session.cookie_httponly', 1);
   @ini_set('session.use_only_cookies', 1);
   @ini_set('session.cookie_secure', 0);
   @session_start() ;
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_conf']       = "";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_cache']      = "";
   $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_doc']        = "";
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
    if(empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_prod']))
    {
            /*check prod*/$_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
    }
    //check img
    if(empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imagens']))
    {
            /*check img*/$_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
    }
    //check tmp
    if(empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
    }
    //check cache
    if(empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_cache']))
    {
            /*check tmp*/$_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
    }
    //check doc
    if(empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_doc']))
    {
            /*check doc*/$_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
    }
    //end check publication with the prod
//
class blank_api_pago_factura_ini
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
      $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['decimal_db'] = "."; 
      $this->nm_cod_apl      = "blank_api_pago_factura"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "sportillo"; 
      $this->nm_script_by    = "netmake";
      $this->nm_script_type  = "PHP";
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20170728"; 
      $this->nm_hr_criacao   = "161502"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20240508"; 
      $this->nm_hr_ult_alt   = "111708"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_prod'];
      $this->path_conf       = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_conf'];
      $this->path_imagens    = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp'];
      $this->path_cache  = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_doc'];
      $this->str_lang        = (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_lang']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_lang'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_lang'] : "es";
      $this->str_conf_reg    = (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_conf_reg']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_conf_reg'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['str_conf_reg'] : "es_co";
      if (!isset($_SESSION['scriptcase']['blank_api_pago_factura']['save_session']['save_grid_state_session']))
      { 
          $_SESSION['scriptcase']['blank_api_pago_factura']['save_session']['save_grid_state_session'] = false;
          $_SESSION['scriptcase']['blank_api_pago_factura']['save_session']['data'] = '';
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/blank_api_pago_factura';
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
      $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['path_grid_sv'] = $this->root . substr($this->path_prod, 0, $pos_path) . "/conf/grid_sv/";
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
      if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['blank_api_pago_factura']['actual_lang']) || $_SESSION['scriptcase']['blank_api_pago_factura']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['blank_api_pago_factura']['actual_lang'] = $this->str_lang;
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
          include_once("blank_api_pago_factura_json.php");
      }
      $this->SC_Link_View = (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Link_View'])) ? $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Link_View'] : false;
      if (isset($_GET['SC_Link_View']) && !empty($_GET['SC_Link_View']) && is_numeric($_GET['SC_Link_View']))
      {
          if ($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['embutida'])
          {
              $this->SC_Link_View = true;
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Link_View'] = true;
          }
      }
      if (isset($_POST['nmgp_opcao']) && $_POST['nmgp_opcao'] == "ajax_save_ancor")
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['ancor_save'] = $_POST['ancor_save'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      if ($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_api_pago_factura"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["blank_api_pago_factura"] as $sTmpTargetLink => $sTmpTargetWidget)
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
          unset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']);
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
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir']))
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
      $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan'])) 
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
      include_once($this->path_aplicacao . "blank_api_pago_factura_erro.class.php"); 
      $this->Erro = new blank_api_pago_factura_erro();
      include_once($this->path_adodb . "/adodb.inc.php"); 
      $this->sc_Include($this->path_libs . "/nm_sec_prod.php", "F", "nm_reg_prod") ; 
      $this->sc_Include($this->path_libs . "/nm_ini_perfil.php", "F", "perfil_lib") ; 
// 
 if(function_exists('set_php_timezone')) set_php_timezone('blank_api_pago_factura'); 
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
      if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']);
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
      $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['seq_dir'] = 0; 
      $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['sub_dir'] = array(); 
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1HQBiZ9F7D1BeHuF7HgvOVcXKH5FqHINUHQXGZSBOD1rKZMBOHgNOHEJqDWXCHIJsD9XsZ9JeD1BeD5F7DMvmVcBUDWJeHMBiD9BsVIraD1rwV5X7HgBeHErCHEXCHMX7DcBiH9FUHANKVWJeDMvmVIB/H5XCHMBOD9BsVIJsD1rKZMBqHgNKZSXeDuFaHIJsD9XsZ9JeD1BeD5F7DMvmVcFKDWFYVorqDcNwH9B/HAN7D5XGDEBOZSXeV5XCZuJsDcBwDuFaHAveD5NUHgNKDkBOV5FYHMBiHQFYH9B/HAN7V5FGDMBYHEXeV5XCVoJwDcXOZSX7HArYV5JeHuvmVcB/V5X7VorqDcBqZ1B/HIBeD5FaDMNKZSXeDWXCDoraDcJeZSFGD1veVWJwHuzGVIBODWXKDoJsD9XOZ1F7HIveD5BqHgBeHEFiV5B3DoF7D9XsDuFaHAveV5FGDMvmDkB/DWJeDoFGHQBqZ1FUZ1rYHQFGDEBeZSXeDuJeVoJwD9FYDuFaDSvCV5BOHgrKVIBsV5X7HMBiD9BsVIraD1rwV5X7HgBeHErCV5B7ZuJsHQXsH9BiD1veHuJwDMvOVIB/DWXKDoXGHQBsZkBiHAvmZMB/DMveVkJqHEB3VoFGHQXsH9FUHAN7HQNUDMzGVIB/DWB3DoXGDcFYH9BOHIveHQNUDMvCHENiDuXKDoF7D9XsDQJsDSBYV5FGHgNKDkBsV5X/VEBiDcNmZkFGHIrwHuFUHgBYHENiH5BmVoFGHQXOZSBiD1BeHuB/HgvOVcFeHEBmDoXGHQBqZkBiHANOHQFaHgNOHErsDurmVoFGHQXsDQFUD1veHQFaDMBOVcXKHEBmVoBqD9BsZ1F7DSrYD5rqDMrYZSJ3DurmZuJsHQNmDQFUD1vOVWJwHgvOVcXKDWBmDoXGHQBiZSBqHABYHQNUHgBeHEJqDWFGVoFGDcXGH9BiDSN7HQNUDMvmDkBsV5BmDoXGHQXGZSBOHArKHQFaHgNOHErsH5X/DoF7D9XsDQJsDSBYV5FGHgNKDkBsHEX/VEBiHQXOH9BqHArYHQJeDMveVkJqDWBmVoFGHQFYH9BiHINaV5BqHgvOVIBsDuFGDoXGDcNmZkBiHAvmZMBOHgBeZSJqDuXKVoFGDcBiH9BiHAvOVWJsDMvmVIB/DWB3VoBqD9BsZ1F7DSrYD5rqDMrYZSJ3HEB7ZuJsHQXOZSFUHANOV5FaDMrYZSNiDWrmDoXGHQXGZSBqDSNOHuFaHgrKHErCHEB3VoFGHQBiZ9XGHINaVWXGDMvmZSJqH5XKDoXGHQBiZSBOHINKD5JeHgNKHErsH5FGDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9FaHArKD5NUDEvsHEFiDuJeDoFUHQJKZ9F7DSvCV5JwDMBOVcrsDWJeVoraDcJUH9FaHAN7D5NUDEBOHAFKDWF/HINUD9JKDQX7HIBeD5JwHuzGZSJ3V5X7HIX7DcJUZ1FaD1rKHuBODMBYHEXeHEFaVoB/HQXGZSFGHAvCVWBqDMrwDkFCDuX7VEF7D9BiH9FaHAN7D5FaDEBOZSJGH5BmDoB/D9NwZSX7D1BeV5BOHuvmVcFCDWXCVENUDcBqH9B/HABYD5JeDMzGHAFKV5XKDoF7D9XsDQJsDSBYV5FGHgNKDkFCH5FqVoBqDcNwH9B/HIveD5FaDErKZSJGH5F/DoFUD9NmDQJsHABYV5BOHgvsVcFCDWXCVorqD9XOH9FaD1rwV5FaDErKVkJGDWXCVoB/D9NwH9BiHAveD5NUHgNKDkBOV5FYHMBiHQNmVINUHAvsD5XGHgNKHArsDWBmDoXGHQBiZ9XGHAveHuFaHuNOZSrCH5FqDoXGHQJmZ1BiHABYZMBqHgNKVkJGDWr/ZuBOD9JKZSBiZ1vCV5BqHgrYDkB/H5FqVoF7D9BiZSFaD1rwHQXGDErKHErsDWX7HIJsD9XsZ9JeD1BeD5F7DMvmVcFeDWFaDoJeDcJUZ1B/DSNOD5NUDEBOVkXeH5F/DoJeD9XsZ9rqHAveHuNUHgrKVcBODuFqDoF7DcBqZ1B/D1rKD5FaHgBeHEFiV5B3DoF7D9XsDuFaHANKVWBqDMrwZSNiDWB3VEB/";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['Gera_log_access'] = true;
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['initialize']      = false;
      } 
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan'])) 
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
              if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']) && $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil']) && $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['blank_api_pago_factura']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      $con_devel             = (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']))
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
      if (isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_perfil'];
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['embutida_init']) || !$_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['embutida_init']) 
      {
          if (!isset($_SESSION['usr_matriz'])) 
          {
              $this->nm_falta_var .= "usr_matriz; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
          if (!isset($_SESSION['datos'])) 
          {
              $this->nm_falta_var .= "datos; ";
          }
          if (!isset($_SESSION['concepto'])) 
          {
              $this->nm_falta_var .= "concepto; ";
          }
          if (!isset($_SESSION['cotiza_hotel'])) 
          {
              $this->nm_falta_var .= "cotiza_hotel; ";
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
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
           {
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date1'];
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
          if (!$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan']) || !$_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan'])) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
      } 
      else 
      { 
          ob_start();
          $databaseEncoding = $this->force_db_utf8 ? 'utf8' : $this->nm_database_encoding;
          $this->Db = db_conect($this->nm_tpbanco, $this->nm_servidor, $this->nm_usuario, $this->nm_senha, $this->nm_banco, $glo_senha_protect, "S", $this->nm_con_persistente, $this->nm_con_db2, $databaseEncoding, $this->nm_arr_db_extra_args); 
          if (!isset($this->Ajax_result_set)) {$this->Ajax_result_set = ob_get_contents();}
          ob_end_clean();
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['embutida'])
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
          $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['decimal_db'] = "."; 
      } 
      if (in_array(strtolower($this->nm_tpbanco), $this->nm_bases_postgres))
      {
          $this->Db->Execute("SET DATESTYLE TO ISO");
      } 
      if (!$_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['embutida'])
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date1'];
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
       if (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_api_pago_factura', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'blank_api_pago_factura', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'blank_api_pago_factura', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
       }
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
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Gb_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Gb_date_format'][$GB][$cmp] : "";
   }

   function Get_Gb_prefix_date_format($GB, $cmp)
   {
       return (isset($_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Gb_prefix_date_format'][$GB][$cmp])) ? $_SESSION['sc_session'][$this->sc_page]['blank_api_pago_factura']['SC_Gb_prefix_date_format'][$GB][$cmp] : "";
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
class blank_api_pago_factura_apl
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

      $this->Ini = new blank_api_pago_factura_ini(); 
      $this->Ini->init();
      $this->Change_Menu = false;
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['blank_api_pago_factura']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['blank_api_pago_factura']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_api_pago_factura']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['blank_api_pago_factura'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_api_pago_factura']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_api_pago_factura']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('blank_api_pago_factura') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['blank_api_pago_factura']['label'] = "" . $this->Ini->Nm_lang['lang_othr_blank_title'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "blank_api_pago_factura")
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['blank_api_pago_factura']['Gera_log_access'])
      {
          $this->Ini->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['blank_api_pago_factura']['Gera_log_access'] = false;
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['blank_api_pago_factura']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['blank_api_pago_factura']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['blank_api_pago_factura']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";

      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      nm_gc($this->Ini->path_libs);
      include_once($this->Ini->path_aplicacao . 'modelo.php');
      include_once($this->Ini->path_aplicacao . 'servicio.php');
      include_once($this->Ini->path_aplicacao . 'webservice_receptor.php');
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
      include_once($this->Ini->path_aplicacao . "blank_api_pago_factura_erro.class.php"); 
      $this->Erro      = new blank_api_pago_factura_erro();
      $this->Erro->Ini = $this->Ini;
//
      header("X-XSS-Protection: 1; mode=block");
      header("X-Frame-Options: SAMEORIGIN");
      $_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
if (!isset($_SESSION['cotiza_hotel'])) {$_SESSION['cotiza_hotel'] = "";}
if (!isset($this->sc_temp_cotiza_hotel)) {$this->sc_temp_cotiza_hotel = (isset($_SESSION['cotiza_hotel'])) ? $_SESSION['cotiza_hotel'] : "";}
  header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

sc_include_library("prj", "php-jwt", "php-jwt/middlewares/Auth.php", true, true);
sc_include_library("prj", "php-jwt", "php-jwt/utils/getallheaders.php", true, true);
sc_include_library("prj", "php-jwt", "php-jwt/utils/responseMessages.php", true, true);

$allHeaders = getallheaders();
$auth = new Auth($allHeaders);
$data_auth = $auth->isAuth();

$dataRequest = json_decode(file_get_contents("php://input"));
$returnData = [];

if($_SERVER["REQUEST_METHOD"] != "POST") {
	$returnData = msg(0, 405, 'Method Not Allowed');
} elseif(
	!isset($dataRequest->data) || empty($dataRequest->data)
	|| !isset($dataRequest->resu) || empty($dataRequest->resu)
) {
     $fields = ['fields' => ['data','resu']];
    $returnData = msg(0, 422, 'Los siguientes campos son obligatorios', $fields);
} elseif($data_auth) {
	
	$mresu = $dataRequest->resu; 
	$data = (array) $dataRequest->data; 
	$func = "pagar"; 
	
	$db_name      = $data_auth->dbname;
	$cc           = $data_auth->centro_costo;
	$user         = $data_auth->user_id;
	$emp          = $data_auth->usr_empresa;
	$nit          = $data_auth->nit_emp;
	$sub_cc       = $data_auth->usr_subcentrocosto;
	$usr_matriz  = $data_auth->usr_matriz;
    $nit_digito   = $data_auth->nit_dig;
	

	
	$myService = new Service();
	$WebService = new WebService();
	$options = array('exceptions' => true, 'trace' => true);
	 
      $nm_select = "SELECT tokenEmp,tokenPass,prefijo,ambiente,save,emproser FROM  $db_name.config_facturacion WHERE 1 ORDER BY id DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datfel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datfel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datfel = false;
          $this->datfel_erro = $this->Db->ErrorMsg();
      } 
;
	$tokk     = (!empty($this->datfel )) ? $this->datfel[0][0] : '';
	$tokkpa   = (!empty($this->datfel )) ? $this->datfel[0][1] : '';
	$manpreff = (!empty($this->datfel )) ? $this->datfel[0][2] : '';
	$ambiente = (!empty($this->datfel )) ? $this->datfel[0][3] : '';
	$FEsave   = (!empty($this->datfel )) ? $this->datfel[0][4] : 0;
	
	$ambiente2  = (!empty($this->datfel )) ? $this->datfel[0][3] : '';
	$empser   = (!empty($this->datfel )) ? $this->datfel[0][5] : 1;
	$env_dian   = ($ambiente2 == "PRODUCCION") ? true : false;

	$funcion  = ($func == "pagar" and $empser == 2) ? "pagar2"   : $func;
	
	$TokenEnterprise = $tokk;
	$TokenAutorizacion = $tokkpa;
	$WSDL = $ambiente;

	$documento = "";
	$paramss = array('tokenEmpresa' =>  $TokenEnterprise,'tokenPassword' =>$TokenAutorizacion,'documento' => $documento);

	 
      $nm_select = "SELECT if(CC.piepdf = 1,CC.pie_facturapdf,(SELECT pie_facturapdf FROM  $db_name.empresa WHERE codigoempresa=CC.idmatriz)) 
	FROM $db_name.centrocostos AS CC WHERE codigoempresa = $cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ftaobs = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ftaobs[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ftaobs = false;
          $this->ftaobs_erro = $this->Db->ErrorMsg();
      } 
;

	$obsft = (!empty($this->ftaobs )) ? $this->ftaobs[0][0] : '';
	
	switch($funcion){
		case "pagar":
			
				$observ =  '';
				$climod =  '';
				$fecha_doc = '';
				$nfel_doc =  '';
				$ncor =  '';
				$ctg_fec  = '';
				$proyecto_paga = (isset($data["sucursal"])) ? $data["sucursal"] : 0;
			    $tipventa = (isset($data["sucursal"])) ? 1 : 0; 
				$subgts =  0;	
				$datos_grup = (isset($data["grupos"])) ? $data["grupos"] : '';  
			
				

				$mensajj = '';
				$tot_sub = $data["subtotal"];
				$tot_retef = $data["tot_retef"];
				$tot_reteiv = $data["tot_reteiv"];
				$tot_reteic = $data["tot_reteic"];
				$tot_adm = $data["tot_adm"];
				$tot_imp = $data["tot_imp"];
				$tot_uti = $data["tot_uti"];
				$tot_aju = $data["ajust"];
				$tot_iva_aiu = $data["tot_iva_aiu"];
				$cedula = $data["cedula"];
				$cliente_id = $data["id_cliente"];


				$tipo_venta = (isset($data["tipo_venta"])) ? (int)$data["tipo_venta"] : 5 ;
				$tipo_venta_mov = (isset($data["tipo_venta_mov"])) ? $data["tipo_venta_mov"] : 1 ; 
				$cliente_tipo = $data["tipo_cliente"];

				$Efactura = new FacturaGeneral();
				$Efactura->cantidadDecimales = "2";
				$Efactura->cliente = new Cliente();

				 
      $nm_select = "SELECT identificacion,plazo,dscto_pago,razon_social,id_mandante,if(new_dsctopp='','0',new_dsctopp),
    			tipo FROM  $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cedula = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cedula[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cedula = false;
          $this->ds_cedula_erro = $this->Db->ErrorMsg();
      } 
;
				if( !empty($this->ds_cedula )){
					$cedula = $this->ds_cedula[0][0];
					$data["cedula"] = $this->ds_cedula[0][3];
				}
				$dscto_pp = (isset($this->ds_cedula[0][2])) ? $this->ds_cedula[0][2] : 0 ;
				$plazo_cliente = (isset($this->ds_cedula[0][1]) and $tipo_venta == 6) ? $this->ds_cedula[0][1] : 0 ;
				$dsct_pp1 = (isset($this->ds_cedula[0][5])) ? $this->ds_cedula[0][5] : 0 ;
				$tipcl = (isset($this->ds_cedula[0][6])) ? $this->ds_cedula[0][6] : 0 ;

				 
      $nm_select = "SELECT GROUP_CONCAT(num_dias,'d',porcentaje,'p' ORDER BY num_dias SEPARATOR ',') 
    			from $db_name.descuentos_pp where id in ($dsct_pp1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dstp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstp = false;
          $this->dstp_erro = $this->Db->ErrorMsg();
      } 
;
				$dsct_pp = $this->dstp[0][0];

				$medio_pago = (isset($data["detalles_pago"])) ? $data["detalles_pago"] : [] ;
				$tot_cant = $data["cant"];
				$tot_iva = $data["iva"];
				$tot_ipo = $data["tot_impo"];
				$tot_ipo2 = $data["tot_impo2"];
				$tot_desc = $data["descuento"];
				$otrdsto2 = $data["otrdsto2"];

				$tot = $data["total"];
				$tot_pagado = $data["tot_pagado"];
				$tot_cambio = (isset($data["cambio"])) ? $data["cambio"] : 0 ;
				$letras = $this->convertirNumeroLetra($tot);
				$saldo_f = $tot-$tot_pagado;

				switch($tipo_venta){
					case 5:
						if(count($medio_pago) > 1){
							$data["medio_pago_name"] = "MIXTO";
							$m_p = 5;
						}else{
							$m_p = $medio_pago[0]["medio"];
							if($m_p != 4 and $m_p != 2){
								 
      $nm_select = "SELECT nombre from $db_name.medios_pago WHERE id_medio=$m_p"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_mediop = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_mediop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_mediop = false;
          $this->ds_mediop_erro = $this->Db->ErrorMsg();
      } 
;
								$data["medio_pago_name"] = $this->ds_mediop[0][0]; 
							}else{
								$oper = $medio_pago[0]["operador"];
								 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$oper and tipo=$m_p"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oper = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oper[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oper = false;
          $this->ds_oper_erro = $this->Db->ErrorMsg();
      } 
;
								$data["medio_pago_name"] = (!empty($this->ds_oper )) ? $this->ds_oper[0][0] : "N/A" ;
							}
						}
						break;
					case 6:
						$data["medio_pago_name"] = "CRÉDITO";
						$m_p = 3;
						break;
				}


				$fecha_act = ($fecha_doc != '') ? $fecha_doc.' '.date("H:i:s") : date("Y-m-d H:i:s");

				$lista_articulos = $data["items"];

				 
      $nm_select = "SELECT centrocostos, razonsocial, direccion, telempresa, correo, 
    			(SELECT nombremunicipio FROM $db_name.municipio WHERE idmunicipios = CC.municipio) as municipio, 
    			(SELECT nombre FROM $db_name.departamento WHERE iddepartamento = CC.departamento) as departamento 
    			from $db_name.centrocostos as CC where codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

				 
      $nm_select = "SELECT M.razonsocial,(SELECT R.descripcion FROM $db_name.regimen as R WHERE R.id = M.regimen), 
    			(SELECT C.descripcion FROM $db_name.clase_contribuyente as C WHERE C.id=M.clase_contribuyente),correo,telempresa
    			FROM $db_name.empresa_matriz as M"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->info_matriz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->info_matriz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->info_matriz = false;
          $this->info_matriz_erro = $this->Db->ErrorMsg();
      } 
;
				$cc_matriz = (!empty($this->info_matriz )) ? $this->info_matriz[0][0] : "Empresa matriz";
				$cc_matriz_regimen = (!empty($this->info_matriz )) ? $this->info_matriz[0][1] : "";
				$cc_matriz_clase = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][2] : "";
				$cc_correo = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][3] : "";
				$cc_tel = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][4] : "";
				$MTel = (!empty($this->info_matriz )) ? $this->info_matriz[0][4] : "";


				 
      $nm_select = "SELECT sigla as caja,(SELECT CONCAT(primer_nombre,' ',segundo_nombre,' ',primer_apellido
    			,' ',segundo_apellido) as cajer FROM $db_name.empleados WHERE id_t=cajero),tipo_cuenta,id_ptv,resolucion_dian,
    			tipo_imp,cajero,funciones,tipo_cuenta2,resolucion_dian2,funciones2,cola,tipo_imp2,caja_principal FROM $db_name.ptv WHERE 
    			cajero=(SELECT name FROM $db_name.sec_users WHERE login='$user') AND estado=1 AND centro_costo = $cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cajero = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajero = false;
          $this->ds_cajero_erro = $this->Db->ErrorMsg();
      } 
;



				$pvt_caja = (!empty($this->ds_cajero[0][0])) ? $this->ds_cajero[0][0] : "CAJA" ;
				$pvt_cajero = (!empty($this->ds_cajero[0][1])) ? $this->ds_cajero[0][1] : "CAJERO" ;
				$id_ptv = $this->ds_cajero[0][3];
				$id_ptv_resolu = ($tipo_venta != 6) ? $this->ds_cajero[0][4] : $this->ds_cajero[0][9];
				$id_ptv_cajero = $this->ds_cajero[0][6];
				$func_ptv = ($tipo_venta != 6) ? explode(";",$this->ds_cajero[0][7]) : explode(";",$this->ds_cajero[0][10]);
				$colare = (!empty($this->ds_cajero[0][11])) ? $this->ds_cajero[0][11] : 0 ;
				$mandant = (in_array("FM",$func_ptv)) ? $this->ds_cedula[0][4] : 0;

				$resolu_fact = ($mresu != '') ? $mresu : $id_ptv_resolu;

				$obj_resolucion = $this->get_resolucion_x_id($db_name,$resolu_fact);
				$resolucion = $obj_resolucion["resolucion"];
				$prefijo = $obj_resolucion["prefijo"];
				$consecutivo = $obj_resolucion["conse_actual"];
				$rangoo = $obj_resolucion["conse_inicial"];
				$FEH = ($obj_resolucion["electronica"] != 1) ? 0 : 1;
				$tipores = $obj_resolucion["electronica"];
				$FEsave = ($FEH == 0) ? 0 : $FEsave;

				$mensajj = (!empty($user)) ? '' : 'Debe Loguearse De Nuevo, Su Sesion A Expirado';

				
				 
      $nm_select = "SELECT * FROM $db_name.factura_parametros WHERE id_factp!=$resolu_fact AND 
    			idcentrocosto in (0,$cc) AND prefijo='$prefijo' AND movimiento IN ($tipo_venta,99) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturacion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_facturacion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturacion = false;
          $this->ds_facturacion_erro = $this->Db->ErrorMsg();
      } 
;

				if($obj_resolucion["vigente"] != true){
					if((!empty($this->ds_facturacion )) and ($colare==1)){
						$dd = $obj_resolucion["conse_final"] + 1;
						$fechavenn = $obj_resolucion["fecha_ven"];

						foreach($this->ds_facturacion  as $vak){  
							$nrsl = $vak[0];
							$rsl = "$resolu_fact AND centro_costo in (0,$cc)";

							if(($fechavenn<$vak[8]) and ($obj_resolucion["vencida_fecha"] == true)){
								
     $nm_select = "UPDATE $db_name.factura_parametros SET consecutivo=$consecutivo WHERE id_factp=$vak[0]"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian =$nrsl WHERE cola=1 and resolucion_dian =$rsl"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian2=$nrsl WHERE cola=1 and resolucion_dian2=$rsl"; 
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

								$resolu_fact = $vak[0];
								$resolucion = $vak[3]." de ".$vak[2]." ".$vak[6]." a ".$vak[2]." ".$vak[7];
								$dd = 0;
								break;
							}
							if(($dd == $vak[6]) and ($obj_resolucion["vencida_conse"] == true)){
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian =$nrsl WHERE cola=1 and resolucion_dian =$rsl"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian2=$nrsl WHERE cola=1 and resolucion_dian2=$rsl"; 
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
								$resolu_fact = $vak[0];
								$resolucion = $vak[3]." de ".$vak[2]." ".$vak[6]." a ".$vak[2]." ".$vak[7];

								$dd = 0;
								break;
							}
						}
						if($dd != 0){
							if(($obj_resolucion["vencida_conse"] == true) or ($obj_resolucion["vencida_fecha"] == true)){
								$mensajj = 'Resolucion Vencida por fecha o consecutivo. Comuniquese con el administrador';
							}
						}
					}else{
						if(($obj_resolucion["vencida_conse"] == true) or ($obj_resolucion["vencida_fecha"] == true)){
							$mensajj = 'Resolucion Vencida por fecha o consecutivo. Comuniquese con el administrador';
						}
					}
				}

				if($FEH){
					 
      $nm_select = "SELECT COALESCE(obligaciones,''),coalesce(mail,''),COALESCE(direccion,''),
      				COALESCE(zona_postal,''),length(identificacion),coalesce(tributos,'ZY'),
      				digito_verifica,identificacion,departamento,municipio FROM $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;
					if($this->clival[0][0] == ''){
						$mensajj .= 'Verifique En El Cliente El Campo Obligacion. <br>';
					}
					if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
						$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
					}
					if($this->clival[0][2] == ''){
						$mensajj .= 'Verifique En El Cliente Direccion. <br>';
					}
					if($this->clival[0][4] < 5 or $this->clival[0][4] > 12){
						$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
					}
					if($this->clival[0][5] == ''){
						$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
					}
					if($this->clival[0][6] == '' or $this->clival[0][6] != $this->digito_verificacion($this->clival[0][7]) ){
						$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
					}
					if($this->clival[0][8] == 0 ){
						$mensajj .= 'Verifique En El Cliente El Departamento. <br> ';
					}
					if($this->clival[0][9] == 0 ){
						$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
					}
					$mensajj .= ($tot_adm > 0) ? 'No se puede crear factura electronica de AIU, por este metodo' : '';
				}

				if($fecha_doc != ''){
					 
      $nm_select = "SELECT apertura_cierre,fecha,turno FROM $db_name.caja_apertura_cierre WHERE DATE(fecha)='$fecha_doc' 
					AND usuario='$user' AND centroc=$cc and apertura_cierre LIKE '%CIERRE%' AND anulado=0 
					order by id desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsmo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmo = false;
          $this->dsmo_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty($this->dsmo )){
						$mensajj .= ' CAJA CERRADA EN FECHA ESCOGIDA';
					}
				}

				$FEH2 = 1;
				if($mensajj == ''){

					 
      $nm_select = "SELECT TRIM(identificacion),razon_social,
					  (SELECT d.nombre FROM $db_name.departamento d WHERE d.iddepartamento=departamento) AS dep,
					  (SELECT m.nombremunicipio FROM $db_name.municipio m WHERE m.idmunicipios=municipio) AS ciu,
					  COALESCE(direccion,''),coalesce(TRIM(mail),''),SUBSTRING(razon_social,1,100),
					  (SELECT t.cod FROM $db_name.tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
					  CONCAT(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
					  if(regimen=1,'48','49'),
					  (SELECT d.codigo_dane FROM $db_name.departamento d WHERE d.iddepartamento=departamento) AS coddep,
					  (SELECT m.cod_dane_mun FROM $db_name.municipio m WHERE m.idmunicipios=municipio) AS codciu,
					  digito_verifica,COALESCE((SELECT codigo_ciiu FROM $db_name.actividad_economica WHERE idactividad=actividad_eco),''),
					  if(LENGTH(zona_postal)>4, LPAD(zona_postal, 6, '0'),''),COALESCE(tributos,'ZY'),COALESCE(obligaciones,''),
					  (SELECT COALESCE(TRIM(email),'') FROM  $db_name.sec_users WHERE login='$user'),
					  apl_puntos
					  FROM $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


					if(!empty($this->ds_cliente )){
						$datacli= $this->ds_cliente[0];
						$cedula = $datacli[0];
						$data["cedula"] = $datacli[1];
						$aplp = $datacli[18]; 

						
						if($FEH2){

							$Efactura->cliente->actividadEconomicaCIIU = strval($datacli[13]);
							$destinatarios = new Destinatario();  
							$destinatarios->canalDeEntrega = "0";

							$correodestinatario = new strings();   
							$correodestinatario->string[0]=$datacli[17];
							$correodestinatario->string[1]=$datacli[5];
							$destinatarios->email = $correodestinatario;

							$destinatarios->nitProveedorReceptor = strval($nit);
							$destinatarios->telefono = (filter_var($MTel,FILTER_VALIDATE_INT)) ? str_replace(' ','',$MTel) : '';
							array_push($Efactura->cliente->destinatario, $destinatarios);

							$tribb = explode(';',$datacli[15]);
							foreach($tribb as $iv) {
								$tributos1 = new Tributos();  
								$tributos1->codigoImpuesto = strval($iv);

								$extensible1 = new Extensible();
								$extensible1->controlInterno1 = "";
								$extensible1->controlInterno2 = "";
								$extensible1->nombre = "";
								$extensible1->valor = "";

								$tributos1->extras[0] = $extensible1;
								array_push($Efactura->cliente->detallesTributarios, $tributos1);
							}

							$DireccionFiscal = new Direccion(); 
							$DireccionFiscal->aCuidadoDe = "";
							$DireccionFiscal->aLaAtencionDe = "";
							$DireccionFiscal->bloque = "";
							$DireccionFiscal->buzon = "";
							$DireccionFiscal->calle = "";
							$DireccionFiscal->calleAdicional = "";
							$DireccionFiscal->ciudad = $datacli[3];
							$DireccionFiscal->codigoDepartamento = $datacli[10];
							$DireccionFiscal->correccionHusoHorario = "";
							$DireccionFiscal->departamento = $datacli[2];
							$DireccionFiscal->departamentoOrg = "";
							$DireccionFiscal->habitacion = "";
							$DireccionFiscal->direccion = $datacli[4];
							$DireccionFiscal->distrito = "";
							$DireccionFiscal->lenguaje = "es";
							$DireccionFiscal->municipio = $datacli[11];
							$DireccionFiscal->nombreEdificio = "";
							$DireccionFiscal->numeroParcela = "";
							$DireccionFiscal->pais = "CO";
							$DireccionFiscal->piso = "";
							$DireccionFiscal->region = "";
							$DireccionFiscal->subDivision = "";
							$DireccionFiscal->ubicacion = "";

							$Efactura->cliente->direccionCliente = $DireccionFiscal;
							$Efactura->cliente->email = $datacli[5];

							$InfoLegalCliente = new InformacionLegalCliente;
							$InfoLegalCliente->codigoEstablecimiento = "";
							$InfoLegalCliente->nombreRegistroRUT = $datacli[6];
							$InfoLegalCliente->numeroIdentificacion = $datacli[0];
							$InfoLegalCliente->numeroIdentificacionDV = $datacli[12];
							$InfoLegalCliente->tipoIdentificacion = "31"; 

							$Efactura->cliente->informacionLegalCliente = $InfoLegalCliente;

							$Efactura->cliente->nombreRazonSocial  = $datacli[6];
							$Efactura->cliente->notificar = "SI";
							$Efactura->cliente->numeroDocumento = $datacli[0];
							$Efactura->cliente->numeroIdentificacionDV = $datacli[12];

							$tribb2 = explode(';',$datacli[16]);
							foreach($tribb2 as $iv2) {
								$obligacionesCliente = new Obligaciones();
								$obligacionesCliente->obligaciones = strval($iv2);

								array_push($Efactura->cliente->responsabilidadesRut, $obligacionesCliente);
							}
							$tlf = (filter_var($datacli[8],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[8]) : '';
							$Efactura->cliente->telefono = $tlf;
							$Efactura->cliente->tipoIdentificacion = $datacli[7];
							$Efactura->cliente->tipoPersona = ($datacli[7] == '31') ? "1" : "2";
						}
					}

					switch($tipo_venta){
						case 5:
							$fecha_ven = $fecha_act;
							break;
						case 6:       
							$add_days  = $plazo_cliente; 
							$add_months = 0;
							$add_years = 0;
							$fecha_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
							break;
						default:
							$fecha_ven = "0000-00-00";
							break;
					}

					$nauxf = (!empty($nfel_doc)) ? str_replace($prefijo,"",$nfel_doc) : '';
					$conse = (empty($nfel_doc)) ? $consecutivo+1 : intval(preg_replace('/[^0-9]+/', '',$nauxf), 10);
					$cod   = (empty($nfel_doc)) ? $prefijo."".$conse : $nfel_doc;

					if($tipo_venta != 6){
						$cliente_cuenta = (!empty($this->ds_cajero[0][2])) ? $this->ds_cajero[0][2] : 0 ; 
						$saldo_cre=0;
						$formrio = 16;
					}else{
						$cliente_cuenta = (!empty($this->ds_cajero[0][8])) ? $this->ds_cajero[0][8] : 0 ; 
						$saldo_cre=$tot;
						$formrio = 2;
					} 

					$cliente_cuenta = ($climod != '') ? $climod : $cliente_cuenta;

					$cc_nombre = (!empty($this->ds4[0][1])) ? $this->ds4[0][1] : "Nombre del centro de costos" ;
					$cc_direccion = (!empty($this->ds4[0][2])) ? $this->ds4[0][2] : "dirección del centro de costos" ;
					$cc_tel = (!empty($this->ds4[0][3])) ? $this->ds4[0][3] : "Teléfono" ;
					$cc_correo = (!empty($this->ds4[0][4])) ? $this->ds4[0][4] : "Correo" ;
					$cc_mun = (!empty($this->ds4[0][5])) ? $this->ds4[0][5] : "Municipio" ;
					$cc_dep= (!empty($this->ds4[0][6])) ? $this->ds4[0][6] : "Departamento" ;

					$estado_factura = ($tipo_venta==6) ? 1 : 0 ;
					$datar = json_encode($data,JSON_UNESCAPED_UNICODE);
					
     $nm_select = "INSERT INTO $db_name.datos_factura(factura, dat) VALUES ('$cod','$datar')"; 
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
					$auxcod = (empty($nfel_doc)) ? "$db_name.ACF($resolu_fact)": "'".$nfel_doc."'";

					
     $nm_select = "INSERT INTO $db_name.factura_caja(cliente,usuario,centrocost,concepto,fecha_fact,valor_neto,dscto,valor_iva, 					  subtotal,reteiva,reteica,retefuente,vf_letras,cant_total,doc_factura,fecha_vence,identificacion,tipo_pago, 					  valor_pagado,valor_cambio,tipo_venta,tipo_cuenta,id_ptv,resolucion_dian,subcentro,estado,plazo_dias,descuento_pronto, 					  saldo_credito,total_adm,total_imp,total_uti,iva_aiu,observacion,impo_consumo,impo_consumo2,ajuste,tipo_res, 					  mandante,aux_sub,pronto_pago,form)  					  VALUES($cliente_id,'$user',$cc,$cliente_tipo,'$fecha_act',$tot,$tot_desc,$tot_iva,$tot_sub,$tot_reteiv,$tot_reteic, 					  $tot_retef,'$letras',$tot_cant,$auxcod,'$fecha_ven','$cedula',$m_p,$tot_pagado,$tot_cambio,$tipo_venta_mov, 					  $cliente_cuenta,$id_ptv,'$resolucion',$sub_cc,$estado_factura,$plazo_cliente,$dscto_pp,$saldo_cre, 					  $tot_adm,$tot_imp,$tot_uti,$tot_iva_aiu,'$observ',$tot_ipo,$tot_ipo2,$tot_aju,$tipores,$mandant,$subgts,'$dsct_pp',$formrio)"; 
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
      $this->max_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->max_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->max_id = false;
          $this->max_id_erro = $this->Db->ErrorMsg();
      } 
;
					$new_id = $this->max_id[0][0];

					 
      $nm_select = "SELECT id_t,doc_factura,(SELECT total_concepto FROM $db_name.tipo_cuenta WHERE id_t=tipo_cuenta),
					COALESCE((SELECT id FROM $db_name.promociones WHERE tip_promo=6 AND estado=1 AND FIND_IN_SET($cc,sede)>0 LIMIT 1),'')
					FROM $db_name.factura_caja WHERE id_t=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->inserted = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->inserted[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->inserted = false;
          $this->inserted_erro = $this->Db->ErrorMsg();
      } 
;

					$tot_fact = 0;
					if(!empty($this->inserted )){

						$puntosDP = 0;
						if($aplp){
							 
      $nm_select = "SELECT valor_DP,vence FROM $db_name.promociones WHERE estado=1 AND FIND_IN_SET($cc,sede) > 0
          					AND tip_promo=5 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->fdz )){
								$aev = $this->fdz[0][0];
								$puntosDP = round(($tot + $tot_retef + $tot_reteiv +$tot_reteic)/$aev);

								$adays  = $this->fdz[0][1]; 
								$f_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $adays, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

								
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE CURDATE() > vence"; 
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
								
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) VALUES($cliente_id,$new_id,'$f_ven',$puntosDP)"; 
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
								
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos) 						 								VALUES($cliente_id,$new_id,'$f_ven',$puntosDP)"; 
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

						$cod = $this->inserted[0][1];
						$AFS = $this->inserted[0][3];
						$inserte = true;
						$num_reg = count($lista_articulos);

						$reserva = 0; $codrsv = '';
						if(isset($data["cotizacion"])){
							if($data["cotizacion"] != null){
								$codcot = $data["cotizacion"];
								$codrsv = $codcot;
								$reserva = strpos(" ".$codcot,"RSV");
								$sqp="UPDATE $db_name.cotizacion SET estado=2, coti_para_fact=2, factura=$new_id WHERE cod='$codcot'";
								
     $nm_select = $sqp; 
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

								 
      $nm_select = "SELECT usuario,if(cotiza_pedido>1,2,0) FROM $db_name.cotizacion WHERE cod='$codcot'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->usu_ven = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->usu_ven[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->usu_ven = false;
          $this->usu_ven_erro = $this->Db->ErrorMsg();
      } 
;
								$usuaux = $data["usuario_vendedor"];
								$user_ven = (!empty($usuaux) and $usuaux != $user) ? $usuaux : $this->usu_ven[0][0];
								$reserva = ($reserva == 0 or $reserva=='') ? $this->usu_ven[0][1] : $reserva;

								$sql_update_fcaja = "UPDATE $db_name.factura_caja SET usu_ventas = '$user_ven' WHERE id_t = $new_id";
								
     $nm_select = $sql_update_fcaja; 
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
							$user_ven = !empty($data["usuario_vendedor"]) ? $data["usuario_vendedor"] : $user;
							$sql_update_fcaja = "UPDATE $db_name.factura_caja SET usu_ventas = '$user_ven' WHERE id_t = $new_id";
							
     $nm_select = $sql_update_fcaja; 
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

						$auxcont = 0;
						$baseimp = 0;
						$baseimp2 = 0;
						$baseimp3 = 0;
						$ivagrts = 0;
						$Mgrts = 0;
						$totdsct = 0;
						foreach($lista_articulos as $arti){

							$art_eqv = ($arti->equv > 0) ? (float)$arti->equv : 1;
							$art_tot = $arti->tot; 
							$art_tot_iva = $arti->tot_iva;
							$valimpp1 = $arti->tot_ipo;
							$valimpp2 = $arti->tot_ipo2;
							$art_tot_desc = $arti->tot_desc;
							$art_tot_cant = $arti->tot_cant;
							$grts = ($arti->gratis == 6) ? 3 : $arti->gratis;
							$ivaob = $arti->ivaobs;
							$incob = $arti->incobs;
							$otrob = $arti->otrobs;
							$prefin = $arti->prefin;
							$vlrvent  = $arti->valor_v;
							$art_id = $arti->id_art;
							$art_ref = $arti->ref;
							$iva_art = $arti->viva;
							$art_dsi = $arti->dsiva;
							$art_atr = (isset($arti->atrib))  ? $arti->atrib : 0;

							$art_nombre = str_replace('"','',$arti->nombre);
							$art_nombre = trim(str_replace("'","",$art_nombre));
							$art_und = $arti->artuni;

							$art_lote = (isset($arti->lote)) ? $arti->lote : 0; 


							if($art_lote > 0){
								$caux = $art_tot_cant * $art_eqv;
								 
      $nm_select = "SELECT lote,codigo_barra FROM $db_name.exist_lote_consolidado WHERE idexiste=$art_lote"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->alot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->alot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->alot = false;
          $this->alot_erro = $this->Db->ErrorMsg();
      } 
;
								$lotex = (!empty($this->alot )) ? $this->alot[0][0]  : '';
								$codex = (!empty($this->alot )) ? $this->alot[0][1]  : '';

								
     $nm_select = "INSERT INTO $db_name.cod_lote_movimientos (art,lote,fecha_factura,cantidad,sede,             					tipo_movimiento,causacion,usuario,codigo_bar,fec_vence,fecha_causa)              					VALUES ($art_id,'$lotex','$fecha_act',($caux*-1),$cc,$tipo_venta,$new_id,'$user','$codex',             					'$fecha_act','$fecha_act')"; 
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

								
     $nm_select = "UPDATE $db_name.exist_lote_consolidado set cantidad=cantidad-$caux WHERE idexiste=$art_lote"; 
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


						

							if($AFS != ''){
								$art_fide = $this->art_fidelizacion($db_name, $art_id, $cc, 'B');
								if(isset($art_fide["promociones_vigentes"])){
									$dtaux = $art_fide["promociones_vigentes"];
									foreach($dtaux as $vlrf){
										$f_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $vlrf["vence"], 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
										
     $nm_select = "INSERT INTO  $db_name.puntos_fidelizacion_ser(cliente,fta,art,vence,puntos)                 						VALUES($cliente_id,$new_id,".$vlrf['art'].",'$f_ven',$art_tot_cant)"; 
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

								if($arti["gratis"] == 6){
									$art_fide = $this->art_fidelizacion($db_name,$art_id, $cc, 'R');
									if(isset($art_fide["promociones_vigentes"])){
										$dtaux = $art_fide["promociones_vigentes"];
										foreach($dtaux as $vlrf){
											$naux = ($vlrf["val_porcentaje"]*-1) * $art_tot_cant;
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_ser(cliente,fta,art,vence,puntos)                   							VALUES($cliente_id,$new_id,$art_id,'$fecha_act',$naux)"; 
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

							 
      $nm_select = "SELECT grupo,nombre,coalesce((SELECT nemonico FROM $db_name.medidas WHERE id=unidad),'UNI'),
          					codigo_bar,(SELECT g.impuesto_bolsa FROM $db_name.grupo as g WHERE g.idgrupo=grupo),es_equivalente,
          					(SELECT g.excluido FROM $db_name.grupo as g WHERE g.idgrupo=grupo) FROM $db_name.articulo WHERE idarticulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsgr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsgr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsgr = false;
          $this->dsgr_erro = $this->Db->ErrorMsg();
      } 
;
							$grupo_arti=$this->dsgr[0][0];
							$uni_arti=$this->dsgr[0][2];
							$exluid=$this->dsgr[0][6];
							$bols = $this->dsgr[0][4];

							$art_costoprom = 0;
							$art_costoprom_niif = 0;

							
							if(isset($arti->opcs)){
								if($arti->opcs != ""){
									$arrays = json_decode($arti->opcs,true);
									foreach($arrays as $artis){
										$cost_p = ($this->buscar_costo_promedio($db_name, $artis["producto"], $cc, 1));
										$cost_n = ($this->buscar_costo_promedio($db_name, $artis["producto"], $cc, 8));
										$art_costoprom += $cost_p*$artis["cantidad"];
										$art_costoprom_niif +=  $cost_n*$artis["cantidad"];

										$this->exiistencia($tipo_venta,$cc,$artis["producto"],$new_id,$artis["cantidad"]*-1,$cost_p,$user,
													$emp,1,$cod,$sub_cc,$fecha_act,$cost_n,'opc',$db_name);
									}
								}
							}


							$p_base = round($arti->basee,2);

							$iva_desc = ($iva_art/100)+1;
							$art_precio_fact = round(($vlrvent/($p_base)),2); 
							$art_desc_siniv = round(($art_tot_desc / $p_base),2);

							if($this->dsgr[0][5] != 1){
								$art_costoprom += ($this->buscar_costo_promedio($db_name, $art_id, $cc, 1)*$art_eqv);
								$art_costoprom_niif += ($this->buscar_costo_promedio($db_name, $art_id, $cc, 8)*$art_eqv);
							}else{
								 
      $nm_select = "SELECT COALESCE(SUM(c.costoprom*(e.cantidad)),0),
            					COALESCE(SUM(c.costoprom_niif*(e.cantidad)),0) 
            					FROM $db_name.articulo_equivalente e JOIN $db_name.exist_cc_consolidado c ON(c.articulo=idarticuloequiv) 
           					 	WHERE e.id_articulo = $art_id AND c.centro_costo = $cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_costprom = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_costprom[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_costprom = false;
          $this->ds_costprom_erro = $this->Db->ErrorMsg();
      } 
;
								$art_costoprom += !empty($this->ds_costprom ) ? $this->ds_costprom[0][0] : 0;
								$art_costoprom_niif += !empty($this->ds_costprom ) ? $this->ds_costprom[0][1] : 0;
							}

							$costoprom_total = $art_costoprom * $arti->tot_cant;
							$costoprom_total_niif = $art_costoprom_niif * $arti->tot_cant;

							if($grts != 0){
								$bass = round($ivaob/($iva_art/100),2);
							}else{
								$bass = round((($vlrvent*$art_tot_cant)-($art_tot_desc*$art_tot_cant))/$p_base,2);
							}
							$imp_cons = $this->impuesto_otro_articulo($db_name, $art_id);

							$bass1 = ((float)$imp_cons["porcc"] > 0) ? $bass : '0.00';
							$bass2 = ((float)$imp_cons["porcc2"] > 0) ? $bass : '0.00';
							$porimp1 = ((float)$imp_cons["porcc"] > 0) ? (float)$imp_cons["porcc"]  : '0.00';
							$porimp2 = ((float)$imp_cons["porcc2"] > 0) ? (float)$imp_cons["porcc2"] : '0.00';
							$codimp  = ((float)$imp_cons["porcc"] > 0) ? "04" : "02";
							$codimp  = ($bols == 1) ? "22" : $codimp;

							$unimed1 = ($bass1 == '0.00') ? "94" : "";
							$unimed2 = ($bass2 == '0.00') ? "94" : "";
							$basmed1 = ($bass1 == '0.00') ? number_format(($valimpp1/$art_tot_cant), 2, '.', '') : "";
							$basmed2 = ($bass2 == '0.00') ? number_format(($valimpp2/$art_tot_cant), 2, '.', '') : "";

							$vlr_auxx =  ((float)$imp_cons["porcc"] > 0)  ? 0  : $valimpp1;
							$vlr_auxx += ((float)$imp_cons["porcc2"] > 0) ? 0  : $valimpp2;

							
							if($FEH2){
								$auxcont = $auxcont + 1;
								$factDetalle = new FacturaDetalle();
								$factDetalle->cantidadPorEmpaque = "1";
								$factDetalle->cantidadReal = number_format($art_tot_cant, 2, '.', '');
								$factDetalle->cantidadRealUnidadMedida = "WSD"; 
								$factDetalle->cantidadUnidades = number_format($art_tot_cant, 2, '.', '');
								$factDetalle->codigoProducto = $art_ref;
								$factDetalle->codigoTipoPrecio = '01';
								if($grts == 3){$Mgrts=1;}
								$factDetalle->descripcion = $art_nombre.$arti->nomed;
								$factDetalle->descripcionTecnica = "";
								$factDetalle->estandarCodigo = "999";
								$factDetalle->estandarCodigoProducto = $this->dsgr[0][3];

								if($exluid == 0){
									$baseimp = $baseimp+$bass;
									if($art_tot_desc > 0 ){
										$dect = new CargosDescuentos;
										$dtott = (($art_tot_desc*$art_tot_cant)/$p_base);
										$dporx = round(($dtott/($art_precio_fact*$art_tot_cant))*100,6);
										$totdsct += $dtott;

										$dect->codigo = "09";
										$dect->descripcion = "DESCUENTO SOBRE EL PRODUCTO";
										$dect->indicador = "0";
										$dect->monto = number_format((($art_tot_desc*$art_tot_cant)/$p_base), 2, '.', '');
										$dect->montoBase = number_format(($art_precio_fact*$art_tot_cant), 2, '.', '');
										$dect->porcentaje = number_format($dporx, 2, '.', '');
										$dect->secuencia = "1";  

										array_push($factDetalle->cargosDescuentos,$dect);
									}

									if($bols != 1){

										$impdet = new FacturaImpuestos;
										$impdet->baseImponibleTOTALImp = number_format($bass, 2, '.', '');
										$impdet->codigoTOTALImp = "01";
										$impdet->controlInterno = "";
										$impdet->porcentajeTOTALImp = number_format($iva_art, 2, '.', '');
										$impdet->unidadMedida = "";
										$impdet->unidadMedidaTributo = "";
										$impdet->valorTOTALImp = number_format($art_tot_iva,2,'.','');
										$impdet->valorTributoUnidad = "";

										array_push($factDetalle->impuestosDetalles,$impdet);

										$impTot = new ImpuestosTotales;
										$impTot->codigoTOTALImp = "01";
										$impTot->montoTotal = number_format($art_tot_iva,2,'.','');

										array_push($factDetalle->impuestosTotales,$impTot);
									}

									if($valimpp1 > 0 ){
										$impdet1 = new FacturaImpuestos;
										$impdet1->baseImponibleTOTALImp = number_format($bass1, 2, '.', '');
										$impdet1->codigoTOTALImp = $codimp;
										$impdet1->controlInterno = "";
										$impdet1->porcentajeTOTALImp = number_format(($porimp1*100), 2, '.', '');
										$impdet1->unidadMedida = $unimed1;
										$impdet1->unidadMedidaTributo = $basmed1;
										$impdet1->valorTOTALImp = number_format($valimpp1,2,'.','');
										$impdet1->valorTributoUnidad = $basmed1;

										array_push($factDetalle->impuestosDetalles,$impdet1);

										$impTot1 = new ImpuestosTotales;
										$impTot1->codigoTOTALImp = $codimp;
										$impTot1->montoTotal = number_format($valimpp1,2,'.','');

										array_push($factDetalle->impuestosTotales,$impTot1);
									}

									if($valimpp2 > 0){
										$impdet2 = new FacturaImpuestos;
										$impdet2->baseImponibleTOTALImp = number_format($bass2, 2, '.', '');
										$impdet2->codigoTOTALImp = "ZZ";
										$impdet2->controlInterno = "";
										$impdet2->porcentajeTOTALImp = number_format(($porimp2*100), 2, '.', '');
										$impdet2->unidadMedida = $unimed2;
										$impdet2->unidadMedidaTributo = $basmed2;
										$impdet2->valorTOTALImp = number_format($valimpp2,2,'.','');
										$impdet2->valorTributoUnidad = $basmed2;

										array_push($factDetalle->impuestosDetalles,$impdet2);

										$impTot2 = new ImpuestosTotales;
										$impTot2->codigoTOTALImp = "ZZ";
										$impTot2->montoTotal = number_format($valimpp2,2,'.','');

										array_push($factDetalle->impuestosTotales,$impTot2);
									}
								} 


								if($grts == 3){$ivagrts += ($incob + $otrob + $ivaob);}

								$pre_ven_ref  = $art_precio_fact; 
								$dsto_tot_siva  = (($art_tot_desc*$art_tot_cant)/$p_base);
								$pre_tot_siva   = ($art_precio_fact*$art_tot_cant) - $dsto_tot_siva;

								$baseimp2 = ($grts == 0) ? $baseimp2 + $bass : $baseimp2; 
								$baseimp3 = ($grts == 0) ? $baseimp3 + round($pre_tot_siva,2) : $baseimp3;
								$pre_ref  = ($bols == 1) ? $basmed1  : $pre_ven_ref;
								$pre_tot  = ($bols == 1) ? $valimpp1 : ($art_tot+$vlr_auxx);

								$factDetalle->marca = "";
								$factDetalle->muestraGratis    = ($grts == 0) ? "0" : "1";
								$factDetalle->precioReferencia = number_format($pre_ref, 2, '.', '');
								$factDetalle->nota = ($art_dsi == 1) ? 'Bienes Cubiertos - Resolución 000042' : '';
								$factDetalle->precioTotal = ($grts != 0) ? '0.00' : number_format($pre_tot, 2, '.', '');
								$factDetalle->precioTotalSinImpuestos = ($grts != 0) ? '0.00' : number_format($pre_tot_siva, 2, '.', '');
								$factDetalle->precioVentaUnitario = ($grts != 0) ? '0.00' : number_format($pre_ven_ref, 2, '.', '');
								$factDetalle->secuencia = strval($auxcont);
								$factDetalle->unidadMedida = ($bols == 1) ? "94" : "WSD";   

								array_push($Efactura->detalleDeFactura, $factDetalle);
							}

							$tot_fact += ($bols == 1) ? $valimpp1 : ($art_tot+$vlr_auxx);


							$sql="INSERT INTO $db_name.factura_detalle_caja(id_factura,articulo,cant,precio_venta,dscto_apli,iva_valor,
							preciofinal,usuario,centroc,tipodescuento,vr_costopromedio,costopromedio_total,vr_costopromedioniif,
							costopromedioniif_total,dscto_siniva_venta,grupo_art,impoconsumo_valor,impo_valor2,porbase,apliva,gratis,
							ivaobs,incobs,otrobs,pre_real,nombre,iva,unidad,cant_aux,atributo)
							VALUES($new_id,$art_id,$art_tot_cant,$art_precio_fact,$art_tot_desc,
							$art_tot_iva,$art_tot,'$user',$cc,$cliente_tipo,$art_costoprom,$costoprom_total,$art_costoprom_niif,
							$costoprom_total_niif,$art_desc_siniv,$grupo_arti,$valimpp1,$valimpp2,$p_base,$iva_art,$grts,$ivaob,$incob,
							$otrob,$prefin,'$art_nombre',$art_dsi,'$art_und',$art_eqv,$art_atr)";
							
     $nm_select = $sql; 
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


							if($tipventa == 1 and $FEsave != 1){
								$posi = (isset($arti->iddet))  ? $arti->iddet : 0;
								
     $nm_select = "UPDATE $db_name.remisiones_detalle SET facturar=(facturar-$art_tot_cant) WHERE id=$posi"; 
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

							if(isset($data["cotizacion"])){
								if($data["cotizacion"] != null and $tipventa == 0){ 
									$posi = (isset($arti->iddet))  ? $arti->iddet : 0;
									
     $nm_select = "UPDATE $db_name.cotiza_detalle SET facturado=(facturado+$art_tot_cant) WHERE id=$posi"; 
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

							if(isset($arti->atrib) and $arti->atrib > 0){
								$posi2 = (isset($arti->atrib))  ? $arti->atrib : 0;
								
     $nm_select = "UPDATE $db_name.exist_art_atributos SET cant = (cant - ($art_tot_cant*$art_eqv))  WHERE id=$posi2"; 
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

						if($FEH2){
							$sumiva=0;
							$sumimp=0;
							$sumotr=0;

							 
      $nm_select = "SELECT (apliva),sum(round(pre_real/porbase,2)),SUM(ivaobs) 
          					FROM $db_name.factura_detalle_caja WHERE id_factura=$new_id AND pre_real>0 AND
          					(SELECT g.excluido FROM $db_name.grupo as g WHERE g.idgrupo=grupo_art) !=1 group by apliva order by apliva desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_grupe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grupe = false;
          $this->ds_grupe_erro = $this->Db->ErrorMsg();
      } 
;

							if(!empty($this->ds_grupe )){
								foreach($this->ds_grupe  as $ivas){

									$objImpGen1 = new FacturaImpuestos();
									$objImpGen1->baseImponibleTOTALImp = number_format($ivas[1],2,'.','');
									$objImpGen1->codigoTOTALImp = "01";
									$objImpGen1->controlInterno = "";
									$objImpGen1->porcentajeTOTALImp = number_format($ivas[0],2,'.','');
									$objImpGen1->valorTOTALImp = number_format($ivas[2],2,'.','');
									$objImpGen1->unidadMedida = "WSD";
									$objImpGen1->unidadMedidaTributo = "";
									$objImpGen1->valorTributoUnidad = "0.00";

									array_push($Efactura->impuestosGenerales, $objImpGen1);
									$sumiva +=  $ivas[2];
								}

								$impTot1 = new ImpuestosTotales();
								$impTot1->codigoTOTALImp = "01";
								$impTot1->montoTotal = number_format($sumiva,2,'.','');

								array_push($Efactura->impuestosTotales, $impTot1);
							}

							$sumimpt = 0;
							if($tot_ipo > 0){
								 
      $nm_select = "SELECT COALESCE(round(((d.incobs/(d.pre_real/d.porbase))*100),2),0) imp,
								SUM(d.pre_real/d.porbase),
								SUM(d.incobs),
								SUM((d.incobs/d.cant)),
								g.impuesto_bolsa,
								COALESCE((SELECT porcentaje FROM $db_name.tabla_otros_impuestos WHERE id=g.otros_imp_ventas),0) imp2,
								COALESCE((SELECT CONCAT(porcentaje+dinero) FROM $db_name.tabla_otros_impuestos WHERE id=g.otros_imp_ventas),'') agr
								FROM $db_name.factura_detalle_caja d left JOIN $db_name.grupo g ON(d.grupo_art=g.idgrupo) 
								WHERE d.id_factura=$new_id AND d.incobs>0 group by agr order by imp2 asc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupoimp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_grupoimp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grupoimp = false;
          $this->ds_grupoimp_erro = $this->Db->ErrorMsg();
      } 
;

								if(!empty($this->ds_grupoimp )){
									$sumimp1 = 0;
									foreach($this->ds_grupoimp  as $imp){

										$codi = ($imp[5] > 0 ) ? "04" : "02";
										$codi = ($imp[4] != 0) ? "22" : $codi;

										$objImpGen1 = new FacturaImpuestos();
										$objImpGen1->baseImponibleTOTALImp = ($imp[5]>0) ? number_format($imp[1],2,'.','') : "0.00";
										$objImpGen1->codigoTOTALImp = $codi;
										$objImpGen1->controlInterno = "";
										$objImpGen1->porcentajeTOTALImp = ($imp[5] > 0) ? number_format($imp[5], 2,'.','') : "0.00";
										$objImpGen1->valorTOTALImp = number_format($imp[2], 2,'.','');
										$objImpGen1->unidadMedida = ($imp[5] > 0) ? "WSD" : "94";
										$objImpGen1->unidadMedidaTributo = ($imp[5] > 0) ? "" : number_format($imp[3], 2,'.','');
										$objImpGen1->valorTributoUnidad = ($imp[5] > 0) ? "0.00" : number_format($imp[3], 2,'.','');

										array_push($Efactura->impuestosGenerales, $objImpGen1);

										if($imp[4] == 1){
											$impTot1 = new ImpuestosTotales();
											$impTot1->codigoTOTALImp = "22";
											$impTot1->montoTotal =  number_format($imp[2], 2,'.','');
											$sumimp += $imp[2];
											array_push($Efactura->impuestosTotales, $impTot1);
										}else{
											$sumimp1 += ($codi == '04') ? $imp[2] : 0;
											$sumimpt += ($codi == '02') ? $imp[2] : 0;
											$sumimp  += $imp[2];
										} 
									}

									if($sumimp1 > 0){
										$impTot1 = new ImpuestosTotales();
										$impTot1->codigoTOTALImp ="04";
										$impTot1->montoTotal =  number_format($sumimp1, 2,'.','');

										array_push($Efactura->impuestosTotales, $impTot1);
									}

									if($sumimpt > 0){
										$impTot1 = new ImpuestosTotales();
										$impTot1->codigoTOTALImp ="02";
										$impTot1->montoTotal =  number_format($sumimpt, 2,'.','');

										array_push($Efactura->impuestosTotales, $impTot1);
									}


								}
							}

							if($tot_ipo2 > 0){
								 
      $nm_select = "SELECT COALESCE(ROUND(((d.otrobs/(d.pre_real/d.porbase))*100),2),0) as imp,
								SUM(d.pre_real/d.porbase),SUM(d.otrobs),SUM((d.otrobs/d.cant)),
								COALESCE((SELECT porcentaje FROM $db_name.tabla_otros_impuestos WHERE id=g.otros_imp_ventas),0) imp2,
								COALESCE((SELECT CONCAT(porcentaje+dinero) FROM $db_name.tabla_otros_impuestos WHERE id=g.otros_imp_ventas2),'') agr
								from $db_name.factura_detalle_caja d left JOIN $db_name.grupo g ON(d.grupo_art=g.idgrupo) WHERE d.id_factura=$new_id 
								AND d.otrobs>0 group by agr order by imp2 asc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->grupoimp2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->grupoimp2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->grupoimp2 = false;
          $this->grupoimp2_erro = $this->Db->ErrorMsg();
      } 
;

								if(!empty($this->grupoimp2 )){
									foreach($this->grupoimp2  as $imp2){

										$objImpGen1 = new FacturaImpuestos();
										$objImpGen1->baseImponibleTOTALImp =($imp2[4]>0) ? number_format($imp2[1],2,'.','') : "0.00";
										$objImpGen1->codigoTOTALImp =  "ZZ";
										$objImpGen1->controlInterno = "";
										$objImpGen1->porcentajeTOTALImp = ($imp2[4]>0) ? number_format($imp2[4], 2,'.','') : "0.00";
										$objImpGen1->valorTOTALImp = number_format($imp2[2], 2,'.','');
										$objImpGen1->unidadMedida = ($imp2[4] > 0) ? "WSD" : "94";
										$objImpGen1->unidadMedidaTributo = ($imp2[4] > 0) ? "" : number_format($imp2[3], 2,'.','');
										$objImpGen1->valorTributoUnidad = ($imp2[4]>0) ? "0.00" : number_format($imp2[3], 2,'.','');

										array_push($Efactura->impuestosGenerales, $objImpGen1);
										$sumotr += $imp2[2];
									}
									$impTot1 = new ImpuestosTotales();
									$impTot1->codigoTOTALImp = "ZZ";
									$impTot1->montoTotal =  number_format($sumotr, 2,'.','');

									array_push($Efactura->impuestosTotales, $impTot1);
								}
							}

							$tot_rete = 0;
							$tot_retiv = 0;
							$tot_retic = 0;
							if($tot_retef > 0){

								$badd = " ((cant*precio_venta)-(cant*dscto_siniva_venta)) ";

								if($this->inserted[0][2] == 2){

									 
      $nm_select = "SELECT SUM(r.base), SUM(r.BT),r.porcentaje FROM (
									SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
									SUM((SELECT SUM($badd) FROM $db_name.factura_detalle_caja WHERE id_factura=$new_id AND grupo_art=gr.idgrupo)) as BT
									FROM $db_name.grupo gr JOIN $db_name.tipo_retenciones t 
									ON (t.id=gr.retegrupo_vta) 
									WHERE gr.idgrupo IN (SELECT grupo_art FROM $db_name.factura_detalle_caja WHERE id_factura=$new_id GROUP BY grupo_art) 
									GROUP BY gr.retegrupo_vta) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dgru2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dgru2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dgru2 = false;
          $this->dgru2_erro = $this->Db->ErrorMsg();
      } 
;


									if(!empty($this->dgru2 )){
										foreach($this->dgru2  as $retes){

											$ret      = $retes[2];
											$baseret  = $retes[0];
											$base_gru = $retes[1];


											$total_rete = ((int)($base_gru*$ret)) / 100; 
											$objImpGen1 = new FacturaImpuestos();
											$objImpGen1->baseImponibleTOTALImp = number_format($base_gru, 2,'.','');
											$objImpGen1->codigoTOTALImp = "06";
											$objImpGen1->controlInterno = "";
											$objImpGen1->porcentajeTOTALImp = number_format($ret, 2,'.','');
											$objImpGen1->valorTOTALImp = number_format($total_rete, 2,'.','');
											$objImpGen1->unidadMedida = "WSD";
											$objImpGen1->unidadMedidaTributo = "";
											$objImpGen1->valorTributoUnidad = "0.00";

											array_push($Efactura->impuestosGenerales, $objImpGen1);

											$tot_rete += $total_rete;

										}
										$impTot1 = new ImpuestosTotales();
										$impTot1->codigoTOTALImp = "06";
										$impTot1->montoTotal = number_format($tot_rete, 2,'.','');

										array_push($Efactura->impuestosTotales, $impTot1);
									}
								}else{

									$base_rete=round($baseimp2,2);  
									 
      $nm_select = "SELECT porcentaje FROM $db_name.tipo_retenciones WHERE id in (SELECT rete_fuente FROM 
              						$db_name.tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret = false;
          $this->dsret_erro = $this->Db->ErrorMsg();
      } 
;

									$tot_rete =((int)(($base_rete*($this->dsret[0][0]/100)) * 100)) /100; 

									$objImpGen1 = new FacturaImpuestos();
									$objImpGen1->baseImponibleTOTALImp = number_format($base_rete, 2,'.','');
									$objImpGen1->codigoTOTALImp = "06";
									$objImpGen1->controlInterno = "";
									$objImpGen1->porcentajeTOTALImp = (!empty($this->dsret )) ? number_format($this->dsret[0][0], 2,'.','') : "0.00";
									$objImpGen1->valorTOTALImp = number_format($tot_rete, 2,'.','');
									$objImpGen1->unidadMedida = "WSD";
									$objImpGen1->unidadMedidaTributo = "";
									$objImpGen1->valorTributoUnidad = "0.00";

									array_push($Efactura->impuestosGenerales, $objImpGen1);

									$impTot1 = new ImpuestosTotales();
									$impTot1->codigoTOTALImp = "06";
									$impTot1->montoTotal = number_format($tot_rete, 2,'.','');

									array_push($Efactura->impuestosTotales, $impTot1);
								}
							}

							if($tot_reteiv  > 0){

								 
      $nm_select = "SELECT porcentaje FROM $db_name.tabla_iva WHERE id in (SELECT iva_rete FROM $db_name.tipo_cuenta 
            					WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret1 = false;
          $this->dsret1_erro = $this->Db->ErrorMsg();
      } 
;

								$tot_retiv  =  ((int)(($sumiva*($this->dsret1[0][0]/100)) * 100)) / 100; 

								$objImpGen1 = new FacturaImpuestos();
								$objImpGen1->baseImponibleTOTALImp = number_format($sumiva, 2,'.','');
								$objImpGen1->codigoTOTALImp = "05";
								$objImpGen1->controlInterno = "";
								$objImpGen1->porcentajeTOTALImp = (!empty($this->dsret1 )) ? number_format($this->dsret1[0][0], 2,'.','') : "0.00";
								$objImpGen1->valorTOTALImp = number_format($tot_retiv, 2,'.','');
								$objImpGen1->unidadMedida = "WSD";
								$objImpGen1->unidadMedidaTributo = "";
								$objImpGen1->valorTributoUnidad = "0.00";

								array_push($Efactura->impuestosGenerales, $objImpGen1);

								$impTot1 = new ImpuestosTotales();
								$impTot1->codigoTOTALImp = "05";
								$impTot1->montoTotal = number_format($tot_retiv, 2,'.','');

								array_push($Efactura->impuestosTotales, $impTot1);
							} 

							if($tot_reteic > 0){
								$base_rete=round($baseimp2,2);  
								 
      $nm_select = "SELECT porcentaje FROM $db_name.tabla_otros_impuestos WHERE id IN (SELECT indu_come FROM 
            					$db_name.tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret2 = false;
          $this->dsret2_erro = $this->Db->ErrorMsg();
      } 
;

								$tot_retic =  ((int)(($base_rete*($this->dsret2[0][0]/100)) * 100)) / 100; 

								$objImpGen1 = new FacturaImpuestos();
								$objImpGen1->baseImponibleTOTALImp = number_format($base_rete, 2,'.','');
								$objImpGen1->codigoTOTALImp = "07";
								$objImpGen1->controlInterno = "";
								$objImpGen1->porcentajeTOTALImp = (!empty($this->dsret2 )) ? number_format($this->dsret2[0][0], 3,'.','') : "0.000";
								$objImpGen1->valorTOTALImp = number_format($tot_retic, 2,'.','');
								$objImpGen1->unidadMedida = "WSD";
								$objImpGen1->unidadMedidaTributo = "";
								$objImpGen1->valorTributoUnidad = "0.00";

								array_push($Efactura->impuestosGenerales, $objImpGen1);

								$impTot1 = new ImpuestosTotales();
								$impTot1->codigoTOTALImp = "07";
								$impTot1->montoTotal = number_format($tot_retic, 2,'.','');

								array_push($Efactura->impuestosTotales, $impTot1);
							}

							if(!empty($ctg_fec)){
								$DocRef1 = new DocumentoReferenciado();

								$DocRef1->codigoInterno = '1';
								$DocRef1->fecha = $ctg_fec;
								$DocRef1->numeroDocumento = $nfel_doc;
								$DocRef1->tipoDocumentoCodigo = "FTC";

								array_push($Efactura->documentosReferenciados,$DocRef1);
							}

							if(!empty($ncor)){
								 
      $nm_select = "select cufe_cude,tipocufe,date(fecha) FROM $db_name.factura_dian WHERE factura='$ncor' AND tipo=2 AND estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->docc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->docc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->docc = false;
          $this->docc_erro = $this->Db->ErrorMsg();
      } 
;
								$DocRef = new DocumentoReferenciado();

								$DocRef->codigoInterno = '5';           
								$DocRef->cufeDocReferenciado = (!empty($this->docc )) ? $this->docc[0][0] : '';
								$DocRef->fecha = (!empty($this->docc )) ? $this->docc[0][2] : '';
								$DocRef->numeroDocumento = $ncor;
								$DocRef->tipoCUFE = (!empty($this->docc )) ? $this->docc[0][1] : '';

								array_push($Efactura->documentosReferenciados,$DocRef);
							}

							$Efactura->consecutivoDocumento = ($manpreff != 1) ? strval($conse) : str_replace(' ', '', $cod);
							$Efactura->fechaEmision = $fecha_act;

							$Efactura->moneda = "COP";
							$Efactura->rangoNumeracion = $prefijo."-".$rangoo;
							$Efactura->tipoDocumento = (empty($ctg_fec)) ? "01" : "03";
							$Efactura->tipoOperacion =  "10";

							$Efactura->totalBaseImponible = number_format($baseimp, 2,'.','');
							$TBCI2 = $baseimp3 + $sumiva + $sumimp + $sumotr;

							if($Mgrts == 1){
								$IA = new strings();
								$IA->string[0] = strval(str_replace("\n", "<br> " ,$observ));
								$IA->string[1] = strval(str_replace("\n", "<br> " ,$obsft));
								$IA->string[2]='El total de la Factura corresponde a los items registrado sin considerar las muestras gratis';    
								$Efactura->informacionAdicional = $IA;

								$dectot = new CargosDescuentos;
								$dporxt = ($baseimp3 > 0) ? round(($ivagrts/$baseimp3)*100,2) : 100.00;

								$dectot->codigo = "00";
								$dectot->descripcion = "DESCUENTO POR IMPUESTO ASUMIDO";
								$dectot->indicador = "0";
								$dectot->monto = number_format($ivagrts, 2, '.', '');
								$dectot->montoBase=($baseimp3>0) ? number_format($baseimp3,2,'.','') : number_format($ivagrts,2,'.','');
								$dectot->porcentaje = number_format($dporxt, 2, '.', '');
								$dectot->secuencia = "1";  

								array_push($Efactura->cargosDescuentos, $dectot);
								$Efactura->totalDescuentos = number_format($ivagrts, 2, '.', '');
							}else{
								$IA = new strings();   
								$IA->string[0] = strval(str_replace("\n", "<br> " ,$observ));
								$IA->string[1] = strval(str_replace("\n", "<br> " ,$obsft));
								$Efactura->informacionAdicional = $IA;

								$Efactura->totalDescuentos = '0.00';  
							}

							if($otrdsto2 > 0){

								$dectot = new CargosDescuentos;
								$dporxt = ($baseimp3 > 0) ? round(($otrdsto2/$baseimp3)*100,2) : 100.00;

								$dectot->codigo = "00";
								$dectot->descripcion = "OTROS DESCUENTO";
								$dectot->indicador = "0";
								$dectot->monto = number_format($otrdsto2, 2, '.', '');
								$dectot->montoBase=($baseimp3>0) ? number_format($baseimp3,2,'.','') : number_format($otrdsto2,2,'.','');
								$dectot->porcentaje = number_format($dporxt, 2, '.', '');
								$dectot->secuencia = "1";  

								array_push($Efactura->cargosDescuentos, $dectot);
								$Efactura->totalDescuentos = number_format(($otrdsto2+$ivagrts), 2, '.', '');
							}

							$totmon = ($TBCI2-$ivagrts-$otrdsto2);
							$tot_fact -= ($ivagrts + $otrdsto2);
							$rdapl = round($totmon - $tot_fact,2);

							$Efactura->totalBrutoConImpuesto = number_format($TBCI2, 2,'.','');
							$Efactura->totalMonto = number_format(($totmon+($rdapl*-1)), 2,'.','');
							$Efactura->totalProductos = strval($auxcont);
							$Efactura->totalSinImpuestos = number_format($baseimp3, 2,'.','');

							$totreten = ($tot_reteic + $tot_reteiv + $tot_retef);
							$vlrtot   = ($totmon+($rdapl*-1)) - $totreten;
							$letras2 = $this->convertirNumeroLetra($vlrtot);

							if($rdapl != 0){
								$extt = new Extras();
								$extt->controlInterno1 = "Redondeo Aplicado";
								$extt->controlInterno2 = "";
								$extt->nombre = "1";
								$extt->pdf = "1";
								$extt->valor = number_format(($rdapl*-1), 2,'.',',');
								$extt->xml = "1";
								array_push($Efactura->extras, $extt);
								$Efactura->redondeoAplicado = number_format(($rdapl*-1), 2,'.','');
							}

							if($totreten > 0){
								$extt2 = new Extras();
								$extt2->controlInterno1 = "TOTAL Retenciones";
								$extt2->controlInterno2 = "";
								$extt2->nombre = "5170002";
								$extt2->pdf = "1";
								$extt2->valor = number_format($totreten, 2,'.',',');
								$extt2->xml = "0";
								array_push($Efactura->extras, $extt2);
							}

						}

						$cajapal = (!empty($this->ds_cajero[0][13])) ? $this->ds_cajero[0][13] : $user;


						if($medio_pago != null and $FEsave != 1){
							if(count($medio_pago) == 1){
								$medio = $medio_pago[0]["medio"];
								$operador = $medio_pago[0]["operador"];
								$baucher = (!empty($medio_pago[0]["baucher"])) ? $medio_pago[0]["baucher"] : "" ;
								 
      $nm_select = "SELECT tipo_medio FROM $db_name.medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
								$tipo_med_pag = (int)$this->ds_tipo[0][0];

								switch($tipo_med_pag){
									case 1:
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 						monto,operador_name) VALUES($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_cc);

										$pagos = new MediosDePago();
										$pagos->medioPago = "10";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "01";  

										$Efactura->mediosDePago[0] = $pagos;
										break;

									case 5:
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 						monto,operador_name) VALUES($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);


										 
      $nm_select = "SELECT valor_PD FROM $db_name.promociones WHERE estado=1 AND 
                						FIND_IN_SET($cc,sede) > 0 AND tip_promo=5 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
										if(!empty($this->fdz )){
											$aev = $this->fdz[0][0];
											$punDP = round($tot/$aev)*-1;

											 
      $nm_select = "SELECT SUM(puntos), max(vence) FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id AND 
                  							CURDATE() <= vence AND fta != $new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dpts = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dpts[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dpts = false;
          $this->dpts_erro = $this->Db->ErrorMsg();
      } 
;
											$auxpts = (!empty($this->dpts )) ? $this->dpts[0][0] + $punDP : 0;
											$f_ven  = (!empty($this->dpts )) ? $this->dpts[0][1] : $fecha_act;

											
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and fta != $new_id"; 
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
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) 			 											VALUES($cliente_id,0,'$f_ven',$auxpts)"; 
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
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos)  											VALUES($cliente_id,0,'$fecha_act',$punDP)"; 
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

										$pagos = new MediosDePago();
										$pagos->medioPago = "10";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "01";  

										$Efactura->mediosDePago[0] = $pagos;
										break;

									case 6:					
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                							monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$tot,'TRANSFERENCIA','$baucher')"; 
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

										 
      $nm_select = "SELECT id, (select nombre from $db_name.tipos_movimiento where id_mov=$tipo_venta) 
										FROM $db_name.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
										from $db_name.entidad_banco where id = (select banco FROM $db_name.cuentas_bancarias WHERE id_cuenta = $baucher))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->banco_id = false;
          $this->banco_id_erro = $this->Db->ErrorMsg();
      } 
;
										$id_banco  = (!empty($this->banco_id )) ? $this->banco_id[0][0] : 0;
										$nommov = (!empty($this->banco_id )) ? $this->banco_id[0][1] : '';
										$texto ="TRANSFERENCIA - $cod";

										
     $nm_select = "INSERT INTO $db_name.movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, usuario, 										tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 										('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$tot,'$texto',$baucher,$new_id,'$cod',$sub_cc)"; 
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

										$this->act_saldo_cuenta_bancaria($db_name,$baucher,$tot);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$pagos = new MediosDePago();
										$pagos->medioPago = "31";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "08";  

										$Efactura->mediosDePago[0] = $pagos;
										break;
									case 2:
										 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
										$nombre_oper=(!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
										$arr_tarj=$this->comision_tarjetas($tot,$tot_iva,$operador,$db_name);
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago (id_factura,medio_pago, medio_pago_operador 										,monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES  										($new_id,$medio,$operador,$tot,'$nombre_oper','$baucher',$arr_tarj[0],$arr_tarj[1],$arr_tarj[2], 										$arr_tarj[3])"; 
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
										$this->guardar_movimiento_banco($tot,$tipo_venta,$operador,$cod,$new_id,$cliente_id,      
																 $arr_tarj[0],$arr_tarj[1],$arr_tarj[2],$arr_tarj[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$pagos = new MediosDePago();
										$pagos->medioPago = "48";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "02";  

										$Efactura->mediosDePago[0] = $pagos;
										break;
									case 4:
										 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=4"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
										$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
										$arr_tarjcre=$this->comision_tarjetas($tot,$tot_iva,$operador,$db_name);
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago (id_factura,medio_pago, medio_pago_operador, 										monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) 										VALUES($new_id,$medio,$operador,$tot,'$nombre_oper','$baucher', $arr_tarjcre[0], 										$arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3])"; 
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
										$this->guardar_movimiento_banco($tot,$tipo_venta, $operador, $cod, $new_id, $cliente_id, 
															$arr_tarjcre[0],$arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$pagos = new MediosDePago();
										$pagos->medioPago = "49";
										$pagos->metodoDePago = "1";
										$pagos->numeroDeReferencia = "03";  

										$Efactura->mediosDePago[0] = $pagos;
										break;
									case 7:
										if(isset($data["anticipos"])){
											$lista_anticipos = $data["anticipos"]["anticipos"];
											$tot_anticipo = 0;
											foreach($lista_anticipos as $antic){
												$tot_antic = (isset($antic["asignado"])) ? (int)$antic["asignado"] : 0;
												if($tot_antic > 0){
													$id_mov_cliente = $antic["id_mov"];
													$valor_anticipo = $antic["saldo"];
													$vr_anti_cruce = $antic["asignado"];
													$idmov_ban_caja = $antic["mov_ban_caj"];
													$aser = $antic["serial"];
													$tipo_fuen = $antic["tipo_fuente"];
													$nuevo_saldo = ($valor_anticipo - $vr_anti_cruce);

													
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                       								monto,operador_name) VALUES ($new_id,$medio,$idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

													
     $nm_select = "INSERT INTO $db_name.cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce, 													idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce, 													$idmov_ban_caja,$new_id)"; 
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

													
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                        								id_movcliente=$id_mov_cliente"; 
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

													$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
													if($tipo_venta == 6){
														
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$vr_anti_cruce                         								WHERE id_t=$new_id"; 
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

													$tot_anticipo += $vr_anti_cruce;  
												}
											}

											$extt2 = new Extras();
											$extt2->controlInterno1 = "Anticipo Utilizado";
											$extt2->controlInterno2 = "";
											$extt2->nombre = "2";
											$extt2->pdf = "1";
											$extt2->valor = number_format($tot_anticipo, 2,'.',',');
											$extt2->xml = "0";
											array_push($Efactura->extras, $extt2);

											$vlrtot -= $tot_anticipo;

											if($tipo_venta != 6){
												$pagos = new MediosDePago();
												$pagos->medioPago = "1";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "05";  
												array_push($Efactura->mediosDePago, $pagos);
											}
										}
										break;
									case 8:
										if(isset($data["notas_credito"])){
											$lista_notas = $data["notas_credito"]["notas"];
											$tot_notas = 0;
											foreach($lista_notas as $nota){
												$tot_nota = (isset($nota["asignado"])) ? (int)$nota["asignado"] : 0;
												if($tot_nota > 0){
													$idnota = $nota["id_mov"];
													$sernota = $nota["serial"];
													$salnota = $nota["saldo"];
													$new_saldo = ((int)$nota["saldo"] - $tot_nota);

													
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                       								monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,'$sernota')"; 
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

													
     $nm_select = "UPDATE $db_name.notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                        								serial='$sernota' and saldo=$salnota"; 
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

													 
      $nm_select = "SELECT mov_cli FROM $db_name.notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsnot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnot = false;
          $this->dsnot_erro = $this->Db->ErrorMsg();
      } 
;
													if(!empty($this->dsnot )){

														
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$new_saldo                          								WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

														$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$tot_nota                           									WHERE id_t = $new_id"; 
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
													$tot_notas += $tot_nota;                      
												}
											}

											$extt2 = new Extras();
											$extt2->controlInterno1 = "Nota Utilizada";
											$extt2->controlInterno2 = "";
											$extt2->nombre = "3";
											$extt2->pdf = "1";
											$extt2->valor = number_format($tot_notas, 2,'.',',');
											$extt2->xml = "0";
											array_push($Efactura->extras, $extt2);

											$vlrtot -= $tot_notas;

											$pagos = new MediosDePago();
											$pagos->medioPago = "1";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "05";  

											$Efactura->mediosDePago[0] = $pagos;
										}
										break;
									default:
										if($tipo_venta != 6){
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   							monto,operador_name) VALUES ($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$pagos = new MediosDePago();
											$pagos->medioPago = "1";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "07";  

											$Efactura->mediosDePago[0] = $pagos;
										}
										break;
								}
							}else{
								$auxpago = 0;
								foreach($medio_pago as $MP){
									$monto = $MP["monto"];
									$medio = $MP["medio"];
									$operador = $MP["operador"];
									$baucher = (!empty($MP["baucher"])) ? $MP["baucher"] : "" ;
									 
      $nm_select = "SELECT tipo_medio FROM $db_name.medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
									$tipo_med_pag  = (int)$this->ds_tipo[0][0];
									switch($tipo_med_pag){
										case 1:
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   							monto,operador_name) VALUES ($new_id,$medio,$operador,($monto-$tot_cambio),'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,($monto-$tot_cambio),$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$pagos = new MediosDePago();
											$pagos->medioPago = "10";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "01";  
											array_push($Efactura->mediosDePago, $pagos);

											break;
										case 5:
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   							monto,operador_name) VALUES($new_id,$medio,$operador,$monto,'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											 
      $nm_select = "SELECT valor_PD FROM $db_name.promociones WHERE estado=1 AND 
                  							FIND_IN_SET($cc,sede) > 0 AND tip_promo=5 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
											if(!empty($this->fdz )){
												$aev = $this->fdz[0][0];
												$punDP = round($monto/$aev)*-1;

												 
      $nm_select = "SELECT SUM(puntos), max(vence) FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and 
                    							CURDATE() <= vence and fta != $new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dpts = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dpts[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dpts = false;
          $this->dpts_erro = $this->Db->ErrorMsg();
      } 
;
												$auxpts = (!empty($this->dpts )) ? $this->dpts[0][0] + $punDP : 0;
												$f_ven  = (!empty($this->dpts )) ? $this->dpts[0][1] : $fecha_act;

												
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and fta != $new_id"; 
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
												
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) 					 												VALUES($cliente_id,0,'$f_ven',$auxpts)"; 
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
												
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos)  												VALUES($cliente_id,0,'$fecha_act',$punDP)"; 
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

											$pagos = new MediosDePago();
											$pagos->medioPago = "10";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "01";  

											$Efactura->mediosDePago[0] = $pagos;
											break;

										case 6:					
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 							monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$monto,'TRANSFERENCIA','$baucher')"; 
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

											 
      $nm_select = "SELECT id, (SELECT nombre FROM $db_name.tipos_movimiento WHERE id_mov=$tipo_venta) 
											FROM $db_name.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
											from $db_name.entidad_banco WHERE id = (SELECT banco FROM $db_name.cuentas_bancarias WHERE id_cuenta = $baucher))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->banco_id = false;
          $this->banco_id_erro = $this->Db->ErrorMsg();
      } 
;
											$id_banco  = (!empty($this->banco_id )) ? $this->banco_id[0][0] : 0;
											$nommov = (!empty($this->banco_id )) ? $this->banco_id[0][1] : '';
											$texto ="TRANSFERENCIA - $cod";

											
     $nm_select = "INSERT INTO $db_name.movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, 											usuario, tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 											('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$monto,'$texto',$baucher,$new_id, 											'$cod',$sub_cc)"; 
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

											$this->act_saldo_cuenta_bancaria($db_name,$baucher,$monto);
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$pagos = new MediosDePago();
											$pagos->medioPago = "31";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "08";  

											$Efactura->mediosDePago[0] = $pagos;
											break;
										case 2:
											 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
											$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
											$arr_tarj2=$this->comision_tarjetas($monto,-1,$operador,$db_name);  
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura, medio_pago,medio_pago_operador, 											monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES 											($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj2[0],$arr_tarj2[1], 											$arr_tarj2[2],$arr_tarj2[3])"; 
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
											$this->guardar_movimiento_banco($monto,$tipo_venta,$operador,$cod,$new_id,$cliente_id,$arr_tarj2[0],
																	 $arr_tarj2[1],$arr_tarj2[2],$arr_tarj2[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);  
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$pagos = new MediosDePago();
											$pagos->medioPago = "48";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "02";  
											array_push($Efactura->mediosDePago, $pagos);

											break;
										case 4:
											 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=4"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
											$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
											$arr_tarj4=$this->comision_tarjetas($monto,-1,$operador,$db_name);  
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago, medio_pago_operador, 											monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES 											($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj4[0],$arr_tarj4[1], 											$arr_tarj4[2],$arr_tarj4[3])"; 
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
											$this->guardar_movimiento_banco($monto,$tipo_venta, $operador, $cod, $new_id, $cliente_id,
																	 $arr_tarj4[0],$arr_tarj4[1],$arr_tarj4[2],$arr_tarj4[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);  
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$pagos = new MediosDePago();
											$pagos->medioPago = "49";
											$pagos->metodoDePago = "1";
											$pagos->numeroDeReferencia = "03";  
											array_push($Efactura->mediosDePago, $pagos);

											break;
										case 7:
											if(isset($data["anticipos"])){
												$lista_anticipos = $data["anticipos"]["anticipos"];
												$tot_anticipo = 0;
												foreach($lista_anticipos as $antic){
													$tot_antic = (isset($antic["asignado"])) ? (int)$antic["asignado"] : 0;
													if($tot_antic > 0){
														$id_mov_cliente = $antic["id_mov"];
														$valor_anticipo = $antic["saldo"];
														$vr_anti_cruce = $antic["asignado"];
														$idmov_ban_caja = $antic["mov_ban_caj"];
														$aser = $antic["serial"];
														$tipo_fuen = $antic["tipo_fuente"];
														$nuevo_saldo = ($valor_anticipo - $vr_anti_cruce);

														
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago, 														medio_pago_operador,monto,operador_name) VALUES ($new_id,$medio, 														$idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

														
     $nm_select = "INSERT INTO $db_name.cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce, 														idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce, 														$idmov_ban_caja,$new_id)"; 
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

														
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                          								id_movcliente=$id_mov_cliente"; 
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

														$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$vr_anti_cruce                           									WHERE id_t=$new_id"; 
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

														$tot_anticipo += $vr_anti_cruce;
													}
												}

												$extt2 = new Extras();
												$extt2->controlInterno1 = "Anticipo Utilizado";
												$extt2->controlInterno2 = "";
												$extt2->nombre = "2";
												$extt2->pdf = "1";
												$extt2->valor = number_format($tot_anticipo, 2,'.',',');
												$extt2->xml = "0";
												array_push($Efactura->extras, $extt2);

												$vlrtot -= $tot_anticipo;
												$auxpago = 1;
											}
											break;
										case 8:
											if(isset($data["notas_credito"])){
												$lista_notas = $data["notas_credito"]["notas"];
												$tot_notas=0;
												foreach($lista_notas as $nota){
													$tot_nota = (isset($nota["asignado"])) ? (int)$nota["asignado"] : 0;
													if($tot_nota > 0){
														$idnota = $nota["id_mov"];
														$sernota = $nota["serial"];
														$salnota = $nota["saldo"];
														$new_saldo = ((int)$nota["saldo"] - $tot_nota);

														
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,                           medio_pago_operador,monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,                         '$sernota')"; 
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

														
     $nm_select = "UPDATE $db_name.notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                          serial='$sernota' and saldo=$salnota"; 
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

														 
      $nm_select = "SELECT mov_cli FROM $db_name.notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsnot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnot = false;
          $this->dsnot_erro = $this->Db->ErrorMsg();
      } 
;
														if(!empty($this->dsnot )){

															
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$new_saldo                            WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

															$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
															if($tipo_venta == 6){
																
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$tot_nota                             WHERE id_t = $new_id"; 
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
														$tot_notas += $tot_nota;                      
													}
												}

												$extt2 = new Extras();
												$extt2->controlInterno1 = "Nota Utilizada";
												$extt2->controlInterno2 = "";
												$extt2->nombre = "3";
												$extt2->pdf = "1";
												$extt2->valor = number_format($tot_notas, 2,'.',',');
												$extt2->xml = "0";
												array_push($Efactura->extras, $extt2);

												$vlrtot -= $tot_notas;
												$auxpago = 1;
											}
											break;
										default:
											if($tipo_venta != 6){
												
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                     monto,operador_name) VALUES($new_id,$medio,$operador,$monto-$tot_cambio,'EFECTIVO')"; 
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
												$this->guardar_movimiento_caja($new_id,$monto-$tot_cambio,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c); 

												$pagos = new MediosDePago();
												$pagos->medioPago = "1";
												$pagos->metodoDePago = "1";
												$pagos->numeroDeReferencia = "07";  
												array_push($Efactura->mediosDePago, $pagos);
											}
											break;
									}
								}
								if($tipo_venta != 6 and $auxpago == 1){
									$pagos = new MediosDePago();
									$pagos->medioPago = "1";
									$pagos->metodoDePago = "1";
									$pagos->numeroDeReferencia = "05";  
									array_push($Efactura->mediosDePago, $pagos);
								}
							}
						}

						$extt2 = new Extras();
						$extt2->controlInterno1 = "TOTAL a Pagar";
						$extt2->controlInterno2 = "";
						$extt2->nombre = "5170003";
						$extt2->pdf = "1";
						$extt2->valor = number_format($vlrtot, 2,'.',',');
						$extt2->xml = "0";
						array_push($Efactura->extras, $extt2);

						 
      $nm_select = "SELECT saldo_credito FROM $db_name.factura_caja WHERE id_t=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cred = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cred[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cred = false;
          $this->ds_cred_erro = $this->Db->ErrorMsg();
      } 
;
						$sal_cr = (!empty($this->ds_cred )) ? $this->ds_cred[0][0] : 0;

						if($FEsave != 1){
							$this->actualizar_factura($new_id,$otrdsto2,$db_name,$emp,$usr_matriz);
							$this->guardar_movimiento_cliente($fecha_ven,$cliente_id,$tipo_venta,$new_id,$tot,$fecha_act,$db_name);
							
     $nm_select = "UPDATE $db_name.solicitud_cupo_cliente SET adicion=0 where cliente=$cliente_id and adicion>0 and            estado=2 and date(fecha_soli)=CURDATE()"; 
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

							if($tipo_venta == 5){
								$formulario_venta = $this->detalles_formulario($db_name, 16);
								$tipo_formulario=16;
							}else{
								$extt = new Extras();
								$extt->controlInterno1 = "Saldo Factura";
								$extt->controlInterno2 = "";
								$extt->nombre = "4";
								$extt->pdf = "1";
								$extt->valor = number_format($sal_cr, 2,'.',',');
								$extt->xml = "0";
								array_push($Efactura->extras, $extt);

								$pagos = new MediosDePago();
								$pagos->medioPago = "ZZZ";
								$pagos->metodoDePago = "2";
								$pagos->numeroDeReferencia = "04";  
								$pagos->fechaDeVencimiento = "$fecha_ven";
								array_push($Efactura->mediosDePago, $pagos);

								$formulario_venta = $this->detalles_formulario($db_name, 2);
								$tipo_formulario=2;
							}

							if(!empty($cliente_cuenta) && $formulario_venta["existe"] == true ){
								$this->asientos_contables($new_id,$formulario_venta["fuente"],$tipo_formulario,$fecha_act,$db_name,$emp);
							}

							if($reserva == 0  and $tipventa != 1){
								$this->afectar_inventario($lista_articulos,$new_id,$cod,$data["tipo_venta"],$fecha_act,$db_name,$user,$emp,$cc,$sub_cc);
							}else{
								 
      $nm_select = "SELECT tipo_reserva from $db_name.reserva_producto WHERE cod='$codrsv'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tiporsv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tiporsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tiporsv = false;
          $this->tiporsv_erro = $this->Db->ErrorMsg();
      } 
;
								$rsvaut = (!empty($this->tiporsv )) ? $this->tiporsv[0][0] : 0;
								if($rsvaut ==2  and $tipventa != 1){
									$this->afectar_inventario($lista_articulos,$new_id,$cod,$data["tipo_venta"],$fecha_act,$db_name,$user,$emp,$cc,$sub_cc);
									$reserva = 0;
								}
								$reserva = ($reserva == 2) ? 0 : $reserva;
							}

							$this->sc_temp_cotiza_hotel='';

							if(in_array("Z",$func_ptv)){
								$today = date("Y-m-d H:i:s");
								$param_solicitud = [
									"fecha_hora" => "'$fecha_act'",
									"id_cajero" => $id_ptv_cajero,
									"documento" => $new_id,
									"estado" => 1,
									"observacion" => "'Solicitud automatica para serializar la factura $cod'",
									"subcentro" => $sub_cc,
									"id_ptv" => $id_ptv
								];
								$this->generar_solicitud_seriales($param_solicitud,$lista_articulos,$db_name);
							}

							 
      $nm_select = "SELECT id FROM $db_name.config_sms 
          WHERE FIND_IN_SET($cc,ccosto) > 0 AND tipo_vta in (0,$tipo_venta) AND FIND_IN_SET($tipcl,tipo_cli) > 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipxn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tipxn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipxn = false;
          $this->tipxn_erro = $this->Db->ErrorMsg();
      } 
;

							if((!empty($this->tipxn )) and strlen($tlf)==10){
								 
      $nm_select = "SELECT nomcomercial FROM $db_name.empresa_matriz WHERE 1 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tipx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipx = false;
          $this->tipx_erro = $this->Db->ErrorMsg();
      } 
;
								$rsvaut = (!empty($this->tipx )) ? $this->tipx[0][0] : '';
								$cctl =''; $ccnm='';
								 
      $nm_select = "SELECT razonsocial, telempresa FROM $db_name.centrocostos WHERE codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cc_inf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->cc_inf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cc_inf = false;
          $this->cc_inf_erro = $this->Db->ErrorMsg();
      } 
;
								if(!empty($this->cc_inf )){
									if(!empty($this->cc_inf[0][1])){
										$ccnm = ", en ".$this->cc_inf[0][0]; 
									}
									if(!empty($this->cc_inf[0][0])){
										$cctl = ". Inquietudes Tel: ".$this->cc_inf[0][1];       
									}
								}
								if($aplp){
									 
      $nm_select = "SELECT SUM(puntos) FROM $db_name.puntos_fidelizacion WHERE cliente=$cliente_id 
              AND CURDATE() <= vence"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ptscli = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ptscli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ptscli = false;
          $this->ptscli_erro = $this->Db->ErrorMsg();
      } 
;
									if(!empty($this->ptscli )) {
										$cctl = ". Puntos de Fidelizacion: ".$this->ptscli[0][0].$cctl;
									}   
								}
								$ccmsg = "$rsvaut. Le informa compra $ccnm por valor de $ $tot, Factura #: $cod, Fec: $fecha_act $cctl";
								$this->sms_envio($tlf,$ccmsg,$new_id,$tipo_formulario);
							}

						}else{
							$extt = new Extras();
							$extt->controlInterno1 = "Saldo Factura";
							$extt->controlInterno2 = "";
							$extt->nombre = "4";
							$extt->pdf = "1";
							$extt->valor = number_format($sal_cr, 2,'.',',');
							$extt->xml = "1";
							array_push($Efactura->extras, $extt);

							$fecv = date('Y-m-d', strtotime($fecha_ven));
							$pagos = new MediosDePago();
							$pagos->medioPago = "ZZZ";
							$pagos->metodoDePago = "2";
							$pagos->numeroDeReferencia = "04";  
							$pagos->fechaDeVencimiento = strval($fecv);
							array_push($Efactura->mediosDePago, $pagos);
						}

						if($FEH){
							$j = 1;
							$i = 103;
							while ($i == 103) {
								$paramss = array(
									'tokenEmpresa' => $TokenEnterprise,
									'tokenPassword' => $TokenAutorizacion,
									'factura' => $Efactura,
									'adjuntos' => "0"
								);
								$resultadoss = $WebService->enviar($WSDL,$options,$paramss);
								$i = $resultadoss["codigo"];

								if($j == 3 and $i == 103){
									$i = 200;
								}
								$j += 1;
							}
						}else{
							$resultadoss = NULL;
						}

						 
      $nm_select = "SELECT COUNT(id_factura) FROM $db_name.factura_detalle_caja WHERE id_factura=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rows = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_rows[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rows = false;
          $this->ds_rows_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty($this->ds_rows )){
							if($this->ds_rows[0][0] == $num_reg){
								$complete = true;
							}else{
								$complete = false;
							}
						}else{
							$complete = false;
						}

					}else{
						$inserte = false;
					}

					$mensajj = '';
					if($FEH){
						$tpfv = (empty($ctg_fec)) ? 1 : 4;
						$coddian = $resultadoss["codigo"];
						$resultadoss["xml"] = "";
						$tcude = json_encode($resultadoss,JSON_UNESCAPED_UNICODE); $tcude = str_replace("'","",$tcude);
						if(!empty($resultadoss) and ($coddian == 200 or $coddian == 201)){

							$cufee = $resultadoss["cufe"]; 
							$qrr   = $resultadoss["qr"]; 
							$hashh = $resultadoss["hash"];
							$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE); $xmll = str_replace("'","",$xmll);

							if(!empty($nfel_doc)){
								
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo in (1,4) AND estado=3 AND factura = '$cod' "; 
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
							
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,cufe_cude,hash,qr,estado,fta,datos,client)            VALUES ($tpfv,'$cod','$coddian','$cufee','$hashh','$qrr',2,$new_id,'$xmll',$cliente_id)"; 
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

							$resultadoss = '';

						}elseif(!empty($resultadoss)){

							$paramss = array(
								'tokenEmpresa' => $TokenEnterprise,
								'tokenPassword' => $TokenAutorizacion,
								'documento' => $cod
							);
							$rsult = $WebService->getEstadoDocumento($WSDL,$options,$paramss);

							if($rsult["codigo"] != '200'){

								$msgg='';
								if(!empty($resultadoss['mensajesValidacion']) or !empty($resultadoss['reglasValidacionDIAN'])){
									if(is_array($resultadoss['mensajesValidacion']->string)){
										foreach($resultadoss['mensajesValidacion']->string as $value){$msgg .=$value.PHP_EOL;}
									}else{  
										$msgg .= ($msgg=='') ? $resultadoss['mensajesValidacion']->string  : $msgg;
									}

									if(is_array($resultadoss['reglasValidacionDIAN']->string)){
										foreach($resultadoss['reglasValidacionDIAN']->string as $value){$msgg.=$value.PHP_EOL;}
									}else{  
										$msgg .= ($msgg=='') ? $resultadoss['reglasValidacionDIAN']->string  : $msgg;
									}
								}else{
									$msgg = $resultadoss['mensaje'];
								}

								$coig = (!empty($coddian)) ? $coddian : '500';
								$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);
								$msgg = str_replace("'","",$msgg);

								if(!empty($nfel_doc)){
									
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo in (1,4) AND estado=3 AND factura='$cod'"; 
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
								
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client)              VALUES ($tpfv,'$cod','$coig','$tcude','$xmll','$msgg',1,$new_id,$cliente_id)"; 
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

								$inserte = false;

								$tipp = ($tipo_venta == 5) ? 16 : 2;

							}else{
								$cufee = $rsult["cufe"]; 
								$qrr   = $rsult["cadenaCodigoQR"]; 
								$estd   = ($rsult["esValidoDIAN"] == false) ? 1 : 2; 
								$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);       

								if(!empty($nfel_doc)){
									
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo IN (1,4) AND estado=3 AND factura='$cod'"; 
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
								
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,cufe_cude,tipocufe,qr,datos,estado,fta,client)              VALUES ($tpfv,'$cod','200','$cufee','$tcude','$qrr','$xmll',$estd,$new_id,$cliente_id)"; 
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

								$resultadoss = '';

							}

						}else{

							$paramss = array(
								'tokenEmpresa' => $TokenEnterprise,
								'tokenPassword' => $TokenAutorizacion,
								'documento' => $cod
							);
							$rsult = $WebService->getEstadoDocumento($WSDL,$options,$paramss);

							if($rsult["codigo"] != '200'){

								$inserte = false;

								$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);
								
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,datos,mensaje,estado,fta,client)              VALUES ($tpfv,'$cod','500','$xmll','Error Interno En Web Service',1,$new_id,$cliente_id)"; 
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

								$tipp = ($tipo_venta == 5) ? 16 : 2;

							}else{
								$cufee = $rsult["cufe"]; 
								$qrr   = $rsult["cadenaCodigoQR"]; 
								$estd   = ($rsult["esValidoDIAN"] == false) ? 1 : 2; 
								$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);  

								if(!empty($nfel_doc)){
									
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo IN (1,4) AND estado=3 AND factura='$cod'"; 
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
								
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,cufe_cude,qr,datos,estado,fta,client)              VALUES ($tpfv,'$cod','200','$cufee','$qrr','$xmll',$estd,$new_id,$cliente_id)"; 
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

								$resultadoss = '';
							} 
						}
					}else{
						$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);  
						
     $nm_select = "UPDATE $db_name.datos_factura SET dian='$xmll' WHERE factura='$cod'"; 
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
					
					if($tipventa == 1 and $FEsave != 1){
						
     $nm_select = "UPDATE $db_name.remisiones SET estado=2,coti_para_fact=2,factura=$new_id WHERE estado!=2  						AND (SELECT SUM(d.facturar) FROM $db_name.remisiones_detalle d WHERE d.id_cotizacion=id_t)=0"; 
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

					if(isset($this->ds_cajero[0][5]) and ($tipo_venta == 5)){
						if($this->ds_cajero[0][5] == 2){
							$params = [
								"id_fact" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss,
								"FEL" => $FEH 
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $nit_digito;
							$data["cc_nombre"] = $cc_nombre;
							$data["cc_direccion"] = $cc_direccion;
							$data["cc_tel"] = $cc_tel;
							$data["cc_correo"] = $cc_correo;
							$data["cc_municipio"] = $cc_mun;
							$data["cc_departamento"] = $cc_dep;
							$data["caja"] = $pvt_caja;
							$data["cajero"] = $pvt_cajero;
							$data["fecha_actual"] = $fecha_act;
							$data["codigo_fac"] = $cod;
							$data["cc_matriz"] = $cc_matriz;
							$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
							$data["saldo"] = 0;

							 
      $nm_select = "SELECT nit_oculto, razon_oculto FROM $db_name.centrocostos as CC WHERE codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->evado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->evado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->evado = false;
          $this->evado_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->evado )){
								if(!empty($this->evado[0][1])){
									$data["r_social"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}



							$params = [
								"id_cot" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete,  
								"factura" => $factura, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
						}
					}

					if(isset($this->ds_cajero[0][12]) and ($tipo_venta == 6)){
						if($this->ds_cajero[0][12] == 2){
							$params = [
								"id_fact" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss,
								"FEL" => $FEH 
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $nit_digito;
							$data["cc_nombre"] = $cc_nombre;
							$data["cc_direccion"] = $cc_direccion;
							$data["cc_tel"] = $cc_tel;
							$data["cc_correo"] = $cc_correo;
							$data["cc_municipio"] = $cc_mun;
							$data["cc_departamento"] = $cc_dep;
							$data["caja"] = $pvt_caja;
							$data["cajero"] = $pvt_cajero;
							$data["fecha_actual"] = $fecha_act;
							$data["codigo_fac"] = $cod;
							$data["cc_matriz"] = $cc_matriz;
							$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
							$data["saldo"] = $saldo_f;

							 
      $nm_select = "SELECT nit_oculto, razon_oculto FROM $db_name.centrocostos as CC WHERE codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->evado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->evado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->evado = false;
          $this->evado_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->evado )){
								if(!empty($this->evado[0][1])){
									$data["r_social"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}


							$params = [
								"id_cot" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"factura" => $factura, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
						}
					}
					if($FEsave == 1){
						
     $nm_select = "UPDATE $db_name.factura_caja SET estado=2 WHERE id_t=$new_id"; 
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
					$params = ["inserted" => false, "mensaje" => $mensajj];
				}

			break;
			case "pagar2":

				$observ =  '';
				$climod =  '';
				$fecha_doc = '';
				$nfel_doc =  '';
				$ncor =  '';
				$ctg_fec  = '';
				$subgts =  0;
				$datos_grup = (isset($data["grupos"])) ? $data["grupos"] : '';  
			
				
			
				$proyecto_paga = (isset($data["sucursal"])) ? $data["sucursal"] : 0;
				$tipventa = (isset($data["sucursal"])) ? 1 : 0; 

				$mensajj = '';
				$tot_sub = $data["subtotal"];
				$tot_retef = $data["tot_retef"];
				$tot_reteiv = $data["tot_reteiv"];
				$tot_reteic = $data["tot_reteic"];
				$tot_adm = $data["tot_adm"];
				$tot_imp = $data["tot_imp"];
				$tot_uti = $data["tot_uti"];
				$tot_aju = $data["ajust"];
				$tot_iva_aiu = $data["tot_iva_aiu"];
				$cedula = $data["cedula"];
				$cliente_id = $data["id_cliente"];

				$tipo_venta = (isset($data["tipo_venta"])) ? (int)$data["tipo_venta"] : 5 ;
				$tipo_venta_mov = (isset($data["tipo_venta_mov"])) ? $data["tipo_venta_mov"] : 1 ; 
				$cliente_tipo = $data["tipo_cliente"];

				$Efactura = [];
				$Efactura["env"] = $ambiente2;
				$Efactura["dataico_account_id"] = $tokk; 
				 
      $nm_select = "SELECT identificacion,plazo,dscto_pago,razon_social,id_mandante,if(new_dsctopp='','0',new_dsctopp),
    tipo FROM $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cedula = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cedula[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cedula = false;
          $this->ds_cedula_erro = $this->Db->ErrorMsg();
      } 
;
				if( !empty($this->ds_cedula )){
					$cedula = $this->ds_cedula[0][0];
					$data["cedula"] = $this->ds_cedula[0][3];
				}
				$dscto_pp = (isset($this->ds_cedula[0][2])) ? $this->ds_cedula[0][2] : 0 ;
				$plazo_cliente = (isset($this->ds_cedula[0][1]) and $tipo_venta == 6) ? $this->ds_cedula[0][1] : 0 ;
				$dsct_pp1 = (isset($this->ds_cedula[0][5])) ? $this->ds_cedula[0][5] : 0 ;
				$tipcl = (isset($this->ds_cedula[0][6])) ? $this->ds_cedula[0][6] : 0 ;

				 
      $nm_select = "SELECT GROUP_CONCAT(num_dias,'d',porcentaje,'p' ORDER BY num_dias SEPARATOR ',') 
    FROM $db_name.descuentos_pp WHERE id in ($dsct_pp1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dstp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstp = false;
          $this->dstp_erro = $this->Db->ErrorMsg();
      } 
;
				$dsct_pp = $this->dstp[0][0];

				$medio_pago = (isset($data["detalles_pago"])) ? $data["detalles_pago"] : [] ;
				$tot_cant = $data["cant"];
				$tot_iva = $data["iva"];
				$tot_ipo = $data["tot_impo"];
				$tot_ipo2 = $data["tot_impo2"];
				$tot_desc = $data["descuento"];
				$otrdsto2 = $data["otrdsto2"];

				$tot = $data["total"];
				$tot_pagado = $data["tot_pagado"];
				$tot_cambio = (isset($data["cambio"])) ? $data["cambio"] : 0 ;
				$letras = $this->convertirNumeroLetra($tot);
				$saldo_f = $tot-$tot_pagado;

			switch($tipo_venta){
					case 5:
						if(count($medio_pago) > 1){
							$data["medio_pago_name"] = "MIXTO";
							$m_p = 5;
						}else{
							$m_p = $medio_pago[0]["medio"];
							if($m_p != 4 and $m_p != 2){
								 
      $nm_select = "SELECT nombre FROM $db_name.medios_pago WHERE id_medio=$m_p"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_mediop = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_mediop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_mediop = false;
          $this->ds_mediop_erro = $this->Db->ErrorMsg();
      } 
;
								$data["medio_pago_name"] = $this->ds_mediop[0][0]; 
							}else{
								$oper = $medio_pago[0]["operador"];
								 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$oper and tipo=$m_p"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oper = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oper[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oper = false;
          $this->ds_oper_erro = $this->Db->ErrorMsg();
      } 
;
								$data["medio_pago_name"] = (!empty($this->ds_oper )) ? $this->ds_oper[0][0] : "N/A" ;
							}
						}
						break;
					case 6:
						$data["medio_pago_name"] = "CRÉDITO";
						$m_p = 3;
						break;
				}

				$fecha_act = ($fecha_doc != '') ? $fecha_doc.' '.date("H:i:s") : date("Y-m-d H:i:s");

				$lista_articulos = $data["items"];

				 
      $nm_select = "SELECT centrocostos, razonsocial, direccion, telempresa, correo, 
    (SELECT nombremunicipio FROM $db_name.municipio WHERE idmunicipios = CC.municipio) as municipio, 
    (SELECT nombre FROM $db_name.departamento WHERE iddepartamento = CC.departamento) as departamento 
    FROM $db_name.centrocostos as CC where codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

				 
      $nm_select = "SELECT M.razonsocial,(SELECT R.descripcion FROM $db_name.regimen as R WHERE R.id = M.regimen), 
    (SELECT C.descripcion FROM $db_name.clase_contribuyente as C WHERE C.id=M.clase_contribuyente),correo,telempresa
    FROM $db_name.empresa_matriz as M"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->info_matriz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->info_matriz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->info_matriz = false;
          $this->info_matriz_erro = $this->Db->ErrorMsg();
      } 
;
				$cc_matriz = (!empty($this->info_matriz )) ? $this->info_matriz[0][0] : "Empresa matriz";
				$cc_matriz_regimen = (!empty($this->info_matriz )) ? $this->info_matriz[0][1] : "";
				$cc_matriz_clase = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][2] : "";
				$cc_correo = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][3] : "";
				$cc_tel = (!empty($this->info_matriz )) ? " - ".$this->info_matriz[0][4] : "";
				$MTel = (!empty($this->info_matriz )) ? $this->info_matriz[0][4] : "";

		

				 
      $nm_select = "SELECT sigla as caja,(SELECT CONCAT(primer_nombre,' ',segundo_nombre,' ',primer_apellido
    ,' ',segundo_apellido) as cajer FROM $db_name.empleados WHERE id_t=cajero),tipo_cuenta,id_ptv,resolucion_dian,
    tipo_imp,cajero,funciones,tipo_cuenta2,resolucion_dian2,funciones2,cola,tipo_imp2,caja_principal FROM $db_name.ptv WHERE 
    cajero=(SELECT name FROM $db_name.sec_users WHERE login='$user' AND estado=1 AND centro_costo = $cc)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cajero = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajero = false;
          $this->ds_cajero_erro = $this->Db->ErrorMsg();
      } 
;

				$pvt_caja = (!empty($this->ds_cajero[0][0])) ? $this->ds_cajero[0][0] : "CAJA" ;
				$pvt_cajero = (!empty($this->ds_cajero[0][1])) ? $this->ds_cajero[0][1] : "CAJERO" ;
				$id_ptv = $this->ds_cajero[0][3];
				$id_ptv_resolu = ($tipo_venta != 6) ? $this->ds_cajero[0][4] : $this->ds_cajero[0][9];
				$id_ptv_cajero = $this->ds_cajero[0][6];
				$func_ptv = ($tipo_venta != 6) ? explode(";",$this->ds_cajero[0][7]) : explode(";",$this->ds_cajero[0][10]);
				$colare = (!empty($this->ds_cajero[0][11])) ? $this->ds_cajero[0][11] : 0 ;
				$mandant = (in_array("FM",$func_ptv)) ? $this->ds_cedula[0][4] : 0;

				$resolu_fact = ($mresu != '') ? $mresu : $id_ptv_resolu;

				$obj_resolucion = $this->get_resolucion_x_id($db_name, $resolu_fact);
				$resolucion = $obj_resolucion["resolucion"];
				$prefijo = $obj_resolucion["prefijo"];
				$consecutivo = $obj_resolucion["conse_actual"];
				$rangoo = $obj_resolucion["conse_inicial"];
				$FEH = ($obj_resolucion["electronica"] != 1) ? 0 : 1;
				$tipores = $obj_resolucion["electronica"];
				$numres = strval($obj_resolucion["numero"]);
				$FEsave = ($FEH == 0) ? 0 : $FEsave;

				$mensajj = (!empty($user)) ? '' : 'Debe Loguearse De Nuevo, Su Sesion A Expirado';

				
				 
      $nm_select = "SELECT * FROM $db_name.factura_parametros WHERE id_factp!=$resolu_fact AND 
    idcentrocosto IN (0,$cc) AND prefijo='$prefijo' AND movimiento in ($tipo_venta,99) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturacion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_facturacion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturacion = false;
          $this->ds_facturacion_erro = $this->Db->ErrorMsg();
      } 
;

				if($obj_resolucion["vigente"] != true){
					if((!empty($this->ds_facturacion )) and ($colare==1)){
						$dd = $obj_resolucion["conse_final"] + 1;
						$fechavenn = $obj_resolucion["fecha_ven"];

						foreach($this->ds_facturacion  as $vak){  
							$nrsl = $vak[0];
							$rsl = "$resolu_fact AND centro_costo in (0,$cc)";

							if(($fechavenn<$vak[8]) and ($obj_resolucion["vencida_fecha"] == true)){
								
     $nm_select = "UPDATE $db_name.factura_parametros SET consecutivo=$consecutivo WHERE id_factp=$vak[0]"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian =$nrsl WHERE cola=1 and resolucion_dian =$rsl"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian2=$nrsl WHERE cola=1 and resolucion_dian2=$rsl"; 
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

								$resolu_fact = $vak[0];
								$resolucion = $vak[3]." de ".$vak[2]." ".$vak[6]." a ".$vak[2]." ".$vak[7];
								$dd = 0;
								break;
							}
							if(($dd == $vak[6]) and ($obj_resolucion["vencida_conse"] == true)){
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian =$nrsl WHERE cola=1 and resolucion_dian =$rsl"; 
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
								
     $nm_select = "UPDATE $db_name.ptv SET resolucion_dian2=$nrsl WHERE cola=1 and resolucion_dian2=$rsl"; 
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
								$resolu_fact = $vak[0];
								$resolucion = $vak[3]." de ".$vak[2]." ".$vak[6]." a ".$vak[2]." ".$vak[7];

								$dd = 0;
								break;
							}
						}
						if($dd != 0){
							if(($obj_resolucion["vencida_conse"] == true) or ($obj_resolucion["vencida_fecha"] == true)){
								$mensajj = 'Resolucion Vencida por fecha o consecutivo. Comuniquese con el administrador';
							}
						}
					}else{
						if(($obj_resolucion["vencida_conse"] == true) or ($obj_resolucion["vencida_fecha"] == true)){
							$mensajj = 'Resolucion Vencida por fecha o consecutivo. Comuniquese con el administrador';
						}
					}
				}

				if($FEH){
					 
      $nm_select = "SELECT COALESCE(obligaciones,''),COALESCE(mail,''),COALESCE(direccion,''),
      COALESCE(zona_postal,''),length(identificacion),COALESCE(tributos,'ZY'),
      digito_verifica,identificacion,departamento,municipio FROM $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;
					if($this->clival[0][0] == ''){
						$mensajj .= 'Verifique En El Cliente El Campo Obligacion. <br>';
					}
					if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
						$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
					}
					if($this->clival[0][2] == ''){
						$mensajj .= 'Verifique En El Cliente Direccion. <br>';
					}
					if($this->clival[0][4] < 5 or $this->clival[0][4] > 12){
						$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
					}
					if($this->clival[0][5] == ''){
						$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
					}
					if($this->clival[0][6] == '' or $this->clival[0][6] != $this->digito_verificacion($this->clival[0][7]) ){
						$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
					}
					if($this->clival[0][8] == 0 ){
						$mensajj .= 'Verifique En El Cliente El Departamento. <br> ';
					}
					if($this->clival[0][9] == 0 ){
						$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
					}
					$mensajj .= ($tot_adm > 0) ? 'No se puede crear factura electronica de AIU, por este metodo' : '';
				}

				if($fecha_doc != ''){
					 
      $nm_select = "SELECT apertura_cierre,fecha,turno FROM $db_name.caja_apertura_cierre WHERE DATE(fecha)='$fecha_doc' 
		AND usuario='$user' AND centroc=$cc AND apertura_cierre LIKE '%CIERRE%' AND anulado=0 ORDER BY id DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsmo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmo = false;
          $this->dsmo_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty($this->dsmo )){
						$mensajj .= ' CAJA CERRADA EN FECHA ESCOGIDA';
					}
				}

				$FEH2 = 1;
				
				if($mensajj == ''){

					 
      $nm_select = "SELECT TRIM(identificacion),razon_social,
      (SELECT d.nombre FROM $db_name.departamento d WHERE d.iddepartamento=departamento) AS dep,
      (SELECT m.nombremunicipio FROM $db_name.municipio m WHERE m.idmunicipios=municipio) AS ciu,
      coalesce(direccion,''),coalesce(TRIM(mail),''),SUBSTRING(razon_social,1,100),
      (SELECT t.cod FROM $db_name.tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
      CONCAT(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
      if(regimen=1,'48','49'),
      (SELECT d.codigo_dane FROM $db_name.departamento d WHERE d.iddepartamento=departamento) AS coddep,
      (SELECT substring(m.cod_dane_mun,3) FROM $db_name.municipio m WHERE m.idmunicipios=municipio) AS codciu,
      digito_verifica,coalesce((select codigo_ciiu from $db_name.actividad_economica where idactividad=actividad_eco),''),
      if(LENGTH(zona_postal)>4, LPAD(zona_postal, 6, '0'),''),coalesce(tributos,'ZY'),
      CASE
        WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN 'GRAN_CONTRIBUYENTE'
        WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN 'AUTORRETENEDOR'
        WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN 'AGENTE_RETENCION_IVA'
        WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN 'SIMPLE'
        ELSE 'ORDINARIO'
      END,
      (SELECT coalesce(TRIM(email),'') FROM $db_name.sec_users WHERE login='$user'),
      (SELECT t.cod2 FROM $db_name.tipo_identifica t WHERE t.idtipo_identifica=tipo_identi),
      apl_puntos
      FROM $db_name.clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


					if(!empty($this->ds_cliente )){
						$datacli= $this->ds_cliente[0];
						$cedula = $datacli[0];
						$data["cedula"] = $datacli[1];
						$emailopc = $datacli[17];
						$aplp = $datacli[19];

						
						if($FEH2){

							$tlf=(filter_var($datacli[8],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[8]) : '301';
							$customer = [
								"email"           => $datacli[5], 
								"party_type"        => ($datacli[7] == '31') ? "PERSONA_JURIDICA" : "PERSONA_NATURAL", 
								"party_identification_type" => $datacli[18], 
								"party_identification"    => $datacli[0],
								"tax_level_code"      => ($datacli[9] == '48') ? "COMUN" : "SIMPLIFICADO",
								"regimen"           => $datacli[16], 
								"department"        => $datacli[10],
								"city"            => $datacli[11],
								"address_line"        => $datacli[4],
								"country_code"        => "CO",
								"company_name"        => ($datacli[7] == '31') ? $datacli[6] : ".",
								"first_name"        => ($datacli[7] != '31') ? $datacli[6] : ".",
								"family_name"         => ($datacli[7] != '31') ? "." : "."
							];
							if($tlf != ''){$customer["phone"] = $tlf;}
							$Efactura["customer"] = $customer;
						}
					}

					switch($tipo_venta){
						case 5:
							$fecha_ven = $fecha_act;
							break;
						case 6:       
							$add_days  = $plazo_cliente; 
							$add_months = 0;
							$add_years = 0;
							$fecha_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
							break;
						default:
							$fecha_ven = "0000-00-00";
							break;
					}

					$nauxf = (!empty($nfel_doc)) ? str_replace($prefijo,"",$nfel_doc) : '';
					$conse = (empty($nfel_doc)) ? $consecutivo+1 : intval(preg_replace('/[^0-9]+/', '',$nauxf), 10);
					$cod   = (empty($nfel_doc)) ? $prefijo."".$conse : $nfel_doc;

					$Efactura["number"]       = strval($conse);         
					$Efactura["issue_date"]     = date("d/m/Y", strtotime($fecha_act)).' '.date("H:i:s");
					$Efactura["payment_date"]     = date("d/m/Y", strtotime($fecha_ven)).' '.date("H:i:s");
					$Efactura["invoice_type_code"]  = (empty($ctg_fec)) ? "FACTURA_VENTA" : "FACTURA_CONTINGENCIA";
					$Efactura["payment_means"]      = "CASH";
					$Efactura["payment_means_type"] = ($tipo_venta != 6) ? "DEBITO" : "CREDITO";
					$Efactura["numbering"]      = ["resolution_number" => $numres,"prefix" => $prefijo,"flexible" => true];

					if($tipo_venta != 6){
						$cliente_cuenta = (!empty($this->ds_cajero[0][2])) ? $this->ds_cajero[0][2] : 0 ; 
						$saldo_cre=0;
						$formrio = 16;
					}else{
						$cliente_cuenta = (!empty($this->ds_cajero[0][8])) ? $this->ds_cajero[0][8] : 0 ; 
						$saldo_cre=$tot;
						$formrio = 2;
					} 

					$cliente_cuenta = ($climod != '') ? $climod : $cliente_cuenta;

					$cc_nombre = (!empty($this->ds4[0][1])) ? $this->ds4[0][1] : "Nombre del centro de costos" ;
					$cc_direccion = (!empty($this->ds4[0][2])) ? $this->ds4[0][2] : "dirección del centro de costos" ;
					$cc_tel = (!empty($this->ds4[0][3])) ? $this->ds4[0][3] : "Teléfono" ;
					$cc_correo = (!empty($this->ds4[0][4])) ? $this->ds4[0][4] : "Correo" ;
					$cc_mun = (!empty($this->ds4[0][5])) ? $this->ds4[0][5] : "Municipio" ;
					$cc_dep= (!empty($this->ds4[0][6])) ? $this->ds4[0][6] : "Departamento" ;

					$estado_factura = ($tipo_venta==6) ? 1 : 0 ;
					$datar = json_encode($data,JSON_UNESCAPED_UNICODE);
					
     $nm_select = "INSERT INTO $db_name.datos_factura(factura, dat) VALUES ('$cod','$datar')"; 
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
					$auxcod = (empty($nfel_doc)) ? "$db_name.ACF($resolu_fact)": "'".$nfel_doc."'";

					
     $nm_select = "INSERT INTO $db_name.factura_caja(cliente,usuario,centrocost,concepto,fecha_fact,valor_neto,dscto,valor_iva,       subtotal,reteiva,reteica,retefuente,vf_letras,cant_total,doc_factura,fecha_vence,identificacion,tipo_pago,       valor_pagado,valor_cambio,tipo_venta,tipo_cuenta,id_ptv,resolucion_dian,subcentro,estado,plazo_dias,descuento_pronto,       saldo_credito,total_adm,total_imp,total_uti,iva_aiu,observacion,impo_consumo,impo_consumo2,ajuste,tipo_res,mandante,aux_sub,pronto_pago,form)        VALUES($cliente_id,'$user',$cc,$cliente_tipo,'$fecha_act',$tot,$tot_desc,$tot_iva,$tot_sub,$tot_reteiv,$tot_reteic,       $tot_retef,'$letras',$tot_cant,$auxcod,'$fecha_ven','$cedula',$m_p,$tot_pagado,$tot_cambio,$tipo_venta_mov,       $cliente_cuenta,$id_ptv,'$resolucion',$sub_cc,$estado_factura,$plazo_cliente,$dscto_pp,$saldo_cre,       $tot_adm,$tot_imp,$tot_uti,$tot_iva_aiu,'$observ',$tot_ipo,$tot_ipo2,$tot_aju,$tipores,$mandant,$subgts,'$dsct_pp',$formrio)"; 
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
      $this->max_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->max_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->max_id = false;
          $this->max_id_erro = $this->Db->ErrorMsg();
      } 
;
					$new_id = $this->max_id[0][0];

					 
      $nm_select = "SELECT id_t,doc_factura,(select total_concepto from $db_name.tipo_cuenta where id_t=tipo_cuenta),
      COALESCE((SELECT id FROM $db_name.promociones WHERE tip_promo=6 AND estado=1 AND FIND_IN_SET($cc,sede)>0 limit 1),'')
      FROM $db_name.factura_caja WHERE id_t=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->inserted = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->inserted[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->inserted = false;
          $this->inserted_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_fact = 0;
					if(!empty($this->inserted )){

						$puntosDP = 0;
						if($aplp){
							 
      $nm_select = "SELECT valor_DP,vence FROM $db_name.promociones WHERE estado=1 AND FIND_IN_SET($cc,sede) > 0
          and tip_promo=5 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->fdz )){
								$aev = $this->fdz[0][0];
								$puntosDP = round(($tot + $tot_retef + $tot_reteiv +$tot_reteic)/$aev);

								$adays  = $this->fdz[0][1]; 
								$f_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $adays, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

								
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE CURDATE() > vence"; 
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
								
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) VALUES($cliente_id,$new_id,'$f_ven',$puntosDP)"; 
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
								
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos) VALUES($cliente_id,$new_id,'$f_ven',$puntosDP)"; 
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

						$cod = $this->inserted[0][1];
						$AFS = $this->inserted[0][3];
						$inserte = true;
						$num_reg = count($lista_articulos);

						$reserva = 0; $codrsv = '';
						
						
						if(isset($data["cotizacion"])){
							if($data["cotizacion"] != null){
								$codcot = $data["cotizacion"];
								$codrsv = $codcot;
								$reserva = strpos(" ".$codcot,"RSV");
								$sqp="UPDATE $db_name.cotizacion SET estado=2, coti_para_fact=2, factura=$new_id WHERE cod='$codcot'";
								
     $nm_select = $sqp; 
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

								 
      $nm_select = "SELECT usuario,if(cotiza_pedido>1,2,0) FROM $db_name.cotizacion WHERE cod='$codcot'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->usu_ven = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->usu_ven[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->usu_ven = false;
          $this->usu_ven_erro = $this->Db->ErrorMsg();
      } 
;
								$usuaux = $data["usuario_vendedor"];
								$user_ven = (!empty($usuaux) and $usuaux != $user) ? $usuaux : $this->usu_ven[0][0];
								$reserva = ($reserva == 0 or $reserva=='') ? $this->usu_ven[0][1] : $reserva;

								$sql_update_fcaja = "UPDATE $db_name.factura_caja SET usu_ventas = '$user_ven' WHERE id_t = $new_id";
								
     $nm_select = $sql_update_fcaja; 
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
							$user_ven = !empty($data["usuario_vendedor"]) ? $data["usuario_vendedor"] : $user;
							$sql_update_fcaja = "UPDATE $db_name.factura_caja SET usu_ventas = '$user_ven' WHERE id_t = $new_id";
							
     $nm_select = $sql_update_fcaja; 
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

						$itemsg = [];
						$ivagrts= 0;
						$Mgrts  = 0;
						
						foreach($lista_articulos as $arti){
								
							
							
							
							$art_eqv = ($arti->equv > 0) ? (float)$arti->equv : 1;
							$art_tot = $arti->tot; 
							$art_tot_iva = $arti->tot_iva;
							$valimpp1 = $arti->tot_ipo;
							$valimpp2 = $arti->tot_ipo2;
							$art_tot_desc = $arti->tot_desc;
							$art_tot_cant = $arti->tot_cant;
							$grts = ($arti->gratis == 6) ? 3 : $arti->gratis;
							$ivaob = $arti->ivaobs;
							$incob = $arti->incobs;
							$otrob = $arti->otrobs;
							$prefin = $arti->prefin;
							$vlrvent  = $arti->valor_v;
							$art_id = $arti->id_art;
							$art_ref = $arti->ref;
							$iva_art = $arti->viva;
							$art_dsi = $arti->dsiva;
							$art_atr = (isset($arti->atrib))  ? $arti->atrib : 0;
							
							
							$pruebvajj = (isset($arti->sds))  ? $arti->sds : 0;


							$art_nombre = str_replace('"','',$arti->nombre);
							$art_nombre = str_replace("'","",$art_nombre);
							$art_und = $arti->artuni;
							$art_lote = (isset($arti->lote)) ? $arti->lote : 0; 
							
							

							if($art_lote > 0){
								$caux = $art_tot_cant * $art_eqv;
								 
      $nm_select = "SELECT lote,codigo_barra FROM $db_name.exist_lote_consolidado WHERE idexiste=$art_lote"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->alot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->alot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->alot = false;
          $this->alot_erro = $this->Db->ErrorMsg();
      } 
;
								$lotex = (!empty($this->alot )) ? $this->alot[0][0]  : '';
								$codex = (!empty($this->alot )) ? $this->alot[0][1]  : '';

								
     $nm_select = "INSERT INTO $db_name.cod_lote_movimientos (art,lote,fecha_factura,cantidad,sede,             tipo_movimiento,causacion,usuario,codigo_bar,fec_vence,fecha_causa)              VALUES ($art_id,'$lotex','$fecha_act',($caux*-1),$cc,$tipo_venta,$new_id,'$user',             '$codex','$fecha_act','$fecha_act')"; 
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

								
     $nm_select = "UPDATE $db_name.exist_lote_consolidado set cantidad=cantidad-$caux WHERE idexiste=$art_lote"; 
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


							$art_talla = (!empty($arti->talla)) ? $arti->talla : 0; 
							if($art_talla > 0){
								$caux = $art_tot_cant * $art_eqv;
								
     $nm_select = "UPDATE $db_name.exist_lote_consolidado set cantidad=cantidad-$caux WHERE idexiste=$art_talla"; 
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


							if($AFS != ''){
								$art_fide = $this->art_fidelizacion($db_name, $art_id, $cc, 'B');
								if(isset($art_fide["promociones_vigentes"])){
									$dtaux = $art_fide["promociones_vigentes"];
									foreach($dtaux as $vlrf){
										$f_ven = 
         $this->nm_data->CalculaData($fecha_act, 'yyyy-mm-dd', '+', $vlrf["vence"], 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;
										
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_ser(cliente,fta,art,vence,puntos)                 VALUES($cliente_id,$new_id,".$vlrf['art'].",'$f_ven',$art_tot_cant)"; 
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

								if($arti->gratis == 6){
									$art_fide = $this->art_fidelizacion($db_name, $art_id, $cc, 'R');
									if(isset($art_fide["promociones_vigentes"])){
										$dtaux = $art_fide["promociones_vigentes"];
										foreach($dtaux as $vlrf){
											$naux = ($vlrf["val_porcentaje"]*-1) * $art_tot_cant;
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_ser(cliente,fta,art,vence,puntos)                   VALUES($cliente_id,$new_id,$art_id,'$fecha_act',$naux)"; 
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

						 
      $nm_select = "SELECT grupo,nombre,COALESCE((SELECT nemonico FROM $db_name.medidas WHERE id=unidad),'UNI'),
          codigo_bar,(SELECT g.impuesto_bolsa FROM $db_name.grupo AS g WHERE g.idgrupo=grupo),es_equivalente,
          (SELECT g.excluido FROM $db_name.grupo as g where g.idgrupo=grupo) FROM $db_name.articulo WHERE idarticulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsgr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsgr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsgr = false;
          $this->dsgr_erro = $this->Db->ErrorMsg();
      } 
;
							$grupo_arti=$this->dsgr[0][0];
							$uni_arti=$this->dsgr[0][2];
							$exluid=$this->dsgr[0][6];
							$bols = $this->dsgr[0][4];

							$p_base = round($arti->basee,2);

							$iva_desc = ($iva_art/100)+1;
							$art_precio_fact = round(($vlrvent/($p_base)),3); 
							$art_desc_siniv = round(($art_tot_desc / $p_base),2);

							$art_costoprom = 0;
							$art_costoprom_niif = 0;

							
							if(isset($arti->opcs)){
								if($arti->opcs != ""){
									$arrays = json_decode($arti->opcs,true);
									foreach($arrays as $artis){
										$cost_p = ($this->buscar_costo_promedio($db_name, $artis["producto"], $cc, 1));
										$cost_n = ($this->buscar_costo_promedio($db_name, $artis["producto"], $cc, 8));
										$art_costoprom += $cost_p*$artis["cantidad"];
										$art_costoprom_niif +=  $cost_n*$artis["cantidad"];

										$this->exiistencia( $tipo_venta,$cc,$artis["producto"],$new_id,$artis["cantidad"]*-1,$cost_p,$user,
													$emp,1,$cod,$sub_cc,$fecha_act,$cost_n,'opc',$db_name);
									}
								}
							}

							if($this->dsgr[0][5] != 1){
								$art_costoprom += ($this->buscar_costo_promedio($db_name, $art_id, $cc, 1)*$art_eqv);
								$art_costoprom_niif += ($this->buscar_costo_promedio($db_name, $art_id, $cc, 8)*$art_eqv);
							}else{
								 
      $nm_select = "SELECT COALESCE(SUM(c.costoprom*(e.cantidad)),0),
            COALESCE(SUM(c.costoprom_niif*(e.cantidad)),0) 
            FROM $db_name.articulo_equivalente e JOIN $db_name.exist_cc_consolidado c ON(c.articulo=idarticuloequiv) 
            WHERE e.id_articulo = $art_id AND c.centro_costo = $cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_costprom = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_costprom[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_costprom = false;
          $this->ds_costprom_erro = $this->Db->ErrorMsg();
      } 
;
								$art_costoprom += !empty($this->ds_costprom ) ? $this->ds_costprom[0][0] : 0;
								$art_costoprom_niif += !empty($this->ds_costprom ) ? $this->ds_costprom[0][1] : 0;
							}

							$costoprom_total = $art_costoprom * $arti->tot_cant;
							$costoprom_total_niif = $art_costoprom_niif * $arti->tot_cant;

							if($grts != 0){
								$bass = round($ivaob/($iva_art/100),2);
							}else{
								$bass = round((($vlrvent*$art_tot_cant)-($art_tot_desc*$art_tot_cant))/$p_base,2);
							}
							$imp_cons = $this->impuesto_otro_articulo($db_name,$art_id);

							$bass1   = ((float)$imp_cons["porcc"]  > 0) ? $bass : '0.00';
							$bass2   = ((float)$imp_cons["porcc2"] > 0) ? $bass : '0.00';
							$porimp1 = ((float)$imp_cons["porcc"]  > 0) ? (float)$imp_cons["porcc"]  : '0.00';
							$porimp2 = ((float)$imp_cons["porcc2"] > 0) ? (float)$imp_cons["porcc2"] : '0.00';
							$basmed1 = ($bass1 == '0.00') ? ($valimpp1/$art_tot_cant) : 0;
							$basmed2 = ($bass2 == '0.00') ? ($valimpp2/$art_tot_cant) : 0;

							if($grts == 3){
								$ivagrts += ($incob + $otrob + $ivaob);
								$Mgrts=1;
							}


						$sql="INSERT INTO $db_name.factura_detalle_caja(id_factura,articulo,cant,precio_venta,dscto_apli,iva_valor,
          preciofinal,usuario,centroc,tipodescuento,vr_costopromedio,costopromedio_total,vr_costopromedioniif,
          costopromedioniif_total,dscto_siniva_venta,grupo_art,impoconsumo_valor,impo_valor2,porbase,apliva,gratis,
          ivaobs,incobs,otrobs,pre_real,nombre,iva,unidad,cant_aux,atributo)
          VALUES($new_id,$art_id,$art_tot_cant,$art_precio_fact,$art_tot_desc,
          $art_tot_iva,$art_tot,'$user',$cc,$cliente_tipo,$art_costoprom,$costoprom_total,$art_costoprom_niif,
          $costoprom_total_niif,$art_desc_siniv,$grupo_arti,$valimpp1,$valimpp2,$p_base,$iva_art,$grts,$ivaob,$incob,
          $otrob,$prefin,'$art_nombre',$art_dsi,'$art_und',$art_eqv,$art_atr)";
							
     $nm_select = $sql; 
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



							
							if($FEH2){

								$dporx = 0;
								$impust = [];
								$retenciones2 = [];

								$itemss = [
									"sku" => $art_ref,
									"quantity" => (float)$art_tot_cant,
									"description" => $art_nombre.$arti->nomed,
									"price" => ($grts > 0 or $bols == 1) ? 0 : $art_precio_fact
								];  

								if($exluid == 0){

									if($bols == 0){
										$prx = (int)$iva_art;
										$full= ["tax_category" => "IVA", "tax_rate" => $prx]; 
										array_push($impust, $full); 
									}

									if($valimpp1 > 0 ){
										if($bols == 1){
											$full= ["tax_category" => "IMP_BOLSA_PLASTICA", "tax_amount"=> (int)$valimpp1]; 
										}else{
											$prx = (int)($porimp1*100);
											if($prx > 0){
												$full= ["tax_category" => 'IMP_CONSUMO', "tax_rate" => $prx]; 
											}else{
												$full= ["tax_category" => "IMP_CONSUMO_DEPARTAMENTAL", "tax_amount" => (int)$valimpp1];
											}
										}
										array_push($impust, $full); 
									}

									if($valimpp2 > 0 ){
										$full= ["tax_category" => "ZZ", "tax_description"=>"OTROS IMP", "tax_amount" => (int)$valimpp2];
										array_push($impust, $full); 
									}

									$itemss["taxes"] = $impust;

									if($tot_retef > 0){


										if($this->inserted[0][2] == 2 and !empty($datos_grup)){

											$gpuax = implode(",", array_column($datos_grup, 'id_grupo'));

											 
      $nm_select = "SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje
                  FROM $db_name.grupo gr JOIN $db_name.tipo_retenciones t 
                  ON (t.id=gr.retegrupo_vta) 
                  WHERE gr.idgrupo IN ($gpuax) GROUP BY gr.retegrupo_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cuentas2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas2 = false;
          $this->ds_cuentas2_erro = $this->Db->ErrorMsg();
      } 
;

											$prx = 0;
											if(!empty($this->ds_cuentas2 )){
												foreach($this->ds_cuentas2  as $vlr1){
													$arrgpr  = explode(",", $vlr1[1]);
													if(!empty($datos_grup) and in_array($grupo_arti,$arrgpr)){

														$baseaux = 0;

														foreach($datos_grup as $vlr){
															if(in_array($vlr['id_grupo'],$arrgpr)){
																$baseaux += $vlr['base'];
															}
														}

														if($baseaux >= $vlr1[0]){ 
															$prx = (!empty($vlr1[2])) ? round($vlr1[2], 2) : 0.00;
															$full= ["tax_category" => "RET_FUENTE","tax_rate" => $prx];                 
															array_push($retenciones2, $full); 
															$itemss["retentions"] = $retenciones2;

														}
													}
												}
											}             
										}
									}
								} 

								if($art_tot_desc > 0){
									$dtott = (($art_tot_desc*$art_tot_cant)/$p_base);
									$dporx = round(($dtott/($art_precio_fact*$art_tot_cant))*100,6);  
									$itemss["discount_rate"] = $dporx; 
								}

								if($grts > 0){
									$itemss["original_price"] = $art_precio_fact;
								}

								if($bols == 1){
									$itemss["original_price"] = $basmed1;
								}

								array_push($itemsg, $itemss);
							}        


							if($tipventa == 1 and $FEsave != 1){
								$posi = (isset($arti->iddet))  ? $arti->iddet : 0;
								
     $nm_select = "UPDATE $db_name.remisiones_detalle SET facturar=(facturar-$art_tot_cant) WHERE id=$posi"; 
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

							if(isset($data["cotizacion"])){
								if($data["cotizacion"] != null and $tipventa == 0){ 
									$posi = (isset($arti->iddet))  ? $arti->iddet : 0;
									
     $nm_select = "UPDATE $db_name.cotiza_detalle SET facturado=(facturado+$art_tot_cant) WHERE id=$posi"; 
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

							if(isset($arti->atrib) and $arti->atrib > 0){
								$posi2 = (isset($arti->atrib))  ? $arti->atrib : 0;
								
     $nm_select = "UPDATE $db_name.exist_art_atributos SET cant = (cant - ($art_tot_cant*$art_eqv))  WHERE id=$posi2"; 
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
							
						$Efactura["items"] = $itemsg;
						if($FEH2){
							$retenciones = [];
							if($tot_retef > 0){
								if($this->inserted[0][2] != 2){
									 
      $nm_select = "SELECT porcentaje FROM $db_name.tipo_retenciones WHERE id in (SELECT rete_fuente 
              FROM $db_name.tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret = false;
          $this->dsret_erro = $this->Db->ErrorMsg();
      } 
;

									$prx = (!empty($this->dsret )) ? round($this->dsret[0][0], 2) : 0.00;
									$full= ["tax_category" => "RET_FUENTE","tax_rate" => $prx];                 

									array_push($retenciones, $full); 
								}
							}

							if($tot_reteiv > 0){

								 
      $nm_select = "SELECT porcentaje FROM $db_name.tabla_iva WHERE id in (SELECT iva_rete FROM 
            $db_name.tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret1 = false;
          $this->dsret1_erro = $this->Db->ErrorMsg();
      } 
;

								$prx = (!empty($this->dsret1 )) ? round($this->dsret1[0][0], 2) : 0.00;
								$full= ["tax_category" => "RET_IVA","tax_rate" => $prx];                 
								array_push($retenciones, $full); 
							} 

							if($tot_reteic > 0){

								 
      $nm_select = "SELECT porcentaje FROM $db_name.tabla_otros_impuestos WHERE id in (SELECT indu_come 
            FROM $db_name.tipo_cuenta WHERE id_t=$cliente_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret2 = false;
          $this->dsret2_erro = $this->Db->ErrorMsg();
      } 
;

								$prx = (!empty($this->dsret2 )) ? round($this->dsret2[0][0], 2) : 0.00;
								$full= ["tax_category" => "RET_ICA","tax_rate" => $prx];                 
								array_push($retenciones, $full); 
							}

							if($Mgrts == 1){
								$Efactura["charges"] = [[
									"base_amount" => $ivagrts,
									"reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
									"discount" => true
								]];
								array_push($retenciones, $full); 
							}

							if($otrdsto2 > 0){
								$Efactura["charges"] = [[
									"base_amount" => $otrdsto2,
									"reason" => "DESCUENTO GENERAL",
									"discount" => true
								]];
							}


							if($tot_retef > 0 or $tot_reteiv > 0 or $tot_reteic > 0){
								$Efactura["retentions"] = $retenciones;
							}

							$nots  = [];
							$notsz = [];
							$notsx = [];
							if($observ != ''){
								$notsz = explode("\n",trim($observ)." \n.");
							} 
							if($obsft != ''){
								$notsx = explode("\n",trim($obsft));
							} 

							$nots = array_merge($notsz,$notsx);
							$nots = array_values(array_diff($nots, array("",null," ","\n","\r"))); 

							$Efactura["notes"] = $nots;

						}

						$cajapal = (!empty($this->ds_cajero[0][13])) ? $this->ds_cajero[0][13] : $user;

						if($medio_pago != null and $FEsave != 1){
							if(count($medio_pago) == 1){
								$medio = $medio_pago[0]["medio"];
								$operador = $medio_pago[0]["operador"];
								$baucher = (!empty($medio_pago[0]["baucher"])) ? $medio_pago[0]["baucher"] : "" ;
								 
      $nm_select = "SELECT tipo_medio FROM $db_name.medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
								$tipo_med_pag = (int)$this->ds_tipo[0][0];

								switch($tipo_med_pag){
									case 1:
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 monto,operador_name) VALUES($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$Efactura["payment_means"] = "CASH";
										break;
									case 5:
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 monto,operador_name) VALUES($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										 
      $nm_select = "SELECT valor_PD FROM $db_name.promociones WHERE estado=1 AND 
                FIND_IN_SET($cc,sede) > 0 AND tip_promo=5 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
										if(!empty($this->fdz )){
											$aev = $this->fdz[0][0];
											$punDP = round($tot/$aev)*-1;

											 
      $nm_select = "SELECT SUM(puntos), MAX(vence) FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id AND 
                  CURDATE() <= vence and fta != $new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dpts = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dpts[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dpts = false;
          $this->dpts_erro = $this->Db->ErrorMsg();
      } 
;
											$auxpts = (!empty($this->dpts )) ? $this->dpts[0][0] + $punDP : 0;
											$f_ven  = (!empty($this->dpts )) ? $this->dpts[0][1] : $fecha_act;

											
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and fta != $new_id"; 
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
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) VALUES($cliente_id,0,'$f_ven',$auxpts)"; 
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
											
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos) VALUES($cliente_id,0,'$fecha_act',$punDP)"; 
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

										$Efactura["payment_means"] = "CASH";
										break;
									case 6:					
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                 monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$tot,'TRANSFERENCIA','$baucher')"; 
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

										 
      $nm_select = "SELECT id, (select nombre from $db_name.tipos_movimiento where id_mov=$tipo_venta) 
				FROM $db_name.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
				from $db_name.entidad_banco where id = (select banco FROM $db_name.cuentas_bancarias WHERE id_cuenta = $baucher))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->banco_id = false;
          $this->banco_id_erro = $this->Db->ErrorMsg();
      } 
;
										$id_banco  = (!empty($this->banco_id )) ? $this->banco_id[0][0] : 0;
										$nommov = (!empty($this->banco_id )) ? $this->banco_id[0][1] : '';
										$texto ="TRANSFERENCIA - $cod";

										
     $nm_select = "INSERT INTO $db_name.movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, usuario, 				tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 				('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$tot,'$texto',$baucher,$new_id,'$cod',$sub_cc)"; 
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

										$this->act_saldo_cuenta_bancaria($db_name,$baucher,$tot);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$Efactura["payment_means"] = "DEBIT_TRANSFER";
										break;
									case 2:
										 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
										$nombre_oper=(!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
										$arr_tarj=$this->comision_tarjetas($tot,$tot_iva,$operador,$db_name);
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago (id_factura,medio_pago, medio_pago_operador                 ,monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES                  ($new_id,$medio,$operador,$tot,'$nombre_oper','$baucher',$arr_tarj[0],$arr_tarj[1],$arr_tarj[2],                 $arr_tarj[3])"; 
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
										$this->guardar_movimiento_banco($tot,$tipo_venta,$operador,$cod,$new_id,$cliente_id,      
																 $arr_tarj[0],$arr_tarj[1],$arr_tarj[2],$arr_tarj[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$Efactura["payment_means"] = "CREDIT_CARD";
										break;
									case 4:
										 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=4"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
										$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
										$arr_tarjcre=$this->comision_tarjetas($tot,$tot_iva,$operador,$db_name);
										
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago (id_factura,medio_pago, medio_pago_operador,                 monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva)                 VALUES($new_id,$medio,$operador,$tot,'$nombre_oper','$baucher', $arr_tarjcre[0],                 $arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3])"; 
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
										$this->guardar_movimiento_banco($tot,$tipo_venta, $operador, $cod, $new_id, $cliente_id, 
																 $arr_tarjcre[0],$arr_tarjcre[1],$arr_tarjcre[2],$arr_tarjcre[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);
										$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

										$Efactura["payment_means"] = "DEBIT_CARD";
										break;
									case 7:
										if(isset($data["anticipos"])){
											$lista_anticipos = $data["anticipos"]["anticipos"];
											$tot_anticipo = 0;
											foreach($lista_anticipos as $antic){
												$tot_antic = (isset($antic["asignado"])) ? (int)$antic["asignado"] : 0;
												if($tot_antic > 0){
													$id_mov_cliente = $antic["id_mov"];
													$valor_anticipo = $antic["saldo"];
													$vr_anti_cruce = $antic["asignado"];
													$idmov_ban_caja = $antic["mov_ban_caj"];
													$aser = $antic["serial"];
													$tipo_fuen = $antic["tipo_fuente"];
													$nuevo_saldo = ($valor_anticipo - $vr_anti_cruce);

													
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                       monto,operador_name) VALUES ($new_id,$medio,$idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

													
     $nm_select = "INSERT INTO $db_name.cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce,                       idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce,                       $idmov_ban_caja,$new_id)"; 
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

													
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                        id_movcliente=$id_mov_cliente"; 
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

													$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
													if($tipo_venta == 6){
														
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$vr_anti_cruce                         WHERE id_t=$new_id"; 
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

													$tot_anticipo += $vr_anti_cruce;  
												}
											}

											$Efactura["payment_means"] = "CASH";
										}
										break;
									case 8:
										if(isset($data["notas_credito"])){
											$lista_notas = $data["notas_credito"]["notas"];
											$tot_notas = 0;
											foreach($lista_notas as $nota){
												$tot_nota = (isset($nota["asignado"])) ? (int)$nota["asignado"] : 0;
												if($tot_nota > 0){
													$idnota = $nota["id_mov"];
													$sernota = $nota["serial"];
													$salnota = $nota["saldo"];
													$new_saldo = ((int)$nota["saldo"] - $tot_nota);

													
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                       monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,'$sernota')"; 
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

													
     $nm_select = "UPDATE $db_name.notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                        serial='$sernota' and saldo=$salnota"; 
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

													 
      $nm_select = "SELECT mov_cli FROM $db_name.notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsnot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnot = false;
          $this->dsnot_erro = $this->Db->ErrorMsg();
      } 
;
													if(!empty($this->dsnot )){

														
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$new_saldo                          WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

														$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$tot_nota                           WHERE id_t = $new_id"; 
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
													$tot_notas += $tot_nota;                      
												}
											}

											$Efactura["payment_means"] = "CASH";
										}
										break;
									default:
										if($tipo_venta != 6){
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   monto,operador_name) VALUES ($new_id,$medio,$operador,$tot,'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,$tot,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$Efactura["payment_means"] = "CASH";
										}
										break;
								}
							}else{
								$auxpago = 0;
								$Efactura["payment_means"] = "CASH";
								foreach($medio_pago as $MP){
									$monto = $MP["monto"];
									$medio = $MP["medio"];
									$operador = $MP["operador"];
									$baucher = (!empty($MP["baucher"])) ? $MP["baucher"] : "" ;
									 
      $nm_select = "SELECT tipo_medio FROM $db_name.medios_pago WHERE id_medio=".$medio; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
									$tipo_med_pag  = (int)$this->ds_tipo[0][0];
									switch($tipo_med_pag){
										case 1:
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   monto,operador_name) VALUES ($new_id,$medio,$operador,($monto-$tot_cambio),'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,($monto-$tot_cambio),$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											break;
										case 5:
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                   monto,operador_name) VALUES ($new_id,$medio,$operador,($monto-$tot_cambio),'EFECTIVO')"; 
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
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											 
      $nm_select = "SELECT valor_PD FROM $db_name.promociones WHERE estado=1 AND 
                  FIND_IN_SET($cc,sede) > 0 AND tip_promo=5 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fdz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->fdz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fdz = false;
          $this->fdz_erro = $this->Db->ErrorMsg();
      } 
;
											if(!empty($this->fdz )){
												$aev = $this->fdz[0][0];
												$punDP = round($monto/$aev)*-1;

												 
      $nm_select = "SELECT SUM(puntos), max(vence) FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and 
                    CURDATE() <= vence and fta != $new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dpts = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dpts[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dpts = false;
          $this->dpts_erro = $this->Db->ErrorMsg();
      } 
;
												$auxpts = (!empty($this->dpts )) ? $this->dpts[0][0] + $punDP : 0;
												$f_ven  = (!empty($this->dpts )) ? $this->dpts[0][1] : $fecha_act;

												
     $nm_select = "DELETE FROM $db_name.puntos_fidelizacion WHERE cliente = $cliente_id and fta != $new_id"; 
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
												
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion(cliente,fta,vence,puntos) VALUES($cliente_id,0,'$f_ven',$auxpts)"; 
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
												
     $nm_select = "INSERT INTO $db_name.puntos_fidelizacion_mov(cliente,fta,vence,puntos) VALUES($cliente_id,0,'$fecha_act',$punDP)"; 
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

											break;
										case 6:					
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                		 monto,operador_name,numero_tarjeta) VALUES($new_id,$medio,$operador,$monto,'TRANSFERENCIA','$baucher')"; 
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

											 
      $nm_select = "SELECT id, (select nombre from $db_name.tipos_movimiento where id_mov=$tipo_venta) 
					FROM $db_name.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) 
					from $db_name.entidad_banco where id = (SELECT banco FROM $db_name.cuentas_bancarias WHERE id_cuenta = $baucher))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->banco_id = false;
          $this->banco_id_erro = $this->Db->ErrorMsg();
      } 
;
											$id_banco  = (!empty($this->banco_id )) ? $this->banco_id[0][0] : 0;
											$nommov = (!empty($this->banco_id )) ? $this->banco_id[0][1] : '';
											$texto ="TRANSFERENCIA - $cod";

											
     $nm_select = "INSERT INTO $db_name.movimientos_cuentas_bancarias(fecha, centro_costo, matriz,tipo_mov,nombre_mov, usuario, 					tercero, valor_movimiento, detalle, cuenta, documento, cod_documento, subcentro) VALUES 					('$fecha_act',$cc,$emp,$tipo_venta,'$nommov','$user',$id_banco,$monto,'$texto',$baucher,$new_id,'$cod',$sub_cc)"; 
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

											$this->act_saldo_cuenta_bancaria($db_name,$baucher,$monto);
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											$Efactura["payment_means"] = "DEBIT_TRANSFER";
											break;
										case 2:
											 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
											$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
											$arr_tarj2=$this->comision_tarjetas($monto,-1,$operador,$db_name);  
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura, medio_pago,medio_pago_operador,                   monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES                   ($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj2[0],$arr_tarj2[1],                   $arr_tarj2[2],$arr_tarj2[3])"; 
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
											$this->guardar_movimiento_banco($monto,$tipo_venta,$operador,$cod,$new_id,$cliente_id,$arr_tarj2[0],
																	 $arr_tarj2[1],$arr_tarj2[2],$arr_tarj2[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);  
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											break;
										case 4:
											 
      $nm_select = "SELECT tarjeta FROM $db_name.comision_bancos WHERE id_comi=$operador and tipo=4"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_operador = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_operador[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_operador = false;
          $this->ds_operador_erro = $this->Db->ErrorMsg();
      } 
;
											$nombre_oper = (!empty($this->ds_operador )) ? $this->ds_operador[0][0] : "N/A" ;
											$arr_tarj4=$this->comision_tarjetas($monto,-1,$operador,$db_name);  
											
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago, medio_pago_operador,                   monto,operador_name,numero_tarjeta,comision,retefuente,reteica,reteiva) VALUES                   ($new_id,$medio,$operador,$monto,'$nombre_oper','$baucher',$arr_tarj4[0],$arr_tarj4[1],                   $arr_tarj4[2],$arr_tarj4[3])"; 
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
											$this->guardar_movimiento_banco($monto,$tipo_venta, $operador, $cod, $new_id, $cliente_id,
																	 $arr_tarj4[0],$arr_tarj4[1],$arr_tarj4[2],$arr_tarj4[3],$fecha_act,$db_name,$user,$cc,$sub_cc,$emp);  
											$this->guardar_movimiento_caja($new_id,$monto,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);

											break;
										case 7:
											if(isset($data["anticipos"])){
												$lista_anticipos = $data["anticipos"]["anticipos"];
												$tot_anticipo = 0;
												foreach($lista_anticipos as $antic){
													$tot_antic = (isset($antic["asignado"])) ? (int)$antic["asignado"] : 0;
													if($tot_antic > 0){
														$id_mov_cliente = $antic["id_mov"];
														$valor_anticipo = $antic["saldo"];
														$vr_anti_cruce = $antic["asignado"];
														$idmov_ban_caja = $antic["mov_ban_caj"];
														$aser = $antic["serial"];
														$tipo_fuen = $antic["tipo_fuente"];
														$nuevo_saldo = ($valor_anticipo - $vr_anti_cruce);

														
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,                         medio_pago_operador,monto,operador_name) VALUES ($new_id,$medio,                         $idmov_ban_caja,$vr_anti_cruce,'$aser')"; 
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

														
     $nm_select = "INSERT INTO $db_name.cruce_anticipos(id_mov_cliente,valor_anticipo,vr_anti_cruce,                         idmov_ban_caja,id_fact) VALUES ($id_mov_cliente,$valor_anticipo,$vr_anti_cruce,                         $idmov_ban_caja,$new_id)"; 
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

														
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$nuevo_saldo WHERE                          id_movcliente=$id_mov_cliente"; 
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

														$this->guardar_movimiento_caja($new_id,$tot_antic,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
														if($tipo_venta == 6){
															
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$vr_anti_cruce                           WHERE id_t=$new_id"; 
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

														$tot_anticipo += $vr_anti_cruce;
													}
												}
											}
											break;
										case 8:
											if(isset($data["notas_credito"])){
												$lista_notas = $data["notas_credito"]["notas"];
												$tot_notas=0;
												foreach($lista_notas as $nota){
													$tot_nota = (isset($nota["asignado"])) ? (int)$nota["asignado"] : 0;
													if($tot_nota > 0){
														$idnota = $nota["id_mov"];
														$sernota = $nota["serial"];
														$salnota = $nota["saldo"];
														$new_saldo = ((int)$nota["saldo"] - $tot_nota);

														
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,                           medio_pago_operador,monto,operador_name) VALUES($new_id,$medio,$idnota,$tot_nota,                         '$sernota')"; 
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

														
     $nm_select = "UPDATE $db_name.notas_credito SET saldo=$new_saldo WHERE idnota=$idnota and                          serial='$sernota' and saldo=$salnota"; 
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

														 
      $nm_select = "SELECT mov_cli FROM $db_name.notas_credito WHERE idnota=$idnota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnot = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsnot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnot = false;
          $this->dsnot_erro = $this->Db->ErrorMsg();
      } 
;
														if(!empty($this->dsnot )){

															
     $nm_select = "UPDATE $db_name.mov_cliente SET saldo_anticipo=$new_saldo                            WHERE id_movcliente=".$this->dsnot[0][0] ; 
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

															$this->guardar_movimiento_caja($new_id,$tot_nota,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c);
															if($tipo_venta == 6){
																
     $nm_select = "UPDATE $db_name.factura_caja SET estado = 4, saldo_credito=saldo_credito-$tot_nota                             WHERE id_t = $new_id"; 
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
														$tot_notas += $tot_nota;                      
													}
												}
											}
											break;
										default:
											if($tipo_venta != 6){
												
     $nm_select = "INSERT INTO $db_name.factura_detalle_pago(id_factura,medio_pago,medio_pago_operador,                     monto,operador_name) VALUES($new_id,$medio,$operador,$monto-$tot_cambio,'EFECTIVO')"; 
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
												$this->guardar_movimiento_caja($new_id,$monto-$tot_cambio,$medio,$tipo_venta,$fecha_act,$cajapal,$db_name,$cc,$sub_c); 
											}
											break;
									}
								}
							}
						}

						 
      $nm_select = "SELECT saldo_credito FROM $db_name.factura_caja WHERE id_t=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cred = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cred[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cred = false;
          $this->ds_cred_erro = $this->Db->ErrorMsg();
      } 
;
						$sal_cr = (!empty($this->ds_cred )) ? $this->ds_cred[0][0] : 0;

						if($FEsave != 1){
							$this->actualizar_factura($new_id,$otrdsto2,$db_name,$emp,$usr_matriz);
							$this->guardar_movimiento_cliente($fecha_ven,$cliente_id,$tipo_venta,$new_id,$tot,$fecha_act,$db_name);
							
     $nm_select = "UPDATE $db_name.solicitud_cupo_cliente SET adicion=0 where cliente=$cliente_id and adicion>0 and            estado=2 and date(fecha_soli)=CURDATE()"; 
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

							if($tipo_venta == 5){
								$formulario_venta = $this->detalles_formulario($db_name,16);
								$tipo_formulario=16;
							}else{

								$formulario_venta = $this->detalles_formulario($db_name,2);
								$tipo_formulario=2;
							}

							if(!empty($cliente_cuenta) && $formulario_venta["existe"] == true ){
								$this->asientos_contables($new_id,$formulario_venta["fuente"],$tipo_formulario,$fecha_act,$db_name,$emp);
							}

							
							
							
							if($reserva == 0  and $tipventa != 1){
								$this->afectar_inventario($lista_articulos,$new_id,$cod,$data["tipo_venta"],$fecha_act,$db_name,$user,$emp,$cc,$sub_cc);
							}else{
								 
      $nm_select = "SELECT tipo_reserva FROM $db_name.reserva_producto WHERE cod='$codrsv'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tiporsv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tiporsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tiporsv = false;
          $this->tiporsv_erro = $this->Db->ErrorMsg();
      } 
;
								$rsvaut = (!empty($this->tiporsv )) ? $this->tiporsv[0][0] : 0;
								if($rsvaut ==2  and $tipventa != 1){
									
									$this->afectar_inventario($lista_articulos,$new_id,$cod,$data["tipo_venta"],$fecha_act,$db_name,$user,$emp,$cc,$sub_cc);
									$reserva = 0;
								}
								$reserva = ($reserva == 2) ? 0 : $reserva;
							}
							
							
							

							$this->sc_temp_cotiza_hotel='';

							if(in_array("Z",$func_ptv)){
								$today = date("Y-m-d H:i:s");
								$param_solicitud = [
									"fecha_hora" => "'$fecha_act'",
									"id_cajero" => $id_ptv_cajero,
									"documento" => $new_id,
									"estado" => 1,
									"observacion" => "'Solicitud automatica para serializar la factura $cod'",
									"subcentro" => $sub_cc,
									"id_ptv" => $id_ptv
								];
								$this->generar_solicitud_seriales($param_solicitud,$lista_articulos,$db_name);
							}         

							 
      $nm_select = "SELECT id FROM $db_name.config_sms 
          WHERE FIND_IN_SET($cc,ccosto) > 0 AND tipo_vta IN (0,$tipo_venta) AND FIND_IN_SET($tipcl,tipo_cli) > 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipxn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tipxn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipxn = false;
          $this->tipxn_erro = $this->Db->ErrorMsg();
      } 
;

							if((!empty($this->tipxn )) and strlen($tlf)==10){
								 
      $nm_select = "SELECT nomcomercial FROM $db_name.empresa_matriz WHERE 1 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->tipx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipx = false;
          $this->tipx_erro = $this->Db->ErrorMsg();
      } 
;
								$rsvaut = (!empty($this->tipx )) ? $this->tipx[0][0] : '';
								$cctl =''; $ccnm='';
								 
      $nm_select = "SELECT razonsocial, telempresa FROM $db_name.centrocostos WHERE codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cc_inf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->cc_inf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cc_inf = false;
          $this->cc_inf_erro = $this->Db->ErrorMsg();
      } 
;
								if(!empty($this->cc_inf )){
									if(!empty($this->cc_inf[0][1])){
										$ccnm = ", en ".$this->cc_inf[0][0]; 
									}
									if(!empty($this->cc_inf[0][0])){
										$cctl = ". Inquietudes Tel: ".$this->cc_inf[0][1];       
									}
								}
								if($aplp){
									 
      $nm_select = "SELECT SUM(puntos) FROM $db_name.puntos_fidelizacion WHERE cliente=$cliente_id 
              AND CURDATE() <= vence"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ptscli = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ptscli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ptscli = false;
          $this->ptscli_erro = $this->Db->ErrorMsg();
      } 
;
									if(!empty($this->ptscli )) {
										$cctl = ". Puntos de Fidelizacion: ".$this->ptscli[0][0].$cctl;
									}   
								}

								$ccmsg="$rsvaut. Le informa compra $ccnm por valor de $ $tot, Factura #: $cod, Fec: $fecha_act $cctl";
								$this->sms_envio($tlf,$ccmsg,$new_id,$tipo_formulario);
							}
						}

						if($FEH){
							$EACT = ['send_dian' => $env_dian, 'send_email'  =>  true];
							$url2 = "https://api.dataico.com/direct/dataico_api/v2/invoices";

							$ch   = curl_init($url2);
							$data2 = array(
								'actions'  => $EACT,
								'invoice'  => $Efactura
							);
							$payload = json_encode($data2,JSON_UNESCAPED_UNICODE);
							curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
							curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json','auth-token:'.$tokkpa));
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
							$resultadoss = json_decode(curl_exec($ch),true);
							$codcurl = curl_getinfo($ch, CURLINFO_HTTP_CODE);
							curl_close($ch);
						}else{
							$resultadoss = NULL;
						}

						 
      $nm_select = "SELECT COUNT(id_factura) FROM $db_name.factura_detalle_caja WHERE id_factura=$new_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rows = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_rows[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rows = false;
          $this->ds_rows_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty($this->ds_rows )){
							if($this->ds_rows[0][0] == $num_reg){
								$complete = true;
							}else{
								$complete = false;
							}
						}else{
							$complete = false;
						}
					}else{
						$inserte = false;
					}

					$mensajj = '';
					if($FEH){
						$tpfv = (empty($ctg_fec)) ? 1 : 4;
						$coddian = $codcurl;
						if(!empty($resultadoss) and ($coddian == 200 or $coddian == 201)){

							$rpstdian = ($resultadoss["dian_status"] != "DIAN_ACEPTADO" and $ambiente2 == "PRODUCCION") ? 1 : 2;
							$cufee= $resultadoss["cufe"];  
							$qrr  = $resultadoss["qrcode"]; 
							$hashh= $resultadoss["uuid"]; 
							$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE); $xmll = str_replace("'","",$xmll);
							$rsp2 = ($rpstdian == 1) ? str_replace("'","",json_encode($resultadoss,JSON_UNESCAPED_UNICODE)) : '';

							if(!empty($nfel_doc)){
								
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo in (1,4) and estado=3 and factura = '$cod' "; 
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
							
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,cufe_cude,hash,qr,datos,tipocufe,             estado,fta,client) VALUES ($tpfv,'$cod','$coddian','$cufee','$hashh','$qrr','$xmll','$rsp2',$rpstdian,$new_id,$cliente_id)"; 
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

							$resultadoss = '';


						}elseif(!empty($resultadoss)){

							$msgg='';
							if(is_array($resultadoss['errors'])){
								foreach( $resultadoss['errors'] as $value){ $msgg .= $value["error"].PHP_EOL;}
							}else{
								$msgg = (!empty($resultadoss['errors'])) ? $resultadoss['errors'] : "";
							}

							$xmll  = json_encode($Efactura,JSON_UNESCAPED_UNICODE);
							$xmll2 = str_replace("'","",json_encode($resultadoss,JSON_UNESCAPED_UNICODE));
							$msgg  = str_replace("'","",$msgg);

							if(!empty($nfel_doc)){
								
     $nm_select = "DELETE FROM $db_name.factura_dian WHERE tipo in (1,4) and estado=3 and factura = '$cod' "; 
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
							
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,datos,tipocufe,mensaje,estado,fta,client)            VALUES ($tpfv,'$cod','$coddian','$xmll','$xmll2','$msgg',1,$new_id,$cliente_id)"; 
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

							$inserte = false;

							$tipp = ($tipo_venta == 5) ? 16 : 2;
						}else{

							$inserte = false;

							$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);
							
     $nm_select = "INSERT INTO $db_name.factura_dian (tipo,factura,cod_dian,datos,mensaje,estado,fta,client)            VALUES ($tpfv,'$cod','500','$xmll','Error Interno En Web Service',1,$new_id,$cliente_id)"; 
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

							$tipp = ($tipo_venta == 5) ? 16 : 2;
						}
					}else{
						
						$xmll = json_encode($Efactura,JSON_UNESCAPED_UNICODE);  
						
     $nm_select = "UPDATE $db_name.datos_factura SET dian='$xmll' WHERE factura='$cod'"; 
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
					
					if($tipventa == 1 and $FEsave != 1){
						
     $nm_select = "UPDATE $db_name.remisiones SET estado=2,coti_para_fact=2,factura=$new_id WHERE estado!=2  						and (select sum(d.facturar) from $db_name.remisiones_detalle d where d.id_cotizacion=id_t)=0"; 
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


					if(isset($this->ds_cajero[0][5]) and ($tipo_venta == 5)){
						if($this->ds_cajero[0][5] == 2){
							$params = [
								"id_fact" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $nit_digito;
							$data["cc_nombre"] = $cc_nombre;
							$data["cc_direccion"] = $cc_direccion;
							$data["cc_tel"] = $cc_tel;
							$data["cc_correo"] = $cc_correo;
							$data["cc_municipio"] = $cc_mun;
							$data["cc_departamento"] = $cc_dep;
							$data["caja"] = $pvt_caja;
							$data["cajero"] = $pvt_cajero;
							$data["fecha_actual"] = $fecha_act;
							$data["codigo_fac"] = $cod;
							$data["cc_matriz"] = $cc_matriz;
							$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
							$data["saldo"] = 0;

							 
      $nm_select = "SELECT nit_oculto, razon_oculto FROM $db_name.centrocostos AS CC where codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->evado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->evado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->evado = false;
          $this->evado_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->evado )){
								if(!empty($this->evado[0][1])){
									$data["r_social"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}



							$params = [
								"id_cot" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete,  
								"factura" => $factura, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
						}
					}

					if(isset($this->ds_cajero[0][12]) and ($tipo_venta == 6)){
						if($this->ds_cajero[0][12] == 2){
							$params = [
								"id_fact" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
						}else{

							$data["resolucion"] = $resolucion;
							$data["nit"] = $nit_digito;
							$data["cc_nombre"] = $cc_nombre;
							$data["cc_direccion"] = $cc_direccion;
							$data["cc_tel"] = $cc_tel;
							$data["cc_correo"] = $cc_correo;
							$data["cc_municipio"] = $cc_mun;
							$data["cc_departamento"] = $cc_dep;
							$data["caja"] = $pvt_caja;
							$data["cajero"] = $pvt_cajero;
							$data["fecha_actual"] = $fecha_act;
							$data["codigo_fac"] = $cod;
							$data["cc_matriz"] = $cc_matriz;
							$data["cc_regimen"] = $cc_matriz_regimen."".$cc_matriz_clase;
							$data["saldo"] = $saldo_f;

							 
      $nm_select = "SELECT nit_oculto, razon_oculto FROM $db_name.centrocostos as CC where codigoempresa=$cc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->evado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->evado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->evado = false;
          $this->evado_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty($this->evado )){
								if(!empty($this->evado[0][1])){
									$data["r_social"] = $this->evado[0][1];  
								}
								if(!empty($this->evado[0][0])){
									$data["nit"] = $this->evado[0][0];       
								}
							}
							
						

							$params = [
								"id_cot" => $new_id, 
								"codigo" => $cod, 
								"inserted" => $inserte, 
								"complete" => $complete, 
								"factura" => $factura, 
								"FE" => $Efactura, 
								"mensaje" => $mensajj,
								"REE" => $resultadoss
							];
							
						}
					}
					if($FEsave == 1){
						
     $nm_select = "UPDATE $db_name.factura_caja SET estado=2 WHERE id_t=$new_id"; 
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
					$params = ["inserted" => false, "mensaje" => $mensajj];
				}
				
			break;

	}
	
	$returnData = $params;
	
} else {
	$returnData = msg(0, 401, "Unauthorized");
}

echo json_encode($returnData);
if (isset($this->sc_temp_cotiza_hotel)) {$_SESSION['cotiza_hotel'] = $this->sc_temp_cotiza_hotel;}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off'; 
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
function actualizar_fact_result($idfact, $dsct_gen)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_matriz'])) {$_SESSION['usr_matriz'] = "";}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro']='off';

 
      $nm_select = "select autoretenedor_cree from empresa_matriz where codigoempresa =$this->sc_temp_usr_matriz "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $empcree = array();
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
                        $empcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $empcree = false;
          $empcree_erro = $this->Db->ErrorMsg();
      } 
;
$resu_cree=$empcree[0][0];

if($resu_cree==0){
	 
      $nm_select = "select ((subtotal-dscto)*(select (porcentaje/100) from tipo_retenciones where id=(select retencion_cree from 			empresa where codigoempresa=$this->sc_temp_usr_empresa))) from factura_caja where id_t = $idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsval = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsval[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsval = false;
          $dsval_erro = $this->Db->ErrorMsg();
      } 
;
	$valor_cree= (!empty($dsval ) and $dsval[0][0] != NULL) ? $dsval[0][0] : 0;
}else{
	$valor_cree=0;
}
$valor_pp=0; 

 
      $nm_select = "select COALESCE(SUM(ivaobs+incobs+otrobs),0) from factura_detalle_caja where id_factura=$idfact and gratis=3"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $obseq = array();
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
                        $obseq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $obseq = false;
          $obseq_erro = $this->Db->ErrorMsg();
      } 
;
$otrodescuentosiniva=round($obseq[0][0],2)+$dsct_gen;
$otrodescuentoconiva=0;
 
      $nm_select = "select COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0), COALESCE(SUM(precio_venta*cant),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja where id_factura=$idfact and ivaobs=0 and (select impuesto_bolsa from grupo where idgrupo=grupo_art)=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
$sin_iva=$dssiniva[0][0];
$valor_brutosiniva=$dssiniva[0][1];
$mcia_inv_cpsiniva=$dssiniva[0][3];

 
      $nm_select = "select COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0), COALESCE(SUM(pre_real/porbase),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from factura_detalle_caja where id_factura=$idfact and ivaobs>0 and (select impuesto_bolsa from grupo where idgrupo=grupo_art)=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
$con_iva=$dsconiva[0][0];
$valor_brutoconiva=$dsconiva[0][1];
$mcia_inv_cpiva=$dsconiva[0][3];

 
      $nm_select = "select SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),SUM(pre_real-ivaobs),sum(dscto_siniva_venta),SUM((cant*precio_venta)), sum(iva_valor) from factura_detalle_caja where id_factura=$idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsdata = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsdata[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsdata = false;
          $dsdata_erro = $this->Db->ErrorMsg();
      } 
;

$sub_total_base= ($dsdata[0][1]);
$valor_base_rete=($dsdata[0][0]);	
$valorbruto=($dsdata[0][1]); 
$ddtot = ($dsdata[0][2]);
$subbtot = ($dsdata[0][3]);
$ivator = ($dsdata[0][4]);


     $nm_select = "UPDATE factura_caja SET  valor_iva=$ivator,subtotal=$subbtot,dscto=$ddtot ,base=$valor_brutoconiva ,base_sin_iva=$sin_iva, valor_bruto=$valorbruto, base_calculo= $valor_base_rete, base_con_iva=$con_iva, bruto_sin_iva=$valor_brutosiniva,  otros_dscto_excento=$otrodescuentosiniva, otros_dscto_gravado= $otrodescuentoconiva, costo_mcia_gravada=$mcia_inv_cpiva, costo_mcia_excenta=$mcia_inv_cpsiniva, costo_inv_gravado=$mcia_inv_cpiva,costo_inv_excenta=$mcia_inv_cpsiniva,cree=$valor_cree,descuento_pronto=$valor_pp  WHERE id_t = $idfact"; 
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
if (isset($this->sc_temp_usr_matriz)) {$_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function actualizar_factura($idfact, $dsct_gen, $db, $usr_empresa, $usr_matriz)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT autoretenedor_cree FROM $db.empresa_matriz WHERE codigoempresa = $usr_matriz "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $empcree = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $empcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $empcree = false;
          $empcree_erro = $this->Db->ErrorMsg();
      } 
;
$resu_cree=$empcree[0][0];

if($resu_cree==0){
	 
      $nm_select = "SELECT ((subtotal-dscto)*(SELECT (porcentaje/100) FROM $db.tipo_retenciones WHERE id=(select retencion_cree FROM $db.empresa WHERE codigoempresa=$usr_empresa))) FROM $db.factura_caja WHERE id_t = $idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsval = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsval[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsval = false;
          $dsval_erro = $this->Db->ErrorMsg();
      } 
;
	$valor_cree= (!empty($dsval ) and $dsval[0][0] != NULL) ? $dsval[0][0] : 0;
}else{
	$valor_cree=0;
}
$valor_pp=0; 

 
      $nm_select = "select COALESCE(SUM(ivaobs+incobs+otrobs),0) from $db.factura_detalle_caja where id_factura=$idfact and gratis=3"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $obseq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $obseq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $obseq = false;
          $obseq_erro = $this->Db->ErrorMsg();
      } 
;
$otrodescuentosiniva=round($obseq[0][0],2)+$dsct_gen;
$otrodescuentoconiva=0;
 
      $nm_select = "SELECT COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0), COALESCE(SUM(precio_venta*cant),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from $db.factura_detalle_caja where id_factura=$idfact and ivaobs=0 and (select impuesto_bolsa from $db.grupo where idgrupo=grupo_art)=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
$sin_iva=$dssiniva[0][0];
$valor_brutosiniva=$dssiniva[0][1];
$mcia_inv_cpsiniva=$dssiniva[0][3];

 
      $nm_select = "select COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0), COALESCE(SUM(pre_real/porbase),0), COALESCE(sum(cant*dscto_apli),0), COALESCE(SUM(cant*vr_costopromedio),0) from $db.factura_detalle_caja where id_factura=$idfact and ivaobs>0 and (select impuesto_bolsa from $db.grupo where idgrupo=grupo_art)=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
$con_iva=$dsconiva[0][0];
$valor_brutoconiva=$dsconiva[0][1];
$mcia_inv_cpiva=$dsconiva[0][3];

 
      $nm_select = "select SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),SUM(pre_real-ivaobs) from $db.factura_detalle_caja where id_factura=$idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsdata = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsdata[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsdata = false;
          $dsdata_erro = $this->Db->ErrorMsg();
      } 
;

$sub_total_base= ($dsdata[0][1]);
$valor_base_rete=($dsdata[0][0]);	
$valorbruto=($dsdata[0][1]); 


     $nm_select = "UPDATE $db.factura_caja SET  base=$valor_brutoconiva ,base_sin_iva=$sin_iva, valor_bruto=$valorbruto, base_calculo= $valor_base_rete, base_con_iva=$con_iva, bruto_sin_iva=$valor_brutosiniva,  otros_dscto_excento=$otrodescuentosiniva, otros_dscto_gravado= $otrodescuentoconiva, costo_mcia_gravada=$mcia_inv_cpiva, costo_mcia_excenta=$mcia_inv_cpsiniva, costo_inv_gravado=$mcia_inv_cpiva,costo_inv_excenta=$mcia_inv_cpsiniva,cree=$valor_cree,descuento_pronto=$valor_pp  WHERE id_t = $idfact"; 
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function afectar_inventario($articulos, $new_id, $cod, $tipo_venta, $feccha, $db, $usr_login, $usr_empresa, $usr_centro, $usr_subcentro)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
foreach($articulos as $arti){
	
	$edh = ($arti->equv > 0) ? ($arti->equv) : 1;
	$codart=$arti->id_art;
	$articat=($arti->tot_cant*-1) * $edh;
	
	 
	 
      $nm_select = "SELECT es_equivalente FROM $db.articulo WHERE idarticulo = ".$arti->id_art; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_es_equiv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_es_equiv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_es_equiv = false;
          $ds_es_equiv_erro = $this->Db->ErrorMsg();
      } 
;
	
	if ($ds_es_equiv[0][0] != 1) {
		
		$cent = $usr_centro;
		$subcent = $usr_subcentro;
		$usrlog = $usr_login;
		$linean = $usr_empresa;
		 
      $nm_select = "SELECT control_inv FROM $db.grupo WHERE idgrupo=(SELECT grupo FROM $db.articulo WHERE idarticulo=$codart)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cont = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cont = false;
          $ds_cont_erro = $this->Db->ErrorMsg();
      } 
;
		$ctrinv=$ds_cont[0][0];
		if($ctrinv==0){

			$costoprom =$this->buscar_costo_promedio($db,$codart,$usr_centro,1);
			$costopromniif =$this->buscar_costo_promedio($db,$codart,$usr_centro,8);

			$this->exiistencia($tipo_venta,$cent,$codart,$new_id,$articat,$costoprom,$usrlog,$linean,1,$cod,$subcent,$feccha,
						$costopromniif,'',$db);
			
		}
		
	} else {
		 
      $nm_select = "SELECT idarticuloequiv, cantidad FROM $db.articulo_equivalente WHERE id_articulo = ".$arti["id_art"]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_equivalente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_equivalente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_equivalente = false;
          $ds_equivalente_erro = $this->Db->ErrorMsg();
      } 
;
		
		if (!empty($ds_equivalente )) {
			
			foreach ($ds_equivalente  as $equival) {
				
				$codart = $equival[0];
				$articat = (($arti->tot_cant * $equival[1]) * -1);

				$cent = $usr_centro;
				$subcent = $usr_subcentro;
				$usrlog = $usr_login;
				$linean = $usr_empresa;
				 
      $nm_select = "SELECT control_inv FROM $db.grupo WHERE idgrupo=(SELECT grupo FROM $db.articulo WHERE idarticulo=$codart)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cont = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cont = false;
          $ds_cont_erro = $this->Db->ErrorMsg();
      } 
;
				$ctrinv=$ds_cont[0][0];

				if($ctrinv==0) {

					$costoprom =$this->buscar_costo_promedio($db,$codart,$usr_centro,1);
					$costopromniif =$this->buscar_costo_promedio($db,$codart,$usr_centro,8);

					$this->exiistencia($tipo_venta,$cent,$codart,$new_id,$articat,$costoprom,$usrlog,$linean,1,$cod,$subcent,$feccha,
								$costopromniif,'',$db);
					

				}
				
			}
		}
		
	}
	
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function anula_factura($new_id2, $tipp, $fech, $mov)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  

     $nm_select = "UPDATE factura_caja SET estado=2 WHERE id_t=$new_id2"; 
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

     $nm_select = "DELETE FROM caja WHERE tipo_mov=$mov and factura=$new_id2"; 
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

     $nm_select = "DELETE FROM mov_cliente WHERE tipo=$mov and factura=$new_id2"; 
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

     $nm_select = "DELETE FROM existencia_x_cc WHERE tipo_mov = $mov and documento=$new_id2"; 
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

     $nm_select = "DELETE FROM asientos WHERE fecha_asiento=date('$fech') and tipo_movimiento=$tipp and iddocumento=$new_id2"; 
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
 
      $nm_select = "SELECT medio_pago,monto,medio_pago_operador FROM factura_detalle_pago WHERE id_factura=$new_id2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_med = array();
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
                        $ds_med[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_med = false;
          $ds_med_erro = $this->Db->ErrorMsg();
      } 
;

$contar1=count($ds_med );
for($a=0;$a<$contar1;$a++){

	$medi=$ds_med[$a][0];
	$monto=$ds_med[$a][1];
	$id_docu=$ds_med[$a][2];

	 
      $nm_select = "select tipo_medio from medios_pago where id_medio=$medi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_medios = array();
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
                        $ds_medios[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_medios = false;
          $ds_medios_erro = $this->Db->ErrorMsg();
      } 
;
	$tipomedio=$ds_medios[0][0];

	switch ($tipomedio){
		case 7:
			 
      $nm_select = "SELECT id,id_mov_cliente FROM cruce_anticipos WHERE id_fact=$new_id2 and vr_anti_cruce=$monto 
			and idmov_ban_caja=$id_docu"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ant = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ant[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ant = false;
          $ds_ant_erro = $this->Db->ErrorMsg();
      } 
;
			$ide=$ds_ant[0][0];
			$climov=$ds_ant[0][1];
			
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=(saldo_anticipo+$monto) where id_movcliente=$climov"; 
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
			
     $nm_select = "DELETE FROM cruce_anticipos WHERE id=$ide"; 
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
		case 8:
			
     $nm_select = "UPDATE notas_credito SET saldo=(saldo+$monto) where idnota=$id_docu"; 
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
			 
      $nm_select = "SELECT mov_cli FROM notas_credito WHERE idnota=$id_docu"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsnot = array();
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
                        $dsnot[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsnot = false;
          $dsnot_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($dsnot )){
				
     $nm_select = "UPDATE mov_cliente SET saldo_anticipo=saldo_anticipo+$monto WHERE id_movcliente=".$dsnot[0][0] ; 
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
			break;
		case 2: 
			 
      $nm_select = "select COALESCE(sum(valor_movimiento),0),COALESCE(cuenta,0) from movimientos_cuentas_bancarias 
			where documento=$new_id2 and tipo_mov=$mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_mb = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_mb[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_mb = false;
          $ds_mb_erro = $this->Db->ErrorMsg();
      } 
;
			$this->act_saldo_cuenta_bancaria($ds_mb[0][1],($ds_mb[0][0]*-1));
			
     $nm_select = "DELETE FROM movimientos_cuentas_bancarias where documento=$new_id2 and tipo_mov=$mov"; 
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
		case 4: 
			 
      $nm_select = "select COALESCE(sum(valor_movimiento),0),COALESCE(cuenta,0) from movimientos_cuentas_bancarias 
			where documento=$new_id2 and tipo_mov=$mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_mb = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_mb[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_mb = false;
          $ds_mb_erro = $this->Db->ErrorMsg();
      } 
;
			$this->act_saldo_cuenta_bancaria($ds_mb[0][1],($ds_mb[0][0]*-1));
			
     $nm_select = "DELETE FROM movimientos_cuentas_bancarias where documento=$new_id2 and tipo_mov=$mov"; 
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function asientos_contables($id_fact, $fuente, $movimiento_inv, $fecha_acc, $db, $usr_empresa)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$momento_actual=$fecha_acc;


 
      $nm_select = "SELECT doc_factura,ROUND(retefuente,2),ROUND(reteiva,2),ROUND(reteica,2),base,dscto,base_con_iva,(valor_iva),valor_neto,flete,
bruto_sin_iva,cliente,centrocost,doc_factura,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado,costo_inv_excenta,cree,descuento_pronto,subcentro,(SELECT COALESCE(SUM(monto),0) FROM $db.factura_detalle_pago WHERE id_factura=$id_fact AND medio_pago=5),(SELECT COALESCE(SUM(monto),0) FROM $db.factura_detalle_pago WHERE id_factura=$id_fact AND medio_pago=6),(subtotal-dscto),comision_bancaria,total_adm,total_imp,total_uti,iva_aiu,(SELECT iva_aiu FROM $db.clientes WHERE id_cliente=cliente),(SELECT (IF(exento_iva = 1 OR (aplica_aiu=1 and compra_aiu=0), 1, 0)) FROM $db.clientes WHERE id_cliente=cliente),impo_consumo,impo_consumo2,ajuste,id_ptv,(SELECT COALESCE(SUM(monto),0) FROM $db.factura_detalle_pago WHERE id_factura=$id_fact AND medio_pago IN (SELECT id_medio FROM $db.medios_pago 
 WHERE tipo_medio=3)),mandante,aux_sub,subtotal,tipo_cuenta FROM $db.factura_caja WHERE id_t=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsvta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsvta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsvta = false;
          $dsvta_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "SELECT * FROM $db.detalle_tcuenta_tmovimiento WHERE id_master =(SELECT id FROM $db.relacion_tcuenta_tmovimiento WHERE tipo_cuenta=(SELECT tipo_cuenta FROM $db.factura_caja WHERE id_t=$id_fact) AND movimiento=$movimiento_inv) AND (cuenta_contable <> 0 OR cuenta_nif_deb <>0 OR cuenta_nif_cre <>0 OR cuenta_trib_deb <>0 OR cuenta_trib_cre <>0) ORDER BY interfaz ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds = false;
          $ds_erro = $this->Db->ErrorMsg();
      } 
;


$resuliva=$dsvta[0][35]; 


$iden_mov=$dsvta[0][0];
$prove_causa=$dsvta[0][11];
$sede=$dsvta[0][12];
$sub_centro=$dsvta[0][25];
$observ='Fact - '.$dsvta[0][13];
 
      $nm_select = "SELECT t.id FROM $db.terceros as t WHERE TRIM(t.identificacion)=(SELECT TRIM(c.identificacion) FROM $db.clientes as c WHERE c.id_cliente=$prove_causa) limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstercero = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstercero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstercero = false;
          $dstercero_erro = $this->Db->ErrorMsg();
      } 
;
$prov=(!empty($dstercero[0][0])) ? $dstercero[0][0] : 0;
$prov_cree=(!empty($dstercero[0][0])) ? $dstercero[0][0] : 0;
$ptvcta=$dsvta[0][39];
$tipo_ct=$dsvta[0][44];

if($dsvta[0][42]>0){
	$sub_consumo=$dsvta[0][42];
	 
      $nm_select = "SELECT id_sede FROM $db.empresa_subcentrocosto WHERE id=$sub_consumo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dcon = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dcon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dcon = false;
          $dcon_erro = $this->Db->ErrorMsg();
      } 
;
	$sede_consumo=$dcon[0][0];
}



 
      $nm_select = "SELECT total_concepto,rete_fuente,iva_rete,indu_come,iva,porce_iva_modelo FROM $db.tipo_cuenta WHERE id_t=(SELECT tipo_cuenta FROM $db.factura_caja WHERE id_t=$id_fact)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ret = false;
          $ds_ret_erro = $this->Db->ErrorMsg();
      } 
;
$tot_con=$ds_ret[0][0];
$retefuente_cuenta=$ds_ret[0][1];
$reteiva_cuenta=$ds_ret[0][2];
$reteica_cuenta=$ds_ret[0][3];
$asiento_iva_cuenta=$ds_ret[0][4];
$cta_iva_modelo=$ds_ret[0][5];

 
      $nm_select = "SELECT COALESCE(cta_contable,0) FROM $db.tabla_iva WHERE id=$reteiva_cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_retiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_retiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_retiva = false;
          $ds_retiva_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty ($ds_retiva )){
	$cta_iva=$this->traer_cuenta_puc($db,$ds_retiva[0][0]);
}
else{
	$cta_iva=0;
}
 
      $nm_select = "SELECT COALESCE(cta_contable,0) FROM $db.tabla_otros_impuestos WHERE id=$reteica_cuenta"; 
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

if(!empty ($ds_reteica )){
	$cta_ica=$this->traer_cuenta_puc($db,$ds_retica[0][0]);
}
else{
	$cta_ica=0;
}

 
      $nm_select = "SELECT COALESCE(cta_contable,0) FROM $db.tabla_iva WHERE id=$cta_iva_modelo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivamodelo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivamodelo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivamodelo = false;
          $ds_ivamodelo_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($ds_ivamodelo )){
	$cta_modeloiva=$this->traer_cuenta_puc($db,$ds_ivamodelo[0][0]);
}
else{
	$cta_modeloiva=0;
}

 
      $nm_select = "SELECT cta_contable FROM $db.tipo_retenciones WHERE id = $retefuente_cuenta "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsrt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsrt = false;
          $dsrt_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($dsrt )){
	$cta_retefuentenew=$this->traer_cuenta_puc($db,$dsrt[0][0]);
}
else{
	$cta_retefuentenew=0;
}


if((!empty($ds ) and ($prov != 0))){

	$contar = count($ds );
	if($movimiento_inv==16){

		for($i=0;$i<$contar;$i++){
			$dato=$ds[$i][2];
			$cta=$this->traer_cuenta_puc($db,$ds[$i][3]);
			$tipo=$ds[$i][4];
			$cta_nif_deb= $ds[$i][6];
			$cta_nif_cre=$ds[$i][7];

			$cta_tribu_deb=$this->traer_cuenta_puc($db,$ds[$i][8]);
			$cta_tribu_cre=$this->traer_cuenta_puc($db,$ds[$i][9]);

			$tribu_por=$ds[$i][10]/100;

			$change_sub=$ds[$i][11];
			if($change_sub==1 and $dsvta[0][42]>0 ){
				$sub_centro=$sub_consumo;	
				$sede=$sede_consumo;
			}else{
				$sede=$dsvta[0][12];
				$sub_centro=$dsvta[0][25];
			}


			switch($dato){
				case 141:
					 
      $nm_select = "SELECT regimen FROM $db.clientes WHERE id_cliente=$prove_causa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rt = false;
          $ds_rt_erro = $this->Db->ErrorMsg();
      } 
;	
					$regimen_cli_new=$ds_rt[0][0];

					if($cta_retefuentenew<>0){
						$cta=$cta_retefuentenew;
					}		
					if(($cta<>0))
					{
						$retcero=$dsvta[0][1];
						if($tot_con==1){
							if($retcero > 0){
								$result_natu=$this->debito_credito($tipo,$dsvta[0][1]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
															  $retefuente_cuenta,$dato,NULL,NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
							}else{
								if($regimen_cli_new==5){
									$prov_matriz=$this->tercero_empresa_matriz($db);
									$result_rete_total=$this->calcular_retencion_totales($tipo_ct,($dsvta[0][4]+
																							$dsvta[0][14]-$dsvta[0][5]),$db);
									$result_natu=$this->debito_credito($tipo,$result_rete_total);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
										$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],
																  $result_natu[1],$sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 												$sub_centro, NULL, $id_fact, NULL, $retefuente_cuenta, $dato, NULL, NULL, NULL, 
																  ($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));

									 
      $nm_select = "SELECT * FROM $db.detalle_tcuenta_tmovimiento WHERE id_master =(SELECT 
									id FROM $db.relacion_tcuenta_tmovimiento WHERE tipo_cuenta=(SELECT tipo_cuenta FROM 																	$db.factura_caja WHERE id_t=$id_fact) AND movimiento=$movimiento_inv) AND interfaz=468 AND 
									(cuenta_contable <>0 OR cuenta_nif_deb <>0 OR cuenta_nif_cre <>0 OR cuenta_trib_deb <>0 OR cuenta_trib_cre <>0)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rst = false;
          $ds_rst_erro = $this->Db->ErrorMsg();
      } 
;

									$dato_rst=$ds_rst[0][2];
									$cta_rst=$this->traer_cuenta_puc($db,$ds_rst[0][3]);
									$tipo_rst=$ds_rst[0][4];

									$result_natu_ret=$this->debito_credito($tipo_ret,$result_rete_total);
									if(($result_natu_ret[0]<>0) or ($result_natu_ret[1]<>0))				
										$this->insertar_asiento_contable($db,$momento_actual,$cta_rst,$observ,$result_natu_ret[0],
																  $result_natu_ret[1],$sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 											$sub_centro, NULL, $id_fact, NULL, $retefuente_cuenta, $dato_rst, NULL, NULL, NULL, 
																  ($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
								}
							}
						}else{
							if($retcero > 0){
								$this->retefuente_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$id_fact,
														$momento_actual,$sub_centro,$dato,$db);
							}else{
								if($regimen_cli_new==5){
									$prov_matriz=$this->tercero_empresa_matriz($db);
									$this->retefuente_asientos_vta($tipo, $observ, $sede, $prov_matriz, $iden_mov, $fuente,$movimiento_inv, $id_fact, $momento_actual,$sub_centro,$dato,5,$db);

								}
							}
						}


					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}
					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 142:

					if($cta_iva<>0){
						$cta=$cta_iva;
					}		
					if($cta<>0)
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][2]);  
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
								 $sede,$prov, $iden_mov, $fuente, $movimiento_inv, 1,$sub_centro, NULL, $id_fact, $reteiva_cuenta,
													  NULL,$dato,NULL,NULL,NULL,$dsvta[0][7]);
					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}




					break;

				case 143:

					if($cta_ica<>0){
						$cta=$cta_ica;
					}
					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][3]); 
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
										 $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteica_cuenta,NULL,$dato,
													  $reteica_cuenta,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 144:
					if(($cta<>0))
					{
						if($asiento_iva_cuenta==1 and $dsvta[0][43]>0){
							$result_natu=$this->debito_credito($tipo,$dsvta[0][43]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][43]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][43]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][43]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][43]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 145:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][5]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 146:
					if(($cta<>0))
					{

						if($asiento_iva_cuenta==1 and $dsvta[0][4]>0){

							$result_natu=$this->debito_credito($tipo,($dsvta[0][4]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{
							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$db);
						}

					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,($dsvta[0][4]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,($dsvta[0][4]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,(($dsvta[0][4])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,(($dsvta[0][4])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}



					break;

				case 147:
					if($resuliva !=1){ 
						if(($cta<>0))
						{

							if($asiento_iva_cuenta==2){
								$this->iva_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
												 $id_fact,$momento_actual,$sub_centro,$dato,$db);
							}else{
								if($cta_modeloiva<>0){
									$cta=$cta_modeloiva;	

								}
								$result_natu=$this->debito_credito($tipo,$dsvta[0][7]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,
															  $cta_iva_modelo,NULL,NULL,NULL,NULL,NULL,($dsvta[0][4]-$dsvta[0][5])); 

							}

						}

						if(($cta_nif_deb<>0))
						{

							$result_natu_nif=$this->debito_credito(1,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

					}
					break;

				case 148:

					 
      $nm_select = "SELECT COALESCE(SUM(monto),0) FROM $db.factura_detalle_pago WHERE (SELECT tipo_medio FROM 				 						$db.medios_pago WHERE id_medio=medio_pago) = 1 AND id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pagoefec = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pagoefec[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pagoefec = false;
          $ds_pagoefec_erro = $this->Db->ErrorMsg();
      } 
;
					$total_efectivo = (!empty($ds_pagoefec )) ? $ds_pagoefec[0][0] : 0 ;

					if(($cta<>0))
					{

						 
      $nm_select = "SELECT p.cta_contable FROM $db.ptv as p WHERE p.id_ptv=$ptvcta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ptv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ptv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ptv = false;
          $ds_ptv_erro = $this->Db->ErrorMsg();
      } 
;
						if($ds_ptv[0][0] > 0 ){
							$cta=$this->traer_cuenta_puc($db,$ds_ptv[0][0]);
						}
						if($dsvta[0][41] > 0){
							$idmandante=$dsvta[0][41];
							 
      $nm_select = "SELECT t.id FROM $db.terceros as t WHERE TRIM(t.identificacion)=(SELECT 																TRIM(c.identificacion) FROM $db.clientes as c WHERE c.id_cliente=$idmandante) limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstman = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstman[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstman = false;
          $dstman_erro = $this->Db->ErrorMsg();
      } 
;

							$manda=$dstman[0][0];

							$result_natu=$this->debito_credito($tipo,$total_efectivo);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
										$sede, $manda, $iden_mov, $fuente, $movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{

							$result_natu=$this->debito_credito($tipo,$total_efectivo);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}							
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][8]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][8]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;
				case 149:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][9]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 150:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 151:

					if(($cta<>0))
					{
						if($asiento_iva_cuenta==1 and $dsvta[0][14] >0){

							$result_natu=$this->debito_credito($tipo,($dsvta[0][14]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{

							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$db);
						}
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,($dsvta[0][14]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,($dsvta[0][14]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,(($dsvta[0][14]))*$tribu_por);
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][14]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;



				case 152:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][15]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 153:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][16]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 154:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][17]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 155:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 156:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 157:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 158:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;



				case 159:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][24]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 160:

					 
      $nm_select = "SELECT d.monto,d.comision,d.reteiva,d.reteica,d.retefuente,d.medio_pago_operador 
					FROM $db.factura_detalle_pago d join $db.medios_pago m on (m.id_medio=d.medio_pago)
					WHERE m.tipo_medio IN (2,4) AND d.id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pagobank = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pagobank[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pagobank = false;
          $ds_pagobank_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_consig=count($ds_pagobank );

					if(!empty ($ds_pagobank )){
						for($s=0;$s<$contar_consig;$s++){	
							$monto_c=$ds_pagobank[$s][0];
							$comi_c=$ds_pagobank[$s][1];
							$reteiva_c=$ds_pagobank[$s][2];
							$reteica_c=$ds_pagobank[$s][3];
							$retefuente_c=$ds_pagobank[$s][4];
							$tarjeta_co=$ds_pagobank[$s][5];

							$arreglo_co=$this->buscar_rete_tarjeta($tarjeta_co,$db);

							if($arreglo_co[0] >0 ){
								$cta=$arreglo_co[0];

							}

							if(($cta<>0)){
								$result_natu=$this->debito_credito($tipo,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))); 						
								if(($result_natu[0]<>0) or ($result_natu[1]<>0)){
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,
															  $iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

								}
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c)));
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0))
							{

								$result_natu_nif=$this->debito_credito(2,($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c)));
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0))
							{
								$result_natu_trib=$this->debito_credito(1,(($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


							}

							if(($cta_tribu_cre<>0) )
							{
								$result_natu_trib=$this->debito_credito(2,(($monto_c-($comi_c+$reteiva_c+$reteica_c+$retefuente_c))*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}
					}

					 
      $nm_select = "SELECT d.monto,COALESCE((SELECT cuanta_contable FROM $db.cuentas_bancarias 
					WHERE id_cuenta = numero_tarjeta),'') FROM $db.factura_detalle_pago d JOIN $db.medios_pago m on (m.id_medio=d.medio_pago)
					WHERE m.tipo_medio = 6 AND d.id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pagobank2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pagobank2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pagobank2 = false;
          $ds_pagobank2_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_consig=count($ds_pagobank2 );

					if(!empty($ds_pagobank2 )){
						for($s=0;$s<$contar_consig;$s++){	
							$monto_c=$ds_pagobank2[$s][0];
							$cta =$ds_pagobank2[$s][1];

							if(($cta<>0)){
								$result_natu=$this->debito_credito($tipo,$monto_c); 	
								if(($result_natu[0]<>0) or ($result_natu[1]<>0)){
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
															  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,$monto_c);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0)){

								$result_natu_nif=$this->debito_credito(2,$monto_c);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0)){
								$result_natu_trib=$this->debito_credito(1,($monto_c*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_tribu_cre<>0)){
								$result_natu_trib=$this->debito_credito(2,($monto_c*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}	
					}
					break;

				case 205:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][26]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],
										$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 206:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][27]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 218:

					if($dsvta[0][29] > 0){	

						 
      $nm_select = "SELECT medio_pago_operador,comision FROM $db.factura_detalle_pago WHERE ((SELECT tipo_medio 
						FROM $db.medios_pago WHERE id_medio=medio_pago) = 2 or (SELECT tipo_medio FROM $db.medios_pago WHERE
						id_medio=medio_pago) = 4) AND id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_mec = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_mec[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_mec = false;
          $ds_mec_erro = $this->Db->ErrorMsg();
      } 
;

						$contar_tarjetac=count($ds_mec );

						if(!empty ($ds_mec ))
						{
							for($c=0;$c<$contar_tarjetac;$c++){
								$tarjetac=$ds_mec[$c][0];
								$comic=$ds_mec[$c][1];	

								$arreglo_c=$this->buscar_rete_tarjeta($tarjetac,$db);

								if($arreglo_c[1] >0 ){
									$prov=$arreglo_c[1];

								}

								if(($cta<>0)){
									$result_natu=$this->debito_credito($tipo,$comic);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))
										$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_deb<>0)){
									$result_natu_nif=$this->debito_credito(1,$comic);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}

								if(($cta_nif_cre<>0))
								{

									$result_natu_nif=$this->debito_credito(2,$comic);
									if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
										$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															 $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
								if(($cta_tribu_deb<>0))
								{
									$result_natu_trib=$this->debito_credito(1,($comic*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


								}

								if(($cta_tribu_cre<>0) )
								{
									$result_natu_trib=$this->debito_credito(2,($comic*$tribu_por));
									if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															 $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
								}
							}}}
					break;


				case 239:

					if(($cta<>0)){

						$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									$id_fact,$momento_actual,$sub_centro,$dato,$db);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;


				case 301:

					if(($cta<>0)){
						$this->impoconsumo2($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_fact,$momento_actual,$sub_centro,$dato,$db);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0)){
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0)){
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_cre<>0)){
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;	



				case 259:

					 
      $nm_select = "SELECT medio_pago_operador,reteiva FROM $db.factura_detalle_pago WHERE ((SELECT tipo_medio 
					FROM $db.medios_pago WHERE id_medio=medio_pago) = 2 OR (SELECT tipo_medio FROM $db.medios_pago WHERE
					id_medio=medio_pago) = 4) AND id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_me = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_me[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_me = false;
          $ds_me_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_tarjeta1=count($ds_me );

					if(!empty ($ds_me ))
					{
						for($f=0;$f<$contar_tarjeta1;$f++){
							$tarjeta1=$ds_me[$f][0];
							$rete_tarjeta1=$ds_me[$f][1];	

							$arreglo_rete=$this->buscar_rete_tarjeta($tarjeta1,$db);

							if($arreglo_rete[1] >0 ){
								$prov=$arreglo_rete[1];

							}

							if(($cta<>0)){


								$result_natu=$this->debito_credito($tipo,$rete_tarjeta1);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,$rete_tarjeta1);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0))
							{

								$result_natu_nif=$this->debito_credito(2,$rete_tarjeta1);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0))
							{
								$result_natu_trib=$this->debito_credito(1,($rete_tarjeta1*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


							}

							if(($cta_tribu_cre<>0) )
							{
								$result_natu_trib=$this->debito_credito(2,($rete_tarjeta1*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}
					}
					break;
				case 260:

					 
      $nm_select = "SELECT medio_pago_operador,reteica FROM $db.factura_detalle_pago WHERE ((SELECT tipo_medio 
					FROM $db.medios_pago WHERE id_medio=medio_pago) = 2 OR (SELECT tipo_medio FROM $db.medios_pago WHERE
					id_medio=medio_pago) = 4) AND id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_me1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_me1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_me1 = false;
          $ds_me1_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_tarjeta2=count($ds_me1 );

					if(!empty ($ds_me1 ))
					{
						for($g=0;$g<$contar_tarjeta2;$g++){
							$tarjeta2=$ds_me1[$g][0];
							$reteiva_tarjeta2=$ds_me1[$g][1];	

							$arreglo_rete1=$this->buscar_rete_tarjeta($tarjeta2,$db);


							if($arreglo_rete1[1] >0 ){
								$prov=$arreglo_rete1[1];

							}


							if(($cta<>0)){
								$result_natu=$this->debito_credito($tipo,$reteiva_tarjeta2);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,$reteiva_tarjeta2);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0))
							{

								$result_natu_nif=$this->debito_credito(2,$reteiva_tarjeta2);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0))
							{
								$result_natu_trib=$this->debito_credito(1,($reteiva_tarjeta2*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


							}

							if(($cta_tribu_cre<>0) )
							{
								$result_natu_trib=$this->debito_credito(2,($reteiva_tarjeta2*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}
					}
					break;
				case 261:

					 
      $nm_select = "SELECT medio_pago_operador,retefuente FROM $db.factura_detalle_pago WHERE ((select tipo_medio 
					from $db.medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from $db.medios_pago where
					id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_me2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_me2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_me2 = false;
          $ds_me2_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_tarjeta3=count($ds_me2 );

					if(!empty ($ds_me2 ))
					{
						for($h=0;$h<$contar_tarjeta3;$h++){
							$tarjeta3=$ds_me2[$h][0];
							$reteica_tarjeta3=$ds_me2[$h][1];	

							$arreglo_rete3=$this->buscar_rete_tarjeta($tarjeta3,$db);

							if($arreglo_rete3[1] >0 ){
								$prov=$arreglo_rete3[1];

							}



							if(($cta<>0)){
								$result_natu=$this->debito_credito($tipo,$reteica_tarjeta3);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_deb<>0)){
								$result_natu_nif=$this->debito_credito(1,$reteica_tarjeta3);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}

							if(($cta_nif_cre<>0))
							{

								$result_natu_nif=$this->debito_credito(2,$reteica_tarjeta3);
								if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
									$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
							if(($cta_tribu_deb<>0))
							{
								$result_natu_trib=$this->debito_credito(1,($reteica_tarjeta3*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


							}

							if(($cta_tribu_cre<>0) )
							{
								$result_natu_trib=$this->debito_credito(2,($reteica_tarjeta3*$tribu_por));
								if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
							}
						}
					}
					break;

				case 349:	
					if($dsvta[0][38] < 0){
						if(($cta<>0)){
							$result_natu=$this->debito_credito($tipo,abs($dsvta[0][38]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
														  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_nif_deb<>0)){
							$result_natu_nif=$this->debito_credito(1,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}}
					break;


				case 350:	
					if($dsvta[0][38] > 0){
						if(($cta<>0)){
							$result_natu=$this->debito_credito($tipo,abs($dsvta[0][38]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
														  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_nif_deb<>0)){
							$result_natu_nif=$this->debito_credito(1,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
					}
					break;	


				case 405:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][40]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][40]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][40]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][40]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][40]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 474:	
					 
      $nm_select = "SELECT COALESCE(sum(monto),0) FROM $db.factura_detalle_pago WHERE (select tipo_medio 
				from $db.medios_pago where id_medio=medio_pago) = 5 and id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_puntos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_puntos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_puntos = false;
          $ds_puntos_erro = $this->Db->ErrorMsg();
      } 
;
					$total_vlrpuntos = (!empty($ds_puntos )) ? $ds_puntos[0][0] : 0 ;

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$total_vlrpuntos);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],
													  $sede,  $prov, $iden_mov, $fuente, $movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$total_vlrpuntos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$total_vlrpuntos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($total_vlrpuntos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($total_vlrpuntos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;	





			}
		}
	}
	else
	{
		for($i=0;$i<$contar;$i++){
			$dato=$ds[$i][2];
			$cta=$this->traer_cuenta_puc($db,$ds[$i][3]);
			$tipo=$ds[$i][4];
			$cta_nif_deb=$this->traer_cuenta_puc($db,$ds[$i][6]);
			$cta_nif_cre=$this->traer_cuenta_puc($db,$ds[$i][7]);

			$cta_tribu_deb=$this->traer_cuenta_puc($db,$ds[$i][8]);
			$cta_tribu_cre=$this->traer_cuenta_puc($db,$ds[$i][9]);

			$tribu_por=$ds[$i][10]/100;

			$change_sub=$ds[$i][11];
			if($change_sub==1 and $dsvta[0][42]>0 ){
				$sub_centro=$sub_consumo;	
				$sede=$sede_consumo;
			}else{
				$sede=$dsvta[0][12];
				$sub_centro=$dsvta[0][25];
			}




			switch($dato){
				case 31:

					 
      $nm_select = "select regimen from $db.clientes where id_cliente=$prove_causa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rt = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rt = false;
          $ds_rt_erro = $this->Db->ErrorMsg();
      } 
;	
					$regimen_cli_new=$ds_rt[0][0];
					if($cta_retefuentenew<>0){
						$cta=$cta_retefuentenew;
					}		

					if(($cta<>0))
					{

						$retcero=$dsvta[0][1];

						if($tot_con==1){

							if($retcero > 0){
								$result_natu=$this->debito_credito($tipo,$dsvta[0][1]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
															  $retefuente_cuenta,$dato,NULL,NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
							}else{
								if($regimen_cli_new==5){
									$prov_matriz=$this->tercero_empresa_matriz($db);
									$result_rete_total=$this->calcular_retencion_totales($tipo_ct,($dsvta[0][4]+
																							$dsvta[0][14]-$dsvta[0][5]),$db);
									$result_natu=$this->debito_credito($tipo,$result_rete_total);
									if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
										$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],
																  $result_natu[1],$sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 												$sub_centro, NULL, $id_fact, NULL, $retefuente_cuenta, $dato, NULL, NULL, NULL, 
																  ($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));

									 
      $nm_select = "SELECT * FROM $db.detalle_tcuenta_tmovimiento WHERE id_master =(SELECT 
									id FROM $db.relacion_tcuenta_tmovimiento WHERE tipo_cuenta=(SELECT tipo_cuenta FROM 											$db.factura_caja WHERE id_t=$id_fact) AND movimiento=$movimiento_ret) AND interfaz=469 AND (cuenta_contable <> 0 OR cuenta_nif_deb <>0 OR 
									cuenta_nif_cre <>0 OR cuenta_trib_deb <>0 OR cuenta_trib_cre <>0)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rst = false;
          $ds_rst_erro = $this->Db->ErrorMsg();
      } 
;

									$dato_rst=$ds_rst[$i][2];
									$cta_rst=$this->traer_cuenta_puc($db,$ds_rst[0][3]);
									$tipo_rst=$ds_rst[0][4];

									$result_natu_ret=$this->debito_credito($tipo_ret,$result_rete_total);
									if(($result_natu_ret[0]<>0) or ($result_natu_ret[1]<>0))				
										$this->insertar_asiento_contable($db,$momento_actual,$cta_rst,$observ,$result_natu_ret[0],
																  $result_natu_ret[1],$sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 											$sub_centro, NULL, $id_fact, NULL, $retefuente_cuenta, $dato_rst, NULL, NULL, NULL, 
																  ($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
								}
							}
						}else{
							if($retcero > 0){
								$this->retefuente_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$id_fact,
														$momento_actual,$sub_centro,$dato,$db);
							}else{
								if($regimen_cli_new==5){
									$prov_matriz=$this->tercero_empresa_matriz($db);
									$this->retefuente_asientos_vta($tipo, $observ, $sede, $prov_matriz, $iden_mov, $fuente, 											$movimiento_inv, $id_fact, $momento_actual,$sub_centro,$dato,5,$db);

								}
							}
						}


					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_cre<>0) )
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][1]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][1]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 32:

					if($cta_iva<>0){
						$cta=$cta_iva;
					}
					if(($cta<>0))
					{				
						$result_natu=$this->debito_credito($tipo,$dsvta[0][2]); 
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteiva_cuenta,NULL,NULL,
													  NULL,NULL,$dsvta[0][7]);
					}

					if(($cta_nif_deb<>0))
					{
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{
						$result_natu_nif=$this->debito_credito(2,$dsvta[0][2]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][2]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}




					break;

				case 33:

					if($cta_ica<>0){
						$cta=$cta_ica;
					}
					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][3]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,$reteica_cuenta,NULL,NULL,
													  NULL,NULL,($dsvta[0][4]+$dsvta[0][14]-$dsvta[0][5]));
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][3]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][3]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 34:
					if(($cta<>0))
					{
						$result_natu=$this->debito_credito($tipo,$dsvta[0][4]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][4]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][4]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 35:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][5]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][5]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][5]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 36:
					if(($cta<>0))
					{

						if($asiento_iva_cuenta==1 and $dsvta[0][4]>0){

							$result_natu=$this->debito_credito($tipo,($dsvta[0][4]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{
							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$db);
						}

					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,($dsvta[0][4]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,($dsvta[0][4]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,(($dsvta[0][4])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,(($dsvta[0][4])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}



					break;

				case 37:
					if($resuliva !=1){ 
						if(($cta<>0))
						{
							if($asiento_iva_cuenta==2){
								$this->iva_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
												 $id_fact,$momento_actual,$sub_centro,$dato,$db);
							}else{
								if($cta_modeloiva<>0){
									$cta=$cta_modeloiva;	
								}
								$result_natu=$this->debito_credito($tipo,$dsvta[0][7]);
								if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
									$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
															  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,
															  $cta_iva_modelo,NULL,NULL,NULL,NULL,NULL,($dsvta[0][4]-$dsvta[0][5])); 

							}





						}

						if(($cta_nif_deb<>0))
						{

							$result_natu_nif=$this->debito_credito(1,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,$dsvta[0][7]);
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,($dsvta[0][7]*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,										 $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

					}
					break;

				case 39:

					$pagar_cre=($dsvta[0][8]-$dsvta[0][26]-$dsvta[0][27]);

					if(($cta<>0))
					{

						if($dsvta[0][41] > 0){
							$idmandante=$dsvta[0][41];
							 
      $nm_select = "SELECT t.id FROM $db.terceros AS t WHERE TRIM(t.identificacion)=(SELECT 										TRIM(c.identificacion) FROM $db.clientes AS c WHERE c.id_cliente=$idmandante) LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstman = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstman[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstman = false;
          $dstman_erro = $this->Db->ErrorMsg();
      } 
;

							$manda=$dstman[0][0];

							$result_natu=$this->debito_credito($tipo,$pagar_cre);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $manda,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);}
						else{
							$result_natu=$this->debito_credito($tipo,$pagar_cre);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);		  


						}
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$pagar_cre);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$pagar_cre);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($pagar_cre*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($pagar_cre*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;
				case 40:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][9]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][9]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][9]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;

				case 41:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][10]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][10]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][10]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 44:

					if(($cta<>0))
					{
						if($asiento_iva_cuenta==1 and $dsvta[0][14] >0){

							$result_natu=$this->debito_credito($tipo,($dsvta[0][14]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}else{

							$this->cta_grupocon_iva_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
												 $ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$db);
						}
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,($dsvta[0][14]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,($dsvta[0][14]));
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,(($dsvta[0][14])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,(($dsvta[0][14])*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;



				case 45:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][15]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][15]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][15]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 53:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][16]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][16]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][16]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 54:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][17]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][17]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][17]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 70:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][19]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][19]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 71:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][20]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][20]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 72:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][21]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][21]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 73:

					if(($cta<>0))
					{


						$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$asiento_iva_cuenta,$db);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][22]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][22]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;



				case 75:

					if(($cta<>0))
					{

						$result_natu=$this->debito_credito($tipo,$dsvta[0][24]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0))
					{

						$result_natu_nif=$this->debito_credito(1,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][24]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][24]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 76:

					 
      $nm_select = "SELECT COALESCE(sum(monto),0) FROM $db.factura_detalle_pago WHERE ((select tipo_medio 
				from $db.medios_pago where id_medio=medio_pago) = 2 or (select tipo_medio from $db.medios_pago where 								
				id_medio=medio_pago) = 4)  and id_factura=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_pagobank = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_pagobank[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_pagobank = false;
          $ds_pagobank_erro = $this->Db->ErrorMsg();
      } 
;
					$monto_bancos = (!empty($ds_pagobank )) ? $ds_pagobank[0][0] : 0 ;

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$monto_bancos);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0)){
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

						}
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$monto_bancos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$monto_bancos);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($monto_bancos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($monto_bancos*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 203:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][26]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][26]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][26]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;


				case 204:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][27]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][27]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][27]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 232:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][30]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][30]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][30]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][30]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][30]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 233:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][31]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
													  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][31]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][31]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][31]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][31]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 234:

					if(($cta<>0)){
						$result_natu=$this->debito_credito($tipo,$dsvta[0][32]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
													  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][32]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][32]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][32]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][32]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;

				case 235:

					if(($cta<>0)){

						 
      $nm_select = "select cta_contable from $db.tabla_iva where id=".$dsvta[0][34] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $cta_aiu = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $cta_aiu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $cta_aiu = false;
          $cta_aiu_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty($cta_aiu ))
						{
							$cta=$this->traer_cuenta_puc($db,$cta_aiu[0][0]);
						}
						$result_natu=$this->debito_credito($tipo,$dsvta[0][33]);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))
							$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,
													  $iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,$dsvta[0][34],NULL,$dato,NULL,
													  NULL,NULL,$dsvta[0][32]);

					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][33]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][33]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][33]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][33]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					break;


				case 238:

					if(($cta<>0)){

						$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									$id_fact,$momento_actual,$sub_centro,$dato,$db);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][36]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][36]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}


					break;


				case 300:

					if(($cta<>0)){

						$this->impoconsumo2($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_fact,$momento_actual,$sub_centro,$dato,$db);
					}

					if(($cta_nif_deb<>0)){
						$result_natu_nif=$this->debito_credito(1,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}

					if(($cta_nif_cre<>0))
					{

						$result_natu_nif=$this->debito_credito(2,$dsvta[0][37]);
						if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
							$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
													  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					if(($cta_tribu_deb<>0))
					{
						$result_natu_trib=$this->debito_credito(1,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


					}

					if(($cta_tribu_cre<>0) )
					{
						$result_natu_trib=$this->debito_credito(2,($dsvta[0][37]*$tribu_por));
						if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
							$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
													  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
					}
					break;


				case 351:	
					if($dsvta[0][38] < 0){
						if(($cta<>0)){
							$result_natu=$this->debito_credito($tipo,abs($dsvta[0][38]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
														  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_nif_deb<>0)){
							$result_natu_nif=$this->debito_credito(1,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}}
					break;


				case 352:	
					if($dsvta[0][38] > 0){
						if(($cta<>0)){
							$result_natu=$this->debito_credito($tipo,abs($dsvta[0][38]));
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))
								$this->insertar_asiento_contable($db,$momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
														  $fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_nif_deb<>0)){
							$result_natu_nif=$this->debito_credito(1,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}

						if(($cta_nif_cre<>0))
						{

							$result_natu_nif=$this->debito_credito(2,abs($dsvta[0][38]));
							if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
								$this->insertar_asiento_contable($db,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
														  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
						if(($cta_tribu_deb<>0))
						{
							$result_natu_trib=$this->debito_credito(1,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);


						}

						if(($cta_tribu_cre<>0) )
						{
							$result_natu_trib=$this->debito_credito(2,(abs($dsvta[0][38])*$tribu_por));
							if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
								$this->insertar_asiento_contable($db,$momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
														  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,NULL,$id_fact,NULL,NULL,$dato);
						}
					}
					break;








			}
		}
	}

	 
      $nm_select = "select b.anticipo_cree,(select a.cta_contable from $db.tipo_retenciones a where a.id=b.retencion_cree),b.retencion_cree from $db.empresa b where b.codigoempresa=$usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscreenew = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dscreenew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscreenew = false;
          $dscreenew_erro = $this->Db->ErrorMsg();
      } 
;


	$anti_cree= $dscreenew[0][0];
	$rete_creetmp= $dscreenew[0][1];

	$rete_cree=$this->traer_cuenta_puc($db,$rete_creetmp);




	$retecree_conc=$dscreenew[0][2];

	if(($anti_cree<>0))
	{

		$result_natu=$this->debito_credito(1,$dsvta[0][23]);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento_actual,$anti_cree,$observ,$result_natu[0],$result_natu[1],$sede,
									  $prov_cree,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact);
	}

	if(($rete_cree<>0))
	{

		$result_natu=$this->debito_credito(2,$dsvta[0][23]);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento_actual,$rete_cree,$observ,$result_natu[0],$result_natu[1],$sede,
									  $prov_cree,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,NULL,$id_fact,NULL,
									  $retecree_conc,NULL,NULL,NULL,NULL,$dsvta[0][28]);
	}		

}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function buscar_rete_tarjeta($tarjeta_as, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "select  cuenta,(select cuanta_contable from $db.cuentas_bancarias where id_cuenta=cuenta) from 					 $db.comision_bancos where id_comi=$tarjeta_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsctab = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsctab[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsctab = false;
          $dsctab_erro = $this->Db->ErrorMsg();
      } 
;	

if(!empty($dsctab )){
	$t_cuenta=$dsctab[0][0];
	$cuent_contb=$dsctab[0][1];
	if($cuent_contb >0)
		$cuent_contb=$dsctab[0][1];
	else
		$cuent_contb=0;
	 
      $nm_select = "SELECT id FROM $db.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) from $db.entidad_banco
	where id=(select banco FROM $db.cuentas_bancarias WHERE id_cuenta = $t_cuenta))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $banco_id = false;
          $banco_id_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($banco_id )){
		$id_banco = $banco_id[0][0];
	}else{
		$id_banco = 0;
	}

}else{
	$cuent_contb=0;
	$id_banco=0;
}	

return array ($cuent_contb,$id_banco);
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function calcular_retencion_totales($tipo, $valor_base, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$rfuente=0;
 
      $nm_select = "select * from $db.tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstipocuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstipocuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstipocuenta = false;
          $dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;
$id_rete=$dstipocuenta[0][4];
 
      $nm_select = "select porcentaje,base from $db.tipo_retenciones where id =$id_rete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ret = false;
          $ds_ret_erro = $this->Db->ErrorMsg();
      } 
;
$ret_por=$ds_ret[0][0];
$ret_base=$ds_ret[0][1];

if($valor_base>=$ret_base){                            
	$rfuente=($valor_base*$ret_por)/100;
}

return $rfuente;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function comision_tarjetas($valor, $valor_iva, $tarjeta, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$momento_actual = date("Y-m-d H:i:s");

$comi_t=0; 
$rete_t=0;
$reica_t=0;
$retiva_t=0;

 
      $nm_select = "select cuenta,tasa,rete_fuente,rete_iva,rete_ica,porc_iva_data from $db.comision_bancos where id_comi=$tarjeta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstarjeta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstarjeta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstarjeta = false;
          $dstarjeta_erro = $this->Db->ErrorMsg();
      } 
;
$t_cuenta=$dstarjeta[0][0];

if(!empty($dstarjeta )){
	
	if($valor_iva < 0){
		$p_ivatarj=$dstarjeta[0][5]/100;
		$diviva=($valor/(1+$p_ivatarj));
		$valor_iva=$valor-$diviva;
		$valor_siniva = $valor-$valor_iva;
	}else{
		$valor_siniva = $valor-$valor_iva;
	}

	$tasa=$dstarjeta[0][1];
	$fuente_id=$dstarjeta[0][2];
	 
      $nm_select = "select porcentaje from $db.tipo_retenciones where id=$fuente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsrf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsrf = false;
          $dsrf_erro = $this->Db->ErrorMsg();
      } 
;
	$fuente=$dsrf[0][0];
		
	$iva_id=$dstarjeta[0][3];
	 
      $nm_select = "select porcentaje from $db.tabla_iva where id=$iva_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsiva = false;
          $dsiva_erro = $this->Db->ErrorMsg();
      } 
;
	$iva=$dsiva[0][0];
	$icaid=$dstarjeta[0][4];
	 
      $nm_select = "select porcentaje from $db.tabla_otros_impuestos where id=$icaid"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsica = false;
          $dsica_erro = $this->Db->ErrorMsg();
      } 
;
	$ica=$dsica[0][0];

	
	$comi_t=abs(($valor_siniva*($tasa/100))*-1); 
	$rete_t=abs(($valor_siniva*($fuente/100))*-1);
	$reica_t=abs(($valor_siniva*($ica/100))*-1);
	$retiva_t=abs(($valor_iva*($iva/100))*-1);
	
		
}

return array($comi_t,$rete_t,$reica_t,$retiva_t);
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function cta_grupocon_iva_vta($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro']='off';
 
      $nm_select = "select idmatriz from $db.centrocostos where codigoempresa=$sede_con"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsl = false;
          $dsl_erro = $this->Db->ErrorMsg();
      } 
;
$linea_venta=$dsl[0][0];

 
      $nm_select = "SELECT exento_iva FROM $db.clientes where id_cliente=(select cliente from $db.factura_caja 
where id_t=$identifica)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsivacli = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsivacli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsivacli = false;
          $dsivacli_erro = $this->Db->ErrorMsg();
      } 
;
$resuliva=$dsivacli[0][0]; 

 
      $nm_select = "select grupo_art from $db.factura_detalle_caja where id_factura=$identifica group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grup = false;
          $ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($ds_grup );

$valor_iva=0;

for($g=0;$g<$contar;$g++){
	
	$grup=$ds_grup[$g][0];
	 
      $nm_select = "select base_grav_ventas,COALESCE((select porcentaje from $db.tabla_iva where id=iva_grupo),0),
	iva_grupo,grupo_tipo,linea_negocio from $db.grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas = false;
          $ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
	$lineagrupo=$ds_cuentas[0][4];

	$basegra=$ds_cuentas[0][0];
	if($resuliva==1){
		$por_base=0;
	}else{		
		$por_base=$ds_cuentas[0][1];
	}

	$tipo_grupo=$ds_cuentas[0][3];
	
	if($variable_case==146 )
	{
		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from $db.factura_detalle_caja where
		id_factura=$identifica and ivaobs>0 and gratis=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
		$valor_iva=($dsconiva[0][0]);
		$por_divisor=($dsconiva[0][1]);
	}

	if($variable_case==151 )
	{
		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from $db.factura_detalle_caja where
		id_factura=$identifica and ivaobs=0 and gratis=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$valor_iva=($dssiniva[0][0]);
		$por_divisor=($dssiniva[0][1]);
	}

	if($variable_case==36 )
	{
		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from $db.factura_detalle_caja where
		id_factura=$identifica and ivaobs>0 and gratis=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
		$valor_iva=($dsconiva[0][0]);
		$por_divisor=($dsconiva[0][1]);
	}

	if($variable_case==44 )
	{
		 
      $nm_select = "select COALESCE(SUM(pre_real/porbase),0),porbase from $db.factura_detalle_caja where
		id_factura=$identifica and ivaobs=0 and gratis=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$valor_iva=($dssiniva[0][0]);
		$por_divisor=($dssiniva[0][1]);
	}

	if($por_base > 0){
		$valor_base=0;
	}else{
		$valor_base=$valor_iva;
	}
	
	if($linea_venta!=$lineagrupo){
		$sub=$this->producto_resta_hotel($grup,$identifica,$sub,$db);
		 
      $nm_select = "select id_sede from $db.empresa_subcentrocosto where id=$sub"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dscc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscc = false;
          $dscc_erro = $this->Db->ErrorMsg();
      } 
;
		$sede_con=$dscc[0][0];
		}
	

	if($basegra > 0 ){
		$cta_con=$this->traer_cuenta_puc($db,$basegra);
		$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0)){				
			$this->insertar_asiento_contable($db,$momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,NULL,NULL,$variable_case,NULL,NULL,NULL,NULL);
		}

	}else{

		if($tipo_grupo==3){
			$this->servicio($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
					 $id_mov_con,$fuente_con,$variable_case, $por_base,$ds_cuentas[0][2],$identifica,$por_divisor,$momento,$sub,$db);
		}else{		
			$cta_con=$this->traer_cuenta_puc($db,$cta_dafault);
			$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
			if(($result_natu[0]<>0) or ($result_natu[1]<>0)){				
				$this->insertar_asiento_contable($db,$momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
										  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
										  $identifica,NULL,NULL,$variable_case,NULL,NULL,NULL,NULL); 
			}
		}
	}

	$valor_iva=0;	
	$basegra=0;
	$por_base=0;
	$por_divisor=0;
	$valor_base=0;

}

$variable_case=0;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function exiistencia($tipo_mov, $centro, $art, $docid, $cant, $valor, $usr, $emp, $tipo_cont, $factura, $subcentro, $momento_act, $costoniffv, $obsaux, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "select grupo,subgrupo,marca from $db.articulo where idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dscaract = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dscaract[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dscaract = false;
          $dscaract_erro = $this->Db->ErrorMsg();
      } 
;
$gr=$dscaract[0][0];
$sgr=$dscaract[0][1];
$mar=$dscaract[0][2];

$total=abs($cant*$valor);

$insert_table  = $db.'.existencia_x_cc';     
$insert_fields_ = array(   
	'fecha' => "'$momento_act'",
	'tipo_mov' => "'$tipo_mov'",
	'centro_costo' => "'$centro'",
	'articulos' => "'$art'",	
	'documento' => "'$docid'",
	'cantidad' => "'$cant'",	
	'valor_un' => "'$valor'",
	'total' => "'$total'",	
	'factura' => "'$factura'",
	'fechaopera' => "'$momento_act'",	
	'usuario' => "'$usr'",	
	'matriz' => "'$emp'",
	'observacion' => "'$obsaux'",
	'tipo_contabilidad' => "'$tipo_cont'",
	'subcentro' => "'$subcentro'",	
	'grupo' => "'$gr'",
	'subgrupo' => "'$sgr'",
	'marca' => "'$mar'",
	'valor_un_niff' => "'$costoniffv'",
	'total_niff' => "'$costoniffv*$cant'",
);


$insert_sql_ = 'INSERT INTO ' . $insert_table
	. ' ('   . implode(', ', array_keys($insert_fields_))   . ')'
	. ' VALUES ('    . implode(', ', array_values($insert_fields_)) . ')';


     $nm_select = $insert_sql_; 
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function generar_solicitud_seriales($param_solicitud, $items=null, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
if(!empty($param_solicitud)){
	
	$insert_table  = $db.'.factura_seriales';
	$insert_sql = 'INSERT INTO ' . $insert_table
    . ' ('   .implode(', ', array_keys($param_solicitud)). ')'
    . ' VALUES ('. implode(', ', array_values($param_solicitud)) . ')';
	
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
      $max_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $max_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $max_id = false;
          $max_id_erro = $this->Db->ErrorMsg();
      } 
;
	$id_solicitud = $max_id[0][0];
	if(!empty($items) || $items != null){
		$tot_cant = 0;
		foreach($items as $item){
			$cant_seriales = $item->tot_cant;
			$articu = $item->id_art;
			for($iter = 0; $iter < $cant_seriales ; $iter++){
				
     $nm_select = "INSERT INTO $db.factura_seriales_detalle(id_pack,id_articulo) VALUES($id_solicitud,$articu)"; 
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
				$tot_cant += 1;
			}
		}
		
     $nm_select = "UPDATE $db.factura_seriales SET cant_items=$tot_cant WHERE id_pack=$id_solicitud"; 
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
	return null;
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function guardar_movimiento_banco($valor, $tipo_mov, $tarjeta, $fact, $doc, $id_clientes, $incomision, $inretefuente, $inreteica, $inreteiva, $momento_actual, $db, $usr_login, $usr_centro, $usr_subcentro, $usr_empresa)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
if (!isset($_SESSION['concepto'])) {$_SESSION['concepto'] = "";}
if (!isset($this->sc_temp_concepto)) {$this->sc_temp_concepto = (isset($_SESSION['concepto'])) ? $_SESSION['concepto'] : "";}
if (!isset($_SESSION['datos'])) {$_SESSION['datos'] = "";}
if (!isset($this->sc_temp_datos)) {$this->sc_temp_datos = (isset($_SESSION['datos'])) ? $_SESSION['datos'] : "";}
  
 
      $nm_select = "select nombre FROM $db.tipos_movimiento WHERE id_mov=$tipo_mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmov = false;
          $dsmov_erro = $this->Db->ErrorMsg();
      } 
;
$nombremov=$dsmov[0][0];

 
      $nm_select = "SELECT razonsocial from $db.empresa WHERE codigoempresa=$usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstercero = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstercero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstercero = false;
          $dstercero_erro = $this->Db->ErrorMsg();
      } 
;
$nombretercero=$dstercero[0][1];

 
      $nm_select = "SELECT cuenta,tasa,rete_fuente,rete_iva,rete_ica from $db.comision_bancos where id_comi=$tarjeta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstarjeta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstarjeta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstarjeta = false;
          $dstarjeta_erro = $this->Db->ErrorMsg();
      } 
;
$t_cuenta=$dstarjeta[0][0];

if(!empty($dstarjeta )){

	 
      $nm_select = "SELECT id FROM $db.terceros WHERE trim(identificacion) = (SELECT trim(identificacion) FROM $db.entidad_banco
	WHERE id=(SELECT banco FROM $db.cuentas_bancarias WHERE id_cuenta = $t_cuenta))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $banco_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $banco_id = false;
          $banco_id_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($banco_id )){
		$id_banco = $banco_id[0][0];
	}else{
		$id_banco = 0;
	}

	$this->sc_temp_datos[0]=$valor;
	
	$this->sc_temp_datos[1] = !empty($incomision) ? $incomision*-1 : 0; 
	$this->sc_temp_datos[2] = !empty($inretefuente) ? $inretefuente*-1 : 0;
	$this->sc_temp_datos[3] = !empty($inreteica) ? $inreteica*-1 : 0;
	$this->sc_temp_datos[4] = !empty($inreteiva) ? $inreteiva*-1 : 0;


	$this->sc_temp_concepto[0]="CONSIGNACION";
	$this->sc_temp_concepto[1]="COMISION"; 
	$this->sc_temp_concepto[2]="RETEFUENTE";
	$this->sc_temp_concepto[3]="RETEICA";
	$this->sc_temp_concepto[4]="RETEIVA";


	for($m=0;$m<5;$m++){

		$inser_valor=$this->sc_temp_datos[$m];
		$texto=$this->sc_temp_concepto[$m]." - $fact";
		$insert_table  = $db.'.movimientos_cuentas_bancarias';      
		$insert_fields = array(   
			'fecha' => "'$momento_actual'",
			'centro_costo' => "'$usr_centro'",
			'matriz' => "'$usr_empresa'",
			'tipo_mov' => "'$tipo_mov'",
			'nombre_mov' => "'$nombremov'",
			'usuario' => "'$usr_login'",
			'tercero' => "$id_banco",
			'nombre_tercero' => "'$nombretercero'",
			'valor_movimiento' => "'$inser_valor'",
			'detalle' => "'$texto'",
			'cuenta' => "'$t_cuenta'",
			'documento' => "$doc",
			'cod_documento' => "'$fact'",
			'subcentro' => "$usr_subcentro"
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

		$this->act_saldo_cuenta_bancaria($db,$t_cuenta,$inser_valor);
	}

	
     $nm_select = "UPDATE $db.factura_caja SET comision_bancaria=comision_bancaria+$incomision where id_t=$doc"; 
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
if (isset($this->sc_temp_datos)) {$_SESSION['datos'] = $this->sc_temp_datos;}
if (isset($this->sc_temp_concepto)) {$_SESSION['concepto'] = $this->sc_temp_concepto;}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function guardar_movimiento_caja($id_fact, $valor_venta, $medio_pago, $movimiento, $momento_actual, $usrs, $db, $usr_centro, $usr_subcentro)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT id_ptv FROM $db.ptv WHERE cajero=(SELECT name FROM $db.sec_users WHERE 
        login='$usrs') and estado=1 and centro_costo = $usr_centro limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dtptv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dtptv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dtptv = false;
          $dtptv_erro = $this->Db->ErrorMsg();
      } 
;

$idptv = $dtptv[0][0];

$insert_table  = $db.'.caja';      
$insert_fields = array(   
     'fecha' => "'$momento_actual'",
     'factura' => "'$id_fact'",
	 'usuario' => "'$usrs'",
	 'tipo_mov' => "'$movimiento'",
	 'valor' => "'$valor_venta'",
	 'centro_costo' => "'$usr_centro'",
	 'medio' => "'$medio_pago'",
	 'subcentro' => "$usr_subcentro",
	 'ptv' => "'$idptv'"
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function guardar_movimiento_cliente($fecha_vence, $cliente, $tipo_mov, $documento, $valor, $fecha_actual, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT nombre FROM $db.movimientos_inventario WHERE id_mov=$tipo_mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_tipomov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_tipomov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_tipomov = false;
          $ds_tipomov_erro = $this->Db->ErrorMsg();
      } 
;
$desc_mov = (!empty($ds_tipomov ) ? $ds_tipomov[0][0] : 0);

if($tipo_mov == 5){
	$fecha_vence = $fecha_actual;
}

$sql = "INSERT INTO $db.mov_cliente (fecha,fecha_vence,cliente,tipo,valor,factura,descripcion) VALUES('$fecha_actual','$fecha_vence',$cliente,$tipo_mov,$valor,$documento,'$desc_mov')";

     $nm_select = $sql; 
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function impoconsumo($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT grupo_art,SUM(cant*cant_aux) FROM $db.factura_detalle_caja WHERE id_factura=$identifica group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grup = false;
          $ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($ds_grup );

for($g=0;$g<$contar;$g++){

	$grup=$ds_grup[$g][0];
	$grup_cant=$ds_grup[$g][1];
	 
      $nm_select = "SELECT porcentaje,cta_contable,dinero,id FROM $db.tabla_otros_impuestos WHERE id = 
	(SELECT otros_imp_ventas FROM $db.grupo WHERE idgrupo=$grup)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cons = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cons = false;
          $ds_cons_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($ds_cons )){
		$din=$ds_cons[0][2];
		$id_otros_imp=$ds_cons[0][3];

		if($din > 0){
			$valor_impo=$grup_cant*$din;
		}else{

			$por_impo=($ds_cons[0][0]/100);
			 
      $nm_select = "SELECT (COALESCE(SUM(pre_real),0)/porbase)*$por_impo, (COALESCE(SUM(pre_real),0)/porbase) 
			FROM $db.factura_detalle_caja WHERE id_factura=$identifica AND grupo_art=$grup "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconsum = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconsum[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconsum = false;
          $dsconsum_erro = $this->Db->ErrorMsg();
      } 
;

			$valor_impo=round($dsconsum[0][0],2);
			$base_iva =($dsconsum[0][1]);
		}

		$cta_impo=$ds_cons[0][1];
		 
		if($cta_impo > 0){

			$cta_ivag=$this->traer_cuenta_puc($db,$cta_impo);
			$observ_finalivag=$observ_ivag.' '."INC del ".$ds_cons[0][0].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
				$sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,NULL,$identifica,
				$ds_cons[0][0],NULL,$dato_caso,$id_otros_imp,NULL,NULL,$base_iva);
		}else{

			$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
				$sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
				$ds_cons[0][0],NULL,$dato_caso,$id_otros_imp,NULL,NULL,$base_iva);

		}
	}
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function impoconsumo2($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT grupo_art,SUM(cant*cant_aux) FROM $db.factura_detalle_caja WHERE id_factura=$identifica group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grup2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grup2 = false;
          $ds_grup2_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($ds_grup2 );

for($g=0;$g<$contar;$g++){

	$grup2=$ds_grup2[$g][0];
	$grup_cant2=$ds_grup2[$g][1];
	 
      $nm_select = "SELECT porcentaje,cta_contable,dinero,id FROM $db.tabla_otros_impuestos WHERE id = 
	(SELECT otros_imp_ventas2 FROM $db.grupo WHERE idgrupo=$grup2)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cons2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cons2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cons2 = false;
          $ds_cons2_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($ds_cons2 )){
		$din2=$ds_cons2[0][2];
		$id_otros_imp=$ds_cons2[0][3];

		if($din2 > 0){
			$valor_impo2=$grup_cant2*$din2;
		}else{

			$por_impo2=($ds_cons2[0][0]/100);
			 
      $nm_select = "SELECT (COALESCE(SUM(pre_real),0)/porbase)*$por_impo2, (COALESCE(SUM(pre_real),0)/porbase) 
			FROM $db.factura_detalle_caja WHERE id_factura=$identifica AND grupo_art=$grup2 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconsum2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconsum2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconsum2 = false;
          $dsconsum2_erro = $this->Db->ErrorMsg();
      } 
;

			$valor_impo2=round($dsconsum2[0][0],2);
			$base_iva =($dsconsum2[0][1]);
		}

		$cta_impo=$ds_cons2[0][1];
		 
		if($cta_impo > 0){

			$cta_ivag=$this->traer_cuenta_puc($db,$cta_impo);
			$observ_finalivag=$observ_ivag.' '."Otros IMP. del ".$ds_cons2[0][0].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$valor_impo2);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
				$sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,NULL,$identifica,
				$ds_cons2[0][0],NULL,$dato_caso,$id_otros_imp,NULL,NULL,$base_iva);
		}else{

			$result_natu=$this->debito_credito($tipo_ivag,$valor_impo2);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
				$sede_ivag, $prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
				$ds_cons2[0][0],NULL,$dato_caso,$id_otros_imp,NULL,NULL,$base_iva);

		}
	}
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function iva_asientos_vta($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $caso_dato, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT grupo_art FROM $db.factura_detalle_caja WHERE id_factura=$identifica group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grup = false;
          $ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($ds_grup );


for($g=0;$g<$contar;$g++){
	
	$grup=$ds_grup[$g][0];
	 
      $nm_select = "SELECT aux_iva_ventas,COALESCE((SELECT porcentaje FROM $db.tabla_iva WHERE id=iva_grupo),0), iva_grupo
	FROM $db.grupo WHERE idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas = false;
          $ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
	
	$iva_comp=$ds_cuentas[0][0];

	 
      $nm_select = "SELECT COALESCE(SUM((pre_real/porbase)*(apliva/100)),0),COALESCE(SUM(pre_real/porbase),0),apliva
	FROM $db.factura_detalle_caja WHERE id_factura=$identifica AND grupo_art=$grup "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivagru = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivagru[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivagru = false;
          $ds_ivagru_erro = $this->Db->ErrorMsg();
      } 
;
	$tot_iva=($ds_ivagru[0][0]);
	$base_iva=ROUND($ds_ivagru[0][1],2);
		
	if($iva_comp > 0){

		$cta_ivag=$this->traer_cuenta_puc($db,$iva_comp);
		$observ_finalivag=$observ_ivag.' '."IVA del ".$ds_ivagru[0][2].'%';
		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
			$ds_cuentas[0][2],NULL,$caso_dato,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,NULL,$identifica,
			$ds_cuentas[0][2],NULL,$caso_dato,NULL,NULL,NULL,$base_iva);

	}
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function mcia_inventario($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub, $total_grupo, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT exento_iva FROM $db.clientes WHERE id_cliente=(SELECT cliente FROM $db.factura_caja 
WHERE id_t=$identifica)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsivacli = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsivacli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsivacli = false;
          $dsivacli_erro = $this->Db->ErrorMsg();
      } 
;
$resuliva=$dsivacli[0][0]; 


$bandera_inv=0;
$bandera_mcia=0;
$mcia_grav=0;
$cuenta_cont=0;

 
      $nm_select = "SELECT grupo_art FROM $db.factura_detalle_caja WHERE id_factura=$identifica GROUP BY grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grup = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grup = false;
          $ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($ds_grup );


for($g=0;$g<$contar;$g++)
{
	$grup=$ds_grup[$g][0];
	 
      $nm_select = "SELECT (SELECT porcentaje FROM $db.tabla_iva WHERE id=iva_grupo),costos_grava_ventas,inv_costvta_grav,iva_grupo 
	FROM $db.grupo WHERE idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas = false;
          $ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;

	if($resuliva==1){
		$por_base=0;
	}else{	
		$por_base=$ds_cuentas[0][0];
	}
	$costo_vta=$ds_cuentas[0][1];
	$inven_vta=$ds_cuentas[0][2]; 


	if(($variable_case==155 or $variable_case==70 ) )
	{
		 
      $nm_select = "SELECT COALESCE(SUM(cant*vr_costopromedio),0) FROM $db.factura_detalle_caja
									WHERE id_factura=$identifica AND ivaobs>0 AND grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$mcia_grav=$dssiniva[0][0];
		$bandera_mcia=1;

	}
	if(($variable_case==157 or $variable_case==72) )
	{
		 
      $nm_select = "SELECT COALESCE(SUM(cant*vr_costopromedio),0) FROM $db.factura_detalle_caja
									WHERE id_factura=$identifica AND ivaobs>0 AND grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$mcia_grav=$dssiniva[0][0];
		$bandera_inv=1;

	}

	if(($variable_case==156 or $variable_case==71 ) )
	{
		 
      $nm_select = "SELECT COALESCE(SUM(cant*vr_costopromedio),0) FROM $db.factura_detalle_caja
									WHERE id_factura=$identifica AND ivaobs=0 AND grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$mcia_grav=$dssiniva[0][0];
		$bandera_mcia=1;


	}

	if(($variable_case==158 or $variable_case==73) )
	{
		 
      $nm_select = "SELECT COALESCE(SUM(cant*vr_costopromedio),0) FROM $db.factura_detalle_caja
									WHERE id_factura=$identifica AND ivaobs=0 AND grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
		$mcia_grav=$dssiniva[0][0];
		$bandera_inv=1;
	}


	if($bandera_mcia==1)
	{
		$cuenta_cont=$costo_vta;
	}

	if($bandera_inv==1)
	{
		$cuenta_cont= $inven_vta;
	}

	if( $cuenta_cont > 0  and $total_grupo==2)
	{


		$cta_con=$this->traer_cuenta_puc($db,$cuenta_cont);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,$ds_cuentas[0][3],NULL,NULL,NULL,NULL,NULL);

	}
	else
	{

		$cta_con=$this->traer_cuenta_puc($db,$cta_dafault);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($db,$momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,NULL,
									  $identifica,$ds_cuentas[0][3],NULL,NULL,NULL,NULL,NULL);

	}

	$bandera_inv=0;
	$bandera_mcia=0;
	$mcia_grav=0;
	$cuenta_cont=0;	

}

$variable_case=0;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function obtener_impuestos($datos_grup)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$total_rete=0;
$riva = 0;
$rica = 0;

$gpuax = implode(",", array_column($datos_grup, 'id_grupo'));

 
      $nm_select = "select t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje
FROM grupo gr JOIN tipo_retenciones t 
ON (t.id=gr.retegrupo_vta) 
WHERE gr.idgrupo IN ($gpuax) GROUP BY gr.retegrupo_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_cuentas = false;
          $ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($ds_cuentas )){
	foreach($ds_cuentas  as $vlr1){
		if(!empty($datos_grup)){
			$baseaux = 0;
			$arrgpr  = explode(",", $vlr1[1]);
			foreach($datos_grup as $vlr){
				if(in_array($vlr['id_grupo'],$arrgpr)){
					$baseaux += $vlr['base'];
				}
			}
			if($baseaux >= $vlr1[0]){ 
				$total_rete += (($baseaux * $vlr1[2])/100);
			}
		}
	}
}


return array($riva,$rica,$total_rete);
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function producto_resta_hotel($grup, $idfact, $sub_linea, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT id_docu FROM $db.cotizacion WHERE id_formulario=46 AND factura=$idfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsh = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsh[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsh = false;
          $dsh_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($dsh )){
	$idch=$dsh[0][0];
	 
      $nm_select = "SELECT (SELECT a.grupo FROM $db.articulo as a WHERE a.idarticulo=articulo) as grp , 
	subcentrocosto_id FROM $db.hotel_totales_check WHERE idmaestro=$idch 
	AND res_detalle_pedido_id > 0 GROUP BY articulo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsd = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsd = false;
          $dsd_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($dsd )){
		$contar=count($dsd );
		for($i=0;$i<$contar;$i++){
			$grupo_res=$dsd[$i][0];
			$sub_res=$dsd[$i][1];
			if($grupo_res==$grup){
				$sub_linea=$sub_res;
				break;
				}
		}
	}
}

return $sub_linea;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function renderizar_factura($data_json, $obbs, $alquiler, $db, $usr_empresa, $usr_matriz, $usr_centro, $nit_empresa)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
sc_include_library("sys", "phpqrcode", "qrlib.php", true, true);
$doc = $data_json["codigo_fac"];

 
      $nm_select = "SELECT if(logo = '',(SELECT m.logo FROM $db.empresa_matriz m WHERE m.codigoempresa = $usr_matriz),logo),refe_art
FROM $db.empresa WHERE codigoempresa=$usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsline = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsline[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsline = false;
          $dsline_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "Select CC.piepos,CC.pie_facturapos,(SELECT pie_facturapos FROM $db.empresa WHERE codigoempresa=CC.idmatriz),logo_op from $db.centrocostos as CC where codigoempresa=$usr_centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds4 = false;
          $ds4_erro = $this->Db->ErrorMsg();
      } 
;


 
      $nm_select = "select (
CASE
	WHEN tipo_res = 1 THEN 'FACTURA ELECTRONICA DE VENTA'
	WHEN tipo_res = 2 THEN 'TIQUETE DE VENTA'
	ELSE 'FACTURA DE VENTA'
END) nom,
tipo_venta,
(SELECT iva FROM $db.tipo_cuenta WHERE id_t=tipo_cuenta),
IF(usu_ventas != usuario,
	(SELECT  
		IF(su.int_ext = 0, 
			(SELECT CONCAT(e.primer_nombre, ' ', e.primer_apellido) FROM $db.empleados e WHERE e.id_t = su.name ),
            (SELECT t.razonsocial FROM $db.terceros t WHERE t.id = su.nom_ext))
	FROM 
		$db.sec_users su
	WHERE 
		su.login = usu_ventas), ''),
COALESCE((SELECT cufe_cude FROM $db.factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),''),
COALESCE((SELECT qr FROM $db.factura_dian WHERE tipo = 1 and (factura = '$doc' or pos = '$doc') and estado = 2 limit 1),'')
from $db.factura_caja where doc_factura='$doc' limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $datfa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $datfa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $datfa = false;
          $datfa_erro = $this->Db->ErrorMsg();
      } 
;


$tipodocc 	= $datfa[0][0];
$firm 		= $datfa[0][1];
$ivatot 	= $datfa[0][2];
$vendd  	= (!empty($datfa[0][3])) ? '<p> Vendedor &nbsp;&nbsp;: '.mb_substr($datfa[0][3],0,28).' </p>' : '';
$cufe 		= wordwrap($datfa[0][4], 40, "<br>" ,TRUE);
$qrr  		= $datfa[0][5];

$textpie='';
$selpie=$ds4[0][0];
if($selpie==1){
	$textpie=$ds4[0][1];
}else{
	$textpie=$ds4[0][2];
}

$opcion = explode(";",$dsline[0][1]);
$numn 	= (in_array("AC",$opcion)) ? 255 : 40;
$nomrefe 	= (in_array("PN",$opcion)) ? "parte_numero" : "referencia_anter";
$nomarchivo = (!empty($ds4[0][3])) ? $ds4[0][3] : $dsline[0][0];
$sald ='';
if((int)$data_json["saldo"] > 0){
	$sald = '<p class="hfont vlr"><span> SALDO :</span><span>$'.number_format((int)$data_json["saldo"],2,'.',',').'</span></p>';
}


$subfijo = (($alquiler > 0) and ($alquiler!='')) ? 'RENTA DE ' : '';
$path = "../_lib/tmp/img".$nit_empresa; 
$file = $path."/".$nomarchivo;

$FELQR = '';
if(!empty($qrr)){
	if(!is_dir($path.'/FEL/')){
		mkdir($path.'/FEL/', 0777, true);
	}
	QRcode::png($qrr, $path.'/FEL/'.$doc.'.png', QR_ECLEVEL_L, 2);
	$FELQR = '<p style="text-align: center;">CUFE: '.$cufe.'</p>
	<center><img src="'.$path.'/FEL/'.$doc.'.png" /></center>';
}

$html_fact  = '<div class="factura_content"><center>
<img src="'.$file.'" alt="Smiley face" height="70" width="100"></center>
<h3 class="hfont">'.$data_json["cc_nombre"].'</h3>
<h5>'.$data_json["cc_matriz"].'</h5>
<h4> NIT: '.$data_json["nit"].'</h4>
<h5>'.$data_json["cc_direccion"].'</h5>
<h5> Tel/Cel:  '.$data_json["cc_tel"].'</h5>
<h5> '.$data_json["cc_municipio"].'  -  '.$data_json["cc_departamento"].'</h5>
<br>
<p> <strong>'.$tipodocc.' </strong></p>  
<p> <strong>Doc Nº &nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["codigo_fac"].' </strong></p>  
<p> Fecha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["fecha_actual"].' </p> 
<p> Cliente &nbsp;&nbsp;&nbsp;: '.mb_substr($data_json["cedula"],0,28).'</p>     
<p> CC/NIT &nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["cliente_nombre"].'</p>
<p> Tipo Pago &nbsp;: '.$data_json["medio_pago_name"].' </p>
<p> TPV &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.$data_json["caja"].' </p>
<p> Cajero &nbsp;&nbsp;&nbsp;&nbsp;: '.mb_substr($data_json["cajero"],0,28).' </p>
'.$vendd.'
<br>
<p>ARTICULOS</p>
<hr>
<p class="item-detail2"><span>Ref. &nbsp;Descripción articulo</span></p>
<p class="item-detail"><span>Cant. </span><span class="der"> Vlr. Unit. </span><span class="der"> Vlr. Tot. </span></p>
</p>
<hr>
#articulos#
<br>
<p>RESUMEN</p>
<hr>
<p class="vlr"><span> Cant. Articulo :</span><span>'.number_format($data_json["cant"],2,'.',',').'</span></p>    
<p class="vlr"><span> Subtotal :</span><span>$'.number_format($data_json["subtotal"],2,'.',',').'</span></p>     
<p class="vlr"><span> Descuento :</span><span>$'.number_format($data_json["descuento"]+$data_json["otrdsto2"],2,'.',',').'</span></p>     
<p class="vlr"><span> Total Iva :</span><span>$'.number_format($data_json["iva"],2,'.',',').'</span></p>
        
';
if($data_json["tot_impo"] > 0){ 
$html_fact .='<p class="vlr"><span> IMP INC :</span><span>$'.number_format($data_json["tot_impo"],2,'.',',').'</span></p>';
}
if($data_json["tot_impo2"] > 0){ 
$html_fact .='<p class="vlr"><span> Otros IMP :</span><span>$'.number_format($data_json["tot_impo2"],2,'.',',').'</span></p>';
}
if($data_json["tot_retef"] > 0){ 
$html_fact .='<p class="vlr"><span> ReteFuente (-) :</span><span>$'.number_format($data_json["tot_retef"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteiv"] > 0){ 
$html_fact .='<p class="vlr"><span> ReteIVA (-) :</span><span>$'.number_format($data_json["tot_reteiv"],2,'.',',').'</span></p>';
}
if($data_json["tot_reteic"] > 0){ 
$html_fact .='<p class="vlr"><span> ReteICA (-) :</span><span>$'.number_format($data_json["tot_reteic"],2,'.',',').'</span></p>';
}
if($data_json["otrdsto"] > 0){ 
$html_fact .='<p class="vlr"><span> Otros Dto (-) :</span><span>$'.number_format($data_json["otrdsto"],2,'.',',').'</span></p>';
}

$html_fact .= '<hr>
<p class="hfont vlr"><span> TOTAL :</span><span>$'.number_format((int)$data_json["total"],2,'.',',').'</span></p>'.$sald.'<br>
<p class="vlr"><span> Total Pagado :</span><span>$'.number_format((int)$data_json["tot_pagado"],2,'.',',').'</span></p>        
<p class="vlr"><span> Cambio :</span><span>$'.((isset($data_json["cambio"])) ? number_format((int)$data_json["cambio"],2,'.',',') : "$0" ).'</span></p>
<hr>
<br>
<br>
<p class="item-detail">
  <span> Tipo (%) :</span>
  <span class="der"> Base </span>
  <span class="der">Iva</span>
</p>
<hr>
#ivas# 
<hr>';

if($obbs != ''){ 
	$html_fact .='<p> OBS: '.$obbs.'</p><br>';
}

if($firm == 2){ 
	$html_fact .='<br><br><p style="text-align: center;">________________________</p>
	<p style="text-align: center;">ACEPTADO POR</p><br>';
}

$html_fact .= '
<h3>¡GRACIAS POR SU COMPRA!</h3>';

if($textpie != ''){ 
	$html_fact .='<p style="text-align: center;">'.$textpie.'</p>';
}

$html_fact .='<br>
<h5>'.$data_json["cc_regimen"].'</h5>
<h5>'.$data_json["resolucion"].'</h5>'.$FELQR.'
<br>
<h3>Software: T-ONE</h3>
<h3>NIT: 900740206</h3>
<h3>TerApps Tecnología Informática S.A.S.</h3>
<h3>www.terapps.net</h3>
</div>';


$html_arts = "";
if(isset($data_json["items"])){
	foreach($data_json["items"] as $articulo){
		
		$aux = round((float)$articulo["tot_cant"],3);
		if(($aux-round($aux)) == 0){
			$aux = (int)$aux;
		}
		
		$nnom = str_replace('"','',$articulo["nombre"]);
		$nnom = str_replace("'","",$nnom);
		
		$sql = "SELECT concat($nomrefe,' $subfijo','$nnom'),(SELECT nemonico FROM $db.medidas WHERE id=unidad) FROM $db.articulo WHERE idarticulo =".$articulo["id_art"];
		 
      $nm_select = $sql; 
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
		$nom = (!empty($datos )) ? mb_substr($datos[0][0],0,$numn) : '';
		$neu = $articulo["artuni"];
		$html_arts .= '<p class="item-description">'.$nom.' </p>
		<p class="item-detail">
			<span>'.$aux.' '.$neu.' </span>
			<span class="der"> $'.number_format((int)$articulo["valor_v"],0,'.',',').' </span>
			<span class="der"> $'.number_format((int)$articulo["tot"],0,'.',',').'</span>
		</p>';
		if(isset($articulo["seriales"])){
			$array_seriales = $articulo["seriales"] ;
			$text_seriales = implode($array_seriales,', ');
			$item_seriales = "<hr><p><strong>seriales: </strong>$text_seriales</p></hr><br>";
			$html_arts .= $item_seriales;
		}
	}
	$html_res = str_replace("#articulos#",$html_arts,$html_fact);
}


 
      $nm_select = "SELECT (apliva) as ivva, SUM(ivaobs) iv,COALESCE(SUM(pre_real/porbase),0) FROM $db.factura_detalle_caja WHERE  id_factura=(SELECT id_t FROM $db.factura_caja WHERE doc_factura='$doc' LIMIT 1) group by ivva HAVING iv>0 order by ivva desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_grupos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_grupos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_grupos = false;
          $ds_grupos_erro = $this->Db->ErrorMsg();
      } 
;
$grupo_new = (!empty($ds_grupos )) ? ($ds_grupos[0][0]) : 0;
$contar=count($ds_grupos );
$html_arts1 = "";
if($contar > 0 ){
	for($g=0;$g<$contar;$g++){
		$grup=(int)($ds_grupos[$g][0]);
		$valk=($ds_grupos[$g][1]);
		$auxx = ($ds_grupos[$g][2]);
		
		
		$html_arts1 .='<p class="item-detail">
			<span> Iva '.$grup.'% :</span>
			<span class="der"> $'.number_format($auxx,0,'.',',').' </span>
			<span class="der">$'.number_format($valk,2,'.',',').'</span>
		</p>';
	}
}

$html_res = str_replace("#ivas#",$html_arts1,$html_res);

return $html_res;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function retefuente_asientos_vta($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, $identifica, $momento, $sub, $caso_dato, $parametro_rst=0, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT (SELECT porcentaje FROM $db.tipo_retenciones WHERE id=retegrupo_vta),
 (SELECT base FROM $db.tipo_retenciones WHERE id=retegrupo_vta),GROUP_CONCAT(idgrupo),retefuente_vta,retegrupo_vta 
 FROM $db.grupo WHERE idgrupo IN (SELECT  
 grupo_art FROM $db.factura_detalle_caja
  WHERE id_factura=$identifica group by grupo_art) group by retegrupo_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $drete = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $drete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $drete = false;
          $drete_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($drete );
if(!empty ($drete ))
{
	for($g=0;$g<$contar;$g++)
	{
		$ret=$drete[$g][0]/100;
		$baseret=$drete[$g][1];
		$gruposs=$drete[$g][2];

		
		 
      $nm_select = "SELECT COALESCE(SUM((cant*precio_venta)-(cant*dscto_siniva_venta)),0) FROM $db.factura_detalle_caja 
										WHERE id_factura=$identifica AND grupo_art IN ($gruposs) AND gratis=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsrete = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsrete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsrete = false;
          $dsrete_erro = $this->Db->ErrorMsg();
      } 
;

		
		$base_gru=$dsrete[0][0];


		if($base_gru >= $baseret )
		{
			$total_rete=round($base_gru*$ret);
			$cta_ret=$this->traer_cuenta_puc($db,$drete[$g][3]);
			$observ_final=$observ_rete.' '."Retefuente del ".$drete[$g][0].'%';
			$result_natu=$this->debito_credito($tipo_ret,$total_rete);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
										  $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 1, $sub, NULL, 											  $identifica, NULL,$drete[$g][4],$caso_dato,NULL,NULL,NULL,$base_gru);
			
			
			if($parametro_rst==5 ){
				if($caso_dato==141){
					$interfaz_rst=468;
					}else{
					$interfaz_rst=469;
					}
				 
      $nm_select = "SELECT * FROM $db.detalle_tcuenta_tmovimiento WHERE id_master =(SELECT id FROM 									$db.relacion_tcuenta_tmovimiento WHERE tipo_cuenta=(SELECT tipo_cuenta FROM $db.factura_caja WHERE id_t=$identifica) 
				AND movimiento=$movimiento_ret) AND interfaz=$interfaz_rst  
				AND (cuenta_contable <> 0 OR cuenta_nif_deb <>0 OR cuenta_nif_cre <>0 OR cuenta_trib_deb <>0 OR 
				cuenta_trib_cre <>0)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_rst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_rst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_rst = false;
          $ds_rst_erro = $this->Db->ErrorMsg();
      } 
;

				$dato_rst=$ds_rst[0][2];
				$cta_rst=$this->traer_cuenta_puc($db,$ds_rst[0][3]);
				$tipo_rst=$ds_rst[0][4];
				
				$result_natu_rst=$this->debito_credito($tipo_rst,$total_rete);
				if(($result_natu_rst[0]<>0) or ($result_natu_rst[1]<>0))				
					$this->insertar_asiento_contable($db,$momento,$cta_rst,$observ_final,$result_natu_rst[0],$result_natu_rst[1],
					$sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 1, $sub, NULL, 											    $identifica, NULL,$drete[$g][4],$dato_rst,NULL,NULL,NULL,$base_gru);
			
			}


		}

	}
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function servicio($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, $variable_ser, $por_ser, $comprasiva, $fact_identifica, $pordiv, $momento_act, $subc, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT articulo,pre_real FROM $db.factura_detalle_caja WHERE grupo_art=$grupoart AND id_factura=$fact_identifica group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_art = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_art[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_art = false;
          $ds_art_erro = $this->Db->ErrorMsg();
      } 
;
$contar_art=count($ds_art );

if(!empty($ds_art )){
	for($v=0;$v<$contar_art;$v++){
		$art_id=$ds_art[$v][0];
		$tot_serv=$ds_art[$v][1];

		 
      $nm_select = "SELECT cuenta_contable FROM $db.detalle_servicos_tmovimiento WHERE id_master =(SELECT id 
		FROM $db.relacion_tcuenta_tmovimiento WHERE tipo_cuenta=(SELECT tipo_cuenta FROM $db.factura_caja WHERE id_t=$fact_identifica) 
		AND movimiento=$movimiento_ser) AND servicio_art=$art_id AND (cuenta_contable <> 0 OR cuenta_nif_deb <>0 
		OR cuenta_nif_cre <>0 OR cuenta_trib_deb <>0 OR cuenta_trib_cre <>0 ) ORDER BY servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_serv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_serv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_serv = false;
          $ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

		$serv_cuenta=$ds_serv[0][0];

		if($variable_ser==146 and $por_ser > 0)
		{

			 
      $nm_select = "SELECT COALESCE(SUM(pre_real/$pordiv),0) 
			from $db.factura_detalle_caja WHERE id_factura=$fact_identifica AND ivaobs>0 AND gratis=0 AND grupo_art=$grupoart
			AND articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
			$valor_iva=($dsconiva[0][0]);


		}

		if($variable_ser==151 and $por_ser == 0)
		{

			 
      $nm_select = "SELECT COALESCE(SUM(pre_real/$pordiv),0) 
			FROM $db.factura_detalle_caja WHERE id_factura=$fact_identifica AND ivaobs=0 AND gratis=0 AND grupo_art=$grupoart
			AND articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
			$valor_iva=($dssiniva[0][0]);

		}

		if($variable_ser==36 and $por_ser > 0)
		{

			 
      $nm_select = "SELECT COALESCE(SUM(pre_real/$pordiv),0) 
			FROM $db.factura_detalle_caja WHERE id_factura=$fact_identifica and ivaobs>0 AND gratis=0 AND grupo_art=$grupoart
			AND articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsconiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsconiva = false;
          $dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
			$valor_iva=($dsconiva[0][0]);

		}

		if($variable_ser==44 and $por_ser == 0)
		{

			 
      $nm_select = "SELECT COALESCE(SUM(pre_real/$pordiv),0) 
			FROM $db.factura_detalle_caja WHERE id_factura=$fact_identifica AND ivaobs=0 AND gratis=0 AND grupo_art=$grupoart
			AND articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dssiniva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dssiniva = false;
          $dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
			$valor_iva=($dssiniva[0][0]);

		}

		if($por_ser > 0){
			$valor_base=0;
		}
		else{
			$valor_base=$valor_iva;
		}		

		if($serv_cuenta > 0){

			$cta_con=$this->traer_cuenta_puc($db,$serv_cuenta);
			$result_natu=$this->debito_credito($tipo_serv,round($valor_iva,2));
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($db,$momento_act,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
				$sede_ser, $prov_ser, $id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,NULL,$fact_identifica,
				0,0,$variable_ser,0,0,0,0);

		}
	}
}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function sms_envio($tnum, $msgx, $idf, $formm, $db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$url = 'https://api101.hablame.co/api/sms/v2.1/send/';
$ch=curl_init();
$post = array(
	'account' => '10012022', 
	'apiKey' => 'k6uPqxq7FvuX1LL24Y6hBTBMRI18Qo', 
	'token' => '3338842d1b3c16187636392fd5a954b4', 
	'toNumber' => $tnum,
	'sms' => $msgx, 
	'flash' => '1',
	'sendDate'=> time(), 
	'isPriority' => 0, 
	'sc'=> '899991',
	'request_dlvr_rcpt' => 0,
);

curl_setopt ($ch,CURLOPT_URL,$url) ;
curl_setopt ($ch,CURLOPT_POST,1);
curl_setopt ($ch,CURLOPT_POSTFIELDS, $post);
curl_setopt ($ch,CURLOPT_RETURNTRANSFER, true);
curl_setopt ($ch,CURLOPT_CONNECTTIMEOUT ,3);
curl_setopt ($ch,CURLOPT_TIMEOUT, 20);
$result = curl_exec($ch);
curl_close($ch);
$result = json_decode($result ,true) ;


if($result["status"] == '1x000') {
	
     $nm_select = "INSERT INTO $db.sms_enviados(form,doc,tel) VALUES ($idf,$formm,'$tnum')"; 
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

return 1;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function tercero_empresa_matriz($db)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
 
      $nm_select = "select v.id from $db.terceros as v where v.identificacion=(select  nit from $db.empresa_matriz as d)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsmatriz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsmatriz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsmatriz = false;
          $dsmatriz_erro = $this->Db->ErrorMsg();
      } 
;
$nit_mat=$dsmatriz[0][0];

return $nit_mat;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function verificar_resol($idresolucion)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro']='off';

$momento_actual=date('Y-m-d');
$devolver='';

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select consecutivo,valor_final,str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20),noti_dias,noti_consecu,movimiento from factura_parametros where id_factp=$idresolucion"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select consecutivo,valor_final,convert(char(23),fecha_vence,121),noti_dias,noti_consecu,movimiento from factura_parametros where id_factp=$idresolucion"; 
      }
      else
      { 
          $nm_select = "select consecutivo,valor_final,fecha_vence,noti_dias,noti_consecu,movimiento from factura_parametros where id_factp=$idresolucion"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dspar = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dspar[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dspar = false;
          $dspar_erro = $this->Db->ErrorMsg();
      } 
;

$conse_actual=$dspar[0][0];
$ultimo_conse=$dspar[0][1];
$fecha_v=$dspar[0][2];
$notifica_d=$dspar[0][3];
$notifica_cons=$dspar[0][4];
$venta = '';
if($dspar[0][5] == 5){ $venta =" Venta Contado ";}
if($dspar[0][5] == 6){ $venta =" Venta Credito ";}
if($dspar[0][5] == 99){ $venta =" Venta Contado y Credito";}


$diferencia_conse=$ultimo_conse-$conse_actual;

if($diferencia_conse <= $notifica_cons){
	$devolver = "<p><strong>Su resolución de $venta </strong>le quedan $diferencia_conse consecutivos";
}

$add_days  = $notifica_d;  
$add_months = 0;  
$add_years = 0;   
$fecha_comparar = 
         $this->nm_data->CalculaData($fecha_v, 'yyyy-mm-dd', '-', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

$fecha1= new DateTime($fecha_v);
$fecha2= new DateTime($momento_actual);
$diff = $fecha1->diff($fecha2);
$diff = $diff->days;

if($momento_actual >= $fecha_comparar) {
	$devolver .= ($devolver != '') ? ", y " : "<p><strong>Su resolución de $venta </strong>le";
	$devolver .=" quedan $diff días para su vencimiento. </p>";
}else{
	$devolver .= ($devolver != '') ? ". </p>" : "";
}

return $devolver;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function convertirNumeroLetra($numero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
    $numf = $this->milmillon($numero);
    return $numf." PESOS";

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function milmillon($nummierod){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($nummierod >= 1000000000 && $nummierod <2000000000){
            $num_letrammd = "MIL ".($this->cienmillon($nummierod%1000000000));
        }
        if ($nummierod >= 2000000000 && $nummierod <10000000000){
            $num_letrammd = $this->unidad(Floor($nummierod/1000000000))." MIL ".($this->cienmillon($nummierod%1000000000));
        }
        if ($nummierod < 1000000000)
            $num_letrammd = $this->cienmillon($nummierod);
        
        return $num_letrammd;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function cienmillon($numcmeros){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($numcmeros == 100000000)
            $num_letracms = "CIEN MILLONES";
        if ($numcmeros >= 100000000 && $numcmeros <1000000000){
            $num_letracms = $this->centena(Floor($numcmeros/1000000))." MILLONES ".($this->millon($numcmeros%1000000));       
        }
        if ($numcmeros < 100000000)
            $num_letracms = $this->decmillon($numcmeros);
        return $num_letracms;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function decmillon($numerodm){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($numerodm == 10000000)
            $num_letradmm = "DIEZ MILLONES";
        if ($numerodm > 10000000 && $numerodm <20000000){
            $num_letradmm = $this->decena(Floor($numerodm/1000000))."MILLONES ".($this->cienmiles($numerodm%1000000));        
        }
        if ($numerodm >= 20000000 && $numerodm <100000000){
            $num_letradmm = $this->decena(Floor($numerodm/1000000))." MILLONES ".($this->millon($numerodm%1000000));      
        }
        if ($numerodm < 10000000)
            $num_letradmm = $this->millon($numerodm);
        
        return $num_letradmm;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function millon($nummiero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($nummiero >= 1000000 && $nummiero <2000000){
            $num_letramm = "UN MILLON ".($this->cienmiles($nummiero%1000000));
        }
        if ($nummiero >= 2000000 && $nummiero <10000000){
            $num_letramm = $this->unidad(Floor($nummiero/1000000))." MILLONES ".($this->cienmiles($nummiero%1000000));
        }
        if ($nummiero < 1000000)
            $num_letramm = $this->cienmiles($nummiero);
        
        return $num_letramm;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function cienmiles($numcmero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($numcmero == 100000)
            $num_letracm = "CIEN MIL";
        if ($numcmero >= 100000 && $numcmero <1000000){
            $num_letracm = $this->centena(Floor($numcmero/1000))." MIL ".($this->centena($numcmero%1000));        
        }
        if ($numcmero < 100000)
            $num_letracm = $this->decmiles($numcmero);
        return $num_letracm;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function decmiles($numdmero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($numdmero == 10000)
            $numde = "DIEZ MIL";
        if ($numdmero > 10000 && $numdmero <20000){
            $numde = $this->decena(Floor($numdmero/1000))."MIL ".($this->centena($numdmero%1000));        
        }
        if ($numdmero >= 20000 && $numdmero <100000){
            $numde = $this->decena(Floor($numdmero/1000))." MIL ".($this->miles($numdmero%1000));     
        }       
        if ($numdmero < 10000)
            $numde = $this->miles($numdmero);
        
        return $numde;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function miles($nummero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($nummero >= 1000 && $nummero < 2000){
            $numm = "MIL ".($this->centena($nummero%1000));
        }
        if ($nummero >= 2000 && $nummero <10000){
            $numm = $this->unidad(Floor($nummero/1000))." MIL ".($this->centena($nummero%1000));
        }
        if ($nummero < 1000)
            $numm = $this->centena($nummero);
        
        return $numm;
    
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function centena($numc){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
        if ($numc >= 100)
        {
            if ($numc >= 900 && $numc <= 999)
            {
                $numce = "NOVECIENTOS ";
                if ($numc > 900)
                    $numce = $numce.($this->decena($numc - 900));
            }
            else if ($numc >= 800 && $numc <= 899)
            {
                $numce = "OCHOCIENTOS ";
                if ($numc > 800)
                    $numce = $numce.($this->decena($numc - 800));
            }
            else if ($numc >= 700 && $numc <= 799)
            {
                $numce = "SETECIENTOS ";
                if ($numc > 700)
                    $numce = $numce.($this->decena($numc - 700));
            }
            else if ($numc >= 600 && $numc <= 699)
            {
                $numce = "SEISCIENTOS ";
                if ($numc > 600)
                    $numce = $numce.($this->decena($numc - 600));
            }
            else if ($numc >= 500 && $numc <= 599)
            {
                $numce = "QUINIENTOS ";
                if ($numc > 500)
                    $numce = $numce.($this->decena($numc - 500));
            }
            else if ($numc >= 400 && $numc <= 499)
            {
                $numce = "CUATROCIENTOS ";
                if ($numc > 400)
                    $numce = $numce.($this->decena($numc - 400));
            }
            else if ($numc >= 300 && $numc <= 399)
            {
                $numce = "TRESCIENTOS ";
                if ($numc > 300)
                    $numce = $numce.($this->decena($numc - 300));
            }
            else if ($numc >= 200 && $numc <= 299)
            {
                $numce = "DOSCIENTOS ";
                if ($numc > 200)
                    $numce = $numce.($this->decena($numc - 200));
            }
            else if ($numc >= 100 && $numc <= 199)
            {
                if ($numc == 100)
                    $numce = "CIEN ";
                else
                    $numce = "CIENTO ".($this->decena($numc - 100));
            }
        }
        else
            $numce = $this->decena($numc);
        
        return $numce;  

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function decena($numdero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
    
        if ($numdero >= 90 && $numdero <= 99)
        {
            $numd = "NOVENTA ";
            if ($numdero > 90)
                $numd = $numd."Y ".($this->unidad($numdero - 90));
        }
        else if ($numdero >= 80 && $numdero <= 89)
        {
            $numd = "OCHENTA ";
            if ($numdero > 80)
                $numd = $numd."Y ".($this->unidad($numdero - 80));
        }
        else if ($numdero >= 70 && $numdero <= 79)
        {
            $numd = "SETENTA ";
            if ($numdero > 70)
                $numd = $numd."Y ".($this->unidad($numdero - 70));
        }
        else if ($numdero >= 60 && $numdero <= 69)
        {
            $numd = "SESENTA ";
            if ($numdero > 60)
                $numd = $numd."Y ".($this->unidad($numdero - 60));
        }
        else if ($numdero >= 50 && $numdero <= 59)
        {
            $numd = "CINCUENTA ";
            if ($numdero > 50)
                $numd = $numd."Y ".($this->unidad($numdero - 50));
        }
        else if ($numdero >= 40 && $numdero <= 49)
        {
            $numd = "CUARENTA ";
            if ($numdero > 40)
                $numd = $numd."Y ".($this->unidad($numdero - 40));
        }
        else if ($numdero >= 30 && $numdero <= 39)
        {
            $numd = "TREINTA ";
            if ($numdero > 30)
                $numd = $numd."Y ".($this->unidad($numdero - 30));
        }
        else if ($numdero >= 20 && $numdero <= 29)
        {
            if ($numdero == 20)
                $numd = "VEINTE ";
            else
                $numd = "VEINTI".($this->unidad($numdero - 20));
        }
        else if ($numdero >= 10 && $numdero <= 19)
        {
            switch ($numdero){
            case 10:
            {
                $numd = "DIEZ ";
                break;
            }
            case 11:
            {               
                $numd = "ONCE ";
                break;
            }
            case 12:
            {
                $numd = "DOCE ";
                break;
            }
            case 13:
            {
                $numd = "TRECE ";
                break;
            }
            case 14:
            {
                $numd = "CATORCE ";
                break;
            }
            case 15:
            {
                $numd = "QUINCE ";
                break;
            }
            case 16:
            {
                $numd = "DIECISEIS ";
                break;
            }
            case 17:
            {
                $numd = "DIECISIETE ";
                break;
            }
            case 18:
            {
                $numd = "DIECIOCHO ";
                break;
            }
            case 19:
            {
                $numd = "DIECINUEVE ";
                break;
            }
            }   
        }
        else
            $numd = $this->unidad($numdero);
    return $numd;

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function unidad($numuero){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
    switch ($numuero)
    {
        case 9:
        {
            $numu = "NUEVE";
            break;
        }
        case 8:
        {
            $numu = "OCHO";
            break;
        }
        case 7:
        {
            $numu = "SIETE";
            break;
        }       
        case 6:
        {
            $numu = "SEIS";
            break;
        }       
        case 5:
        {
            $numu = "CINCO";
            break;
        }       
        case 4:
        {
            $numu = "CUATRO";
            break;
        }       
        case 3:
        {
            $numu = "TRES";
            break;
        }       
        case 2:
        {
            $numu = "DOS";
            break;
        }       
        case 1:
        {
            $numu = "UN";
            break;
        }       
        case 0:
        {
            $numu = "";
            break;
        }       
    }
    return $numu;   

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
	$valor_deb=0;
	$valor_cre=0;
	if($tipodc==1)
	{
		$valor_deb=$valor_func;
		$valor_cre=0;
	}
	else
	{
		$valor_deb=0;
		$valor_cre=$valor_func;
	}
	return array($valor_deb,$valor_cre);		

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function insertar_asiento_contable($db,$fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  


	if($tipo_as==NULL){	

		 
      $nm_select = "SELECT `id_puc` FROM $db.puc WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dsctaas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dsctaas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dsctaas = false;
          $dsctaas_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty ($dsctaas )){
			$id_puccta=$dsctaas[0][0];
		}else{
			$id_puccta=0;}

		$insert_table_as  = $db.'.asientos';      
		$insert_fields_as = array(   
			'fecha_asiento' => "'$fecha_as'",
			'cuenta' => "'$cuenta_cont_as'",
			'observacion' => "'$detalle_as'",
			'debito' => "'$valor_debito_as'",
			'credito' => "'$valor_credito_as'",
			'centro_costo' => "'$centro_as'",
			'tercero' => "'$tercero_as'",
			'consecutivo_tipo_mov' => "'$id_movimiento_as'",
			'tipo_movimiento' => "'$tipomov_as'",
			'fuente_contable' => "'$f_contable_as'",
			'tipo_puc' => "'$tipopuc_as'",
			'subcentro' => "'$subcentro_as'",
			'usuario' => "'$this->sc_temp_usr_login'",
			'valor_iva' => "'$ivapor_as'",
			'valor_rete' => "'$retepor'",
			'por_reteica' => "'$por_ret_ica'",
			'por_reteiva' => "'$por_ret_iva'",
			'por_cree' => "'$por_ret_cree'",
			'por_ica' => "'$por_ica_ing'",
			'bases' => "'$bases_as'",
			'idpuccta' => "'$id_puccta'",
			'iddocumento' => "'$identificacion_as'", 

		);


		$insert_sql_as = 'INSERT INTO ' . $insert_table_as
			. ' ('   . implode(', ', array_keys($insert_fields_as))   . ')'
			. ' VALUES ('    . implode(', ', array_values($insert_fields_as)) . ')';

		
     $nm_select = $insert_sql_as; 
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
	else{
				
		$sql_as="insert into $db.asientos_detalles_formularios (maestro_asi,idformulario_asi,cuenta_asi,debito_asi,credito_asi,caso) VALUES
($identificacion_as, $tipomov_as,$cuenta_cont_as, truncate(($valor_debito_as),4),truncate(($valor_credito_as),4), $por_ret_ica)";
		
		
		
     $nm_select = $sql_as; 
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
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function traer_cuenta_puc($db,$indice_puc){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from $db.puc where id_puc=$indice_puc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $dstraer_ctapuc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $dstraer_ctapuc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $dstraer_ctapuc = false;
          $dstraer_ctapuc_erro = $this->Db->ErrorMsg();
      } 
;
		$cta_puc_sel=trim($dstraer_ctapuc[0][0]);

		return (int)$cta_puc_sel;
	}
	else{
		return 0;
	}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function buscar_costo_promedio($db,$articulo1,$centro,$librocp) {
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
    
     
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM $db.exist_cc_consolidado WHERE articulo=$articulo1 and 
    centro_costo=$centro LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds = false;
          $ds_erro = $this->Db->ErrorMsg();
      } 
;

     $costo_p= (!empty($ds ) && !empty($ds[0][0])) ? $ds[0][0] : 0 ;

     return $costo_p;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function detalles_formulario($db,$id_form){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM $db.tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM $db.tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM $db.relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM $db.tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $lib_ds_form = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $lib_ds_form[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $lib_ds_form = false;
          $lib_ds_form_erro = $this->Db->ErrorMsg();
      } 
;
	if(empty($lib_ds_form )){
		$res_df["existe"] = false;
		$res_df["nombre"] = "" ;
		$res_df["fuente"] = 0 ;
		$res_df["movimiento"] = 0 ;
		$res_df["num_prefijos"] = 0 ;
		$res_df["num_interfaz"] = 0 ;
	}else{
		$res_df["existe"] = true;
		$res_df["nombre"] = (!empty($lib_ds_form[0][0])) ? $lib_ds_form[0][1] : "" ;
		$res_df["fuente"] = (!empty($lib_ds_form[0][2])) ? $lib_ds_form[0][2] : 0 ;
		$res_df["movimiento"] = (!empty($lib_ds_form[0][3])) ? $lib_ds_form[0][3] : 0 ;
		$res_df["num_prefijos"] = (!empty($lib_ds_form[0][4])) ? $lib_ds_form[0][4] : 0 ;
		$res_df["num_interfaz"] = (!empty($lib_ds_form[0][5])) ? $lib_ds_form[0][5] : 0 ;
	}
	return $res_df;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($db,$cuenta_banc,$valor_act){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  

	
     $nm_select = "UPDATE $db.cuentas_bancarias SET saldo=saldo+$valor_act WHERE id_cuenta=$cuenta_banc"; 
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
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function art_fidelizacion($db,$prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	$aux = ($ope == 'B') ? " FIND_IN_SET($idarti,d.arts)>0 " : " d.articulo = $idarti ";
	if($idarti != 0){
		
		 
      $nm_select = "SELECT p.id,p.descripcion,p.tipo_promocion,p.valor,p.dias,p.fecha_final,p.hora_final,p.tip_promo, 
		d.valor,d.arts,p.vence,d.articulo FROM $db.promociones_detalle d join $db.promociones p on(p.id=d.id_pro) WHERE p.tip_promo=6 AND $aux AND p.estado = 1 
		and FIND_IN_SET($sed,p.sede) > 0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $promos_arti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $promos_arti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $promos_arti = false;
          $promos_arti_erro = $this->Db->ErrorMsg();
      } 
;
		
		if(!empty($promos_arti )){
			$array_promociones = [];
			foreach($promos_arti  as $promo_obj){
				$obj_prom = [
					"id" => $promo_obj[0],
					"nombre" => $promo_obj[1],
					"tipo" => $promo_obj[2],
					"valor_tope" => $promo_obj[3],
					"val_porcentaje" => $promo_obj[8],
					"dias" => $promo_obj[4],
					"fecha_final" => $promo_obj[5],
					"hora_final" => $promo_obj[6],
					"tipo_promo" => $promo_obj[7],
					"arts" => $promo_obj[9],
					"vence" => $promo_obj[10],
					"art" => $promo_obj[11]
				];
				array_push($array_promociones,$obj_prom);
			}
			$res["hay_errores"] = false;
			$res["message"] = "El articulo tiene vigente las siguintes promociones";
			$res["promociones_vigentes"] = $array_promociones;
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function digito_verificacion($nit){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function get_resolucion_x_id($db,$id){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM $db.factura_parametros WHERE id_factp=$id";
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
		$fecha_vence = $ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_vence) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["fecha_ven"] = $fecha_vence;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $ds_resolid[0][6];
		$result_res["conse_final"] = $ds_resolid[0][7];
		$result_res["prefijo"] = $ds_resolid[0][2];
		$result_res["centro_costo"] = $ds_resolid[0][1];
		$result_res["observacion"] = $ds_resolid[0][9];
		$result_res["resolucion"] = $ds_resolid[0][3]." de ".$ds_resolid[0][2]." ".$ds_resolid[0][6]." a ".$ds_resolid[0][2]." ".$ds_resolid[0][7];
		$result_res["electronica"] = $ds_resolid[0][12];
		$result_res["numero"] = $ds_resolid[0][13];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function numtoletras($xcifra)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
   
	
	$sing='PESO';
	$plural='PESOS';
	
	$xarray = array(0 => "Cero",
					1 => "UN", "DOS", "TRES", "CUATRO", "CINCO", "SEIS", "SIETE", "OCHO", "NUEVE", 
					"DIEZ", "ONCE", "DOCE", "TRECE", "CATORCE", "QUINCE", "DIECISEIS", "DIECISIETE", "DIECIOCHO", "DIECINUEVE", 
					"VEINTI", 30 => "TREINTA", 40 => "CUARENTA", 50 => "CINCUENTA", 60 => "SESENTA", 70 => "SETENTA", 80 => "OCHENTA", 90 => "NOVENTA", 
					100 => "CIENTO", 200 => "DOSCIENTOS", 300 => "TRESCIENTOS", 400 => "CUATROCIENTOS", 500 => "QUINIENTOS", 600 => "SEISCIENTOS", 700 => "SETECIENTOS", 800 => "OCHOCIENTOS", 900 => "NOVECIENTOS"
				   );
	$xcifra = trim($xcifra);
	$xlength = strlen($xcifra);
	$xpos_punto = strpos($xcifra, ".");
	$xaux_int = $xcifra;
	$xdecimales = "00";
	$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro']='off';
	if (!($xpos_punto === false))
	{
		if ($xpos_punto == 0)
		{
			$xcifra = "0".$xcifra;
			$xpos_punto = strpos($xcifra, ".");
		}
		$xaux_int = substr($xcifra, 0, $xpos_punto); 
		$xdecimales = substr($xcifra."00", $xpos_punto + 1, 2); 
	}

	$XAUX = str_pad($xaux_int, 18, " ", STR_PAD_LEFT); 
	$xcadena = "";
	for($xz = 0; $xz < 3; $xz++)
	{
		$xaux = substr($XAUX, $xz * 6, 6);
		$xi = 0; $xlimite = 6; 
		$xexit = true; 
		while ($xexit)
		{
			if ($xi == $xlimite) 
			{
				break; 
			}

			$x3digitos = ($xlimite - $xi) * -1; 
			$xaux = substr($xaux, $x3digitos, abs($x3digitos)); 
			for ($xy = 1; $xy < 4; $xy++) 
			{
				switch ($xy) 
				{
					case 1: 
					if (substr($xaux, 0, 3) < 100) 
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 0, 3)]; 
						if ($xseek)
						{
							$xsub = $this->subfijo($xaux); 
							if (substr($xaux, 0, 3) == 100) 
								$xcadena = " ".$xcadena." CIEN ".$xsub;
							else
								$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
							$xy = 3; 
						}
						else 
						{
							$xseek = $xarray[substr($xaux, 0, 1) * 100]; 
							$xcadena = " ".$xcadena." ".$xseek;
						} 
					} 
					break;
					case 2: 
					if (substr($xaux, 1, 2) < 10)
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 1, 2)];
						if ($xseek)
						{
							$xsub = $this->subfijo($xaux);
							if (substr($xaux, 1, 2) == 20)
								$xcadena = " ".$xcadena." VEINTE ".$xsub;
							else
								$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
							$xy = 3;
						}
						else
						{
							$xseek = $xarray[substr($xaux, 1, 1) * 10];
							if (substr($xaux, 1, 1) * 10 == 20)
								$xcadena = " ".$xcadena." ".$xseek;
							else 
								$xcadena = " ".$xcadena." ".$xseek." Y ";
						} 
					} 
					break;
					case 3: 
					if (substr($xaux, 2, 1) < 1) 
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 2, 1)]; 
						$xsub = $this->subfijo($xaux);
						$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
					} 
					break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro']='off';
		if (substr(trim($xcadena), -5, 5) == "ILLON") 
			$xcadena.= " DE";

		if (substr(trim($xcadena), -7, 7) == "ILLONES") 
			$xcadena.= " DE";

		if (trim($xaux) != "")
		{
			switch ($xz)
			{
				case 0:
				if (trim(substr($XAUX, $xz * 6, 6)) == "1")
					$xcadena.= "UN BILLON ";
				else
					$xcadena.= " BILLONES ";
				break;
				case 1:
				if (trim(substr($XAUX, $xz * 6, 6)) == "1")
					$xcadena.= "UN MILLON ";
				else
					$xcadena.= " MILLONES ";
				break;
				case 2:
				if ($xcifra < 1 )
				{
					$xcadena = "CERO $plural ";
				}
				if ($xcifra >= 1 && $xcifra < 2)
				{
					$xcadena = "UN $sing ";
				}
				if ($xcifra >= 2)
				{
					$xcadena.= " $plural "; 
				}
				break;
			} 
		} 

		$xcadena = str_replace("VEINTI ", "VEINTI", $xcadena); 
		$xcadena = str_replace(" ", " ", $xcadena); 
		$xcadena = str_replace("UN UN", "UN", $xcadena); 
		$xcadena = str_replace(" ", " ", $xcadena); 
		$xcadena = str_replace("BILLON DE MILLONES", "BILLON DE", $xcadena); 
		$xcadena = str_replace("BILLONES DE MILLONES", "BILLONES DE", $xcadena); 
		$xcadena = str_replace("DE UN", "UN", $xcadena); 
	} 
	return trim($xcadena);

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
   
	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($db,$productoart){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT porcentaje, dinero FROM $db.tabla_otros_impuestos WHERE id = 
		(SELECT otros_imp_ventas FROM $db.grupo WHERE idgrupo= 
		(SELECT grupo FROM $db.articulo WHERE idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
	
	 
      $nm_select = "SELECT porcentaje, dinero FROM $db.tabla_otros_impuestos WHERE id = 
		(SELECT otros_imp_ventas2 FROM $db.grupo WHERE idgrupo= 
		(SELECT grupo FROM $db.articulo WHERE idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart2 = false;
          $ds_ivart2_erro = $this->Db->ErrorMsg();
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
	
	if(!empty ($ds_ivart2 ))	{
		$resultt["porcc2"] = ($ds_ivart2[0][0]/100);
		$resultt["diner2"] = $ds_ivart2[0][1];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}

	return $resultt;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function base_articulo($db,$grup,$iva_tipo){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  

	switch($iva_tipo){
	
		case "V":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM $db.tabla_iva WHERE id = iva_grupo),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id = otros_imp_ventas),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id = otros_imp_ventas2),0))
			FROM $db.grupo WHERE idgrupo = $grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart2 = false;
          $ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($ds_ivart2 )){
				$resultt = ($ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
		break;
		case "DV":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM $db.tabla_iva WHERE id=iva_dev),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id=otros_imp_dev),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id=otros_imp_dev2),0))
			FROM $db.grupo WHERE idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart2 = false;
          $ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($ds_ivart2 )){
				$resultt = ($ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
		break;
		case "C":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM $db.tabla_iva WHERE id=iva_compra),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id=imp_consumo_compra),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id=sob_tasa_devcompra),0))
			FROM $db.grupo WHERE idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart2 = false;
          $ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($ds_ivart2 )){
				$resultt = ($ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
		break;
		case "DC":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM $db.tabla_iva WHERE id=iva_dev_compra),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id = imp_consumo_devcompra),0) +
			COALESCE((SELECT porcentaje FROM $db.tabla_otros_impuestos WHERE id = sob_tasa_devcompra),0))
			FROM $db.grupo WHERE idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $ds_ivart2 = false;
          $ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($ds_ivart2 )){
				$resultt = ($ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
		break;
	}
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
}
function iva_articulo($db,$productoart,$iva_tipo){
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT porcentaje FROM $db.tabla_iva WHERE id = 
		(SELECT $iva_tipo FROM $db.grupo WHERE idgrupo= 
		(SELECT grupo FROM $db.articulo WHERE idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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

	if(!empty ($ds_ivart ))	
	{
		$outiva=$ds_ivart[0][0];
	}
	else
	{
		$outiva=0;
	}

	return $outiva;
$_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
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
   $_SESSION['scriptcase']['blank_api_pago_factura']['contr_erro'] = 'off';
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
            nm_limpa_str_blank_api_pago_factura($nmgp_val);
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
            nm_limpa_str_blank_api_pago_factura($nmgp_val);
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
       elseif (is_file($root . $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
           $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['blank_api_pago_factura']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
       }
       if (isset($apl_def)) {
           if ($apl_def[0] != "blank_api_pago_factura") {
               $_SESSION['scriptcase']['sem_session'] = true;
               if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                   $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir'] = $apl_def[0];
               }
               else {
                   $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
               }
               $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
               $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['redir_tp'] = $Redir_tp;
           }
           if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
               $_SESSION['scriptcase']['blank_api_pago_factura']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
           }
       }
   }
   if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
   {
       $_SESSION['sc_session']['SC_parm_violation'] = true;
   }
   if (isset($_POST["usr_matriz"])) 
   {
       $_SESSION["usr_matriz"] = $_POST["usr_matriz"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["usr_matriz"]);
   }
   if (isset($_GET["usr_matriz"])) 
   {
       $_SESSION["usr_matriz"] = $_GET["usr_matriz"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["usr_matriz"]);
   }
   if (!isset($_SESSION["usr_matriz"])) 
   {
       $_SESSION["usr_matriz"] = "";
   }
   if (isset($_POST["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_POST["usr_empresa"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["usr_empresa"]);
   }
   if (isset($_GET["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = $_GET["usr_empresa"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["usr_empresa"]);
   }
   if (!isset($_SESSION["usr_empresa"])) 
   {
       $_SESSION["usr_empresa"] = "";
   }
   if (isset($_POST["datos"])) 
   {
       $_SESSION["datos"] = $_POST["datos"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["datos"]);
   }
   if (isset($_GET["datos"])) 
   {
       $_SESSION["datos"] = $_GET["datos"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["datos"]);
   }
   if (!isset($_SESSION["datos"])) 
   {
       $_SESSION["datos"] = "";
   }
   if (isset($_POST["concepto"])) 
   {
       $_SESSION["concepto"] = $_POST["concepto"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["concepto"]);
   }
   if (isset($_GET["concepto"])) 
   {
       $_SESSION["concepto"] = $_GET["concepto"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["concepto"]);
   }
   if (!isset($_SESSION["concepto"])) 
   {
       $_SESSION["concepto"] = "";
   }
   if (isset($_POST["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_POST["cotiza_hotel"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["cotiza_hotel"]);
   }
   if (isset($_GET["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = $_GET["cotiza_hotel"];
       nm_limpa_str_blank_api_pago_factura($_SESSION["cotiza_hotel"]);
   }
   if (!isset($_SESSION["cotiza_hotel"])) 
   {
       $_SESSION["cotiza_hotel"] = "";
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
   if (isset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu']))
   {
       $salva_iframe = $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'];
       unset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "blank_api_pago_factura";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'blank_api_pago_factura' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'] = true;
   }
   else
   {
       $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['iframe_menu'] = $salva_iframe;
   }

   if (!isset($_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize'] = true;
   }
   elseif (!isset($_SERVER['HTTP_REFERER']))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize'] = false;
   }
   elseif (false === strpos($_SERVER['HTTP_REFERER'], '.php'))
   {
       $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize'] = true;
   }
   else
   {
       $sReferer = substr($_SERVER['HTTP_REFERER'], 0, strpos($_SERVER['HTTP_REFERER'], '.php'));
       $sReferer = substr($sReferer, strrpos($sReferer, '/') + 1);
       if ('blank_api_pago_factura' == $sReferer || 'blank_api_pago_factura_' == substr($sReferer, 0, 23))
       {
           $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize'] = false;
       }
       else
       {
           $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['initialize'] = true;
       }
   }

   $_POST['script_case_init'] = $script_case_init;
   if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'blank_api_pago_factura')
   {
       $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['sc_outra_jan'] = true;
        unset($_SESSION['scriptcase']['sc_outra_jan']);
   }
   $_SESSION['sc_session'][$script_case_init]['blank_api_pago_factura']['menu_desenv'] = false;   
   if (!defined("SC_ERROR_HANDLER"))
   {
       define("SC_ERROR_HANDLER", 1);
       include_once(dirname(__FILE__) . "/blank_api_pago_factura_erro.php");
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
                nm_limpa_str_blank_api_pago_factura($cadapar[1]);
                if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                $Tmp_par   = $cadapar[0];;
                $$Tmp_par = $cadapar[1];
            }
            $ix++;
       }
       if (isset($usr_matriz)) 
       {
           $_SESSION['usr_matriz'] = $usr_matriz;
           nm_limpa_str_blank_api_pago_factura($_SESSION["usr_matriz"]);
       }
       if (isset($usr_empresa)) 
       {
           $_SESSION['usr_empresa'] = $usr_empresa;
           nm_limpa_str_blank_api_pago_factura($_SESSION["usr_empresa"]);
       }
       if (isset($datos)) 
       {
           $_SESSION['datos'] = $datos;
           nm_limpa_str_blank_api_pago_factura($_SESSION["datos"]);
       }
       if (isset($concepto)) 
       {
           $_SESSION['concepto'] = $concepto;
           nm_limpa_str_blank_api_pago_factura($_SESSION["concepto"]);
       }
       if (isset($cotiza_hotel)) 
       {
           $_SESSION['cotiza_hotel'] = $cotiza_hotel;
           nm_limpa_str_blank_api_pago_factura($_SESSION["cotiza_hotel"]);
       }
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0;  
   $contr_blank_api_pago_factura = new blank_api_pago_factura_apl();
   $contr_blank_api_pago_factura->controle();
//
   function nm_limpa_str_blank_api_pago_factura(&$str)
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
